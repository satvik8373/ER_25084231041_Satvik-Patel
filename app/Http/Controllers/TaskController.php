<?php

namespace App\Http\Controllers;

use App\Models\Task;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\View\View;
use Throwable;

class TaskController extends Controller
{
    /**
     * Display task dashboard with filters, stats, and chart-ready analytics.
     */
    public function index(Request $request): View
    {
        $userId = $this->authenticatedUserId($request);
        $filters = $this->resolvedFilters($request);
        $pageError = null;
        $tasks = $this->emptyPaginator($request);
        $stats = $this->emptyStats();
        $charts = $this->emptyCharts();

        try {
            $query = Task::query()->where('user_id', $userId);
            $this->applyFilters($query, $filters);
            $this->applySort($query, $filters['sort']);

            $tasks = $query
                ->paginate(8)
                ->withQueryString();

            $stats = $this->taskStats($userId);
            $charts = $this->chartData($userId);
        } catch (Throwable $exception) {
            report($exception);
            $pageError = 'Dashboard data could not be loaded. Please refresh in a moment.';
        }

        return view('tasks.index', [
            'tasks' => $tasks,
            'filters' => $filters,
            'stats' => $stats,
            'charts' => $charts,
            'authUserName' => $this->authenticatedUserName($request),
            'pageError' => $pageError,
        ]);
    }

    /**
     * Create a task with advanced fields.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate($this->taskValidationRules());

        try {
            Task::create([
                'user_id' => $this->authenticatedUserId($request),
                'title' => trim($validated['title']),
                'description' => trim($validated['description']),
                'category' => trim($validated['category']),
                'priority' => $validated['priority'],
                'due_date' => $validated['due_date'] ?? null,
                'is_completed' => false,
            ]);

            return redirect()
                ->route('tasks.index', $request->query())
                ->with('success', 'Task created and added to your dashboard.');
        } catch (Throwable $exception) {
            report($exception);

            return back()
                ->withInput()
                ->with('error', 'Unable to create this task right now.');
        }
    }

    /**
     * Update task details while preserving ownership checks.
     */
    public function update(Request $request, int $task): RedirectResponse
    {
        $validated = $request->validate($this->taskValidationRules());

        try {
            $taskModel = $this->findOwnedTaskOrFail($request, $task);
            $taskModel->title = trim($validated['title']);
            $taskModel->description = trim($validated['description']);
            $taskModel->category = trim($validated['category']);
            $taskModel->priority = $validated['priority'];
            $taskModel->due_date = $validated['due_date'] ?? null;
            $taskModel->save();

            return redirect()
                ->route('tasks.index', $request->query())
                ->with('success', 'Task details updated.');
        } catch (ModelNotFoundException $exception) {
            return redirect()
                ->route('tasks.index')
                ->with('error', 'Task not found or unauthorized.');
        } catch (Throwable $exception) {
            report($exception);

            return back()
                ->withInput()
                ->with('error', 'Unable to update the task right now.');
        }
    }

    /**
     * Mark all pending tasks as complete in one secure action.
     */
    public function bulkComplete(Request $request): RedirectResponse
    {
        try {
            $updated = Task::query()
                ->where('user_id', $this->authenticatedUserId($request))
                ->where('is_completed', false)
                ->update([
                    'is_completed' => true,
                    'completed_at' => now(),
                    'updated_at' => now(),
                ]);

            if ($updated === 0) {
                return redirect()
                    ->route('tasks.index', $request->query())
                    ->with('error', 'No pending tasks were available to complete.');
            }

            return redirect()
                ->route('tasks.index', $request->query())
                ->with('success', $updated.' tasks marked as completed.');
        } catch (Throwable $exception) {
            report($exception);

            return redirect()
                ->route('tasks.index')
                ->with('error', 'Bulk action failed. Please try again.');
        }
    }

    /**
     * Toggle completion status for a task owned by the session user.
     */
    public function toggle(Request $request, int $task): RedirectResponse
    {
        try {
            $taskModel = $this->findOwnedTaskOrFail($request, $task);
            $taskModel->is_completed = ! $taskModel->is_completed;
            $taskModel->completed_at = $taskModel->is_completed ? now() : null;
            $taskModel->save();

            return redirect()
                ->route('tasks.index', $request->query())
                ->with('success', $taskModel->is_completed ? 'Task marked as completed.' : 'Task moved back to pending.');
        } catch (ModelNotFoundException $exception) {
            return redirect()
                ->route('tasks.index')
                ->with('error', 'Task not found or unauthorized.');
        } catch (Throwable $exception) {
            report($exception);

            return redirect()
                ->route('tasks.index')
                ->with('error', 'Unable to update this task right now.');
        }
    }

    /**
     * Delete a task that belongs to the authenticated user.
     */
    public function destroy(Request $request, int $task): RedirectResponse
    {
        try {
            $taskModel = $this->findOwnedTaskOrFail($request, $task);
            $taskModel->delete();

            return redirect()
                ->route('tasks.index', $request->query())
                ->with('success', 'Task deleted successfully.');
        } catch (ModelNotFoundException $exception) {
            return redirect()
                ->route('tasks.index')
                ->with('error', 'Task not found or unauthorized.');
        } catch (Throwable $exception) {
            report($exception);

            return redirect()
                ->route('tasks.index')
                ->with('error', 'Unable to delete this task right now.');
        }
    }

    /**
     * Restrict task queries to the currently authenticated session user.
     */
    private function findOwnedTaskOrFail(Request $request, int $taskId): Task
    {
        return Task::query()
            ->where('user_id', $this->authenticatedUserId($request))
            ->findOrFail($taskId);
    }

    /**
     * Central validation rules for creating and editing tasks.
     *
     * @return array<string, list<string>>
     */
    private function taskValidationRules(): array
    {
        return [
            'title' => ['required', 'string', 'min:3', 'max:80'],
            'description' => ['required', 'string', 'min:10', 'max:255'],
            'category' => ['required', 'string', 'min:2', 'max:50'],
            'priority' => ['required', 'in:low,medium,high'],
            'due_date' => ['nullable', 'date'],
        ];
    }

    /**
     * Convert query string params into safe filter values.
     *
     * @return array<string, string>
     */
    private function resolvedFilters(Request $request): array
    {
        return [
            'search' => trim((string) $request->query('search', '')),
            'status' => (string) $request->query('status', 'all'),
            'priority' => (string) $request->query('priority', 'all'),
            'sort' => (string) $request->query('sort', 'latest'),
        ];
    }

    /**
     * Apply search + filter logic to task query.
     *
     * @param array<string, string> $filters
     */
    private function applyFilters(Builder $query, array $filters): void
    {
        if ($filters['search'] !== '') {
            $searchTerm = '%'.$filters['search'].'%';
            $query->where(function ($innerQuery) use ($searchTerm): void {
                $innerQuery->where('title', 'like', $searchTerm)
                    ->orWhere('description', 'like', $searchTerm)
                    ->orWhere('category', 'like', $searchTerm);
            });
        }

        if (in_array($filters['status'], ['pending', 'completed', 'overdue'], true)) {
            if ($filters['status'] === 'pending') {
                $query->where('is_completed', false);
            }

            if ($filters['status'] === 'completed') {
                $query->where('is_completed', true);
            }

            if ($filters['status'] === 'overdue') {
                $query->where('is_completed', false)
                    ->whereDate('due_date', '<', Carbon::today()->toDateString());
            }
        }

        if (in_array($filters['priority'], ['low', 'medium', 'high'], true)) {
            $query->where('priority', $filters['priority']);
        }
    }

    /**
     * Apply ordering strategy selected by the user.
     */
    private function applySort(Builder $query, string $sort): void
    {
        if ($sort === 'oldest') {
            $query->oldest();

            return;
        }

        if ($sort === 'due_soon') {
            $query->orderByRaw('CASE WHEN due_date IS NULL THEN 1 ELSE 0 END')
                ->orderBy('due_date')
                ->latest();

            return;
        }

        if ($sort === 'priority') {
            $query->orderByRaw("CASE priority WHEN 'high' THEN 1 WHEN 'medium' THEN 2 ELSE 3 END")
                ->latest();

            return;
        }

        $query->latest();
    }

    /**
     * Get aggregate KPI metrics for the dashboard.
     *
     * @return array<string, int>
     */
    private function taskStats(int $userId): array
    {
        $total = Task::query()->where('user_id', $userId)->count();
        $completed = Task::query()->where('user_id', $userId)->where('is_completed', true)->count();
        $pending = Task::query()->where('user_id', $userId)->where('is_completed', false)->count();
        $overdue = Task::query()
            ->where('user_id', $userId)
            ->where('is_completed', false)
            ->whereDate('due_date', '<', Carbon::today()->toDateString())
            ->count();
        $dueSoon = Task::query()
            ->where('user_id', $userId)
            ->where('is_completed', false)
            ->whereBetween('due_date', [Carbon::today()->toDateString(), Carbon::today()->addDays(3)->toDateString()])
            ->count();

        return [
            'total' => $total,
            'completed' => $completed,
            'pending' => $pending,
            'overdue' => $overdue,
            'dueSoon' => $dueSoon,
            'completionRate' => $total > 0 ? (int) round(($completed / $total) * 100) : 0,
        ];
    }

    /**
     * Build chart datasets for client-side Chart.js rendering.
     *
     * @return array<string, array<string, array<int, int>|array<int, string>>>
     */
    private function chartData(int $userId): array
    {
        $stats = $this->taskStats($userId);

        $priorityTotals = Task::query()
            ->where('user_id', $userId)
            ->selectRaw('priority, COUNT(*) as total')
            ->groupBy('priority')
            ->pluck('total', 'priority');

        $priorityData = [
            'high' => (int) ($priorityTotals['high'] ?? 0),
            'medium' => (int) ($priorityTotals['medium'] ?? 0),
            'low' => (int) ($priorityTotals['low'] ?? 0),
        ];

        $dailyCreated = Task::query()
            ->where('user_id', $userId)
            ->whereDate('created_at', '>=', Carbon::today()->subDays(6)->toDateString())
            ->selectRaw('DATE(created_at) as day, COUNT(*) as total')
            ->groupBy('day')
            ->pluck('total', 'day');

        $trendLabels = [];
        $trendValues = [];

        for ($i = 6; $i >= 0; $i--) {
            $date = Carbon::today()->subDays($i);
            $key = $date->toDateString();
            $trendLabels[] = $date->format('D');
            $trendValues[] = (int) ($dailyCreated[$key] ?? 0);
        }

        return [
            'completion' => [
                'labels' => ['Completed', 'Pending'],
                'data' => [$stats['completed'], $stats['pending']],
            ],
            'priority' => [
                'labels' => ['High', 'Medium', 'Low'],
                'data' => [$priorityData['high'], $priorityData['medium'], $priorityData['low']],
            ],
            'trend' => [
                'labels' => $trendLabels,
                'data' => $trendValues,
            ],
        ];
    }

    /**
     * Return an empty paginator when dashboard query fails.
     */
    private function emptyPaginator(Request $request): LengthAwarePaginator
    {
        return new LengthAwarePaginator([], 0, 8, max(1, (int) $request->query('page', 1)), [
            'path' => $request->url(),
            'query' => $request->query(),
        ]);
    }

    /**
     * Default dashboard stats payload.
     *
     * @return array<string, int>
     */
    private function emptyStats(): array
    {
        return [
            'total' => 0,
            'completed' => 0,
            'pending' => 0,
            'overdue' => 0,
            'dueSoon' => 0,
            'completionRate' => 0,
        ];
    }

    /**
     * Default chart payload with zeroed values.
     *
     * @return array<string, array<string, array<int, int>|array<int, string>>>
     */
    private function emptyCharts(): array
    {
        return [
            'completion' => [
                'labels' => ['Completed', 'Pending'],
                'data' => [0, 0],
            ],
            'priority' => [
                'labels' => ['High', 'Medium', 'Low'],
                'data' => [0, 0, 0],
            ],
            'trend' => [
                'labels' => ['Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat', 'Sun'],
                'data' => [0, 0, 0, 0, 0, 0, 0],
            ],
        ];
    }

    /**
     * Get authenticated user id from session.
     */
    private function authenticatedUserId(Request $request): int
    {
        return (int) $request->session()->get('auth_user_id');
    }

    /**
     * Get authenticated user name from session.
     */
    private function authenticatedUserName(Request $request): string
    {
        return (string) $request->session()->get('auth_user_name', 'User');
    }
}

@extends('layouts.app')

@section('title', 'Dashboard | Secure Smart Task Manager')

@push('styles')
    <style>
        .chart-card {
            overflow: hidden;
        }

        .chart-title {
            min-height: 34px;
            margin-bottom: 0.35rem;
        }

        .chart-frame {
            position: relative;
            width: 100%;
            height: 248px;
            padding: 0.25rem 0.25rem 0.15rem;
        }

        .chart-frame.chart-frame-wide {
            height: 230px;
        }

        .chart-frame canvas {
            width: 100% !important;
            height: 100% !important;
        }

        @media (max-width: 575.98px) {
            .chart-frame {
                height: 228px;
            }

            .chart-frame.chart-frame-wide {
                height: 210px;
            }
        }
    </style>
@endpush

@section('content')
    @if ($pageError)
        <div class="alert alert-warning border-warning-subtle shadow-sm">
            <i class="bi bi-exclamation-triangle-fill me-1"></i>{{ $pageError }}
        </div>
    @endif

    <section class="surface-card p-4 p-lg-5 mb-4">
        <div class="d-flex flex-column flex-lg-row justify-content-between align-items-lg-center gap-3">
            <div>
                <span class="badge text-bg-dark mb-2">
                    <i class="bi bi-shield-check me-1"></i>Secure Dashboard
                </span>
                <h1 class="h2 fw-bold mb-1">Welcome back, {{ $authUserName }}</h1>
                <p class="text-secondary mb-0">
                    Manage complex workloads with priority insights, deadline risk visibility, and performance tracking.
                </p>
            </div>
            <div class="subtle-panel px-3 py-2 text-center">
                <div class="metric-number text-primary">{{ $stats['completionRate'] }}%</div>
                <div class="metric-label">Completion Score</div>
            </div>
        </div>
    </section>

    <section class="row g-3 mb-4">
        <div class="col-6 col-lg-3">
            <div class="surface-card p-3 h-100">
                <div class="d-flex align-items-center justify-content-between mb-2">
                    <span class="metric-label">Total Tasks</span>
                    <i class="bi bi-collection text-primary"></i>
                </div>
                <div class="metric-number">{{ $stats['total'] }}</div>
            </div>
        </div>
        <div class="col-6 col-lg-3">
            <div class="surface-card p-3 h-100">
                <div class="d-flex align-items-center justify-content-between mb-2">
                    <span class="metric-label">Completed</span>
                    <i class="bi bi-check2-circle text-success"></i>
                </div>
                <div class="metric-number">{{ $stats['completed'] }}</div>
            </div>
        </div>
        <div class="col-6 col-lg-3">
            <div class="surface-card p-3 h-100">
                <div class="d-flex align-items-center justify-content-between mb-2">
                    <span class="metric-label">Pending</span>
                    <i class="bi bi-hourglass-split text-warning"></i>
                </div>
                <div class="metric-number">{{ $stats['pending'] }}</div>
            </div>
        </div>
        <div class="col-6 col-lg-3">
            <div class="surface-card p-3 h-100">
                <div class="d-flex align-items-center justify-content-between mb-2">
                    <span class="metric-label">Overdue</span>
                    <i class="bi bi-exclamation-diamond text-danger"></i>
                </div>
                <div class="metric-number">{{ $stats['overdue'] }}</div>
            </div>
        </div>
    </section>

    <section class="row g-4 mb-4">
        <div class="col-xl-8">
            <div class="row g-4">
                <div class="col-md-6">
                    <div class="surface-card p-3 h-100 chart-card">
                        <h2 class="h6 fw-bold chart-title">Completion Distribution</h2>
                        <div class="chart-frame">
                            <canvas id="completionChart"></canvas>
                        </div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="surface-card p-3 h-100 chart-card">
                        <h2 class="h6 fw-bold chart-title">Priority Mix</h2>
                        <div class="chart-frame">
                            <canvas id="priorityChart"></canvas>
                        </div>
                    </div>
                </div>
                <div class="col-12">
                    <div class="surface-card p-3 chart-card">
                        <h2 class="h6 fw-bold chart-title">7-Day Task Intake Trend</h2>
                        <div class="chart-frame chart-frame-wide">
                            <canvas id="trendChart"></canvas>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-4">
            <div class="surface-card p-3 mb-4">
                <h2 class="h6 fw-bold mb-3">Filter & Sort</h2>
                <form method="GET" action="{{ route('tasks.index') }}">
                    <div class="mb-3">
                        <label for="search" class="form-label fw-semibold">Search</label>
                        <input
                            id="search"
                            name="search"
                            value="{{ $filters['search'] }}"
                            type="text"
                            class="form-control"
                            placeholder="Title, description, category"
                        >
                    </div>

                    <div class="mb-3">
                        <label for="status" class="form-label fw-semibold">Status</label>
                        <select id="status" name="status" class="form-select">
                            <option value="all" @selected($filters['status'] === 'all')>All</option>
                            <option value="pending" @selected($filters['status'] === 'pending')>Pending</option>
                            <option value="completed" @selected($filters['status'] === 'completed')>Completed</option>
                            <option value="overdue" @selected($filters['status'] === 'overdue')>Overdue</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label for="priority" class="form-label fw-semibold">Priority</label>
                        <select id="priority" name="priority" class="form-select">
                            <option value="all" @selected($filters['priority'] === 'all')>All</option>
                            <option value="high" @selected($filters['priority'] === 'high')>High</option>
                            <option value="medium" @selected($filters['priority'] === 'medium')>Medium</option>
                            <option value="low" @selected($filters['priority'] === 'low')>Low</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label for="sort" class="form-label fw-semibold">Sort By</label>
                        <select id="sort" name="sort" class="form-select">
                            <option value="latest" @selected($filters['sort'] === 'latest')>Latest First</option>
                            <option value="oldest" @selected($filters['sort'] === 'oldest')>Oldest First</option>
                            <option value="due_soon" @selected($filters['sort'] === 'due_soon')>Nearest Due Date</option>
                            <option value="priority" @selected($filters['sort'] === 'priority')>Highest Priority</option>
                        </select>
                    </div>

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary w-100">
                            <i class="bi bi-funnel-fill me-1"></i>Apply
                        </button>
                        <a href="{{ route('tasks.index') }}" class="btn btn-outline-secondary">Reset</a>
                    </div>
                </form>
            </div>

            <div class="surface-card p-3">
                <h2 class="h6 fw-bold mb-3">Quick Highlights</h2>
                <div class="subtle-panel p-3 mb-3">
                    <p class="mb-1 text-secondary small text-uppercase fw-bold">Due in 3 days</p>
                    <p class="mb-0 fw-bold">{{ $stats['dueSoon'] }} pending tasks</p>
                </div>
                <div class="subtle-panel p-3">
                    <p class="mb-1 text-secondary small text-uppercase fw-bold">Action Tip</p>
                    <p class="mb-0">Prioritize high-urgency tasks and clear pending work before due-date risk increases.</p>
                </div>
            </div>
        </div>
    </section>

    <section class="row g-4 mb-4">
        <div class="col-lg-5">
            <div class="surface-card p-3 p-lg-4 h-100">
                <h2 class="h5 fw-bold mb-3">Create Task</h2>

                @if ($errors->any())
                    <div class="alert alert-danger">
                        <strong>Please fix the following:</strong>
                        <ul class="mb-0 mt-2">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('tasks.store', request()->query()) }}" method="POST">
                    @csrf

                    <div class="mb-3">
                        <label for="title" class="form-label fw-semibold">Task Title</label>
                        <input
                            id="title"
                            type="text"
                            name="title"
                            value="{{ old('title') }}"
                            maxlength="80"
                            class="form-control @error('title') is-invalid @enderror"
                            required
                        >
                    </div>

                    <div class="mb-3">
                        <label for="description" class="form-label fw-semibold">Description</label>
                        <textarea
                            id="description"
                            name="description"
                            rows="4"
                            maxlength="255"
                            class="form-control @error('description') is-invalid @enderror"
                            required
                        >{{ old('description') }}</textarea>
                    </div>

                    <div class="row g-2 mb-3">
                        <div class="col-sm-6">
                            <label for="category" class="form-label fw-semibold">Category</label>
                            <input
                                id="category"
                                type="text"
                                name="category"
                                value="{{ old('category', 'General') }}"
                                maxlength="50"
                                class="form-control @error('category') is-invalid @enderror"
                                required
                            >
                        </div>
                        <div class="col-sm-6">
                            <label for="priorityCreate" class="form-label fw-semibold">Priority</label>
                            <select
                                id="priorityCreate"
                                name="priority"
                                class="form-select @error('priority') is-invalid @enderror"
                                required
                            >
                                <option value="high" @selected(old('priority') === 'high')>High</option>
                                <option value="medium" @selected(old('priority', 'medium') === 'medium')>Medium</option>
                                <option value="low" @selected(old('priority') === 'low')>Low</option>
                            </select>
                        </div>
                    </div>

                    <div class="mb-4">
                        <label for="dueDate" class="form-label fw-semibold">Due Date</label>
                        <input
                            id="dueDate"
                            type="date"
                            name="due_date"
                            value="{{ old('due_date') }}"
                            class="form-control @error('due_date') is-invalid @enderror"
                        >
                    </div>

                    <button type="submit" class="btn btn-primary w-100">
                        <i class="bi bi-plus-circle me-1"></i>Create Task
                    </button>
                </form>
            </div>
        </div>

        <div class="col-lg-7">
            <div class="surface-card p-3 p-lg-4 h-100">
                <h2 class="h5 fw-bold mb-3">Execution Overview</h2>
                @php
                    $progress = $stats['total'] > 0 ? $stats['completionRate'] : 0;
                @endphp
                <div class="subtle-panel p-3 mb-3">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <span class="fw-semibold">Completion Progress</span>
                        <span class="fw-bold">{{ $progress }}%</span>
                    </div>
                    <div class="progress" role="progressbar" aria-valuenow="{{ $progress }}" aria-valuemin="0" aria-valuemax="100">
                        <div class="progress-bar bg-success" style="width: {{ $progress }}%"></div>
                    </div>
                </div>

                <div class="row g-3">
                    <div class="col-sm-6">
                        <div class="subtle-panel p-3 h-100">
                            <p class="metric-label mb-1">Pending Queue</p>
                            <p class="metric-number mb-0">{{ $stats['pending'] }}</p>
                        </div>
                    </div>
                    <div class="col-sm-6">
                        <div class="subtle-panel p-3 h-100">
                            <p class="metric-label mb-1">Deadline Risk</p>
                            <p class="metric-number mb-0">{{ $stats['overdue'] }}</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="surface-card p-3 p-lg-4">
        <div class="d-flex flex-column flex-lg-row justify-content-between align-items-lg-center gap-2 mb-3">
            <h2 class="h5 fw-bold m-0">Task Portfolio</h2>
            <form method="POST" action="{{ route('tasks.bulkComplete', request()->query()) }}">
                @csrf
                <button type="submit" class="btn btn-success btn-sm">
                    <i class="bi bi-check2-all me-1"></i>Complete All Pending
                </button>
            </form>
        </div>

        <div class="table-responsive">
            <table class="table align-middle">
                <thead>
                    <tr>
                        <th>Task</th>
                        <th>Category</th>
                        <th>Priority</th>
                        <th>Due Date</th>
                        <th>Status</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($tasks as $task)
                        @php
                            $isOverdue = ! $task->is_completed && $task->due_date && $task->due_date->lt(today());
                            $statusText = $task->is_completed ? 'Completed' : ($isOverdue ? 'Overdue' : 'Pending');
                            $statusClass = $task->is_completed ? 'success' : ($isOverdue ? 'danger' : 'warning');
                            $priorityClass = match ($task->priority) {
                                'high' => 'badge-priority-high',
                                'low' => 'badge-priority-low',
                                default => 'badge-priority-medium',
                            };
                        @endphp
                        <tr>
                            <td>
                                <p class="fw-semibold mb-1">{{ $task->title }}</p>
                                <p class="text-secondary mb-0 small">{{ $task->description }}</p>
                            </td>
                            <td>
                                <span class="badge text-bg-light border">{{ $task->category }}</span>
                            </td>
                            <td>
                                <span class="badge {{ $priorityClass }}">
                                    {{ ucfirst($task->priority) }}
                                </span>
                            </td>
                            <td>
                                @if ($task->due_date)
                                    <span class="{{ $isOverdue ? 'text-danger fw-semibold' : '' }}">
                                        {{ $task->due_date->format('d M Y') }}
                                    </span>
                                @else
                                    <span class="text-secondary">Not set</span>
                                @endif
                            </td>
                            <td>
                                <span class="badge text-bg-{{ $statusClass }}">{{ $statusText }}</span>
                            </td>
                            <td class="text-end">
                                <div class="d-flex justify-content-end gap-2 flex-wrap">
                                    <form action="{{ route('tasks.toggle', array_merge(['task' => $task->id], request()->query())) }}" method="POST">
                                        @csrf
                                        @method('PATCH')
                                        <button class="btn btn-outline-primary btn-sm" type="submit">
                                            {{ $task->is_completed ? 'Reopen' : 'Done' }}
                                        </button>
                                    </form>

                                    <button
                                        type="button"
                                        class="btn btn-outline-secondary btn-sm"
                                        data-bs-toggle="modal"
                                        data-bs-target="#editTask{{ $task->id }}"
                                    >
                                        Edit
                                    </button>

                                    <form action="{{ route('tasks.destroy', array_merge(['task' => $task->id], request()->query())) }}" method="POST" onsubmit="return confirm('Delete this task permanently?');">
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn btn-outline-danger btn-sm" type="submit">Delete</button>
                                    </form>
                                </div>
                            </td>
                        </tr>

                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-4 text-secondary">
                                No tasks match the current filters. Create a task or reset filters.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($tasks->hasPages())
            <div class="pt-2">
                {{ $tasks->links() }}
            </div>
        @endif
    </section>

    @foreach ($tasks as $task)
        <div class="modal fade" id="editTask{{ $task->id }}" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-lg modal-dialog-centered">
                <div class="modal-content">
                    <form method="POST" action="{{ route('tasks.update', array_merge(['task' => $task->id], request()->query())) }}">
                        @csrf
                        @method('PUT')

                        <div class="modal-header">
                            <h3 class="modal-title fs-5 fw-bold">Edit Task</h3>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>

                        <div class="modal-body">
                            <div class="mb-3">
                                <label class="form-label fw-semibold">Task Title</label>
                                <input type="text" name="title" class="form-control" value="{{ $task->title }}" maxlength="80" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label fw-semibold">Description</label>
                                <textarea name="description" rows="4" class="form-control" maxlength="255" required>{{ $task->description }}</textarea>
                            </div>
                            <div class="row g-2">
                                <div class="col-md-4">
                                    <label class="form-label fw-semibold">Category</label>
                                    <input type="text" name="category" class="form-control" value="{{ $task->category }}" maxlength="50" required>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label fw-semibold">Priority</label>
                                    <select name="priority" class="form-select" required>
                                        <option value="high" @selected($task->priority === 'high')>High</option>
                                        <option value="medium" @selected($task->priority === 'medium')>Medium</option>
                                        <option value="low" @selected($task->priority === 'low')>Low</option>
                                    </select>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label fw-semibold">Due Date</label>
                                    <input type="date" name="due_date" class="form-control" value="{{ $task->due_date?->toDateString() }}">
                                </div>
                            </div>
                        </div>

                        <div class="modal-footer">
                            <button type="button" class="btn btn-light border" data-bs-dismiss="modal">Cancel</button>
                            <button type="submit" class="btn btn-primary">Save Changes</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    @endforeach
@endsection

@push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.3/dist/chart.umd.min.js"></script>
    <script>
        const completionCtx = document.getElementById('completionChart');
        if (completionCtx) {
            new Chart(completionCtx, {
                type: 'doughnut',
                data: {
                    labels: @json($charts['completion']['labels']),
                    datasets: [{
                        data: @json($charts['completion']['data']),
                        backgroundColor: ['#2aa765', '#f0b24d'],
                        borderColor: ['#ffffff', '#ffffff'],
                        borderWidth: 2
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    cutout: '62%',
                    layout: {
                        padding: {
                            top: 4,
                            right: 6,
                            bottom: 6,
                            left: 6
                        }
                    },
                    plugins: {
                        legend: {
                            position: 'bottom',
                            labels: {
                                usePointStyle: true,
                                boxWidth: 10,
                                padding: 14
                            }
                        }
                    }
                }
            });
        }

        const priorityCtx = document.getElementById('priorityChart');
        if (priorityCtx) {
            new Chart(priorityCtx, {
                type: 'bar',
                data: {
                    labels: @json($charts['priority']['labels']),
                    datasets: [{
                        data: @json($charts['priority']['data']),
                        backgroundColor: ['#df6e6e', '#efbf62', '#63c18d'],
                        borderRadius: 10,
                        maxBarThickness: 44
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    layout: {
                        padding: {
                            top: 4,
                            right: 6,
                            bottom: 6,
                            left: 4
                        }
                    },
                    plugins: {
                        legend: {
                            display: false
                        }
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            ticks: {
                                precision: 0
                            }
                        },
                        x: {
                            grid: {
                                display: false
                            }
                        }
                    }
                }
            });
        }

        const trendCtx = document.getElementById('trendChart');
        if (trendCtx) {
            new Chart(trendCtx, {
                type: 'line',
                data: {
                    labels: @json($charts['trend']['labels']),
                    datasets: [{
                        label: 'Tasks Created',
                        data: @json($charts['trend']['data']),
                        borderColor: '#2f84c7',
                        backgroundColor: 'rgba(47, 132, 199, 0.16)',
                        fill: true,
                        tension: 0.35,
                        pointRadius: 3
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    layout: {
                        padding: {
                            top: 4,
                            right: 6,
                            bottom: 2,
                            left: 6
                        }
                    },
                    plugins: {
                        legend: {
                            display: false
                        }
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            ticks: {
                                precision: 0
                            }
                        }
                    }
                }
            });
        }
    </script>
@endpush

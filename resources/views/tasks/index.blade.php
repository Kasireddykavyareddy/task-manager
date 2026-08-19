<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Task Manager</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #f5f7fb;
            color: #1f2937;
        }

        .container {
            width: min(1000px, 92%);
            margin: 50px auto;
        }

        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
        }

        h1 {
            margin: 0;
        }

        .btn {
            display: inline-block;
            padding: 10px 16px;
            border-radius: 8px;
            text-decoration: none;
            border: none;
            cursor: pointer;
            font-size: 14px;
        }

        .btn-primary {
            background: #6d4aff;
            color: white;
        }

        .btn-view {
            background: #e8e4ff;
            color: #4c32c3;
        }

        .btn-edit {
            background: #fff3cd;
            color: #8a6500;
        }

        .btn-delete {
            background: #ffe2e2;
            color: #b42318;
        }

        .success {
            background: #dcfce7;
            color: #166534;
            padding: 12px 16px;
            border-radius: 8px;
            margin-bottom: 20px;
        }

        .task-card {
            background: white;
            padding: 22px;
            border-radius: 14px;
            margin-bottom: 15px;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.06);
        }

        .task-top {
            display: flex;
            justify-content: space-between;
            gap: 20px;
        }

        .task-title {
            margin: 0 0 8px;
            font-size: 20px;
        }

        .description {
            color: #6b7280;
            margin: 0 0 15px;
        }

        .status {
            display: inline-block;
            padding: 5px 10px;
            border-radius: 20px;
            font-size: 12px;
            text-transform: capitalize;
        }

        .pending {
            background: #fff3cd;
            color: #856404;
        }

        .completed {
            background: #dcfce7;
            color: #166534;
        }

        .actions {
            display: flex;
            gap: 8px;
            flex-wrap: wrap;
        }

        .actions form {
            margin: 0;
        }

        .empty {
            background: white;
            padding: 50px;
            text-align: center;
            border-radius: 14px;
            color: #6b7280;
        }
    </style>
</head>

<body>

<div class="container">

    <div class="header">
        <div>
            <h1>Task Manager</h1>
            <p>Manage your Laravel CRUD tasks.</p>
        </div>

        <a href="{{ route('tasks.create') }}" class="btn btn-primary">
            + Add Task
        </a>
    </div>

    @if(session('success'))
        <div class="success">
            {{ session('success') }}
        </div>
    @endif

    @forelse($tasks as $task)

        <div class="task-card">

            <div class="task-top">

                <div>
                    <h2 class="task-title">
                        {{ $task->title }}
                    </h2>

                    <p class="description">
                        {{ $task->description ?: 'No description provided.' }}
                    </p>

                    <span class="status {{ $task->status }}">
                        {{ $task->status }}
                    </span>
                </div>

                <div class="actions">

                    <a href="{{ route('tasks.show', $task) }}"
                       class="btn btn-view">
                        View
                    </a>

                    <a href="{{ route('tasks.edit', $task) }}"
                       class="btn btn-edit">
                        Edit
                    </a>

                    <form action="{{ route('tasks.destroy', $task) }}"
                          method="POST"
                          onsubmit="return confirm('Are you sure you want to delete this task?');">

                        @csrf
                        @method('DELETE')

                        <button type="submit" class="btn btn-delete">
                            Delete
                        </button>

                    </form>

                </div>

            </div>

        </div>

    @empty

        <div class="empty">
            <h2>No tasks yet</h2>
            <p>Create your first task to get started.</p>

            <a href="{{ route('tasks.create') }}" class="btn btn-primary">
                Create Task
            </a>
        </div>

    @endforelse

</div>

</body>
</html>
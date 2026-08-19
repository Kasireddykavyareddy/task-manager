<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Task</title>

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
            width: min(650px, 92%);
            margin: 50px auto;
        }

        .card {
            background: white;
            padding: 30px;
            border-radius: 16px;
            box-shadow: 0 5px 25px rgba(0, 0, 0, 0.07);
        }

        h1 {
            margin-top: 0;
        }

        .label {
            font-size: 12px;
            color: #6b7280;
            text-transform: uppercase;
            margin-top: 22px;
            margin-bottom: 6px;
            font-weight: bold;
        }

        .value {
            font-size: 16px;
            margin: 0;
        }

        .status {
            display: inline-block;
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 13px;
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

        .buttons {
            display: flex;
            gap: 10px;
            margin-top: 30px;
        }

        .btn {
            padding: 11px 18px;
            border-radius: 8px;
            text-decoration: none;
            font-size: 14px;
        }

        .btn-primary {
            background: #6d4aff;
            color: white;
        }

        .btn-secondary {
            background: #e5e7eb;
            color: #374151;
        }
    </style>
</head>

<body>

<div class="container">

    <div class="card">

        <h1>{{ $task->title }}</h1>

        <div class="label">
            Description
        </div>

        <p class="value">
            {{ $task->description ?: 'No description provided.' }}
        </p>

        <div class="label">
            Status
        </div>

        <span class="status {{ $task->status }}">
            {{ $task->status }}
        </span>

        <div class="label">
            Created
        </div>

        <p class="value">
            {{ $task->created_at->format('d M Y, h:i A') }}
        </p>

        <div class="buttons">

            <a href="{{ route('tasks.edit', $task) }}"
               class="btn btn-primary">
                Edit Task
            </a>

            <a href="{{ route('tasks.index') }}"
               class="btn btn-secondary">
                Back to Tasks
            </a>

        </div>

    </div>

</div>

</body>
</html>
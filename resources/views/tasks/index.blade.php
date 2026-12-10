
<!DOCTYPE html>
<html>
<head>
    <title>My Todo App</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f4f4;
            padding: 40px;
        }

        .container {
            width: 500px;
            margin: auto;
            background: white;
            padding: 25px;
            border-radius: 10px;
        }

        input {
            padding: 12px;
            width: 65%;
        }

        button {
            padding: 12px;
            background: #2563eb;
            color: white;
            border: none;
            cursor: pointer;
        }

        .task {
            display: flex;
            justify-content: space-between;
            padding: 15px 0;
            border-bottom: 1px solid #ddd;
        }

        .delete {
            background: #dc2626;
        }
    </style>
</head>

<body>

<div class="container">

    <h1>My Todo App</h1>

    <!-- Add Task -->
    <form action="{{ route('tasks.store') }}" method="POST">

        @csrf

        <input
            type="text"
            name="title"
            placeholder="Enter your task"
            required
        >

        <button type="submit">Add</button>

    </form>

    <h3>My Tasks</h3>

    <!-- Display Tasks -->
    @forelse($tasks as $task)

        <div class="task">

            <span>{{ $task->title }}</span>

            <form action="{{ route('tasks.destroy', $task->id) }}"
                  method="POST">

                @csrf
                @method('DELETE')

                <button class="delete" type="submit">
                    Delete
                </button>

            </form>

        </div>

    @empty

        <p>No tasks available. Add your first task!</p>

    @endforelse

</div>

</body>
</html>

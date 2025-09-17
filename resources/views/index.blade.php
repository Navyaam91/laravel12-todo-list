<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Simple To-Do List</title>
    <style>
        /* Reset */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        /* Container */
        .todo-container {
            width: 400px;
            margin: 50px auto;
            background: #f9f9f9;
            padding: 20px;
            border-radius: 12px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
        }

        /* Heading */
        .todo-container h1 {
            text-align: center;
            margin-bottom: 20px;
            color: #333;
        }

        /* Input Section */
        .todo-input {
            display: flex;
            justify-content: space-between;
            margin-bottom: 20px;
        }

        .todo-input input {
            flex: 1;
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 6px;
            outline: none;
        }

        .todo-input button {
            margin-left: 10px;
            padding: 10px 15px;
            background: #007bff;
            border: none;
            color: white;
            border-radius: 6px;
            cursor: pointer;
        }

        .todo-input button:hover {
            background: #0056b3;
        }

        /* Task List */
        .todo-list {
            list-style: none;
        }

        .todo-list li {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 10px;
            margin-bottom: 10px;
            background: white;
            border-radius: 6px;
            border: 1px solid #eee;
        }

        .todo-list li span {
            color: #444;
        }

        .todo-list li .delete {
            background: #dc3545;
            border: none;
            color: white;
            padding: 5px 10px;
            border-radius: 6px;
            cursor: pointer;
        }

        .todo-list li .delete:hover {
            background: #a71d2a;
        }
    </style>
</head>
<body>
    <div class="todo-container">
        <h1>My To-Do List</h1>

        <!-- Input Section -->
        <form class="todo-input" action="{{ route('tasks.store') }}" method="POST">
            @csrf
            <input type="text" name="title" placeholder="Enter a new task" required>
            <button type="submit">Add</button>
        </form>

        <!-- Task List -->
        <ul class="todo-list">
            @foreach($tasks as $task)
                <li>
                    <span>{{ $task->title }}</span>
                    <form action="{{ route('tasks.destroy', $task->id) }}" method="POST" style="margin:0;">
                        @csrf
                        @method('DELETE')
                        <button class="delete">✖</button>
                    </form>
                </li>
            @endforeach
        </ul>
    </div>
</body>
</html>

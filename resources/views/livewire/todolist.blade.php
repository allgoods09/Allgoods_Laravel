<div class="min-h-screen flex items-center justify-center bg-gray-900 text-white">
    <div class="w-full max-w-md px-6 py-8 bg-gray-800 rounded-lg shadow-lg text-center">
        <h1 class="text-2xl font-bold text-teal-400 mb-6">Todo List</h1>

        <div class="flex mb-6 space-x-2">
            <input type="text"
                   wire:model="todo"
                   wire:keydown.enter="addTodo"
                   placeholder="Add a new todo..."
                   class="flex-1 p-2 rounded bg-gray-700 text-white placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-teal-500">

            <button wire:click="addTodo"
                    class="px-4 py-2 bg-teal-500 hover:bg-teal-600 text-white rounded">
                Add
            </button>
        </div>

        <ul class="space-y-3">
            @foreach($todos as $i => $todo)
                <li class="flex items-center justify-between p-3 rounded bg-gray-700 shadow" wire:key="todo-{{ $i }}">
                    <button wire:click="toggleComplete({{ $i }})" class="flex-1 text-left">
                        <span class="block {{ $todo['completed'] ? 'line-through text-gray-400' : 'text-teal-200' }}">
                            {{ $todo['text'] }}
                        </span>
                    </button>

                    <button wire:click="deleteTodo({{ $i }})"
                            class="ml-4 text-red-500 hover:text-white hover:bg-red-600 rounded-full p-1 transition">
                        🗑️
                    </button>
                </li>
            @endforeach
        </ul>
    </div>
</div>

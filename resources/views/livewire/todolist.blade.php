<div>
    <input type="text" class="p-2 rounded-md bg-gray-800 hover:bg-gray-900 text-teal-200" wire:model="todo" wire:keydown.enter="addTodo" placeholder="Add a new todo..">
    <button class="p-2 bg-teal-500 hover:bg-gray-500 rounded-md text-white" wire:click="addTodo">Add Todo</button>
    <ul>
        @foreach($todos as $i => $todo)
            <li class="mt-2">
                <button wire:click="deleteTodo({{ $i }})" class="ml-1 text-sm text-red-500 hover:bg-red-500">🗑️</button>
                <button wire:click="toggleComplete({{ $i }})">
                    <span class="{{ $todo['completed'] ? 'line-through text-gray-400 bg-green-800' : '' }} p-2 rounded bg-gray-500 hover:bg-green-900 text-teal-200"">
                    {{ $todo['text'] }}
                </span>
                </button>
                {{-- <button wire:click="toggleComplete({{ $i }})" class="ml-2 text-sm text-blue-500">✔</button> --}}
                
            </li>
        @endforeach
    </ul>
</div>

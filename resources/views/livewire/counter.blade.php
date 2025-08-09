<div class="flex items-center justify-center space-x-6 p-4 bg-gray-800 rounded-lg shadow-md w-fit mx-auto">
    <button class="w-12 h-12 bg-teal-500 hover:bg-teal-600 text-white text-2xl rounded-full shadow transition"
            wire:click="increment">
        +
    </button>

    <p class="text-white text-5xl font-extrabold w-16 text-center">
        {{ $count }}
    </p>

    <button class="w-12 h-12 bg-red-500 hover:bg-red-600 text-white text-2xl rounded-full shadow transition"
            wire:click="decrement">
        –
    </button>
</div>

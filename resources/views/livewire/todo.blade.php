<div class="flex flex-col items-center justify-center min-h-screen bg-gray-900 p-4">
    <div class="flex w-80 space-x-2">
        <input
            type="text"
            class="flex-grow p-2 rounded-md bg-gray-800 text-pink-400 placeholder-pink-300"
            placeholder="Add a new todo"
            wire:model="todo"
        >
        <button
            class="px-4 py-2 bg-pink-100 hover:bg-pink-200 rounded-md text-pink-600 font-semibold transition-colors"
            wire:click="addTodo"
        >
            ADD TO DO
        </button>
    </div>

    <ol class="flex flex-col gap-2 mt-6 w-80">
        @foreach ($todos as $todoItem)
            <li class="p-2 text-pink-400 font-medium bg-gray-800 rounded-md">
                {{ $todoItem }}
            </li>
        @endforeach
    </ol>
</div>

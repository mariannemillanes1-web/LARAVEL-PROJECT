<div class="flex items-center justify-center space-x-10 min-h-screen bg-pink-900">
  <button
    class="p-6 bg-pink-600 hover:bg-pink-700 text-pink-100 rounded-md text-5xl font-bold transition-colors"
    wire:click="increment"
    aria-label="Increment"
  >
    +
  </button>

  <p class="text-pink-500 text-7xl font-extrabold hover:text-pink-400 hover:underline transition-colors select-none">
    {{ $count }}
  </p>

  <button
    class="p-6 bg-pink-600 hover:bg-pink-700 text-pink-100 rounded-md text-5xl font-bold transition-colors"
    wire:click="decrement"
    aria-label="Decrement"
  >
    -
  </button>
</div>

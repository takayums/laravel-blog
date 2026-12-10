@props(['title', 'active'])

<button class="px-4 py-2 border-2 border-black {{ $active ? 'bg-yellow-400 shadow-cs-md' : 'bg-white' }} uppercase">
    <p class="headline-sm">{{ $title }}</p>
</button>

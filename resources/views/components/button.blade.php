@php
    $variants = [
        'primary' => 'bg-primary text-thrid hover:bg-primary-hover',
        'secondary' => 'bg-gray-200 text-gray-800 hover:bg-gray-300',
        'success' => 'bg-green-600 text-white hover:bg-green-700',
        'danger' => 'bg-red-600 text-white hover:bg-red-700',
        'outline' => 'border border-blue-600 text-blue-600 hover:bg-blue-50',
        'ghost' => 'text-gray-700 hover:bg-gray-100',
    ];

    $sizes = [
        'xs' => 'px-2 py-1 text-xs gap-1 shadow-cs-sm',
        'sm' => 'px-3 py-1.5 text-sm gap-1.5 shadow-cs-sm',
        'md' => 'px-4 py-2 text-sm gap-2 shadow-cs-md',
        'lg' => 'px-5 py-2.5 text-base gap-2 shadow-cs-lg',
        'xl' => 'px-6 py-3 text-lg gap-2.5 shadow-cs-xl',
    ];

    $widths = [
        'auto' => 'w-auto',
        'full' => 'w-full',
    ];

    $classes = implode(' ', [
        'inline-flex items-center justify-center font-medium transition-transform duration-300 border-2 border-third hover:-translate-x-0.5 hover:-translate-y-0.5',
        $variants[$variant] ?? $variants['primary'],
        $sizes[$size] ?? $sizes['md'],
        $widths[$width] ?? 'w-auto',
        $disabled ? 'opacity-50 cursor-not-allowed' : '',
    ]);
@endphp

<button type="{{ $type }}" {{ $attributes->merge(['class' => $classes]) }} @disabled($disabled)>
    @if ($icon && $iconPosition === 'left')
        <x-dynamic-component :component="$icon" class="w-5 h-5" />
    @endif

    {{ $slot }}

    @if ($icon && $iconPosition === 'right')
        <x-dynamic-component :component="$icon" class="w-5 h-5" />
    @endif
</button>

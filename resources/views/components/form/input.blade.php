<div class="flex flex-col gap-1.5">
    @if ($label)
        <label for="{{ $name }}"
            class="font-medium text-base leading-none mb-1 capitalize">{{ $label }}</label>
    @endif
    <input type="{{ $type }}" name="{{ $name }}" value="{{ old($name, $attributes->get('value')) }}"
        placeholder="{{ $placeholder }}"
        {{ $attributes->merge(['class' => 'w-full px-3 py-2 border-2 focus:ring-2 focus:ring-offset-2']) }}>

    @if ($hint)
        <p class="text-sm text-gray-500">
            {{ $hint }}
        </p>
    @endif

    @error($name)
        <p class="text-sm text-red-500">
            {{ $message }}
        </p>
    @enderror
</div>

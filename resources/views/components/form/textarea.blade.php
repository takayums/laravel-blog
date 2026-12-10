<div class="flex flex-col gap-1.5">
    @if ($label)
        <label for="{{ $name }}"
            class="font-medium text-base leading-none mb-1 capitalize">{{ $label }}</label>
    @endif
    <textarea cols="50" name="{{ $name }}" value="{{ old($name, $attributes->get('value')) }}"
        placeholder="{{ $placeholder }}"
        {{ $attributes->merge(['class' => 'h-30 px-3 py-2 border-2 focus:ring-2 focus:ring-offset-2']) }}>
    </textarea>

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

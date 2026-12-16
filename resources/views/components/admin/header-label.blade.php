@props(['label' => 'label header', 'title' => 'Title Header', 'description' => 'Lorem ipsum dot amet'])

{{-- Header Page --}}
<div class="flex items-center justify-between">
    <div class="space-y-2">
        <p
            class="font-jetbrains font-bold text-xs uppercase px-2.5 py-1 border-2 border-third shadow-cs-sm inline-block">
            {{ $label }}</p>
        <h1 class="font-bold uppercase text-3xl">{{ $title }}</h1>
        <p class="font-normal text-sm text-gray-600">{{ $description }}</p>
    </div>
</div>
{{-- End Header Page --}}

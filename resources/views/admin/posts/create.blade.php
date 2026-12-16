@extends('layouts.admin')

@section('content')
    {{-- Header Page --}}
    <div class="flex items-center justify-between">
        <div class="space-y-2">
            <p
                class="font-jetbrains font-bold text-xs uppercase px-2.5 py-1 border-2 border-third shadow-cs-sm inline-block">
                Create Post Form</p>
            <h1 class="font-bold uppercase text-3xl">CREATE POST</h1>
            <p class="font-normal text-sm text-gray-600">
                Manage publication workflows, review pending drafts, and inspect platform velocity across all
                active editorial channels.
            </p>
        </div>
        <div class="flex gap-4">
            <x-button>export to csv</x-button>
            <x-button><a href="{{ route('admin.v1.posts.create') }}">create post</a></x-button>
        </div>
    </div>
    {{-- Header Page --}}

    <div class="max-w-3xl mx-auto p-4 sm:p-6 lg:p-8 shadow-cs-lg border-2 border-third">
        <form class="space-y-4">
            <div>
                <x-form.input name="title" label="Judul Blog" type="text" placeholder="Masukkan judul blog" />
            </div>
            <div>
                <x-form.input name="title" label="Judul Blog" type="text" placeholder="Masukkan judul blog" />
            </div>
            <div>
                <x-form.input name="title" label="Judul Blog" type="text" placeholder="Masukkan judul blog" />
            </div>
            <div>
                <x-form.input name="title" label="Judul Blog" type="text" placeholder="Masukkan judul blog" />
            </div>

        </form>
    </div>
@endsection

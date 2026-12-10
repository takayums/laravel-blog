<x-layout>
    <div class="space-y-10 mx-auto container px-4 sm:px-8">
        <h1>Create Post</h1>
        <div class="max-w-md mx-auto">
            <form action="{{ route('posts.store') }}" method="POST" class="border-2 p-4 space-y-4">
                @csrf
                <x-form.input name="title" label="title" type="text" placeholder="Masukkan Title" required />
                <x-form.input name="excerpt" label="excerpt" type="excerpt" placeholder="Masukkan Excerpt" required />
                <x-form.input name="featured_image" label="Picture" type="file" class="w-60" required />
                <x-form.textarea name="content" label="Content" placeholder="Masukkan Content" />
                <!-- title, excerpt, content, img, status, published_at -->
                <x-button type="submit"><span>Submit</span></x-button>

            </form>
        </div>
    </div>
</x-layout>

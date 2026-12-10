<x-layout>

    <section id="home" class="border-b-2 border-black py-10">
        <div class="space-y-10 mx-auto container px-4 sm:px-8">
            <h1>Posts</h1>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5">
                @foreach ($posts as $post)
                    <x-card-post :post="$post" />
                @endforeach

            </div>
        </div>
    </section>
</x-layout>

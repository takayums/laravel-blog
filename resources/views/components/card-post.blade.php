@props(['post'])

<article
    class="bg-white border-2 border-black flex flex-col cursor-pointer w-full shadow-cs-lg hover:shadow-cs-xl transition-transform duration-300 hover:-translate-y-0.5 hover:-translate-x-0.5">
    {{-- image banner --}}
    <div class="relative border-b-2">
        <div class="absolute top-3 left-3 z-10 gap-1 flex items-center justify-between mb-3">
            <span class="border-2 font-jetbrains border-third bg-white px-2 py-1 text-xs font-bold tracking-wider">
                REVIEW
            </span>
            <span class="border-2 font-jetbrains border-third bg-primary px-2 py-1 text-xs font-bold tracking-wider">
                DESIGN
            </span>
        </div>

        <div class="aspect-video w-full overflow-hidden bg-gray-200">
            <img src="https://images.unsplash.com/photo-1507238691740-187a5b1d37b8?w=1200"
                alt="Swiss grid design editorial"
                class="h-full w-full object-cover object-center transition-transform duration-500 group-hover:scale-105" />
        </div>
        <span class="absolute bottom-3 right-3 bg-third px-3 py-1 font-mono text-lg font-bold text-white">
            #01
        </span>
    </div>


    <div class="p-5 sm:p-6">
        <!-- Volume -->
        <p class="mb-3 font-jetbrains text-sm font-medium tracking-widest text-gray-600">
            VOL. 26 <span class="mx-1">•</span> SWISS SPEC 1968
        </p>
        <!-- Title -->
        <h2 class="mb-3 text-lg font-bold leading-tight tracking-tight font-space text-third sm:text-[21px]">
            Why Swiss Grid Systems Still Anchor Modern Web Layouts
        </h2>
        <!-- Description -->
        <p class="line-clamp-3 font-inter text-[14px] text-gray-400 leading-6 sm:text-base">
            Exploring how strict mathematical proportions,
            baseline grids, and clear typographic hierarchy
            keep dense interfaces readable across viewports
            and digital experiences.
        </p>
    </div>

    <!-- Author -->
    <div class="flex flex-wrap items-center justify-between gap-3 border-t border-[#20252b] px-5 py-3 sm:px-6">

        <div class="flex items-center gap-2">
            <span
                class="flex size-7 items-center justify-center border border-[#20252b] bg-[#f5bd16] font-mono text-xs font-bold">
                ER
            </span>

            <span class="font-mono text-sm font-semibold tracking-wide text-[#20252b]">
                Elena Rostova
            </span>
        </div>

        <time class="font-mono text-sm tracking-wide text-slate-600">
            Nov 18, 2026
        </time>

    </div>

    <!-- Footer -->
    <div class="flex flex-wrap items-center justify-between gap-3 border-t border-gray-200 px-5 py-3 sm:px-6">

        <p class="font-mono text-xs font-semibold tracking-wider text-slate-600 sm:text-sm">
            4 min read <span class="mx-1">•</span> 18,430 views
        </p>

        <a href="#"
            class="inline-flex items-center gap-2 text-sm font-bold text-[#20252b] transition-colors hover:text-amber-600">
            READ STORY
            <span aria-hidden="true">→</span>
        </a>

    </div>

</article>

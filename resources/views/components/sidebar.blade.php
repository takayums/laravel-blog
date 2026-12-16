<div class="w-full h-full flex flex-col shrink-0">
    <div class="flex h-16 items-center gap-2 border-b-2 border-third px-6">
        <span class="flex h-8 w-8 items-center justify-center border-2 shadow-cs-md bg-primary">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"
                stroke-linejoin="round" class="h-5 w-5">
                <path d="M3 3v18h18" />
                <path d="m19 9-5 5-4-4-3 3" />
            </svg>
        </span>
        <span class="text-lg font-semibold font-space tracking-tight">TAKABLOG</span>
    </div>

    <nav class="h-full flex-1 flex flex-col gap-2 px-3 py-4">
        <a href="#" class="px-2 text-xs font-space font-bold text-gray-500 py-2">MAIN CONSOLE</a>
        <a href="{{ route('admin.v1.dashboard') }}"
            class="flex flex-row gap-4 items-center justify-start px-3 py-2 border-2 {{ request()->routeIs('admin.v1.dashboard') ? 'shadow-cs-lg bg-primary text-third' : 'border-white bg-white' }}">
            <span>
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                    stroke="currentColor" class="size-6">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="M3.75 6A2.25 2.25 0 0 1 6 3.75h2.25A2.25 2.25 0 0 1 10.5 6v2.25a2.25 2.25 0 0 1-2.25 2.25H6a2.25 2.25 0 0 1-2.25-2.25V6ZM3.75 15.75A2.25 2.25 0 0 1 6 13.5h2.25a2.25 2.25 0 0 1 2.25 2.25V18a2.25 2.25 0 0 1-2.25 2.25H6A2.25 2.25 0 0 1 3.75 18v-2.25ZM13.5 6a2.25 2.25 0 0 1 2.25-2.25H18A2.25 2.25 0 0 1 20.25 6v2.25A2.25 2.25 0 0 1 18 10.5h-2.25a2.25 2.25 0 0 1-2.25-2.25V6ZM13.5 15.75a2.25 2.25 0 0 1 2.25-2.25H18a2.25 2.25 0 0 1 2.25 2.25V18A2.25 2.25 0 0 1 18 20.25h-2.25A2.25 2.25 0 0 1 13.5 18v-2.25Z" />
                </svg>
            </span>
            <span class="font-space font-bold text-sm">DASHBOARD</span>

        </a>
        <a href="{{ route('admin.v1.posts.index') }}"
            class="flex flex-row gap-4 items-center justify-start px-3 py-2 border-2 {{ request()->routeIs('admin.v1.posts.*') ? 'shadow-cs-lg bg-primary text-third' : 'border-white bg-white' }}">
            <span>
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                    stroke="currentColor" class="size-6">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="M19.5 14.25v-2.625a3.375 3.375 0 0 0-3.375-3.375h-1.5A1.125 1.125 0 0 1 13.5 7.125v-1.5a3.375 3.375 0 0 0-3.375-3.375H8.25m0 12.75h7.5m-7.5 3H12M10.5 2.25H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 0 0-9-9Z" />
                </svg>
            </span>
            <span class="font-space font-bold text-sm">POST</span>
        </a>
        <a href="{{ route('admin.v1.category.index') }}"
            class="flex flex-row gap-4 items-center justify-start px-3 py-2 border-2 {{ request()->routeIs('admin.v1.category.*') ? 'shadow-cs-lg bg-primary text-third' : 'border-white bg-white' }}">
            <span>
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                    stroke="currentColor" class="size-6">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="M6 6.878V6a2.25 2.25 0 0 1 2.25-2.25h7.5A2.25 2.25 0 0 1 18 6v.878m-12 0c.235-.083.487-.128.75-.128h10.5c.263 0 .515.045.75.128m-12 0A2.25 2.25 0 0 0 4.5 9v.878m13.5-3A2.25 2.25 0 0 1 19.5 9v.878m0 0a2.246 2.246 0 0 0-.75-.128H5.25c-.263 0-.515.045-.75.128m15 0A2.25 2.25 0 0 1 21 12v6a2.25 2.25 0 0 1-2.25 2.25H5.25A2.25 2.25 0 0 1 3 18v-6c0-.98.626-1.813 1.5-2.122" />
                </svg>
            </span>
            <span class="font-space font-bold text-sm">CATEGORY</span>
        </a>
        <a href="{{ route('admin.v1.tags.index') }}"
            class="flex flex-row gap-4 items-center justify-start px-3 py-2 border-2 {{ request()->routeIs('admin.v1.tags.*') ? 'shadow-cs-lg bg-primary text-third' : 'border-white bg-white' }}">
            <span>
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                    stroke="currentColor" class="size-6">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="M9.568 3H5.25A2.25 2.25 0 0 0 3 5.25v4.318c0 .597.237 1.17.659 1.591l9.581 9.581c.699.699 1.78.872 2.607.33a18.095 18.095 0 0 0 5.223-5.223c.542-.827.369-1.908-.33-2.607L11.16 3.66A2.25 2.25 0 0 0 9.568 3Z" />
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 6h.008v.008H6V6Z" />
                </svg>
            </span>
            <span class="font-space font-bold text-sm">TAGS</span>
        </a>
        <a href="{{ route('admin.v1.users.index') }}"
            class="flex flex-row gap-4 items-center justify-start px-3 py-2 border-2 {{ request()->routeIs('admin.v1.users.*') ? 'shadow-cs-lg bg-primary text-third' : 'border-white bg-white' }}">
            <span>
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                    stroke="currentColor" class="size-6">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="M15 19.128a9.38 9.38 0 0 0 2.625.372 9.337 9.337 0 0 0 4.121-.952 4.125 4.125 0 0 0-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 0 1 8.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0 1 11.964-3.07M12 6.375a3.375 3.375 0 1 1-6.75 0 3.375 3.375 0 0 1 6.75 0Zm8.25 2.25a2.625 2.625 0 1 1-5.25 0 2.625 2.625 0 0 1 5.25 0Z" />
                </svg>
            </span>
            <span class="font-space font-bold text-sm">USER</span>
        </a>

        <a href="#" class="mt-auto items-center border-2 border-third flex gap-2.5 p-2 bg-white">
            <span
                class="bg-primary border size-8 font-bold font-space text-xs flex items-center justify-center">TB</span>
            <span class="flex flex-col">
                <p class="text-xs capitalize font-bold">
                    asraf takayuma
                </p>
                <p class="text-xs font-normal">
                    programmer
                </p>
            </span>
            <span class="ml-auto">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                    stroke="currentColor" class="size-6">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="M15.75 9V5.25A2.25 2.25 0 0 0 13.5 3h-6a2.25 2.25 0 0 0-2.25 2.25v13.5A2.25 2.25 0 0 0 7.5 21h6a2.25 2.25 0 0 0 2.25-2.25V15m3 0 3-3m0 0-3-3m3 3H9" />
                </svg>
            </span>
        </a>
    </nav>
</div>

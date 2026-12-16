@extends('layouts.admin')

@section('content')
    {{-- Header Page --}}
    <div class="flex items-center justify-between">
        <div class="space-y-2">
            <p
                class="font-jetbrains font-bold text-xs uppercase px-2.5 py-1 border-2 border-third shadow-cs-sm inline-block">
                admin dan editor view
            </p>
            <h1 class="font-bold uppercase text-3xl">DASHBOARD</h1>
            <p class="font-normal text-sm text-gray-600">
                Manage publication workflows, review pending drafts, and inspect platform velocity across all
                active editorial channels.
            </p>
        </div>
        <div class="flex gap-4">
            <x-button>export to csv</x-button>
            <x-button>create post</x-button>
        </div>
    </div>
    {{-- End Header Page --}}


    {{-- Stats --}}
    <div class="grid gap-5 lg:grid-cols-4 md:grid-cols-2 grid-cols-1">
        <article class="p-5 border-2 border-third shadow-cs-lg">
            <div class="flex justify-between items-center pb-3 mb-2">
                <p class="font-bold text-[22px]">
                    Total Articel
                </p>
                <span class="size-8 border-2 border-third flex items-center justify-center">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                        stroke="currentColor" class="size-4">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M19.5 14.25v-2.625a3.375 3.375 0 0 0-3.375-3.375h-1.5A1.125 1.125 0 0 1 13.5 7.125v-1.5a3.375 3.375 0 0 0-3.375-3.375H8.25M9 16.5v.75m3-3v3M15 12v5.25m-4.5-15H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 0 0-9-9Z" />
                    </svg>
                </span>
            </div>
            <h3 class="font-bold text-4xl">48</h3>
        </article>
        <article class="p-5 border-2 border-third shadow-cs-lg">
            <div class="flex justify-between items-center pb-3 mb-2">
                <p class="font-bold text-[22px]">Published Post</p>
                <span class="size-8 border-2 border-third flex items-center justify-center">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                        stroke="currentColor" class="size-4">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                    </svg>
                </span>
            </div>
            <h3 class="font-bold text-4xl">48</h3>
        </article>
        <article class="p-5 border-2 border-third shadow-cs-lg">
            <div class="flex justify-between items-center pb-3 mb-2">
                <p class="font-bold text-[22px]">Pending & Draft</p>
                <span class="size-8 border-2 border-third flex items-center justify-center">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                        stroke="currentColor" class="size-4">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M12 6v6h4.5m4.5 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                    </svg>
                </span>
            </div>
            <h3 class="font-bold text-4xl">48</h3>
        </article>
        <article class="p-5 border-2 border-third shadow-cs-lg">
            <div class="flex justify-between items-center pb-3 mb-2">
                <p class="font-bold text-[22px]">Total Views</p>
                <span class="size-8 border-2 border-third flex items-center justify-center">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                        stroke="currentColor" class="size-4">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M2.036 12.322a1.012 1.012 0 0 1 0-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178Z" />
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                    </svg>
                </span>
            </div>
            <h3 class="font-bold text-4xl">48</h3>
        </article>
    </div>
    {{-- End Stats --}}

    {{-- Table Post --}}
    <div class="relative overflow-x-auto bg-white border-2 border-third shadow-cs-lg">
        <table class="w-full w-min-175 text-sm text-left font-jetbrains">
            <thead class="border-b-2 border-third bg-gray-200">
                <tr>
                    <th class="p-3 font-bold">Title</th>
                    <th class="p-3 font-bold">Status</th>
                    <th class="p-3 font-bold">Category</th>
                    <th class="p-3 font-bold">Author</th>
                    <th class="p-3 font-bold">Stats</th>
                    <th class="p-3 font-bold">Actions</th>
                </tr>
            </thead>
            <tbody>
                <tr class="border-b-2 hover:bg-primary-hover">
                    <th class="p-3 text-sm whitespace-nowrap">Title blogs</th>
                    <td class="p-3 whitespace-nowrap">Design</td>
                    <td class="p-3 whitespace-nowrap">Pending</td>
                    <td class="p-3 whitespace-nowrap">Elena</td>
                    <td class="p-3 whitespace-nowrap">18, 200 views</td>
                    <td class="p-3 whitespace-nowrap">
                        <div class="flex items-center gap-2">
                            <button class="text-blue-500">Edit</button>
                            <button class="text-red-500">Delete</button>
                        </div>
                    </td>
                </tr>
                <tr class="border-b-2 hover:bg-primary-hover">
                    <th class="p-3 text-sm whitespace-nowrap">Title blogs</th>
                    <td class="p-3 whitespace-nowrap">Design</td>
                    <td class="p-3 whitespace-nowrap">Pending</td>
                    <td class="p-3 whitespace-nowrap">Elena</td>
                    <td class="p-3 whitespace-nowrap">18, 200 views</td>
                    <td class="p-3 whitespace-nowrap">
                        <div class="flex items-center gap-2">
                            <button class="text-blue-500">Edit</button>
                            <button class="text-red-500">Delete</button>
                        </div>
                    </td>
                </tr>
                <tr class="border-b-2 hover:bg-primary-hover">
                    <th class="p-3 text-sm whitespace-nowrap">Title blogs</th>
                    <td class="p-3 whitespace-nowrap">Design</td>
                    <td class="p-3 whitespace-nowrap">Pending</td>
                    <td class="p-3 whitespace-nowrap">Elena</td>
                    <td class="p-3 whitespace-nowrap">18, 200 views</td>
                    <td class="p-3 whitespace-nowrap">
                        <div class="flex items-center gap-2">
                            <button class="text-blue-500">Edit</button>
                            <button class="text-red-500">Delete</button>
                        </div>
                    </td>
                </tr>
                <tr class="border-b-2 hover:bg-primary-hover">
                    <th class="p-3 text-sm whitespace-nowrap">Title blogs</th>
                    <td class="p-3 whitespace-nowrap">Design</td>
                    <td class="p-3 whitespace-nowrap">Pending</td>
                    <td class="p-3 whitespace-nowrap">Elena</td>
                    <td class="p-3 whitespace-nowrap">18, 200 views</td>
                    <td class="p-3 whitespace-nowrap">
                        <div class="flex items-center gap-2">
                            <button class="text-blue-500">Edit</button>
                            <button class="text-red-500">Delete</button>
                        </div>
                    </td>
                </tr>
                <tr class="border-b-2 hover:bg-primary-hover">
                    <th class="p-3 text-sm whitespace-nowrap">Title blogs</th>
                    <td class="p-3 whitespace-nowrap">Design</td>
                    <td class="p-3 whitespace-nowrap">Pending</td>
                    <td class="p-3 whitespace-nowrap">Elena</td>
                    <td class="p-3 whitespace-nowrap">18, 200 views</td>
                    <td class="p-3 whitespace-nowrap">
                        <div class="flex items-center gap-2">
                            <button class="text-blue-500">Edit</button>
                            <button class="text-red-500">Delete</button>
                        </div>
                    </td>
                </tr>

                <tr class="border-b-2 hover:bg-primary-hover">
                    <th class="p-3 text-sm whitespace-nowrap">Title blogs</th>
                    <td class="p-3 whitespace-nowrap">Design</td>
                    <td class="p-3 whitespace-nowrap">Pending</td>
                    <td class="p-3 whitespace-nowrap">Elena</td>
                    <td class="p-3 whitespace-nowrap">18, 200 views</td>
                    <td class="p-3 whitespace-nowrap">
                        <div class="flex items-center gap-2">
                            <button class="text-blue-500">Edit</button>
                            <button class="text-red-500">Delete</button>
                        </div>
                    </td>
                </tr>

                <tr class="border-b-2 hover:bg-primary-hover">
                    <th class="p-3 text-sm whitespace-nowrap">Title blogs</th>
                    <td class="p-3 whitespace-nowrap">Design</td>
                    <td class="p-3 whitespace-nowrap">Pending</td>
                    <td class="p-3 whitespace-nowrap">Elena</td>
                    <td class="p-3 whitespace-nowrap">18, 200 views</td>
                    <td class="p-3 whitespace-nowrap">
                        <div class="flex items-center gap-2">
                            <button class="text-blue-500">Edit</button>
                            <button class="text-red-500">Delete</button>
                        </div>
                    </td>
                </tr>

                <tr class="border-b-2 hover:bg-primary-hover">
                    <th class="p-3 text-sm whitespace-nowrap">Title blogs</th>
                    <td class="p-3 whitespace-nowrap">Design</td>
                    <td class="p-3 whitespace-nowrap">Pending</td>
                    <td class="p-3 whitespace-nowrap">Elena</td>
                    <td class="p-3 whitespace-nowrap">18, 200 views</td>
                    <td class="p-3 whitespace-nowrap">
                        <div class="flex items-center gap-2">
                            <button class="text-blue-500">Edit</button>
                            <button class="text-red-500">Delete</button>
                        </div>
                    </td>
                </tr>

                <tr class="border-b-2 hover:bg-primary-hover">
                    <th class="p-3 text-sm whitespace-nowrap">Title blogs</th>
                    <td class="p-3 whitespace-nowrap">Design</td>
                    <td class="p-3 whitespace-nowrap">Pending</td>
                    <td class="p-3 whitespace-nowrap">Elena</td>
                    <td class="p-3 whitespace-nowrap">18, 200 views</td>
                    <td class="p-3 whitespace-nowrap">
                        <div class="flex items-center gap-2">
                            <button class="text-blue-500">Edit</button>
                            <button class="text-red-500">Delete</button>
                        </div>
                    </td>
                </tr>
                <tr class="border-b-2 hover:bg-primary-hover">
                    <th class="p-3 text-sm whitespace-nowrap">Title blogs</th>
                    <td class="p-3 whitespace-nowrap">Design</td>
                    <td class="p-3 whitespace-nowrap">Pending</td>
                    <td class="p-3 whitespace-nowrap">Elena</td>
                    <td class="p-3 whitespace-nowrap">18, 200 views</td>
                    <td class="p-3 whitespace-nowrap">
                        <div class="flex items-center gap-2">
                            <button class="text-blue-500">Edit</button>
                            <button class="text-red-500">Delete</button>
                        </div>
                    </td>
                </tr>
                <tr class="border-b-2 hover:bg-primary-hover">
                    <th class="p-3 text-sm whitespace-nowrap">Title blogs</th>
                    <td class="p-3 whitespace-nowrap">Design</td>
                    <td class="p-3 whitespace-nowrap">Pending</td>
                    <td class="p-3 whitespace-nowrap">Elena</td>
                    <td class="p-3 whitespace-nowrap">18, 200 views</td>
                    <td class="p-3 whitespace-nowrap">
                        <div class="flex items-center gap-2">
                            <button class="text-blue-500">Edit</button>
                            <button class="text-red-500">Delete</button>
                        </div>
                    </td>
                </tr>
                <tr class="border-b-2 hover:bg-primary-hover">
                    <th class="p-3 text-sm whitespace-nowrap">Title blogs</th>
                    <td class="p-3 whitespace-nowrap">Design</td>
                    <td class="p-3 whitespace-nowrap">Pending</td>
                    <td class="p-3 whitespace-nowrap">Elena</td>
                    <td class="p-3 whitespace-nowrap">18, 200 views</td>
                    <td class="p-3 whitespace-nowrap">
                        <div class="flex items-center gap-2">
                            <button class="text-blue-500">Edit</button>
                            <button class="text-red-500">Delete</button>
                        </div>
                    </td>
                </tr>
                <tr class="border-b-2 hover:bg-primary-hover">
                    <th class="p-3 text-sm whitespace-nowrap">Title blogs</th>
                    <td class="p-3 whitespace-nowrap">Design</td>
                    <td class="p-3 whitespace-nowrap">Pending</td>
                    <td class="p-3 whitespace-nowrap">Elena</td>
                    <td class="p-3 whitespace-nowrap">18, 200 views</td>
                    <td class="p-3 whitespace-nowrap">
                        <div class="flex items-center gap-2">
                            <button class="text-blue-500">Edit</button>
                            <button class="text-red-500">Delete</button>
                        </div>
                    </td>
                </tr>
                <tr class="border-b-2 hover:bg-primary-hover">
                    <th class="p-3 text-sm whitespace-nowrap">Title blogs</th>
                    <td class="p-3 whitespace-nowrap">Design</td>
                    <td class="p-3 whitespace-nowrap">Pending</td>
                    <td class="p-3 whitespace-nowrap">Elena</td>
                    <td class="p-3 whitespace-nowrap">18, 200 views</td>
                    <td class="p-3 whitespace-nowrap">
                        <div class="flex items-center gap-2">
                            <button class="text-blue-500">Edit</button>
                            <button class="text-red-500">Delete</button>
                        </div>
                    </td>
                </tr>
            </tbody>
        </table>
    </div>
    {{-- End Table Post --}}
@endsection

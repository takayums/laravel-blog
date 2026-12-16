@extends('layouts.admin');

@section('content')
    {{-- Header Page --}}
    <div class="flex items-center justify-between">
        <div class="space-y-2">
            <p
                class="font-jetbrains font-bold text-xs uppercase px-2.5 py-1 border-2 border-third shadow-cs-sm inline-block">
                post dan editor view
            </p>
            <h1 class="font-bold uppercase text-3xl">POST</h1>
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

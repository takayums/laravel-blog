@extends('layouts.admin');

@section('content')
    <x-admin.header-label label="Tags label" title="Tags" />

    <div class="grid gap-5 sm:grid-cols-3 grid-cols-1">
        <div class="col-span-2">
            <div class="flex gap-4 border-2 border-third shadow-cs-lg p-4">
                <div class="w-full">
                    <x-form.input class="w-full" name="search" placeholder="Search tags" />
                </div>
                <x-button>Search</x-button>
            </div>

            {{-- Table Post --}}
            <div class="relative overflow-x-auto bg-white border-2 border-third shadow-cs-lg">
                <table class="w-full w-min-175 table-fixed text-sm text-left font-jetbrains">
                    <thead class="border-b-2 border-third bg-gray-200">
                        <tr>
                            <th class="p-3 font-bold">Tags</th>
                            <th class="p-3 font-bold">Slug</th>
                            <th class="p-3 font-bold text-center">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr class="border-b-2 hover:bg-primary-hover">
                            <th class="p-3 text-sm whitespace-nowrap"><x-badge title="laravel" /></th>
                            <td class="p-3 whitespace-nowrap">Design</td>
                            <td class="p-3 whitespace-nowrap flex justify-center">
                                <div class="flex items-center gap-2">
                                    <x-button variant="success"><i class="ri-pencil-line"></i></x-button>
                                    <x-button variant="secondary"><i class="ri-eye-line"></i></x-button>
                                    <x-button variant="danger"><i class="ri-delete-bin-6-line"></i></x-button>
                                </div>
                            </td>
                        </tr>
                        <tr class="border-b-2 hover:bg-primary-hover">
                            <th class="p-3 text-sm whitespace-nowrap"><x-badge title="laravel" /></th>
                            <td class="p-3 whitespace-nowrap">Elena</td>
                            <td class="p-3 whitespace-nowrap justify-center flex">
                                <div class="flex items-center gap-2">
                                    <x-button variant="success"><i class="ri-pencil-line"></i></x-button>
                                    <x-button variant="secondary"><i class="ri-eye-line"></i></x-button>
                                    <x-button variant="danger"><i class="ri-delete-bin-6-line"></i></x-button>
                                </div>
                            </td>
                        </tr>
                        <tr class="border-b-2 hover:bg-primary-hover">
                            <th class="p-3 text-sm whitespace-nowrap"><x-badge title="laravel" /></th>
                            <td class="p-3 whitespace-nowrap">Elena</td>
                            <td class="p-3 whitespace-nowrap flex justify-center">
                                <div class="flex items-center gap-2">
                                    <x-button variant="success"><i class="ri-pencil-line"></i></x-button>
                                    <x-button variant="secondary"><i class="ri-eye-line"></i></x-button>
                                    <x-button variant="danger"><i class="ri-delete-bin-6-line"></i></x-button>
                                </div>
                            </td>
                        </tr>
                        <tr class="border-b-2 hover:bg-primary-hover">
                            <th class="p-3 text-sm whitespace-nowrap"><x-badge title="laravel" /></th>
                            <td class="p-3 whitespace-nowrap">Elena</td>
                            <td class="p-3 whitespace-nowrap flex justify-center">
                                <div class="flex items-center gap-2">
                                    <x-button variant="success"><i class="ri-pencil-line"></i></x-button>
                                    <x-button variant="secondary"><i class="ri-eye-line"></i></x-button>
                                    <x-button variant="danger"><i class="ri-delete-bin-6-line"></i></x-button>
                                </div>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
            {{-- End Table Post --}}
        </div>
        <div class="col-span-1 h-fit border-2 border-third shadow-cs-lg">
            <div class="p-4 bg-primary border-b-2 border-third flex justify-between items-center">
                <h3 class="font-bold text-lg">Add Tags</h3>
                <i class="ri-function-add-line text-lg"></i>
            </div>

            <div class="px-4 py-5">
                <form class="space-y-3">
                    <x-form.input name="tags" label="Tag Name" placeholder="Tags Name" />
                    <x-form.input name="slug" label="Slug" placeholder="Slug" />
                    <x-button class="w-full mt-4"><span class="font-semibold">Save Category</span></x-button>
                </form>
            </div>
        </div>
    </div>
@endsection

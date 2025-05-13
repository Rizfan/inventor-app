@can('Manage Categories')
<x-main-layout>
    <x-slot name="header">
        {{ __('Categories') }}
    </x-slot>

    <div class="relative overflow-hidden flex flex-col min-w-0 break-words bg-white shadow-soft-xl rounded-2xl bg-clip-border">
        <div class="flex-auto p-4">
            <div class="flex w-auto justify-between flex-row">
                <div class="flex-auto ">

                    <h5 class="text-gray-500 uppercase font-bold text-xs">Overview</h5>
                    <h2 class="text-xl font-bold">
                        Categories
                    </h2>
                </div>

                @can('Create Category')
                <div class="flex gap-2">
                    <a href="{{ route('categories.create') }}">
                        <x-button>
                            Add Category
                        </x-button>
                    </a>
                </div>
                @endcan

            </div>
        </div>

        <!-- table Users -->
        <x-table>
            <x-slot name="thead">

                <thead class="align-bottom text-center ">
                    <tr>
                        <th class="px-6 py-3 font-semibold capitalize align-middle bg-transparent border-b border-gray-200 border-solid shadow-none tracking-none whitespace-nowrap text-slate-400 text-center">#</th>
                        <th class="px-6 py-3 font-semibold capitalize align-middle bg-transparent border-b border-gray-200 border-solid shadow-none tracking-none whitespace-nowrap text-slate-400 text-center ">Name</th>
                        <th class="px-6 py-3 font-semibold capitalize align-middle bg-transparent border-b border-gray-200 border-solid shadow-none tracking-none whitespace-nowrap text-slate-400 text-center ">Description</th>
                        <th class="px-6 py-3 font-semibold capitalize align-middle bg-transparent border-b border-gray-200 border-solid shadow-none tracking-none whitespace-nowrap text-slate-400 text-center ">Option</th>
                    </tr>
                </thead>
            </x-slot>
            <x-slot name="tbody">

                <tbody>
                    @foreach($categories as $category)
                    <tr>
                        <td class="p-2 align-middle bg-transparent border-b whitespace-nowrap shadow-transparent">
                            <h6 class="mb-0 leading-normal text-sm">
                                {{$loop->iteration}}
                            </h6>
                        </td>
                        <td class="p-2 align-middle bg-transparent border-b whitespace-nowrap shadow-transparent">
                            <a href="{{route('categories.show',$category)}}">
                                
                            <h6 class="mb-0 leading-normal text-sm">
                                {{$category->name}}
                            </h6>
                            </a>
                        </td>
                        <td class="p-2 align-middle bg-transparent border-b whitespace-nowrap shadow-transparent">
                            <h6 class="mb-0 leading-normal text-sm">
                                {{$category->description}}
                            </h6>
                        </td>
                        <td class="p-2 align-middle bg-transparent border-b whitespace-nowrap shadow-transparent">
                            @can('Edit Category')
                            <a href="{{route('categories.edit', $category->id)}}">
                                <x-small-button color="success" type="button" class="mb-0 leading-normal text-sm">
                                    <i class="fa-solid fa-pen-to-square"></i>
                                </x-small-button>
                            </a>
                            @endcan
                            @can('Delete Category')
                            <a href="{{route('categories.destroy', $category->id)}}" data-confirm-delete="true">
                                <x-small-button color="danger" type="button" class="mb-0 leading-normal text-sm">
                                    <i class="fa-solid fa-trash-can"></i>
                                </x-small-button>
                            </a>
                            @endcan
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </x-slot>
        </x-table>

    </div>

</x-main-layout>
@endcan
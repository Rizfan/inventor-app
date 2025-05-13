@can('Manage Items')
<x-main-layout>
    <x-slot name="header">
        {{ __('Items') }}
    </x-slot>

    <div class="relative overflow-hidden flex flex-col min-w-0 break-words bg-white shadow-soft-xl rounded-2xl bg-clip-border">
        <div class="flex-auto p-4">
            <div class="flex w-auto justify-between flex-row">
                <div class="flex-auto ">

                    <h5 class="text-gray-500 uppercase font-bold text-xs">Overview</h5>
                    <h2 class="text-xl font-bold">
                        Items
                    </h2>
                </div>

                @can('Create Item')
                <div class="flex gap-2">
                    <a href="{{ route('items.create') }}">
                        <x-button>
                            Add Item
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
                        <th class="px-6 py-3 font-semibold capitalize align-middle bg-transparent border-b border-gray-200 border-solid shadow-none tracking-none whitespace-nowrap text-slate-400 text-center ">Category</th>
                        <th class="px-6 py-3 font-semibold capitalize align-middle bg-transparent border-b border-gray-200 border-solid shadow-none tracking-none whitespace-nowrap text-slate-400 text-center ">Name</th>
                        <th class="px-6 py-3 font-semibold capitalize align-middle bg-transparent border-b border-gray-200 border-solid shadow-none tracking-none whitespace-nowrap text-slate-400 text-center ">Stock</th>
                        <th class="px-6 py-3 font-semibold capitalize align-middle bg-transparent border-b border-gray-200 border-solid shadow-none tracking-none whitespace-nowrap text-slate-400 text-center ">Status</th>
                        <th class="px-6 py-3 font-semibold capitalize align-middle bg-transparent border-b border-gray-200 border-solid shadow-none tracking-none whitespace-nowrap text-slate-400 text-center ">Opsi</th>
                    </tr>
                </thead>
            </x-slot>
            <x-slot name="tbody">

                <tbody>
                    @foreach($items as $item)
                    <tr>
                        <td class="p-2 align-middle bg-transparent border-b whitespace-nowrap shadow-transparent">
                            <h6 class="mb-0 leading-normal text-sm">
                                {{$loop->iteration}}
                            </h6>
                        </td>
                        <td class="p-2 align-middle bg-transparent border-b whitespace-nowrap shadow-transparent">
                            <h6 class="mb-0 leading-normal text-sm">
                                {{$item->category->name}}
                            </h6>
                        </td>
                        <td class="p-2 align-middle bg-transparent border-b whitespace-nowrap shadow-transparent">
                            <a href="{{route('items.show', $item)}}">
                                <h6 class="mb-0 leading-normal text-sm">
                                    {{$item->name}}
                                </h6>
                            </a>
                        </td>
                        <td class="p-2 align-middle bg-transparent border-b whitespace-nowrap shadow-transparent">
                            <h6 class="mb-0 leading-normal text-sm">
                                {{$item->stock}}
                            </h6>
                        </td>
                        <td class="p-2 align-middle bg-transparent border-b whitespace-nowrap shadow-transparent">
                            @if($item->is_active)
                            <x-chip color="success">
                                Active
                            </x-chip>
                            @else
                            <x-chip color="danger">
                                Not Active
                            </x-chip>
                            @endif
                        </td>
                        <td class="p-2 align-middle bg-transparent border-b whitespace-nowrap shadow-transparent">
                            <div class="flex flex-auto gap-2 justify-center">
                                @can('Edit Item')
                                <form action="{{route('item.updateStatus',$item->id)}}" method="post">
                                    @csrf
                                    @method('PUT')
                                    <x-small-button color="warning" type="submit">
                                        @if($item->is_active)
                                        <i class="fa fa-x"></i>
                                        @else
                                        <i class="fa fa-check"></i>
                                        @endif

                                    </x-small-button>
                                </form>
                                <a href="{{route('items.edit', $item->id)}}">
                                    <x-small-button color="success" type="button" class="mb-0 leading-normal text-sm">
                                        <i class="fa-solid fa-pen-to-square"></i>
                                    </x-small-button>
                                </a>
                                @endcan
                                @can('Delete Item')
                                <a href="{{route('items.destroy', $item->id)}}" data-confirm-delete="true">
                                    <x-small-button color="danger" type="button" class="mb-0 leading-normal text-sm">
                                        <i class="fa-solid fa-trash-can"></i>
                                    </x-small-button>
                                </a>
                                @endcan

                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </x-slot>
        </x-table>

    </div>

</x-main-layout>
@endcan
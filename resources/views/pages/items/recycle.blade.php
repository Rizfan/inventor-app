@can('Items Restore')
<x-main-layout>
    <x-slot name="header">
        <a href="{{route('trash.index')}}">{{ __('Trash') }}</a> / {{ __('Items') }}
    </x-slot>

    <div class="relative overflow-hidden flex flex-col min-w-0 break-words bg-white shadow-soft-xl rounded-2xl bg-clip-border">
        <div class="flex-auto p-4">
            <div class="flex w-auto justify-between flex-row">
                <div class="flex-auto ">

                    <h5 class="text-gray-500 uppercase font-bold text-xs">Overview</h5>
                    <h2 class="text-xl font-bold">
                        Items Recyle-bin
                    </h2>
                </div>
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
                            <h6 class="mb-0 leading-normal text-sm">
                                {{$item->name}}
                            </h6>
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
                            
                            <form action="{{route('item.restore',$item->id)}}" method="post">
                                @csrf
                                @method('PUT')
                                <x-button color="success" type="submit">
                                    Restore
                                </x-button>
                            </form>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </x-slot>
        </x-table>

    </div>

</x-main-layout>
@endcan
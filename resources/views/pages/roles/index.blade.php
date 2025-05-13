@can('Manage Roles')
<x-main-layout>
    <x-slot name="header">
        {{ __('Roles') }}
    </x-slot>

    <div class="relative overflow-hidden flex flex-col min-w-0 break-words bg-white shadow-soft-xl rounded-2xl bg-clip-border">
        <div class="flex-auto p-4">
            <div class="flex w-auto justify-between flex-row">
                <div class="flex-auto ">

                    <h5 class="text-gray-500 uppercase font-bold text-xs">Overview</h5>
                    <h2 class="text-xl font-bold">
                        Roles
                    </h2>
                </div>

                @can('Create Role')
                <div class="flex gap-2">
                    <a href="{{ route('roles.create') }}">
                        <x-button>
                            Add Role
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
                        <th class="px-6 py-3 font-semibold capitalize align-middle bg-transparent border-b border-gray-200 border-solid shadow-none tracking-none whitespace-nowrap text-slate-400 text-center ">Roles</th>
                        @can('Manage Roles')
                        <th class="px-6 py-3 font-semibold capitalize align-middle bg-transparent border-b border-gray-200 border-solid shadow-none tracking-none whitespace-nowrap text-slate-400 text-center ">Option</th>
                        @endcan
                    </tr>
                </thead>
            </x-slot>
            <x-slot name="tbody">

                <tbody>
                    @foreach($roles as $role)
                    <tr>
                        <td class="p-2 align-middle bg-transparent border-b whitespace-nowrap shadow-transparent">
                            <h6 class="mb-0 leading-normal text-sm">
                                {{$loop->iteration}}
                            </h6>
                        </td>
                        <td class="p-2 align-middle bg-transparent border-b whitespace-nowrap shadow-transparent">
                            <a href="{{route('roles.show',$role)}}">
                                <h6 class="mb-0 leading-normal text-sm">
                                    {{$role->name}}
                                </h6>
                            </a>
                        </td>
                        <td class="p-2 align-middle bg-transparent border-b whitespace-nowrap shadow-transparent">
                            @can('Edit Role')
                            <a href="{{route('roles.edit', $role->uuid)}}">
                                <x-small-button color="success" type="button" class="mb-0 leading-normal text-sm" data-toggle="modal" data-target="#import">
                                    <i class="fa-regular fa-edit"></i>
                                </x-small-button>
                            </a>
                            @endcan
                            @if($role->name != 'Administrator')
                            @can('Delete Role')
                            <a href="{{route('roles.destroy', $role->uuid)}}" data-confirm-delete="true">
                                <x-small-button color="danger" type="button" class="mb-0 leading-normal text-sm">
                                    <i class="fa-solid fa-trash-can"></i>
                                </x-small-button>
                            </a>
                            @endcan
                            @endif
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </x-slot>
        </x-table>

    </div>

</x-main-layout>
@endcan
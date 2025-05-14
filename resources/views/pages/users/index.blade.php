@can('Manage Users')
<x-main-layout>
    <x-slot name="header">
        {{ __('Users') }}
    </x-slot>

    <div class="relative overflow-hidden flex flex-col min-w-0 break-words bg-white shadow-soft-xl rounded-2xl bg-clip-border">
        <div class="flex-auto p-4">
            <div class="flex w-auto justify-between flex-row">
                <div class="flex-auto ">

                    <h5 class="text-gray-500 uppercase font-bold text-xs">Overview</h5>
                    <h2 class="text-xl font-bold">
                        Users
                    </h2>
                </div>

                <div class="flex gap-2">
                    @can('Create User')
                    <a href="{{ route('users.create') }}">
                        <x-button>
                            Add User
                        </x-button>
                    </a>
                    <a href="#" onclick="importExcel()">
                        <x-button color="success">
                            Import User
                        </x-button>
                    </a>
                    @endcan
                    <a href="{{ route('user.export') }}">
                        <x-button color="success">
                            Export User
                        </x-button>
                    </a>
                </div>
            </div>
        </div>

        <!-- table Users -->
        <x-table>
            <x-slot name="thead">

                <thead class="align-bottom text-center ">
                    <tr>
                        <th class="px-6 py-3 font-semibold capitalize align-middle bg-transparent border-b border-gray-200 border-solid shadow-none tracking-none whitespace-nowrap text-slate-400 text-center">#</th>
                        <th class="px-6 py-3 font-semibold capitalize align-middle bg-transparent border-b border-gray-200 border-solid shadow-none tracking-none whitespace-nowrap text-slate-400 text-center ">Nama</th>
                        <th class="px-6 py-3 font-semibold capitalize align-middle bg-transparent border-b border-gray-200 border-solid shadow-none tracking-none whitespace-nowrap text-slate-400 text-center ">Roles</th>
                        <th class="px-6 py-3 font-semibold capitalize align-middle bg-transparent border-b border-gray-200 border-solid shadow-none tracking-none whitespace-nowrap text-slate-400 text-center ">Option</th>
                    </tr>
                </thead>
            </x-slot>
            <x-slot name="tbody">

                <tbody>
                    @foreach($users as $user)
                    <tr>
                        <td class="p-2 align-middle bg-transparent border-b whitespace-nowrap shadow-transparent">
                            <h6 class="mb-0 leading-normal text-sm">
                                {{$loop->iteration}}
                            </h6>
                        </td>
                        <td class="p-2 align-middle bg-transparent border-b whitespace-nowrap shadow-transparent">
                            <h6 class="mb-0 leading-normal text-sm"><a href="{{route('users.show',$user)}}">{{$user->name}}</a></h6>
                        </td>
                        <td class="p-2 align-middle bg-transparent border-b whitespace-nowrap shadow-transparent">
                            <h6 class="mb-0 leading-normal text-sm">
                                {{ $user->roles->pluck('name')->implode(', ') }}
                            </h6>
                        </td>
                        <td class="p-2 align-middle bg-transparent border-b whitespace-nowrap shadow-transparent">
                            @if($user->id != auth()->user()->id)
                            @can('Edit User')
                            <a href="{{route('users.edit', $user->id)}}">
                                <x-small-button color="success" type="button" class="mb-0 leading-normal text-sm" data-toggle="modal" data-target="#import">
                                    <i class="fa-regular fa-edit"></i>
                                </x-small-button>
                            </a>
                            @endcan
                            @can('Delete User')
                            <a href="{{route('users.destroy', $user->id)}}" data-confirm-delete="true">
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

    <x-slot name="script">
        <script>
            function importExcel() {
                Swal.fire({
                    title: 'Import User',
                    html: `<form action="{{ route('user.import') }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            @method("POST")
                            <x-input type="file" name="file" class="form-control" accept=".xlsx, .xls, .csv" required/><br>
                            <x-button type="submit" class=" mt-2">Import</x-button>
                        </form>`,
                    showCancelButton: false,
                    cancelButtonText: 'Close',
                    showConfirmButton: false,
                    footer: `<a href="{{asset('assets/excel/Template Import Items.xlsx')}}">Click to download import templates!</a>`
                });
            }
        </script>
    </x-slot>
</x-main-layout>
@endcan
@can('Manage Roles')
<x-main-layout>
    <x-slot name="header">
        <a href="{{route('roles.index')}}">Roles</a> / {{ __('Detail Role') }}
    </x-slot>

    <div class="flex flex-auto gap-4 items-start">

        <div class="relative z-0 flex flex-col min-w-0 break-words lg:w-1/2 w-full bg-white border-0 shadow-soft-xl rounded-2xl bg-clip-border">
            <div class="p-6 mb-0 text-center bg-white border-b-0 rounded-t-2xl">
                <h5>Detail Role</h5>
            </div>
            <div class="flex-auto p-6">
                <form role="form text-left" method="POST" action="#" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')
                    <div class="mb-4">
                        <x-label for="name" value="{{ __('Name') }}" class="font-bold" />
                        <x-input id="name" class="block mt-1 w-full" type="text" readonly disabled name="name" :value="old('name')" autocomplete="off" placeholder="name" value="{{$role->name}}" />
                    </div>

                    <!-- Permission -->
                    @foreach($permissions as $permis)
                    <div class="mb-4">
                        <x-label for="" value="{{$permis[0]}}" class="font-bold" />
                        <div class="mt-2 grid grid-cols-1 md:grid-cols-2 gap-4">
                            <!-- get permision with name badge -->
                            @foreach ($permis[1] as $permission)

                            <label class="flex items-center">
                                <x-checkbox name="permissions[]" readonly disabled :value="$permission->name" :checked="in_array($permission->uuid, $rolePermissions)" />
                                <span class="ms-2 text-sm text-gray-600">{{ $permission->name }}</span>
                            </label>
                            @endforeach
                        </div>
                    </div>
                    @endforeach
                </form>
            </div>
        </div>


        @can('Audit & Restore')
        <!-- <div class="relative z-0 flex flex-col min-w-0 break-words lg:w-1/2 w-full bg-white border-0 shadow-soft-xl rounded-2xl bg-clip-border">
            <div class="pt-6 mb-0 text-center bg-white border-b-0 rounded-t-2xl">
                <h5>Auditable Role</h5>
            </div>

            <x-table>
                <x-slot name="thead">

                    <thead class="align-bottom text-center ">
                        <tr>
                            <th class="px-6 py-3 font-semibold capitalize align-middle bg-transparent border-b border-gray-200 border-solid shadow-none tracking-none whitespace-nowrap text-slate-400 text-center ">Date</th>
                            <th class="px-6 py-3 font-semibold capitalize align-middle bg-transparent border-b border-gray-200 border-solid shadow-none tracking-none whitespace-nowrap text-slate-400 text-center ">Action</th>
                            <th class="px-6 py-3 font-semibold capitalize align-middle bg-transparent border-b border-gray-200 border-solid shadow-none tracking-none whitespace-nowrap text-slate-400 text-center ">User</th>

                        </tr>
                    </thead>
                </x-slot>
                <x-slot name="tbody">

                    <tbody>
                        @foreach($audits as $audit)
                        <tr>
                            <td class="p-2 align-middle bg-transparent border-b whitespace-nowrap shadow-transparent">
                                <h6 class="mb-0 leading-normal text-sm">
                                    {{$audit->created_at->diffForHumans()}}
                                </h6>
                            </td>
                            <td class="p-2 align-middle bg-transparent border-b whitespace-nowrap shadow-transparent">
                                <h6 class="mb-0 leading-normal text-sm">
                                    {{$audit->event}}
                                </h6>
                            </td>
                            <td class="p-2 align-middle bg-transparent border-b whitespace-nowrap shadow-transparent">
                                <h6 class="mb-0 leading-normal text-sm">
                                    {{$audit->user->name}}
                                </h6>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </x-slot>
            </x-table>
        </div> -->
        @endcan
    </div>

</x-main-layout>
@endcan
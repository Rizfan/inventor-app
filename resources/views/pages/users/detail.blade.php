@can('Manage Users')
<x-main-layout>
    <x-slot name="header">
        <a href="{{route('users.index')}}">{{ __('User') }}</a> / {{ __('Detail User') }}
    </x-slot>

    <div class="flex flex-auto gap-4 items-start">

        <div class="relative z-0 flex flex-col min-w-0 break-words lg:w-1/2 w-full bg-white border-0 shadow-soft-xl rounded-2xl bg-clip-border">
            <div class="pt-6 mb-0 text-center bg-white border-b-0 rounded-t-2xl">
                <h5>Detail User</h5>
            </div>
            <div class="flex-auto px-6 pb-6">
                <form role="form text-left" method="POST" action="{{route('users.update',$user)}}" enctype="multipart/form-data">
                    <x-validation-errors class="mb-4" />
                    @csrf
                    @method('PUT')
                    {{-- Role --}}
                    <div class="mb-4">
                        <x-label for="roles" value="{{ __('Role') }}" />
                        <x-select id="roles" name="roles" class="block mt-1 w-full" readonly disabled>
                            <option value="" disabled selected>Choose One</option>
                            @foreach($roles as $role)
                            <option value="{{$role->name}}" @if($user->roles->pluck('name')->implode(', ') == $role->name) selected @endif>{{$role->name}}</option>
                            @endforeach
                        </x-select>
                    </div>
                    {{-- Name --}}
                    <div class="mb-4">
                        <x-label for="name" value="{{ __('Name') }}" />
                        <x-input id="name" class="block mt-1 w-full" type="text" name="name" value="{{$user->name}}" autocomplete="off" placeholder="name" readonly disabled />
                    </div>
                    {{-- Email --}}
                    <div class="mb-4">
                        <x-label for="email" value="{{ __('Email') }}" />
                        <x-input id="email" class="block mt-1 w-full" type="text" name="email" value="{{$user->email}}" autocomplete="off" placeholder="Email" readonly disabled />
                    </div>
                </form>
            </div>
        </div>

        @can('Audit & Restore')
        <div class="relative z-0 flex flex-col min-w-0 break-words lg:w-1/2 w-full bg-white border-0 shadow-soft-xl rounded-2xl bg-clip-border">
            <div class="pt-6 mb-0 text-center bg-white border-b-0 rounded-t-2xl">
                <h5>Auditable Role</h5>
            </div>

            <!-- table Users -->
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
        </div>
        @endcan
    </div>


    <x-slot name="script">
        <script>
            function generatePassword() {
                const password = Math.random().toString(36).slice(-8);
                document.getElementById('password').value = password;

                // Copy to clipboard
                navigator.clipboard.writeText(password);
                const Toast = Swal.mixin({
                    toast: true,
                    position: "top-end",
                    showConfirmButton: false,
                    timer: 3000,
                    timerProgressBar: true,
                    didOpen: (toast) => {
                        toast.onmouseenter = Swal.stopTimer;
                        toast.onmouseleave = Swal.resumeTimer;
                    }
                });
                Toast.fire({
                    icon: "success",
                    title: "Password copied to clipboard!",
                });
            }
        </script>
    </x-slot>
</x-main-layout>
@endcan
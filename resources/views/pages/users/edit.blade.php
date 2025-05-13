@can('Edit User')
<x-main-layout>
    <x-slot name="header">
        <a href="{{route('users.index')}}">{{ __('User') }}</a> / {{ __('Edit User') }}
    </x-slot>

    <div class="relative z-0 flex flex-col min-w-0 break-words lg:w-1/2 w-full bg-white border-0 shadow-soft-xl rounded-2xl bg-clip-border">
        <div class="pt-6 mb-0 text-center bg-white border-b-0 rounded-t-2xl">
            <h5>Edit User</h5>
        </div>
        <div class="flex-auto px-6 pb-6">
            <form role="form text-left" method="POST" action="{{route('users.update',$user)}}" enctype="multipart/form-data">
                <x-validation-errors class="mb-4" />
                @csrf
                @method('PUT')
                {{-- Role --}}
                <div class="mb-4">
                    <x-label for="roles" value="{{ __('Role') }}" />
                    <x-select id="roles" name="roles" class="block mt-1 w-full">
                        <option value="" disabled selected>Choose One</option>
                        @foreach($roles as $role)
                        <option value="{{$role->name}}" @if($user->roles->pluck('name')->implode(', ') == $role->name) selected @endif>{{$role->name}}</option>
                        @endforeach
                    </x-select>
                </div>
                {{-- Name --}}
                <div class="mb-4">
                    <x-label for="name" value="{{ __('Name') }}" />
                    <x-input id="name" class="block mt-1 w-full" type="text" name="name" value="{{$user->name}}" autocomplete="off" placeholder="name" />
                </div>
                {{-- Email --}}
                <div class="mb-4">
                    <x-label for="email" value="{{ __('Email') }}" />
                    <x-input id="email" class="block mt-1 w-full" type="text" name="email" value="{{$user->email}}" autocomplete="off" placeholder="Email" />
                </div>
                {{-- Password --}}
                <div class="mb-4">
                    <x-label for="password" value="{{ __('password') }}" />
                    <div class="flex flex-auto">
                        <x-input id="password" class="block mt-1 w-3/4" type="text" name="password" autocomplete="off" placeholder="password" />
                        <x-button color="success" class="w-1/4 ms-2" type="button" onclick="generatePassword()">
                            Generate Password
                        </x-button>
                    </div>
                </div>

                <div class="text-end">
                    <a href="{{ route('users.index') }}">
                        <x-secondary-button>
                            Back
                        </x-secondary-button>
                    </a>
                    <x-button type="submit">
                        {{ __('Save') }}
                    </x-button>
                </div>
            </form>
        </div>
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
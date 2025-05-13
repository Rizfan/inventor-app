@can('Edit Role')
<x-main-layout>
    <x-slot name="header">
        <a href="{{route('roles.index')}}">Roles</a> / {{ __('Edit Role') }}
    </x-slot>


    <div class="relative z-0 flex flex-col min-w-0 break-words lg:w-1/2 w-full bg-white border-0 shadow-soft-xl rounded-2xl bg-clip-border">
        <div class="p-6 mb-0 text-center bg-white border-b-0 rounded-t-2xl">
            <h5>Role Edit</h5>
        </div>
        <div class="flex-auto p-6">
            <form role="form text-left" method="POST" action="{{route('roles.update',$role)}}" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                <div class="mb-4">
                    <x-label for="name" value="{{ __('Name') }}" class="font-bold" />
                    <x-input id="name" class="block mt-1 w-full" type="text" name="name" :value="old('name')" autocomplete="off" placeholder="name" value="{{$role->name}}" />
                </div>

                <!-- Permission -->
                @foreach($permissions as $permis)
                <div class="mb-4">
                    <x-label for="" value="{{$permis[0]}}" class="font-bold" />
                    <div class="mt-2 grid grid-cols-1 md:grid-cols-2 gap-4">
                        <!-- get permision with name badge -->
                        @foreach ($permis[1] as $permission)

                        <label class="flex items-center">
                            <x-checkbox name="permissions[]" :value="$permission->name" :checked="in_array($permission->uuid, $rolePermissions)" />
                            <span class="ms-2 text-sm text-gray-600">{{ $permission->name }}</span>
                        </label>
                        @endforeach
                    </div>
                </div>
                @endforeach
                <div class="text-end">
                    <a href="{{ route('roles.index') }}">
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
</x-main-layout>
@endcan
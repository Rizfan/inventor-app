@can('Edit Category')
<x-main-layout>
    <x-slot name="header">
        <a href="{{route('categories.index')}}">{{ __('Categories') }}</a> / {{ __('Edit Categories') }}
    </x-slot>

    <div class="relative z-0 flex flex-col min-w-0 break-words lg:w-1/2 w-full bg-white border-0 shadow-soft-xl rounded-2xl bg-clip-border">
        <div class="p-6 mb-0 text-center bg-white border-b-0 rounded-t-2xl">
            <h5>Edit Category</h5>
        </div>
        <div class="flex-auto p-6">
            <form role="form text-left" method="POST" action="{{route('categories.update',$category)}}" enctype="multipart/form-data">

                <x-validation-errors class="mb-4" />
                @csrf
                @method('PUT')
                <div class="mb-4">
                    <x-label for="name" value="{{ __('Category Name') }}" />
                    <x-input id="name" class="block mt-1 w-full" type="text" name="name" value="{{$category->name}}" autocomplete="off" placeholder="name" />
                </div>
                <!-- Description -->
                <div class="mb-4">
                    <x-label for="description" value="{{ __('Description') }}" />
                    <x-textarea id="description" name="description" class="block mt-1 w-full" rows="5" placeholder="Description">{{$category->description}}</x-textarea>
                </div>
                <div class="text-end">
                    <a href="{{ route('categories.index') }}">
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
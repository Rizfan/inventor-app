@can('Create Item')
<x-main-layout>
    <x-slot name="header">
        <a href="{{route('items.index')}}">{{ __('Item') }}</a> / {{ __('Create Item') }}
    </x-slot>

    <div class="relative z-0 flex flex-col min-w-0 break-words  w-full bg-white border-0 shadow-soft-xl rounded-2xl bg-clip-border">
        <div class="pt-6 mb-0 text-center bg-white border-b-0 rounded-t-2xl">
            <h5>Add New Items</h5>
        </div>
        <div class="flex-auto px-6 pb-6">
            <form role="form text-left" method="POST" action="{{route('items.store')}}" enctype="multipart/form-data">

                <x-validation-errors class="mb-4" />
                @csrf
                @method('POST')
                <div class="flex flex-col lg:flex-row">
                    <div class="flex-auto lg:w-1/2 w-full">
                        {{-- Category --}}
                        <div class="mb-4">
                            <x-label for="category_id" value="{{ __('Category') }}" />
                            <x-select id="category_id" name="category_id" class="block mt-1 w-full">
                                <option value="" disabled selected>Choose One</option>
                                @foreach($categories as $category)
                                <option value="{{$category->id}}">{{$category->name}}</option>
                                @endforeach
                            </x-select>
                        </div>
                        {{-- Name --}}
                        <div class="mb-4">
                            <x-label for="name" value="{{ __('Name') }}" />
                            <x-input id="name" class="block mt-1 w-full" type="text" name="name" :value="old('name')" autocomplete="off" placeholder="name" />
                        </div>
                        {{-- Stock --}}
                        <div class="mb-4">
                            <x-label for="stock" value="{{ __('Stock') }}" />
                            <x-input id="stock" class="block mt-1 w-full" type="text" name="stock" :value="old('stock')" autocomplete="off" placeholder="stock" />
                        </div>
                        {{-- Color --}}
                        <div class="mb-4">
                            <x-label for="metadata[color]" value="{{ __('color') }}" />
                            <x-input id="metadata[color]" class="block mt-1 w-full" type="text" name="metadata[color]" :value="old('metadata[color]')" autocomplete="off" placeholder="Color" />
                        </div>
                    </div>
                    <div class="flex-auto lg:w-1/2 lg:ms-4 w-full">
                        {{-- Manual book --}}
                        <div class="mb-4">
                            <x-label for="manual_pdf" value="{{ __('Manual Book') }}" />
                            <x-input id="manual_pdf" class="block mt-1 w-full" type="file" name="manual_pdf" :value="old('manual_pdf')" autocomplete="off" placeholder="manual_pdf" accept="application/pdf" />
                        </div>
                        <input type="hidden" name="is_active" value="1">
                        <!-- Description -->
                        <div class="mb-4">
                            <x-label for="metadata[description]" value="{{ __('Description') }}" />
                            <x-textarea id="metadata[description]" name="metadata[description]" class="block mt-1 w-full" rows="5" placeholder="Description"></x-textarea>
                        </div>
                    </div>
                </div>

                <div class="text-end">
                    <a href="{{ route('items.index') }}">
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
@can('Edit Item')
<x-main-layout>
    <x-slot name="header">
        <a href="{{route('items.index')}}">{{ __('Item') }}</a> / {{ __('Edit Item') }}
    </x-slot>

    <div class="relative z-0 flex flex-col min-w-0 break-words w-full bg-white border-0 shadow-soft-xl rounded-2xl bg-clip-border">
        <div class="pt-6 mb-0 text-center bg-white border-b-0 rounded-t-2xl">
            <h5>Edit Items</h5>
        </div>
        <div class="flex-auto px-6 pb-6">
            <form role="form text-left" method="POST" action="{{route('items.update',$item)}}" enctype="multipart/form-data">

                <x-validation-errors class="mb-4" />
                @csrf
                @method('PUT')

                <div class="flex flex-col lg:flex-row">
                    <div class="flex-auto lg:w-1/2 w-full">
                        <div class="mb-4">
                            <x-label for="category_id" value="{{ __('Category') }}" />
                            <x-select id="category_id" name="category_id" class="block mt-1 w-full">
                                <option value="" disabled selected>Choose One</option>
                                @foreach($categories as $category)
                                <option value="{{$category->id}}" @if($category->id == $item->category_id) selected @endif>{{$category->name}}</option>
                                @endforeach
                            </x-select>
                        </div>
                        <div class="mb-4">
                            <x-label for="name" value="{{ __('Name') }}" />
                            <x-input id="name" class="block mt-1 w-full" type="text" name="name" value="{{$item->name}}" autocomplete="off" placeholder="name" />
                        </div>
                        <div class="mb-4">
                            <x-label for="stock" value="{{ __('Stock') }}" />
                            <x-input id="stock" class="block mt-1 w-full" type="text" name="stock" value="{{$item->stock}}" autocomplete="off" placeholder="stock" />
                        </div>
                        <div class="mb-4">
                            <x-label for="metadata[color]" value="{{ __('Color') }}" />
                            <x-input id="metadata[color]" class="block mt-1 w-full" type="text" name="metadata[color]" value="{{$item->metadata['color']}}" autocomplete="off" placeholder="Color" />
                        </div>
                        <input type="hidden" name="is_active" value="1">
                    </div>

                    <div class="flex-auto lg:w-1/2 w-full lg:ms-4">
                        <div class="mb-4">
                            <x-label for="manual_pdf" value="{{ __('Manual Book') }}" />
                            <x-input id="manual_pdf" class="block mt-1 w-full" type="file" name="manual_pdf" autocomplete="off" placeholder="manual_pdf" accept="application/pdf" />
                        </div>
                        <!-- Description -->
                        <div class="mb-4">
                            <x-label for="metadata[description]" value="{{ __('Description') }}" />
                            <x-textarea id="metadata[description]" name="metadata[description]" class="block mt-1 w-full" rows="5" placeholder="Description">{{$item->metadata['description']}}</x-textarea>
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
@can('Manage Items')
<x-main-layout>
    <x-slot name="header">
        <a href="{{route('items.index')}}">{{ __('Item') }}</a> / {{ __('Detail Item') }}
    </x-slot>


    <div class="relative z-0 flex flex-col min-w-0 break-words w-full bg-white border-0 shadow-soft-xl rounded-2xl bg-clip-border mb-4">
        <div class="pt-6 mb-0 text-center bg-white border-b-0 rounded-t-2xl">
            <h5>Detail Item</h5>
        </div>
        <div class="flex-auto px-6 pb-6">
            <form role="form text-left" method="POST" action="#" enctype="multipart/form-data">

                <x-validation-errors class="mb-4" />
                @csrf
                @method('PUT')

                <div class="flex flex-col lg:flex-row">
                    <div class="flex-auto lg:w-1/2 w-full">
                        <div class="mb-4">
                            <x-label for="category_id" value="{{ __('Category') }}" />
                            <x-select id="category_id" readonly disabled name="category_id" class="block mt-1 w-full">
                                <option value="" disabled selected>Choose One</option>
                                @foreach($categories as $category)
                                <option value="{{$category->id}}" @if($category->id == $item->category_id) selected @endif>{{$category->name}}</option>
                                @endforeach
                            </x-select>
                        </div>
                        <div class="mb-4">
                            <x-label for="name" value="{{ __('Name') }}" />
                            <x-input id="name" class="block mt-1 w-full" type="text" readonly disabled name="name" value="{{$item->name}}" autocomplete="off" placeholder="name" />
                        </div>
                        <div class="mb-4">
                            <x-label for="stock" value="{{ __('Stock') }}" />
                            <x-input id="stock" class="block mt-1 w-full" type="text" readonly disabled name="stock" value="{{$item->stock}}" autocomplete="off" placeholder="stock" />
                        </div>
                        {{-- Type --}}
                        <div class="mb-4">
                            <x-label for="type" value="{{ __('Status') }}" />
                            <x-select id="type" readonly disabled name="type" class="block mt-1 w-full">
                                <option value="1" @if($item->type == 1) selected @endif>Active</option>
                                <option value="0" @if($item->type == 0) selected @endif>Inactive</option>
                            </x-select>
                        </div>
                    </div>

                    <div class="flex-auto lg:w-1/2 w-full lg:ms-4">
                        <div class="mb-4">
                            <x-label for="manual_pdf" value="{{ __('Manual Book') }}" />
                            @if($item->manual_pdf)
                            <a href="{{ asset('/uploads/manuals/'.$item->manual_pdf) }}" target="_blank">
                                <x-button color="primary" class="w-full" type="button">
                                    <span class="text-xs font-semibold">Download Manual Book</span>
                                </x-button>
                            </a>
                            @else
                            <x-button color="gray" class="w-full" type="button">
                                <span class="text-xs font-semibold">No Manual Book</span>
                            </x-button>
                            @endif
                        </div>
                        <!-- Description -->
                        <div class="mb-4">
                            <x-label for="metadata[description]" value="{{ __('Description') }}" />
                            <x-textarea id="metadata[description]" readonly disabled name="metadata[description]" class="block mt-1 w-full" rows="5" placeholder="Description">{{$item->metadata['description']}}</x-textarea>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>

    @can('Audit & Restore')
    <div class="relative z-0 flex flex-col min-w-0 break-words w-full bg-white border-0 shadow-soft-xl rounded-2xl bg-clip-border">
        <div class="pt-6 mb-0 text-center bg-white border-b-0 rounded-t-2xl">
            <h5>Auditable Item</h5>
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

</x-main-layout>
@endcan
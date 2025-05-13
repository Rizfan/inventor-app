@can('Manage Transactions')
<x-main-layout>
    <x-slot name="header">
        <a href="{{route('transactions.index')}}">{{ __('Transaction') }}</a> / {{ __('Detail Transaction') }}
    </x-slot>

    <div class="flex flex-auto gap-4 items-start">

        <div class="relative z-0 flex flex-col min-w-0 break-words lg:w-1/2 w-full bg-white border-0 shadow-soft-xl rounded-2xl bg-clip-border">
            <div class="pt-6 mb-0 text-center bg-white border-b-0 rounded-t-2xl">
                <h5>Detail Transaction</h5>
            </div>
            <div class="flex-auto px-6 pb-6">
                <form role="form text-left" method="POST" action="#" enctype="multipart/form-data">

                    <x-validation-errors class="mb-4" />
                    @csrf
                    @method('POST')
                    {{-- Type --}}
                    <div class="mb-4">
                        <x-label for="type" value="{{ __('In/Out') }}" />
                        <x-select id="type" readonly disabled name="type" class="block mt-1 w-full">
                            <option value="" disabled>Choose One</option>
                            <option value="in" @if($transaction->type == "in") selected @endif>In</option>
                            <option value="out" @if($transaction->type == "out") selected @endif>Out</option>
                        </x-select>
                    </div>
                    {{-- Item --}}
                    <div class="mb-4">
                        <x-label for="item_id" value="{{ __('Item') }}" />
                        <x-select id="item_id" readonly disabled name="item_id" class="block mt-1 w-full">
                            <option value="" disabled>Choose One</option>
                            @foreach($items as $item)
                            <option value="{{$item->id}}" class="{{$item->stock}}" @if($transaction->item_id == $item->id) selected @endif>{{$item->name}}</option>
                            @endforeach
                        </x-select>
                    </div>
                    {{-- Stock --}}
                    <div class="mb-4">
                        <x-label for="quantity" value="{{ __('Quantity') }}" />
                        <x-input id="quantity" class="block mt-1 w-full" type="number" readonly disabled name="quantity" autocomplete="off" placeholder="Quantity" value="{{$transaction->quantity}}" />
                    </div>
                    <!-- Notes -->
                    <div class="mb-4">
                        <x-label for="notes[notes]" value="{{ __('Notes') }}" />
                        <x-textarea id="notes[notes]" readonly disabled name="notes[notes]" class="block mt-1 w-full" rows="5" placeholder="Notes">{{$transaction->notes['notes']}}</x-textarea>
                    </div>
                </form>
            </div>
        </div>


        @can('Audit & Restore')
        <div class="relative z-0 flex flex-col min-w-0 break-words lg:w-1/2 w-full bg-white border-0 shadow-soft-xl rounded-2xl bg-clip-border">
            <div class="pt-6 mb-0 text-center bg-white border-b-0 rounded-t-2xl">
                <h5>Auditable Transaction</h5>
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


</x-main-layout>
@endcan
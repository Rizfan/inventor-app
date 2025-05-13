@can('Create Transaction')
<x-main-layout>
    <x-slot name="header">
        <a href="{{route('transactions.index')}}">{{ __('Transaction') }}</a> / {{ __('Create New Transaction') }}
    </x-slot>

    <div class="relative z-0 flex flex-col min-w-0 break-words lg:w-1/2 w-full bg-white border-0 shadow-soft-xl rounded-2xl bg-clip-border">
        <div class="pt-6 mb-0 text-center bg-white border-b-0 rounded-t-2xl">
            <h5>Add New Transaction</h5>
        </div>
        <div class="flex-auto px-6 pb-6">
            <form role="form text-left" method="POST" action="{{route('transactions.store')}}" enctype="multipart/form-data">

                <x-validation-errors class="mb-4" />
                @csrf
                @method('POST')
                <input type="hidden" name="user_id" value="{{auth()->user()->id}}">
                <input type="hidden" name="transaction_date" value="{{now()}}">
                {{-- Type --}}
                <div class="mb-4">
                    <x-label for="type" value="{{ __('In/Out') }}" />
                    <x-select id="type" name="type" class="block mt-1 w-full">
                        <option value="" disabled selected>Choose One</option>
                        <option value="in">In</option>
                        <option value="out">Out</option>
                    </x-select>
                </div>
                {{-- Item --}}
                <div class="mb-4">
                    <x-label for="item_id" value="{{ __('Item') }}" />
                    <x-select id="item_id" name="item_id" class="block mt-1 w-full">
                        <option value="" disabled selected>Choose One</option>
                        @foreach($items as $item)
                        <option value="{{$item->id}}" class="{{$item->stock}}">{{$item->name}}</option>
                        @endforeach
                    </x-select>
                </div>
                {{-- Stock --}}
                <div class="mb-4">
                    <x-label for="quantity" value="{{ __('Quantity') }}" />
                    <x-input id="quantity" class="block mt-1 w-full" type="number" name="quantity" autocomplete="off" placeholder="Quantity" />
                </div>
                <!-- Notes -->
                <div class="mb-4">
                    <x-label for="notes[notes]" value="{{ __('Notes') }}" />
                    <x-textarea id="notes[notes]" name="notes[notes]" class="block mt-1 w-full" rows="5" placeholder="Notes"></x-textarea>
                </div>

                <div class="text-end">
                    <a href="{{ route('transactions.index') }}">
                        <x-secondary-button>
                            Back
                        </x-secondary-button>
                    </a>
                    <x-button type="submit" id="submit">
                        {{ __('Save') }}
                    </x-button>
                </div>
            </form>
        </div>
    </div>

    <x-slot name="script">
        <script>
            const typeSelect = document.getElementById('type');
            const itemSelect = document.getElementById('item_id');
            const quantityInput = document.getElementById('quantity');
            const submitButton = document.getElementById('submit');

            typeSelect.addEventListener('change', function() {
                const selectedType = this.value;
                const options = itemSelect.options;
                if (selectedType === 'out') {
                    itemSelect.addEventListener('change', function() {
                        const selectedItem = this.options[this.selectedIndex];
                        const stock = selectedItem.className;
                        if (stock <= 0) {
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
                                icon: "error",
                                title: "Empty Stock!",
                            });
                            quantityInput.value = 0;
                            quantityInput.setAttribute('max', 0);
                            quantityInput.setAttribute('min', 0);
                            submitButton.setAttribute('disabled', true);

                        } else {
                            quantityInput.value = 1;
                            quantityInput.setAttribute('max', stock);
                            quantityInput.setAttribute('min', 1);
                            submitButton.removeAttribute('disabled');
                        }
                    });
                } else {
                    quantityInput.value = 1;
                    quantityInput.removeAttribute('max');
                    quantityInput.setAttribute('min', 1);
                    submitButton.removeAttribute('disabled');
                }
            });
        </script>
    </x-slot>
</x-main-layout>
@endcan
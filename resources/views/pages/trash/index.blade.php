
@can('Audit & Restore')
<x-main-layout>
    <x-slot name="header">
        {{ __('Trash') }}
    </x-slot>


    <!-- cards -->
    <div class="w-full px-6 py-6 mx-auto">
        <!-- row 1 -->
        <div class="flex flex-wrap -mx-3">

            <!-- User Count -->
            <div class="w-full max-w-full px-3 mb-6 sm:w-1/2 sm:flex-none xl:mb-2 xl:w-1/4">
                <a href="{{route('user.recycle')}}">
                    <div class="relative flex flex-col transition delay-150 duration-300 ease-in-out hover:shadow-lg hover:shadow-cyan-900/50 hover:-translate-y-1 hover:scale-100 min-w-0 break-words bg-white shadow-soft-xl rounded-2xl bg-clip-border">
                        <div class="flex-auto p-4">
                            <div class="flex flex-row -mx-3">
                                <div class="flex-none w-2/3 max-w-full px-3">
                                    <div>
                                        <p class="mb-0 font-sans font-semibold leading-normal text-sm">Users</p>
                                        <h5 class="mb-0 font-bold">
                                            {{$users->count()}}
                                        </h5>
                                    </div>
                                </div>
                                <div class="px-3 text-right basis-1/3">
                                    <div class="inline-block w-12 h-12 text-center rounded-lg bg-gradient-to-tl from-purple-700 to-pink-500">
                                        <!-- <i class="ni leading-none ni-money-coins text-lg relative top-3.5 text-white"></i> -->

                                        <i class="fa-solid fa-people-group relative top-3 leading-none text-white"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </a>
            </div>

            <!-- Roles Count -->
            <div class="w-full max-w-full px-3 mb-6 sm:w-1/2 sm:flex-none xl:mb-2 xl:w-1/4">
                <a href="{{route('role.recycle')}}">
                    <div class="relative flex flex-col transition delay-150 duration-300 ease-in-out hover:shadow-lg hover:shadow-cyan-900/50 hover:-translate-y-1 hover:scale-100 min-w-0 break-words bg-white shadow-soft-xl rounded-2xl bg-clip-border">
                        <div class="flex-auto p-4">
                            <div class="flex flex-row -mx-3">
                                <div class="flex-none w-2/3 max-w-full px-3">
                                    <div>
                                        <p class="mb-0 font-sans font-semibold leading-normal text-sm">Roles</p>
                                        <h5 class="mb-0 font-bold">
                                            {{$roles->count()}}
                                        </h5>
                                    </div>
                                </div>
                                <div class="px-3 text-right basis-1/3">
                                    <div class="inline-block w-12 h-12 text-center rounded-lg bg-gradient-to-tl from-purple-700 to-pink-500">
                                        <!-- <i class="ni leading-none ni-money-coins text-lg relative top-3.5 text-white"></i> -->

                                        <i class="fa-solid fa-book-open relative top-3 leading-none text-white"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </a>
            </div>

            <!-- Categories Count -->
            <div class="w-full max-w-full px-3 mb-6 sm:w-1/2 sm:flex-none xl:mb-2 xl:w-1/4">
                <a href="{{route('category.recycle')}}">
                    <div class="relative flex flex-col transition delay-150 duration-300 ease-in-out hover:shadow-lg hover:shadow-cyan-900/50 hover:-translate-y-1 hover:scale-100 min-w-0 break-words bg-white shadow-soft-xl rounded-2xl bg-clip-border">
                        <div class="flex-auto p-4">
                            <div class="flex flex-row -mx-3">
                                <div class="flex-none w-2/3 max-w-full px-3">
                                    <div>
                                        <p class="mb-0 font-sans font-semibold leading-normal text-sm">Categories</p>
                                        <h5 class="mb-0 font-bold">
                                            {{$categories->count()}}
                                        </h5>
                                    </div>
                                </div>
                                <div class="px-3 text-right basis-1/3">
                                    <div class="inline-block w-12 h-12 text-center rounded-lg bg-gradient-to-tl from-purple-700 to-pink-500">
                                        <!-- <i class="ni leading-none ni-money-coins text-lg relative top-3.5 text-white"></i> -->

                                        <i class="fa-solid fa-list relative top-3 leading-none text-white"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </a>
            </div>

            <!-- Items Count -->
            <div class="w-full max-w-full px-3 mb-6 sm:w-1/2 sm:flex-none xl:mb-2 xl:w-1/4">
                <a href="{{route('item.recycle')}}">
                    <div class="relative flex flex-col transition delay-150 duration-300 ease-in-out hover:shadow-lg hover:shadow-cyan-900/50 hover:-translate-y-1 hover:scale-100 min-w-0 break-words bg-white shadow-soft-xl rounded-2xl bg-clip-border">
                        <div class="flex-auto p-4">
                            <div class="flex flex-row -mx-3">
                                <div class="flex-none w-2/3 max-w-full px-3">
                                    <div>
                                        <p class="mb-0 font-sans font-semibold leading-normal text-sm">Items</p>
                                        <h5 class="mb-0 font-bold">
                                            {{$items->count()}}
                                        </h5>
                                    </div>
                                </div>
                                <div class="px-3 text-right basis-1/3">
                                    <div class="inline-block w-12 h-12 text-center rounded-lg bg-gradient-to-tl from-purple-700 to-pink-500">
                                        <!-- <i class="ni leading-none ni-money-coins text-lg relative top-3.5 text-white"></i> -->

                                        <i class="fa-solid fa-box relative top-3 leading-none text-white"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </a>
            </div>

            <!-- Transactions Count -->
            <div class="w-full max-w-full px-3 mb-6 sm:w-1/2 sm:flex-none xl:mb-2 xl:w-1/4">
                <a href="{{route('transaction.recycle')}}">
                    <div class="relative flex flex-col transition delay-150 duration-300 ease-in-out hover:shadow-lg hover:shadow-cyan-900/50 hover:-translate-y-1 hover:scale-100 min-w-0 break-words bg-white shadow-soft-xl rounded-2xl bg-clip-border">
                        <div class="flex-auto p-4">
                            <div class="flex flex-row -mx-3">
                                <div class="flex-none w-2/3 max-w-full px-3">
                                    <div>
                                        <p class="mb-0 font-sans font-semibold leading-normal text-sm">Transactions</p>
                                        <h5 class="mb-0 font-bold">
                                            {{$transactions->count()}}
                                        </h5>
                                    </div>
                                </div>
                                <div class="px-3 text-right basis-1/3">
                                    <div class="inline-block w-12 h-12 text-center rounded-lg bg-gradient-to-tl from-purple-700 to-pink-500">
                                        <!-- <i class="ni leading-none ni-money-coins text-lg relative top-3.5 text-white"></i> -->

                                        <i class="fa-solid fa-shopping-cart relative top-3 leading-none text-white"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </a>
            </div>
        </div>



    </div>
    <!-- end cards -->
</x-main-layout>
@endcan
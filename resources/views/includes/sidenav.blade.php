<aside class="max-w-62.5 ease-nav-brand z-990 fixed inset-y-0 my-4 ml-4 block w-full -translate-x-full flex-wrap items-center justify-between overflow-y-auto rounded-2xl border-0 bg-white p-0 antialiased shadow-none transition-transform duration-200 xl:left-0 xl:translate-x-0 xl:bg-transparent">
    <div class="h-19.5">
        <i class="absolute top-0 right-0 hidden p-4 opacity-50 cursor-pointer fas fa-times text-slate-400 xl:hidden" sidenav-close></i>
        <a class="block px-8 py-6 m-0 text-sm whitespace-nowrap text-slate-700" href="/">
            <img src="{{asset('./assets/img/logo-class-rank.svg')}}" class="inline h-full max-w-full transition-all duration-200 ease-nav-brand max-h-8" alt="main_logo" />
        </a>
    </div>

    <hr class="h-px mt-0 bg-transparent bg-gradient-to-r from-transparent via-black/40 to-transparent" />

    <div class="items-center block w-auto max-h-screen overflow-auto h-sidenav grow basis-full">
        <ul class="flex flex-col pl-0 mb-0">
            <li class="mt-0.5 w-full">
                <a class="py-2.7 text-sm ease-nav-brand my-0 mx-4 flex items-center whitespace-nowrap px-4 transition-colors @if(str_contains(request()->fullUrl(), 'dashboard')) rounded-lg font-semibold text-slate-700 bg-white shadow-soft-xl @endif" href="/admin/dashboard">
                    <div class=" @if(str_contains(request()->fullUrl(), 'dashboard'))  bg-gradient-to-tl from-purple-700 to-pink-500 text-white @endif shadow-soft-2xl mr-2 flex h-8 w-8 items-center justify-center rounded-lg bg-white bg-center stroke-0 text-center xl:p-2.5">
                        <i class="ni ni-tv-2 "></i>
                    </div>
                    <span class="ml-1 duration-300 opacity-100 pointer-events-none ease-soft">Dashboard</span>
                </a>
            </li>

            @can('Manage Roles')
            <li class="mt-0.5 w-full">
                <a class="py-2.7 text-sm ease-nav-brand my-0 mx-4 flex items-center whitespace-nowrap px-4 transition-colors @if(str_contains(request()->fullUrl(), 'roles')) rounded-lg font-semibold text-slate-700 bg-white shadow-soft-xl @endif" href="{{route('roles.index')}}">
                    <div class="@if(str_contains(request()->fullUrl(), 'roles')) bg-gradient-to-tl from-purple-700 to-pink-500 text-white @endif shadow-soft-2xl mr-2 flex h-8 w-8 items-center justify-center rounded-lg bg-white bg-center stroke-0 text-center xl:p-2.5">
                        <i class="fa fa-user"></i>
                    </div>
                    <span class="ml-1 duration-300 opacity-100 pointer-events-none ease-soft">Roles</span>
                </a>
            </li>
            @endcan

            @can('Manage Users')
            <li class="mt-0.5 w-full">
                <a class="py-2.7 text-sm ease-nav-brand my-0 mx-4 flex items-center whitespace-nowrap px-4 transition-colors @if(str_contains(request()->fullUrl(), 'users')) rounded-lg font-semibold text-slate-700 bg-white shadow-soft-xl @endif" href="{{route('users.index')}}">
                    <div class="@if(str_contains(request()->fullUrl(), 'users')) bg-gradient-to-tl from-purple-700 to-pink-500 text-white @endif shadow-soft-2xl mr-2 flex h-8 w-8 items-center justify-center rounded-lg bg-white bg-center stroke-0 text-center xl:p-2.5">
                        <i class="fa fa-users"></i>
                    </div>
                    <span class="ml-1 duration-300 opacity-100 pointer-events-none ease-soft">Users</span>
                </a>
            </li>
            @endcan

            @can('Manage Categories')
            <li class="mt-0.5 w-full">
                <a class="py-2.7 text-sm ease-nav-brand my-0 mx-4 flex items-center whitespace-nowrap px-4 transition-colors @if(str_contains(request()->fullUrl(), 'categories')) rounded-lg font-semibold text-slate-700 bg-white shadow-soft-xl @endif" href="{{route('categories.index')}}">
                    <div class="@if(str_contains(request()->fullUrl(), 'categories')) bg-gradient-to-tl from-purple-700 to-pink-500 text-white @endif shadow-soft-2xl mr-2 flex h-8 w-8 items-center justify-center rounded-lg bg-white bg-center stroke-0 text-center xl:p-2.5">
                        <i class="fa fa-list"></i>
                    </div>
                    <span class="ml-1 duration-300 opacity-100 pointer-events-none ease-soft">Categories</span>
                </a>
            </li>
            @endcan

            @can('Manage Items')
            <li class="mt-0.5 w-full">
                <a class="py-2.7 text-sm ease-nav-brand my-0 mx-4 flex items-center whitespace-nowrap px-4 transition-colors @if(str_contains(request()->fullUrl(), 'items')) rounded-lg font-semibold text-slate-700 bg-white shadow-soft-xl @endif" href="{{route('items.index')}}">
                    <div class="@if(str_contains(request()->fullUrl(), 'items')) bg-gradient-to-tl from-purple-700 to-pink-500 text-white @endif shadow-soft-2xl mr-2 flex h-8 w-8 items-center justify-center rounded-lg bg-white bg-center stroke-0 text-center xl:p-2.5">
                        <i class="fa-solid fa-box"></i>
                    </div>
                    <span class="ml-1 duration-300 opacity-100 pointer-events-none ease-soft">items</span>
                </a>
            </li>
            @endcan

            @can('Manage Transactions')
            <li class="mt-0.5 w-full">
                <a class="py-2.7 text-sm ease-nav-brand my-0 mx-4 flex items-center whitespace-nowrap px-4 transition-colors @if(str_contains(request()->fullUrl(), 'transactions')) rounded-lg font-semibold text-slate-700 bg-white shadow-soft-xl @endif" href="{{route('transactions.index')}}">
                    <div class="@if(str_contains(request()->fullUrl(), 'transactions')) bg-gradient-to-tl from-purple-700 to-pink-500 text-white @endif shadow-soft-2xl mr-2 flex h-8 w-8 items-center justify-center rounded-lg bg-white bg-center stroke-0 text-center xl:p-2.5">
                        <i class="fa fa-shopping-cart"></i>
                    </div>
                    <span class="ml-1 duration-300 opacity-100 pointer-events-none ease-soft">Transactions</span>
                </a>
            </li>
            @endcan

            @can('Audit & Restore')
            <li class="mt-0.5 w-full">
                <a class="py-2.7 text-sm ease-nav-brand my-0 mx-4 flex items-center whitespace-nowrap px-4 transition-colors @if(str_contains(request()->fullUrl(), 'trash')) rounded-lg font-semibold text-slate-700 bg-white shadow-soft-xl @endif" href="{{route('trash.index')}}">
                    <div class="@if(str_contains(request()->fullUrl(), 'trash')) bg-gradient-to-tl from-purple-700 to-pink-500 text-white @endif shadow-soft-2xl mr-2 flex h-8 w-8 items-center justify-center rounded-lg bg-white bg-center stroke-0 text-center xl:p-2.5">
                        <i class="fa-solid fa-trash-can"></i>
                    </div>
                    <span class="ml-1 duration-300 opacity-100 pointer-events-none ease-soft">Trash</span>
                </a>
            </li>
            @endcan

        </ul>
    </div>

</aside>
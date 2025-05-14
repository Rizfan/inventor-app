<div class="container sticky top-0 z-sticky">
    <div class="flex flex-wrap -mx-3">
        <div class="w-full max-w-full px-3 flex-0">
            <!-- Navbar -->
            <nav class="absolute top-0 left-0 right-0 z-30 flex flex-wrap items-center px-4 py-2 mx-6 my-4 shadow-soft-2xl rounded-2xl bg-white/80 backdrop-blur-2xl backdrop-saturate-200 lg:flex-nowrap lg:justify-start"
                data-aos="fade-in"
                data-aos-duration="500"
                data-aos-once="true">
                <div class="flex items-center justify-between w-full p-0 pl-2 mx-auto flex-wrap-inherit">
                    <a class="py-2.375 text-xl mr-0 lg:mr-4 ml-4 whitespace-nowrap font-bold text-slate-700 lg:ml-0" href="/"> <img src="{{asset('/assets/img/logo-class-rank.svg')}}" alt="Logo" class="w-36"> </a>
                    <button navbar-trigger class="px-3 py-1 ml-2 leading-none transition-all bg-transparent border border-transparent border-solid rounded-lg shadow-none cursor-pointer text-lg ease-soft-in-out lg:hidden" type="button" aria-controls="navigation" aria-expanded="false" aria-label="Toggle navigation">
                        <span class="inline-block mt-2 align-middle bg-center bg-no-repeat bg-cover w-6 h-6 bg-none">
                            <span bar1 class="w-5.5 rounded-xs relative my-0 mx-auto block h-px bg-gray-600 transition-all duration-300"></span>
                            <span bar2 class="w-5.5 rounded-xs mt-1.75 relative my-0 mx-auto block h-px bg-gray-600 transition-all duration-300"></span>
                            <span bar3 class="w-5.5 rounded-xs mt-1.75 relative my-0 mx-auto block h-px bg-gray-600 transition-all duration-300"></span>
                        </span>
                    </button>
                    <div navbar-menu class="items-center flex-grow overflow-ellipsis transition-all duration-500 ease-soft lg-max:max-h-0 basis-full lg:flex lg:basis-auto">
                        <ul class="flex flex-col pl-0 lg:items-center mb-0 list-none lg:flex-row xl:ml-auto w-fit">
                            <li>
                                <a class="flex items-center px-4 py-2 mr-2 font-normal transition-all lg-max:opacity-0 duration-250 ease-soft-in-out text-sm hover:font-bold text-black lg:px-2" aria-current="page" href="/#hero">
                                    Home
                                </a>
                            </li>
                            <li>
                                <a class="block px-4 py-2 mr-2 font-normal transition-all lg-max:opacity-0 duration-250 ease-soft-in-out text-sm hover:font-bold text-black lg:px-2" aria-current="page" href="/#about">
                                    About us
                                </a>
                            </li>
                            <li>
                                <a class="block px-4 py-2 mr-2 font-normal transition-all lg-max:opacity-0 duration-250 ease-soft-in-out text-sm hover:font-bold text-black lg:px-2" aria-current="page" href="/#contact">
                                    Contact Us
                                </a>
                            </li>
                            @guest
                            <li>
                                <a href="/login" class="py-2 block font-normal transition-all lg-max:opacity-0 duration-250 ease-soft-in-out text-sm hover:font-bold text-black">
                                    <x-button color="dark">
                                        <span class="px-8">Login</span>
                                    </x-button>
                                </a>
                            </li>
                            @else
                            <li>
                                <x-dropdown align="right">
                                    <x-slot name="trigger">

                                        <span class="inline-flex rounded-md">
                                            <a a class="flex items-center px-4 py-2 mr-2 font-normal transition-all lg-max:opacity-0 duration-250 ease-soft-in-out text-sm hover:font-bold text-black lg:px-2" aria-current="page" href="#">
                                                {{ Auth::user()->name }}

                                                <svg class="ms-2 -me-0.5 h-4 w-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 8.25l-7.5 7.5-7.5-7.5" />
                                                </svg>
                                            </a>
                                        </span>
                                    </x-slot>

                                    <x-slot name="content">

                                        <!-- Account Management -->
                                        <div class="block px-4 py-2 text-xs text-gray-400">
                                            {{ Auth::user()->roles->pluck('name')[0] }}
                                        </div>

                                        <x-dropdown-link href="{{ route('dashboard') }}">
                                            {{ __('Dashboard') }}
                                        </x-dropdown-link>

                                        @can('Manage Roles')
                                        <x-dropdown-link href="{{ route('roles.index') }}">
                                            {{ __('Manage Roles') }}
                                        </x-dropdown-link>
                                        @endcan

                                        @can('Manage Users')
                                        <x-dropdown-link href="{{ route('users.index') }}">
                                            {{ __('Manage Users') }}
                                        </x-dropdown-link>
                                        @endcan

                                        @can('Manage Categories')
                                        <x-dropdown-link href="{{ route('categories.index') }}">
                                            {{ __('Manage Categories') }}
                                        </x-dropdown-link>
                                        @endcan

                                        @can('Manage Items')
                                        <x-dropdown-link href="{{ route('items.index') }}">
                                            {{ __('Manage Items') }}
                                        </x-dropdown-link>
                                        @endcan

                                        @can('Manage Transactions')
                                        <x-dropdown-link href="{{ route('transactions.index') }}">
                                            {{ __('Manage Transactions') }}
                                        </x-dropdown-link>
                                        @endcan

                                        @can('Audit & Restore')
                                        <x-dropdown-link href="{{ route('trash.index') }}">
                                            {{ __('Trash') }}
                                        </x-dropdown-link>
                                        @endcan

                                        <div class="border-t border-gray-200"></div>

                                        <!-- Account Management -->
                                        <div class="block px-4 py-2 text-xs text-gray-400">
                                            {{ __('Manage Account') }}
                                        </div>

                                        <x-dropdown-link href="{{ route('profile.show') }}">
                                            {{ __('Profile') }}
                                        </x-dropdown-link>


                                        <!-- Authentication -->
                                        <form method="POST" action="{{ route('logout') }}" x-data>
                                            @csrf

                                            <x-dropdown-link href="{{ route('logout') }}"
                                                @click.prevent="$root.submit();">
                                                {{ __('Log Out') }}
                                            </x-dropdown-link>
                                        </form>
                                    </x-slot>
                                </x-dropdown>
                            </li>
                            @endguest
                        </ul>
                    </div>
                </div>
            </nav>
        </div>
    </div>
</div>
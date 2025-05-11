<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>Class Rank</title>

    <!-- icon -->
    <link rel="icon" href="{{asset('assets/img/logo-class-rank-circle.svg')}}" type="image/x-icon">
    <link rel="shortcut icon" href="{{asset('assets/img/logo-class-rank-circle.svg')}}" type="image/x-icon">

    @include('includes.style')
    <style>
        * {
            scroll-behavior: smooth;
        }
    </style>
</head>

<body class="m-0 font-sans antialiased font-normal bg-gray-50  text-start text-base leading-default text-slate-500">

    <!-- navbar -->
    @include('includes.navbar-app')
    
    <main class="mt-0 transition-all duration-200 ease-soft-in-out ">
        @if (isset($header))
        <section class="w-full content-center bg-gradient-to-tl from-gray-900 to-slate-800 lg:py-30 py-30" id="hero">
            <div
                class=" w-10/12 mx-auto space-x-3 flex flex-col justify-between items-center text-center">
                <h2 class="text-4xl text-white font-bold">
                @if (isset($header))
                    {{ $header }}
                @else
                    {{ __('Laravel') }}
                @endif
                </h2>

                <!-- Page Heading -->
                @if (isset($addOns))
                    {{ $addOns }}
                @endif
            </div>
        </section>
        
        @endif
        @include('sweetalert::alert')

        {{ $slot }}

        <!-- footer -->
        <footer class="w-full bg-[#1E455A] text-white">
            <!-- bawah -->
            <div class="w-full bg-[#1E455A] border-t-2 py-6 text-white">
                <div
                    class="flex lg:justify-between justify-center mx-auto items-center lg:flex-row flex-col-reverse  lg:w-10/12 w-11/12">
                    <h4 class="text-sm text-white">
                        &copy;
                        <script>
                            document.write(new Date().getFullYear() + ",");
                        </script>
                        made with <i class="fa fa-heart"></i> by
                        <a href="https://www.rizfn.my.id" class="font-semibold hover:text-[#31b9d8] transition duration-150 ease-in-out" target="_blank">Rizfan Herlaya</a>.
                    </h4>
                    <ul class="flex space-x-4 flex-wrap justify-center lg:justify-end lg:mb-0 mb-4">
                        <li><a href="/#hero">Home</a></li>
                        <li><a href="/#about">About Us</a></li>
                        <li><a href="#class">Class</a></li>
                        <li><a href="/#faq">FAQ</a></li>
                    </ul>
                </div>
            </div>
        </footer>
        <!-- end footer -->

    </main>

    @include('includes.script')
    
    @if (isset($script))
        {{ $script }}
    @endif
</body>

</html>
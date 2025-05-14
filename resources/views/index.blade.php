<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <!-- SEO -->
    <meta name="title" content="Inventor">
    <meta name="description" content="">
    <meta property="og:title" content="Inventor">
    <meta property="og:image" content="{{asset('assets/img/logo-class-rank-circle.svg')}}">
    <meta property="og:url" content="https://class-rank.my.id">
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="Inventor">
    <meta property="og:locale" content="id_ID">
    <meta property="og:locale:alternate" content="en_US">
    <meta name="application-name" content="Inventor">

    <meta name="author" content="Rizfan Herlaya">
    <meta name="robots" content="index, follow, max-image-preview:large, max-snippet:-1, max-video-preview:-1">

    <title>Inventor</title>

    <!-- icon -->
    <link rel="icon" href="{{asset('assets/img/logo-class-rank-circle.svg')}}" type="image/x-icon">
    <link rel="shortcut icon" href="{{asset('assets/img/logo-class-rank-circle.svg')}}" type="image/x-icon">

    @include('includes.style')
    <style>
        * {
            scroll-behavior: smooth;
        }

        #particles-js {
            position: absolute;
            width: 100%;
            height: 100%;
            background-repeat: no-repeat;
            background-size: cover;
            background-position: 50% 50%;
        }
    </style>
</head>

<body class="m-0 font-sans antialiased font-normal bg-white text-start text-base leading-default text-slate-500">

    <!-- navbar -->
    @include('includes.navbar-app')

    <div id="particles-js"></div>
    <main class="mt-0 transition-all duration-200 ease-soft-in-out overflow-hidden">
        <section class="w-full min-h-screen content-center bg-black lg:py-40 py-20" id="hero">
            <div class=" w-10/12 mx-auto space-x-3 flex flex-col lg:flex-row justify-between items-center text-center lg:text-left ">
                <aside class="lg:w-6/12 w-10/12 text-white"
                    data-aos="fade-down"
                    data-aos-duration="500"
                    data-aos-easing="ease-in-out"
                    data-aos-mirror="true"
                    data-aos-once="false">

                    <!-- <h5 class="font-light leading-relaxed text-white">Selamat Datang!</h5> -->
                    <h1 class="text-5xl font-extrabold lg:leading-none text-white">
                        Effortless Inventory Management
                    </h1>
                    <p class="mb-8 lg:pr-16 pr-0 mt-10 text-lg text-neutral-400">
                        Manage and optimize your inventory with ease. Inventor is A web-based inventory management application designed to assist businesses in managing stock items efficiently and accurately.
                    </p>
                    <div class="flex flex-col lg:flex-row lg:space-x-8 space-y-4 lg:space-y-0 items-center mb-6 lg:mb-0">
                        <a href="#about">
                            <x-button color="success">
                                <span class="py-4 px-7 text-sm">
                                    Get Started
                                </span>
                            </x-button>
                        </a>
                    </div>
                </aside>
                <div class="lg:w-6/12 w-10/12 lg:mt-0 mt-10 flex justify-center items-center">
                    <img src="{{asset('assets/img/hero.png')}}" alt="HeroImage" class="lg:w-full w-11/12 lg:mb-0 mb-4 "
                        data-aos="fade-left"
                        data-aos-duration="500"
                        data-aos-easing="ease-in-out"
                        data-aos-mirror="true"
                        data-aos-once="false">
                </div>
            </div>
        </section>

        <section id="partner" class="w-10/12 mx-auto space-x-3 flex flex-col lg:flex-row justify-between items-center text-center lg:text-left py-10">
            <div class="lg:w-1/4 w-full lg:text-left text-center text-black">
                <h4 class="text-xl font-extrabold lg:leading-none text-black"
                    data-aos="fade-down"
                    data-aos-duration="500"
                    data-aos-easing="ease-in-out"
                    data-aos-mirror="true"
                    data-aos-once="false">
                    Our Support Partners
                </h4>
            </div>
            <div class="lg:w-3/4 w-full justify-center items-center">
                <div class="flex flex-col lg:flex-row justify-center lg:justify-between items-center">
                    <img src="{{asset('assets/img/logos/visa.png')}}" alt="Partner1" class="w-24 my-2 lg:ms-4"
                        data-aos="fade-right"
                        data-aos-duration="500"
                        data-aos-easing="ease-in-out"
                        data-aos-mirror="true"
                        data-aos-once="false">
                    <img src="{{asset('assets/img/logos/mastercard.png')}}" alt="Partner2" class="w-24 my-2 lg:ms-4"
                        data-aos="fade-right"
                        data-aos-duration="500"
                        data-aos-easing="ease-in-out"
                        data-aos-mirror="true"
                        data-aos-once="false">
                    <img src="{{asset('assets/img/logos/visa.png')}}" alt="Partner1" class="w-24 my-2 lg:ms-4"
                        data-aos="fade-right"
                        data-aos-duration="500"
                        data-aos-easing="ease-in-out"
                        data-aos-mirror="true"
                        data-aos-once="false">
                    <img src="{{asset('assets/img/logos/mastercard.png')}}" alt="Partner2" class="w-24 my-2 lg:ms-4"
                        data-aos="fade-right"
                        data-aos-duration="500"
                        data-aos-easing="ease-in-out"
                        data-aos-mirror="true"
                        data-aos-once="false">
                </div>
            </div>
        </section>

        <!-- about -->
        <section id="about" class="w-full content-center "
            data-aos="fade-in"
            data-aos-duration="500"
            data-aos-easing="ease-in-out"
            data-aos-mirror="true"
            data-aos-once="false">
            <div class="relative h-full overflow-hidden bg-cover bg-center py-10" style="background-image: url('https://raw.githubusercontent.com/creativetimofficial/public-assets/master/soft-ui-dashboard/assets/img/ivancik.jpg')">
                <span class="absolute top-0 left-0 w-full h-full bg-center bg-cover bg-black opacity-70"></span>
                <div class="relative z-10 flex flex-col flex-auto h-full p-4 text-center my-10 mx-auto w-full lg:w-10/12 lg:items-center">
                    <h2 class="pt-2 mb-6 text-3xl font-extrabold lg:leading-relaxed text-white"
                        data-aos="fade-right"
                        data-aos-duration="500"
                        data-aos-easing="ease-in-out"
                        data-aos-mirror="true"
                        data-aos-once="false">What is Inventor?</h2>
                    <p class="text-white text-lg lg:w-10/12"
                        data-aos="fade-left"
                        data-aos-duration="500"
                        data-aos-easing="ease-in-out"
                        data-aos-mirror="true"
                        data-aos-once="false">
                        Inventor is a web-based inventory management application designed to assist businesses in managing stock items efficiently and accurately. With its user-friendly interface and powerful features, Inventor simplifies the process of tracking inventory levels, managing suppliers, and generating reports. Whether you're a small business owner or part of a larger organization, Inventor provides the tools you need to optimize your inventory management and make informed decisions.
                    </p>
                </div>
            </div>
        </section>
        <!-- end about -->


        <!-- footer -->
        <footer class="w-full pt-16 text-white bg-gray-900"
            data-aos="fade-in"
            data-aos-duration="500"
            data-aos-easing="ease-in-out"
            data-aos-mirror="true"
            data-aos-once="false" id="contact">
            <div class="w-10/12 flex justify-between mx-auto lg:flex-row flex-col-reverse">
                <!-- Left -->
                <div class="lg:w-4/12">
                    <h1 class="text-3xl font-bold text-white">Inventor</h1>
                    <p class="mt-4 w-10/12">
                        Manage and optimize your inventory with ease.
                    </p>
                    <div
                        class="w-full bg-[#FCD980] flex text-black lg:mt-16 mt-8 rounded-t-lg p-6 lg:space-x-4 lg:space-y-0 space-y-4 lg:flex-row flex-col">
                        <div>
                            <h4 class="font-semibold mb-2">Email</h4>
                            <p class="text-sm">contact@email.com</p>
                        </div>
                        <div>
                            <h4 class="font-semibold mb-2">Telephone</h4>
                            <p class="text-sm">+62 215 2151 5165</p>
                        </div>
                    </div>
                </div>
                <!-- End left -->
                <!-- Right -->
                <div class="lg:w-8/12 flex justify-center lg:space-x-24 lg:flex-row flex-col lg:mb-0 mb-8">
                    <ul>
                        <li class="font-semibold text-lg mb-6">Social Media</li>
                        <li class="mb-1"><a href="#">Instagram</a></li>
                        <li class="mb-1"><a href="#">Twitter</a></li>
                        <li class="mb-1"><a href="#">LinkedIn</a></li>
                    </ul>
                    <ul>
                        <li class="font-semibold text-lg mb-6">Another Link</li>
                        <li class="mb-1"><a href="#">Company Overview</a></li>
                        <li class="mb-1"><a href="#">Career</a></li>
                    </ul>
                    <ul>
                        <li class="font-semibold text-lg mb-6">Support</li>
                        <li class="mb-1"><a href="#">About us</a></li>
                        <li class="mb-1"><a href="#">Contact Support</a></li>
                    </ul>
                </div>
                <!-- End Right -->
            </div>
            <!-- bawah -->
            <div class="w-full bg-white border-t-2 py-6 text-black">
                <div
                    class="flex lg:justify-between justify-center mx-auto items-center lg:flex-row flex-col-reverse  lg:w-10/12 w-11/12">
                    <h4 class="text-sm text-black">
                        &copy;
                        <script>
                            document.write(new Date().getFullYear() + ",");
                        </script>
                        made with <i class="fa fa-heart"></i> by
                        <a href="https://www.rizfn.my.id" class="font-semibold hover:text-[#31b9d8] transition duration-150 ease-in-out" target="_blank">Rizfan Herlaya</a>.
                    </h4>
                    <ul class="flex space-x-4 flex-wrap justify-center lg:justify-end lg:mb-0 mb-4">
                        <li><a href="#hero">Home</a></li>
                        <li><a href="#about">About Us</a></li>
                        <li><a href="#contact">Contact</a></li>
                    </ul>
                </div>
            </div>
        </footer>
        <!-- end footer -->

    </main>

    @include('includes.script')

    <script src="http://cdn.jsdelivr.net/particles.js/2.0.0/particles.min.js"></script> <!-- stats.js lib -->
    <script src="http://threejs.org/examples/js/libs/stats.min.js"></script>
    <script>
        /* ---- particles.js config ---- */

        particlesJS("particles-js", {
            "particles": {
                "number": {
                    "value": 50,
                    "density": {
                        "enable": true,
                        "value_area": 400
                    }
                },
                "color": {
                    "value": "#ffffff"
                },
                "shape": {
                    "type": "circle",
                    "stroke": {
                        "width": 0,
                        "color": "#000000"
                    },
                    "polygon": {
                        "nb_sides": 5
                    },
                },
                "opacity": {
                    "value": 0.05,
                    "random": true,
                    "anim": {
                        "enable": false,
                        "speed": 1,
                        "opacity_min": 0.1,
                        "sync": false
                    }
                },
                "size": {
                    "value": 3,
                    "random": true,
                    "anim": {
                        "enable": false,
                        "speed": 40,
                        "size_min": 0.1,
                        "sync": false
                    }
                },
                "line_linked": {
                    "enable": true,
                    "distance": 150,
                    "color": "#ffffff",
                    "opacity": 0.4,
                    "width": 1
                },
                "move": {
                    "enable": true,
                    "speed": 6,
                    "direction": "none",
                    "random": false,
                    "straight": false,
                    "out_mode": "out",
                    "bounce": false,
                    "attract": {
                        "enable": false,
                        "rotateX": 600,
                        "rotateY": 1200
                    }
                }
            },
            "interactivity": {
                "detect_on": "canvas",
                "events": {
                    "onhover": {
                        "enable": true,
                        "mode": "grab"
                    },
                    "onclick": {
                        "enable": true,
                        "mode": "push"
                    },
                    "resize": true
                },
                "modes": {
                    "grab": {
                        "distance": 140,
                        "line_linked": {
                            "opacity": 1
                        }
                    },
                    "bubble": {
                        "distance": 400,
                        "size": 40,
                        "duration": 2,
                        "opacity": 8,
                        "speed": 3
                    },
                    "repulse": {
                        "distance": 200,
                        "duration": 0.4
                    },
                    "push": {
                        "particles_nb": 4
                    },
                    "remove": {
                        "particles_nb": 2
                    }
                }
            },
            "retina_detect": true
        });
    </script>
</body>

</html>
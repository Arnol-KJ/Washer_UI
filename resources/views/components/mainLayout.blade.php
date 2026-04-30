<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>@yield('title')</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <script src="https://unpkg.com/flowbite@1.8.1/dist/flowbite.min.js"></script>
</head>
<nav class="sticky-nav sticky bg-linear-to-r from-black to-gray-500 transition-all w-full z-20 top-0 start-0 shadow-2xs h-fit mx-auto px-4 py-8">
    <div class="max-w-screen-7xl flex flex-wrap items-center justify-between mx-auto p-4">
        <span class="self-center text-xl text-heading font-semibold whitespace-nowrap text-white">
            @yield('headNav')</span>
        <button data-collapse-toggle="navbar-default" type="button"
            class="inline-flex items-center p-2 w-10 h-10 justify-center text-sm text-body rounded-base md:hidden hover:bg-neutral-secondary-soft hover:text-heading focus:outline-none focus:ring-2 focus:ring-neutral-tertiary"
            aria-controls="navbar-default" aria-expanded="false">
            <span class="sr-only">Open main menu</span>
            <svg class="w-6 h-6" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                fill="none" viewBox="0 0 24 24">
                <path stroke="currentColor" stroke-linecap="round" stroke-width="2" d="M5 7h14M5 12h14M5 17h14" />
            </svg>
        </button>
        <div class="hidden w-full md:block md:w-auto text-white mix-blend-difference" id="navbar-default">
            <ul
                class="font-semibold text-xl flex flex-col p-4 md:p-0 mt-4 bg-neutral-secondary-soft md:flex-row md:space-x-8 rtl:space-x-reverse md:mt-0 md:border-0 md:bg-neutral-primary text-white mix-blend-difference">
                <a href="#Welcome"
                    class="hover:text-white/70 transition md:hover:bg-transparent md:hover:text-fg-brand md:p-0 md:dark:hover:bg-transparent ">
                    Home</a>
                <a href=""
                    class="hover:text-white/70 transition md:hover:bg-transparent md:hover:text-fg-brand md:p-0 md:dark:hover:bg-transparent ">
                    About</a>
                <a href=""
                    class="hover:text-white/70 transition md:hover:bg-transparent md:hover:text-fg-brand md:p-0 md:dark:hover:bg-transparent ">
                    Promotion</a>
                <a href=""
                    class="hover:text-white/70 transition md:hover:bg-transparent md:hover:text-fg-brand md:p-0 md:dark:hover:bg-transparent ">
                    Contact</a>
            </ul>
        </div>
    </div>
</nav>


<body class="dark:bg-neutral-900">
    {{-- bg-linear-to-b from-black to-gray-400 min-h-[200vh] --}}

    <div class="container mx-auto px-4 text-center w-full mt-2 text-white mix-blend-difference">
        @yield('content')
    </div>

</body>

</html>

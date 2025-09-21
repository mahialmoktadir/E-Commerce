<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BlazeShop</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-gray-50">
    <header class="bg-white shadow-md sticky top-0 z-50">
        <div class="container mx-auto px-4 py-3 flex items-center justify-between">

            <a href="/" class="text-2xl font-bold text-cyan-600">BlazeShop</a>

            <form action="/search" method="get" class=" md:flex items-center justify-center w-1/2">
                    <div
                        class="flex items-center w-full bg-white rounded-full shadow-md border border-gray-200 overflow-hidden transition-all duration-300 focus-within:shadow-cyan-400 focus-within:ring-2 focus-within:ring-cyan-400">


                        <input type="text" placeholder="Search for products..."
                            class="w-full px-5 py-2 text-gray-700 outline-none bg-transparent placeholder-gray-400 transition-all duration-300 focus:pl-6">


                        <button
                            class="bg-cyan-500 text-white px-6 py-2 font-medium transition-all duration-300 hover:bg-cyan-600 hover:shadow-lg hover:shadow-cyan-400/50 active:scale-95">
                            🔍
                        </button>
                    </div>
            </form>

            <nav class="hidden lg:flex items-center space-x-6">
                <a href="/" class="hover:text-cyan-500">Home</a>
                <a href="/products" class="hover:text-cyan-500">Products</a>

                <div class="relative">
                    <button id="category-btn" class="hover:text-cyan-500 flex items-center focus:outline-none">
                        Categories
                        <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" stroke-width="2"
                            viewBox="0 0 24 24">
                            <path d="M19 9l-7 7-7-7" />
                        </svg>
                    </button>

                    <div id="category-menu" class="absolute hidden bg-white shadow-md rounded-lg mt-2 w-40">
                        <a href="{{ url('/category/men') }}" class="block px-4 py-2 hover:bg-gray-100">Men</a>
                        <a href="{{ url('/category/women') }}" class="block px-4 py-2 hover:bg-gray-100">Women</a>
                        <a href="{{ url('/category/kids') }}" class="block px-4 py-2 hover:bg-gray-100">Kids</a>
                        <a href="{{ url('/category/accessories') }}"
                            class="block px-4 py-2 hover:bg-gray-100">Accessories</a>
                    </div>
                </div>

                <a href="{{ url('/cart') }}" class="hover:text-cyan-500 text-yellow-500">Cart 🛒</a>

                @auth
                    <div class="flex items-center space-x-3">
                        <span class="font-semibold text-cyan-600">
                            Hi, {{ auth()->user()->name }}
                        </span>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="bg-red-500 text-white px-4 py-1 rounded hover:bg-red-600">
                                Logout
                            </button>
                        </form>
                    </div>
                @else
                    <a href="{{ route('login') }}"
                        class="bg-cyan-500 text-white px-4 py-2 rounded-lg hover:bg-cyan-600">Login</a>
                    <a href="{{ route('register') }}"
                        class="bg-gray-200 text-cyan-600 px-4 py-2 rounded hover:bg-gray-300">Signup</a>
                @endauth
            </nav>

            <button class="lg:hidden flex items-center text-gray-600" id="menu-btn">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path d="M4 6h16M4 12h16M4 18h16" />
                </svg>
            </button>
        </div>

        <div class="lg:hidden hidden flex-col bg-white border-t px-4 py-3 space-y-3" id="mobile-menu">
            <a href="/" class="block hover:text-cyan-500">Home</a>
            <a href="#products" class="block hover:text-cyan-500">Products</a>

            <details class="group">
                <summary class="cursor-pointer hover:text-cyan-500">Categories</summary>
                <div class="pl-4 mt-2 space-y-2">
                    <a href="{{ url('/category/men') }}" class="block hover:text-cyan-500">Men</a>
                    <a href="{{ url('/category/women') }}" class="block hover:text-cyan-500">Women</a>
                    <a href="{{ url('/category/kids') }}" class="block hover:text-cyan-500">Kids</a>
                    <a href="{{ url('/category/accessories') }}" class="block hover:text-cyan-500">Accessories</a>
                </div>
            </details>

            <a href="{{ url('/cart') }}" class="block hover:text-cyan-500">Cart 🛒</a>

            @auth
                <div class="flex items-center space-x-3">
                    <span class="font-semibold text-cyan-600">
                        Hi, {{ auth()->user()->name }}
                    </span>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="bg-red-500 text-white px-4 py-1 rounded hover:bg-red-600">
                            Logout
                        </button>
                    </form>
                </div>
            @else
                <a href="{{ route('login') }}"
                    class="block bg-cyan-500 text-white px-4 py-2 rounded-lg hover:bg-cyan-600">Login</a>
                <a href="{{ route('register') }}"
                    class="block bg-gray-200 text-cyan-600 px-4 py-2 rounded hover:bg-gray-300">Signup</a>
            @endauth
        </div>
    </header>

    <div>
        {{ $home }}
    </div>

    <script>
        const menuBtn = document.getElementById("menu-btn");
        const mobileMenu = document.getElementById("mobile-menu");

        menuBtn.addEventListener("click", () => {
            mobileMenu.classList.toggle("hidden");
        });

        const catBtn = document.getElementById("category-btn");
        const catMenu = document.getElementById("category-menu");

        catBtn.addEventListener("click", () => {
            catMenu.classList.toggle("hidden");
        });

        document.addEventListener("click", (e) => {
            if (!catBtn.contains(e.target) && !catMenu.contains(e.target)) {
                catMenu.classList.add("hidden");
            }
        });
    </script>

</body>

</html>

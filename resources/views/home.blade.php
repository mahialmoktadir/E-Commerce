<x-navbar>
    <x-slot name="home">
        <section class="bg-gradient-to-r from-cyan-600 to-blue-600 text-white py-24">
            <div class="container mx-auto text-center max-w-2xl">
                <h2 class="text-4xl md:text-5xl font-extrabold mb-6 leading-tight">
                    Welcome to <span class="text-yellow-300">BlazeShop</span>
                </h2>
                <p class="mb-8 text-lg md:text-xl">
                    Discover the latest products at unbeatable prices! Shop smarter, live better.
                </p>
                <a href="#products"
                    class="bg-white text-cyan-600 px-8 py-3 rounded-xl font-semibold shadow hover:bg-gray-100 transition">
                    Shop Now
                </a>
            </div>
        </section>

        <section class="container mx-auto py-16">
            <h3 class="text-3xl font-bold mb-10 text-center text-gray-800">Shop by Category</h3>
            <div class="grid grid-cols-2 md:grid-cols-4 gap-8">

                <div class="bg-white shadow-lg rounded-xl p-8 text-center hover:scale-105 transition">
                    <img src="{{ asset('images/male.png') }}" class="mx-auto mb-4" />
                    <p class="font-semibold text-lg">Men</p>
                </div>

                <div class="bg-white shadow-lg rounded-xl p-8 text-center hover:scale-105 transition">
                    <img src="{{ asset('images/female.png') }}" class="mx-auto mb-4" />
                    <p class="font-semibold text-lg">Women</p>
                </div>

                <div class="bg-white shadow-lg rounded-xl p-8 text-center hover:scale-105 transition">
                    <img src="{{ asset('images/child.jpg') }}" class="mx-auto mb-4" />
                    <p class="font-semibold text-lg">Kids</p>
                </div>

                <div class="bg-white shadow-lg rounded-xl p-8 text-center hover:scale-105 transition">
                    <img src="{{ asset('images/accessories.jpg') }}" class="mx-auto mb-4" />
                    <p class="font-semibold text-lg">Accessories</p>
                </div>

            </div>
        </section>


        <section id="products" class="container mx-auto py-12">
            <h3 class="text-2xl font-bold mb-6 text-center">Featured Products</h3>

            <div class="grid grid-cols-1 md:grid-cols-3 lg:grid-cols-4 gap-6">
                @forelse($products as $product)
                    <div class="bg-white shadow rounded-lg overflow-hidden hover:shadow-lg transition">
                        <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}"
                            class="w-full h-48 object-cover">
                        <div class="p-4">
                            <h4 class="font-semibold">{{ $product->name }}</h4>
                            <p class="text-cyan-600 font-bold">{{ $product->price }} TK</p>
                            <div class="mt-4 flex space-x-2">
                                <form action="{{ route('payment.show', $product->id) }}" method="GET">
                                    @csrf
                                    <button type="submit" class="bg-blue-500 text-white px-4 py-2 rounded cursor-pointer hover:bg-blue-700 transition-colors">
                                        Buy Now
                                    </button>
                                </form>
                                <form action="{{ route('cart.add', $product->id) }}" method="POST">
                                    @csrf
                                    <button type="submit" class="bg-yellow-500 text-white px-4 py-2 rounded cursor-pointer hover:bg-yellow-700 transition-colors">
                                        Add to Cart
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                @empty
                    <p class="text-center col-span-4">No products available yet!</p>
                @endforelse
            </div>
        </section>



        <footer class="bg-gray-900 text-gray-300 py-8 mt-16">
            <div
                class="container mx-auto flex flex-col md:flex-row justify-between items-center space-y-4 md:space-y-0">
                <p>&copy; {{ date('Y') }} BlazeShop. All Rights Reserved.</p>
                <div class="space-x-6">
                    <a href="#" class="hover:text-cyan-400">Privacy Policy</a>
                    <a href="#" class="hover:text-cyan-400">Terms of Service</a>
                    <a href="#" class="hover:text-cyan-400">Contact</a>
                </div>
            </div>
        </footer>

    </x-slot>
</x-navbar>

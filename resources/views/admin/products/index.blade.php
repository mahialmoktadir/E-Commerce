<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Product List</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-gray-50">

    <div class="container mx-auto px-4 py-12">
        <h1 class="text-3xl font-bold mb-6 text-center">Products</h1>

        <div class="mb-6 text-center">
            <a href="{{ route('admin.products.create') }}"
                class="bg-red-500 text-white px-4 py-2 rounded-lg hover:bg-red-600">Add New Product</a>
            <a href="{{ route('admin.home') }}"
                class="bg-cyan-500 text-white px-4 py-2 rounded-lg hover:bg-cyan-600">Back to Home</a>
        </div>

        @if (session('success'))
            <p class="text-green-600 mb-4 text-center">{{ session('success') }}</p>
        @endif

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            @foreach ($products as $product)
                <div class="bg-white p-4 rounded-lg shadow">
                    <img src="{{ asset('storage/' . urldecode($product->image)) }}" alt="{{ $product->name  }}"
                        class="w-32 h-32 object-cover">
                    <h2 class="font-semibold text-lg">{{ $product->name }}</h2>
                    <p class="text-cyan-600 font-bold">${{ $product->price }}</p>
                    <p class="text-gray-600 text-sm">{{ $product->description }}</p>
                </div>
            @endforeach
        </div>
    </div>

</body>

</html>

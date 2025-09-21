<!-- resources/views/product.blade.php -->
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $product->name ?? 'Product Details' }} | MyShop</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-gray-50">

    <section class="container mx-auto px-4 py-12">
        <div class="grid md:grid-cols-2 gap-8">
            <div>
                <a href="/products/{{ $product->id }}"><img src="{{ asset('storage/' . $product->image) }}"
                        alt="{{ $product->name }}" class="w-32 h-32 object-cover"></a>
                <div class="flex space-x-3">
                    @foreach ($product->images ?? [] as $img)
                        <img src="{{ $img }}"
                            class="w-20 h-20 object-cover rounded-lg cursor-pointer hover:ring-2 hover:ring-cyan-400">
                    @endforeach
                </div>
            </div>

            <div class="space-y-4">
                <h1 class="text-3xl font-bold text-gray-800">{{ $product->name }}</h1>
                <p class="text-cyan-600 text-2xl font-semibold">${{ $product->price }}</p>
                <p class="text-yellow-400">
                    @for ($i = 1; $i <= 5; $i++)
                        @if ($i <= $product->rating)
                            ★
                        @else
                            ☆
                        @endif
                    @endfor
                    ({{ $product->reviews_count ?? 0 }} Reviews)
                </p>

                <p class="text-gray-600">{{ $product->description }}</p>

                <div>
                    <label class="block mb-1 font-medium text-gray-700">Size</label>
                    <select name="size"
                        class="border rounded-lg px-3 py-2 w-full focus:ring-2 focus:ring-cyan-400 outline-none">
                        @foreach ($product->sizes ?? ['Small', 'Medium', 'Large', 'XL'] as $size)
                            <option value="{{ $size }}">{{ $size }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block mb-1 font-medium text-gray-700">Quantity</label>
                    <input type="number" min="1" value="1" name="quantity"
                        class="border rounded-lg px-3 py-2 w-full focus:ring-2 focus:ring-cyan-400 outline-none">
                </div>

                <form action="{{ route('cart.add', $product->id) }}" method="POST">
                    @csrf
                    <button type="submit" class="bg-cyan-500 text-white px-4 py-2 rounded">
                        Add to Cart
                    </button>
                </form>
            </div>
        </div>
    </section>

    <script>
        const qtyInput = document.querySelector('input[name="quantity"]');
        const hiddenQty = document.getElementById('hidden-qty');
        qtyInput.addEventListener('change', () => {
            hiddenQty.value = qtyInput.value;
        });
    </script>

</body>

</html>

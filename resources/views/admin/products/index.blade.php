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

        <div class="mb-6 text-center space-x-2">
            <a href="{{ route('admin.products.create') }}"
            class="bg-red-500 text-white px-4 py-2 rounded-lg hover:bg-red-600">Add New</a>
            <button type="button" id="toggleSelect"
                class="bg-gray-700 text-white px-4 py-2 rounded-lg hover:bg-gray-800">
                Delete
            </button>
            <a href="{{ route('admin.home') }}"
                class="bg-cyan-500 text-white px-4 py-2 rounded-lg hover:bg-cyan-600">Back to Home</a>

        </div>

        @if (session('success'))
            <p class="text-green-600 mb-4 text-center">{{ session('success') }}</p>
        @endif
        @if (session('error'))
            <p class="text-red-600 mb-4 text-center">{{ session('error') }}</p>
        @endif
        <form action="{{ route('admin.products.bulkDelete') }}" method="POST" id="deleteForm">
            @csrf
            @method('DELETE')

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                @foreach ($products as $product)
                    <div class="bg-white p-4 rounded-lg shadow relative">
                        <!-- Checkbox (Hidden by default) -->
                        <input type="checkbox" name="products[]" value="{{ $product->id }}"
                            class="product-checkbox absolute top-2 left-2 w-5 h-5 hidden">
                        <img src="{{ asset('storage/' . urldecode($product->image)) }}" alt="{{ $product->name  }}"
                            class="w-32 h-32 object-cover mx-auto">
                        <h2 class="font-semibold text-lg mt-2">{{ $product->name }}</h2>
                        <p class="text-cyan-600 font-bold">{{ $product->price }}&nbsp;TK</p>
                        <p class="text-gray-600 text-sm">{{ $product->description }}</p>
                    </div>
                @endforeach
            </div>

            <div class="text-center mt-6 hidden" id="deleteBtnWrapper">
                <button type="submit"
                    class="bg-red-500 text-white px-4 py-2 rounded-lg hover:bg-red-600">Delete Selected</button>
            </div>
        </form>

    </div>

    <script>
        const toggleBtn = document.getElementById('toggleSelect');
        const checkboxes = document.querySelectorAll('.product-checkbox');
        const deleteBtnWrapper = document.getElementById('deleteBtnWrapper');
        let selectMode = false;

        toggleBtn.addEventListener('click', () => {
            selectMode = !selectMode; // toggle state

            checkboxes.forEach(cb => {
                cb.classList.toggle('hidden', !selectMode);
                if (!selectMode) cb.checked = false; // uncheck all when exiting
            });

            deleteBtnWrapper.classList.toggle('hidden', !selectMode);

            toggleBtn.textContent = selectMode ? 'Cancel' : 'Delete';
        });
    </script>

</body>

</html>

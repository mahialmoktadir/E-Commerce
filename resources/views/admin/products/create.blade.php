<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Product</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-gray-50">

    <div class="container mx-auto px-4 py-12">
        <h1 class="text-3xl font-bold mb-6 text-center">Add New Product</h1>

        <div class="max-w-lg mx-auto bg-white p-8 rounded-xl shadow">
            <form action="{{ route('admin.products.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="mb-4">
                    <label class="block mb-1 font-medium">Product Name</label>
                    <input type="text" name="name" class="w-full border rounded px-3 py-2" required>
                </div>

                <div class="mb-4">
                    <label class="block mb-1 font-medium">Description</label>
                    <textarea name="description" class="w-full border rounded px-3 py-2" rows="3"></textarea>
                </div>

                <div class="mb-4">
                    <label class="block mb-1 font-medium">Price</label>
                    <input type="number" name="price" class="w-full border rounded px-3 py-2" required>
                </div>

                <div class="mb-4">
                    <label class="block mb-1 font-medium">Upload Image</label>
                    <input type="file" name="image" class="w-full border rounded px-3 py-2" required>
                </div>

                <div class="mb-4">
                    <label class="block mb-1 font-medium">Rating</label>
                    <input type="number" name="rating" min="1" max="5"
                        class="w-full border rounded px-3 py-2" value="5">
                </div>

                <div class="mb-4">
                    <label class="block mb-1 font-medium">Reviews Count</label>
                    <input type="number" name="reviews_count" class="w-full border rounded px-3 py-2" value="0">
                </div>

                <button type="submit" class="w-full bg-cyan-500 text-white py-2 rounded-lg hover:bg-cyan-600">Add
                    Product</button>
            </form>
        </div>
    </div>

</body>

</html>

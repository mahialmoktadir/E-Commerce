<!-- resources/views/admin/home.blade.php -->
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard | MyShop</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-gray-100 min-h-screen">


    <header class="bg-white shadow p-4 flex justify-between items-center">
        <h1 class="text-2xl font-bold text-cyan-600">Admin Dashboard</h1>
        <div>
            <a href="{{ route('home') }}" class="text-gray-600 hover:text-cyan-500" target="_blank">Back to Site</a>
        </div>
    </header>


    <main class="container mx-auto p-6">


        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">

            <div class="bg-white p-6 rounded-lg shadow hover:shadow-lg transition">
                <p class="text-gray-500">Total Products</p>
                <h2 class="text-2xl font-bold">{{ $totalProducts ?? 0 }}</h2>
            </div>

            <div class="bg-white p-6 rounded-lg shadow hover:shadow-lg transition">
                <p class="text-gray-500">Total Orders</p>
                <h2 class="text-2xl font-bold">0</h2>
            </div>

            <div class="bg-white p-6 rounded-lg shadow hover:shadow-lg transition">
                <p class="text-gray-500">Total Users</p>
                <h2 class="text-2xl font-bold">{{ $totalUsers ?? 0 }}</h2>
            </div>

        </div>


        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">

            <a href="{{ route('admin.products.create') }}"
                class="bg-cyan-500 text-white p-6 rounded-lg shadow hover:bg-cyan-600 text-center">
                <h3 class="font-bold text-lg mb-2">Add Product</h3>
                <p>Add new product to catalog</p>
            </a>

            <a href="{{ route('admin.products.index') }}"
                class="bg-white p-6 rounded-lg shadow hover:shadow-lg text-center">
                <h3 class="font-bold text-lg mb-2">Product List</h3>
                <p>View all products</p>
            </a>

            <a href="/admin/users" class="bg-white p-6 rounded-lg shadow hover:shadow-lg text-center">
                <h3 class="font-bold text-lg mb-2">Users</h3>
                <p>Manage users</p>
            </a>

            <a href="{{ route('admin.payments.index') }}"
                class="bg-white p-6 rounded-lg shadow hover:shadow-lg text-center">
                <h3 class="font-bold text-lg mb-2">Payments</h3>
                <p>View all payments</p>
            </a>

        </div>

    </main>

</body>

</html>

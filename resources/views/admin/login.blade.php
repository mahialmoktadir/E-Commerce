<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Admin Login</title>
@vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-100 flex items-center justify-center min-h-screen">

<div class="bg-white p-8 rounded-xl shadow-lg w-full max-w-md">
    <h1 class="text-2xl font-bold mb-6 text-center text-cyan-600">Admin Login</h1>

    @if($errors->any())
        <div class="bg-red-100 text-red-700 p-3 rounded mb-4">{{ $errors->first() }}</div>
    @endif

    <form action="{{ route('admin.login.submit') }}" method="POST" class="space-y-4">
        @csrf
        <input type="email" name="email" placeholder="Email" class="w-full border rounded px-3 py-2" required>
        <input type="password" name="password" placeholder="Password" class="w-full border rounded px-3 py-2" required>
        <button type="submit" class="w-full bg-cyan-500 text-white py-2 rounded-lg hover:bg-cyan-600">Login</button>
    </form>

    <p class="mt-4 text-center">Don't have an account? <a href="{{ route('admin.register') }}" class="text-cyan-500">Register</a></p>
</div>

</body>
</html>

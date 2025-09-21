<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Admin Login</title>
@vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-100 flex items-center justify-center min-h-screen">
<div class="bg-white p-8 rounded-xl shadow-lg w-full max-w-md mx-auto mt-20">
<h1 class="text-2xl font-bold mb-6 text-center text-cyan-600">Admin Register</h1>

<form action="{{ route('admin.register.submit') }}" method="POST" class="space-y-4">
    @csrf
    <input type="text" name="name" placeholder="Name" class="w-full border rounded px-3 py-2" required>
    <input type="email" name="email" placeholder="Email" class="w-full border rounded px-3 py-2" required>
    <input type="password" name="password" placeholder="Password" class="w-full border rounded px-3 py-2" required>
    <input type="password" name="password_confirmation" placeholder="Confirm Password" class="w-full border rounded px-3 py-2" required>
    <button type="submit" class="w-full bg-cyan-500 text-white py-2 rounded-lg hover:bg-cyan-600">Register</button>
</form>
</div>

</body>
</html>

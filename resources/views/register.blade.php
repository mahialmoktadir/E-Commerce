<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign Up</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-gray-100 flex items-center justify-center min-h-screen">

    <div class="w-full max-w-md bg-white rounded-2xl shadow-lg p-8">

        <div class="text-center mb-6">
            <h1 class="text-3xl font-bold text-gray-800">BlazeShop</h1>
            <p class="text-gray-500">Create your account</p>
        </div>

        <form action="{{ route('register') }}" method="POST" class="space-y-5">
            @csrf

            <div>
                <label for="name" class="block text-sm font-medium text-gray-700">Full Name</label>
                <input type="text" id="name" name="name" required
                    class="w-full mt-1 px-4 py-2 border rounded-lg focus:ring-2 focus:ring-cyan-400 focus:outline-none">
            </div>


            <div>
                <label for="email" class="block text-sm font-medium text-gray-700">Email Address</label>
                <input type="email" id="email" name="email" required
                    class="w-full mt-1 px-4 py-2 border rounded-lg focus:ring-2 focus:ring-cyan-400 focus:outline-none">
            </div>


            <div>
                <label for="password" class="block text-sm font-medium text-gray-700">Password</label>
                <input type="password" id="password" name="password" required
                    class="w-full mt-1 px-4 py-2 border rounded-lg focus:ring-2 focus:ring-cyan-400 focus:outline-none">
            </div>


            <div>
                <label for="password_confirmation" class="block text-sm font-medium text-gray-700">Confirm
                    Password</label>
                <input type="password" id="password_confirmation" name="password_confirmation" required
                    class="w-full mt-1 px-4 py-2 border rounded-lg focus:ring-2 focus:ring-cyan-400 focus:outline-none">
            </div>


            <button type="submit"
                class="w-full bg-cyan-500 text-white py-2 rounded-lg font-semibold hover:bg-cyan-600 transition">
                Sign Up
            </button>
            @if ($errors->any())
                <div class="bg-red-100 text-red-700 p-3 rounded mb-4">
                    <ul class="list-disc pl-5">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

        </form>


        <div class="my-6 flex items-center">
            <div class="flex-grow border-t border-gray-300"></div>
            <span class="mx-3 text-gray-500 text-sm">OR</span>
            <div class="flex-grow border-t border-gray-300"></div>
        </div>

        ->
        <div class="space-y-3">
            <button
                class="w-full flex items-center justify-center border border-gray-300 py-2 rounded-lg hover:bg-gray-50">
                <img src="https://img.icons8.com/color/24/google-logo.png" alt="Google" class="mr-2">
                Sign up with Google
            </button>
            <button
                class="w-full flex items-center justify-center border border-gray-300 py-2 rounded-lg hover:bg-gray-50">
                <img src="https://img.icons8.com/ios-filled/24/facebook-new.png" alt="Facebook" class="mr-2">
                Sign up with Facebook
            </button>
        </div>


        <p class="text-center text-sm text-gray-600 mt-6">
            Already have an account?
            <a href="{{ route('login') }}" class="text-cyan-500 font-medium hover:underline">Login</a>
        </p>
    </div>

</body>

</html>

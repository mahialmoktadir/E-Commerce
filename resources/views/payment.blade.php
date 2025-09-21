@extends('layouts.app')

@section('content')
    <div class="container py-10">
        <div class="flex justify-center">
            <div class="w-full max-w-md">

                <div class="mb-4 text-right">
                    <a href="{{ route('home') }}"
                        class="inline-block px-4 py-2 bg-gray-100 text-gray-700 font-medium rounded-lg shadow hover:bg-gray-200 hover:text-gray-900 transition duration-300">
                        ⏪ Exit
                    </a>
                </div>

                <div
                    class="bg-white rounded-xl shadow-lg overflow-hidden transform transition duration-500 hover:scale-[1.02]">
                    <div class="bg-gradient-to-r from-pink-500 to-fuchsia-600 text-white text-center py-4">
                        <h2 class="text-xl font-semibold tracking-wide animate-pulse">📱 bKash Payment</h2>
                    </div>
                    <div class="p-6 space-y-5">
                        <form method="POST" action="{{ route('bkash.payment') }}" class="space-y-4">
                            @csrf
                            <div>
                                <label for="bkash_number" class="block text-sm font-medium text-gray-700">bKash
                                    Number</label>
                                <input type="text" id="bkash_number" name="bkash_number" maxlength="11" required
                                    class="mt-1 block w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-pink-500 transition duration-300">
                            </div>
                            <div>
                                <label for="trx_id" class="block text-sm font-medium text-gray-700">Transaction ID</label>
                                <input type="text" id="trx_id" name="trx_id" required
                                    class="mt-1 block w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-pink-500 transition duration-300">
                            </div>
                            <div>
                                <label for="amount" class="block text-sm font-medium text-gray-700">Amount (৳)</label>
                                @if (session('selected_total'))
                                    <div class="text-center mb-4 text-lg font-semibold text-pink-600">
                                        🧾 Total Amount to Pay: ৳{{ session('selected_total') }}
                                    </div>
                                @endif
                                <input type="number" id="amount" name="amount" min="1" step="0.01" required
                                    value="{{ session('selected_total') }}"
                                    class="mt-1 block w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-pink-500 transition duration-300">
                            </div>
                            <button type="submit"
                                class="w-full py-2 px-4 bg-gradient-to-r from-pink-500 to-pink-700 text-white font-semibold rounded-lg shadow-md hover:from-pink-600 hover:to-pink-800 focus:outline-none focus:ring-2 focus:ring-pink-500 transition duration-300 transform hover:scale-[1.02]">
                                ✅ Confirm Payment
                            </button>
                        </form>
                        <div class="text-sm text-gray-500 text-center pt-2">
                            📌 Please send the amount to <span class="font-semibold text-pink-600">01XXXXXXXXX</span> via
                            bKash and enter the Transaction ID above.
                        </div>
                        @if (session('success'))
                            <div class="bg-green-100 text-green-700 p-3 rounded mb-4 text-center">
                                {{ session('success') }}
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

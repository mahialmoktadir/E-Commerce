<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bkash Payments</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-gray-100">
    <div class="container mx-auto py-12">
        <h1 class="text-2xl font-bold mb-6 text-center">📑 Bkash Payments</h1>

        @if (session('success'))
            <p class="text-green-600 mb-4 text-center">{{ session('success') }}</p>
        @endif

        <div class="overflow-x-auto">
            <table class="min-w-full bg-white shadow-md rounded-lg">
                <thead class="bg-gray-200">
                    <tr>
                        <th class="py-2 px-4 border">ID</th>
                        <th class="py-2 px-4 border">Bkash Number</th>
                        <th class="py-2 px-4 border">Transaction ID</th>
                        <th class="py-2 px-4 border">Amount</th>
                        <th class="py-2 px-4 border">Date</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($payments as $payment)
                        <tr class="text-center">
                            <td class="py-2 px-4 border">{{ $payment->id }}</td>
                            <td class="py-2 px-4 border">{{ $payment->bkash_number }}</td>
                            <td class="py-2 px-4 border">{{ $payment->trx_id }}</td>
                            <td class="py-2 px-4 border text-green-600 font-bold">{{ $payment->amount }} TK</td>
                            <td class="py-2 px-4 border">{{ $payment->created_at->format('d M Y, h:i A') }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="py-4 text-center text-gray-500">No payments found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</body>

</html>

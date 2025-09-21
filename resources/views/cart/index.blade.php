@extends('layouts.app')

@section('content')
    <div class="container mx-auto py-12">
        <h2 class="text-3xl font-bold mb-6 text-center">Your Cart</h2>

        @if (session('success'))
            <div class="bg-green-100 text-green-700 p-3 rounded mb-4">
                {{ session('success') }}
            </div>
        @endif

        @if ($cart && count($cart) > 0)
            <form id="cartForm" action="{{ route('payment.show')}}" method="GET">
                @csrf
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    @foreach ($cart as $id => $item)
                        @php $total = $item['price'] * $item['quantity']; @endphp
                        <div class="border rounded-xl p-4 flex flex-col items-center relative">
                            <input type="checkbox" class="absolute top-2 right-2 w-5 h-5 item-checkbox"
                                name="selected_items[]" value="{{ $id }}" data-price="{{ $total }}">
                            <img src="{{ asset('storage/' . $item['image']) }}" class="w-32 h-32 object-cover mb-3 rounded">
                            <h3 class="text-lg font-semibold">{{ $item['name'] }}</h3>
                            <p class="mt-1">Price: ${{ $item['price'] }}</p>
                            <p class="mt-1">Qty: {{ $item['quantity'] }}</p>
                            <p class="mt-1 font-bold">Total: ${{ $total }}</p>

                        </div>
                    @endforeach
                </div>

                <div class="mt-8 text-right">
                    <p class="text-xl font-bold mb-4">Selected Total: $<span id="selectedTotal">0</span></p>
                    <input type="hidden" name="amount" id="hiddenAmount">
                    <button type="submit" id="buyButton" disabled
                        class="bg-green-500 text-white px-6 py-2 rounded hover:bg-green-600 disabled:opacity-50">
                        Buy Selected
                    </button>
                </div>
            </form>
        @else
            <p class="text-center">Your cart is empty!</p>
        @endif
    </div>

    <script>
        const checkboxes = document.querySelectorAll('.item-checkbox');
        const totalSpan = document.getElementById('selectedTotal');
        const buyButton = document.getElementById('buyButton');

        function updateTotal() {
            let total = 0;
            let anyChecked = false;
            checkboxes.forEach(cb => {
                if (cb.checked) {
                    total += parseFloat(cb.dataset.price);
                    anyChecked = true;
                }
            });
            totalSpan.textContent = total.toFixed(2);
            buyButton.disabled = !anyChecked;
        }

        checkboxes.forEach(cb => cb.addEventListener('change', updateTotal));

        function updateTotal() {
            let total = 0;
            let anyChecked = false;
            checkboxes.forEach(cb => {
                if (cb.checked) {
                    total += parseFloat(cb.dataset.price);
                    anyChecked = true;
                }
            });
            totalSpan.textContent = total.toFixed(2);
            buyButton.disabled = !anyChecked;

            document.getElementById('hiddenAmount').value = total.toFixed(2);
        }
    </script>
@endsection

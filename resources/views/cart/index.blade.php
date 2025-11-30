@extends('layouts.app')

@section('content')
<h1 class="text-3xl font-bold text-gray-800 mb-6">Shopping Cart</h1>

@if(empty($cart))
    <div class="bg-white rounded-lg shadow p-12 text-center">
        <p class="text-gray-600 text-lg">Your cart is empty</p>
        <a href="{{ route('products.index') }}" class="inline-block mt-4 bg-blue-600 hover:bg-blue-700 text-white px-6 py-2 rounded-lg">
            Continue Shopping
        </a>
    </div>
@else
    <div class="space-y-4">
        @php $total = 0; @endphp

        @foreach($cart as $id => $details)
            @php $total += $details['price'] * $details['quantity']; @endphp

            <div class="bg-white rounded-lg shadow p-6 flex justify-between items-center">
                <div class="flex-1">
                    <h3 class="text-xl font-semibold">{{ $details['name'] }}</h3>
                    <p class="text-gray-600">${{ number_format($details['price'], 2) }} x {{ $details['quantity'] }}</p>
                </div>

                <div class="flex items-center space-x-4">
                    <form action="{{ route('cart.update', $id) }}" method="POST" class="flex items-center">
                        @csrf
                        @method('PATCH')
                        <input type="number" name="quantity" value="{{ $details['quantity'] }}" min="1" class="w-20 border rounded px-2 py-1">
                        <button type="submit" class="ml-2 bg-blue-600 text-white px-4 py-1 rounded">Update</button>
                    </form>

                    <p class="text-xl font-bold text-blue-600">${{ number_format($details['price'] * $details['quantity'], 2) }}</p>

                    <form action="{{ route('cart.remove', $id) }}" method="POST">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="text-red-600 hover:text-red-800">Remove</button>
                    </form>
                </div>
            </div>
        @endforeach

        <div class="bg-white rounded-lg shadow p-6">
            <div class="flex justify-between items-center mb-4">
                <span class="text-2xl font-bold">Total:</span>
                <span class="text-3xl font-bold text-blue-600">${{ number_format($total, 2) }}</span>
            </div>

            <form action="{{ route('orders.store') }}" method="POST">
                @csrf
                <button type="submit" class="w-full bg-green-600 hover:bg-green-700 text-white py-3 rounded-lg font-semibold text-lg">
                    Proceed to Checkout
                </button>
            </form>
        </div>
    </div>
@endif
@endsection

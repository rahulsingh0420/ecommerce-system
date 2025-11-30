@extends('layouts.app')

@section('content')
<h1 class="text-3xl font-bold text-gray-800 mb-6">My Orders</h1>

@if($orders->isEmpty())
    <div class="bg-white rounded-lg shadow p-12 text-center">
        <p class="text-gray-600 text-lg">No orders yet</p>
    </div>
@else
    <div class="space-y-4">
        @foreach($orders as $order)
            <div class="bg-white rounded-lg shadow p-6">
                <div class="flex justify-between items-start mb-4">
                    <div>
                        <h3 class="text-xl font-semibold">Order #{{ $order->id }}</h3>
                        <p class="text-gray-600">{{ $order->created_at->format('M d, Y h:i A') }}</p>
                    </div>
                    <span class="px-4 py-1 bg-green-100 text-green-800 rounded-full text-sm font-semibold">
                        {{ ucfirst($order->status) }}
                    </span>
                </div>

                <div class="border-t pt-4">
                    @foreach($order->orderItems as $item)
                        <div class="flex justify-between text-sm mb-2">
                            <span>{{ $item->product->name }} x {{ $item->quantity }}</span>
                            <span class="font-semibold">${{ number_format($item->price * $item->quantity, 2) }}</span>
                        </div>
                    @endforeach
                </div>

                <div class="border-t pt-4 mt-4 flex justify-between items-center">
                    <span class="text-lg font-semibold">Total:</span>
                    <span class="text-2xl font-bold text-blue-600">${{ number_format($order->total_amount, 2) }}</span>
                </div>
            </div>
        @endforeach
    </div>
@endif
@endsection

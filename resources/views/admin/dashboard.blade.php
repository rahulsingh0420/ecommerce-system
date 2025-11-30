@extends('layouts.app')

@section('content')
<h1 class="text-3xl font-bold text-gray-800 mb-6">Admin Dashboard</h1>

<div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
    <div class="bg-blue-50 rounded-lg p-6 shadow">
        <h3 class="text-gray-600 mb-2">Total Orders</h3>
        <p class="text-4xl font-bold text-blue-600">{{ $totalOrders }}</p>
    </div>

    <div class="bg-green-50 rounded-lg p-6 shadow">
        <h3 class="text-gray-600 mb-2">Total Revenue</h3>
        <p class="text-4xl font-bold text-green-600">${{ number_format($totalRevenue, 2) }}</p>
    </div>

    <div class="bg-purple-50 rounded-lg p-6 shadow">
        <h3 class="text-gray-600 mb-2">Total Users</h3>
        <p class="text-4xl font-bold text-purple-600">{{ $totalUsers }}</p>
    </div>
</div>

<h2 class="text-2xl font-bold text-gray-800 mb-4">All Orders</h2>

<div class="space-y-4">
    @foreach($orders as $order)
        <div class="bg-white rounded-lg shadow p-6">
            <div class="flex justify-between items-start mb-4">
                <div>
                    <h3 class="text-xl font-semibold">Order #{{ $order->id }}</h3>
                    <p class="text-gray-600">Customer: {{ $order->user->name }}</p>
                    <p class="text-gray-600">{{ $order->created_at->format('M d, Y h:i A') }}</p>
                </div>
                <div class="text-right">
                    <span class="px-4 py-1 bg-green-100 text-green-800 rounded-full text-sm font-semibold">
                        {{ ucfirst($order->status) }}
                    </span>
                    <p class="text-2xl font-bold text-blue-600 mt-2">${{ number_format($order->total_amount, 2) }}</p>
                </div>
            </div>

            <div class="border-t pt-4">
                <p class="font-semibold mb-2">Items:</p>
                @foreach($order->orderItems as $item)
                    <div class="flex justify-between text-sm text-gray-600 mb-1">
                        <span>{{ $item->product->name }} x {{ $item->quantity }}</span>
                        <span>${{ number_format($item->price * $item->quantity, 2) }}</span>
                    </div>
                @endforeach
            </div>
        </div>
    @endforeach
</div>
@endsection

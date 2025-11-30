@extends('layouts.app')

@section('content')
<h1 class="text-3xl font-bold text-gray-800 mb-6">Products</h1>

<div class="grid grid-cols-1 md:grid-cols-3 lg:grid-cols-4 gap-6">
    @foreach($products as $product)
        <div class="bg-white rounded-lg shadow-md p-6">
            <div class="text-6xl text-center mb-4">📦</div>
            <h3 class="text-xl font-semibold text-gray-800">{{ $product->name }}</h3>
            <p class="text-2xl font-bold text-blue-600 my-2">${{ number_format($product->price, 2) }}</p>
            <p class="text-sm text-gray-600 mb-4">Stock: <span class="font-semibold">{{ $product->stock }}</span></p>

            @auth
                <form action="{{ route('cart.add', $product) }}" method="POST">
                    @csrf
                    <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 text-white py-2 rounded-lg font-semibold">
                        Add to Cart
                    </button>
                </form>
            @else
                <a href="{{ route('login') }}" class="block w-full bg-gray-600 hover:bg-gray-700 text-white py-2 rounded-lg font-semibold text-center">
                    Login to Buy
                </a>
            @endauth
        </div>
    @endforeach
</div>
@endsection

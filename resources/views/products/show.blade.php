@extends('layouts.app')

@section('content')
<div class="py-12">
    <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white shadow sm:rounded-lg overflow-hidden">
            <div class="px-6 py-8">
                <div class="flex items-start justify-between">
                    <div>
                        <h1 class="text-2xl font-bold text-gray-900">{{ $product->name }}</h1>
                        <p class="mt-2 text-sm text-gray-500">Created: {{ \Carbon\Carbon::parse($product->created_at)->format('M d, Y H:i') }}</p>
                    </div>
                    <div class="flex items-center space-x-3">
                        <a href="{{ route('products.edit', $product->id) }}" class="inline-flex items-center px-4 py-2 border rounded-md shadow-sm text-sm font-medium focus:outline-none focus:ring-2 focus:ring-offset-2 text-gray-700 bg-white border-gray-300 hover:bg-gray-50 focus:ring-indigo-500">Edit</a>

                        <form method="POST" action="{{ route('products.destroy', $product->id) }}" onsubmit="return confirm('Delete this product?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="inline-flex items-center px-4 py-2 border rounded-md shadow-sm text-sm font-medium focus:outline-none focus:ring-2 focus:ring-offset-2 text-white bg-red-600 hover:bg-red-700 focus:ring-red-500">Delete</button>
                        </form>
                    </div>
                </div>

                <div class="mt-6 prose max-w-none text-gray-700">
                    {!! nl2br(e($product->description)) !!}
                </div>
            </div>

            <div class="border-t px-6 py-4 bg-gray-50 flex items-center justify-between">
                <a href="{{ route('products.index') }}" class="text-sm text-gray-600 hover:text-gray-800">&larr; Back to products</a>
                <div class="text-sm text-gray-500">ID: {{ $product->id }}</div>
            </div>
        </div>
    </div>
</div>
@endsection

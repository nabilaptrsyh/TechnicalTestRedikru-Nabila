@extends('layouts.app')

@section('content')
<div class="py-12">
    <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white shadow sm:rounded-lg p-6">
            <div class="mb-6">
                <h2 class="text-2xl font-semibold text-gray-900">Edit Product</h2>
                <p class="mt-1 text-sm text-gray-600">Update the product details below.</p>
            </div>

            @if ($product)
                @php
                    $errors = $errors ?? new \Illuminate\Support\ViewErrorBag();
                    $name = old('name', $product->name ?? '');
                    $description = old('description', $product->description ?? '');
                @endphp

                <form method="POST" action="{{ route('products.update', $product->id) }}">
                    @csrf
                    @method('PUT')
                    <div>
                        <label for="name" class="block text-sm font-medium text-gray-700">Name</label>
                        <div class="mt-1">
                            <input id="name" name="name" type="text" value="{{ $name }}" class="block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm" />
                        </div>
                        @error('name')<p class="mt-2 text-sm text-red-600">{{ $message }}</p>@enderror
                    </div>

                    <div class="mt-4">
                        <label for="description" class="block text-sm font-medium text-gray-700">Description</label>
                        <div class="mt-1">
                            <textarea id="description" name="description" rows="6" class="block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">{{ $description }}</textarea>
                        </div>
                        @error('description')<p class="mt-2 text-sm text-red-600">{{ $message }}</p>@enderror
                    </div>

                    <div class="mt-6 flex items-center space-x-3">
                        <button type="submit" class="inline-flex items-center px-4 py-2 border rounded-md shadow-sm text-sm font-medium focus:outline-none focus:ring-2 focus:ring-offset-2 text-white bg-indigo-600 hover:bg-indigo-700 focus:ring-indigo-500">Save</button>
                        <a href="{{ route('products.show', $product->id) }}" class="text-sm text-gray-500 hover:text-gray-700">Cancel</a>
                    </div>
                </form>

                <div class="mt-4">
                    <a href="{{ route('products.show', $product->id) }}" class="text-sm text-gray-500 hover:text-gray-700">&larr; Back to product</a>
                </div>
            @else
                <div class="text-center py-10">
                    <h3 class="text-lg font-medium text-gray-900">Product not found</h3>
                    <p class="mt-2 text-sm text-gray-500">The product you are trying to edit does not exist.</p>
                    <div class="mt-4">
                        <a href="{{ route('products.index') }}" class="text-sm text-gray-500 hover:text-gray-700">&larr; Back to products</a>
                    </div>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection

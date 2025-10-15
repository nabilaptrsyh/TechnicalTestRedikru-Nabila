@extends('layouts.app')

@section('content')
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="mb-8 sm:flex sm:items-center sm:justify-between">
                <h1 class="text-3xl font-bold text-gray-900">Products</h1>
                <div class="mt-4 sm:mt-0">
                    <a href="{{ route('products.create') }}" class="inline-flex items-center px-4 py-2 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                        <svg class="-ml-1 mr-2 h-5 w-5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                            <path fill-rule="evenodd" d="M10 5a1 1 0 011 1v3h3a1 1 0 110 2h-3v3a1 1 0 11-2 0v-3H6a1 1 0 110-2h3V6a1 1 0 011-1z" clip-rule="evenodd" />
                        </svg>
                        Add Product
                    </a>
                </div>
            </div>

            @if(session('success'))
                <div class="mb-8 rounded-md bg-green-50 p-4">
                    <div class="flex">
                        <div class="flex-shrink-0">
                            <svg class="h-5 w-5 text-green-400" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                            </svg>
                        </div>
                        <div class="ml-3">
                            <p class="text-sm font-medium text-green-800">{{ session('success') }}</p>
                        </div>
                    </div>
                </div>
            @endif

            <div class="grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-3">
                @forelse($products as $product)
                    <div class="relative group bg-white border border-gray-200 rounded-lg shadow-sm overflow-hidden hover:shadow-lg transition-shadow duration-200">
                        <div class="p-6">
                            <h3 class="text-lg font-medium text-gray-900 truncate group-hover:text-indigo-600">
                                <a href="{{ route('products.show', $product->id) }}" class="focus:outline-none">
                                    {{ $product->name }}
                                </a>
                            </h3>
                            <p class="mt-3 text-sm text-gray-500 line-clamp-3">
                                {{ strlen($product->description) > 120 ? substr($product->description, 0, 117) . '...' : $product->description }}
                            </p>
                            <div class="mt-6 flex items-center justify-between">
                                <div class="flex items-center space-x-4">
                                    <a href="{{ route('products.show', $product->id) }}" class="inline-flex items-center px-4 py-2 border rounded-md shadow-sm text-sm font-medium focus:outline-none focus:ring-2 focus:ring-offset-2 text-white bg-indigo-600 hover:bg-indigo-700 focus:ring-indigo-500">View Details</a>
                                    <a href="{{ route('products.edit', $product->id) }}" class="inline-flex items-center px-4 py-2 border rounded-md shadow-sm text-sm font-medium focus:outline-none focus:ring-2 focus:ring-offset-2 text-gray-700 bg-white border-gray-300 hover:bg-gray-50 focus:ring-indigo-500">Edit</a>
                                </div>
                                <div class="text-sm text-gray-500">
                                    {{ \Carbon\Carbon::parse($product->created_at)->format('M d, Y') }}
                                </div>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-span-full">
                        <div class="text-center">
                            <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4" />
                            </svg>
                            <p class="mt-2 text-sm text-gray-500">No products found.</p>
                        </div>
                    </div>
                @endforelse
            </div>

            @if($total > $per_page)
                <div class="mt-8 flex justify-center">
                    <nav class="inline-flex rounded-md shadow-sm" aria-label="Pagination">
                        @php
                            $lastPage = ceil($total / $per_page);
                        @endphp
                        <a href="{{ $current_page > 1 ? route('products.index', ['page' => $current_page - 1]) : '#' }}"
                           class="relative inline-flex items-center px-2 py-2 rounded-l-md border border-gray-300 bg-white text-sm font-medium text-gray-500 hover:bg-gray-50 {{ $current_page == 1 ? 'opacity-50 cursor-not-allowed' : '' }}"
                           @if($current_page == 1) aria-disabled="true" tabindex="-1" @endif>
                            <span class="sr-only">Previous</span>
                            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
                            </svg>
                        </a>
                        @for ($i = 1; $i <= $lastPage; $i++)
                            <a href="{{ route('products.index', ['page' => $i]) }}"
                               class="-ml-px relative inline-flex items-center px-4 py-2 border border-gray-300 text-sm font-medium {{ $i == $current_page ? 'z-10 bg-indigo-600 text-white border-indigo-600' : 'bg-white text-gray-700 hover:bg-gray-50' }}">
                                {{ $i }}
                            </a>
                        @endfor
                        <a href="{{ $current_page < $lastPage ? route('products.index', ['page' => $current_page + 1]) : '#' }}"
                           class="-ml-px relative inline-flex items-center px-2 py-2 rounded-r-md border border-gray-300 bg-white text-sm font-medium text-gray-500 hover:bg-gray-50 {{ $current_page == $lastPage ? 'opacity-50 cursor-not-allowed' : '' }}"
                           @if($current_page == $lastPage) aria-disabled="true" tabindex="-1" @endif>
                            <span class="sr-only">Next</span>
                            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                            </svg>
                        </a>
                    </nav>
                </div>
            @endif
        </div>
    </div>
@endsection

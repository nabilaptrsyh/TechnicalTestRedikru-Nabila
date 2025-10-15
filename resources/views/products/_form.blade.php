@php
	$errors = $errors ?? new \Illuminate\Support\ViewErrorBag();
	$name = old('name', $product->name ?? '');
	$description = old('description', $product->description ?? '');
@endphp

<form method="POST" action="{{ $action }}">
	@csrf
	@if(isset($method) && in_array($method, ['PUT','PATCH','DELETE']))
		@method($method)
	@endif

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
		<a href="{{ route('products.index') }}" class="text-sm text-gray-500 hover:text-gray-700">Cancel</a>
	</div>
</form>

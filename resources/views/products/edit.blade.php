<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Edit Product') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <form method="POST" action="{{ route('products.update', $product) }}" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    <div class="mb-4">
                        <label for="category_id" class="block text-sm font-medium text-gray-900">Category</label>
                        <select name="category_id" id="category_id" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm @error('category_id') border-red-500 @else border @endif" required>
                            <option value="">Select a category</option>
                            @foreach($categories as $category)
                                <option value="{{ $category->id }}" {{ $product->category_id == $category->id ? 'selected' : '' }}>
                                    {{ $category->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('category_id')
                            <span class="text-red-600 text-sm">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label for="name" class="block text-sm font-medium text-gray-900">Product Name</label>
                        <input type="text" name="name" id="name" value="{{ $product->name }}" class="mt-1 block w-full rounded-md border border-gray-300 shadow-sm @error('name') border-red-500 @endif" required>
                        @error('name')
                            <span class="text-red-600 text-sm">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label for="sku" class="block text-sm font-medium text-gray-900">SKU</label>
                        <input type="text" name="sku" id="sku" value="{{ $product->sku }}" class="mt-1 block w-full rounded-md border border-gray-300 shadow-sm @error('sku') border-red-500 @endif" required>
                        @error('sku')
                            <span class="text-red-600 text-sm">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label for="description" class="block text-sm font-medium text-gray-900">Description</label>
                        <textarea name="description" id="description" rows="3" class="mt-1 block w-full rounded-md border border-gray-300 shadow-sm">{{ $product->description }}</textarea>
                        @error('description')
                            <span class="text-red-600 text-sm">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="grid grid-cols-2 gap-4 mb-4">
                        <div>
                            <label for="unit_price" class="block text-sm font-medium text-gray-900">Unit Price</label>
                            <input type="number" name="unit_price" id="unit_price" step="0.01" value="{{ $product->unit_price }}" class="mt-1 block w-full rounded-md border border-gray-300 shadow-sm @error('unit_price') border-red-500 @endif" required>
                            @error('unit_price')
                                <span class="text-red-600 text-sm">{{ $message }}</span>
                            @enderror
                        </div>

                        <div>
                            <label for="quantity" class="block text-sm font-medium text-gray-900">Quantity</label>
                            <input type="number" name="quantity" id="quantity" value="{{ $product->quantity }}" class="mt-1 block w-full rounded-md border border-gray-300 shadow-sm @error('quantity') border-red-500 @endif" required>
                            @error('quantity')
                                <span class="text-red-600 text-sm">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>

                    <div class="mb-4">
                        <label for="minimum_stock" class="block text-sm font-medium text-gray-900">Minimum Stock Level</label>
                        <input type="number" name="minimum_stock" id="minimum_stock" value="{{ $product->minimum_stock }}" class="mt-1 block w-full rounded-md border border-gray-300 shadow-sm @error('minimum_stock') border-red-500 @endif" required>
                        @error('minimum_stock')
                            <span class="text-red-600 text-sm">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label for="image" class="block text-sm font-medium text-gray-900">Product Image</label>
                        @if($product->image)
                            <div class="mb-2">
                                <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}" class="w-32 h-32 object-cover rounded">
                            </div>
                        @endif
                        <input type="file" name="image" id="image" class="mt-1 block w-full @error('image') border-red-500 @endif">
                        @error('image')
                            <span class="text-red-600 text-sm">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="flex gap-2">
                        <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded">
                            Update Product
                        </button>
                        <a href="{{ route('products.show', $product) }}" class="bg-gray-400 hover:bg-gray-500 text-white px-4 py-2 rounded">
                            Cancel
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>

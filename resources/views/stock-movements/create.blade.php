<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Record Stock Movement') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white rounded-lg shadow p-6">
                <form action="{{ route('stock-movements.store') }}" method="POST">
                    @csrf

                    <!-- Product Field -->
                    <div class="mb-6">
                        <label for="product_id" class="block text-gray-700 text-sm font-bold mb-2">
                            {{ __('Product') }} <span class="text-red-500">*</span>
                        </label>
                        <select name="product_id" id="product_id" class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500 @error('product_id') border-red-500 @enderror" required>
                            <option value="">{{ __('Select a product') }}</option>
                            @foreach($products as $product)
                                <option value="{{ $product->id }}" {{ old('product_id') == $product->id ? 'selected' : '' }}>
                                    {{ $product->name }} (SKU: {{ $product->sku }})
                                </option>
                            @endforeach
                        </select>
                        @error('product_id')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Type Field -->
                    <div class="mb-6">
                        <label for="type" class="block text-gray-700 text-sm font-bold mb-2">
                            {{ __('Movement Type') }} <span class="text-red-500">*</span>
                        </label>
                        <select name="type" id="type" class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500 @error('type') border-red-500 @enderror" required>
                            <option value="">{{ __('Select type') }}</option>
                            <option value="stock_in" {{ old('type') == 'stock_in' ? 'selected' : '' }}>{{ __('Stock In') }}</option>
                            <option value="stock_out" {{ old('type') == 'stock_out' ? 'selected' : '' }}>{{ __('Stock Out') }}</option>
                        </select>
                        @error('type')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Quantity Field -->
                    <div class="mb-6">
                        <label for="quantity" class="block text-gray-700 text-sm font-bold mb-2">
                            {{ __('Quantity') }} <span class="text-red-500">*</span>
                        </label>
                        <input type="number" name="quantity" id="quantity" value="{{ old('quantity') }}" min="1" class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500 @error('quantity') border-red-500 @enderror" required>
                        @error('quantity')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Remarks Field -->
                    <div class="mb-6">
                        <label for="remarks" class="block text-gray-700 text-sm font-bold mb-2">
                            {{ __('Remarks') }}
                        </label>
                        <textarea name="remarks" id="remarks" rows="3" class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500 @error('remarks') border-red-500 @enderror">{{ old('remarks') }}</textarea>
                        @error('remarks')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Form Actions -->
                    <div class="flex gap-3">
                        <button type="submit" class="inline-flex items-center px-4 py-2 bg-blue-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-blue-700">
                            {{ __('Record Movement') }}
                        </button>
                        <a href="{{ route('stock-movements.index') }}" class="inline-flex items-center px-4 py-2 bg-gray-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700">
                            {{ __('Cancel') }}
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>

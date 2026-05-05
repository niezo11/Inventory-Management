<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ $category->name }}
            </h2>
            <div class="flex gap-2">
                @if(auth()->user()->isAdmin())
                    <a href="{{ route('categories.edit', $category) }}" class="inline-flex items-center px-4 py-2 bg-yellow-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-yellow-700">
                        {{ __('Edit') }}
                    </a>
                @endif
                <a href="{{ route('categories.index') }}" class="inline-flex items-center px-4 py-2 bg-gray-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700">
                    {{ __('Back') }}
                </a>
            </div>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <!-- Category Details -->
            <div class="bg-white rounded-lg shadow p-6 mb-8">
                <h3 class="text-lg font-semibold text-gray-900 mb-4">{{ __('Category Information') }}</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <p class="text-gray-600 text-sm">{{ __('Name') }}</p>
                        <p class="text-gray-900 font-semibold">{{ $category->name }}</p>
                    </div>
                    <div>
                        <p class="text-gray-600 text-sm">{{ __('Created At') }}</p>
                        <p class="text-gray-900 font-semibold">{{ $category->created_at->format('M d, Y H:i') }}</p>
                    </div>
                </div>
                @if($category->description)
                    <div class="mt-4">
                        <p class="text-gray-600 text-sm">{{ __('Description') }}</p>
                        <p class="text-gray-900">{{ $category->description }}</p>
                    </div>
                @endif
            </div>

            <!-- Associated Products -->
            <div class="bg-white rounded-lg shadow overflow-hidden">
                <div class="px-6 py-4 border-b border-gray-200">
                    <h3 class="text-lg font-semibold text-gray-900">{{ __('Associated Products') }}</h3>
                </div>

                @forelse($category->products as $product)
                    <div class="border-b last:border-b-0 px-6 py-4 hover:bg-gray-50">
                        <div class="flex justify-between items-start">
                            <div class="flex-1">
                                <a href="{{ route('products.show', $product) }}" class="text-blue-600 hover:text-blue-800 font-semibold">
                                    {{ $product->name }}
                                </a>
                                <p class="text-gray-600 text-sm">SKU: {{ $product->sku }}</p>
                                <p class="text-gray-600 text-sm">Price: ${{ number_format($product->unit_price, 2) }}</p>
                            </div>
                            <div class="text-right">
                                <p class="text-gray-600 text-sm">{{ __('Quantity') }}</p>
                                <p class="text-lg font-semibold">{{ $product->quantity }}</p>
                                @if($product->isOutOfStock())
                                    <span class="inline-block px-2 py-1 text-xs font-semibold bg-red-100 text-red-800 rounded mt-1">{{ __('Out of Stock') }}</span>
                                @elseif($product->isLowStock())
                                    <span class="inline-block px-2 py-1 text-xs font-semibold bg-yellow-100 text-yellow-800 rounded mt-1">{{ __('Low Stock') }}</span>
                                @endif
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="px-6 py-8 text-center text-gray-500">
                        {{ __('No products in this category.') }}
                    </div>
                @endforelse
            </div>
        </div>
    </div>
</x-app-layout>

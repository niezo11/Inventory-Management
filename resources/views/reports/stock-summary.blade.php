<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Stock Summary Report') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <!-- Summary Stats -->
            <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-8">
                <div class="bg-white rounded-lg shadow p-6">
                    <div class="text-gray-500 text-sm font-medium">{{ __('Total Products') }}</div>
                    <div class="text-3xl font-bold text-gray-900">{{ $summary['total_products'] }}</div>
                </div>
                <div class="bg-white rounded-lg shadow p-6">
                    <div class="text-gray-500 text-sm font-medium">{{ __('Total Inventory Value') }}</div>
                    <div class="text-3xl font-bold text-gray-900">${{ number_format($summary['total_value'], 2) }}</div>
                </div>
                <div class="bg-white rounded-lg shadow p-6">
                    <div class="text-gray-500 text-sm font-medium">{{ __('Low Stock Items') }}</div>
                    <div class="text-3xl font-bold text-yellow-600">{{ $summary['low_stock_count'] }}</div>
                </div>
                <div class="bg-white rounded-lg shadow p-6">
                    <div class="text-gray-500 text-sm font-medium">{{ __('Out of Stock') }}</div>
                    <div class="text-3xl font-bold text-red-600">{{ $summary['out_of_stock_count'] }}</div>
                </div>
            </div>

            <!-- Products Table -->
            <div class="bg-white rounded-lg shadow overflow-x-auto">
                <table class="w-full text-sm">
                    <thead class="bg-gray-50 border-b">
                        <tr>
                            <th class="px-6 py-3 text-left font-semibold text-gray-900">{{ __('Product Name') }}</th>
                            <th class="px-6 py-3 text-left font-semibold text-gray-900">{{ __('SKU') }}</th>
                            <th class="px-6 py-3 text-left font-semibold text-gray-900">{{ __('Category') }}</th>
                            <th class="px-6 py-3 text-right font-semibold text-gray-900">{{ __('Unit Price') }}</th>
                            <th class="px-6 py-3 text-right font-semibold text-gray-900">{{ __('Quantity') }}</th>
                            <th class="px-6 py-3 text-right font-semibold text-gray-900">{{ __('Min Stock') }}</th>
                            <th class="px-6 py-3 text-right font-semibold text-gray-900">{{ __('Total Value') }}</th>
                            <th class="px-6 py-3 text-left font-semibold text-gray-900">{{ __('Status') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($products as $product)
                            <tr class="border-b hover:bg-gray-50">
                                <td class="px-6 py-4">
                                    <a href="{{ route('products.show', $product) }}" class="text-blue-600 hover:text-blue-800 font-semibold">
                                        {{ $product->name }}
                                    </a>
                                </td>
                                <td class="px-6 py-4 text-gray-600">
                                    {{ $product->sku }}
                                </td>
                                <td class="px-6 py-4">
                                    {{ $product->category->name }}
                                </td>
                                <td class="px-6 py-4 text-right">
                                    ${{ number_format($product->unit_price, 2) }}
                                </td>
                                <td class="px-6 py-4 text-right font-semibold">
                                    {{ $product->quantity }}
                                </td>
                                <td class="px-6 py-4 text-right text-gray-600">
                                    {{ $product->minimum_stock }}
                                </td>
                                <td class="px-6 py-4 text-right font-semibold">
                                    ${{ number_format($product->quantity * $product->unit_price, 2) }}
                                </td>
                                <td class="px-6 py-4">
                                    @if($product->isOutOfStock())
                                        <span class="inline-block px-3 py-1 text-xs font-semibold bg-red-100 text-red-800 rounded">
                                            {{ __('Out of Stock') }}
                                        </span>
                                    @elseif($product->isLowStock())
                                        <span class="inline-block px-3 py-1 text-xs font-semibold bg-yellow-100 text-yellow-800 rounded">
                                            {{ __('Low Stock') }}
                                        </span>
                                    @else
                                        <span class="inline-block px-3 py-1 text-xs font-semibold bg-green-100 text-green-800 rounded">
                                            {{ __('In Stock') }}
                                        </span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="px-6 py-8 text-center text-gray-500">
                                    {{ __('No products found.') }}
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            @if($products instanceof \Illuminate\Pagination\Paginator)
                <div class="mt-6">
                    {{ $products->links() }}
                </div>
            @endif
        </div>
    </div>
</x-app-layout>

<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Inventory Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <!-- Stats Cards -->
            <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-8">
                <div class="bg-white rounded-lg shadow p-6">
                    <div class="text-gray-500 text-sm font-medium">Total Products</div>
                    <div class="text-3xl font-bold text-gray-900">{{ $totalProducts }}</div>
                </div>
                <div class="bg-white rounded-lg shadow p-6">
                    <div class="text-gray-500 text-sm font-medium">Total Inventory Value</div>
                    <div class="text-3xl font-bold text-gray-900">${{ number_format($totalValue, 2) }}</div>
                </div>
                <div class="bg-white rounded-lg shadow p-6">
                    <div class="text-gray-500 text-sm font-medium">Low Stock Items</div>
                    <div class="text-3xl font-bold text-yellow-600">{{ $lowStockProducts }}</div>
                </div>
                <div class="bg-white rounded-lg shadow p-6">
                    <div class="text-gray-500 text-sm font-medium">Out of Stock</div>
                    <div class="text-3xl font-bold text-red-600">{{ $outOfStockProducts }}</div>
                </div>
            </div>

            <!-- Recent Movements -->
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                <div class="bg-white rounded-lg shadow p-6">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4">Recent Stock Movements</h3>
                    <div class="overflow-x-auto">
                        <table class="w-full text-sm">
                            <thead>
                                <tr class="border-b">
                                    <th class="text-left py-2">Product</th>
                                    <th class="text-left py-2">Type</th>
                                    <th class="text-left py-2">Qty</th>
                                    <th class="text-left py-2">User</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($recentMovements as $movement)
                                    <tr class="border-b hover:bg-gray-50">
                                        <td class="py-2">{{ $movement->product->name }}</td>
                                        <td class="py-2">
                                            <span class="px-2 py-1 rounded text-xs font-semibold {{ $movement->type === 'stock_in' ? 'bg-green-100 text-green-800' : 'bg-blue-100 text-blue-800' }}">
                                                {{ ucfirst(str_replace('_', ' ', $movement->type)) }}
                                            </span>
                                        </td>
                                        <td class="py-2">{{ $movement->quantity }}</td>
                                        <td class="py-2">{{ $movement->user->name }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="py-4 text-center text-gray-500">No movements yet</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Low Stock Alert -->
                <div class="bg-white rounded-lg shadow p-6">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4">⚠️ Low Stock Alert</h3>
                    <div class="space-y-3 max-h-80 overflow-y-auto">
                        @forelse($lowStockItems as $item)
                            <div class="p-3 border-l-4 border-yellow-500 bg-yellow-50 rounded">
                                <div class="font-semibold text-gray-900">{{ $item->name }}</div>
                                <div class="text-sm text-gray-600">SKU: {{ $item->sku }}</div>
                                <div class="text-sm">
                                    Current: <span class="font-bold">{{ $item->quantity }}</span> | 
                                    Minimum: <span class="font-bold">{{ $item->minimum_stock }}</span>
                                </div>
                            </div>
                        @empty
                            <div class="py-4 text-center text-gray-500">All items are well stocked!</div>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>

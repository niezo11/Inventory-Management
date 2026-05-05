<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ $product->name }}
            </h2>
            @if(auth()->user()->isAdmin())
                <div class="space-x-2">
                    <a href="{{ route('products.edit', $product) }}" class="bg-yellow-600 hover:bg-yellow-700 text-white px-4 py-2 rounded">
                        Edit
                    </a>
                    <form method="POST" action="{{ route('products.destroy', $product) }}" class="inline">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded" onclick="return confirm('Are you sure?')">
                            Delete
                        </button>
                    </form>
                </div>
            @endif
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <div class="md:col-span-2">
                    <div class="bg-white rounded-lg shadow p-6 mb-6">
                        @if($product->image)
                            <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}" class="w-full h-64 object-cover rounded mb-4">
                        @endif
                        
                        <h3 class="text-2xl font-bold mb-2">{{ $product->name }}</h3>
                        <p class="text-gray-600 mb-4">{{ $product->description }}</p>

                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <span class="text-gray-600">SKU:</span>
                                <p class="font-mono text-lg">{{ $product->sku }}</p>
                            </div>
                            <div>
                                <span class="text-gray-600">Category:</span>
                                <p class="text-lg">{{ $product->category->name }}</p>
                            </div>
                            <div>
                                <span class="text-gray-600">Unit Price:</span>
                                <p class="text-lg font-bold">${{ number_format($product->unit_price, 2) }}</p>
                            </div>
                            <div>
                                <span class="text-gray-600">Current Stock:</span>
                                <p class="text-lg font-bold">{{ $product->quantity }}</p>
                            </div>
                        </div>
                    </div>

                    <div class="bg-white rounded-lg shadow p-6">
                        <h4 class="text-lg font-bold mb-4">Suppliers</h4>
                        @if($product->suppliers->count())
                            <ul class="space-y-2">
                                @foreach($product->suppliers as $supplier)
                                    <li class="p-2 bg-gray-50 rounded">
                                        <a href="{{ route('suppliers.show', $supplier) }}" class="text-blue-600 hover:underline">
                                            {{ $supplier->company_name }}
                                        </a>
                                        <div class="text-sm text-gray-600">{{ $supplier->phone }} | {{ $supplier->email }}</div>
                                    </li>
                                @endforeach
                            </ul>
                        @else
                            <p class="text-gray-500">No suppliers associated</p>
                        @endif
                    </div>
                </div>

                <div class="space-y-6">
                    <div class="bg-white rounded-lg shadow p-6">
                        <h4 class="text-lg font-bold mb-4">Stock Status</h4>
                        @if($product->isOutOfStock())
                            <div class="text-center">
                                <span class="inline-block px-4 py-2 rounded text-lg font-bold bg-red-100 text-red-800">
                                    OUT OF STOCK
                                </span>
                            </div>
                        @elseif($product->isLowStock())
                            <div class="text-center">
                                <span class="inline-block px-4 py-2 rounded text-lg font-bold bg-yellow-100 text-yellow-800">
                                    LOW STOCK
                                </span>
                                <p class="text-sm mt-2">Minimum: {{ $product->minimum_stock }}</p>
                            </div>
                        @else
                            <div class="text-center">
                                <span class="inline-block px-4 py-2 rounded text-lg font-bold bg-green-100 text-green-800">
                                    IN STOCK
                                </span>
                            </div>
                        @endif
                    </div>

                    <div class="bg-white rounded-lg shadow p-6">
                        <h4 class="text-lg font-bold mb-4">Recent Movements</h4>
                        <div class="space-y-2 max-h-64 overflow-y-auto">
                            @forelse($product->stockMovements->take(10) as $movement)
                                <div class="p-2 bg-gray-50 rounded text-sm">
                                    <div class="flex justify-between">
                                        <span class="font-bold">{{ ucfirst(str_replace('_', ' ', $movement->type)) }}</span>
                                        <span class="text-gray-600">{{ $movement->created_at->diffForHumans() }}</span>
                                    </div>
                                    <div>Qty: {{ $movement->quantity }}</div>
                                </div>
                            @empty
                                <p class="text-gray-500">No movements yet</p>
                            @endforelse
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>

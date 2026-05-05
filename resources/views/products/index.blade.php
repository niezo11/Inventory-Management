<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Products') }}
            </h2>
            @if(auth()->user()->isAdmin())
                <a href="{{ route('products.create') }}" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded">
                    {{ __('Add Product') }}
                </a>
            @endif
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            @if($message = Session::get('success'))
                <div class="mb-4 p-4 bg-green-100 border border-green-400 text-green-700 rounded">
                    {{ $message }}
                </div>
            @endif

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <table class="w-full text-sm">
                        <thead>
                            <tr class="border-b">
                                <th class="text-left py-2">SKU</th>
                                <th class="text-left py-2">Product Name</th>
                                <th class="text-left py-2">Category</th>
                                <th class="text-left py-2">Quantity</th>
                                <th class="text-left py-2">Unit Price</th>
                                <th class="text-left py-2">Status</th>
                                <th class="text-left py-2">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($products as $product)
                                <tr class="border-b hover:bg-gray-50">
                                    <td class="py-2 font-mono text-xs">{{ $product->sku }}</td>
                                    <td class="py-2">{{ $product->name }}</td>
                                    <td class="py-2">{{ $product->category->name }}</td>
                                    <td class="py-2">
                                        <span class="font-bold">{{ $product->quantity }}</span>
                                    </td>
                                    <td class="py-2">${{ number_format($product->unit_price, 2) }}</td>
                                    <td class="py-2">
                                        @if($product->isOutOfStock())
                                            <span class="px-2 py-1 rounded text-xs font-semibold bg-red-100 text-red-800">Out of Stock</span>
                                        @elseif($product->isLowStock())
                                            <span class="px-2 py-1 rounded text-xs font-semibold bg-yellow-100 text-yellow-800">Low Stock</span>
                                        @else
                                            <span class="px-2 py-1 rounded text-xs font-semibold bg-green-100 text-green-800">In Stock</span>
                                        @endif
                                    </td>
                                    <td class="py-2 space-x-2">
                                        <a href="{{ route('products.show', $product) }}" class="text-blue-600 hover:underline">View</a>
                                        @if(auth()->user()->isAdmin())
                                            <a href="{{ route('products.edit', $product) }}" class="text-yellow-600 hover:underline">Edit</a>
                                            <form method="POST" action="{{ route('products.destroy', $product) }}" class="inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="text-red-600 hover:underline" onclick="return confirm('Are you sure?')">Delete</button>
                                            </form>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="py-4 text-center text-gray-500">No products found</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="mt-4">
                {{ $products->links() }}
            </div>
        </div>
    </div>
</x-app-layout>

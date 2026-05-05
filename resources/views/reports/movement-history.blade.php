<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Stock Movement History') }}
            </h2>
            <form action="{{ route('reports.movement-history-export') }}" method="POST" class="inline">
                @csrf
                <input type="hidden" name="date_from" value="{{ request('date_from') }}">
                <input type="hidden" name="date_to" value="{{ request('date_to') }}">
                <input type="hidden" name="product_id" value="{{ request('product_id') }}">
                <input type="hidden" name="type" value="{{ request('type') }}">
                <button type="submit" class="inline-flex items-center px-4 py-2 bg-green-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-green-700">
                    {{ __('Export CSV') }}
                </button>
            </form>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <!-- Filters -->
            <div class="bg-white rounded-lg shadow p-6 mb-6">
                <form action="{{ route('reports.movement-history') }}" method="GET" class="grid grid-cols-1 md:grid-cols-4 gap-4">
                    <!-- Date From -->
                    <div>
                        <label for="date_from" class="block text-gray-700 text-sm font-bold mb-2">
                            {{ __('Date From') }}
                        </label>
                        <input type="date" name="date_from" id="date_from" value="{{ request('date_from') }}" class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                    </div>

                    <!-- Date To -->
                    <div>
                        <label for="date_to" class="block text-gray-700 text-sm font-bold mb-2">
                            {{ __('Date To') }}
                        </label>
                        <input type="date" name="date_to" id="date_to" value="{{ request('date_to') }}" class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                    </div>

                    <!-- Product -->
                    <div>
                        <label for="product_id" class="block text-gray-700 text-sm font-bold mb-2">
                            {{ __('Product') }}
                        </label>
                        <select name="product_id" id="product_id" class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                            <option value="">{{ __('All Products') }}</option>
                            @foreach($products as $product)
                                <option value="{{ $product->id }}" {{ request('product_id') == $product->id ? 'selected' : '' }}>
                                    {{ $product->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Movement Type -->
                    <div>
                        <label for="type" class="block text-gray-700 text-sm font-bold mb-2">
                            {{ __('Movement Type') }}
                        </label>
                        <select name="type" id="type" class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                            <option value="">{{ __('All Types') }}</option>
                            <option value="stock_in" {{ request('type') == 'stock_in' ? 'selected' : '' }}>{{ __('Stock In') }}</option>
                            <option value="stock_out" {{ request('type') == 'stock_out' ? 'selected' : '' }}>{{ __('Stock Out') }}</option>
                        </select>
                    </div>

                    <!-- Filter Button -->
                    <div class="flex items-end">
                        <button type="submit" class="w-full px-4 py-2 bg-blue-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-blue-700">
                            {{ __('Filter') }}
                        </button>
                    </div>

                    <!-- Reset Button -->
                    <div class="flex items-end">
                        <a href="{{ route('reports.movement-history') }}" class="w-full px-4 py-2 bg-gray-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700 text-center">
                            {{ __('Reset') }}
                        </a>
                    </div>
                </form>
            </div>

            <!-- Movements Table -->
            <div class="bg-white rounded-lg shadow overflow-x-auto">
                <table class="w-full text-sm">
                    <thead class="bg-gray-50 border-b">
                        <tr>
                            <th class="px-6 py-3 text-left font-semibold text-gray-900">{{ __('Date') }}</th>
                            <th class="px-6 py-3 text-left font-semibold text-gray-900">{{ __('Product') }}</th>
                            <th class="px-6 py-3 text-left font-semibold text-gray-900">{{ __('Type') }}</th>
                            <th class="px-6 py-3 text-right font-semibold text-gray-900">{{ __('Quantity') }}</th>
                            <th class="px-6 py-3 text-left font-semibold text-gray-900">{{ __('Recorded By') }}</th>
                            <th class="px-6 py-3 text-left font-semibold text-gray-900">{{ __('Remarks') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($movements as $movement)
                            <tr class="border-b hover:bg-gray-50">
                                <td class="px-6 py-4 text-gray-600">
                                    {{ $movement->created_at->format('M d, Y H:i') }}
                                </td>
                                <td class="px-6 py-4">
                                    <a href="{{ route('products.show', $movement->product) }}" class="text-blue-600 hover:text-blue-800 font-semibold">
                                        {{ $movement->product->name }}
                                    </a>
                                </td>
                                <td class="px-6 py-4">
                                    <span class="px-2 py-1 rounded text-xs font-semibold {{ $movement->type === 'stock_in' ? 'bg-green-100 text-green-800' : 'bg-blue-100 text-blue-800' }}">
                                        {{ ucfirst(str_replace('_', ' ', $movement->type)) }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-right font-semibold">
                                    {{ $movement->quantity }}
                                </td>
                                <td class="px-6 py-4">
                                    {{ $movement->user?->name ?? __('Unknown') }}
                                </td>
                                <td class="px-6 py-4 text-gray-600">
                                    {{ $movement->remarks ? Str::limit($movement->remarks, 50) : '-' }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-6 py-8 text-center text-gray-500">
                                    {{ __('No stock movements found for the selected criteria.') }}
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            @if($movements instanceof \Illuminate\Pagination\Paginator)
                <div class="mt-6">
                    {{ $movements->links() }}
                </div>
            @endif
        </div>
    </div>
</x-app-layout>

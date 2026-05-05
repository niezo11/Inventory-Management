<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Stock Movements') }}
            </h2>
            <a href="{{ route('stock-movements.create') }}" class="inline-flex items-center px-4 py-2 bg-blue-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-blue-700">
                {{ __('Record Movement') }}
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            @if(session('success'))
                <div class="mb-4 px-4 py-3 bg-green-100 border border-green-400 text-green-700 rounded">
                    {{ session('success') }}
                </div>
            @endif

            <div class="bg-white rounded-lg shadow overflow-x-auto">
                <table class="w-full text-sm">
                    <thead class="bg-gray-50 border-b">
                        <tr>
                            <th class="px-6 py-3 text-left font-semibold text-gray-900">{{ __('Product') }}</th>
                            <th class="px-6 py-3 text-left font-semibold text-gray-900">{{ __('Type') }}</th>
                            <th class="px-6 py-3 text-left font-semibold text-gray-900">{{ __('Quantity') }}</th>
                            <th class="px-6 py-3 text-left font-semibold text-gray-900">{{ __('Recorded By') }}</th>
                            <th class="px-6 py-3 text-left font-semibold text-gray-900">{{ __('Date') }}</th>
                            <th class="px-6 py-3 text-left font-semibold text-gray-900">{{ __('Actions') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($movements as $movement)
                            <tr class="border-b hover:bg-gray-50">
                                <td class="px-6 py-4">
                                    <a href="{{ route('products.show', $movement->product) }}" class="text-blue-600 hover:text-blue-800">
                                        {{ $movement->product->name }}
                                    </a>
                                </td>
                                <td class="px-6 py-4">
                                    <span class="px-2 py-1 rounded text-xs font-semibold {{ $movement->type === 'stock_in' ? 'bg-green-100 text-green-800' : 'bg-blue-100 text-blue-800' }}">
                                        {{ ucfirst(str_replace('_', ' ', $movement->type)) }}
                                    </span>
                                </td>
                                <td class="px-6 py-4">
                                    <span class="font-semibold">{{ $movement->quantity }}</span>
                                </td>
                                <td class="px-6 py-4">
                                    {{ $movement->user?->name ?? __('Unknown') }}
                                </td>
                                <td class="px-6 py-4 text-gray-600">
                                    {{ $movement->created_at->format('M d, Y H:i') }}
                                </td>
                                <td class="px-6 py-4 flex gap-2">
                                    <a href="{{ route('stock-movements.show', $movement) }}" class="px-3 py-1 text-sm font-medium text-white bg-gray-600 rounded hover:bg-gray-700">
                                        {{ __('View') }}
                                    </a>
                                    @if(auth()->user()->isAdmin())
                                        <form action="{{ route('stock-movements.destroy', $movement) }}" method="POST" class="inline" onsubmit="return confirm('Are you sure? This will reverse the stock movement.')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="px-3 py-1 text-sm font-medium text-white bg-red-600 rounded hover:bg-red-700">
                                                {{ __('Delete') }}
                                            </button>
                                        </form>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-6 py-8 text-center text-gray-500">
                                    {{ __('No stock movements recorded yet.') }}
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

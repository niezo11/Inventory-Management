<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Stock Movement Details') }}
            </h2>
            <div class="flex gap-2">
                @if(auth()->user()->isAdmin())
                    <form action="{{ route('stock-movements.destroy', $movement) }}" method="POST" class="inline" onsubmit="return confirm('Are you sure? This will reverse the stock movement.')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="inline-flex items-center px-4 py-2 bg-red-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-red-700">
                            {{ __('Delete Movement') }}
                        </button>
                    </form>
                @endif
                <a href="{{ route('stock-movements.index') }}" class="inline-flex items-center px-4 py-2 bg-gray-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700">
                    {{ __('Back') }}
                </a>
            </div>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white rounded-lg shadow p-6">
                <h3 class="text-lg font-semibold text-gray-900 mb-6">{{ __('Movement Information') }}</h3>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <p class="text-gray-600 text-sm">{{ __('Movement ID') }}</p>
                        <p class="text-gray-900 font-semibold">#{{ $movement->id }}</p>
                    </div>

                    <div>
                        <p class="text-gray-600 text-sm">{{ __('Type') }}</p>
                        <p class="mt-1">
                            <span class="px-3 py-1 rounded text-sm font-semibold {{ $movement->type === 'stock_in' ? 'bg-green-100 text-green-800' : 'bg-blue-100 text-blue-800' }}">
                                {{ ucfirst(str_replace('_', ' ', $movement->type)) }}
                            </span>
                        </p>
                    </div>

                    <div>
                        <p class="text-gray-600 text-sm">{{ __('Product') }}</p>
                        <p class="text-gray-900 font-semibold">
                            <a href="{{ route('products.show', $movement->product) }}" class="text-blue-600 hover:text-blue-800">
                                {{ $movement->product->name }}
                            </a>
                        </p>
                        <p class="text-gray-600 text-xs mt-1">SKU: {{ $movement->product->sku }}</p>
                    </div>

                    <div>
                        <p class="text-gray-600 text-sm">{{ __('Quantity') }}</p>
                        <p class="text-gray-900 font-semibold text-lg">{{ $movement->quantity }}</p>
                    </div>

                    <div>
                        <p class="text-gray-600 text-sm">{{ __('Recorded By') }}</p>
                        <p class="text-gray-900 font-semibold">{{ $movement->user?->name ?? __('Unknown') }}</p>
                        <p class="text-gray-600 text-xs mt-1">{{ __('Email') }}: {{ $movement->user?->email ?? '-' }}</p>
                    </div>

                    <div>
                        <p class="text-gray-600 text-sm">{{ __('Recorded At') }}</p>
                        <p class="text-gray-900 font-semibold">{{ $movement->created_at->format('M d, Y H:i:s') }}</p>
                    </div>
                </div>

                @if($movement->remarks)
                    <div class="mt-6 pt-6 border-t">
                        <p class="text-gray-600 text-sm">{{ __('Remarks') }}</p>
                        <p class="text-gray-900 mt-2">{{ $movement->remarks }}</p>
                    </div>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>

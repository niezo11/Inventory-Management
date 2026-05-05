<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ $supplier->company_name }}
            </h2>
            <div class="flex gap-2">
                @if(auth()->user()->isAdmin())
                    <a href="{{ route('suppliers.edit', $supplier) }}" class="inline-flex items-center px-4 py-2 bg-yellow-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-yellow-700">
                        {{ __('Edit') }}
                    </a>
                @endif
                <a href="{{ route('suppliers.index') }}" class="inline-flex items-center px-4 py-2 bg-gray-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700">
                    {{ __('Back') }}
                </a>
            </div>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <!-- Supplier Details -->
            <div class="bg-white rounded-lg shadow p-6 mb-8">
                <h3 class="text-lg font-semibold text-gray-900 mb-6">{{ __('Supplier Information') }}</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <p class="text-gray-600 text-sm">{{ __('Company Name') }}</p>
                        <p class="text-gray-900 font-semibold">{{ $supplier->company_name }}</p>
                    </div>
                    <div>
                        <p class="text-gray-600 text-sm">{{ __('Contact Person') }}</p>
                        <p class="text-gray-900 font-semibold">{{ $supplier->contact_person }}</p>
                    </div>
                    <div>
                        <p class="text-gray-600 text-sm">{{ __('Phone') }}</p>
                        <p class="text-gray-900 font-semibold">{{ $supplier->phone }}</p>
                    </div>
                    <div>
                        <p class="text-gray-600 text-sm">{{ __('Email') }}</p>
                        <p class="text-gray-900 font-semibold">{{ $supplier->email }}</p>
                    </div>
                    <div class="md:col-span-2">
                        <p class="text-gray-600 text-sm">{{ __('Address') }}</p>
                        <p class="text-gray-900 font-semibold">{{ $supplier->address }}</p>
                    </div>
                </div>
            </div>

            <!-- Associated Products -->
            <div class="bg-white rounded-lg shadow overflow-hidden">
                <div class="px-6 py-4 border-b border-gray-200">
                    <h3 class="text-lg font-semibold text-gray-900">{{ __('Associated Products') }}</h3>
                </div>

                @forelse($supplier->products as $product)
                    <div class="border-b last:border-b-0 px-6 py-4 hover:bg-gray-50">
                        <div class="flex justify-between items-start">
                            <div class="flex-1">
                                <a href="{{ route('products.show', $product) }}" class="text-blue-600 hover:text-blue-800 font-semibold">
                                    {{ $product->name }}
                                </a>
                                <p class="text-gray-600 text-sm">SKU: {{ $product->sku }}</p>
                                <p class="text-gray-600 text-sm">Category: {{ $product->category->name }}</p>
                            </div>
                            <div class="text-right">
                                <p class="text-gray-600 text-sm">{{ __('Unit Price') }}</p>
                                <p class="text-lg font-semibold">${{ number_format($product->unit_price, 2) }}</p>
                                <p class="text-gray-600 text-sm mt-2">{{ __('In Stock') }}: {{ $product->quantity }}</p>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="px-6 py-8 text-center text-gray-500">
                        {{ __('No products supplied by this supplier.') }}
                    </div>
                @endforelse
            </div>
        </div>
    </div>
</x-app-layout>

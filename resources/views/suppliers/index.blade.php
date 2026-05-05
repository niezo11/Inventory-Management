<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Suppliers') }}
            </h2>
            @if(auth()->user()->isAdmin())
                <a href="{{ route('suppliers.create') }}" class="inline-flex items-center px-4 py-2 bg-blue-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-blue-700">
                    {{ __('Add Supplier') }}
                </a>
            @endif
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            @if(session('success'))
                <div class="mb-4 px-4 py-3 bg-green-100 border border-green-400 text-green-700 rounded">
                    {{ session('success') }}
                </div>
            @endif

            <div class="bg-white rounded-lg shadow overflow-hidden">
                @forelse($suppliers as $supplier)
                    <div class="border-b last:border-b-0 hover:bg-gray-50 transition">
                        <div class="px-6 py-4">
                            <div class="flex justify-between items-start">
                                <div class="flex-1">
                                    <a href="{{ route('suppliers.show', $supplier) }}" class="text-lg font-semibold text-blue-600 hover:text-blue-800">
                                        {{ $supplier->company_name }}
                                    </a>
                                    <p class="text-gray-600 text-sm mt-1">{{ __('Contact') }}: {{ $supplier->contact_person }}</p>
                                    <div class="flex gap-6 text-gray-600 text-sm mt-2">
                                        <span>{{ __('Phone') }}: {{ $supplier->phone }}</span>
                                        <span>{{ __('Email') }}: {{ $supplier->email }}</span>
                                    </div>
                                </div>
                                <div class="flex gap-2 ml-4">
                                    <a href="{{ route('suppliers.show', $supplier) }}" class="px-3 py-2 text-sm font-medium text-white bg-gray-600 rounded hover:bg-gray-700">
                                        {{ __('View') }}
                                    </a>
                                    @if(auth()->user()->isAdmin())
                                        <a href="{{ route('suppliers.edit', $supplier) }}" class="px-3 py-2 text-sm font-medium text-white bg-yellow-600 rounded hover:bg-yellow-700">
                                            {{ __('Edit') }}
                                        </a>
                                        <form action="{{ route('suppliers.destroy', $supplier) }}" method="POST" class="inline" onsubmit="return confirm('Are you sure?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="px-3 py-2 text-sm font-medium text-white bg-red-600 rounded hover:bg-red-700">
                                                {{ __('Delete') }}
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="px-6 py-8 text-center text-gray-500">
                        {{ __('No suppliers found.') }}
                    </div>
                @endforelse
            </div>

            <!-- Pagination -->
            @if($suppliers instanceof \Illuminate\Pagination\Paginator)
                <div class="mt-6">
                    {{ $suppliers->links() }}
                </div>
            @endif
        </div>
    </div>
</x-app-layout>

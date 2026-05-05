<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Categories') }}
            </h2>
            @if(auth()->user()->isAdmin())
                <a href="{{ route('categories.create') }}" class="inline-flex items-center px-4 py-2 bg-blue-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-blue-700">
                    {{ __('Add Category') }}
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
                @forelse($categories as $category)
                    <div class="border-b last:border-b-0 hover:bg-gray-50 transition">
                        <div class="px-6 py-4">
                            <div class="flex justify-between items-start">
                                <div class="flex-1">
                                    <a href="{{ route('categories.show', $category) }}" class="text-lg font-semibold text-blue-600 hover:text-blue-800">
                                        {{ $category->name }}
                                    </a>
                                    <p class="text-gray-600 text-sm mt-1">{{ $category->description }}</p>
                                    <p class="text-gray-500 text-xs mt-2">{{ $category->products_count ?? $category->products()->count() }} products</p>
                                </div>
                                <div class="flex gap-2 ml-4">
                                    <a href="{{ route('categories.show', $category) }}" class="px-3 py-2 text-sm font-medium text-white bg-gray-600 rounded hover:bg-gray-700">
                                        {{ __('View') }}
                                    </a>
                                    @if(auth()->user()->isAdmin())
                                        <a href="{{ route('categories.edit', $category) }}" class="px-3 py-2 text-sm font-medium text-white bg-yellow-600 rounded hover:bg-yellow-700">
                                            {{ __('Edit') }}
                                        </a>
                                        <form action="{{ route('categories.destroy', $category) }}" method="POST" class="inline" onsubmit="return confirm('Are you sure?')">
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
                        {{ __('No categories found.') }}
                    </div>
                @endforelse
            </div>

            <!-- Pagination -->
            @if($categories instanceof \Illuminate\Pagination\Paginator)
                <div class="mt-6">
                    {{ $categories->links() }}
                </div>
            @endif
        </div>
    </div>
</x-app-layout>

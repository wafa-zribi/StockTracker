<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Products') }}
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="flex items-center justify-between mb-4">
                <h2 class="text-lg font-medium text-gray-900">Products List</h2>
                <a href="{{ route('products.create') }}" class="inline-flex items-center px-4 py-2 bg-indigo-600 text-white rounded-md hover:bg-indigo-700">Add new product</a>
            </div>

            @if(session()->has('info'))
                <div class="mb-4 rounded-md bg-green-50 p-4">
                    <p class="text-sm text-green-700">{{ session('info') }}</p>
                </div>
            @endif

            <div class="relative overflow-x-auto bg-white shadow-sm rounded-lg border border-gray-200">
                <!-- Search Bar -->
                <form action="{{ route('products.search') }}" method="POST">
                    @csrf
                    <div class="p-4 border-b border-gray-200">
                        <label for="search-input" class="sr-only">Search products</label>
                        <div class="relative">
                            <div class="absolute inset-y-0 start-0 flex items-center ps-3 pointer-events-none">
                                <svg class="w-4 h-4 text-gray-500" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" viewBox="0 0 24 24"><path stroke="currentColor" stroke-linecap="round" stroke-width="2" d="m21 21-3.5-3.5M17 10a7 7 0 1 1-14 0 7 7 0 0 1 14 0Z"/></svg>
                            </div>
                            <input type="text" id="search-input" name="query" class="block w-full max-w-96 ps-9 pe-3 py-2 bg-white border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 placeholder:text-gray-400" placeholder="Search products...">
                        </div>
                    </div>
                </form>
                <!-- Table -->
                @if($products->isEmpty())
                    <div class="text-center py-12 px-6">
                        <p class="text-gray-500 mb-4">No products found.</p>
                        <a href="{{ route('products.create') }}" class="inline-block px-4 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700">Add your first product</a>
                    </div>
                @else
                    <table class="w-full text-sm text-left text-gray-600">
                        <thead class="text-sm text-gray-700 bg-gray-50 border-b border-gray-200">
                            <tr>
                                <th scope="col" class="px-12 py-4 font-semibold">Product Name</th>
                                <th scope="col" class="px-12 py-4 font-semibold">Category</th>
                                <th scope="col" class="px-12 py-4 font-semibold">SKU</th>
                                <th scope="col" class="px-12 py-4 font-semibold">Price</th>
                                <th scope="col" class="px-12 py-4 font-semibold">Stock</th>
                                <th scope="col" class="px-12 py-4 font-semibold">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($products as $product)
                                <tr class="bg-white border-b border-gray-200 hover:bg-gray-50">
                                    <th scope="row" class="px-12 py-4 font-medium text-gray-900 whitespace-nowrap">
                                        {{ $product->name }}
                                    </th>
                                    <td class="px-12 py-4">
                                        <span class="inline-block px-3 py-1 text-xs font-semibold text-blue-800 bg-blue-100 rounded-full">{{ $product->category->name ?? '-' }}</span>
                                    </td>
                                    <td class="px-12 py-4">
                                        {{ $product->sku }}
                                    </td>
                                    <td class="px-12 py-4 font-semibold text-gray-900">
                                        ${{ number_format($product->price, 2) }}
                                    </td>
                                    <td class="px-12 py-4">
                                        <span class="inline-block px-3 py-1 text-sm font-medium {{ $product->stock_quantity > 0 ? 'text-green-800 bg-green-100' : 'text-red-800 bg-red-100' }} rounded-full">
                                            {{ $product->stock_quantity }}
                                        </span>
                                    </td>
                                    <td class="px-12 py-4">
                                        <div class="flex items-center gap-2">
                                            <a href="{{ route('products.show', $product->id) }}" class="font-medium text-blue-600 hover:text-blue-800 hover:underline">View</a>
                                            <a href="{{ route('products.edit', $product->id) }}" class="font-medium text-indigo-600 hover:text-indigo-800 hover:underline">Edit</a>
                                            <form action="{{ route('products.destroy', $product->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this product?');" class="inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="font-medium text-red-600 hover:text-red-800 hover:underline">Delete</button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                @endif
            </div>
        </div>
    </div>
    <div class="mt-6">
        {{ $products->links() }}
    </div>
</x-app-layout>

<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Products List
        </h2>
    </x-slot>

    <div class="py-10">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            {{-- Success Message --}}
            @if (session('success'))
                <div class="mb-4 p-4 bg-green-100 text-green-700 rounded">
                    {{ session('success') }}
                </div>
            @endif

            <div class="bg-white shadow rounded-lg overflow-hidden">

                {{-- Header --}}
                <div class="flex justify-between items-center p-6 border-b">
                    <h3 class="text-lg font-bold">All Products</h3>

                    <a href="{{ route('products.create') }}"
                       class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">
                        + Add Product
                    </a>
                </div>

                {{-- Table --}}
                <div class="overflow-x-auto">
                    <table class="min-w-full text-sm text-left">
                        <thead class="bg-gray-100 text-gray-700">
                            <tr>
                                <th class="px-6 py-3">#</th>
                                <th class="px-6 py-3">Name</th>
                                <th class="px-6 py-3">Code</th>
                                <th class="px-6 py-3">Category</th>
                                <th class="px-6 py-3">Price</th>
                                <th class="px-6 py-3 text-center">Actions</th>
                            </tr>
                        </thead>

                        <tbody class="divide-y">
                            @forelse ($products as $product)
                                <tr class="hover:bg-gray-50">
                                    {{-- SERIAL NUMBER --}}
                                    <td class="px-6 py-3">
                                        {{ $loop->iteration }}
                                    </td>

                                    <td class="px-6 py-3 font-medium">
                                        {{ $product->name }}
                                    </td>

                                    <td class="px-6 py-3">
                                        {{ $product->code }}
                                    </td>

                                    <td class="px-6 py-3">
                                        {{ $product->category }}
                                    </td>

                                    <td class="px-6 py-3">
                                        ৳ {{ $product->price }}
                                    </td>

                                    <td class="px-6 py-3 text-center">
                                        <div class="flex justify-center gap-2">

                                            {{-- Edit --}}
                                            <a href="{{ route('products.edit', $product->id) }}"
                                               class="px-3 py-1 bg-yellow-500 text-white rounded hover:bg-yellow-600">
                                                Edit
                                            </a>

                                            {{-- Delete --}}
                                            <form action="{{ route('products.destroy', $product->id) }}"
                                                  method="POST"
                                                  onsubmit="return confirm('Are you sure you want to delete?')">
                                                @csrf
                                                @method('DELETE')

                                                <button type="submit"
                                                        class="px-3 py-1 bg-red-600 text-white rounded hover:bg-red-700">
                                                    Delete
                                                </button>
                                            </form>

                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6"
                                        class="px-6 py-6 text-center text-gray-500">
                                        No products found.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

            </div>
        </div>
    </div>
</x-app-layout>

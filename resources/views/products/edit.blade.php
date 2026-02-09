<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800">
            Edit Product
        </h2>
    </x-slot>

    <div class="py-10">
        <div class="max-w-xl mx-auto bg-white p-6 shadow rounded">

            <form method="POST" action="{{ route('products.update', $product->id) }}">
                @csrf
                @method('PUT')

                <div class="mb-4">
                    <label class="block mb-1">Name</label>
                    <input type="text" name="name"
                           value="{{ $product->name }}"
                           class="w-full border rounded px-3 py-2" required>
                </div>

                <div class="mb-4">
                    <label class="block mb-1">Code</label>
                    <input type="text" name="code"
                           value="{{ $product->code }}"
                           class="w-full border rounded px-3 py-2" required>
                </div>

                <div class="mb-4">
                    <label class="block mb-1">Category</label>
                    <select name="category" class="w-full border rounded px-3 py-2" required>
                        <option value="Fruits" {{ $product->category == 'Fruits' ? 'selected' : '' }}>
                            Fruits
                        </option>
                        <option value="Electrical" {{ $product->category == 'Electrical' ? 'selected' : '' }}>
                            Electrical
                        </option>
                    </select>
                </div>

                <div class="mb-4">
                    <label class="block mb-1">Price</label>
                    <input type="number" name="price"
                           value="{{ $product->price }}"
                           class="w-full border rounded px-3 py-2" required>
                </div>

                <button class="bg-green-600 text-white px-4 py-2 rounded">
                    Update Product
                </button>
            </form>

        </div>
    </div>
</x-app-layout>

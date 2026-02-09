<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800">
            Add Product
        </h2>
    </x-slot>

    <div class="py-10">
        <div class="max-w-xl mx-auto bg-white p-6 shadow rounded">

            <form method="POST" action="{{ route('products.store') }}">
                @csrf

                <div class="mb-4">
                    <label class="block mb-1">Name</label>
                    <input type="text" name="name" class="w-full border rounded px-3 py-2" required>
                </div>

                <div class="mb-4">
                    <label class="block mb-1">Code</label>
                    <input type="text" name="code" class="w-full border rounded px-3 py-2" required>
                </div>

                <div class="mb-4">
                    <label class="block mb-1">Category</label>
                    <select name="category" class="w-full border rounded px-3 py-2" required>
                        <option value="">-- Select Category --</option>
                        <option value="Fruits">Fruits</option>
                        <option value="Electrical">Electrical</option>
                    </select>
                </div>

                <div class="mb-4">
                    <label class="block mb-1">Price</label>
                    <input type="number" name="price" class="w-full border rounded px-3 py-2" required>
                </div>

                <button class="bg-blue-600 text-white px-4 py-2 rounded">
                    Save Product
                </button>
            </form>

        </div>
    </div>
</x-app-layout>

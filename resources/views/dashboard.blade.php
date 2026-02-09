<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Home
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            <!-- Welcome Card -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mb-6">
                <div class="p-6 text-gray-900">
                    <h1 class="text-2xl font-bold mb-2">
                        Welcome, {{ Auth::user()->name }} 👋
                    </h1>
                    <p class="text-gray-600">
                        This is your Home page after login.
                    </p>
                </div>
            </div>

            <!-- Action Cards -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">

                <div class="bg-white p-6 shadow rounded">
                    <h3 class="text-lg font-bold mb-2">Products</h3>
                    <p class="text-gray-600 mb-4">
                        Manage your products here.
                    </p>
                    <a href="/products" class="px-4 py-2 bg-blue-600 text-white rounded">
                        View Products
                    </a>
                </div>

                <div class="bg-white p-6 shadow rounded">
                    <h3 class="text-lg font-bold mb-2">Profile</h3>
                    <p class="text-gray-600 mb-4">
                        Update your account info.
                    </p>
                    <a href="/user/profile" class="px-4 py-2 bg-gray-800 text-white rounded">
                        Profile
                    </a>
                </div>

            </div>

        </div>
    </div>
</x-app-layout>

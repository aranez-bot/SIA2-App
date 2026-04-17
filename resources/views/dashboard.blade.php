<x-app-layout>
    <x-slot name="header">
        <h1>Dashboard</h1>
<p>Total Products: {{ $totalProducts }}</p>
<p>Total Quantity: {{ $totalQuantity }}</p>
<p>Total Inventory Value: ${{ number_format($totalValue, 2) }}</p>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    {{ __("You're logged in!") }}
                </div>
            </div>
        </div>
    </div>
</x-app-layout>

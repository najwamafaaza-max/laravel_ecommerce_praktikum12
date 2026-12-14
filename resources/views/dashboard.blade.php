<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Dashboard') }}
            </h2>

            <div class="flex items-center gap-3">
                <span class="text-sm text-gray-700">
                    Halo, <strong>{{ Auth::user()->name }}</strong>
                </span>

                <form method="POST" action="{{ route('logout') }}" class="inline">
                    @csrf
                    <button type="submit" class="px-3 py-1.5 text-sm font-medium text-white bg-red-600 rounded hover:bg-red-700">
                        Logout
                    </button>
                </form>
            </div>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <p>Selamat datang, <strong>{{ Auth::user()->name }}</strong>! Anda sudah login.</p>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
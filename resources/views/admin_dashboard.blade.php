<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-red-600 leading-tight">
            {{ __('Dashboard Khusus Admin') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-red-50 overflow-hidden shadow-sm sm:rounded-lg border border-red-200">
                <div class="p-6 text-red-900">
                    <h3 class="text-lg font-bold mb-2">Selamat Datang, Admin Utama!</h3>
                    <p class="mb-4">Ini adalah halaman rahasia yang cuma bisa diakses kalau akun lu punya role <strong>admin</strong>.</p>
                    <hr class="my-4 border-red-200">
                    <p class="mt-2"><strong>Nama Admin:</strong> {{ Auth::user()->name }}</p>
                    <p class="mt-2"><strong>Email Admin:</strong> {{ Auth::user()->email }}</p>
                    <p class="mt-2"><strong>No. HP Admin:</strong> {{ Auth::user()->no_hp }}</p>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
{{-- resources/views/laporan/index.blade.php --}}
<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Laporan Harian Mahasiswa
        </h2>
    </x-slot>

    <div class="py-4 px-8">
        <div class="bg-white shadow overflow-hidden sm:rounded-lg p-6">
            <p class="text-gray-700">Halaman laporan harian magang akan ditampilkan di sini.</p>
        </div>

        <div class="mt-6">
            <a href="{{ route('dashboard') }}" class="inline-block bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 rounded">
                ← Kembali ke Dashboard
            </a>
        </div>
    </div>
</x-app-layout>

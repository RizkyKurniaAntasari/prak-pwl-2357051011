@extends('layouts.app')

@section('content')
<div class="max-w-lg mx-auto mt-10 bg-white rounded-xl shadow-lg p-8 border border-gray-200">
    <h1 class="text-3xl font-bold text-gray-800 mb-6 text-center">✏️ Edit Mata Kuliah</h1>

    <form action="{{ route('matakuliah.update', $mk->id) }}" method="POST" class="space-y-5">
        @csrf
        @method('PUT')

        <!-- Nama Mata Kuliah -->
        <div>
            <label for="nama_mk" class="block text-sm font-semibold text-gray-700 mb-2">
                Nama Mata Kuliah
            </label>
            <input type="text" id="nama_mk" name="nama_mk" value="{{ $mk->nama_mk }}" required
                   class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition">
        </div>

        <!-- SKS -->
        <div>
            <label for="sks" class="block text-sm font-semibold text-gray-700 mb-2">
                SKS
            </label>
            <input type="number" id="sks" name="sks" value="{{ $mk->sks }}" required
                   class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition">
        </div>

        <!-- Tombol Aksi -->
        <div class="flex justify-between items-center pt-4">
            <a href="{{ route('matakuliah') }}" 
               class="text-gray-600 hover:text-gray-900 transition text-sm underline">
                ← Kembali ke Daftar
            </a>

            <button type="submit"
                    class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-2 rounded-lg shadow-md transition-all duration-300">
                💾 Simpan Perubahan
            </button>
        </div>
    </form>
</div>
@endsection

@extends('layouts.app')

@section('content')
<div class="max-w-6xl mx-auto py-10 px-6">
    <div class="flex items-center justify-between mb-8">
        <h1 class="text-3xl font-bold text-gray-800">📚 Daftar Mata Kuliah</h1>
        <a href="{{ route('matakuliah.create') }}" 
           class="bg-blue-600 hover:bg-blue-700 text-white px-5 py-2 rounded-lg shadow-md transition-all duration-300">
            + Tambah Mata Kuliah
        </a>
    </div>

    <div class="bg-white shadow-lg rounded-xl overflow-hidden border border-gray-200">
        <table class="min-w-full table-auto">
            <thead class="bg-gradient-to-r from-blue-600 to-blue-500 text-white">
                <tr>
                    <th class="px-6 py-3 text-left text-sm font-semibold uppercase tracking-wider">ID</th>
                    <th class="px-6 py-3 text-left text-sm font-semibold uppercase tracking-wider">Nama Mata Kuliah</th>
                    <th class="px-6 py-3 text-left text-sm font-semibold uppercase tracking-wider">SKS</th>
                    <th class="px-6 py-3 text-center text-sm font-semibold uppercase tracking-wider">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                @foreach ($mks as $mk)
                    <tr class="hover:bg-blue-50 transition-colors duration-200">
                        <td class="px-6 py-4 text-gray-700 font-medium">{{ $mk->id }}</td>
                        <td class="px-6 py-4 text-gray-800">{{ $mk->nama_mk }}</td>
                        <td class="px-6 py-4 text-gray-800">{{ $mk->sks }}</td>
                        <td class="px-6 py-4 flex justify-center gap-3">
                            <a href="{{ route('matakuliah.edit', $mk->id) }}" 
                               class="bg-yellow-500 hover:bg-yellow-600 text-white px-3 py-1 rounded-md text-sm shadow transition-all duration-200">
                                ✏️ Edit
                            </a>
                            <form action="{{ route('matakuliah.destroy', $mk->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus data ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" 
                                        class="bg-red-600 hover:bg-red-700 text-white px-3 py-1 rounded-md text-sm shadow transition-all duration-200">
                                    🗑️ Hapus
                                </button>
                            </form>
                        </td>
                    </tr>
                @endforeach
                @if ($mks->isEmpty())
                    <tr>
                        <td colspan="4" class="text-center py-6 text-gray-500 italic">Tidak ada mata kuliah yang terdaftar.</td>
                    </tr>
                @endif
            </tbody>
        </table>
    </div>
</div>

{{-- SweetAlert Success --}}
@if (session('success'))
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            Swal.fire({
                title: 'Berhasil!',
                text: "{{ session('success') }}",
                icon: 'success',
                confirmButtonColor: '#3085d6',
                confirmButtonText: 'OK'
            });
        });
    </script>
@endif
@endsection

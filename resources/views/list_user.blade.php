@extends('layouts.app')

@section('content')
    <div class="max-w-7xl mx-auto py-8 px-4 sm:px-6 lg:px-8">
        <h1 class="text-2xl font-bold text-gray-800 mb-6">Daftar Pengguna</h1>

        <x-user_table :users="$user" />
    </div>
@endsection

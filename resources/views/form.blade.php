@extends('layouts.app')

@section('content')
<h2 class="text-2xl font-bold mb-4">Formulir Data Mahasiswa</h2>

@if ($errors->any())
    <x-alert type="error">
        <ul>
            @foreach ($errors->all() as $error)
                <li>• {{ $error }}</li>
            @endforeach
        </ul>
    </x-alert>
@endif

<form action="{{ route('form.store') }}" method="POST" class="space-y-4 bg-white p-6 rounded shadow">
    @csrf
    <div>
        <label class="block font-medium">Nama</label>
        <input type="text" name="nama" value="{{ old('nama') }}"
               class="w-full border rounded p-2">
    </div>
    <div>
        <label class="block font-medium">Email</label>
        <input type="email" name="email" value="{{ old('email') }}"
               class="w-full border rounded p-2">

    </div>

    <div class="mb-4">
            <label class="block">Nomor Telepon:</label>
            <input type="text" name="telepon" class="border rounded w-full p-2" value="{{ old('telepon') }}">
    </div>

    <div class="mb-4">
            <label class="block">Alamat:</label>
            <textarea name="alamat" class="border rounded w-full p-2">{{ old('alamat') }}</textarea>
        </div>
    
        <button type="submit"
                class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
            Submit
        </button>
</form>
@endsection

@extends('layouts.dashboard')
@section('title', 'Edit Kategori')
@section('sidebar') @include('admin.sidebar') @endsection

@section('content')
<div class="flex items-center justify-between mb-6">
    <h1 class="text-2xl font-bold text-gray-800">Edit Kategori</h1>
    <a href="{{ route('admin.categories.index') }}" class="btn-secondary">&larr; Kembali</a>
</div>

<div class="bg-white rounded-lg shadow-sm p-6 max-w-lg">
    <form method="POST" action="{{ route('admin.categories.update', $category) }}" enctype="multipart/form-data" class="space-y-5">
        @csrf @method('PUT')
        <div>
            <label class="block text-sm font-medium text-gray-700">Nama Kategori</label>
            <input type="text" name="name" value="{{ old('name', $category->name) }}" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-primary-500 focus:ring-primary-500">
        </div>
        <div>
            <label class="block text-sm font-medium text-gray-700">Deskripsi</label>
            <textarea name="description" rows="3" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-primary-500 focus:ring-primary-500">{{ old('description', $category->description) }}</textarea>
        </div>
        <div>
            <label class="block text-sm font-medium text-gray-700">Gambar</label>
            @if($category->image)
                <img src="{{ asset('storage/' . $category->image) }}" class="w-20 h-20 rounded object-cover mb-2">
            @endif
            <input type="file" name="image" accept="image/*" class="mt-1 block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-md file:border-0 file:text-sm file:font-semibold file:bg-primary-50 file:text-primary-700">
        </div>
        <button type="submit" class="btn-primary">Simpan Perubahan</button>
    </form>
</div>
@endsection

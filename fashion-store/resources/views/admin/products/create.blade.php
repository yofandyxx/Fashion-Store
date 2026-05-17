@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 py-8 max-w-2xl">
    <h1 class="text-2xl font-bold mb-6">Tambah Produk Baru</h1>

    @if ($errors->any())
        <div class="bg-red-100 text-red-700 p-4 rounded mb-4">
            <ul class="list-disc pl-5">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif
    
    <form action="{{ route('admin.products.store') }}" method="POST" enctype="multipart/form-data" class="bg-white p-6 rounded shadow">
        @csrf
        
        <div class="mb-4">
            <label class="block text-gray-700 mb-2">Nama Produk</label>
            <input type="text" name="name" value="{{ old('name') }}" class="w-full border rounded p-2" required>
        </div>
        
        <div class="mb-4">
            <label class="block text-gray-700 mb-2">Kategori</label>
            <select name="category_id" class="w-full border rounded p-2" required>
                <option value="">Pilih Kategori</option>
                @foreach($categories as $category)
                <option value="{{ $category->id }}" @selected(old('category_id') == $category->id)>{{ $category->name }}</option>
                @endforeach
            </select>
        </div>
        
        <div class="grid grid-cols-2 gap-4 mb-4">
            <div>
                <label class="block text-gray-700 mb-2">Harga</label>
                <input type="number" name="price" value="{{ old('price') }}" min="0" step="0.01" class="w-full border rounded p-2" required>
            </div>
            <div>
                <label class="block text-gray-700 mb-2">Stok</label>
                <input type="number" name="stock" value="{{ old('stock') }}" min="0" class="w-full border rounded p-2" required>
            </div>
        </div>
        
        <div class="mb-4">
            <label class="block text-gray-700 mb-2">Deskripsi</label>
            <textarea name="description" rows="5" class="w-full border rounded p-2" required>{{ old('description') }}</textarea>
        </div>
        
        <div class="mb-4">
            <label class="block text-gray-700 mb-2">Gambar</label>
            <input type="file" name="image" accept="image/*" class="w-full border rounded p-2">
        </div>
        
        <button type="submit" class="bg-blue-600 text-white px-6 py-2 rounded hover:bg-blue-700">
            Simpan
        </button>
    </form>
</div>
@endsection

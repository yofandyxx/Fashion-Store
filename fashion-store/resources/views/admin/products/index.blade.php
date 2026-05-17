@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 py-8">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold">Kelola Produk</h1>
        <a href="{{ route('admin.products.create') }}" 
           class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
            + Tambah Produk
        </a>
    </div>
    
    @if(session('success'))
        <div class="bg-green-600 text-white p-4 rounded mb-4">
            {{ session('success') }}
        </div>
    @endif
    
    <div class="bg-white rounded shadow overflow-hidden">
        <table class="w-full">
            <thead class="bg-gray-800 text-white">
                <tr><th class="p-3 text-left">Gambar</th><th class="p-3 text-left">Nama</th><th class="p-3 text-left">Kategori</th><th class="p-3 text-left">Harga</th><th class="p-3 text-left">Stok</th><th class="p-3 text-left">Aksi</th></tr>
            </thead>
            <tbody>
                @foreach($products as $product)
                <tr class="border-b">
                    <td class="p-3">
                        @if($product->image)
                            <img src="{{ asset($product->image) }}" class="w-12 h-12 object-cover rounded">
                        @endif
                    </td>
                    <td class="p-3">{{ $product->name }}</td>
                    <td class="p-3">{{ $product->category->name ?? '-' }}</td>
                    <td class="p-3">Rp {{ number_format($product->price, 0, ',', '.') }}</td>
                    <td class="p-3">{{ $product->stock }}</td>
                    <td class="p-3">
                        <a href="{{ route('admin.products.edit', $product) }}" class="text-blue-600 mr-2">Edit</a>
                        <form action="{{ route('admin.products.destroy', $product) }}" method="POST" class="inline">
                            @csrf @method('DELETE')
                            <button type="submit" class="text-red-600" onclick="return confirm('Yakin hapus?')">Hapus</button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    
    <div class="mt-4">
        {{ $products->links() }}
    </div>
</div>
@endsection
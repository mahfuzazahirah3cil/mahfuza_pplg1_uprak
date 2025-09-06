@extends('layouts.app')

@section('content')
<div class="row">
    <div class="col-md-12">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h1>Daftar Menu</h1>
            <a href="{{ route('menus.create') }}" class="btn btn-primary">Tambah Menu</a>
        </div>

        <div class="row">
            @forelse($menus as $menu)
                <div class="col-md-4 mb-4">
                    <div class="card h-100">
                        <div class="card-body">
                            <h5 class="card-title">{{ $menu->name }}</h5>
                            <p class="card-text">
                                <strong>Kategori:</strong> {{ ucfirst($menu->category) }}<br>
                                <strong>Harga:</strong> Rp {{ number_format($menu->price, 0, ',', '.') }}<br>
                                <strong>Deskripsi:</strong> {{ $menu->description ?? 'Tidak ada deskripsi' }}
                            </p>
                            <div class="d-flex justify-content-between">
                                <a href="{{ route('orders.create') }}" class="btn btn-success">Pesan</a>
                                <div>
                                    <a href="{{ route('menus.edit', $menu) }}" class="btn btn-warning btn-sm">Edit</a>
                                    <form action="{{ route('menus.destroy', $menu) }}" method="POST" class="d-inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Apakah Anda yakin ingin menghapus menu ini?')">Hapus</button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12">
                    <div class="alert alert-info">Belum ada menu yang tersedia.</div>
                </div>
            @endforelse
        </div>
    </div>
</div>
@endsection

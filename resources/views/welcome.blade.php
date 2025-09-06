@extends('layouts.app')

@section('content')
<div class="container text-center mt-5">
    <h1>Selamat Datang Di Restoran Pujaa</h1>
    <p class="lead">Kelola menu dan buat pesanan dengan mudah.</p>
    <div class="mt-4">
        <a href="{{ route('menus.index') }}" class="btn btn-primary btn-lg mx-2">Lihat Menu</a>
        <a href="{{ route('orders.index') }}" class="btn btn-success btn-lg mx-2">Lihat Pesanan</a>
        <a href="{{ route('orders.create') }}" class="btn btn-warning btn-lg mx-2">Buat Pesanan Baru</a>
    </div>
</div>
@endsection

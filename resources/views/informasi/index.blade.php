@extends('layouts.app')

@section('content')
<style>
    /* Styling kustom untuk tema luar angkasa */
    body {
        background: url('https://images.unsplash.com/photo-1506318182288-725451636bb2?q=80&w=1974&auto=format&fit=crop&ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D') no-repeat center center fixed;
        background-size: cover;
        color: #e0e0e0; /* Warna teks terang untuk kontras */
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }

    .card {
        background: rgba(255, 255, 255, 0.9); /* Latar belakang semi-transparan dengan opasitas lebih tinggi */
        backdrop-filter: blur(10px); /* Efek kaca buram (glassmorphism) */
        border: 1px solid rgba(0, 0, 0, 0.2);
        color: #1a202c; /* Teks hitam agar lebih jelas */
        box-shadow: 0 8px 32px 0 rgba(31, 38, 135, 0.37);
        transition: transform 0.3s ease-in-out, box-shadow 0.3s ease-in-out;
    }

    .card:hover {
        transform: translateY(-5px) scale(1.02);
        box-shadow: 0 12px 48px 0 rgba(31, 38, 135, 0.5);
    }

    .card-title {
        color: #0d6efd; /* Warna biru untuk judul */
    }
    
    .card-footer, .list-group-item {
        background: transparent;
        border-top: 1px solid rgba(0, 0, 0, 0.1);
        color: #1a202c;
    }

    .btn-primary {
        background-color: #0d6efd;
        border-color: #0d6efd;
        color: #fff;
        font-weight: bold;
    }

    .btn-primary:hover {
        background-color: #0b5ed7;
        border-color: #0b5ed7;
    }

    .alert-success {
        backdrop-filter: blur(5px);
        background-color: rgba(25, 135, 84, 0.7); /* Warna hijau semi-transparan */
        color: #fff;
        border-color: rgba(25, 135, 84, 0.8);
    }

    .text-label {
        color: #000000ff; /* Warna abu-abu gelap untuk label */
        font-weight: 300;
        text-transform: uppercase;
        font-size: 0.8rem;
    }
</style>

<div class="container my-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 >Informasi Pribadi </h2>
        <a href="{{ route('informasi.create') }}" class="btn btn-primary shadow-lg">
            <i class="bi bi-plus-circle me-2"></i> Tambah Data
        </a>
    </div>

    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <div class="row g-4">
        @foreach ($informasi as $item)
            <div class="col-lg-4 col-md-6">
                <div class="card h-100 rounded-4 overflow-hidden">
                    @if($item->foto)
                        <img src="{{ asset('storage/' . $item->foto) }}" class="card-img-top" alt="Foto {{ $item->nama_lengkap }}" style="height: 250px; object-fit: cover;">
                    @else
                        <div class="d-flex align-items-center justify-content-center bg-secondary bg-opacity-25" style="height: 250px;">
                            <span class="text-white-50">Gambar Tidak Tersedia</span>
                        </div>
                    @endif
                    <div class="card-body d-flex flex-column">
                        <h5 class="card-title fw-bold mb-3">{{ $item->nama_lengkap }}</h5>
                        <ul class="list-group list-group-flush flex-grow-1">
                            <li class="list-group-item px-0">
                                <small class="text-label d-block">Status</small>
                                <p class="mb-0 fw-normal">{{ $item->status }}</p>
                            </li>
                            <li class="list-group-item px-0">
                                <small class="text-label d-block">Tanggal Lahir</small>
                                <p class="mb-0 fw-normal">{{ $item->tanggal_lahir }}</p>
                            </li>
                            <li class="list-group-item px-0">
                                <small class="text-label d-block">Alamat</small>
                                <p class="mb-0 fw-normal">{{ $item->alamat }}</p>
                            </li>
                            <li class="list-group-item px-0">
                                <small class="text-label d-block">Telepon</small>
                                <p class="mb-0 fw-normal">{{ $item->telepon }}</p>
                            </li>
                            <li class="list-group-item px-0">
                                <small class="text-label d-block">Email</small>
                                <p class="mb-0 fw-normal">{{ $item->email }}</p>
                            </li>
                        </ul>
                    </div>
                    <div class="card-footer d-flex justify-content-end p-3">
                        <a href="{{ route('informasi.edit', $item->id) }}" class="btn btn-warning btn-sm me-2">
                            <i class="bi bi-pencil-square"></i> Edit
                        </a>
                        <form action="{{ route('informasi.destroy', $item->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Apakah Anda yakin ingin menghapus data ini?')">
                            @csrf @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm">
                                <i class="bi bi-trash"></i> Hapus
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
</div>
@endsection
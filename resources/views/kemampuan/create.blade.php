@extends('layouts.app')

@section('content')
<div class="container py-4">
    <h2 class="mb-4">Tambah Kemampuan</h2>

    <form action="{{ route('kemampuan.store') }}" method="POST">
        @csrf
        <div class="mb-3">
            <label for="nama_kemampuan" class="form-label">Nama Kemampuan</label>
            <input type="text" name="nama" class="form-control" required>
        </div>
        <div class="mb-3">
            <label for="tingkat" class="form-label">Tingkat</label>
            <select name="tingkat" class="form-select" required>
                <option value="">-- Pilih Tingkat --</option>
                <option value="Pemula">Pemula</option>
                <option value="Menengah">Menengah</option>
                <option value="Mahir">Mahir</option>
            </select>
        </div>
  
        <button type="submit" class="btn btn-success">Simpan</button>
        <a href="{{ route('kemampuan.index') }}" class="btn btn-secondary">Batal</a>
    </form>
</div>
@endsection

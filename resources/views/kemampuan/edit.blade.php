@extends('layouts.app')

@section('content')
<div class="container py-4">
    <h2 class="mb-4">Edit Kemampuan</h2>

    <form action="{{ route('kemampuan.update', $kemampuan->id) }}" method="POST">
        @csrf
        @method('PUT')
        <div class="mb-3">
            <label for="nama_kemampuan" class="form-label">Nama Kemampuan</label>
            <input type="text" name="nama_kemampuan" class="form-control" value="{{ $kemampuan->nama_kemampuan }}" required>
        </div>
        <div class="mb-3">
            <label for="tingkat" class="form-label">Tingkat</label>
            <select name="tingkat" class="form-select" required>
                <option value="Pemula" {{ $kemampuan->tingkat == 'Pemula' ? 'selected' : '' }}>Pemula</option>
                <option value="Menengah" {{ $kemampuan->tingkat == 'Menengah' ? 'selected' : '' }}>Menengah</option>
                <option value="Mahir" {{ $kemampuan->tingkat == 'Mahir' ? 'selected' : '' }}>Mahir</option>
            </select>
        </div>
        
        <button type="submit" class="btn btn-primary">Update</button>
        <a href="{{ route('kemampuan.index') }}" class="btn btn-secondary">Batal</a>
    </form>
</div>
@endsection

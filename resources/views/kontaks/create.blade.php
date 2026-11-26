@extends('layouts.app')

@section('title', 'Tambah Kontak')

@section('content')

<div class="page-header">

    <div class="page-title">
        <h1>Tambah Kontak</h1>
        <p>Masukkan data teman baru ke dalam daftar kontak.</p>
    </div>

</div>

<div class="card form-card">

    <div class="card-header">
        <div>
            <h2>Informasi Kontak</h2>
            <p>Lengkapi semua data di bawah ini.</p>
        </div>
    </div>

    <div class="form-body">

        <form
            action="{{ route('kontaks.store') }}"
            method="POST">

            @csrf

            <div class="form-group">

                <label for="nama">
                    Nama Lengkap
                </label>

                <input
                    type="text"
                    id="nama"
                    name="nama"
                    maxlength="100"
                    value="{{ old('nama') }}"
                    placeholder="Contoh: Budi Santoso"
                    class="@error('nama') input-error @enderror"
                    required
                >

                @error('nama')
                    <div class="error">{{ $message }}</div>
                @enderror

            </div>

            <div class="form-group">

                <label for="no_telepon">
                    Nomor Telepon
                </label>

                <input
                    type="text"
                    id="no_telepon"
                    name="no_telepon"
                    maxlength="20"
                    value="{{ old('no_telepon') }}"
                    placeholder="Contoh: 081234567890"
                    class="@error('no_telepon') input-error @enderror"
                    required
                >

                @error('no_telepon')
                    <div class="error">{{ $message }}</div>
                @enderror

            </div>

            <div class="form-group">

                <label for="alamat">
                    Alamat
                </label>

                <textarea
                    id="alamat"
                    name="alamat"
                    maxlength="150"
                    placeholder="Masukkan alamat teman..."
                    class="@error('alamat') input-error @enderror"
                    required
                >{{ old('alamat') }}</textarea>

                @error('alamat')
                    <div class="error">{{ $message }}</div>
                @enderror

            </div>

            <div class="form-footer">

                <a
                    href="{{ route('kontaks.index') }}"
                    class="btn btn-secondary">
                    Kembali
                </a>

                <button
                    type="submit"
                    class="btn btn-primary">
                    ✓ Simpan Kontak
                </button>

            </div>

        </form>

    </div>

</div>

@endsection
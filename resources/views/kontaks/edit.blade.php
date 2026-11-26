@extends('layouts.app')

@section('title', 'Edit Kontak')

@section('content')

<div class="page-header">

    <div class="page-title">
        <h1>Edit Kontak</h1>
        <p>Perbarui informasi kontak teman kamu.</p>
    </div>

</div>

<div class="card form-card">

    <div class="card-header">

        <div>
            <h2>Edit Informasi</h2>
            <p>
                Mengubah data:
                <strong>{{ $kontak->nama }}</strong>
            </p>
        </div>

    </div>

    <div class="form-body">

        <form
            action="{{ route('kontaks.update', $kontak->id) }}"
            method="POST">

            @csrf
            @method('PUT')

            <div class="form-group">

                <label for="nama">
                    Nama Lengkap
                </label>

                <input
                    type="text"
                    id="nama"
                    name="nama"
                    maxlength="100"
                    value="{{ old('nama', $kontak->nama) }}"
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
                    value="{{ old('no_telepon', $kontak->no_telepon) }}"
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
                >{{ old('alamat', $kontak->alamat) }}</textarea>

                @error('alamat')
                    <div class="error">{{ $message }}</div>
                @enderror

            </div>

            <div class="form-footer">

                <a
                    href="{{ route('kontaks.index') }}"
                    class="btn btn-secondary">
                    Batal
                </a>

                <button
                    type="submit"
                    class="btn btn-primary">
                    ✓ Simpan Perubahan
                </button>

            </div>

        </form>

    </div>

</div>

@endsection
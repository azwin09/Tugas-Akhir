@extends('layouts.app')

@section('content')
<div class="container py-5">
    <h2 class="mb-4">Edit Alamat Pengiriman</h2>

    <form method="POST" action="{{ route('address.update') }}">
        @csrf
        @method('PUT')

        {{-- 1. Nama --}}
        <div class="mb-3">
            <label>Nama</label>
            <input type="text" name="name" class="form-control" value="{{ old('name', $address->name ?? '') }}">
        </div>

        {{-- 2. Alamat --}}
        <div class="mb-3">
            <label>Alamat</label>
            <textarea name="address" class="form-control">{{ old('address', $address->address ?? '') }}</textarea>
        </div>

        {{-- 3. Kelurahan/Desa --}}
        <div class="mb-3">
            <label>Kelurahan/Desa</label>
            <input type="text" name="locality" class="form-control" value="{{ old('locality', $address->locality ?? '') }}">
        </div>

        {{-- 4. Kecamatan --}}
        <div class="mb-3">
            <label>Kecamatan</label>
            <input type="text" name="city" class="form-control" value="{{ old('city', $address->city ?? '') }}">
        </div>

        {{-- 5. Kabupaten --}}
        <div class="mb-3">
            <label>Kabupaten</label>
            <input type="text" name="country" class="form-control" value="{{ old('country', $address->country ?? '') }}">
        </div>

        {{-- 6. Provinsi --}}
        <div class="mb-3">
            <label>Patokan</label>
            <input type="text" name="landmark" class="form-control" value="{{ old('landmark', $address->landmark ?? '') }}">
        </div>

        {{-- 7. Kode Pos --}}
        <div class="mb-3">
            <label>Kode Pos</label>
            <input type="text" name="zip" class="form-control" value="{{ old('zip', $address->zip ?? '') }}">
        </div>
 
        {{-- 8. Nomor HP --}}
        <div class="mb-3">
            <label>Telepon</label>
            <input type="text" name="phone" class="form-control" value="{{ old('phone', $address->phone ?? '') }}">
        </div>

        {{-- State disembunyikan --}}
        <div class="mb-3">
            <label>Provinsi</label>
        <input type="hidden" name="state" value="{{ old('state', $address->state ?? 'Jawa Barat') }}">
        </div>

        <button type="submit" class="btn btn-primary">Simpan</button>
        <a href="{{ route('user.index') }}" class="btn btn-secondary ms-2">Kembali</a>
    </form>
</div>
@endsection

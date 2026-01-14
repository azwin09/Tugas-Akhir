@extends('layouts.app')

@section('content')
    <div class="container mx-auto px-4 max-w-2xl">
        <div class="my-8">
            <h3 class="text-2xl font-bold mb-4">Alamat Pengiriman</h3>

            {{-- Tombol kembali ke beranda --}}
            <div class="mt-4 text-right">
                <a href="{{ route('user.index') }}"
                   class="inline-block bg-black text-white py-2 px-4 rounded hover:bg-gray-900 transition">
                    Kembali ke Beranda
                </a>
            </div>

            @if ($address)
                {{-- Card Alamat --}}
                <div class="bg-gray-100 p-6 mt-6 rounded space-y-4">

                    {{-- Nama --}}
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1">Nama</label>
                        <div class="bg-white border border-gray-300 rounded px-4 py-2">{{ $address->name }}</div>
                    </div>

                    {{-- Telepon --}}
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1">Nomor HP</label>
                        <div class="bg-white border border-gray-300 rounded px-4 py-2">{{ $address->phone }}</div>
                    </div>

                    {{-- Alamat --}}
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1">Alamat</label>
                        <div class="bg-white border border-gray-300 rounded px-4 py-2">
                            {{ $address->locality }},
                            {{ $address->address }},
                            {{ $address->city }},
                            {{ $address->country }},
                            {{ $address->zip }}
                        </div>
                    </div>

                    {{-- Tombol edit alamat --}}
                    <div class="text-right">
                        <a href="{{ route('address.edit') }}"
                           class="inline-block bg-black text-white py-2 px-4 rounded hover:bg-gray-800 transition">
                            Edit Alamat
                        </a>
                    </div>
                </div>
            @else
                {{-- Jika belum ada alamat --}}
                <p class="text-gray-600 mt-6">Anda belum menambahkan alamat pengiriman.</p>
                <a href="{{ route('address.edit') }}"
                   class="inline-block mt-4 bg-green-600 text-white py-2 px-4 rounded hover:bg-green-700 transition">
                    Tambah Alamat
                </a>
            @endif
        </div>
    </div>
@endsection

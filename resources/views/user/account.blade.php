@extends('layouts.app')

@section('content')
    <div class="container mx-auto px-4 max-w-2xl">
        <div class="my-8">
            <h3 class="text-2xl font-bold mb-4">Detail Akun</h3>

            {{-- Tombol kembali ke beranda --}}
            <div class="mt-4 text-right">
                <a href="{{ route('user.index') }}"
                   class="inline-block bg-black text-white py-2 px-4 rounded hover:bg-gray-900 transition">
                Kembali ke Beranda
                </a>
            </div>

            {{-- Card Detail Akun --}}
            <div class="bg-gray-100 p-6 mt-6 rounded space-y-4">
                {{-- Form Group: Nama --}}
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Nama</label>
                    <div class="bg-white border border-gray-300 rounded px-4 py-2">{{ $user->name }}</div>
                </div>

                {{-- Form Group: Email --}}
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Email</label>
                    <div class="bg-white border border-gray-300 rounded px-4 py-2">{{ $user->email }}</div>
                </div>

                {{-- Form Group: Nomor HP --}}
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Nomor HP</label>
                    <div class="bg-white border border-gray-300 rounded px-4 py-2">{{ $user->mobile }}</div>
                </div>

                {{-- Form Group: Tanggal Registrasi --}}
                <div class="mb-4">
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Tanggal Registrasi</label>
                    <div class="bg-white border border-gray-300 rounded px-4 py-2">
                        {{ $user->created_at->format('d-m-Y H:i') }}
                    </div>
                </div>

                {{-- Tombol edit profil --}}
                <div class="text-right">
                    <a href="{{ route('account.edit') }}"
                       class="inline-block bg-black text-white py-2 px-4 rounded hover:bg-gray-800 transition">
                        Edit Profil
                    </a>
                </div>
            </div>
        </div>
    </div>
@endsection

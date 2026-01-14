@extends('layouts.app')
@section('content')
    <main class="pt-90">
        <div class="mb-4 pb-4"></div>
        <section class="my-account container">
            <h2 class="page-title">Akun Saya</h2>
            <div class="row">
                <div class="col-lg-3">
                    @include('user.account-nav')
                </div>
                <div class="col-lg-9">
                    <div class="page-content my-account__dashboard">
                        <p>Hallo <strong>{{ Auth::user()->name }}</strong></p>
                        <p>Dari dasbor akun Anda, Anda dapat melihat pesanan terbaru, mengelola alamat pengiriman, dan
                            mengedit kata sandi serta detail akun Anda.</p>
                    </div>
                </div>
            </div>
        </section>
    </main>
@endsection

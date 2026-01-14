@extends('layouts.admin')
@section('content')
    <div class="main-content-inner">
        <div class="main-content-wrap">
            <div class="flex items-center flex-wrap justify-between gap20 mb-27">
                <h3>Edit Kupon</h3>
                <ul class="breadcrumbs flex items-center flex-wrap justify-start gap10">
                    <li>
                        <a href="{{ route('admin.index') }}">
                            <div class="text-tiny">Dashboard</div>
                        </a>
                    </li>
                    <li>
                        <i class="icon-chevron-right"></i>
                    </li>
                    <li>
                        <a href="{{ route('admin.coupons') }}">
                            <div class="text-tiny">Kupon</div>
                        </a>
                    </li>
                    <li>
                        <i class="icon-chevron-right"></i>
                    </li>
                    <li>
                        <div class="text-tiny">Edit Kupon</div>
                    </li>
                </ul>
            </div>
            <div class="wg-box">
                <form class="form-new-product form-style-1" method="POST" action="{{ route('admin.coupon.update') }}">
                    @csrf
                    @method('PUT')
                    <input type="hidden" name="id" value="{{ $coupon->id }}" />
                    <fieldset class="name">
                        <div class="body-title">Kode Kupon<span class="tf-color-1">*</span></div>
                        <input class="flex-grow" type="text" placeholder="Kode Kupon" name="code" tabindex="0"
                            value="{{ $coupon->code }}" aria-required="true" required="">
                    </fieldset>
                    @error('code')
                        <span class="alert alert-danger text-center"> {{ $message }} </span>
                    @enderror
                    <fieldset class="category">
                        <div class="body-title">Jenis Kupon</div>
                        <div class="select flex-grow">
                            <select class="" name="type">
                                <option value="">Pilih</option>
                                <option value="fixed"{{ $coupon->type == 'fixed' ? 'selected' : '' }}>Fixed</option>
                                <option value="percent"{{ $coupon->percent == 'fixed' ? 'selected' : '' }}>Percent</option>
                            </select>
                        </div>
                    </fieldset>
                    @error('type')
                        <span class="alert alert-danger text-center"> {{ $message }} </span>
                    @enderror
                    <fieldset class="name">
                        <div class="body-title">Nilai Kupon<span class="tf-color-1">*</span></div>
                        <input class="flex-grow" type="text" placeholder="Nilai Kupon" name="value" tabindex="0"
                            value="{{ number_format($coupon->value, 0, ',', '.') }}" aria-required="true" required="">
                    </fieldset>
                    @error('value')
                        <span class="alert alert-danger text-center"> {{ $message }} </span>
                    @enderror
                    <fieldset class="name">
                        <div class="body-title">Nilai Keranjang<span class="tf-color-1">*</span></div>
                        <input class="flex-grow" type="text" placeholder="Nilai Keranjang" name="cart_value"
                            tabindex="0" value="{{ number_format($coupon->cart_value, 0, ',', '.')}}" aria-required="true" required="">
                    </fieldset>
                    @error('cart_value')
                        <span class="alert alert-danger text-center"> {{ $message }} </span>
                    @enderror
                    <fieldset class="name">
                        <div class="body-title">Tanggal Kedaluarsa<span class="tf-color-1">*</span></div>
                        <input class="flex-grow" type="date" placeholder="Expiry Date" name="expiry_date" tabindex="0"
                            value="{{ $coupon->expiry_date }}" aria-required="true" required="">
                    </fieldset>
                    @error('expiry_date')
                        <span class="alert alert-danger text-center"> {{ $message }} </span>
                    @enderror
                    <div class="bot">
                        <div></div>
                        <button class="tf-button w208" type="submit">Simpan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection

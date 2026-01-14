@extends('layouts.admin')

@section('content')
    <!-- main-content-wrap -->
    <div class="main-content-inner">
        <!-- main-content-wrap -->
        <div class="main-content-wrap">
            <div class="flex items-center flex-wrap justify-between gap20 mb-27">
                <h3>Edit Produk</h3>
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
                        <a href="{{ route('admin.products') }}">
                            <div class="text-tiny">Produk</div>
                        </a>
                    </li>
                    <li>
                        <i class="icon-chevron-right"></i>
                    </li>
                    <li>
                        <div class="text-tiny">Edit Produk</div>
                    </li>
                </ul>
            </div>
            <!-- form-add-product -->
            <form class="tf-section-2 form-add-product" method="POST" enctype="multipart/form-data"
                action="{{ route('admin.product.update') }}">
                @csrf
                @method('PUT')
                <input type="hidden" name="id" value="{{ $product->id }}" />
                <div class="wg-box">
                    <fieldset class="name">
                        <div class="body-title mb-10">Nama Produk<span class="tf-color-1">*</span>
                        </div>
                        <input class="mb-10" type="text" placeholder="Enter product name" name="name" tabindex="0"
                            value="{{ $product->name }}" aria-required="true" required="">
                        <div class="text-tiny">Jangan melebihi 100 karakter saat memasukan nama produk</div>
                    </fieldset>
                    @error('name')
                        <span class = 'alert alert-danger text-center'>{{ $message }}</span>
                    @enderror

                    <fieldset class="name">
                        <div class="body-title mb-10">Slug <span class="tf-color-1">*</span></div>
                        <input class="mb-10" type="text" placeholder="Enter product slug" name="slug" tabindex="0"
                            value="{{ $product->slug }}" aria-required="true" required="">
                        <div class="text-tiny">Jangan melebihi 100 karakter saat memasukan nama produk</div>
                    </fieldset>
                    @error('slug')
                        <span class = 'alert alert-danger text-center'>{{ $message }}</span>
                    @enderror
                    <div class="gap22 cols">
                        <fieldset class="category">
                            <div class="body-title mb-10">Kategori<span class="tf-color-1">*</span>
                            </div>
                            <div class="select">
                                <select class="" name="category_id">
                                    <option>Pilih Kategori</option>
                                    @foreach ($categories as $category)
                                        <option value="{{ $category->id }}"
                                            {{ $product->category_id == $category->id ? 'selected' : '' }}>
                                            {{ $category->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </fieldset>
                        @error('category_id')
                            <span class = 'alert alert-danger text-center'>{{ $message }}</span>
                        @enderror
                        <fieldset class="brand">
                            <div class="body-title mb-10">Brand <span class="tf-color-1">*</span>
                            </div>
                            <div class="select">
                                <select class="" name="brand_id">
                                    <option>Pilih Brand</option>
                                    @foreach ($brands as $brand)
                                        <option value="{{ $brand->id }}"
                                            {{ $product->brand_id == $brand->id ? 'selected' : '' }}>{{ $brand->name }}
                                        </option>
                                    @endforeach

                                </select>
                            </div>
                        </fieldset>
                        @error('brand_id')
                            <span class = 'alert alert-danger text-center'>{{ $message }}</span>
                        @enderror
                    </div>
                    <div class="gap22 cols">
                        <fieldset class="category">
                            <div class="body-title mb-10">Warna <span class="tf-color-1">*</span></div>
                            <div id="color-wrapper">
                                @if (isset($product) && !empty($product->colors))
                                    @foreach ($product->colors as $color)
                                        <div class="input-group mb-2 position-relative" style="position:relative;">
                                            <input type="text" class="mb-10 pe-4" name="colors[]"
                                                value="{{ $color }}" placeholder="Masukan Warna" required>
                                            <button type="button" class="btn btn-link p-0 remove-color"
                                                style="position:absolute; right:8px; top:50%; transform:translateY(-50%); color:#dc3545; font-size:20px; z-index:2;">&times;</button>
                                        </div>
                                    @endforeach
                                @else
                                    <div class="input-group mb-2 position-relative" style="position:relative;">
                                        <input type="text" class="mb-10 pe-4" name="colors[]" placeholder="Masukan Warna"
                                            required>
                                        <button type="button" class="btn btn-link p-0 remove-color"
                                            style="position:absolute; right:8px; top:50%; transform:translateY(-50%); color:#dc3545; font-size:20px; z-index:2;">&times;</button>
                                    </div>
                                @endif
                            </div>
                            <button type="button" onclick="addColorInput()">+ Tambah Warna</button>
                        </fieldset>
                        @error('colors')
                            <span class='alert alert-danger text-center'>{{ $message }}</span>
                        @enderror

                        <fieldset class="brand">
                            <div class="body-title mb-10">Ukuran <span class="tf-color-1">*</span></div>
                            <div id="size-wrapper">
                                @if (isset($product) && !empty($product->sizes))
                                    @foreach ($product->sizes as $size)
                                        <div class="input-group mb-2 position-relative" style="position:relative;">
                                            <input type="text" class="mb-10 pe-4" name="sizes[]"
                                                value="{{ $size }}" placeholder="Masukan Ukuran" required>
                                            <button type="button" class="btn btn-link p-0 remove-size"
                                                style="position:absolute; right:8px; top:50%; transform:translateY(-50%); color:#dc3545; font-size:20px; z-index:2;">&times;</button>
                                        </div>
                                    @endforeach
                                @else
                                    <div class="input-group mb-2 position-relative" style="position:relative;">
                                        <input type="text" class="mb-10 pe-4" name="sizes[]"
                                            placeholder="Masukan Ukuran" required>
                                        <button type="button" class="btn btn-link p-0 remove-size"
                                            style="position:absolute; right:8px; top:50%; transform:translateY(-50%); color:#dc3545; font-size:20px; z-index:2;">&times;</button>
                                    </div>
                                @endif
                            </div>
                            <button type="button" onclick="addSizeInput()">+ Tambah Ukuran</button>
                        </fieldset>
                        @error('sizes')
                            <span class='alert alert-danger text-center'>{{ $message }}</span>
                        @enderror
                    </div>
                    <fieldset class="shortdescription">
                        <div class="body-title mb-10">Deskripsi Singkat<span class="tf-color-1">*</span></div>
                        <textarea class="mb-10 ht-150" name="short_description" placeholder="Short Description" tabindex="0"
                            aria-required="true" required="">{{ $product->short_description }}</textarea>
                        <div class="text-tiny">Jangan melebihi 100 karakter saat memasukan nama produk</div>
                    </fieldset>
                    @error('short_description')
                        <span class = 'alert alert-danger text-center'>{{ $message }}</span>
                    @enderror

                    <fieldset class="description">
                        <div class="body-title mb-10">Deskripsi<span class="tf-color-1">*</span>
                        </div>
                        <textarea class="mb-10" name="description" placeholder="Description" tabindex="0" aria-required="true"
                            required="">{{ $product->description }}</textarea>
                        <div class="text-tiny">Jangan melebihi 100 karakter saat memasukan nama produk
                        </div>
                    </fieldset>
                    @error('description')
                        <span class = 'alert alert-danger text-center'>{{ $message }}</span>
                    @enderror

                </div>
                <div class="wg-box">
                    <fieldset>
                        <div class="body-title">Unggah Gambar<span class="tf-color-1">*</span>
                        </div>
                        <div class="upload-image flex-grow">
                            @if ($product->image)
                                <div class="item" id="imgpreview">
                                    <img src="{{ asset('uploads/products') }}/{{ $product->image }}" class="effect8"
                                        alt="{{ $product->name }}">
                                </div>
                            @endif
                            <div id="upload-file" class="item up-load">
                                <label class="uploadfile" for="myFile">
                                    <span class="icon">
                                        <i class="icon-upload-cloud"></i>
                                    </span>
                                    <span class="body-text">Drop your images here or select <span class="tf-color">click
                                            to
                                            browse</span></span>
                                    <input type="file" id="myFile" name="image" accept="image/*">
                                </label>
                            </div>
                        </div>
                    </fieldset>
                    @error('image')
                        <span class = 'alert alert-danger text-center'>{{ $message }}</span>
                    @enderror
                    <fieldset>
                        <div class="body-title mb-10">Unggah Galery Gambar</div>
                        <div class="upload-image mb-16">
                            @if ($product->images)
                                @foreach (explode(',', $product->images) as $img)
                                    <div class="item gitems">
                                        <img src="{{ asset('uploads/products') }}/{{ trim($img) }}" alt="">
                                    </div>
                                @endforeach
                            @endif
                            <div id="galUpload" class="item up-load">
                                <label class="uploadfile" for="gFile">
                                    <span class="icon">
                                        <i class="icon-upload-cloud"></i>
                                    </span>
                                    <span class="text-tiny">Drop your images here or select <span class="tf-color">click
                                            to browse</span></span>
                                    <input type="file" id="gFile" name="images[]" accept="image/*"multiple="">
                                </label>
                            </div>
                        </div>
                    </fieldset>
                    @error('images')
                        <span class = 'alert alert-danger text-center'>{{ $message }}</span>
                    @enderror
                    <div class="cols gap22">
                        <fieldset class="name">
                            <div class="body-title mb-10">Harga Regular<span class="tf-color-1">*</span></div>
                            <input class="mb-10" type="text" placeholder="Enter regular price" name="regular_price"
                                tabindex="0" value="{{ number_format($product->regular_price, 0, ',', '.') }}"
                                aria-required="true" required="">
                        </fieldset>
                        @error('regular_price')
                            <span class='alert alert-danger text-center'>{{ $message }}</span>
                        @enderror

                        <fieldset class="name">
                            <div class="body-title mb-10">Harga Jual<span class="tf-color-1">*</span></div>
                            <input class="mb-10" type="text" placeholder="Enter sale price" name="sale_price"
                                tabindex="0" value="{{ number_format($product->sale_price, 0, ',', '.') }}"
                                aria-required="true" required="">
                        </fieldset>
                        @error('sale_price')
                            <span class='alert alert-danger text-center'>{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="cols gap22">
                        <fieldset class="name">
                            <div class="body-title mb-10">Kode Barang<span class="tf-color-1">*</span>
                            </div>
                            <input class="mb-10" type="text" placeholder="Masukan Kode" name="SKU"
                                tabindex="0" value="{{ $product->SKU }}" aria-required="true" required="">
                        </fieldset>
                        @error('SKU')
                            <span class = 'alert alert-danger text-center'>{{ $message }}</span>
                        @enderror
                        <fieldset class="name">
                            <div class="body-title mb-10">Stok Barang<span class="tf-color-1">*</span></div>
                            <input class="mb-10" type="text" placeholder="Masukan Stok Barang" name="quantity"
                                tabindex="0" value="{{ $product->quantity }}" aria-required="true" required="">
                        </fieldset>
                        @error('quantity')
                            <span class = 'alert alert-danger text-center'>{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="cols gap22">
                        <fieldset class="name">
                            <div class="body-title mb-10">Stok</div>
                            <div class="select mb-10">
                                <select class="" name="stock_status">
                                    <option value="tersedia"
                                        {{ $product->stock_status == 'tersedia' ? 'selected:' : '' }}>
                                        Stok Tersedia</option>
                                    <option value="preorder"
                                        {{ $product->stock_status == 'preorder' ? 'selected:' : '' }}>Preorder</option>
                                </select>
                            </div>
                        </fieldset>
                        @error('stock_status')
                            <span class = 'alert alert-danger text-center'>{{ $message }}</span>
                        @enderror
                        <fieldset class="name">
                            <div class="body-title mb-10">Unggulan</div>
                            <div class="select mb-10">
                                <select class="" name="featured">
                                    <option value="0" {{ $product->featured == '0' ? 'selected:' : '' }}>No</option>
                                    <option value="1" {{ $product->featured == '1' ? 'selected:' : '' }}>Yes</option>
                                </select>
                            </div>
                        </fieldset>
                        @error('featured')
                            <span class = 'alert alert-danger text-center'>{{ $message }}</span>
                        @enderror
                    </div>
                    <div class="cols gap10">
                        <button class="tf-button w-full" type="submit">Update Produk</button>
                    </div>
                </div>
            </form>
            <!-- /form-add-product -->
        </div>
        <!-- /main-content-wrap -->
    </div>
@endsection

@push('scripts')
    <script>
        $(function() {
            $("#myFile").on('change', function(e) {
                const photoInp = $("#myFile");
                const [file] = this.files;
                if (file) {
                    $("#imgpreview img").attr('src', URL.createObjectURL(file));
                    $("#imgpreview").show();
                }
            });
            // Handle multiple image previews
            $("#gFile").on('change', function(e) {
                const photoInp = $("#gFile");
                const gphotos = this.files;
                $.each(gphotos, function(key, val) {
                    $("#galUpload").prepend(
                        `<div class="item gitems">
                        <img src="${URL.createObjectURL(val)}" />
                    </div>`
                    );
                });
            });
            $("input[name='name']").on("change", function() {
                $("input[name='slug']").val(StringToSlug($(this).val()));
            });
        });

        function StringToSlug(Text) {
            return Text.toLowerCase()
                .replace(/[^\w ]+/g, "")
                .replace(/ +/g, "-")
        }

        function addColorInput() {
            $('#color-wrapper').append(`
        <div class="input-group mb-2 position-relative" style="position:relative;">
            <input type="text" class="mb-10 pe-4" name="colors[]" placeholder="Masukan Warna" required>
            <button type="button" class="btn btn-link p-0 remove-color"
                style="position:absolute; right:8px; top:50%; transform:translateY(-50%); color:#dc3545; font-size:20px; z-index:2;">&times;</button>
        </div>
    `);
        }

        function addSizeInput() {
            $('#size-wrapper').append(`
        <div class="input-group mb-2 position-relative" style="position:relative;">
            <input type="text" class="mb-10 pe-4" name="sizes[]" placeholder="Masukan Ukuran" required>
            <button type="button" class="btn btn-link p-0 remove-size"
                style="position:absolute; right:8px; top:50%; transform:translateY(-50%); color:#dc3545; font-size:20px; z-index:2;">&times;</button>
        </div>
    `);
        }

        // Event delegation untuk hapus input
        $(document).on('click', '.remove-color', function() {
            $(this).closest('.input-group').remove();
        });
        $(document).on('click', '.remove-size', function() {
            $(this).closest('.input-group').remove();
        });
    </script>
@endpush

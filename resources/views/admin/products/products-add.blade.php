@extends('layouts.admin')

@section('content')
    <!-- main-content-wrap -->
    <div class="main-content-inner">
        <!-- main-content-wrap -->
        <div class="main-content-wrap">
            <div class="flex items-center flex-wrap justify-between gap20 mb-27">
                <h3>Tambah Produk</h3>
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
                        <div class="text-tiny">Tambah Produk</div>
                    </li>
                </ul>
            </div>
            <!-- form-add-product -->
            <form class="tf-section-2 form-add-product" method="POST" enctype="multipart/form-data"
                action="{{ route('admin.product.store') }}">
                @csrf
                <div class="wg-box">
                    <fieldset class="name">
                        <div class="body-title mb-10">Nama Produk<span class="tf-color-1">*</span>
                        </div>
                        <input class="mb-10" type="text" placeholder="Masukan nama produk" name="name" tabindex="0"
                            value="{{ old('name') }}" aria-required="true" required="">
                        <div class="text-tiny">Jangan melebihi 100 karakter saat memasukan nama produk</div>
                    </fieldset>
                    @error('name')
                        <span class = 'alert alert-danger text-center'>{{ $message }}</span>
                    @enderror

                    <fieldset class="name">
                        <div class="body-title mb-10">Slug <span class="tf-color-1">*</span></div>
                        <input class="mb-10" type="text" placeholder="Masukan nama slug" name="slug" tabindex="0"
                            value="{{ old('slug') }}" aria-required="true" required="">
                        <div class="text-tiny">Jangan melebihi 100 karakter saat memasukan nama produk.</div>
                    </fieldset>
                    @error('slug')
                        <span class = 'alert alert-danger text-center'>{{ $message }}</span>
                    @enderror
                    <div class="gap22 cols">
                        <fieldset class="category">
                            <div class="body-title mb-10">Kategori <span class="tf-color-1">*</span>
                            </div>
                            <div class="select">
                                <select class="" name="category_id">
                                    <option>Pilih Kategori</option>
                                    @foreach ($categories as $category)
                                        <option value="{{ $category->id }}">{{ $category->name }}</option>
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
                                        <option value="{{ $brand->id }}">{{ $brand->name }}</option>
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
                                <div class="input-group mb-2 position-relative" style="position:relative;">
                                    <input type="text" class="mb-10 pe-4" name="colors[]" placeholder="Masukan Warna" required>
                                    <button type="button" class="btn btn-link p-0 remove-color"
                                        style="position:absolute; right:8px; top:50%; transform:translateY(-50%); color:#dc3545; font-size:20px; z-index:2;">&times;</button>
                                </div>
                            </div>
                            <button type="button" onclick="addColorInput()">+ Tambah Warna</button>
                        </fieldset>
                        @error('colors')
                            <span class='alert alert-danger text-center'>{{ $message }}</span>
                        @enderror
                        <fieldset class="brand">
                            <div class="body-title mb-10">Ukuran <span class="tf-color-1">*</span></div>
                            <div id="size-wrapper">
                                <div class="input-group mb-2 position-relative" style="position:relative;">
                                    <input type="text" class="mb-10 pe-4" name="sizes[]" placeholder="Masukan Ukuran" required>
                                    <button type="button" class="btn btn-link p-0 remove-size"
                                        style="position:absolute; right:8px; top:50%; transform:translateY(-50%); color:#dc3545; font-size:20px; z-index:2;">&times;</button>
                                </div>
                            </div>
                            <button type="button" onclick="addSizeInput()">+ Tambah Ukuran</button>
                        </fieldset>
                        @error('sizes')
                            <span class='alert alert-danger text-center'>{{ $message }}</span>
                        @enderror
                    </div>

                    <fieldset class="shortdescription">
                        <div class="body-title mb-10">Deskripsi Singkat<span class="tf-color-1">*</span></div>
                        <textarea class="mb-10 ht-150" name="short_description" placeholder="Deskripsi Singkat" tabindex="0"
                            aria-required="true" required="">{{ old('short_description') }}</textarea>
                        <div class="text-tiny">Jangan melebihi 100 karakter saat memasukan nama produk.</div>
                    </fieldset>
                    @error('short_description')
                        <span class = 'alert alert-danger text-center'>{{ $message }}</span>
                    @enderror

                    <fieldset class="description">
                        <div class="body-title mb-10">Deskripsi <span class="tf-color-1">*</span>
                        </div>
                        <textarea class="mb-10" name="description" placeholder="Deskripsi" tabindex="0" aria-required="true" required="">{{ old('description') }}</textarea>
                        <div class="text-tiny">Jangan melebihi 100 karakter saat memasukan nama produk.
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
                            <div class="item" id="imgpreview" style="display:none">
                                <img src="../../../localhost_8000/images/upload/upload-1.png" class="effect8"
                                    alt="">
                            </div>
                            <div id="upload-file" class="item up-load">
                                <label class="uploadfile" for="myFile">
                                    <span class="icon">
                                        <i class="icon-upload-cloud"></i>
                                    </span>
                                    <span class="body-text">Drop your images here or select <span class="tf-color">click to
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
                        <div class="body-title mb-10">Unggah Gambar Galery</div>
                        <div class="upload-image mb-16">
                            <!-- <div class="item">
                                                    <img src="images/upload/upload-1.png" alt="">
                                                </div>                                                 -->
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
                            <div class="body-title mb-10">Harga Reguler<span class="tf-color-1">*</span></div>
                            <input class="mb-10" type="text" placeholder="Masukan Harga Reguler"
                                name="regular_price" tabindex="0" value="{{ old('regular_price') }}"
                                aria-required="true" required="">
                        </fieldset>
                        @error('regular_price')
                            <span class = 'alert alert-danger text-center'>{{ $message }}</span>
                        @enderror
 
                        <fieldset class="name">
                            <div class="body-title mb-10">Harga Jual<span class="tf-color-1">*</span></div>
                            <input class="mb-10" type="text" placeholder="Masukan Harga Jual" name="sale_price"
                                tabindex="0" value="" aria-required="true" required="">
                        </fieldset>
                        @error('sale_price')
                            <span class = 'alert alert-danger text-center'>{{ $message }}</span>
                        @enderror

                    </div>
                    <div class="cols gap22">
                        <fieldset class="name">
                            <div class="body-title mb-10">Kode Barang<span class="tf-color-1">*</span>
                            </div>
                            <input class="mb-10" type="text" placeholder="Masukan Kode" name="SKU"
                                tabindex="0" value="{{ old('SKU') }}" aria-required="true" required="">
                        </fieldset>
                        @error('SKU')
                            <span class = 'alert alert-danger text-center'>{{ $message }}</span>
                        @enderror
                        <fieldset class="name">
                            <div class="body-title mb-10">Stok Barang<span class="tf-color-1">*</span></div>
                            <input class="mb-10" type="text" placeholder="Masukan Stok" name="quantity"
                                tabindex="0" value="{{ old('quantity') }}" aria-required="true" required="">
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
                                    <option value="tersedia">Stok Tersedia</option>
                                    <option value="preorder">Preorder</option>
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
                                    <option value="0">No</option>
                                    <option value="1">Yes</option>
                                </select>
                            </div>
                        </fieldset>
                        @error('featured')
                            <span class = 'alert alert-danger text-center'>{{ $message }}</span>
                        @enderror
                    </div>
                    <div class="cols gap10">
                        <button class="tf-button w-full" type="submit">Simpan Produk</button>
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

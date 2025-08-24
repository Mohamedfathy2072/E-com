@extends('layouts.app')

@section('content')
    <div class="page-title">
        <div class="d-flex gap-2 align-items-center">
            <i class="fa-solid fa-shop"></i> {{ __('Add New Product') }}
        </div>
    </div>
    <form action="{{ route('admin.product.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <div class="card mt-3 mb-4">
            <div class="card-body">
                <div class="">
                    <x-input label="Product Name" name="name" type="text" placeholder="Enter Product Name"
                        required="true" />
                </div>

                <div class="mt-3">
                    <label for="short_description">
                        {{__('Short Description')}}
                        <span class="text-danger">*</span>
                    </label>
                    <textarea required name="short_description" class="form-control @error('short_description') is-invalid @enderror"
                        rows="2" placeholder="Enter short description">{{ old('short_description') }}</textarea>
                    @error('short_description')
                        <p class="text text-danger m-0">{{ $message }}</p>
                    @enderror
                </div>

                <div class="mt-3">
                    <label for="description">
                        {{__('Description')}}
                        <span class="text-danger">*</span>
                    </label>
                    <textarea name="description" id="editor">{{ old('description') }}</textarea>
                    @error('description')
                        <p class="text text-danger m-0">{{ $message }}</p>
                    @enderror
                </div>
            </div>
        </div>

        <!--######## General Information ##########-->
        <div class="card mb-4">
            <div class="card-body">
                <div class="d-flex gap-2 border-bottom pb-2">
                    <i class="fa-solid fa-user"></i>
                    <h5>
                        {{ __('Generale Information') }}
                    </h5>
                </div>
                <div class="row mt-3">
                    <div class="col-md-6 col-lg-4">
                        <label class="form-label">
                            {{ __('Select Category') }}
                            <span class="text-danger">*</span>
                        </label>
                        <select name="category" class="form-control select2"
                            style="width: 100%">
                            <option value="" selected disabled>
                                {{ __('Select Category') }}
                            </option>
                            @foreach ($categories as $category)
                                <option value="{{ $category->id }}" @if(old('category') == $category->id) selected @endif>{{ $category->name }}</option>
                            @endforeach
                        </select>
                        @error('category')
                            <p class="text text-danger m-0">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="col-md-6 col-lg-4 mt-3 mt-md-0">
                        <label class="form-label">
                            {{ __('Select Sub Categories') }}
                        </label>
                        <select name="sub_category[]" data-placeholder="Select Sub Category" class="form-control select2"
                            multiple style="width: 100%">
                            <option value="" disabled>{{ __('Select Sub Category') }}</option>
                        </select>
                        @error('sub_category')
                            <p class="text text-danger m-0">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="col-md-6 col-lg-4 mt-3 mt-md-0">
                        <x-select label="Select Brand" name="brand">
                            <option value="">
                                {{ __('Select Brand') }}
                            </option>
                            @foreach ($brands as $brand)
                                <option value="{{ $brand->id }}" @if(old('brand') == $brand->id) selected @endif>{{ $brand->name }}</option>
                            @endforeach
                        </x-select>
                    </div>

                    <div class="col-md-6 col-lg-4 mt-4">
                        <label class="form-label">{{ __('Select Color') }}</label>
                        <select name="color[]" data-placeholder="Select Color" class="form-control colorSelect" multiple
                            style="width: 100%">
                            <option value="">
                                {{ __('Select Color') }}
                            </option>
                            @php
                                $colorsById = [];
                            @endphp
                            @foreach ($colors as $color)
                                @php
                                    $colorsById[$color->id] = [
                                        'name' => $color->name,
                                        'color_code' => $color->color_code
                                    ];
                                @endphp
                                <option value="{{ $color->id }}" @if(in_array($color->id, old('color', []))) selected @endif>
                                    {{ $color->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-lg-4 col-md-6 mt-4">
                        <x-select label="Select Unit" name="unit" placeholder="Select Unit">
                            <option value="">
                                {{ __('Select Unit') }}
                            </option>
                            @foreach ($units as $unit)
                                <option value="{{ $unit->id }}" @if(old('unit') == $unit->id) selected @endif>{{ $unit->name }}</option>
                            @endforeach
                        </x-select>
                    </div>

                    <div class="col-md-6 col-lg-4 mt-4">
                        <label class="form-label">{{ __('Select Size') }}</label>
                        <select name="sizeIds[]" data-placeholder="Select Size" class="form-control sizeSelector"
                            multiple="true" style="width: 100%">
                            <option value="">
                                {{ __('Select Size') }}
                            </option>
                            @foreach ($sizes as $size)
                                <option value="{{ $size->id }}" data-size="{{ $size->name }}">
                                    {{ $size->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-6 col-lg-4 mt-4">
                        <label class="form-label d-flex align-items-center gap-2 justify-content-between">
                            <div class="d-flex align-items-center gap-2">
                                <span>
                                    {{ __('Product SKU') }}
                                    <span class="text-danger">*</span>
                                </span>
                                <span class="info" data-bs-toggle="tooltip" data-bs-placement="top"
                                    data-bs-title="{{__('Create a unique product code. This will be used generate barcode')}}">
                                    <i class="bi bi-info"></i>
                                </span>
                            </div>
                            <span class="text-primary cursor-pointer" onclick="generateCode()">
                                {{__('Generate Code')}}
                            </span>
                        </label>
                        <input type="text" id="barcode" name="code" placeholder="Ex: 134543" class="form-control"
                            value="{{ old('code') }}"
                            oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*?)\..*/g, '$1');" />
                        @error('code')
                            <p class="text text-danger m-0">{{ $message }}</p>
                        @enderror
                    </div>

                    <!--######## Size wise price table ##########-->
                    <div class="mt-4" id="sizeBox" style="display: none">
                        <p class="fw-bold mb-1">
                            {{ __('Size wise price') }}
                        </p>
                        <table class="table">
                            <thead>
                                <tr>
                                    <th>
                                        {{ __('Size') }}
                                    </th>
                                    <th>
                                        {{ __('Extra Price') }}
                                    </th>
                                </tr>
                            </thead>
                            <tbody id="selectedSizesTableBody"></tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!--######## Price Information ##########-->
        <div class="card mt-4 mb-4">
            <div class="card-body">
                <div class="d-flex gap-2 border-bottom pb-2">
                    <i class="fa-solid fa-user"></i>
                    <h5>
                        {{ __('Price Information') }}
                    </h5>
                </div>
                <div class="row mt-3">
                    <div class="col-lg-3 col-md-6">
                        <x-input type="text" name="buy_price" label="Buying Price" placeholder="Buying Price" required="true" onlyNumber="true" />
                    </div>

                    <div class="col-lg-3 col-md-6">
                        <x-input type="text" name="price" label="Selling Price" placeholder="Selling Price" required="true" onlyNumber="true" value="10" />
                    </div>

                    <div class="col-lg-3 col-md-6 mt-3 mt-md-0">
                        <x-input type="text" name="discount_price" label="Discount Price"
                            placeholder="Discount Price" onlyNumber="true" value="0" />
                    </div>

                    <div class="col-lg-3 col-md-6 mt-3 mt-lg-0">
                        <x-input type="text" name="quantity" label="Current Stock Quantity"
                            placeholder="Current Stock Quantity" onlyNumber="true" required="true" />
                    </div>

                    <div class="col-lg-3 col-md-6 mt-3 mt-lg-0">
                        <x-input type="text" onlyNumber="true" name="min_order_quantity"
                            label="Minimum Order Quantity" placeholder="Minimum Order Quantity" value="1"/>
                    </div>
                </div>

                <div class="row" id="attribute-prices-container">
                    <!--######## Size wise price table ##########-->
                    <div class="mt-4 border rounded p-0 position-relative overflow-hidden" id="size-prices-box" style="display: none">
                        <p class="fw-bold fs-5 p-2 bg-light">
                            {{ __('Size wise extra price') }}
                        </p>
                        <table class="table mb-0">
                            <thead>
                                <tr>
                                    <th>
                                        {{ __('Size') }}
                                    </th>
                                    <th>
                                        {{ __('Extra Price') }}
                                    </th>
                                    <th>
                                        {{ __('Action') }}
                                    </th>
                                </tr>
                            </thead>
                            <tbody id="size-prices-list">
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!--######## Thumbnail Information ##########-->
        <div class="row mb-3">
            <div class="col-md-5 col-xl-3">
                <div class="card card-body h-100">
                    <div class="mb-2">
                        <h5>
                            {{ __('Thumbnail') }}
                            <span class="text-primary">(Ratio 1:1 (500 x 500 px))</span>
                            <span class="text-danger">*</span>
                        </h5>
                        @error('thumbnail')
                            <p class="text-danger">{{ $message }}</p>
                        @enderror
                    </div>

                    <label for="thumbnail" class="additionThumbnail">
                        <img src="https://placehold.co/500x500/f1f5f9/png" id="preview" alt="" width="100%">
                    </label>
                    <input id="thumbnail" accept="image/*" type="file" name="thumbnail" class="d-none" onchange="previewFile(event, 'preview')">
                </div>
            </div>
            <div class="col-md-7 col-xl-9 mt-3 mt-md-0">
                <div class="card h-100">
                    <div class="card-body">
                        <div class="mb-2">
                            <h5>
                                {{ __('Additional Thumbnail') }}
                                <span class="text-primary">(Ratio 1:1 (500 x 500 px))</span>
                                <span class="text-danger">*</span>
                            </h5>
                            @error('additional_thumbnails')
                                <p class="text-danger">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="d-flex flex-wrap gap-3" id="additional_thumbnails">
                            <div id="additional_thumbnail_0" data-index="0">
                                <label for="additional_thumbnail_0_file" class="additionThumbnail">
                                    <img src="https://placehold.co/500x500/f1f5f9/png" id="preview_additional_thumbnail_0" alt=""
                                        width="100%" height="100%">
                                    <button onclick="removeAdditionalThumbnail(0)" id="remove_additional_thumbnail_0" type="button"
                                        class="delete btn btn-sm btn-outline-danger" style="display: none">
                                        <i class="fa fa-trash"></i>
                                    </button>
                                    <button id="toggle_additional_thumbnail_0_color_select" onclick="toggleAdditionalThumbnailColorSelect(0)"
                                        type="button" class="btn btn-sm btn-outline-primary"
                                        style="position: absolute; top: 10px; left: 10px; display: none">
                                        <i class="fas fa-palette"></i>
                                    </button>
                                    <div id="additional_thumbnail_0_color_select" class="d-none position-absolute bg-white"
                                        style="top: 40px; left: 10px;"></div>
                                </label>
                                <input id="additional_thumbnail_0_file" accept="image/*" type="file" class="d-none"
                                    onchange="previewAdditionalThumbnailFile(event, 0)">
                                <input id="additional_thumbnail_0_color_id" type="text" class="d-none">
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="d-flex gap-3 justify-content-end align-items-center mb-3">
            <button type="reset" class="btn btn-outline-secondary rounded py-2">
                {{ __('Reset') }}
            </button>
            <button type="submit" class="btn btn-primary rounded py-2 px-5">
                {{ __('Submit') }}
            </button>
        </div>
    </form>
@endsection

@push('scripts')
    <script>
        const colors = @json($colorsById);

        function formatState(state) {
            if (!state.id) {
                return state.text;
            }

            var $state = $(
                '<span class="d-flex align-items-center"> <span style="background-color:' + colors[state.element.value].color_code +
                ';width:20px;height:20px;display:inline-block; border-radius:5px;margin-right:5px;"></span>' + colors[state.element.value].name + '</span>'
            );
            return $state;
        };

        $(document).ready(function() {
            // Category can be set initially during page load or redirect to the same page after validation error occurs
            // So fetch sub categories on initial render
            const categoryElement = $('select[name="category"]');

            updateSubCategories(categoryElement);

            // Update sub categories when category is changed
            $('select[name="category"]').on('change', function() {
                updateSubCategories($(this));
            });

            $('#price').on('input', function() {
                var productPrice = $(this).val() ?? 0;
                var productDiscountPrice = $('#discount_price').val() ?? 0;
                var mainPrice = productDiscountPrice > 0 ? productDiscountPrice : productPrice;
                $('.mainProductPrice').text(mainPrice);
            });

            $('#discount_price').on('input', function() {
                var productPrice = $('#price').val() ?? 0;
                var productDiscountPrice = $(this).val() ?? 0;
                var mainPrice = productDiscountPrice > 0 ? productDiscountPrice : productPrice;
                $('.mainProductPrice').text(mainPrice);
            });

            $('.colorSelect').select2({
                templateResult: formatState
            });

            updateAdditionalThumbnailsColors();

            // You can do $('.colorSelect').on('change', updateAdditionalThumbnailsColors);
            // But updateAdditionalThumbnailsColors is not actually designed for handling event
            $('.colorSelect').on('change', function() {
                updateAdditionalThumbnailsColors();
            });

            $('.sizeSelector').select2();

            $('.sizeSelector').on('change', function() {
                // Get the selected options
                var selectedOptions = $(this).find(':selected');

                // Check if there are selected options
                if (selectedOptions.length > 0) {
                    $('#size-prices-box').show();
                } else {
                    $('#size-prices-box').hide();
                }

                var productPrice = $('#price').val() ?? 0;
                var productDiscountPrice = $('#discount_price').val() ?? 0;
                var mainPrice = productDiscountPrice > 0 ? productDiscountPrice : productPrice;

                selectedOptions.each(function() {
                    var sizeName = $(this).data('size');
                    var sizeId = $(this).val();

                    // Check if the row already exists
                    if (!$(`#size-${sizeId}`).length) {
                        $(`#size-prices-list`).append(`
                            <tr id="size-${sizeId}" style="display: table-row !important">
                                <td>
                                    <h4 class="mb-0 fs-6">${sizeName}</h4>
                                    <input type="hidden" name="size[${sizeId}][name]" value="${sizeName}">
                                    <input type="hidden" name="size[${sizeId}][id]" value="${sizeId}">
                                </td>
                                <td>
                                    <div class="d-flex align-items-center gap-2">
                                        <span class="fw-bolder mainProductPrice">${mainPrice}</span>
                                        <span class="bg-light px-2 py-1 rounded">
                                            <i class="fa-solid fa-plus"></i>
                                        </span>
                                        <input type="text" class="form-control extraPriceForm" name="size[${sizeId}][price]" value="0" style="width: 140px" oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/^(\d*\.\d{0,2}|\d*)$/, '$1');">
                                    </div>
                                </td>
                                <td>
                                    <button class="btn circleIcon btn-outline-danger btn-sm" type="button"
                                        onclick="deleteSizeRow(${sizeId})">
                                        <i class="fa-solid fa-times"></i>
                                    </button>
                                </td>
                            </tr>
                        `);
                    }
                });

                $(this).find(':not(:selected)').each(function() {
                    var sizeId = $(this).val();

                    // Remove the row from the table
                    $(`#size-${sizeId}`).remove();
                });

                setDefaultSize();
            });
        });

        function setDefaultSize() {
            const defaultSizePriceInputElem = $('#size-prices-list tr').first().find('.extraPriceForm');
            defaultSizePriceInputElem.val(0);
            defaultSizePriceInputElem.prop('disabled', true);
        }

        // remove size from price section
        function deleteSizeRow(id) {
            $('.sizeSelector option').each(function() {
                if ($(this).val() == id) {
                    $(this).prop('selected', false);
                }
            });

            $('.sizeSelector').trigger('change');
        }

        function updateSubCategories(categoryElement) {
            var categoryId = categoryElement.val();

            if (categoryId) {
                $.ajax({
                    url: '/api/sub-categories?category_id=' + categoryId,
                    type: "GET",
                    dataType: "json",
                    success: function(data) {
                        var subCategorySelect = $('select[name="sub_category[]"]');
                        subCategorySelect.empty();

                        $.each(data.data.sub_categories, function(key, value) {
                            subCategorySelect.append('<option value="' + value.id +
                                '">' + value.name + '</option>');
                        });
                        subCategorySelect.trigger('change');
                    },
                    error: function() {
                        alert('Error retrieving subcategories. Please try again.');
                    }
                });
            } else {
                $('select[name="subCategory[]"]').empty();
            }
        }

        function updateAdditionalThumbnailsColors() {
            const selectedColors = $('.colorSelect').val();

            const thumbnailElements = $('#additional_thumbnails').children();

            thumbnailElements.each(function() {
                const thumbnailIndex = $(this).data('index');
                updateAdditionalThumbnailColors(thumbnailIndex, selectedColors);
            });
        }

        function updateAdditionalThumbnailColors(thumbnailIndex, selectedColors = null) {
            if (!selectedColors) {
                selectedColors = $('.colorSelect').val();
            }

            const toggleThumbnailColorSelectElement = $(`#toggle_additional_thumbnail_${thumbnailIndex}_color_select`);
            const thumbnailColorSelectElement = $(`#additional_thumbnail_${thumbnailIndex}_color_select`);
            const thumbnailColorInputElem = $(`#additional_thumbnail_${thumbnailIndex}_color_id`);
            const currentThumbnailColor = thumbnailColorInputElem.val();
            let isValidSelection = false;

            if (selectedColors.length > 0) {
                let colorsListHtml = '';

                selectedColors.forEach(colorId => {
                    const colorName = colors[colorId].name;
                    const colorCode = colors[colorId].color_code;

                    if (currentThumbnailColor == colorId) {
                        isValidSelection = true;
                    }

                    colorsListHtml += `
                        <div class="p-1 d-flex align-items-center" onclick="setAdditionalThumbnailColor(${thumbnailIndex}, ${colorId})">
                            <span style="background-color: ${colorCode}; width: 16px; height: 16px; display: inline-block; border-radius: 2px; margin-right: 4px;"></span>
                            <span style="font-size: 10px">${colorName}</span>
                        </div>
                    `;
                });

                thumbnailColorSelectElement.html(colorsListHtml);
            } else {
                thumbnailColorSelectElement.html('<span class="p-2">No colors selected</span>');
            }

            if (isValidSelection) {
                toggleThumbnailColorSelectElement.html(`<div style="background-color: ${colors[currentThumbnailColor].color_code}; width:16px; height: 16px; border-radius: 4px;"></div>`);
            } else {
                thumbnailColorInputElem.val('');
                toggleThumbnailColorSelectElement.html('<i class="fas fa-palette"></i>');
            }
        }

        let thumbnailCount = 0;

        function previewAdditionalThumbnailFile(event, thumbnailIndex) {
            $(`#additional_thumbnail_${thumbnailIndex}_file`).attr('name', `additional_thumbnails[${thumbnailIndex}][file]`);
            $(`#additional_thumbnail_${thumbnailIndex}_color_id`).attr('name', `additional_thumbnails[${thumbnailIndex}][color_id]`);

            var reader = new FileReader();

            reader.onload = function() {
                var output = document.getElementById(`preview_additional_thumbnail_${thumbnailIndex}`);
                output.src = reader.result;
            };

            reader.readAsDataURL(event.target.files[0]);

            document.getElementById(`remove_additional_thumbnail_${thumbnailIndex}`).style.display = 'block';
            document.getElementById(`toggle_additional_thumbnail_${thumbnailIndex}_color_select`).style.display = 'block';

            // get current file
            var inputElement = event.target;
            var newOnchangeFunction = `previewFile(event, 'preview_additional_thumbnail_${thumbnailIndex}')`;
            // Set the new onchange attribute
            inputElement.setAttribute("onchange", newOnchangeFunction);

            // increment count
            thumbnailCount++;

            // Add the new box
            const newThumbnailBox = $('<div>', {
                id: `additional_thumbnail_${thumbnailCount}`,
            });

            newThumbnailBox.data('index', thumbnailCount);

            newThumbnailBox.html(`
                <label for="additional_thumbnail_${thumbnailCount}_file" class="additionThumbnail">
                    <img src="https://placehold.co/500x500/f1f5f9/png" id="preview_additional_thumbnail_${thumbnailCount}" alt=""
                        width="100%" height="100%">
                    <button onclick="removeAdditionalThumbnail(${thumbnailCount})" id="remove_additional_thumbnail_${thumbnailCount}" type="button"
                        class="delete btn btn-sm btn-outline-danger" style="display: none">
                        <i class="fa fa-trash"></i>
                    </button>
                    <button id="toggle_additional_thumbnail_${thumbnailCount}_color_select" onclick="toggleAdditionalThumbnailColorSelect(${thumbnailCount})"
                        type="button" class="btn btn-sm btn-outline-primary"
                        style="position: absolute; top: 10px; left: 10px; display: none">
                        <i class="fas fa-palette"></i>
                    </button>
                    <div id="additional_thumbnail_${thumbnailCount}_color_select" class="d-none position-absolute bg-white"
                        style="top: 40px; left: 10px;"></div>
                </label>
                <input id="additional_thumbnail_${thumbnailCount}_file" accept="image/*" type="file" class="d-none"
                    onchange="previewAdditionalThumbnailFile(event, ${thumbnailCount})">
                <input id="additional_thumbnail_${thumbnailCount}_color_id" type="text" class="d-none">
            `);

            $('#additional_thumbnails').append(newThumbnailBox);
            updateAdditionalThumbnailColors(thumbnailCount);
        }

        function removeAdditionalThumbnail(thumbnailIndex) {
            $(`#additional_thumbnail_${thumbnailIndex}`).remove();
        }

        function toggleAdditionalThumbnailColorSelect(thumbnailIndex) {
            $(`#additional_thumbnail_${thumbnailIndex}_color_select`).toggleClass('d-none');
        }

        function setAdditionalThumbnailColor(thumbnailIndex, colorId) {
            event.preventDefault();
            const thumbnailColorInputElem = $(`#additional_thumbnail_${thumbnailIndex}_color_id`);
            const currentThumbnailColor = thumbnailColorInputElem.val();

            if (currentThumbnailColor == colorId) {
                thumbnailColorInputElem.val('');
                $(`#toggle_additional_thumbnail_${thumbnailIndex}_color_select`).html('<i class="fas fa-palette"></i>');
            } else {
                thumbnailColorInputElem.val(colorId);
                $(`#toggle_additional_thumbnail_${thumbnailIndex}_color_select`).html(`<div style="background-color: ${colors[colorId].color_code}; width:16px; height: 16px; border-radius: 4px;"></div>`);
            }

            $(`#additional_thumbnail_${thumbnailIndex}_color_select`).addClass('d-none');
        }

        const generateCode = () => {
            const code = document.getElementById('barcode');
            code.value = Math.floor(Math.random() * 900000) + 100000;
        }
    </script>

    <script type="importmap">
        {
            "imports": {
                "ckeditor5": "{{ asset('assets/vendor/ckeditor5.js') }}",
                "ckeditor5/": "{{ asset('assets/vendor') }}/"
            }
        }
    </script>
    <script type="module">
        import {
            ClassicEditor,
            Autoformat,
            Bold,
            Italic,
            Underline,
            BlockQuote,
            Base64UploadAdapter,
            CloudServices,
            Essentials,
            FontColor,
            Heading,
            Image,
            ImageCaption,
            ImageResize,
            ImageStyle,
            ImageToolbar,
            ImageUpload,
            PictureEditing,
            Indent,
            IndentBlock,
            Link,
            List,
            MediaEmbed,
            Mention,
            Paragraph,
            PasteFromOffice,
            Table,
            TableColumnResize,
            TableToolbar,
            TextTransformation
        } from 'ckeditor5';

        ClassicEditor
            .create( document.querySelector( '#editor' ), {
                licenseKey: 'GPL',
                plugins: [
                    Autoformat,
                    BlockQuote,
                    Bold,
                    CloudServices,
                    Essentials,
                    FontColor,
                    Heading,
                    Image,
                    ImageCaption,
                    ImageResize,
                    ImageStyle,
                    ImageToolbar,
                    ImageUpload,
                    Base64UploadAdapter,
                    Indent,
                    IndentBlock,
                    Italic,
                    Link,
                    List,
                    MediaEmbed,
                    Mention,
                    Paragraph,
                    PasteFromOffice,
                    PictureEditing,
                    Table,
                    TableColumnResize,
                    TableToolbar,
                    TextTransformation,
                    Underline,
                ],
                toolbar: [
                    'undo',
                    'redo',
                    '|',
                    'heading',
                    '|',
                    'bold',
                    'italic',
                    'underline',
                    '|',
                    'fontColor',
                    '|',
                    'link',
                    'uploadImage',
                    'insertTable',
                    'blockQuote',
                    'mediaEmbed',
                    '|',
                    'bulletedList',
                    'numberedList',
                    '|',
                    'outdent',
                    'indent'
                ],
                heading: {
                    options: [
                        {
                            model: 'paragraph',
                            title: 'Paragraph',
                            class: 'ck-heading_paragraph'
                        },
                        {
                            model: 'heading1',
                            view: 'h1',
                            title: 'Heading 1',
                            class: 'ck-heading_heading1'
                        },
                        {
                            model: 'heading2',
                            view: 'h2',
                            title: 'Heading 2',
                            class: 'ck-heading_heading2'
                        },
                        {
                            model: 'heading3',
                            view: 'h3',
                            title: 'Heading 3',
                            class: 'ck-heading_heading3'
                        },
                        {
                            model: 'heading4',
                            view: 'h4',
                            title: 'Heading 4',
                            class: 'ck-heading_heading4'
                        }
                    ]
                },
                image: {
                    resizeOptions: [
                        {
                            name: 'resizeImage:original',
                            label: 'Default image width',
                            value: null
                        },
                        {
                            name: 'resizeImage:50',
                            label: '50% page width',
                            value: '50'
                        },
                        {
                            name: 'resizeImage:75',
                            label: '75% page width',
                            value: '75'
                        }
                    ],
                    toolbar: [
                        'imageTextAlternative',
                        'toggleImageCaption',
                        '|',
                        'imageStyle:inline',
                        'imageStyle:wrapText',
                        'imageStyle:breakText',
                        '|',
                        'resizeImage'
                    ]
                },
                link: {
                    addTargetToExternalLinks: true,
                    defaultProtocol: 'https://'
                },
                table: {
                    contentToolbar: [ 'tableColumn', 'tableRow', 'mergeTableCells' ]
                },
            } )
            .then( editor => {
                window.editor = editor;
            } )
            .catch( error => {
                console.error( error );
            } );
    </script>
@endpush

@extends('layouts.app')

@section('content')
    <div class="page-title">
        <div class="d-flex gap-2 align-items-center">
            <i class="fa-solid fa-shop"></i> {{ __('Edit Product') }}
        </div>
    </div>
    <form action="{{ route('admin.product.update', $product->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        <div class="card mt-3 mb-4">
            <div class="card-body">
                <div class="">
                    <x-input label="Product Name" name="name" type="text" placeholder="Product Name"
                        required="true" value="{{ $product->name }}" />
                </div>

                <div class="mt-3">
                    <label for="short-description">
                        {{ __('Short Description') }}
                        <span class="text-danger">*</span>
                    </label>
                    <textarea name="short_description" class="form-control" rows="2" placeholder="Short Description">{{ old('short_description') ?? $product->short_description }}</textarea>
                </div>

                <div class="mt-3">
                    <label for="description">
                        {{ __('Description') }}
                        <span class="text-danger">*</span>
                    </label>
                    <textarea name="description" id="editor">{{ old('description') ?? $product->description }}</textarea>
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
                            <option value="" disabled>
                                {{ __('Select Category') }}
                            </option>
                            @foreach ($categories as $category)
                                <option value="{{ $category->id }}"
                                    {{ in_array($category->id, $product->categories?->pluck('id')->toArray()) ? 'selected' : '' }}>
                                    {{ $category->name }}
                                </option>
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
                        <select name="sub_category[]" class="form-control select2" multiple style="width: 100%" data-placeholder="Select Sub Category">
                            @foreach ($subCategories as $subCategory)
                                <option value="{{ $subCategory->id }}"
                                    {{ in_array($subCategory->id, $product->subcategories?->pluck('id')->toArray()) ? 'selected' : '' }}>
                                    {{ $subCategory->name }}
                                </option>
                            @endforeach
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
                                <option value="{{ $brand->id }}"
                                    {{ $brand->id == $product->brand_id ? 'selected' : '' }}>
                                    {{ $brand->name }}
                                </option>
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
                                        'color_code' => $color->color_code,
                                    ];
                                @endphp
                                <option value="{{ $color->id }}" @if (in_array($color->id, $product->colors?->pluck('id')->toArray())) selected @endif>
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
                                <option value="{{ $unit->id }}"
                                    {{ $unit->id == $product->unit_id ? 'selected' : '' }}>
                                    {{ $unit->name }}
                                </option>
                            @endforeach
                        </x-select>
                    </div>

                    <div class="col-md-6 col-lg-4 mt-4">
                        <label class="form-label">{{ __('Select Size') }}</label>
                        <select name="sizeIds[]" data-placeholder="Select Size" class="form-control sizeSelector" multiple
                            style="width: 100%">
                            <option value="">
                                {{ __('Select Size') }}
                            </option>
                            @foreach ($sizes as $size)
                                <option value="{{ $size->id }}" data-size="{{ $size->name }}"
                                    {{ in_array($size->id, $product->sizes?->pluck('id')->toArray()) ? 'selected' : '' }}>
                                    {{ $size->name }}
                                </option>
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
                                {{ __('Generate Code') }}
                            </span>
                        </label>
                        <input type="text" id="barcode" name="code" placeholder="Ex: 134543" class="form-control"
                            value="{{ $product->code }}"
                            oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*?)\..*/g, '$1');" />
                        @error('code')
                            <p class="text text-danger m-0">{{ $message }}</p>
                        @enderror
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
                        <x-input type="text" name="buy_price" label="Buying Price" placeholder="Buying Price"
                            required="true" onlyNumber="true" :value="$product->buy_price" />
                    </div>

                    <div class="col-lg-3 col-md-6">
                        <x-input type="text" name="price" label="Selling Price" placeholder="Selling Price"
                            required="true" onlyNumber="true" :value="$product->price" />
                    </div>

                    <div class="col-lg-3 col-md-6 mt-3 mt-md-0">
                        <x-input type="text" name="discount_price" label="Discount Price"
                            placeholder="Discount Price" onlyNumber="true" :value="$product->discount_price" />
                    </div>

                    <div class="col-lg-3 col-md-6 mt-3 mt-lg-0">
                        <x-input type="text" name="quantity" label="Current Stock Quantity"
                            placeholder="Current Stock Quantity" onlyNumber="true" required="true" :value="$product->quantity" />
                    </div>

                    <div class="col-lg-3 col-md-6 mt-3">
                        <x-input type="text" onlyNumber="true" name="min_order_quantity"
                            label="Minimum Order Quantity" placeholder="Minimum Order Quantity" :value="$product->min_order_quantity" />
                    </div>
                </div>

                <div class="row" id="attribute-prices-container">
                    <!--######## Size wise price table ##########-->
                    <div class="mt-4 border rounded p-0 position-relative overflow-hidden" id="size-prices-box" @if ($product->sizes->isEmpty()) style="display: none" @endif>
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
                            @php
                                $productPrice = $product->discount_price > 0 ? $product->discount_price : $product->price;
                            @endphp
                            <tbody id="size-prices-list">
                                @foreach ($product->sizes as $size)
                                    <tr id="size-{{ $size->id }}" style="display: table-row !important">
                                        <td>
                                            <h4 class="mb-0 fs-6">{{ $size->name }}</h4>
                                            <input type="hidden" name="size[{{ $size->id }}][name]"
                                                value="{{ $size->name }}">
                                            <input type="hidden" name="size[{{ $size->id }}][id]"
                                                value="{{ $size->id }}">
                                        </td>
                                        <td>
                                            <div class="d-flex align-items-center gap-2">
                                                <span class="fw-bolder mainProductPrice">
                                                    {{ $productPrice }}
                                                </span>
                                                <span class="bg-light px-2 py-1 rounded">
                                                    <i class="fa-solid fa-plus"></i>
                                                </span>
                                                <input type="text" class="form-control extraPriceForm"
                                                    name="size[{{ $size->id }}][price]"
                                                    value="{{ $size->pivot->price }}" style="width: 140px" oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*?)\..*/g, '$1');"
                                                    @if ($loop->first) disabled @endif
                                                >
                                            </div>
                                        </td>
                                        <td>
                                            <button class="btn circleIcon btn-outline-danger btn-sm" type="button"
                                                onclick="deleteSizeRow({{ $size->id }})">
                                                <i class="fa-solid fa-times"></i>
                                            </button>
                                        </td>
                                    </tr>
                                @endforeach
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
                            <span class="text-primary">(Ratio 1:1 (500 x 500 px))</span> *
                        </h5>
                        @error('thumbnail')
                            <p class="text-danger">{{ $message }}</p>
                        @enderror
                    </div>

                    <label for="thumbnail" class="additionThumbnail">
                        <img src="{{ $product->thumbnail ?? asset('defualt/upload.png') }}" id="preview" alt=""
                            width="100%">
                    </label>
                    <input id="thumbnail" accept="image/*" type="file" name="thumbnail" class="d-none"
                        onchange="previewFile(event, 'preview')">
                </div>
            </div>

            <div class="col-md-7 col-xl-9 mt-3 mt-md-0">
                <div class="card h-100">
                    <div class="card-body">
                        <div class="mb-2">
                            <h5>
                                {{ __('Additional Thumbnail') }}
                                <span class="text-primary">(Ratio 1:1 (500 x 500 px))</span> *
                            </h5>
                            @error('additional_thumbnails')
                                <p class="text-danger">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="d-flex flex-wrap gap-3" id="additional_thumbnails">
                            <!-- previous additional thumbnail -->
                            @foreach ($product->medias as $media)
                                @php
                                    $source = asset('defualt/upload.png');
                                    if (Storage::exists($media->src)) {
                                        $source = Storage::url($media->src);
                                    }
                                @endphp

                                <div id="previous_thumbnail_{{ $loop->index }}" data-type="previous"
                                    data-index="{{ $loop->index }}">
                                    <label for="previous_thumbnail_{{ $loop->index }}_file" class="additionThumbnail">
                                        <img src="{{ $source }}" id="preview_previous_thumbnail_{{ $loop->index }}"
                                            alt="thumbnail" width="100%" height="100%">
                                        <a href="{{ route('admin.product.remove.thumbnail', ['product' => $product->id, 'media' => $media->id]) }}"
                                            class="delete btn btn-sm btn-outline-danger">
                                            <i class="fa fa-trash"></i>
                                        </a>
                                        <button id="toggle_previous_thumbnail_{{ $loop->index }}_color_select"
                                            onclick="togglePreviousThumbnailColorSelect({{ $loop->index }})"
                                            type="button" class="btn btn-sm btn-outline-primary"
                                            style="position: absolute; top: 10px; left: 10px; display: block">
                                            <i class="fas fa-palette"></i>
                                        </button>
                                        <div id="previous_thumbnail_{{ $loop->index }}_color_select"
                                            class="d-none position-absolute bg-white" style="top: 40px; left: 10px;"></div>
                                    </label>
                                    <input type="hidden" name="previous_thumbnails[{{ $loop->index }}][id]"
                                        value="{{ $media->id }}">
                                    <input id="previous_thumbnail_{{ $loop->index }}_file" accept="image/*" type="file"
                                        name="previous_thumbnails[{{ $loop->index }}][file]" class="d-none"
                                        onchange="previewFile(event, 'preview_previous_thumbnail_{{ $loop->index }}')" />
                                    <input id="previous_thumbnail_{{ $loop->index }}_color_id" type="text"
                                        name="previous_thumbnails[{{ $loop->index }}][color_id]"
                                        value="{{ $media->pivot->color_id }}" class="d-none">
                                </div>
                            @endforeach

                            <!-- New additional thumbnail -->
                            <div id="additional_thumbnail_0" data-type="additional" data-index="0">
                                <label for="additional_thumbnail_0_file" class="additionThumbnail">
                                    <img src="{{ asset('defualt/upload.png') }}" id="preview_additional_thumbnail_0" alt=""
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
                {{ __('Update') }}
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
                '<span class="d-flex align-items-center"> <span style="background-color:' + colors[state.element.value]
                .color_code +
                ';width:20px;height:20px;display:inline-block; border-radius:5px;margin-right:5px;"></span>' + colors[
                    state.element.value].name + '</span>'
            );
            return $state;
        };

        $(document).ready(function() {
            // Update sub categories when category is changed
            $('select[name="category"]').on('change', function() {
                var categoryId = $(this).val();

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

        function updateAdditionalThumbnailsColors() {
            const selectedColors = $('.colorSelect').val();

            const thumbnailElements = $('#additional_thumbnails').children();

            thumbnailElements.each(function() {
                const thumbnailType = $(this).data('type');
                const thumbnailIndex = $(this).data('index');
                updateAdditionalThumbnailColors(thumbnailType, thumbnailIndex, selectedColors);
            });
        }

        function updateAdditionalThumbnailColors(thumbnailType, thumbnailIndex, selectedColors = null) {
            if (!selectedColors) {
                selectedColors = $('.colorSelect').val();
            }

            const toggleThumbnailColorSelectElement = $(`#toggle_${thumbnailType}_thumbnail_${thumbnailIndex}_color_select`);
            const thumbnailColorSelectElement = $(`#${thumbnailType}_thumbnail_${thumbnailIndex}_color_select`);
            const thumbnailColorInputElem = $(`#${thumbnailType}_thumbnail_${thumbnailIndex}_color_id`);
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
                        <div class="p-1 d-flex align-items-center" onclick="setAdditionalThumbnailColor('${thumbnailType}', ${thumbnailIndex}, ${colorId})">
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
                toggleThumbnailColorSelectElement.html(
                    `<div style="background-color: ${colors[currentThumbnailColor].color_code}; width:16px; height: 16px; border-radius: 4px;"></div>`
                    );
            } else {
                thumbnailColorInputElem.val('');
                toggleThumbnailColorSelectElement.html('<i class="fas fa-palette"></i>');
            }
        }

        let thumbnailCount = 0;

        function previewAdditionalThumbnailFile(event, thumbnailIndex) {
            $(`#additional_thumbnail_${thumbnailIndex}_file`).attr('name',
            `additional_thumbnails[${thumbnailIndex}][file]`);
            $(`#additional_thumbnail_${thumbnailIndex}_color_id`).attr('name',
                `additional_thumbnails[${thumbnailIndex}][color_id]`);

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
                    <img src="{{ asset('defualt/upload.png') }}" id="preview_additional_thumbnail_${thumbnailCount}" alt=""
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

        function togglePreviousThumbnailColorSelect(thumbnailIndex) {
            $(`#previous_thumbnail_${thumbnailIndex}_color_select`).toggleClass('d-none');
        }

        function toggleAdditionalThumbnailColorSelect(thumbnailIndex) {
            $(`#additional_thumbnail_${thumbnailIndex}_color_select`).toggleClass('d-none');
        }

        function setAdditionalThumbnailColor(thumbnailType, thumbnailIndex, colorId) {
            event.preventDefault();
            const thumbnailColorInputElem = $(`#${thumbnailType}_thumbnail_${thumbnailIndex}_color_id`);
            const currentThumbnailColor = thumbnailColorInputElem.val();

            if (currentThumbnailColor == colorId) {
                thumbnailColorInputElem.val('');
                $(`#toggle_${thumbnailType}_thumbnail_${thumbnailIndex}_color_select`).html(
                    '<i class="fas fa-palette"></i>');
            } else {
                thumbnailColorInputElem.val(colorId);
                $(`#toggle_${thumbnailType}_thumbnail_${thumbnailIndex}_color_select`).html(
                    `<div style="background-color: ${colors[colorId].color_code}; width:16px; height: 16px; border-radius: 4px;"></div>`
                    );
            }

            $(`#${thumbnailType}_thumbnail_${thumbnailIndex}_color_select`).addClass('d-none');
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

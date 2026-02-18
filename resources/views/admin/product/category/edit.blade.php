@extends('admin.index')
@section('admin')

@if(session('success'))
    <div id="successAlert" class="alert alert-success">
        {{ session('success') }}
    </div>

    <script>
        setTimeout(function() {
            $('#successAlert').fadeOut('fast');
        }, 3000); // 3000 milliseconds = 3 seconds
    </script>
@endif


<style>
    .nice-select .list
    {
        overflow : auto;
        height :200px;
    }
    
    .content-body {
        padding-bottom: 100px;
    }
    
</style>

<div class="profile-tab">
    <div class="custom-tab-1">
        <ul class="nav nav-tabs">
            <li class="nav-item">
                <a href="#profile-settings" data-bs-toggle="tab" class="nav-link active show">EDIT PRODUCT</a>
            </li>
        </ul>
        <div class="tab-content">
            <div id="profile-settings" class="tab-pane fade active show">
                <div class="pt-3">
                    <div class="settings-form">
                        <form method="POST" action="{{ route('admin.product.update') }}" enctype="multipart/form-data">
                            @csrf
                        
                            <input type="hidden" name="product_id" value="{{ $product->id }}">
                            <div class="row">
                                <div class="mb-3 col-md-6">
                                    <label class="form-label">Category</label>
                                    <select class="default-select form-control wide" id="category" name="category_id">
                                        <option data-display="Select">Please select</option>
                                        @foreach($categories as $category)
                                            <option value="{{ $category->id }}" {{ $category->id == $product->category_id ? 'selected' : '' }}>{{ $category->name }}</option>
                                        @endforeach
                                    </select>
                                    @error('category_id')
                                        <div class="text-danger">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="mb-3 col-md-6">
                                    <label class="form-label">SubCategory</label>
                                    <select class="form-control wide" id="subcategory" name="subcategory">
                                        <option value="" data-display="Select">Please select</option>
                                        @foreach($subcategories as $subcategory)
                                            <option value="{{ $subcategory->id }}" {{ $subcategory->id == $product->subcategory ? 'selected' : '' }}>{{ $subcategory->name }}</option>
                                        @endforeach
                                    </select>
                                    @error('subcategory')
                                        <div class="text-danger">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        
                            <div class="row">
                                <div class="mb-3 col-md-6">
                                    <label class="form-label">Product Name</label>
                                    <input type="text" name="product_name" class="form-control" value="{{ old('product_name', $product->product_name) }}" placeholder="">
                                    @error('product_name')
                                        <div class="text-danger">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="mb-3 col-md-6">
                                    <label class="form-label">Thumbnail Image</label>
                                    <input type="file" name="file1" class="form-control image_input" id="file1" />
                                    <div id="imagePreview" class="mt-2">
                                        @if($product->product_img)
                                            <img src="{{ url('public/product_images/'.$product->product_img) }}" class="img-thumbnail" width="80" />
                                        @endif
                                    </div>
                                    @error('file1')
                                        <div class="text-danger">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            
                            
                            <div class="row">
                                <div class="mb-3 col-md-6">
                                    <label class="form-label">Discount (%)</label>
                                    <input type="text" name="discount" class="form-control" placeholder="Ex: 10" value="{{ old('discount', $product->discount) }}">
                                    @error('discount')
                                        <div class="text-danger">{{ $message }}</div>
                                    @enderror
                                </div>
                                
                                <div class="mb-3 col-md-6">
                                    <label class="form-label">GST (%)</label>
                                    <input type="text" name="gst" class="form-control" placeholder="Ex: 18" value="{{ old('gst', $product->gst) }}">
                                    @error('gst')
                                        <div class="text-danger">{{ $message }}</div>
                                    @enderror
                                </div>
                             </div> 
                        
                            <!--<div class="row">
                                <div class="mb-3 col-md-3">
                                    <label class="form-label">Actual Price</label>
                                    <input type="text" name="actual_price" class="form-control" value="{{ old('actual_price', $product->orginal_rate) }}" placeholder="Ex: 26500">
                                    @error('actual_price')
                                        <div class="text-danger">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="mb-3 col-md-3">
                                    <label class="form-label">Discount (%)</label>
                                    <input type="text" name="discount" class="form-control" value="{{ old('discount', $product->discount) }}" placeholder="Ex: 10">
                                    @error('discount')
                                        <div class="text-danger">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="mb-3 col-md-3">
                                    <label class="form-label">Offer Price</label>
                                    <input type="text" name="offer_price" class="form-control" value="{{ old('offer_price', $product->offer_price) }}" readonly>
                                    @error('offer_price')
                                        <div class="text-danger">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="mb-3 col-md-3">
                                    <label class="form-label">GST (%)</label>
                                    <input type="text" name="gst" class="form-control" value="{{ old('gst', $product->gst) }}" >
                                    @error('gst')
                                        <div class="text-danger">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>-->
                            
                            
                            <div class="row">
                                <div class="mb-3 col-md-12">
                                    <label class="form-label">Description</label>
                                    <textarea name="description" class="form-control" id="description" required>{{ old('description', $product->description) }}</textarea>
                                    @error('description')
                                        <div class="text-danger">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            
                            <br>
                            
                            <input type="checkbox" id="best_sellers" name="best_sellers" value="1" {{ old('best_sellers', $product->best_sellers) == 1 ? 'checked' : '' }}>
                            <label for="best_sellers"> Best Sellers</label><br>
                            <input type="checkbox" id="new_arrival" name="new_arrival" value="1" {{ old('new_arrival', $product->new_arrival) == 1 ? 'checked' : '' }}>
                            <label for="new_arrival"> New Arrival</label><br>
                            <input type="checkbox" id="trending_tshirt" name="trending_tshirt" value="1" {{ old('trending_tshirt', $product->trending_tshirt) == 1 ? 'checked' : '' }}>
                            <label for="trending_tshirt"> Trending t-shirt</label><br>
                            <input type="checkbox" id="trending_this_week" name="trending_this_week" value="1" {{ old('trending_this_week', $product->trending_this_week) == 1 ? 'checked' : '' }}>
                            <label for="trending_this_week"> Trending this week</label><br><br>
                        
                        <div class="mb-3 col-md-3">
                            <label class="form-label">Is Color</label>
                            <div>
                                <input type="radio" id="iscolor_yes" name="is_color" value="1" 
                                    {{ old('is_color', (string) $product->is_color) === '1' ? 'checked' : '' }} disabled>
                                <label for="iscolor_yes">Yes</label>
                            </div>
                            <div>
                                <input type="radio" id="iscolor_no" name="is_color" value="0" 
                                    {{ old('is_color', (string) $product->is_color) === '0' ? 'checked' : '' }} disabled>
                                <label for="iscolor_no">No</label>
                            </div>
                        </div>

                        
                        @if($product->is_color == '0')
                            <div class="row">
                                
                                <div class="mb-3 col-md-6">
                                    <label class="form-label">Gallery Images (Exactly 4)</label>
                                    <input type="file" name="file2[]" class="form-control image_input" id="file2" multiple />
                                    <div id="imagePreviews">
                                    </div>
                                    <div id="imagePreviewsss" class="d-flex justify-content-evenly mt-4">
                                        @php $galleryImages = App\Models\Upload::where('product_id', $product->id)->get(); @endphp
                                        @foreach($galleryImages as $image)
                                            <div class="image-container position-relative mb-3">
                                                <img src="{{ url('public/product_images/'.$image->name) }}" class="img-thumbnail" width="80" />
                                                <a href="#" class="badge badge-danger delete-image position-absolute rounded-circle" style="top: -5px; right: -5px; width: 25px;height: 25px;line-height: 25px;padding: 0px; background: #e30c0c; color: #fff !important;" data-id="{{ $image->id }}">X</a>
                                            </div>
                                        @endforeach
                                    </div>
                                    @error('file2')
                                        <div class="text-danger">{{ $message }}</div>
                                    @enderror
                                    @error('file2.*')
                                        <div class="text-danger">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        @endif    
                            
                            <style>
                                .hidden { display: none; }
                            </style>
                            
                            <input type="hidden" name="is_color" value="{{ $product->is_color }}">
                            
                            <div id="dynamicTable2">
                                <h4 class="text-success">Attribute List</h4>
                                <div class="col-12 text-center" id="dynamicTable">
                                    @php
                                        $varients = App\Models\ProductDetail::where('product_id', $product->id)->get();
                                    @endphp
                                    @if($varients->isNotEmpty())
                                        @foreach($varients as $key => $varient)
                                        <div class="row dynamicrow mb-3">
                                            <div class="col-md-2">
                                                <select class="default-select form-control bookconditions" aria-label="Default select example" name="addmore[{{$key}}][sizecondition]">
                                                    <option selected>Select Size</option>
                                                    @php $condition_types = App\Models\Size::get(); @endphp
                                                    @foreach($condition_types as $condition_type)
                                                    <option value="{{$condition_type->id}}" {{$condition_type->id == $varient->size ? 'selected' : ''}}>{{$condition_type->name}}</option>
                                                    @endforeach
                                                </select>
                                            </div>
                                            @if($product->is_color == '1')
                                            <div class="col-md-2">
                                                <select class="default-select form-control colorconditions" aria-label="Default select example" name="addmore[{{$key}}][colorcondition]">
                                                    <option selected>Select Color</option>
                                                    @php $colors = App\Models\Color::get(); @endphp
                                                    @foreach($colors as $color)
                                                    <option value="{{$color->id}}" {{$color->id == $varient->color ? 'selected' : ''}}>{{$color->color}}</option>
                                                    @endforeach
                                                </select>
                                            </div>
                                            @endif
                                            <div class="col-md-2">
                                                <input type="text" name="addmore[{{$key}}][actual_price]" value="{{$varient->price}}" placeholder="Price" class="form-control inputdecimal" />
                                            </div>
                                            <div class="col-md-2">
                                                <input type="text" name="addmore[{{$key}}][quantity]" value="{{$varient->quantity}}" placeholder="Quantity" class="form-control" />
                                            </div>
                                            @if($product->is_color == '1')
                                            <div class="col-md-3">
                                                <input type="file" name="addmore[{{$key}}][images][]" class="form-control" multiple>
                                                <input type="hidden" name="addmore[{{$key}}][existing_images]" value="{{ json_encode($varient->images) }}">
                                            </div>
                                            @endif
                                            @if($key == 0)
                                            <div class="col-md-1"><a href="javascript:void(0)" name="add2" id="add2" title="Add More"><i class="btn btn-success mdi mdi-plus"></i></a></div>
                                            @else
                                            <div class="col-md-1"><a href="javascript:void(0)" class="remove-tr" title="Remove"><i class="btn btn-danger mdi mdi-close"></i></a></div>
                                            @endif
                                        </div>
                                        <!-- Display Existing Images -->
                                        @php
                                            $images = json_decode($varient->images, true);
                                        @endphp
                                        
                                        @if(is_array($images) && !empty($images))
                                            <div class="row mt-2" style="padding: 20px;">
                                                @foreach($images as $image)
                                                    <div class="col-md-2">
                                                        <div class="image-wrapper" style="position: relative;">
                                                            <img src="{{ asset('public/product_images/'.$image) }}" alt="Product Image" class="img-fluid">
                                                            <a href="javascript:void(0)" class="btn btn-danger remove-image" data-image="{{$image}}" style="position: absolute; top: 10px; right: 10px;">Delete</a>
                                                        </div>
                                                    </div>
                                                @endforeach
                                            </div>
                                        @endif
                                        @endforeach
                                    @endif
                                </div>
                            </div>

                            
                        
                            <br>
                            
                        
                            <button class="btn btn-primary" type="submit">Update Product</button>
                        </form>

                    </div>
                </div>
            </div>
            <br><br><br>
        </div>
    </div>
</div>


<script>
    document.addEventListener('DOMContentLoaded', function() {
        document.querySelectorAll('.remove-image').forEach(function(button) {
            button.addEventListener('click', function() {
                var image = this.getAttribute('data-image');
                var key = this.getAttribute('data-key');
                
                // Remove image from the DOM
                this.closest('.col-md-2').remove();
                
                // Update the hidden input to remove the image
                var existingImagesInput = document.querySelector(`input[name="addmore[${key}][existing_images]"]`);
                if (existingImagesInput) {
                    var existingImages = JSON.parse(existingImagesInput.value);
                    existingImages = existingImages.filter(img => img !== image);
                    existingImagesInput.value = JSON.stringify(existingImages);
                }
            });
        });
    });
</script>



<script>
$(document).on('click', '.remove-image', function() {
    var imageName = $(this).data('image');
    var $imageWrapper = $(this).closest('.image-wrapper');

    if (confirm('Are you sure you want to delete this image?')) {
        $.ajax({
            url: '{{ route("image.delete") }}',  // Route to handle the deletion
            type: 'POST',
            data: {
                _token: '{{ csrf_token() }}',  // CSRF token for security
                image: imageName,               // Image name to be deleted
                product_id: '{{ $product->id }}' // Pass the product ID
            },
            success: function(response) {
                if (response.success) {
                    $imageWrapper.remove(); // Remove the image from the DOM
                } else {
                    alert('Failed to delete image. Please try again.');
                }
            }
        });
    }
});
</script>


<script>
$(document).ready(function() {
    function toggleColorOption() {
        if ($('#iscolor_yes').is(':checked')) {
            $('.colorconditions').closest('.col-md-3').show();
        } else {
            $('.colorconditions').closest('.col-md-3').hide();
        }
    }

    // Initial state based on the selected radio button
    toggleColorOption();

    // Event listener for radio button change
    $('input[name="is_color"]').change(function() {
        toggleColorOption();
    });

    var i = "{{ count($varients) }}";
    $("#add2").click(function(){
        ++i;
        var colorField = $('#iscolor_yes').is(':checked') ? 
            '<div class="col-md-2">\
                <select class="default-select form-control wide colorconditions'+i+'" name="addmore['+i+'][colorcondition]">\
                    <option value="">Select Color</option>\
                </select>\
            </div>\
            <div class="col-md-3">\
                <input type="file" name="addmore['+i+'][images][]" class="form-control" multiple>\
            </div>' 
            : '';

        $("#dynamicTable2").append('<div class="row dynamicrow mb-3">\
        <div class="col-md-2">\
            <select class="default-select form-control wide bookconditions'+i+'" name="addmore['+i+'][sizecondition]">\
                <option value="">Select Size</option>\
            </select>\
        </div>' + colorField + '\
        <div class="col-md-2"><input type="text" name="addmore['+i+'][actual_price]" placeholder="Price" class="form-control inputnum" /></div>\
        <div class="col-md-2"><input type="text" name="addmore['+i+'][quantity]" placeholder="Quantity" class="form-control inputnum" /></div>\
        <div class="col-md-1" style="text-align: center;"><a href="javascript:void(0)" class="remove-tr" title="Remove"><i class="btn btn-danger mdi mdi-close"></i></a></div>\
        </div>');

        $.ajax({
            url: '{{route("size.condition.all")}}',
            dataType: 'JSON',
            type: 'GET',
            success: function(resp){
                var select = $('.bookconditions'+i).empty();
                select.append('<option value="">Select Size</option>');
                $.each(resp.condition_types, function(index, item) {
                    select.append('<option value="'+ item.id +'">'+ item.name +'</option>');
                });
            }
        });

        if ($('#iscolor_yes').is(':checked')) {
            $.ajax({
                url: '{{route("color.condition.all")}}',
                dataType: 'JSON',
                type: 'GET',
                success: function(resp){
                    var select = $('.colorconditions'+i).empty();
                    select.append('<option value="">Select Color</option>');
                    $.each(resp.color_condition, function(index, item) {
                        select.append('<option value="'+ item.id +'">'+ item.color +'</option>');
                    });
                }
            });
        }
    });

    $(document).on('click', '.remove-tr', function(){  
        $(this).parents('.dynamicrow').remove();
    });
});
</script>


@endsection


<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
<script src="https://cdn.ckeditor.com/4.16.2/standard/ckeditor.js"></script>

<script>
    $(document).ready(function() {
        CKEDITOR.replace('description');
    });
</script>

<script type="text/javascript">
$(document).ready(function(){
    $('#category').change(function(){
        var category_id = $(this).val();
        if(category_id){
            $.ajax({
                type:"GET",
                url:"{{ route('get-subcategories', ['id' => ':category_id']) }}".replace(':category_id', category_id),
                success: function(data) {
                    console.log(data);
                    $('select[name="subcategory"]').empty();
                    $('select[name="subcategory"]').append('<option value="">Please select</option>');
                    $.each(data, function(key, value) {
                        $('select[name="subcategory"]').append('<option value="' + key + '">' + value + '</option>');
                    });
                },
                error: function(xhr, status, error) {
                    console.error("AJAX error:", status, error);
                }
            });
        } else {
            $("#subcategory").empty();
        }
    });
});

</script>


<script>
    $(document).ready(function() {
        $(".image_input").change(function() {
            var input = this;
            if (input.id === 'file1') {
                readURL(input, $('#imagePreview'));
            } else if (input.id === 'file2') {
                readURL(input, $('#imagePreviews'));
            }
        });

        function readURL(input, previewContainer) {
            if (input.files && input.files.length > 0) {
                var totalFiles = input.files.length;

                previewContainer.empty();

                if (totalFiles > 4) {
                    alert("You can only select up to 4 images.");
                    input.value = ''; 
                } else {
                    for (var i = 0; i < totalFiles; i++) {
                        if (input.files[i]) {
                            var reader = new FileReader();

                            reader.onload = function(e) {
                                previewContainer.append('<img src="' + e.target.result + '" class="img-thumbnail" width="80"/>');
                            }

                            reader.readAsDataURL(input.files[i]);
                        }
                    }
                }
            }
        }
    });
</script>



<script>
    $(document).ready(function() {
        function calculateOfferPrice() {
            var originalPrice = parseFloat($("[name='actual_price']").val());
            var discountPercentage = parseFloat($("[name='discount']").val());

            var discountedPrice = originalPrice - (originalPrice * (discountPercentage / 100));

            $("[name='offer_price']").val(discountedPrice.toFixed(2));
        }

        $("[name='discount']").on("input", function() {
            calculateOfferPrice();
        });
    });
</script>






<script>
    $(document).ready(function() {
    $('.delete-image').on('click', function() {
        var imageId = $(this).data('id');
        var imageContainer = $(this).closest('.image-container');

        $.ajax({
            type: "POST", // Change the request type to POST
            url: "{{ route('admin.product.image.delete') }}",
            data: {
                id: imageId,
                _token: '{{ csrf_token() }}' // Include the CSRF token in the request data
            },
            success: function(response) {
                // If deletion is successful, remove the image container from the DOM
                imageContainer.remove();
                alert('Image deleted successfully.');
                location.reload();
            },
            error: function(xhr, status, error) {
                console.error("AJAX error:", status, error);
                alert('Error deleting image.');
            }
        });
    });
});
</script>


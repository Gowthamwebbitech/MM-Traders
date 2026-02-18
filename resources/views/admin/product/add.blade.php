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


<div id="uploadimageModal" class="modal" role="dialog">
<div class="modal-dialog cropimg">
<div class="modal-content">
<div class="modal-body">
    <a href="Javascript:void" class="btn-cropclose" onclick="modalclose();"><img src="https://icones.pro/wp-content/uploads/2022/05/icone-fermer-et-x-rouge.png" width="25px"></a>

<div class="row">
<div class="col-md-12 text-center">
<div id="image_demo" style="width:100%;"></div>
</div>
<input type="hidden" id="idval">
<div class="col-md-12 text-center mb-1">
<button type="button" class="btn btn-success crop_image">Upload</button>
</div>
</div>
</div>
</div>
</div>
</div>


<div class="profile-tab">
    <div class="custom-tab-1">
        <ul class="nav nav-tabs">
            <li class="nav-item"><a href="#profile-settings" data-bs-toggle="tab" class="nav-link active show">ADD PRODUCT</a>
            </li>
        </ul>
        <div class="tab-content">
            <div id="profile-settings" class="tab-pane fade active show">
                <div class="pt-3">
                    <div class="settings-form">
                            <form method="POST" action="{{ route('admin.product.store') }}" enctype="multipart/form-data">
                                @csrf
                            
                                <div class="row">
                                    <div class="mb-3 col-md-6">
                                        <label class="form-label">Category</label>
                                        <select class="default-select  form-control wide" id="category" name="category_id">
                                            <option data-display="Select">Please select</option>
                                            @php $categories = App\Models\ProductCategory::get(); @endphp
                                            @foreach($categories as $category)
                                            <option value="{{ $category->id }}">{{ $category->name }}</option>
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
                                        </select>
                                        @error('subcategory')
                                            <div class="text-danger">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                            
                                <div class="row">
                                    <div class="mb-3 col-md-6">
                                        <label class="form-label">Product Name</label>
                                        <input type="text" name="product_name" class="form-control" placeholder="Ex: Tripr Buy Maroon Half Sleeve T-Shirt Online" value="{{ old('product_name') }}">
                                        @error('product_name')
                                            <div class="text-danger">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    
                                    <div class="mb-3 col-md-6">
                                        <label class="form-label">Thumbnail Image</label>
                                        <input type="file" name="file1" class="form-control image_input" id="file1" />
                                        <div id="imagePreview"></div>
                                        @error('file1')
                                            <div class="text-danger">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div> 
                                
                                <div class="row">
                                    <div class="mb-3 col-md-6">
                                        <label class="form-label">Discount (%)</label>
                                        <input type="text" name="discount" class="form-control" placeholder="Ex: 10" value="{{ old('discount') }}">
                                        @error('discount')
                                            <div class="text-danger">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    
                                    <!--<div class="mb-3 col-md-6">-->
                                    <!--    <label class="form-label">GST (%)</label>-->
                                    <!--    <input type="text" name="gst" class="form-control" placeholder="Ex: 18" value="{{ old('gst') }}">-->
                                    <!--    @error('gst')-->
                                    <!--        <div class="text-danger">{{ $message }}</div>-->
                                    <!--    @enderror-->
                                    <!--</div>-->
                                 </div> 
                                 
                                 
                                 
                                
                                <!--<div class="mb-3 col-md-6">
                                    <label class="form-label">Quantity</label>
                                    <input type="text" name="quantity" class="form-control" placeholder="Ex: 2" value="{{ old('quantity') }}">
                                    @error('quantity')
                                        <div class="text-danger">{{ $message }}</div>
                                    @enderror
                                </div>-->
                                
                                
                            
                                <!--<div class="row">
                                    <div class="mb-3 col-md-3">
                                        <label class="form-label">Actual Price</label>
                                        <input type="text" name="actual_price" class="form-control" placeholder="Ex: 26500" value="{{ old('actual_price') }}">
                                        @error('actual_price')
                                            <div class="text-danger">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="mb-3 col-md-3">
                                        <label class="form-label">Discount (%)</label>
                                        <input type="text" name="discount" class="form-control" placeholder="Ex: 10" value="{{ old('discount') }}">
                                        @error('discount')
                                            <div class="text-danger">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="mb-3 col-md-3">
                                        <label class="form-label">Offer Price</label>
                                        <input type="text" name="offer_price" class="form-control" readonly value="{{ old('offer_price') }}">
                                        @error('offer_price')
                                            <div class="text-danger">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="mb-3 col-md-3">
                                        <label class="form-label">GST (%)</label>
                                        <input type="text" name="gst" class="form-control" value="{{ old('gst') }}">
                                        @error('gst')
                                            <div class="text-danger">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>-->
                                
                                <div class="row">
                                    <div class="mb-3 col-md-12">
                                        <label class="form-label">Description</label>
                                        <textarea name="description" class="form-control" id="description">{{ old('description') }}</textarea>
                                        @error('description')
                                            <div class="text-danger">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                                <br>
                                
                                <input type="checkbox" id="best_sellers" name="best_sellers" value="1" {{ old('best_sellers') ? 'checked' : '' }}>
                                <label for="best_sellers"> Best Sellers</label><br>
                                <input type="checkbox" id="new_arrival" name="new_arrival" value="1" {{ old('new_arrival') ? 'checked' : '' }}>
                                <label for="new_arrival"> New Arrival</label><br>
                                <input type="checkbox" id="trending_tshirt" name="trending_tshirt" value="1" {{ old('trending_tshirt') ? 'checked' : '' }}>
                                <label for="on_sale"> Trending t-shirt</label><br>
                                <input type="checkbox" id="trending_this_week" name="trending_this_week" value="1" {{ old('trending_this_week') ? 'checked' : '' }}>
                                <label for="featured"> Trending this week</label><br><br>
                                

                            
                                
                                <br>
                                
                                <style>
                                    .hidden { display: none; }
                                </style>
                                
                           
                                

                                       <div class="mb-3 col-md-3">
                                    <!-- <label class="form-label">Is Color</label> -->
                                    <div>
                    <input type="radio" hidden="hidden" id="iscolor_yes" name="is_color" value="1" {{ old('is_color') == '1' ? 'checked' : '' }}>
                                   
                                    </div>
                                    <div>
                  <input type="radio" hidden="hidden" id="iscolor_no" name="is_color" value="0" {{ old('is_color') != '1' ? 'checked' : '' }}>
                                       
                                    </div>
                                </div>

                                
                                <div class="row" id="gallerySection">
                                    <div class="mb-3 col-md-6">
                                        <label class="form-label">Gallery Images (Maximum 4)</label>
                                        <input type="file" name="file2[]" class="form-control image_input" id="file2" multiple />
                                        <div id="imagePreviews"></div>
                                        @error('file2')
                                            <div class="text-danger">{{ $message }}</div>
                                        @enderror
                                        @error('file2.*')
                                            <div class="text-danger">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                                <br>
                            
                                <div id="dynamicTable" class="hidden">
                                  <!--   <h4 class="text-success">Attribute List</h4> -->
                                    <div class="col-12 text-center">
                                        <div class="row mb-3">
                                            <div class="col-md-2">
                                                <select class="default-select form-control wide bookconditions" hidden="hidden" aria-label="Default select example" name="addmore1[0][sizecondition]">
                                                    <option value="1"></option>
                                                 
                                                </select>
                                            </div>
                                            <div class="col-md-2">
                                                <select class="default-select form-control wide colorcondition" hidden="hidden"  aria-label="Default select example" name="addmore1[0][colorcondition]">
                                                    <option value="1"></option>
                                                 
                                                </select>
                                            </div>
                                            <div class="col-md-3">
                                                <input type="file" name="addmore1[0][images][]" class="form-control" multiple>
                                            </div>
                                            <div class="col-md-2">
                                                <input type="text" name="addmore1[0][actual_price]" placeholder="Price" class="form-control" />
                                            </div>
                                            <div class="col-md-2">
                                                <input type="text" name="addmore1[0][quantity]" placeholder="Quantity" class="form-control inputdecimal" />
                                            </div>
                                         <!--    <div class="col-md-1">
                                                <a href="javascript::void(0)" name="add" id="add" title="Add More"><i class="btn btn-success mdi mdi-plus"></i></a>
                                            </div> -->
                                        </div>
                                    </div>
                                </div>
                            
                                <div id="dynamicTable2">
                                    <h4 class="text-success">Attribute List</h4>
                                    <div class="col-12 text-center">
                                        <div class="row mb-3">
                                
                                                <select class="default-select form-control wide bookconditions" hidden="hidden" aria-label="Default select example" name="addmore[0][sizecondition]">
                                                    <option value="1"></option>
                                                </select>
                                      
                                            <div class="col-md-3">
                                                <input type="text" name="addmore[0][actual_price]" placeholder="Price" class="form-control" required />
                                            </div>
                                            <div class="col-md-3">
                                                <input type="text" name="addmore[0][quantity]" placeholder="Quantity" class="form-control inputdecimal" required />
                                            </div>
                                          <!--   <div class="col-md-2">
                                                <a href="javascript::void(0)" name="add2" id="add2" title="Add More"><i class="btn btn-success mdi mdi-plus"></i></a>
                                            </div> -->
                                        </div>
                                    </div>
                                </div>
                                
                                
                                
                                
                                <button class="btn btn-primary" type="submit">Add Product</button>
                            </form>

                    </div>
                </div>
            </div> <br><br><br>
        </div>
    </div>

</div>


<script>
$(document).ready(function() {
    function toggleSections() {
        if ($('#iscolor_yes').is(':checked')) {
            $('#dynamicTable').removeClass('hidden');
            $('#gallerySection').addClass('hidden');
            $('#dynamicTable2').addClass('hidden');
        } else {
            $('#dynamicTable').addClass('hidden');
            $('#gallerySection').removeClass('hidden');
            $('#dynamicTable2').removeClass('hidden');
        }
    }

    // Initial state based on default radio button selection
    toggleSections();

    // Event listener for radio button change
    $('input[name="is_color"]').change(function() {
        toggleSections();
    });
});
</script>


<script type="text/javascript">
    var i = 0;
    $("#add").click(function(){
        // alert("hi");
        ++i;
        $("#dynamicTable").append('<div class="row dynamicrow mb-3">\
        <div class="col-md-2">\
            <select class="default-select hidden="hidden"  form-control wide bookconditions'+i+'" name="addmore1['+i+'][sizecondition]">\
                <option value="1">Select Size</option>\
            </select>\
        </div>\
        <div class="col-md-2">\
            <select class="default-select  form-control wide colorcondition'+i+'" name="addmore1['+i+'][colorcondition]">\
                <option value="">Select Color</option>\
            </select>\
        </div>\
        <div class="col-md-3">\
            <input type="file" name="addmore1['+i+'][images][]" class="form-control" multiple>\
        </div>\
        <div class="col-md-2"><input type="text" name="addmore1['+i+'][actual_price]" placeholder="Price" class="form-control inputnum" /></div>\
        <div class="col-md-2"><input type="text" name="addmore1['+i+'][quantity]" placeholder="Quantity" class="form-control inputnum" /></div>\
        <div class="col-md-1" style="text-align: center;"><a href="javascript::void(0)" class="remove-tr" title="Remove"><i class="btn btn-danger mdi mdi-close"></i></a></div>\
        </div>');
        $.ajax({
            url: '{{route("size.condition.all")}}',
            dataType:'JSON',
            type: 'GET',
            success: function(resp){
                console.log(resp);
                var select = $('.bookconditions'+i).empty();
                select.append( '<option value="">Select Size</option>' ); 
                $.each(resp.condition_types, function(index, item) {
                    select.append('<option value="'+ item.id + '">'+item.name+'</option>' ); 
                });
            }
        });
        $.ajax({
            url: '{{route("color.condition.all")}}',
            dataType:'JSON',
            type: 'GET',
            success: function(resp){
                console.log(resp);
                var select = $('.colorcondition'+i).empty();
                select.append( '<option value="">Select Color</option>' ); 
                $.each(resp.color_condition, function(index, item) {
                    select.append('<option value="'+ item.id + '">'+item.color+'</option>' ); 
                });
            }
        });
    });
    $(document).on('click', '.remove-tr', function(){  
        $(this).parents('.dynamicrow').remove();
    });
    
</script>


<script type="text/javascript">
    var i = 0;
    $("#add2").click(function(){
        ++i;
        $("#dynamicTable2").append('<div class="row dynamicrow mb-3">\
        <div class="col-md-3"><input type="text" name="addmore['+i+'][actual_price]" placeholder="Price" class="form-control inputnum" /></div>\
        <div class="col-md-3"><input type="text" name="addmore['+i+'][quantity]" placeholder="Quantity" class="form-control inputnum" /></div>\
        <div class="col-md-2" style="text-align: center;"><a href="javascript::void(0)" class="remove-tr" title="Remove"><i class="btn btn-danger mdi mdi-close"></i></a></div>\
        </div>');
        $.ajax({
            url: '{{route("size.condition.all")}}',
            dataType:'JSON',
            type: 'GET',
            success: function(resp){
                console.log(resp);
                var select = $('.bookconditions'+i).empty();
                select.append( '<option value="">Select Size</option>' ); 
                $.each(resp.condition_types, function(index, item) {
                    select.append('<option value="'+ item.id + '">'+item.name+'</option>' ); 
                });
            }
        });
    });
    $(document).on('click', '.remove-tr', function(){  
        $(this).parents('.dynamicrow').remove();
    });
    
</script>




@endsection


<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
<script src="https://cdn.ckeditor.com/4.16.2/full/ckeditor.js"></script>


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

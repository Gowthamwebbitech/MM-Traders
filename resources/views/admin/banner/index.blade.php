@extends('admin.index')
@section('admin')

<link href="vendor/sweetalert2/dist/sweetalert2.min.css" rel="stylesheet">

<style>
     thead th{
         font-family: 'Open Sans', sans-serif !important; 
    }
</style>





<div class="card-header">
    <h4 class="card-title">All Banner Image</h4>
<button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#bannerModal">
  Add Banner Image
</button>

</div>

<!-- Modal -->
<div class="modal fade" id="bannerModal" tabindex="-1" aria-labelledby="bannerModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="bannerModalLabel">Add Banner Image</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <form id="bannerForm" enctype="multipart/form-data">
          <div class="mb-3">
            <label for="image" class="form-label">Banner Image</label>
            <input type="file" class="form-control" id="image" name="image">
          </div>
          <div class="mb-3">
            <label for="banner_link" class="form-label">Banner Link</label>
            <input type="text" class="form-control" id="banner_link" name="banner_link">
          </div>
          @csrf
        </form>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
        <button type="button" class="btn btn-primary" id="savebanner">Save</button>
      </div>
    </div>
  </div>
</div>

@if(session('danger'))
    <div id="successAlert" class="alert alert-danger">
        {{ session('danger') }}
    </div>

    <script>
        setTimeout(function() {
            $('#successAlert').fadeOut('fast');
        }, 3000); // 3000 milliseconds = 3 seconds
    </script>
@endif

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

<div class="card-body">
    <div class="table-responsive">
        <table id="example4" class="display" style="min-width: 845px">
            <thead>
                <tr>
                    <th>S.No</th>
                    <th>Image</th>
                    <th>Banner Link</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                @foreach($banner_images as $key => $item)
                <tr>
                    <td>{{ $key+1 }}</td>
                    
                    <td>
                        @if ($item->image)
                            <img src="{{ asset('/public/banner_images/'.$item->image) }}" alt="Banner Image" class="mt-2" style="max-width: 200px;">
                        @else
                            <p>No image uploaded</p>
                        @endif
                    </td>
                    
                    <td>{{ $item->banner_link }}</td>
                    
                    <td>
						<div class="d-flex">
							<a href="{{ route('banner_images.delete',$item->id) }}" class="btn btn-danger shadow btn-xs sharp"><i class="fa fa-trash"></i></a>
						</div>
					</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>




<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<script>
  $(document).ready(function() {
    function savebanner() {
      var formData = new FormData($('#bannerForm')[0]); 

      $.ajax({
        url: '{{ route("banner.add") }}',
        type: 'POST',
        data: formData,
        processData: false, 
        contentType: false, 
        success: function(response) {
          console.log(response);
          $('#bannerModal').modal('hide');
        //   alert(response.message); 
          window.location.reload();
        },
        error: function(xhr, status, error) {
          console.error(xhr.responseText);
        }
      });
    }

    $('#savebanner').click(function() {
      savebanner();
    });
  });
</script>




<script src="vendor/sweetalert2/dist/sweetalert2.min.js"></script>
<script src="js/plugins-init/sweetalert.init.js"></script>



<script src="https://cdn.jsdelivr.net/npm/sweetalert2@10"></script>
<script>
$(document).ready(function() {
  $('a.btn-danger').click(function(event) {
    event.preventDefault(); // Prevent the default action of the link
    
    var deleteUrl = $(this).attr('href'); // Get the URL to delete
    
    Swal.fire({
      title: 'Are you sure?',
      text: "It will be permanently deleted!",
      icon: 'warning',
      showCancelButton: true,
      confirmButtonColor: '#3085d6',
      cancelButtonColor: '#d33',
      confirmButtonText: 'Yes, delete it!'
    }).then((result) => {
      if (result.isConfirmed) {
        // If the user confirms, proceed with the deletion
        window.location.href = deleteUrl; // Redirect to the delete URL
      } else {
        // If the user cancels, show a message
        /*Swal.fire(
          'Cancelled',
          'Your file is safe :)',
          'error'
        );*/
      }
    });
  });
});
</script>


@endsection
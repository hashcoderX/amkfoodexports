@extends('admin.layoutx.app')

@section('content')

@include('admin.layoutx.navbar')

<!-- partial -->
<div class="container-fluid page-body-wrapper">
    <!-- partial:partials/_settings-panel.html -->

    <!-- partial -->
    <!-- partial:partials/_sidebar.html -->


    @include('admin.layoutx.sidenavbar')

    <!-- partial -->
    <div class="main-panel">
        <div class="content-wrapper">
            <div class="row">
                <div class="col-md-12 grid-margin stretch-card">
                    <div class="card">
                        <div class="card-body">
                            <form class="forms-sample" method="POST" action="/addmenuitem" enctype="multipart/form-data">
                                @csrf
                                <div class="form-group">
                                    <label for="exampleInputUsername1">Food Name</label>
                                    <input type="text" class="form-control" id="foodname" name="foodname" placeholder="Food Name" required>
                                </div>
                                <div class="form-group">
                                    <label for="exampleInputUsername1">Category</label>
                                    <select  class="form-control" id="category_name" name="category_name" required>
                                       @foreach($categories as $category)
                                       <option value="{{ $category->category }}">{{ $category->category }}</option>
                                       @endforeach
                                    </select>
                                </div>
                                <div class="form-group">
                                    <label for="exampleInputUsername1">Thumb Image</label>
                                    <input type="file" class="form-control" id="thumb_image" name="thumb_image" required>
                                </div>

                                <div class="form-group">
                                    <label for="exampleInputUsername1">Price</label>
                                    <input type="number" class="form-control" id="price" name="price" placeholder="650.00" required>
                                </div>

                                <div class="form-group">
                                    <label for="exampleInputUsername1">Description</label>
                                    <textarea name="mytextarea" id="mytextarea" cols="30" rows="10"></textarea>
                                </div>
                                
                                <button type="submit" class="btn btn-primary me-2">Add Food</button>
                                <a href="/dashbord" class="btn btn-light">Cancel</a>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- content-wrapper ends -->

        <!-- Modal -->

    </div>
</div>
@include('admin.layoutx.footer')

<script src = "https://code.jquery.com/jquery-3.3.1.min.js"></script>
<script src="https://cdn.tiny.cloud/1/no-api-key/tinymce/5/tinymce.min.js" referrerpolicy="origin"></script>

<script>
    tinymce.init({
      selector: "#mytextarea"
    });
  </script>   
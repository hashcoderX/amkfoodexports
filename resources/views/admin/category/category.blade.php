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
                            <form class="forms-sample" method="POST" action="/addcategory" enctype="multipart/form-data">
                                @csrf
                                <div class="form-group">
                                    <label for="exampleInputUsername1">Category</label>
                                    <input type="text" class="form-control" id="category_name" name="category_name" placeholder="Category">
                                </div>
                                <div class="form-group">
                                    <label for="exampleInputUsername1">Icon File</label>
                                    <input type="file" class="form-control" id="icon_file" name="icon_file">
                                </div>
                                
                                <button type="submit" class="btn btn-primary me-2">Add Category</button>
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
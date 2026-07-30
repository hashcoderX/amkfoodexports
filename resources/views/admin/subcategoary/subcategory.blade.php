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
                            <form class="forms-sample" method="POST" action="/addsubcategory" enctype="multipart/form-data">
                                @csrf
                                <div class="form-group">
                                    <label for="exampleInputUsername1">Category</label>
                                    <select class="form-control" name="category" id="category">
                                        @foreach($categorys as $category)
                                        <option>{{ $category->category }}</option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="form-group">
                                    <label for="exampleInputUsername1">Sub Category</label>
                                    <input type="text" class="form-control" id="subcategory_name" name="subcategory_name" placeholder="Category">
                                </div>

                                <div class="form-group">
                                    <label for="exampleInputUsername1">Background Image</label>
                                    <input type="file" class="form-control" id="bkground" name="bkground">
                                </div>


                                <button type="submit" class="btn btn-primary me-2">Subcategoary Add</button>
                                <a href="/dashbord" class="btn btn-light">Cancel</a>
                            </form>
                        </div>
                    </div>
                </div>


            </div>
        </div>
        <!-- content-wrapper ends -->

        <!-- Modal -->


        @include('admin.layoutx.footer')
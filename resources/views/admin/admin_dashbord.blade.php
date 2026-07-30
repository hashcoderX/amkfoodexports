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
                <div class="col-md-6 grid-margin stretch-card">
                    <div class="card">
                        <div class="card-body">
                            <h4 class="card-title">Category</h4>
                            <a href="/category" class="btn btn-success me-2">Add Category</a>
                            <a href="/categoryList" class="btn btn-primary me-2">List Category</a>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 grid-margin stretch-card">
                    <div class="card">

                        <div class="card-body">
                            <h4 class="card-title">Add Product</h4>
                            <a href="/addnewproduct" class="btn btn-success me-2">Add Products</a>
                            <a href="/listproduct" class="btn btn-success me-2">List View</a>
                        </div>
                    </div>
                </div>

            </div>




        </div>
        <!-- content-wrapper ends -->

        @include('admin.layoutx.footer')
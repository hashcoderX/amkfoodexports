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
                            <form class="forms-sample" method="POST" action="/saveproduct" enctype="multipart/form-data">
                                @csrf
                                <div class="form-group">
                                    <label for="exampleInputUsername1">Code</label>
                                    <input type="text" class="form-control" id="code" name="code" placeholder="Code">
                                </div>
                                <div class="form-group">
                                    <label for="exampleInputUsername1">Category</label>
                                    <!-- <input type="text" class="form-control" id="category_name" name="category_name" placeholder="Category"> -->
                                    <select name="category" id="category" class="form-control">
                                        @foreach($categorys as $category)
                                        <option>{{ $category->category }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="form-group">
                                    <label for="exampleInputUsername1">Packing</label>
                                    <input type="text" class="form-control" id="packing" name="packing" placeholder="Packing">
                                </div>
                                <div class="form-group">
                                    <label for="exampleInputUsername1">Net Wt./Vol </label>
                                    <input type="text" class="form-control" id="netwt" name="netwt" placeholder="Net Wt./Vol">
                                </div>
                                <div class="form-group">
                                    <label for="exampleInputUsername1">Description</label>
                                    <input type="text" class="form-control" id="description" name="description" placeholder="Description">
                                </div>
                                <div class="form-group">
                                    <label for="exampleInputUsername1">Contents Per Carton</label>
                                    <input type="text" class="form-control" id="content_per_carton" name="content_per_carton" placeholder="Content Per Carton">
                                </div>
                                <div class="form-group">
                                    <label for="exampleInputUsername1">Carton Dimensions</label>
                                    <input type="text" class="form-control" id="carton_dimensions" name="carton_dimensions" placeholder="Carton Dimensions">
                                </div>
                                <div class="form-group">
                                    <label for="exampleInputUsername1">Net Wt.Per Carton in Kg</label>
                                    <input type="text" class="form-control" id="netwt_per_carton" name="netwt_per_carton" placeholder="Net Wt.Per Carton in Kg">
                                </div>
                                <div class="form-group">
                                    <label for="exampleInputUsername1">Gross Wt. Per Carton in Kg</label>
                                    <input type="text" class="form-control" id="gross_wt_carton" name="gross_wt_carton" placeholder="Gross Wt. Per Carton in Kg">
                                </div>
                                
                                
                                <button type="submit" class="btn btn-primary me-2">Add Product</button>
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
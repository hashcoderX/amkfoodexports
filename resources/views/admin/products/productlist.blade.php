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
            <div class="card">
                <div class="card-body">
                    <div class="row">
                        <table class="table table-responsive">
                            <tr>
                                <td>Code</td>
                                <td>Category</td>
                                <td style="width: 50px;">Description</td>
                                <td>Packing</td>
                                <td>Net Wt./Vol</td>
                                <td>Content P Carton</td>
                                <td>Action</td>

                            </tr>

                            @foreach ($products as $product)
                            <tr>
                                <td>{{ $product->code }}</td>
                                <td>{{ $product->category }}</td>
                                <td>{{ $product->description }}</td>
                                <td>{{ $product->packing }}</td>
                                <td>{{ $product->netwt }}</td>
                                <td>{{ $product->content_per_carton }}</td>
                                <td><button id="{{ $product->id }}" onclick="deleteproduct(this.id)" class="btn btn-danger">Delete</button></td>

                            </tr>
                            @endforeach
                        </table>

                    </div>


                    <a href="/dashbord" class="btn btn-primary">Cancel</a>
                </div>
            </div>
        </div>

    </div>
</div>

<!-- Modal -->
<div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Item Details</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form class="forms-sample" method="POST" action="/updateitemdetails" enctype="multipart/form-data">
                    @csrf
                    <div class="form-group" style="display: none;">
                        <label for="exampleInputUsername1">Id</label>
                        <input type="text" class="form-control" id="fdid" name="fdid" required>
                    </div>
                    <div class="form-group">
                        <label for="exampleInputUsername1">Food Name</label>
                        <input type="text" class="form-control" id="foodname" name="foodname" placeholder="Food Name" required>
                    </div>
                    <div class="form-group">
                        <label for="exampleInputUsername1">Category</label>

                    </div>


                    <div class="form-group">
                        <label for="exampleInputUsername1">Price</label>
                        <input type="number" class="form-control" id="price" name="price" placeholder="650.00" required>
                    </div>

                    <div class="form-group">
                        <label for="exampleInputUsername1">Description</label>
                        <textarea name="mytextarea" id="mytextarea" cols="30" rows="10"></textarea>
                    </div>

                    <button type="submit" class="btn btn-success me-2">Update</button>
                    <a href="/dashbord" class="btn btn-light">Cancel</a>
                </form>
            </div>
        </div>
    </div>
</div>
@include('admin.layoutx.footer')

<script>
    function deleteproduct(productid) {
        $.ajax({
            url: "/deleteProduct",
            method: "GET",
            data: {
                id: productid,
            },
            success: function(data) {

                location.reload();

            }
        });
    }
</script>


<script src="https://code.jquery.com/jquery-3.3.1.min.js"></script>
<!-- <script src="https://cdn.tiny.cloud/1/no-api-key/tinymce/5/tinymce.min.js" referrerpolicy="origin"></script> -->
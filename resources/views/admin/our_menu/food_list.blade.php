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
                                    <td>Name</td>
                                    <td>Thumb Image</td>
                                    <td>Price</td>
                                    <td>Category</td>
                                    <td>Action</td>
                                    <td>Is Special?</td>

                                </tr>

                                @foreach ($menu_items as $menu_item)
                                    <tr>
                                        <td>{{ $menu_item->id }}</td>
                                        <td>{{ $menu_item->fd_name }}</td>
                                        <td><img class="cat-icon" src="{{ asset('thumb_image/' . $menu_item->image) }}"
                                                alt=""></td>
                                        <td>{{ $menu_item->price }}</td>
                                        <td>{{ $menu_item->category }}</td>
                                        <td><a class="btn btn-success" id="{{ $menu_item->id }}"
                                                onclick="getItemDetails(this.id)" data-bs-toggle="modal"
                                                data-bs-target="#exampleModal">Edit</a>

                                            @if ($menu_item->status == 'active')
                                                <a class="btn btn-danger" id="{{ $menu_item->id }}"
                                                    onclick="deleteItem(this.id)">Deactivate</a>
                                            @else
                                                <a class="btn btn-warning" id="{{ $menu_item->id }}"
                                                    onclick="activeItem(this.id)">Activate</a>
                                            @endif


                                        </td>
                                        <td>

                                            @if ($menu_item->isspecial == 'no')
                                                <a class="btn btn-success" id="{{ $menu_item->id }}"
                                                    onclick="markSpecial(this.id)">Mark Special</a>
                                            @else
                                                <a class="btn btn-danger" id="{{ $menu_item->id }}"
                                                    onclick="removeSpecial(this.id)">Remove Spacial</a>
                                            @endif
                                        </td>

                                    </tr>
                                @endforeach
                            </table>

                        </div>
                        <div style="margin-top: 5%;">
                            <span> {{ $menu_items->links() }} </span>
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
                            <input type="text" class="form-control" id="foodname" name="foodname"
                                placeholder="Food Name" required>
                        </div>
                        <div class="form-group">
                            <label for="exampleInputUsername1">Category</label>
                            <select class="form-control" id="category_name" name="category_name" required>
                                @foreach ($categories as $category)
                                    <option value="{{ $category->category }}">{{ $category->category }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="form-group">
                            {{-- <label for="exampleInputUsername1">Thumb Image</label> --}}
                            <img class="cat-icon" id="thumb_img" src="" alt="">
                            <input type="file" class="form-control" id="thumb_image" name="thumb_image">
                        </div>

                        <div class="form-group">
                            <label for="exampleInputUsername1">Price</label>
                            <input type="number" class="form-control" id="price" name="price" placeholder="650.00"
                                required>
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
        function getItemDetails(id) {
            $.ajax({
                url: "/getItemDetails",
                method: "GET",
                data: {
                    id: id,
                },
                success: function(data) {

                    // console.log(data.data.fd_name);
                    // var optionsAsString = "";
                    var baseurl = location.protocol + "//" + location.hostname + (location.port && ":" +
                        location.port) + "/";
                    var imageUrl = baseurl + "thumb_image/" + data.data.image;

                    document.getElementById("fdid").value = data.data.id;
                    document.getElementById("foodname").value = data.data.fd_name;
                    document.getElementById("category_name").value = data.data.category;

                    var foodImg = document.getElementById("thumb_img");
                    foodImg.src = imageUrl;
                    document.getElementById("price").value = data.data.price;
                    document.getElementById("foodname").value = data.data.fd_name;

                    var description = data.data.description;

                    // tinymce.getInstanceById('mytextarea').setContent(description);
                    tinyMCE.get('mytextarea').setContent(description);
                }
            });
        }

        function deleteItem(id) {
            $.ajax({
                url: "/deleteMenuItem",
                method: "GET",
                data: {
                    id: id,
                },
                success: function(data) {

                    location.reload();

                }
            });
        }

        function activeItem(id) {
            $.ajax({
                url: "/activeMenuItem",
                method: "GET",
                data: {
                    id: id,
                },
                success: function(data) {

                    location.reload();

                }
            });
        }

        function markSpecial(id) {
            $.ajax({
                url: "/markSpecial",
                method: "GET",
                data: {
                    id: id,
                },
                success: function(data) {

                    location.reload();

                }
            });
        }

        function removeSpecial(id) {
            $.ajax({
                url: "/removeSpecial",
                method: "GET",
                data: {
                    id: id,
                },
                success: function(data) {

                    location.reload();

                }
            });
        }
    </script>

    <script src="https://code.jquery.com/jquery-3.3.1.min.js"></script>
    <script src="https://cdn.tiny.cloud/1/no-api-key/tinymce/5/tinymce.min.js" referrerpolicy="origin"></script>

    <script>
        tinymce.init({
            selector: "#mytextarea"
        });
    </script>

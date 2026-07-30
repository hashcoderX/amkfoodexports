@extends('admin.layoutx.app')

@section('content')

@include('admin.layoutx.navbar')


<style>
    #subcatcontainer>button {
        background-color: green;
        color: white;
        border: none;
        border-radius: 5px;
        padding: 5px 10px 5px 10px;
        margin: 5px;
    }

    .w-5 {
        display: none;
    }
</style>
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

                        <form method="POST" action="/updateDetails" enctype="multipart/form-data" class="forms-sample">
                            @csrf
                            <div class="form-group" style="display: none;">
                                <label for="exampleInputUsername1">Shop ID</label>
                                <input type="text" class="form-control" id="shopid" name="shopid" value="{{ $vendorDetails->id }}">
                            </div>
                            <div class="form-group">
                                <label for="exampleInputUsername1">Shop No</label>
                                <input type="text" class="form-control" id="shopno" name="shopno" placeholder="Shop No" value="{{ $vendorDetails->shop_no }}">
                            </div>

                            <div class="form-group">
                                <label for="exampleInputUsername1">Brand Name</label>
                                <input type="text" class="form-control" id="brandname" name="brandname" value="{{ $vendorDetails->shop_name }}">
                            </div>

                            <div class="form-group">
                                <label for="exampleInputUsername1">Level</label>
                                <select class="form-control" name="level" id="level">
                                    <option>{{ $vendorDetails->	level }}</option>
                                    <option>Basement</option>
                                    <option>Level One</option>
                                    <option>Level Two</option>
                                    <option>Level Three</option>
                                    <option>Level Four</option>
                                    <option>Level Five</option>
                                </select>
                            </div>

                            <div class="form-group">
                                <label for="exampleInputUsername1">Main Category</label>
                                <select class="form-control" name="category" id="category" onchange="findSubcategory(this.value)">
                                    <option>
                                        {{ $vendorDetails->category }}
                                    </option>
                                    @foreach($categorys as $category)
                                    <option>{{ $category->category }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="subcat" style="border: 1px solid lightgray;border-radius: 10px;padding: 10px;">
                                <div class="form-group">
                                    <div class="subcategory-container">
                                        <label for="exampleInputUsername1">Sub Category</label>
                                        <div class="badge bg-warning text-dark">{{ $vendorDetails->subcategory }}</div>
                                        <select class="form-control" name="subcategory" id="subcategory" onchange="setSubcategory(this.value)">
                                            <option>
                                                <-- Select -->
                                            </option>
                                        </select>
                                    </div>
                                </div>

                                <div id="subcatcontainer" name="subcatcontainer">

                                </div>
                            </div>

                            <div class="form-group" style="display: none;">
                                <label for="exampleInputUsername1">Brand Name</label>
                                <input type="text" class="form-control" id="subcattwo" name="subcattwo">
                            </div>


                            <hr>

                            <div class="form-group">
                                <label for="exampleInputUsername1">Shop Logo</label>
                                <img src="{{asset('/shop_logo/'.$vendorDetails->shop_logo_url)}}" width="250px" height="250px" alt="">
                                <input type="file" class="form-control" id="shoplogo" name="shoplogo" required>
                            </div>


                            <button type="submit" class="btn btn-primary me-2">Update Vendor</button>
                            <a href="/dashbord" class="btn btn-light">Cancel</a>
                        </form>

                    </div>
                    <div style="margin-top: 5%;">
                        <span> </span>
                    </div>


                </div>
            </div>
        </div>
        <!-- content-wrapper ends -->

        <!-- Modal -->







        @include('admin.layoutx.footer')


        <script>
            function findSubcategory(val) {
                $.ajax({
                    url: "/getSubcategory",
                    method: "GET",
                    data: {
                        category: val,
                    },
                    success: function(data) {

                        var optionsAsString = "";
                        data.subcategorys.map(({
                            sub_category
                        }) => {
                            // console.log(`${sub_category}`);
                            optionsAsString += "<option value='" + `${sub_category}` + "'>" + `${sub_category}` + "</option>";
                        });

                        $('select[name="subcategory"]').append(optionsAsString);
                    }
                });
            }

            function setSubcategory(value) {
                const node = document.createElement("button");
                const textnode = document.createTextNode(value);
                node.appendChild(textnode);
                document.getElementById("subcatcontainer").appendChild(node);

                var valuex = document.getElementById("subcattwo").value;
                document.getElementById('subcattwo').value = valuex + "," + value;
            }

            function childCount() {
                var element = document.getElementById("subcatcontainer");
                var numberOfChildren = element.getElementsByTagName('*').length;

                if (numberOfChildren == "") {
                    console.log(0);
                } else {
                    // console.log(numberOfChildren);

                }


            }
        </script>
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
            <div class="row">
                <div class="col-md-12 grid-margin stretch-card">
                    @if ($errors->any())
                    <div class="alert alert-danger">
                        <ul>
                            @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                    @endif
                    <div class="card">
                        <div class="card-body">
                            <form method="POST" action="/addEvents" enctype="multipart/form-data" class="forms-sample">
                                @csrf

                                <div class="form-group">
                                    <label for="exampleInputUsername1">Event Topic</label>
                                    <input type="text" class="form-control" id="topic" name="topic" placeholder="Event Topic">
                                </div>

                                <div class="form-group">
                                    <label for="exampleInputUsername1">Event Subcategory</label>
                                    <select class="form-control" id="subcategory" name="subcategory">
                                        @foreach($eventsubcats as $subcat)
                                        <option>{{ $subcat->sub_category }}</option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="form-group">
                                    <label for="exampleInputUsername1">Event Date</label>
                                    <input type="date" class="form-control" id="event_date" name="event_date" placeholder="Event Date">
                                </div>

                                <div class="form-group">
                                    <label for="exampleInputUsername1">Banner</label>
                                    <input type="file" class="form-control" id="banner" name="banner">
                                </div>

                                <div class="form-group">
                                    <label for="exampleInputUsername1">Description</label>
                                    <textarea class="form-control" style="height: 100px;" name="description" id="description" cols="30" rows="10"></textarea>
                                </div>


                                <hr>

                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="exampleInputUsername1">Organizer Name</label>
                                            <input type="text" class="form-control" id="separator_name" name="separator_name" required>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="exampleInputUsername1">Contact Number</label>
                                            <input type="text" class="form-control" id="contact_no" name="contact_no" required>
                                        </div>
                                    </div>
                                </div>

                                <button type="submit" class="btn btn-primary me-2">Book Events</button>
                                <a href="/dashbord" class="btn btn-light">Cancel</a>
                            </form>
                        </div>
                    </div>
                </div>


            </div>
        </div>
        <!-- content-wrapper ends -->

        <!-- Modal -->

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





        @include('admin.layoutx.footer')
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
                            <form method="POST" action="/regSlider" enctype="multipart/form-data" class="forms-sample">
                                @csrf
                                <div class="form-group">
                                    <label for="exampleInputUsername1">Select Kiosk No</label>
                                    <select class="form-control" name="kioskno" id="kioskno">
                                        @foreach($kiosks as $kiosk)
                                        <option value="{{ $kiosk->id }}">{{ $kiosk->id ." - ". $kiosk->kiosk_location ." - ". $kiosk->level}}</option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="row">
                                    <div class="col-md-2">
                                        <div class="form-group">
                                            <label for="exampleInputEmail1">Slider(01)</label>
                                            <input type="file" class="form-control" id="slider1" name="slider1">
                                        </div>
                                    </div>
                                    <div class="col-md-2">
                                        <div class="form-group">
                                            <label for="exampleInputEmail1">Slider(02)</label>
                                            <input type="file" class="form-control" id="slider2" name="slider2">
                                        </div>
                                    </div>
                                    <div class="col-md-2">
                                        <div class="form-group">
                                            <label for="exampleInputEmail1">Slider(03)</label>
                                            <input type="file" class="form-control" id="slider3" name="slider3">
                                        </div>
                                    </div>
                                    <div class="col-md-2">
                                        <div class="form-group">
                                            <label for="exampleInputEmail1">Slider(04)</label>
                                            <input type="file" class="form-control" id="slider4" name="slider4">
                                        </div>
                                    </div>
                                    <div class="col-md-2">
                                        <div class="form-group">
                                            <label for="exampleInputEmail1">Slider(05)</label>
                                            <input type="file" class="form-control" id="slider5" name="slider5">
                                        </div>
                                    </div>
                                    <div class="col-md-2">
                                        <div class="form-group">
                                            <label for="exampleInputEmail1">Slider(06)</label>
                                            <input type="file" class="form-control" id="slider6" name="slider6">
                                        </div>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-md-2">
                                        <div class="form-group">
                                            <label for="exampleInputEmail1">Slider(07)</label>
                                            <input type="file" class="form-control" id="slider7" name="slider7">
                                        </div>
                                    </div>
                                    <div class="col-md-2">
                                        <div class="form-group">
                                            <label for="exampleInputEmail1">Slider(08)</label>
                                            <input type="file" class="form-control" id="slider8" name="slider8">
                                        </div>
                                    </div>

                                </div>

                                <button type="submit" class="btn btn-primary me-2">Finish</button>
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
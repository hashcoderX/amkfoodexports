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
                            <div class="button_area">
                                <button class="btn btn-warning">Confirmed Reservations</button>
                                <button class="btn btn-danger">Rejected Reservations</button>
                            </div>
                            <table class="table table-responsive">
                                <tr>
                                    <td>Code</td>
                                    <td>Client Name</td>
                                    <td>Email</td>
                                    <td>Phone Number</td>
                                    <td>Reservation Date & Time</td>
                                    <td>No. of Adults</td>
                                    <td>No. of Child</td>
                                    <td>Action</td>

                                </tr>

                                @foreach ($reservations as $reservation)
                                    <tr>
                                        <td>{{ $reservation->id }}</td>
                                        <td>{{ $reservation->name }}</td>
                                        <td>{{ $reservation->email }}</td>
                                        <td>{{ $reservation->phone }}</td>
                                        <td>{{ $reservation->reservation_date . ' ' . $reservation->reservation_time }}</td>
                                        <td>{{ $reservation->adults }}</td>
                                        <td>{{ $reservation->child }}</td>
                                        <td><button class="btn btn-success" id="{{ $reservation->id }}"
                                                onclick="confirmReq(this.id)">Confirm</button>
                                            <button class="btn btn-danger" id="{{ $reservation->id }}"
                                                onclick="rejectReq(this.id)">Reject</button>
                                        </td>
                                    </tr>
                                @endforeach
                            </table>

                        </div>
                        <div style="margin-top: 5%;">
                            {{-- <span> {{ $reservations->links() }} </span> --}}
                        </div>

                        <a href="/dashbord" class="btn btn-primary">Cancel</a>
                    </div>
                </div>
            </div>

        </div>
    </div>

    <!-- Modal -->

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

        function confirmReq(id) {
            $.ajax({
                url: "/confirmReq",
                method: "GET",
                data: {
                    id: id,
                },
                success: function(data) {

                    location.reload();

                }
            });
        }

        function rejectReq(id){
            $.ajax({
                url: "/rejectReq",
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

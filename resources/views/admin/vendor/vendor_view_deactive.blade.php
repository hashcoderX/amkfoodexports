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
                        <table class="table table-responsive">
                            <tr>
                                <td>Id</td>
                                <td>Vendor Name</td>
                                <td>Vendor ID</td>
                                <td>Level</td>
                                <td>Status</td>
                                <td>Action</td>
                            </tr>

                            @foreach($vendorDatas as $vendor)
                            <tr>
                                <td>{{ $vendor->id }}</td>
                                <td>{{ $vendor->shop_name }}</td>
                                <td>{{ $vendor->shop_no }}</td>
                                <td>{{ $vendor->level }}</td>
                                <td>{{ ucfirst(trans($vendor->status))}}</td>
                                <td><a class="btn btn-danger" id="{{ $vendor->id }}" onclick="deactiveVendor(this.id)">Deactivate</a></td>
                            </tr>
                            @endforeach
                        </table>


                    </div>
                    <div style="margin-top: 5%;">
                        <span> {{ $vendorDatas->links() }} </span>
                    </div>

                    <a href="/dashbord" class="btn btn-primary">Cancel</a>
                </div>
            </div>
        </div>
        <!-- content-wrapper ends -->

        <!-- Modal -->

        @include('admin.layoutx.footer')

        <script>
            function deactiveVendor(id){
            $.ajax({
            url: "/deactiveshop",
            method: "GET",
            data: {
                id: id,
            },
            success: function(data) {
                
            }
            });
            }
        </script>
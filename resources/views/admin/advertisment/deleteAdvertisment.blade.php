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
                                <td>Add ID</td>
                                <td>Upload Date</td>
                                <td>Add Name</td>
                                <td>Add Type</td>
                                <td>Action</td>

                            </tr>

                            @foreach($advertisments as $advertisment)
                            <tr>
                                <td>{{ $advertisment->id }}</td>
                                <td>{{ $advertisment->update_date }}</td>
                                <td>{{ $advertisment->advertis_name }}</td>
                                <td>{{ $advertisment->adtype }}</td>
                                <td><a class="btn btn-danger" href="/removeadd/{{ $advertisment->id }}">Remove</a></td>
                            </tr>
                            @endforeach
                        </table>

                    </div>
                    

                    <a href="/dashbord" class="btn btn-primary">Cancel</a>
                </div>
            </div>
        </div>
        <!-- content-wrapper ends -->

        <!-- Modal -->







        @include('admin.layoutx.footer')
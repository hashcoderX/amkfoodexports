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
                                <td>Kiosk No</td>
                                <td>Kiosk Location</td>
                                <td>Level</td>
                                <td>Action</td>

                            </tr>

                            @foreach($kioskDatas as $kiosk)
                            <tr>
                                <td>{{ $kiosk->id }}</td>
                                <td>{{ $kiosk->kiosk_location }}</td>
                                <td>{{ $kiosk->	level  }}</td>
                                <td><a class="btn btn-primary" href="/advertismentlist/{{ $kiosk->id }}">View Advertisment</a></td>
                            </tr>
                            @endforeach
                        </table>

                    </div>
                    <div style="margin-top: 5%;">
                        <span> {{ $kioskDatas->links() }} </span>
                    </div>

                    <a href="/dashbord" class="btn btn-primary">Cancel</a>
                </div>
            </div>
        </div>
        <!-- content-wrapper ends -->

        <!-- Modal -->







        @include('admin.layoutx.footer')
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
                                <td>Event Id</td>
                                <td>Event Date</td>
                                <td>Topic</td>
                                <td>Description</td>
                                <td>Banner</td>
                                <td>Organizer</td>
                                <td>Contact No</td>
                            </tr>

                            @foreach($events as $event)
                            <tr>
                                <td>{{ $event->id }}</td>
                                <td>{{ $event->event_date }}</td>
                                <td>{{ $event->topic  }}</td>
                                <td>{{ $event->descrition }}</td>
                                <td><img src="{{asset('/event_banner/'.$event->background_image)}}" alt="" width="200px" height="75px"></td>
                                <td>{{ $event->event_booker_name }}</td>
                                <td>{{ $event->telephone_number }}</td>
                                <td><a class="btn btn-danger" href="/removeEvent/{{ $event->id }}">Remove</a></td>
                            </tr>
                            @endforeach
                        </table>


                    </div>
                    <div style="margin-top: 5%;">

                    </div>

                    <a href="/dashbord" class="btn btn-primary">Cancel</a>
                </div>
            </div>
        </div>
        <!-- content-wrapper ends -->

        <!-- Modal -->







        @include('admin.layoutx.footer')
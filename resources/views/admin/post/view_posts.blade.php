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
                                <td>Post No</td>
                                <td>Category</td>
                                <td>Topic</td>
                                <td>Upload Date-Time</td>
                                <td>Action</td>

                            </tr>

                            @foreach($posts as $post)
                            <tr>
                                <td>{{ $post->id }}</td>
                                <td>{{ $post->category }}</td>
                                <td>{{ $post->topic  }}</td>
                                <td>{{ $post->datetime  }}</td>
                                <td><a class="btn btn-danger" href="/removepost/{{ $post->id }}">Delete</a></td>
                            </tr>
                            @endforeach
                        </table>

                    </div>
                    <div style="margin-top: 5%;">
                        <span> {{ $posts->links() }} </span>
                    </div>

                    <a href="/dashbord" class="btn btn-primary">Cancel</a>
                </div>
            </div>
        </div>
        <!-- content-wrapper ends -->

        <!-- Modal -->







        @include('admin.layoutx.footer')
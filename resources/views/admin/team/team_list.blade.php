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
                                    <td>Action</td>
                                </tr>

                                @foreach ($teams as $team)
                                    <tr>
                                        <td>{{ $team->id }}</td>
                                        <td>{{ $team->name }}</td>
                                        <td><a class="btn btn-danger" id="{{ $team->id }}"
                                            onclick="deleteMember(this.id)">Delete</a></td>
                                    </tr>
                                @endforeach
                            </table>

                        </div>
                        <div style="margin-top: 5%;">
                            <span> {{ $teams->links() }} </span>
                        </div>

                        <a href="/dashbord" class="btn btn-primary">Cancel</a>
                    </div>
                </div>
            </div>

        </div>
    </div>

    <!-- Modal -->
    
    @include('admin.layoutx.footer')

    <script src="https://code.jquery.com/jquery-3.3.1.min.js"></script>
    <script src="https://cdn.tiny.cloud/1/no-api-key/tinymce/5/tinymce.min.js" referrerpolicy="origin"></script>

    <script>
        tinymce.init({
            selector: "#mytextarea"
        });
    </script>
  
    <script>
        function deleteMember(id){
            $.ajax({
                url: "/deletemember",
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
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
                <div class="row">
                    <div class="col-md-12 grid-margin stretch-card">
                        <div class="card">
                            <div class="card-body">
                                <form action="/uploadslider" class="forms-sample" method="POST" enctype="multipart/form-data">
                                    @csrf
                                    <div class="row">
                                        <div class="form-group">
                                            <label for="exampleInputEmail1">File</label>
                                            <input type="file" class="form-control" id="image" name="image"
                                                required>
                                        </div>
                                    </div>

                                    <div class="form-group">
                                        <label for="exampleInputUsername1">Active Screen - (Use active only for first upload)</label>
                                        <select class="form-control" name="act" id="act">
                                              <option value="">Defult</option>
                                              <option value="active">Active</option>
                                        </select>
                                    </div>

                                    <div class="form-group">
                                        <label for="exampleInputUsername1">Main Caption</label>
                                        <input type="text" class="form-control" name="main_caption" id="main_caption" />
                                    </div>

                                    <div class="form-group">
                                        <label for="exampleInputUsername1">Sub Caption</label>
                                        <input type="text" class="form-control" name="sub_caption" id="sub_caption" />
                                    </div>

                                    <button type="submit" class="btn btn-primary me-2">Upload</button>
                                    <a href="/dashbord" class="btn btn-light">Cancel</a>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- content-wrapper ends -->

            <!-- Modal -->

        </div>
    </div>
    @include('admin.layoutx.footer')

    <script src="https://code.jquery.com/jquery-3.3.1.min.js"></script>
    <script src="https://cdn.tiny.cloud/1/no-api-key/tinymce/5/tinymce.min.js" referrerpolicy="origin"></script>

    <script>
        tinymce.init({
            selector: "#mytextarea"
        });
    </script>

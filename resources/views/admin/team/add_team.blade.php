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
                            <form class="forms-sample" method="POST" action="/addourteam" enctype="multipart/form-data">
                                @csrf
                                <div class="form-group">
                                    <label for="exampleInputUsername1">Name</label>
                                    <input type="text" class="form-control" id="membername" name="membername" placeholder="Member Name" required>
                                </div>
                                
                                <div class="form-group">
                                    <label for="exampleInputUsername1">Cover Image</label>
                                    <input type="file" class="form-control" id="cover_image" name="cover_image" required>
                                </div>

                                <div class="form-group">
                                    <label for="exampleInputUsername1">Description</label>
                                    <textarea name="mytextarea" id="mytextarea" cols="30" rows="10"></textarea>
                                </div>

                                <div class="form-group">
                                    <label for="exampleInputUsername1">facebooklink</label>
                                    <input type="text" class="form-control" id="facebooklink" name="facebooklink" >
                                </div>

                                <div class="form-group">
                                    <label for="exampleInputUsername1">Twitterlink</label>
                                    <input type="text" class="form-control" id="twitterlink" name="twitterlink" >
                                </div>

                                <div class="form-group">
                                    <label for="exampleInputUsername1">Linkdnlink</label>
                                    <input type="text" class="form-control" id="linkdnlink" name="linkdnlink" >
                                </div>
                                
                                <button type="submit" class="btn btn-primary me-2">Add Member</button>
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

<script src = "https://code.jquery.com/jquery-3.3.1.min.js"></script>
<script src="https://cdn.tiny.cloud/1/no-api-key/tinymce/5/tinymce.min.js" referrerpolicy="origin"></script>

<script>
    tinymce.init({
      selector: "#mytextarea"
    });
  </script>   
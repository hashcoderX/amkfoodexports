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
                            <form method="POST" action="/createnewpost" class="forms-sample" method="POST" action="/createnewpost" enctype="multipart/form-data">
                                @csrf
                                <div class="form-group">
                                    <label for="exampleInputUsername1">Post Title</label>
                                    <input type="text" class="form-control" id="post_title" name="post_title" placeholder="Post Title" required>
                                </div>
                                <div class="form-group">
                                    <label for="exampleInputUsername1">Category</label>
                                    <select class="form-control" id="category" name="category">
                                        @foreach($categories as $categori)
                                              <option>{{ $categori->category }}</option>
                                          @endforeach
                                    </select>
                                </div>
                                <div class="form-group">
                                    <label for="exampleInputUsername1">Post Banner</label>
                                    <input type="file" class="form-control" id="post_benner" name="post_benner" required>
                                </div>
                                <div class="form-group">
                                    <label for="exampleInputUsername1">Youtube URL</label>
                                    <input type="text" class="form-control" id="url" name="url" placeholder="url" required>
                                </div>
                                <div class="form-group">
                                    <label for="exampleInputUsername1">Short Description</label>
                                    <textarea name="smalldes" id="smalldes" class="form-control" cols="30" rows="10"></textarea>
                                </div>
                                <div class="form-group">
                                    <label for="exampleInputUsername1">Note</label>
                                    <textarea name="mytextarea" id="mytextarea" cols="30" rows="10"></textarea>
                                </div>
                               
                                <button type="submit" class="btn btn-primary me-2">Publish</button>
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
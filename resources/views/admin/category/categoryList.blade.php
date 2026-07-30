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
                                    <td>Category</td>
                                    <td>Icon</td>
                                    <td>Action</td>
    
                                </tr>
    
                                @foreach($categories as $category)
                                <tr>
                                    <td>{{ $category->category }}</td>
                                    <td><img class="cat-icon" src="{{ asset('cat_icon/' . $category->iconurl) }}" alt=""></td>
                                    @if($category->status == "active")
                                    <td><a class="btn btn-danger" href="/category/update/{{ $category->id }}/deactive">Deactivate</a></td>
                                    @else
                                    <td><a class="btn btn-success" href="/category/update/{{ $category->id }}/active">Active</a></td>
                                    @endif
                                </tr>
                                @endforeach
                            </table>
    
                        </div>
                        <!-- <div style="margin-top: 5%;">
                            <span> {{ $categories->links() }} </span>
                        </div> -->
    
                        <a href="/dashbord" class="btn btn-primary">Cancel</a>
                    </div>
                </div>
            </div>

        </div>
    </div>
    @include('admin.layoutx.footer')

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
                                <td>Promo Code</td>
                                <td>Promo Topic</td>
                                <td>Description</td>
                                <td>Banner</td>
                                <td>Start Date</td>
                                <td>End Date</td>
                            </tr>

                            @foreach($promotions as $promotion)
                            <tr>
                                <td>{{ $promotion->id }}</td>
                                <td>{{ $promotion->promo_code }}</td>
                                <td>{{ $promotion->promo_topic  }}</td>
                                <td>{{ $promotion->descrition }}</td>
                                <td><img src="{{asset('/promotion_banner/'.$promotion->banner1)}}" alt="" width="200px" height="75px"></td>
                                <td>{{ $promotion->strat_date }}</td>
                                <td>{{ $promotion->end_date }}</td>
                                <td><a class="btn btn-danger" href="/promoremove/{{ $promotion->id }}">Remove</a></td>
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
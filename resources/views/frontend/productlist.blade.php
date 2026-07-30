@extends('frontend.layout.layout')

@section('content')

<div class="hero_area">
    <!-- header section strats -->
    <header class="header_section header-premium">
        <div class="header_top">
            <div class="container-fluid header_top_container">
                <a class="navbar-brand brand-logo" href="/"> <img class="logo" src="{{ asset('images/logo_amk.png') }}" alt="AMK Logo"> </a>
                <div class="contact_nav">
                    <a href="">
                        <i class="fa fa-map-marker" aria-hidden="true"></i>
                        <span>
                            62,Industrial Zone,Katuwana,Homagama.Sri Lanka.
                        </span>
                    </a>
                       <a href="">
            <i class="fa fa-phone" aria-hidden="true"></i>
            <span>
              Call : +94 11-2855634 / +94 11-2892215  
            </span>
          </a>
          <a href="">
            <i class="fa fa-envelope" aria-hidden="true"></i>
            <span>
              amkfood62@gmail.com
            </span>
          </a>
                </div>
                <div class="social_box">
                    <a href="https://www.facebook.com/profile.php?id=61556638352835" aria-label="Facebook">
                        <i class="fa fa-facebook" aria-hidden="true"></i>
                    </a>
                    
                </div>
            </div>
        </div>
        <div class="header_bottom">
            <div class="container-fluid">
                <nav class="navbar navbar-expand-lg custom_nav-container nav-premium">
                    <a class="navbar-brand navbar_brand_mobile" href="/"> <img class="logo" src="{{ asset('images/logo_amk.png') }}" alt="AMK Logo"> </a>

                    <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
                        <span class=""> </span>
                    </button>

                    <div class="collapse navbar-collapse" id="navbarSupportedContent">
                        <ul class="navbar-nav  ">
                            <li class="nav-item">
                                <a class="nav-link" href="/">Home <span class="sr-only">(current)</span></a>
                            </li>

                            <li class="nav-item">
                                <a class="nav-link" href="/about"> About</a>
                            </li>
                            <li class="nav-item active">
                                <a class="nav-link" href="/products">Our Products</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="/contact">Contact Us</a>
                            </li>

                            <form class="form-inline">
                                <button class="btn  my-2 my-sm-0 nav_search-btn" type="submit">
                                    <i class="fa fa-search" aria-hidden="true"></i>
                                </button>
                            </form>
                        </ul>
                    </div>
                </nav>
            </div>
        </div>
    </header>

    <!-- end portfolio section -->




    <section class="service_section layout_padding productlist-premium">
        <div class="container ">
            <div class="heading_container heading_center productlist-head">
                <div class="productlist-kicker">Catalog</div>
                <h2><span>Products</span></h2>
                <h4 class="productlist-category">{{ $category }}</h4>
                <p class="productlist-intro">Detailed pack, weight, and carton specifications for this product category.</p>
            </div>
            <div class="row">
                <div class="col-12">
                    <div class="product-table-wrap">
                        <table class="table product-table mb-0">
                            <thead>
                                <tr>
                                    <th>Code</th>
                                    <th>Description</th>
                                    <th>Packing</th>
                                    <th>Net Wt./Vol</th>
                                    <th>Content Per Carton</th>
                                    <th>Carton Dimension</th>
                                    <th>Net Wt./Carton (Kg)</th>
                                    <th>Gross Wt./Carton (Kg)</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($products as $product)
                                <tr>
                                    <td>{{ $product->code }}</td>
                                    <td>{{ $product->description }}</td>
                                    <td>{{ $product->packing }}</td>
                                    <td>{{ $product->netwt }}</td>
                                    <td>{{ $product->content_per_carton }}</td>
                                    <td>{{ $product->cartton_dimensions }}</td>
                                    <td>{{ $product->netwt_per_carton }}</td>
                                    <td>{{ $product->gross_wt_per_carton }}</td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    <div class="product-table-summary">
                        @if($products->total() > 0)
                        Showing {{ $products->firstItem() }} to {{ $products->lastItem() }} of {{ $products->total() }} products
                        @else
                        No products found for this category.
                        @endif
                    </div>
                    @if($products->hasPages())
                    <div class="product-table-pagination">
                        {{ $products->onEachSide(1)->links('pagination::bootstrap-4') }}
                    </div>
                    @endif
                </div>
            </div>

        </div>
    </section>



    <section class="info_section footer-premium">
        <div class="info_container layout_padding2">
            <div class="container">
                <div class="info_logo">
                    <a class="navbar-brand" href="/"> <img class="logo" src="{{ asset('images/logo_amk.png') }}" alt="AMK Logo"> </a>
                </div>
                <p class="info_tagline">Authentic Sri Lankan flavors exported worldwide since 1989.</p>
                <div class="info_main">
                    <div class="row">
                        <div class="col-md-3 col-lg-3">
                            <div class="info_link-box">
                                <h5>
                                    Useful Link
                                </h5>
                                <ul>
                                    <li class=" active">
                                        <a class="" href="/">Home <span class="sr-only">(current)</span></a>
                                    </li>
                                    <li class="">
                                        <a class="" href="/about">About Us </a>
                                    </li>
                                    <li class="">
                                        <a class="" href="/products">Our Products </a>
                                    </li>
                                    <li class="">
                                        <a class="" href="/contact"> Contact Us</a>
                                    </li>
                                </ul>
                            </div>
                        </div>

                        <div class="col-md-3 col-lg-3 mx-auto">
                            <h5>
                                Social Media
                            </h5>
                            <div class="social_box">
                                <a href="https://www.facebook.com/profile.php?id=61556638352835">
                                    <i class="fa fa-facebook" aria-hidden="true"></i>
                                </a>
                                
                            </div>
                        </div>
                        <div class="col-md-4 col-lg-4">
                            <h5>
                                About our factory
                            </h5>
                            <p>
                                AMK was founded in the year 1989. It later became AMK FOOD EXPORT (PVT) LTD when incorporated as a limited
                                liability company on 04th of July 2001.
                            </p>
                        </div>
                    </div>
                </div>
                <div class="info_bottom">
                    <div class="row">
                        <div class="col-lg-9">
                            <div class="info_contact ">
                                <div class="row">
                                    <div class="col-md-3">
                                        <a href="#" class="link-box">
                                            <i class="fa fa-map-marker" aria-hidden="true"></i>
                                            <span>
                                                62,Industrial Zone,Katuwana,<br>Homagama.<br>Sri Lanka.
                                            </span>
                                        </a>
                                    </div>
                                    <div class="col-md-5">
                  <a href="#" class="link-box">
                    <i class="fa fa-phone" aria-hidden="true"></i>
                    <span>
                      Call +94 11-2855634 / 011-2892215 
                    </span>
                  </a>
                </div>
                <div class="col-md-4">
                  <a href="#" class="link-box">
                    <i class="fa fa-envelope" aria-hidden="true"></i>
                    <span>
                      amkfood62@gmail.com
                    </span>
                  </a>
                </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="info_form ">
                                <form action="">
                                    <input type="email" placeholder="Enter Your Email" />
                                    <button>
                                        <i class="fa fa-arrow-right" aria-hidden="true"></i>
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- end info section -->

    <!-- footer section -->
    <footer class="footer_section footer-note">
        <div class="container">
            <p>
                &copy; <span id="displayYear"></span> All Rights Reserved By
                <a href="www.softcodelk.com">Softcodelk(pvt) ltd</a>
            </p>
        </div>
    </footer>
    <!-- footer section -->

    @endsection
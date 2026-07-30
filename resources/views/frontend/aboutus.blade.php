@extends('frontend.layout.layout')

@section('content')
<div class="sub_page">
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

                                <li class="nav-item active">
                                    <a class="nav-link" href="/about"> About</a>
                                </li>
                                <li class="nav-item">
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
        <!-- end header section -->
        <!-- slider section -->

        <!-- end slider section -->
    </div>

    <section class="about_section home-about layout_padding">
        <div class="container  ">
            <div class="row">
                <div class="col-md-6">
                    <div class="detail-box about_copy">
                        <div class="about_kicker">Our Story</div>
                        <div class="heading_container">
                            <h2><span>AMK</span> FOOD EXPORT PVT LTD</h2>
                        </div>
                        <p class="about_text">
                            AMK was founded in 1989. It later became AMK FOOD EXPORT (PVT) LTD when Incorporate as a limited liability company in 2001. The company is situated within the Homagama 
                            Industrial Zone and boasts a well-equipped, certified modern factory.
                        </p>
                        <p class="about_text">
                           AMK Foods specializes in preparing preservative-free bottled delicacies, locking in the flavor of 100% 
                           natural ingredients. It is one of the market leaders in the field of processed foods in Sri Lanka and enjoys
                           an exceptional reputation in the USA, Australia, Canada, New Zealand, Korea, Switzerland, Japan,
                           and other prestigious markets.
                        </p>

                        <p class="about_text">
                            There are more than 100 food items available under the categories of Sambol, Fried Delicacies, Curries, Pickles,
                            Mallums, Curry Pastes, Brined vegetables, Chutneys, Jam, Spices, Curry powders, Dehydrated products, Rice, Dry fish,
                            and Sweets. These products are sold around the globe and are a popular pick because of their fresh and natural flavor.
                        </p>

                        <p class="about_text">
                            Continuous improvement and the introduction of novel food items to the existing product range take place from time to time.
                            Certification (ISO 22000, GMP, HACCP) from globally recognized bodies in maintaining international standards across operations,
                            including safety and quality, is the fundamental policy in every stage of production.
                        </p>

                        <p class="about_text">
                            AMK Food Export believes that customer and supplier satisfaction are of utmost importance.
                        </p>
                    </div>
                </div>
                <div class="col-md-6 ">
                    <div class="img-box about_logo_frame">
                        <img src="{{ asset('images/logo_amk.png') }}" alt="AMK logo" />
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- end about section -->
    <section class="product_category_section layout_padding">
        <div class="headlines">Enjoy Life's tastiest pleasures with AMK</div>
        <div class="subheading">Great products at greater prices</div>
    </section>

    <section class="about_section home-about founder-story layout_padding">
        <div class="container  ">
            <div class="row">
                <div class="col-md-6 ">
                    <div class="img-box about_logo_frame">
                        <img src="{{ asset('images/ranjith-profile.png') }}" alt="Mr.Ranjith Aththanayake AMK Food" />
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="detail-box about_copy">
                        <div class="about_kicker">Leadership</div>
                        <div class="heading_container">
                            <h2><span>Mr.</span> Ranjith Attanayake</h2>
                        </div>
                        <p class="about_text">
                           AMK, the brainchild of Ranjith Attanayaka, who in his formative years majored in agricultural machinery in Japan,
                           was inspired in 1989 to provide a service to bring a little bit of home to the many Sri Lankan expatriates, and this 
                           was the beginning of AMK EXPORTS (PVT) LTD.
                        </p>
                        <p class="about_text">
                            Our definition begins with real food made with simple, environmentally friendly ingredients, crafted with care 
                            using ethical sourcing. Supported by an experienced team educated both here and abroad and maintaining sustainable practices,
                            food that is safe, delicious, and available at a fair price - all three without compromise.
                        </p>

                        <p class="about_text">
                           Over the last ten years, we have made significant growth by transitioning our portfolio toward a healthier future.
                           We chose this path because we recognized the dramatic changes taking place in our industry and that real and healthier 
                           food was better for our consumers and better for our business.
                        </p>

                        <p class="about_text">
                            With a heritage of over 30 years in providing safe and simple foods that are affordable and accessible, 
                            we now export to countries including the US, Canada, Australia, and New Zealand, to mention a few.
                            Our brands have and will continue to play an important role in "the moments that matter" 
                            in people’s lives.
                        </p>


                    </div>
                </div>

            </div>
        </div>
    </section>

    <section class="about_section about-gallery layout_padding">
        <div class="container ">
            <div class="row">
                <div id="aboutFactoryCarousel" class="carousel slide carousel-fade hero-carousel" data-ride="carousel" data-interval="4500" data-pause="false">
                    <div class="carousel-inner">
                        <div class="carousel-item active">
                            <img src="{{ asset('images/factory/amk_building.png') }}" class="d-block w-100" alt="AMK factory building" loading="lazy">
                        </div>
                        <div class="carousel-item">
                            <img src="{{ asset('images/factory/amk_building_front_view.png') }}" class="d-block w-100" alt="AMK factory front view" loading="lazy">
                        </div>
                        <div class="carousel-item">
                            <img src="{{ asset('images/factory/amk_lab_testing.png') }}" class="d-block w-100" alt="AMK lab testing" loading="lazy">
                        </div>
                        <div class="carousel-item">
                            <img src="{{ asset('images/factory/amk_loading.png') }}" class="d-block w-100" alt="AMK loading operations" loading="lazy">
                        </div>
                        <div class="carousel-item">
                            <img src="{{ asset('images/factory/amk_production.png') }}" class="d-block w-100" alt="AMK production line" loading="lazy">
                        </div>
                        <div class="carousel-item">
                            <img src="{{ asset('images/factory/amk_work_with_staff.png') }}" class="d-block w-100" alt="AMK team operations" loading="lazy">
                        </div>
                        <div class="carousel-item">
                            <img src="{{ asset('images/factory/amk_working.png') }}" class="d-block w-100" alt="AMK working floor" loading="lazy">      
                        </div>  
                        <div class="carousel-item">
                            <img src="{{ asset('images/factory/amk_staff.png') }}" class="d-block w-100" alt="AMK staff" loading="lazy">      
                        </div>
                    </div>
                    <a class="carousel-control-prev" href="#aboutFactoryCarousel" role="button" data-slide="prev">
                        <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                        <span class="sr-only">Previous</span>
                    </a>
                    <a class="carousel-control-next" href="#aboutFactoryCarousel" role="button" data-slide="next">
                        <span class="carousel-control-next-icon" aria-hidden="true"></span>
                        <span class="sr-only">Next</span>
                    </a>
                </div>
            </div>
        </div>
    </section>


    <section class="info_section footer-premium">
        <div class="info_container layout_padding2">
            <div class="container">
                <div class="info_logo">
                    <a class="navbar-brand" href="index.html"> <img class="logo" src="{{ asset('images/logo_amk.png') }}" alt="AMK Logo"> </a>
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
                                AMK was founded in the year 1989. It later became AMK FOOD EXPORT (PVT) LTD when incorporated as a limited liability company on the 4th of July, 2001.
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
                      Call +94 112855634 /+94 112892215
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
                <a href="www.softcodelk.com">Softcodelk(pvt)ltd</a>
            </p>
        </div>
    </footer>
    <!-- footer section -->
</div>
@endsection
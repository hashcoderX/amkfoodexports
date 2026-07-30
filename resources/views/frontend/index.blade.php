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
          <a class="navbar-brand navbar_brand_mobile" href="index.html"> <img class="logo" src="{{ asset('images/logo_amk.png') }}" alt="AMK Logo"> </a>

          <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
            <span class=""> </span>
          </button>

          <div class="collapse navbar-collapse" id="navbarSupportedContent">
            <ul class="navbar-nav  ">
              <li class="nav-item active">
                <a class="nav-link" href="/">Home <span class="sr-only">(current)</span></a>
              </li>

              <li class="nav-item">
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
  <div id="carouselExampleControls" class="carousel slide carousel-fade hero-carousel" data-ride="carousel" data-interval="4500" data-pause="false">
    <div class="carousel-inner">
      <div class="carousel-item active">
        <img src="{{ asset('images/new_slider_image/all_product_k.png') }}" class="d-block w-100" alt="AMK product showcase" loading="lazy">
      </div>
      <div class="carousel-item">
        <img src="{{ asset('images/new_slider_image/Slide_one.png') }}" class="d-block w-100" alt="AMK slider image" loading="lazy">
      </div>
      <div class="carousel-item">
        <img src="{{ asset('images/new_slider_image/Slide_eight.jpg') }}" class="d-block w-100" alt="AMK slider image" loading="lazy">
      </div>
      <div class="carousel-item">
        <img src="{{ asset('images/new_slider_image/slide_six.jpg') }}" class="d-block w-100" alt="AMK slider image" loading="lazy">
      </div>
      <div class="carousel-item">
        <img src="{{ asset('images/new_slider_image/Slidde_seven.jpg') }}" class="d-block w-100" alt="AMK slider image" loading="lazy">
      </div>
      <div class="carousel-item">
        <img src="{{ asset('images/new_slider_image/Slide_two.png') }}" class="d-block w-100" alt="AMK slider image" loading="lazy"> 
      </div>
      <div class="carousel-item">
        <img src="{{ asset('images/new_slider_image/Slide_three.png') }}" class="d-block w-100" alt="AMK slider image" loading="lazy">  
      </div>
      <div class="carousel-item">
        <img src="{{ asset('images/new_slider_image/AMK CV1.jpg') }}" class="d-block w-100" alt="AMK slider image" loading="lazy">    
      </div>
    </div>
    <a class="carousel-control-prev" href="#carouselExampleControls" role="button" data-slide="prev">
      <span class="carousel-control-prev-icon" aria-hidden="true"></span>
      <span class="sr-only">Previous</span>
    </a>
    <a class="carousel-control-next" href="#carouselExampleControls" role="button" data-slide="next">
      <span class="carousel-control-next-icon" aria-hidden="true"></span>
      <span class="sr-only">Next</span>
    </a>
  </div>
  <!-- end slider section -->
</div>

<section class="about_section home-about layout_padding">
  <div class="container  ">
    <div class="row">
      <div class="col-md-6">
        <div class="detail-box about_copy">
          <div class="about_kicker">Since 1989</div>
          <div class="heading_container">
            <h2><span>AMK</span> FOOD EXPORT PVT LTD</h2>
          </div>
          <p class="about_text">
            AMK was founded in 1989. It later became AMK FOOD EXPORT (PVT) LTD when Incorporate as a limited liability company in 2001. The company is situated within the Homagama Industrial Zone and boasts a 
            well-equipped, certified modern factory.
          </p>
          <p class="about_text">
            AMK Foods specializes in preparing preservative-free bottled delicacies, locking in the flavor of 100% natural ingredients. 
            It is one of the market leaders in the field of processed foods in Sri Lanka and enjoys an exceptional reputation in the USA,
            Australia, Canada, New Zealand, Korea, Switzerland, Japan, and other prestigious markets.
          </p>

          <a href="/about" class="about_cta">
            Read More
          </a>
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
<!-- portfolio section -->



<!-- end portfolio section -->




<section class="service_section category-showcase layout_padding">
  <div class="container ">
    <div class="heading_container heading_center category-head">
      <div class="category-kicker">Discover</div>
      <h2><span>Category</span></h2>
      <p class="category-intro">Handpicked ranges crafted for global taste and trusted export quality.</p>
    </div>
    <div class="row">
      @foreach($categorys as $category)

      <div class="col-sm-6 col-md-3">
        <a class="category-link" href="/product/{{ $category->id }}/{{ trim($category->category) }}">
          <div class="box category-card">
            <div class="product_image category-media">
              <img class="img-fluid" src="{{ asset('cat_icon/' . $category->iconurl) }}" alt="{{ $category->category }}" />
            </div>
            <div class="detail-box category-body">
              <div class="product-title category-title">
                {{ $category->category }}
              </div>
              <span class="category-cta">Explore</span>
            </div>
          </div>
        </a>
      </div>

      @endforeach


    </div>
    <div class="btn-box category-btn-wrap">
      <a href="/products">
        View Full Collection
      </a>
    </div>
  </div>
</section>

<!-- end service section -->

<!-- contact section -->
<section class="contact_section contact-premium">
  <div class="container">
    <div class="heading_container heading_center contact-head">
      <div class="contact-kicker">Contact</div>
      <h2>Get In <span>Touch</span></h2>
      <p class="contact-intro">Tell us what you need and our export team will reach you with the right product solution.</p>
    </div>
    <div class="row">
      <div class="col-md-6 px-0">
        <div class="form_container">
          <form action="">
            <div class="form-row">
              <div class="form-group col">
                <input type="text" class="form-control" placeholder="Your Name" />
              </div>
            </div>
            <div class="form-row">
              <div class="form-group col-lg-6">
                <input type="text" class="form-control" placeholder="Phone Number" />
              </div>
              <div class="form-group col-lg-6">
                <select name="" id="" class="form-control wide">
                  <option value="">Country</option>
                  <option value="Afghanistan">Afghanistan</option>
                  <option value="Åland Islands">Åland Islands</option>
                  <option value="Albania">Albania</option>
                  <option value="Algeria">Algeria</option>
                  <option value="American Samoa">American Samoa</option>
                  <option value="Andorra">Andorra</option>
                  <option value="Angola">Angola</option>
                  <option value="Anguilla">Anguilla</option>
                  <option value="Antarctica">Antarctica</option>
                  <option value="Antigua and Barbuda">Antigua and Barbuda</option>
                  <option value="Argentina">Argentina</option>
                  <option value="Armenia">Armenia</option>
                  <option value="Aruba">Aruba</option>
                  <option value="Australia">Australia</option>
                  <option value="Austria">Austria</option>
                  <option value="Azerbaijan">Azerbaijan</option>
                  <option value="Bahamas">Bahamas</option>
                  <option value="Bahrain">Bahrain</option>
                  <option value="Bangladesh">Bangladesh</option>
                  <option value="Barbados">Barbados</option>
                  <option value="Belarus">Belarus</option>
                  <option value="Belgium">Belgium</option>
                  <option value="Belize">Belize</option>
                  <option value="Benin">Benin</option>
                  <option value="Bermuda">Bermuda</option>
                  <option value="Bhutan">Bhutan</option>
                  <option value="Bolivia">Bolivia</option>
                  <option value="Bosnia and Herzegovina">Bosnia and Herzegovina</option>
                  <option value="Botswana">Botswana</option>
                  <option value="Bouvet Island">Bouvet Island</option>
                  <option value="Brazil">Brazil</option>
                  <option value="British Indian Ocean Territory">British Indian Ocean Territory</option>
                  <option value="Brunei Darussalam">Brunei Darussalam</option>
                  <option value="Bulgaria">Bulgaria</option>
                  <option value="Burkina Faso">Burkina Faso</option>
                  <option value="Burundi">Burundi</option>
                  <option value="Cambodia">Cambodia</option>
                  <option value="Cameroon">Cameroon</option>
                  <option value="Canada">Canada</option>
                  <option value="Cape Verde">Cape Verde</option>
                  <option value="Cayman Islands">Cayman Islands</option>
                  <option value="Central African Republic">Central African Republic</option>
                  <option value="Chad">Chad</option>
                  <option value="Chile">Chile</option>
                  <option value="China">China</option>
                  <option value="Christmas Island">Christmas Island</option>
                  <option value="Cocos (Keeling) Islands">Cocos (Keeling) Islands</option>
                  <option value="Colombia">Colombia</option>
                  <option value="Comoros">Comoros</option>
                  <option value="Congo">Congo</option>
                  <option value="Congo, The Democratic Republic of The">Congo, The Democratic Republic of The</option>
                  <option value="Cook Islands">Cook Islands</option>
                  <option value="Costa Rica">Costa Rica</option>
                  <option value="Cote D'ivoire">Cote D'ivoire</option>
                  <option value="Croatia">Croatia</option>
                  <option value="Cuba">Cuba</option>
                  <option value="Cyprus">Cyprus</option>
                  <option value="Czech Republic">Czech Republic</option>
                  <option value="Denmark">Denmark</option>
                  <option value="Djibouti">Djibouti</option>
                  <option value="Dominica">Dominica</option>
                  <option value="Dominican Republic">Dominican Republic</option>
                  <option value="Ecuador">Ecuador</option>
                  <option value="Egypt">Egypt</option>
                  <option value="El Salvador">El Salvador</option>
                  <option value="Equatorial Guinea">Equatorial Guinea</option>
                  <option value="Eritrea">Eritrea</option>
                  <option value="Estonia">Estonia</option>
                  <option value="Ethiopia">Ethiopia</option>
                  <option value="Falkland Islands (Malvinas)">Falkland Islands (Malvinas)</option>
                  <option value="Faroe Islands">Faroe Islands</option>
                  <option value="Fiji">Fiji</option>
                  <option value="Finland">Finland</option>
                  <option value="France">France</option>
                  <option value="French Guiana">French Guiana</option>
                  <option value="French Polynesia">French Polynesia</option>
                  <option value="French Southern Territories">French Southern Territories</option>
                  <option value="Gabon">Gabon</option>
                  <option value="Gambia">Gambia</option>
                  <option value="Georgia">Georgia</option>
                  <option value="Germany">Germany</option>
                  <option value="Ghana">Ghana</option>
                  <option value="Gibraltar">Gibraltar</option>
                  <option value="Greece">Greece</option>
                  <option value="Greenland">Greenland</option>
                  <option value="Grenada">Grenada</option>
                  <option value="Guadeloupe">Guadeloupe</option>
                  <option value="Guam">Guam</option>
                  <option value="Guatemala">Guatemala</option>
                  <option value="Guernsey">Guernsey</option>
                  <option value="Guinea">Guinea</option>
                  <option value="Guinea-bissau">Guinea-bissau</option>
                  <option value="Guyana">Guyana</option>
                  <option value="Haiti">Haiti</option>
                  <option value="Heard Island and Mcdonald Islands">Heard Island and Mcdonald Islands</option>
                  <option value="Holy See (Vatican City State)">Holy See (Vatican City State)</option>
                  <option value="Honduras">Honduras</option>
                  <option value="Hong Kong">Hong Kong</option>
                  <option value="Hungary">Hungary</option>
                  <option value="Iceland">Iceland</option>
                  <option value="India">India</option>
                  <option value="Indonesia">Indonesia</option>
                  <option value="Iran, Islamic Republic of">Iran, Islamic Republic of</option>
                  <option value="Iraq">Iraq</option>
                  <option value="Ireland">Ireland</option>
                  <option value="Isle of Man">Isle of Man</option>
                  <option value="Israel">Israel</option>
                  <option value="Italy">Italy</option>
                  <option value="Jamaica">Jamaica</option>
                  <option value="Japan">Japan</option>
                  <option value="Jersey">Jersey</option>
                  <option value="Jordan">Jordan</option>
                  <option value="Kazakhstan">Kazakhstan</option>
                  <option value="Kenya">Kenya</option>
                  <option value="Kiribati">Kiribati</option>
                  <option value="Korea, Democratic People's Republic of">Korea, Democratic People's Republic of</option>
                  <option value="Korea, Republic of">Korea, Republic of</option>
                  <option value="Kuwait">Kuwait</option>
                  <option value="Kyrgyzstan">Kyrgyzstan</option>
                  <option value="Lao People's Democratic Republic">Lao People's Democratic Republic</option>
                  <option value="Latvia">Latvia</option>
                  <option value="Lebanon">Lebanon</option>
                  <option value="Lesotho">Lesotho</option>
                  <option value="Liberia">Liberia</option>
                  <option value="Libyan Arab Jamahiriya">Libyan Arab Jamahiriya</option>
                  <option value="Liechtenstein">Liechtenstein</option>
                  <option value="Lithuania">Lithuania</option>
                  <option value="Luxembourg">Luxembourg</option>
                  <option value="Macao">Macao</option>
                  <option value="Macedonia, The Former Yugoslav Republic of">Macedonia, The Former Yugoslav Republic of</option>
                  <option value="Madagascar">Madagascar</option>
                  <option value="Malawi">Malawi</option>
                  <option value="Malaysia">Malaysia</option>
                  <option value="Maldives">Maldives</option>
                  <option value="Mali">Mali</option>
                  <option value="Malta">Malta</option>
                  <option value="Marshall Islands">Marshall Islands</option>
                  <option value="Martinique">Martinique</option>
                  <option value="Mauritania">Mauritania</option>
                  <option value="Mauritius">Mauritius</option>
                  <option value="Mayotte">Mayotte</option>
                  <option value="Mexico">Mexico</option>
                  <option value="Micronesia, Federated States of">Micronesia, Federated States of</option>
                  <option value="Moldova, Republic of">Moldova, Republic of</option>
                  <option value="Monaco">Monaco</option>
                  <option value="Mongolia">Mongolia</option>
                  <option value="Montenegro">Montenegro</option>
                  <option value="Montserrat">Montserrat</option>
                  <option value="Morocco">Morocco</option>
                  <option value="Mozambique">Mozambique</option>
                  <option value="Myanmar">Myanmar</option>
                  <option value="Namibia">Namibia</option>
                  <option value="Nauru">Nauru</option>
                  <option value="Nepal">Nepal</option>
                  <option value="Netherlands">Netherlands</option>
                  <option value="Netherlands Antilles">Netherlands Antilles</option>
                  <option value="New Caledonia">New Caledonia</option>
                  <option value="New Zealand">New Zealand</option>
                  <option value="Nicaragua">Nicaragua</option>
                  <option value="Niger">Niger</option>
                  <option value="Nigeria">Nigeria</option>
                  <option value="Niue">Niue</option>
                  <option value="Norfolk Island">Norfolk Island</option>
                  <option value="Northern Mariana Islands">Northern Mariana Islands</option>
                  <option value="Norway">Norway</option>
                  <option value="Oman">Oman</option>
                  <option value="Pakistan">Pakistan</option>
                  <option value="Palau">Palau</option>
                  <option value="Palestinian Territory, Occupied">Palestinian Territory, Occupied</option>
                  <option value="Panama">Panama</option>
                  <option value="Papua New Guinea">Papua New Guinea</option>
                  <option value="Paraguay">Paraguay</option>
                  <option value="Peru">Peru</option>
                  <option value="Philippines">Philippines</option>
                  <option value="Pitcairn">Pitcairn</option>
                  <option value="Poland">Poland</option>
                  <option value="Portugal">Portugal</option>
                  <option value="Puerto Rico">Puerto Rico</option>
                  <option value="Qatar">Qatar</option>
                  <option value="Reunion">Reunion</option>
                  <option value="Romania">Romania</option>
                  <option value="Russian Federation">Russian Federation</option>
                  <option value="Rwanda">Rwanda</option>
                  <option value="Saint Helena">Saint Helena</option>
                  <option value="Saint Kitts and Nevis">Saint Kitts and Nevis</option>
                  <option value="Saint Lucia">Saint Lucia</option>
                  <option value="Saint Pierre and Miquelon">Saint Pierre and Miquelon</option>
                  <option value="Saint Vincent and The Grenadines">Saint Vincent and The Grenadines</option>
                  <option value="Samoa">Samoa</option>
                  <option value="San Marino">San Marino</option>
                  <option value="Sao Tome and Principe">Sao Tome and Principe</option>
                  <option value="Saudi Arabia">Saudi Arabia</option>
                  <option value="Senegal">Senegal</option>
                  <option value="Serbia">Serbia</option>
                  <option value="Seychelles">Seychelles</option>
                  <option value="Sierra Leone">Sierra Leone</option>
                  <option value="Singapore">Singapore</option>
                  <option value="Slovakia">Slovakia</option>
                  <option value="Slovenia">Slovenia</option>
                  <option value="Solomon Islands">Solomon Islands</option>
                  <option value="Somalia">Somalia</option>
                  <option value="South Africa">South Africa</option>
                  <option value="South Georgia and The South Sandwich Islands">South Georgia and The South Sandwich Islands</option>
                  <option value="Spain">Spain</option>
                  <option value="Sri Lanka">Sri Lanka</option>
                  <option value="Sudan">Sudan</option>
                  <option value="Suriname">Suriname</option>
                  <option value="Svalbard and Jan Mayen">Svalbard and Jan Mayen</option>
                  <option value="Swaziland">Swaziland</option>
                  <option value="Sweden">Sweden</option>
                  <option value="Switzerland">Switzerland</option>
                  <option value="Syrian Arab Republic">Syrian Arab Republic</option>
                  <option value="Taiwan">Taiwan</option>
                  <option value="Tajikistan">Tajikistan</option>
                  <option value="Tanzania, United Republic of">Tanzania, United Republic of</option>
                  <option value="Thailand">Thailand</option>
                  <option value="Timor-leste">Timor-leste</option>
                  <option value="Togo">Togo</option>
                  <option value="Tokelau">Tokelau</option>
                  <option value="Tonga">Tonga</option>
                  <option value="Trinidad and Tobago">Trinidad and Tobago</option>
                  <option value="Tunisia">Tunisia</option>
                  <option value="Turkey">Turkey</option>
                  <option value="Turkmenistan">Turkmenistan</option>
                  <option value="Turks and Caicos Islands">Turks and Caicos Islands</option>
                  <option value="Tuvalu">Tuvalu</option>
                  <option value="Uganda">Uganda</option>
                  <option value="Ukraine">Ukraine</option>
                  <option value="United Arab Emirates">United Arab Emirates</option>
                  <option value="United Kingdom">United Kingdom</option>
                  <option value="United States">United States</option>
                  <option value="United States Minor Outlying Islands">United States Minor Outlying Islands</option>
                  <option value="Uruguay">Uruguay</option>
                  <option value="Uzbekistan">Uzbekistan</option>
                  <option value="Vanuatu">Vanuatu</option>
                  <option value="Venezuela">Venezuela</option>
                  <option value="Viet Nam">Viet Nam</option>
                  <option value="Virgin Islands, British">Virgin Islands, British</option>
                  <option value="Virgin Islands, U.S.">Virgin Islands, U.S.</option>
                  <option value="Wallis and Futuna">Wallis and Futuna</option>
                  <option value="Western Sahara">Western Sahara</option>
                  <option value="Yemen">Yemen</option>
                  <option value="Zambia">Zambia</option>
                  <option value="Zimbabwe">Zimbabwe</option>
                </select>
              </div>
            </div>
            <div class="form-row">
              <div class="form-group col">
                <input type="email" class="form-control" placeholder="Email" />
              </div>
            </div>
            <div class="form-row">
              <div class="form-group col">
                <input type="text" class="message-box form-control" placeholder="Message" />
              </div>
            </div>
            <div class="btn_box">
              <button>
                SEND
              </button>
            </div>
          </form>
        </div>
      </div>
      <div class="col-md-6 px-0">
        <div class="map_container">
          <div class="map">
            <iframe class="map-embed" src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3961.496947536269!2d80.00405217456922!3d6.830861119516171!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3ae251f64f04abe9%3A0x5bd6da2580959a1!2sAMK%20Foods%20(Pvt)%20Ltd!5e0!3m2!1sen!2slk!4v1696747768666!5m2!1sen!2slk" width="100%" height="100%" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>
<!-- end contact section -->

<!-- client section -->
<!-- <section class="client_section layout_padding">
  <div class="container">
    <div class="heading_container heading_center">
      <h2>
        Testimonial
      </h2>
    </div>
    <div class="row">
      <div class="col-md-9 mx-auto">
        <div id="customCarousel2" class="carousel slide" data-ride="carousel">
          <div class="row">
            <div class="col-md-11">
              <div class="carousel-inner">
                <div class="carousel-item active">
                  <div class="box">
                    <div class="client_id">
                      <div class="img-box">
                        <img src="images/client.jpg" alt="" />
                      </div>
                      <h5>
                        Alex Jonson
                      </h5>
                    </div>
                    <div class="detail-box">
                      <p>
                        ipsum dolor sit amet, consectetur adipiscing elit,
                        sed do eiusmod tempor incididunt ut labore et dolore
                        magna aliqua. Ut enim ad minim veniam, quis nostrud
                        exercitation ullamco laboris nisi ut aliquip ex ea
                        commodo consequat. Duis aute irure dolor in
                        reprehenderit in voluptate velit
                      </p>
                    </div>
                  </div>
                </div>
                <div class="carousel-item">
                  <div class="box">
                    <div class="client_id">
                      <div class="img-box">
                        <img src="images/client.jpg" alt="" />
                      </div>
                      <h5>
                        Alex Jonson
                      </h5>
                    </div>
                    <div class="detail-box">
                      <p>
                        ipsum dolor sit amet, consectetur adipiscing elit,
                        sed do eiusmod tempor incididunt ut labore et dolore
                        magna aliqua. Ut enim ad minim veniam, quis nostrud
                        exercitation ullamco laboris nisi ut aliquip ex ea
                        commodo consequat. Duis aute irure dolor in
                        reprehenderit in voluptate velit
                      </p>
                    </div>
                  </div>
                </div>
                <div class="carousel-item">
                  <div class="box">
                    <div class="client_id">
                      <div class="img-box">
                        <img src="images/client.jpg" alt="" />
                      </div>
                      <h5>
                        Alex Jonson
                      </h5>
                    </div>
                    <div class="detail-box">
                      <p>
                        ipsum dolor sit amet, consectetur adipiscing elit,
                        sed do eiusmod tempor incididunt ut labore et dolore
                        magna aliqua. Ut enim ad minim veniam, quis nostrud
                        exercitation ullamco laboris nisi ut aliquip ex ea
                        commodo consequat. Duis aute irure dolor in
                        reprehenderit in voluptate velit
                      </p>
                    </div>
                  </div>
                </div>
              </div>
            </div>
            <div class="col-md-1">
              <ol class="carousel-indicators">
                <li data-target="#customCarousel2" data-slide-to="0" class="active"></li>
                <li data-target="#customCarousel2" data-slide-to="1"></li>
                <li data-target="#customCarousel2" data-slide-to="2"></li>
              </ol>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section> -->
<!-- end client section -->

<!-- info section -->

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
                      Call +94 112855634 / +94 112892215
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
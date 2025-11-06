@include('front.includes.header')
{{-- <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" /> --}}
<style>
    .body_content {
    background-color: #fafafa;
}
header.nav-homepage-style{
  background-color: #ffffff;
}
.ovh {
  overflow: inherit;
}

.ovv {
  overflow: inherit;
}
    /* LEFT CONTENT */
    .main-content {
      background-color: #fff;
      position: relative;
      border: 1px solid #eee;
      border-radius: 10px;
      padding: 20px 30px;
      
    }

    /* Sticky section header */
    .sticky-header {
    position: sticky;
    top: 92px;
    background: white;
    z-index: 2;
    padding-bottom: 10px;
    border-bottom: 1px solid #eee;
    /* background-color: red; */
    padding-top: 20px;
}

    .sticky-header h3 {
      font-weight: 600;
      margin-bottom: 10px;
    }

    /* Category Tabs */
    .category-tabs-packages {
      /* display: flex;
      gap: 10px;
      overflow-x: auto;
      padding-bottom: 10px; */

      display: flex;
    flex-wrap: wrap;
    gap: 10px;
    background: #fff;
    border-bottom: 1px solid #e1e1e1;
    padding: 12px;
    transition: all 0.3s 
ease;
    align-items: center;
      
    }

    .category-tabs-packages button {
      background: #f6f6f6;
      border: none;
      border-radius: 25px;
      padding: 8px 20px;
      font-weight: 500;
      cursor: pointer;
      transition: 0.3s;
      white-space: nowrap;
    }

    .category-tabs-packages button.active {
      background: #00aaff;
      color: #fff;
    }

    .category-tabs-packages.carousel-active {
  display: flex;
  flex-wrap: nowrap; /* important */
  overflow-x: auto;  /* horizontal scroll */
  scroll-behavior: smooth;
  gap: 10px;
  padding-right: 40px; /* space for right arrow */
  position: relative;
}

.carousel-arrow {
  position: absolute;
  top: 50%;
  transform: translateY(-50%);
  z-index: 10;
  background: #00aaff;
  color: #fff;
  border: none;
  border-radius: 50%;
  width: 28px;
  height: 28px;
  cursor: pointer;
  font-size: 18px;
  line-height: 28px;
}

.left-arrow { left: 0; }
.right-arrow { right: 0; }
.carousel-arrow.left-arrow{
  top: 95px;
    left: -21px;
}
.carousel-arrow.right-arrow{
    top: 95px;
    right: -24px;
}

/* Hide scrollbar when slider is active */
.category-tabs-packages.carousel-active {
  display: flex;
  flex-wrap: nowrap;
  overflow-x: auto;
  scroll-behavior: smooth;
  gap: 10px;
  padding-right: 40px;
  position: relative;
}

/* Hide scrollbar visually but keep scroll function */
.category-tabs-packages.carousel-active::-webkit-scrollbar {
  display: none;
}
.category-tabs-packages.carousel-active {
  -ms-overflow-style: none; /* IE/Edge */
  scrollbar-width: none; /* Firefox */
}

/* Hide arrows initially */
.carousel-arrow {
  opacity: 0;
  pointer-events: none;
  transition: opacity 0.3s ease;
}

/* Show arrows when sticky active */
.sticky-header.active .carousel-arrow {
  opacity: 1;
  pointer-events: auto;
}

    /* Section styling */
    .section-packages {
      margin-bottom: 60px;
      scroll-margin-top: 130px; /* account for fixed + sticky headers */
    }

    .section-packages h4 {
      font-weight: 600;
      margin-bottom: 20px;
    }

    /* .item-card {
      display: flex;
      align-items: center;
      gap: 15px;
      border-bottom: 1px solid #eee;
      padding: 15px 0;
    } */

    /* .item-card img {
      width: 100px;
      border-radius: 8px;
    } */

    /* .item-card .info {
      flex: 1;
    } */

    .price {
      font-weight: 600;
      color: #00aaff;
    }

    .addbutton {
      background: #00aaff;
      color: #fff;
      border: none;
      padding: 8px 16px;
      border-radius: 20px;
      cursor: pointer;
      font-weight: 500;
      transition: 0.3s;
      float: right;
    }

    .addbutton:hover {
      background: #008fd6;
    }

    /* RIGHT SIDE SUMMARY */
    .booking-summary-packages {
      flex: 0 0 30%;
      position: relative;
    }

    .summary-box-packages {
      position: sticky;
      top: 110px; /* align with fixed header */
      background: #ffffff;
      border-radius: 15px;
      padding: 25px;
      box-shadow: 0 4px 10px rgba(0,0,0,0.05);
      border: 1px solid #ddd;
          padding:10px 25px;
    }

    /* Step system */
    .step-content { display: none; }
    .step-content.active { display: block; }
    .step-buttons { margin-top: 20px; display: flex; justify-content: space-between; gap:10px; }



    /* .booking-step {
  border: 1px solid #e5e5e5;
  border-radius: 12px;
  padding: 20px;
  background: #fff;
  max-width: 650px;
  margin: 0 auto;
  font-family: 'Poppins', sans-serif;
} */

.booking-step h5 {
  font-weight: 600;
  font-size: 16px;
  margin-bottom: 12px;
}

/* Date slider */
.date-slider-wrapper {
  display: flex;
  align-items: center;
  position: relative;
}

.arrow {
  background: none;
  border: none;
  font-size: 22px;
  cursor: pointer;
  color: #333;
  width: 40px;
  height: 40px;
  border-radius: 50%;
  transition: 0.3s;
}
.arrow:hover {
  background: #f4f4f4;
}

.date-slider {
  display: flex;
  gap: 10px;
  overflow-x: auto;
  flex: 1;
  scroll-behavior: smooth;
  scrollbar-width: none;
}
.date-slider::-webkit-scrollbar {
  display: none;
}

.date-item {
  position: relative;
  border: 2px solid #0052ff;
  border-radius: 40px;
  padding: 10px 12px;
  text-align: center;
  cursor: pointer;
  flex-shrink: 0;
  width: 45px;
  transition: 0.3s;
  margin-top: 10px;
}
.date-item .day {
  font-size: 14px;
  color: #333;
}
.date-item .num {
  font-weight: 600;
  color: #333;
}
.date-item.active {
  background: #0052ff;
  color: #fff;
}
.date-item.active .day,
.date-item.active .num {
  color: #fff;
}
.price-badge {
  position: absolute;
  top: -8px;
  left: 50%;
  transform: translateX(-50%);
  background: #FFD500; /* bright yellow */
  color: #000;
  font-size: 10px;
  font-weight: 600;
  padding: 1px 6px 2px 6px;
  border-radius: 6px;
  line-height: 1.2;
  white-space: nowrap;
  box-shadow: 0 1px 2px rgba(0,0,0,0.1);
}

/* Time buttons */
.time-grid {
  display: grid;
  grid-template-columns: repeat(2, 1fr);
  gap: 10px;
  margin-top: 15px;
}

.time-grid button {
  border: 2px solid #0052ff;
  background: transparent;
  color: #0052ff;
  border-radius: 40px;
  padding: 10px;
  font-weight: 500;
  font-size: 15px;
  cursor: pointer;
  transition: 0.3s;
}

.time-grid button:hover,
.time-grid button.active {
  background: #0052ff;
  color: #fff;
}

.fullrow{
  border-bottom: 1px solid #eee;
    padding-bottom: 17px;
    padding-top: 17px;
}


@media (max-width: 767px) {
  /* Your responsive styles here */
  .booking-summary-packages{
    display: none;
  }
}




.addon-card {
    min-width: 200px;
    background: #fff;
    border-radius: 10px;
    padding: 10px;
    box-shadow: 0 2px 5px rgba(0,0,0,0.1);
    text-align: center;
}

.addon-card img {
    width: 100%;
    border-radius: 10px;
}

.price {
    font-weight: bold;
    margin-top: 5px;
}

.old-price {
    text-decoration: line-through;
    color: gray;
    font-weight: normal;
    margin-left: 5px;
}

.add-btn {
    background: #00bfff;
    color: white;
    border: none;
    border-radius: 5px;
    padding: 5px 15px;
    margin-top: 10px;
    cursor: pointer;
}

.left-summary-total {
    background-color: #0040E6;
    color: #fff;
    /* padding: 13px 0; */
    border-radius: 11px;
    width: 50%;
    margin: 0 auto;
    justify-content: center;
    gap: 10px;
}

.servicedetail_heading{
    font-size: 15px;
    margin-bottom: 0;
}
.font-weight-bold-summary {
    font-weight: 1000;
}
.sm-summary {
    /* max-width: 65%; */
    text-align: right;
    color: #0040E6;
}
.underline {
    border: 1px solid #707070;
    border-style: dashed;
    color: #707070;
    display: inline-block;
    width: 100%;
    margin: 10px 0;
}
  </style>
<section class="our-register">
    <div class="container">
        
             <div class="row">
                <div class="col-lg-8 col-md-12 sol-sm-12">
                    <div class="main-content" id="mainContent">

                    <div class="step-content active" id="step1">
                        <div class="sticky-header" id="stickyHeader">
                        <h3><strong>Deep Cleaning</strong></h3>
                        <button class="carousel-arrow left-arrow">&#8249;</button>
    <button class="carousel-arrow right-arrow">&#8250;</button>
                        <div class="category-tabs-packages" id="categoryTabsPackages">
                        <button class="active" data-target="sofa">Sofa</button>
                        <button data-target="mattress">Mattress</button>
                        <button data-target="carpet">Carpet</button>
                        <button data-target="curtain">Curtain</button>
                        <button data-target="combo">Combos</button>
                        <button data-target="combo1">Combos1</button>
                        <button data-target="combo2">Combos2</button>
                        <button data-target="combo3">Combos3</button>
                        <button data-target="combo4">Combos4</button>
                        <button data-target="combo5">Combos5</button>
                        </div>
                    </div>
                    <div id="sofa" class="section-packages">
                        <h4>Sofa Cleaning</h4>
                        <div class="row fullrow">
                          <div class="col-md-4 col-sm-2 col-lg-2 ">
                            <img src="http://localhost/vendorcitybeta/public/upload/packages/large/1748926157-1 SEAT - SOFA.png" alt="Sofa">
                          </div>
                          <div class="col-md-8 col-sm-10 col-lg-10 ">
                              <div class="row">
                                <div class="col-md-12 col-sm-12 col-lg-12">
                                    <div class="info">
                                        <strong>3 Seater Sofa</strong>
                                        <p>Expert cleaning, stains removed & freshness restored</p>
                                        
                                    </div>
                                </div>
                              </div>
                              <div class="row">
                                <div class="col-md-6 col-sm-6 col-lg-6">
                                      <div class="price">AED 137</div>
                                </div>
                                <div class="col-md-6 col-sm-6 col-lg-6">
                                    <button class="addbutton">Add +</button>
                                </div>
                              </div>

                          </div>
                        </div>
                        <div class="row fullrow">
                          <div class="col-md-4 col-sm-2 col-lg-2 ">
                            <img src="http://localhost/vendorcitybeta/public/upload/packages/large/1748926157-1 SEAT - SOFA.png" alt="Sofa">
                          </div>
                          <div class="col-md-8 col-sm-10 col-lg-10 ">
                              <div class="row">
                                <div class="col-md-12 col-sm-12 col-lg-12">
                                    <div class="info">
                                        <strong>2 Seater Sofa</strong>
                                        <p>Expert cleaning, stains removed & freshness restored</p>
                                        
                                    </div>
                                </div>
                              </div>
                              <div class="row">
                                <div class="col-md-6 col-sm-6 col-lg-6">
                                      <div class="price">AED 137</div>
                                </div>
                                <div class="col-md-6 col-sm-6 col-lg-6">
                                    <button class="addbutton">Add +</button>
                                </div>
                              </div>

                          </div>
                        </div>
                        
                    </div>

                    <div id="mattress" class="section-packages">
                        <h4>Mattress Cleaning</h4>
                        <div class="row">
                          <div class="col-md-4 col-sm-2 col-lg-2 ">
                            <img src="http://localhost/vendorcitybeta/public/upload/packages/large/1748926157-1 SEAT - SOFA.png" alt="Sofa">
                          </div>
                          <div class="col-md-8 col-sm-10 col-lg-10 ">
                              <div class="row">
                                <div class="col-md-12 col-sm-12 col-lg-12">
                                    <div class="info">
                                        <strong>3 Seater Sofa</strong>
                                        <p>Expert cleaning, stains removed & freshness restored</p>
                                        
                                    </div>
                                </div>
                              </div>
                              <div class="row">
                                <div class="col-md-6 col-sm-6 col-lg-6">
                                      <div class="price">AED 137</div>
                                </div>
                                <div class="col-md-6 col-sm-6 col-lg-6">
                                    <button class="addbutton">Add +</button>
                                </div>
                              </div>

                          </div>
                        </div>
                    </div>

                    <div id="carpet" class="section-packages">
                        <h4>Carpet Cleaning</h4>
                        <div class="row">
                          <div class="col-md-4 col-sm-2 col-lg-2 ">
                            <img src="http://localhost/vendorcitybeta/public/upload/packages/large/1748926157-1 SEAT - SOFA.png" alt="Sofa">
                          </div>
                          <div class="col-md-8 col-sm-10 col-lg-10 ">
                              <div class="row">
                                <div class="col-md-12 col-sm-12 col-lg-12">
                                    <div class="info">
                                        <strong>3 Seater Sofa</strong>
                                        <p>Expert cleaning, stains removed & freshness restored</p>
                                        
                                    </div>
                                </div>
                              </div>
                              <div class="row">
                                <div class="col-md-6 col-sm-6 col-lg-6">
                                      <div class="price">AED 137</div>
                                </div>
                                <div class="col-md-6 col-sm-6 col-lg-6">
                                    <button class="addbutton">Add +</button>
                                </div>
                              </div>

                          </div>
                        </div>
                    </div>

                    <div id="curtain" class="section-packages">
                        <h4>Curtain Cleaning</h4>
                        <div class="row">
                          <div class="col-md-4 col-sm-2 col-lg-2 ">
                            <img src="http://localhost/vendorcitybeta/public/upload/packages/large/1748926157-1 SEAT - SOFA.png" alt="Sofa">
                          </div>
                          <div class="col-md-8 col-sm-10 col-lg-10 ">
                              <div class="row">
                                <div class="col-md-12 col-sm-12 col-lg-12">
                                    <div class="info">
                                        <strong>3 Seater Sofa</strong>
                                        <p>Expert cleaning, stains removed & freshness restored</p>
                                        
                                    </div>
                                </div>
                              </div>
                              <div class="row">
                                <div class="col-md-6 col-sm-6 col-lg-6">
                                      <div class="price">AED 137</div>
                                </div>
                                <div class="col-md-6 col-sm-6 col-lg-6">
                                    <button class="addbutton">Add +</button>
                                </div>
                              </div>

                          </div>
                        </div>
                    </div>

                    <div id="combo" class="section-packages">
                        <h4>Combo Cleaning</h4>
                        <div class="row">
                          <div class="col-md-4 col-sm-2 col-lg-2 ">
                            <img src="http://localhost/vendorcitybeta/public/upload/packages/large/1748926157-1 SEAT - SOFA.png" alt="Sofa">
                          </div>
                          <div class="col-md-8 col-sm-10 col-lg-10 ">
                              <div class="row">
                                <div class="col-md-12 col-sm-12 col-lg-12">
                                    <div class="info">
                                        <strong>3 Seater Sofa</strong>
                                        <p>Expert cleaning, stains removed & freshness restored</p>
                                        
                                    </div>
                                </div>
                              </div>
                              <div class="row">
                                <div class="col-md-6 col-sm-6 col-lg-6">
                                      <div class="price">AED 137</div>
                                </div>
                                <div class="col-md-6 col-sm-6 col-lg-6">
                                    <button class="addbutton">Add +</button>
                                </div>
                              </div>

                          </div>
                        </div>
                    </div><div id="combo1" class="section-packages">
                        <h4>Combo Cleaning 1</h4>
                        <div class="row">
                          <div class="col-md-4 col-sm-2 col-lg-2 ">
                            <img src="http://localhost/vendorcitybeta/public/upload/packages/large/1748926157-1 SEAT - SOFA.png" alt="Sofa">
                          </div>
                          <div class="col-md-8 col-sm-10 col-lg-10 ">
                              <div class="row">
                                <div class="col-md-12 col-sm-12 col-lg-12">
                                    <div class="info">
                                        <strong>3 Seater Sofa</strong>
                                        <p>Expert cleaning, stains removed & freshness restored</p>
                                        
                                    </div>
                                </div>
                              </div>
                              <div class="row">
                                <div class="col-md-6 col-sm-6 col-lg-6">
                                      <div class="price">AED 137</div>
                                </div>
                                <div class="col-md-6 col-sm-6 col-lg-6">
                                    <button class="addbutton">Add +</button>
                                </div>
                              </div>

                          </div>
                        </div>
                    </div>
                    <div id="combo2" class="section-packages">
                        <h4>Combo Cleaning 2</h4>
                        <div class="row">
                          <div class="col-md-4 col-sm-2 col-lg-2 ">
                            <img src="http://localhost/vendorcitybeta/public/upload/packages/large/1748926157-1 SEAT - SOFA.png" alt="Sofa">
                          </div>
                          <div class="col-md-8 col-sm-10 col-lg-10 ">
                              <div class="row">
                                <div class="col-md-12 col-sm-12 col-lg-12">
                                    <div class="info">
                                        <strong>3 Seater Sofa</strong>
                                        <p>Expert cleaning, stains removed & freshness restored</p>
                                        
                                    </div>
                                </div>
                              </div>
                              <div class="row">
                                <div class="col-md-6 col-sm-6 col-lg-6">
                                      <div class="price">AED 137</div>
                                </div>
                                <div class="col-md-6 col-sm-6 col-lg-6">
                                    <button class="addbutton">Add +</button>
                                </div>
                              </div>

                          </div>
                        </div>
                    </div><div id="combo3" class="section-packages">
                        <h4>Combo Cleaning 3</h4>
                        <div class="row">
                          <div class="col-md-4 col-sm-2 col-lg-2 ">
                            <img src="http://localhost/vendorcitybeta/public/upload/packages/large/1748926157-1 SEAT - SOFA.png" alt="Sofa">
                          </div>
                          <div class="col-md-8 col-sm-10 col-lg-10 ">
                              <div class="row">
                                <div class="col-md-12 col-sm-12 col-lg-12">
                                    <div class="info">
                                        <strong>3 Seater Sofa</strong>
                                        <p>Expert cleaning, stains removed & freshness restored</p>
                                        
                                    </div>
                                </div>
                              </div>
                              <div class="row">
                                <div class="col-md-6 col-sm-6 col-lg-6">
                                      <div class="price">AED 137</div>
                                </div>
                                <div class="col-md-6 col-sm-6 col-lg-6">
                                    <button class="addbutton">Add +</button>
                                </div>
                              </div>

                          </div>
                        </div>
                    </div><div id="combo4" class="section-packages">
                        <h4>Combo Cleaning 4</h4>
                        <div class="row">
                          <div class="col-md-4 col-sm-2 col-lg-2 ">
                            <img src="http://localhost/vendorcitybeta/public/upload/packages/large/1748926157-1 SEAT - SOFA.png" alt="Sofa">
                          </div>
                          <div class="col-md-8 col-sm-10 col-lg-10 ">
                              <div class="row">
                                <div class="col-md-12 col-sm-12 col-lg-12">
                                    <div class="info">
                                        <strong>3 Seater Sofa</strong>
                                        <p>Expert cleaning, stains removed & freshness restored</p>
                                        
                                    </div>
                                </div>
                              </div>
                              <div class="row">
                                <div class="col-md-6 col-sm-6 col-lg-6">
                                      <div class="price">AED 137</div>
                                </div>
                                <div class="col-md-6 col-sm-6 col-lg-6">
                                    <button class="addbutton">Add +</button>
                                </div>
                              </div>

                          </div>
                        </div>
                    </div><div id="combo5" class="section-packages">
                        <h4>Combo Cleaning 5</h4>
                       <div class="row">
                          <div class="col-md-4 col-sm-2 col-lg-2 ">
                            <img src="http://localhost/vendorcitybeta/public/upload/packages/large/1748926157-1 SEAT - SOFA.png" alt="Sofa">
                          </div>
                          <div class="col-md-8 col-sm-10 col-lg-10 ">
                              <div class="row">
                                <div class="col-md-12 col-sm-12 col-lg-12">
                                    <div class="info">
                                        <strong>3 Seater Sofa</strong>
                                        <p>Expert cleaning, stains removed & freshness restored</p>
                                        
                                    </div>
                                </div>
                              </div>
                              <div class="row">
                                <div class="col-md-6 col-sm-6 col-lg-6">
                                      <div class="price">AED 137</div>
                                </div>
                                <div class="col-md-6 col-sm-6 col-lg-6">
                                    <button class="addbutton">Add +</button>
                                </div>
                              </div>

                          </div>
                        </div>
                    </div>
                    <div class="step-buttons">
                    <span></span>
                    <button class="btn btn-primary" onclick="nextStep(2)">Next</button>
                    </div>
                    </div>


                    <!-- Step 2: Add-ons -->
                    <div class="step-content" id="step2">
                        <h3>Step 2: Add-ons</h3>
                        <div class="row">
                          <div class="col-lg-12">
                            <div id="addons-slider" class="splide">
                              <div class="splide__track">
                                <ul class="splide__list">
                                   <li class="splide__slide text-center" >
                                      <div class="addon-card">
                                         <img src="http://localhost/vendorcitybeta/public/upload/packages/large/1748926157-1 SEAT - SOFA.png" alt="Sofa">
                                          <h4>test 1</h4>
                                          <p>11111111111</p>
                                          <a href="" class="learn-more">Learn more</a>
                                          <div class="price">
                                              AED 500
                                              <span class="old-price">AED 600</span>
                                          </div>
                                          <button class="add-btn">Add +</button>
                                      </div>
                                   </li>
                                   <li class="splide__slide text-center" >
                                      <div class="addon-card">
                                         <img src="http://localhost/vendorcitybeta/public/upload/packages/large/1748926157-1 SEAT - SOFA.png" alt="Sofa">
                                          <h4>test 2</h4>
                                          <p>222222222222</p>
                                          <a href="" class="learn-more">Learn more</a>
                                          <div class="price">
                                              AED 500
                                              <span class="old-price">AED 600</span>
                                          </div>
                                          <button class="add-btn">Add +</button>
                                      </div>
                                   </li>
                                   <li class="splide__slide text-center" >
                                      <div class="addon-card">
                                         <img src="http://localhost/vendorcitybeta/public/upload/packages/large/1748926157-1 SEAT - SOFA.png" alt="Sofa">
                                          <h4>test 3</h4>
                                          <p>222222222222</p>
                                          <a href="" class="learn-more">Learn more</a>
                                          <div class="price">
                                              AED 500
                                              <span class="old-price">AED 600</span>
                                          </div>
                                          <button class="add-btn">Add +</button>
                                      </div>
                                   </li>
                                   <li class="splide__slide text-center" >
                                      <div class="addon-card">
                                         <img src="http://localhost/vendorcitybeta/public/upload/packages/large/1748926157-1 SEAT - SOFA.png" alt="Sofa">
                                          <h4>test 4</h4>
                                          <p>222222222222</p>
                                          <a href="" class="learn-more">Learn more</a>
                                          <div class="price">
                                              AED 500
                                              <span class="old-price">AED 600</span>
                                          </div>
                                          <button class="add-btn">Add +</button>
                                      </div>
                                   </li>
                                </ul>
                              </div>
                            </div>
                          </div>
                        </div>
                        
                        <div class="step-buttons">
                        <button class="btn btn-secondary" onclick="prevStep(1)">Back</button>
                        <button class="btn btn-primary" onclick="nextStep(3)">Next</button>
                        </div>
                    </div>

                    <!-- Step 3: Date & Address -->
                    <div class="step-content" id="step3">
                        <h3>Step 3: Date & Address</h3>
                        <div class="booking-step">
                          <h5>When would you like your service?</h5>

                          <div class="date-slider-wrapper">
                            <button class="arrow left">&lt;</button>

                            <div class="date-slider" id="dateSlider"></div>

                            <button class="arrow right">&gt;</button>
                          </div>

                          <h5>What time would you like us to start?</h5>
                          <div class="time-grid">
                            <button>8:00 AM – 8:30 AM</button>
                            <button>9:00 AM – 9:30 AM</button>
                            <button>10:00 AM – 10:30 AM</button>
                            <button>11:00 AM – 11:30 AM</button>
                            <button>12:00 PM – 12:30 PM</button>
                            <button>1:00 PM – 1:30 PM</button>
                          </div>
                        </div>
                        <div class="step-buttons">
                        <button class="btn btn-secondary" onclick="prevStep(2)">Back</button>
                        <button class="btn btn-primary" onclick="nextStep(4)">Next</button>
                        </div>
                    </div>

                    <!-- Step 4: Payment -->
                    <div class="step-content" id="step4">
                        <h3>Step 4: Payment</h3>
                        <p>Total: <strong>AED 0.00</strong></p>
                        <div class="step-buttons">
                        <button class="btn btn-secondary" onclick="prevStep(3)">Back</button>
                        <button class="btn btn-primary" onclick="nextStep(5)">Next</button>
                        </div>
                    </div>

                    <!-- Step 5: Final Summary -->
                    <div class="step-content" id="step5">
                        <h3>Step 5: Summary</h3>
                        <p><strong>Packages:</strong> Sofa Cleaning + Add-ons</p>
                        <p><strong>Date & Address:</strong> 12/11/2025, Downtown Dubai</p>
                        <p><strong>Total:</strong> AED 0.00</p>
                        <div class="step-buttons">
                        <button class="btn btn-secondary" onclick="prevStep(4)">Back</button>
                        <button class="btn btn-success">Confirm Booking</button>
                        </div>
                    </div>

                    
                </div>
                </div>
                <div class="col-lg-4 col-md-12 sol-sm-12">
                    <div class="booking-summary-packages">
                        <div class="summary-box-packages">
                            <div class="d-flex justify-content-center mt-2 is-r font-weight-bold-summary">
                              <h5>Total to pay</h5>
                            </div>
                            <div class="left-summary-total d-flex mb-2">
                              <div class="cross_amount_div" >                  
                                <strong >AED <span id="cross_amount" style="text-decoration: line-through;">150</span></strong>
                              </div>
                                <strong >AED <span id="total_to_pay_charge_replace">120</span></strong>
                            </div>
                            <div class="font-weight-bold-summary h5 servicedetail_heading">Service Details</div>
                            <div class="d-flex justify-content-between subheadingdev">
                              <div>Service</div>
                              <div class="font-weight-bold sm-summary"> 
                                Deep Cleaning
                              </div>
                            </div>
                            <div class="d-flex justify-content-between subheadingdev">
                              <div>Date & Time</div>
                              <div class="font-weight-bold sm-summary"> 
                                <span id="date_replace">8 November 2025</span></br>
                                <span id="time_replace">9:00 AM - 9:30 AM</span>
                              </div>
                            </div>
                            <div class="d-flex justify-content-between subheadingdev">
                                <div>Address</div>
                                <div class="font-weight-bold sm-summary"> 
                                  <span id="address_replace">
                                    11, Financial Center street, Downtown Dubai, Downtown Dubai, Dubai
                                  </span>
                                </div>
                            </div>
                            <span class="underline"></span>
                            <div id="cart_item_list">
                              <div class="d-flex justify-content-between">
                                <div>3 Seater * 1 
                                  <a href="javascript:void(0)" onclick="remove_to_cart_book_now(); return false;">
                                    <span class="flaticon-delete"></span>
                                  </a>
                                </div>
                                <div class="font-weight-bold sm-summary">
                                  <span id="frequency_left_summary_replace">
                                      AED 500
                                  </span>
                                </div>
                            </div>
                            </div>
                            {{-- <p>11, Financial Center Street<br>Downtown Dubai, Dubai</p>
                            <p><strong>Service:</strong> Furniture Cleaning</p>
                            <hr>
                            <h5><strong>Payment Summary</strong></h5>
                            <p>Total: <strong>AED 0.00</strong></p>
                            <button class="btn btn-warning w-100 mt-3">Next</button> --}}
                        </div>
                    </div>
                </div>
             </div>
            
        
    </div>
</section>
@include('front.includes.footer')  

<script>

    function nextStep(step) {
      document.querySelectorAll('.step-content').forEach(el => el.classList.remove('active'));
      document.getElementById('step' + step).classList.add('active');
    }
    function prevStep(step) {
      document.querySelectorAll('.step-content').forEach(el => el.classList.remove('active'));
      document.getElementById('step' + step).classList.add('active');
    }

    

    $(function () {
    var footer = $('.footer-style1');
    var sidebar = $('.booking-summary-packages');
    var sidebarInitialTop = sidebar.offset().top;
    var sidebarInitialWidth = sidebar.outerWidth();

    function updateSidebar() {
        var scrollTop = $(window).scrollTop();
        var windowHeight = $(window).height();
        var footerTop = footer.offset().top;
        var sidebarHeight = sidebar.outerHeight(true);
        var headerHeight = $('header').outerHeight() || 0; // Main header
        var stickyHeaderHeight = $('#stickyHeader').outerHeight() || 0;

        var totalTopOffset = headerHeight + stickyHeaderHeight - 120; // 20px padding

        var sidebarBottom = scrollTop + sidebarHeight + totalTopOffset;

        if (scrollTop + totalTopOffset > sidebarInitialTop) {
            if (sidebarBottom >= footerTop) {
                var offset = footerTop - sidebarHeight - 20; 
                sidebar.css({
                    position: 'absolute',
                    top: offset + 'px',
                    bottom: 'auto',
                    width: sidebarInitialWidth + 'px'
                });
            } else {
                sidebar.css({
                    position: 'fixed',
                    top: totalTopOffset + 'px',
                    bottom: 'auto',
                    width: sidebarInitialWidth + 'px'
                });
            }
        } else {
            sidebar.css({
                position: 'static',
                top: '',
                bottom: '',
                width: ''
            });
        }
    }

    $(window).on('scroll resize', updateSidebar);

    // Update on step change
    function observeStepChange() {
        $('.step-content').on('transitionend DOMSubtreeModified', updateSidebar);
    }

    observeStepChange();

    // Recalculate width on window resize
    $(window).on('resize', function () {
        sidebarInitialWidth = sidebar.parent().width();
        sidebar.css('width', sidebarInitialWidth + 'px');
        updateSidebar();
    });
});


// var sections = document.querySelectorAll('.section-packages');
//     var tabs = document.querySelectorAll('.category-tabs-packages button');

//     // Highlight category tab on scroll
//     window.addEventListener('scroll', () => {
//       let current = '';
//       sections.forEach(section => {
//         //alert('clicked');
//         const sectionTop = section.offsetTop - 180;
//         if (window.scrollY >= sectionTop) {
//           current = section.getAttribute('id');
//         }
//       });
//       tabs.forEach(tab => {
//         tab.classList.remove('active');
//         if (tab.dataset.target === current) tab.classList.add('active');
//       });

//       const stickyThreshold = 50;
//       if (scrollArea.scrollTop > stickyThreshold && !tabContainer.classList.contains("sticky")) {
//         tabContainer.classList.add("sticky");
//       } else if (scrollArea.scrollTop <= stickyThreshold && tabContainer.classList.contains("sticky")) {
//         tabContainer.classList.remove("sticky");
//       }

//     });

//     // Smooth scroll on category click
//     tabs.forEach(tab => {
//       tab.addEventListener('click', () => {
        
//         const target = document.getElementById(tab.dataset.target);
//         target.scrollIntoView({ behavior: 'smooth' });
//       });
//     });


  </script>

<script>
document.addEventListener('DOMContentLoaded', function () {
  const header = document.getElementById('stickyHeader');
  const tabsContainer = document.getElementById('categoryTabsPackages');
  const leftArrow = document.querySelector('.left-arrow');
  const rightArrow = document.querySelector('.right-arrow');
  const sections = document.querySelectorAll('.section-packages');
  const buttons = tabsContainer.querySelectorAll('button');

  // --- Make sticky behavior dynamic ---
  window.addEventListener('scroll', () => {
    const stickyTop = header.getBoundingClientRect().top;

    // When header reaches top, activate slider mode
    if (stickyTop <= 100) {
      header.classList.add('active');
      tabsContainer.classList.add('carousel-active');
    } else {
      header.classList.remove('active');
      tabsContainer.classList.remove('carousel-active');
    }

    // --- Highlight active tab while scrolling ---
    let current = '';
    sections.forEach(section => {
      const sectionTop = section.offsetTop - 180;
      if (window.scrollY >= sectionTop) {
        current = section.getAttribute('id');
      }
    });

    buttons.forEach(btn => {
      btn.classList.remove('active');
      if (btn.dataset.target === current) btn.classList.add('active');
    });

    // --- Auto-scroll active tab into view when in slider mode ---
    const activeBtn = tabsContainer.querySelector('.active');
    if (tabsContainer.classList.contains('carousel-active') && activeBtn) {
      const btnRect = activeBtn.getBoundingClientRect();
      const containerRect = tabsContainer.getBoundingClientRect();
      if (btnRect.left < containerRect.left + 40 || btnRect.right > containerRect.right - 40) {
        activeBtn.scrollIntoView({ behavior: 'smooth', inline: 'center', block: 'nearest' });
      }
    }
  });

  // --- Left/Right arrow scroll ---
  leftArrow.addEventListener('click', () => {
    tabsContainer.scrollBy({ left: -200, behavior: 'smooth' });
  });

  rightArrow.addEventListener('click', () => {
    tabsContainer.scrollBy({ left: 200, behavior: 'smooth' });
  });

  // --- Smooth scroll on tab click ---
  buttons.forEach(btn => {
    btn.addEventListener('click', () => {
      const targetSection = document.getElementById(btn.dataset.target);
      if (targetSection) {
        window.scrollTo({
          top: targetSection.offsetTop - 150,
          behavior: 'smooth'
        });
      }
      buttons.forEach(b => b.classList.remove('active'));
      btn.classList.add('active');
    });
  });
});
</script>

<script>
document.addEventListener("DOMContentLoaded", function() {
  const slider = document.getElementById("dateSlider");
  const today = new Date();
  const days = ["Su", "Mo", "Tu", "We", "Th", "Fr", "Sa"];

  for (let i = 0; i < 14; i++) {
    const date = new Date(today);
    date.setDate(today.getDate() + i);

    const dayName = days[date.getDay()];
    const dayNum = date.getDate();

    // Check weekend
    const isWeekend = dayName === "Sa" || dayName === "Su";

    // Create date item
    const div = document.createElement("div");
    div.classList.add("date-item");
    if (i === 0) div.classList.add("active"); // first date active

    // Badge for weekend
    if (isWeekend) {
      const badge = document.createElement("span");
      badge.classList.add("price-badge");
      badge.textContent = "+ AED 5";
      div.appendChild(badge);
    }

    // Add content
    const content = document.createElement("div");
    content.classList.add("date-content");
    content.innerHTML = `<div class="day">${dayName}</div><div class="num">${dayNum}</div>`;
    div.appendChild(content);

    // Add click event to activate
    div.addEventListener("click", () => {
      document.querySelectorAll(".date-item").forEach(d => d.classList.remove("active"));
      div.classList.add("active");
    });

    slider.appendChild(div);
  }

  // Arrow scroll
  document.querySelector(".arrow.left").addEventListener("click", () => {
    slider.scrollBy({ left: -150, behavior: "smooth" });
  });
  document.querySelector(".arrow.right").addEventListener("click", () => {
    slider.scrollBy({ left: 150, behavior: "smooth" });
  });
});
</script>
<script src="https://cdn.jsdelivr.net/npm/@splidejs/splide@latest/dist/js/splide.min.js"></script>
<script>
  document.addEventListener('DOMContentLoaded', function () {
        new Splide('#addons-slider', {
            type: 'slide',
            perPage: 3,
            gap: '1rem',
            autoplay: false,
            interval: 3000,
            pagination: false,
            arrows: false,
            breakpoints: {
            768: {
               fixedWidth: '65%',   // Each slide takes 80% of container
                    focus: 0,            // Start slide aligned left
                    gap: '1rem',
                    arrows: false,
            },
            },
        }).mount();
        });
  </script>







    


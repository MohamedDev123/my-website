<?php
 
?>
    <!-- homepage -->
     <div class="swiper mySwiper">
        <div class="swiper-wrapper">
            <!-- Slide 1 -->
            <div class="swiper-slide">
                <img 
                src="./img/banner/back.jpg" 
                alt="Fashion" 
                class="slide-image"
                    loading="lazy"
                >
                <div class="slide-content">
                    <h1 class="slide-title">مجموعة الشتاء الجديدة</h1>
                    <p class="slide-subtitle">خصم 40% على المنتجات المختارة</p>
                    <button class="slide-button">اكتشف المجموعة</button>
                </div>
            </div>
            
            <!-- Slide 2 -->
            <div class="swiper-slide">
                <img 
                src="./img/banner/b16.jpg" 
                alt="Clothes" 
                class="slide-image"
                loading="lazy"
                >
                <div class="slide-content">
                    <h1 class="slide-title">أحدث التصميمات</h1>
                    <p class="slide-subtitle">تصفح أكثر من 1000 منتج جديد</p>
                    <button class="slide-button">تسوق الآن</button>
                </div>
            </div>
            
            <!-- Slide 3 -->
            <div class="swiper-slide">
                <img 
                src="./img/banner/b10.jpg" 
                alt="Shoes" 
                class="slide-image"
                loading="lazy"
                >
                <div class="slide-content">
                    <h1 class="slide-title"> التصميمات الجديدة</h1>
                    <p class="slide-subtitle">أناقة تواكب كل المناسبات</p>
                    <button class="slide-button">عرض التفاصيل</button>
                </div>
            </div>
        </div>
        
        <!-- Pagination -->
        <div class="swiper-pagination"></div>
        
        <!-- Navigation -->
        <div class="swiper-button-next"></div>
        <div class="swiper-button-prev"></div>
    </div>
    
    <!-- Swiper JS -->
    <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
    
   <!-- features -->
   <section id="feature" class="section-p1" >
    <div class="fe-box">
        <img src="img/features/f1.png">
        <h6>free shipping</h6>
    </div>
    <div class="fe-box">
        <img src="img/features/f2.png">
        <h6>Online Order</h6>
    </div>
    <div class="fe-box">
        <img src="img/features/f3.png">
        <h6>Save money</h6>
    </div>
    <div class="fe-box">
        <img src="img/features/f4.png">
        <h6>promotions</h6>
    </div>
    <div class="fe-box">
        <img src="img/features/f5.png">
        <h6>Happy Sell</h6>
    </div>
    <div class="fe-box">
        <img src="img/features/f6.png">
        <h6>F24/7Support</h6>
    </div>
   </section>

   <!-- banner -->
    <section id="banner" class="section-m1">
        <h4>Repair Services</h4>
        <h2>Up to<span>70% off</span> -All Collection -An Unbeatable Offer</h2>
        <button class="normal">Explore More</button>
    </section>

         <!-- product -->
    <section id="product1" class="section-p1">
            <h2 class="title"></h2>
         <div class="box" id="pullover">

<?php while ($pro = mysqli_fetch_assoc($result)) { ?>
    <div class="card">
        <div class="small_card">
            <i class="fa-solid fa-heart"></i>
            <i class="fa fa-shopping-cart" aria-hidden="true"></i>
        </div>

        <div class="image" onclick="window.location.href='sproduct.html';">
            <img src="admin/imag/<?= $pro['image'] ?>" alt="">
        </div>

        <div class="products_text">
            <h2><?= $pro['name'] ?></h2>
            <p>size: <span><?= $pro['description'] ?></span></p>
            <h3>Price: <span>$<?= $pro['price'] ?></span></h3>
            <div class="products_star">
                <i class="fa-solid fa-star"></i>
                <i class="fa-solid fa-star"></i>
                <i class="fa-solid fa-star"></i>
                <i class="fa-solid fa-star"></i>
                <i class="fa-solid fa-star-half-stroke"></i>
            </div>
        </div>
    </div>
<?php } ?>

                
                    </div> 

                </div>
            </section> 











            <section id="banner3">
                <div class="banner-box">
                    <h2>NEW FOOTWEAR COLLECTION</h2>
                    <h3>Spring / Winter 2025</h3>
                </div>
                <div class="banner-box banner-box2">
                    <h2>Sweatshirts</h2>
                    <h3>Trendy Graphic Sweatshirts</h3>
                </div>
                <div class="banner-box banner-box3">
                    <h2>SEASONAL SALE</h2>
                    <h3>Winter Collecton <span>-50% OFF</span></h3>
                </div>
            </section>
                    
                            <!-- newsletter -->
                            <section id="newsletter" class="section-p1 section-m1">
                                <div class="newstext">
                                <h4>Sign Up For Newsletters</h4>
                                <p>Get E-mail updates about our latest shop and <span>Special offers.</span></p>
                               </div> 
                               <div class="from">
                                <input type="text" placeholder="your email address">
                                <button>Sign Up</button>
                               </div>
                            </section>
                           
 
                                    <footer class="section-p1">
                                    <div>
                                        <h1>M4<span>&</span>S</h1>      
                                      <H4>Contact</H4>
                                      <p><strong>Address: </strong> 562 wellington Road, street 32,  Qutour. Tanta </p>
                                      <P><strong>Phone:</strong>20+ 1065214356 /20+ 1025127178 / 20+ 1012471965 </P>
                                      <p><strong>Working Hours:</strong>10:00 pm- 12:00 am </p>
                                     <div class="follow">
                                        <h4>Follow Us</h4>
                                        <div class="icon">
                                            <i class="fab fa-facebook-f"></i>
                                            <i class="fab fa-twitter"></i>
                                            <i class="fab fa-instagram"></i>
                                            <i class="fab fa-pinterest-p"></i>
                                            <i class="fab fa-youtube"></i>
                                        </div>
                                     </div>
                                    </div>
                                    
                                    <div class="col">
                                        <h4>About</h4>
                                        <a href="">About us</a>
                                        <a href="">Delivery Information</a>
                                        <a href="">Privacy Policy</a>
                                        <a href="">Terms & Conditions</a>
                                        <a href="">Contact Us</a>

                                    </div>

                                    <div class="col">
                                        <h4>My Account</h4>
                                        <a href="">Sign In</a>
                                        <a href="">View Cart</a>
                                        <a href="">My Wishlist</a>
                                        <a href="">Track My Order</a>
                                        <a href="">Help</a>

                                    </div>
                                    <div class="col install">
                                    <h4>Install App</h4>
                                    <p>From App Store or Google Play</p>
                                    <div class="row">
                                    <img src="./img/pay/app.jpg">
                                    <img src="./img/pay/play.jpg">
                                    </div>
                                    <P>Secured Payment Gateways </P>
                                    <img src="./img/pay/pay.png">
                                </div>
                            </footer>
                            <script src="script.js"></script>
                        </body>
                        </html>


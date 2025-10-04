
<?php
include("includee/header2.php");

include("admin/fun/connect.php");

$query = "SELECT * FROM products ORDER BY id DESC";
$result = mysqli_query($conn, $query);


?>

    <!-- homepage -->
     <div class="video">
        <div class="video">
            <!-- Slide 1 -->
            <video autoplay muted loop playsinline style="width: 100%; height: auto; object-fit: cover;">
                <source src="./img/sproduct/HOME_DESKTOP16x9.mp4" type="video/mp4">
                Your browser does not support the video tag.
              </video>
            </div>
        </div>
        
   
    
    <!-- Swiper JS -->
    <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
    
   
  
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


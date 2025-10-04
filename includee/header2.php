<?php
include("admin/fun/connect.php")




?>

<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>m4&s</title>
    <meta http-equiv="X-UA-Compatible" content="IE=edge">

    <link rel="shortcut icon" href="image/logo.png">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.1/css/all.min.css" integrity="sha512-KfkfwYDsLkIlwQp6LFnl8zNdLGxu9YAA1QvwINks4PhcElQSvqcyVLLD9aMhXd13uQjoXtEKNosOWaZqXgel0g==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css"/>
    <link rel="stylesheet" href="styl.css">
    
    <!-- <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" /> -->
    
</head>
<body>

<!--  -->
<header id="header">
            <a href="#" class="logo"><h1>m4<span>&</span>s</h1></a>

    <nav>
            <ul id="navbar">
                <li><a class="active" href="index.php">Home</a></li>

                    <li class="down"><a  href="shop.php">shop</a>
                    <ul class="menu">
                         <li><a href="#pullover">pullover</a></li>
                         <li><a href="#sweatshirt">sweatshirt</a></li>
                         <li><a href="#jacket">jacket</a></li>
                         <li><a href="#pants">pants</a></li> 
                     </ul> 
                    </li>
                
                <li><a  href="about.php">About</a></li>
                <li><a  href="contact.php">contact</a></li>
                <li id="lg-bag"><a  href="cart.php"><i class="fa fa-shopping-bag" aria-hidden="true"></i></a></li>
                <a href="" id="close"><i class="fa fa-times"></i></a>
            </ul>
    </nav>
                <div id="mobile">
                    <a  href="cart.php"><i class="fa fa-shopping-bag" ></i></a>
                     <i id="bar" class="fa fa-outdent"></i>
                </div>
                <br>
</header>


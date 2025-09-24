<?php
 include 'components/connection.php' ;
 session_start();

 if (isset($_SESSION['user_id'])){
   $user_id = $_SESSION['user_id'];
}else{
$user_id = '';
}

if(isset($_POST['logout'])){
    session_destroy();
    header("location: login.php");
    
}
?>

<style type="text/css">
    <?php include 'style.css' ; ?>
</style>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0 , maximum-scale=1.0, user-scalable=no">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <link href="https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css" rel="stylesheet">
    <title>Green Coffee - home page</title>

    <style>
    .heart {
    fill: #e63946; /* A nice coffee-friendly red color */
    position: relative;
    width: 30px; /* Slightly smaller for better fit */
    display: inline-block;
    animation: pulse 1s ease infinite;
    margin: 0 5px;
    vertical-align: middle;
}

@keyframes pulse {
    0% { transform: scale(1); }
    50% { transform: scale(1.3); }
    100% { transform: scale(1); }
}
 
 </style>

</head>
<body>
    <?php include 'components/header.php' ; ?>
    <div class="main">

      <section class="home-section">
      <div class="slider">
         <div class="slider__slider slide1">
             <div class="overlay"></div>
             <div class="slide-detail">
                <h1> Lorem ipsum dolor sit </h1>
                <p> Lorem ipsum dolor sit amet consectetur adipisicing elit. ID, cum? corrupti placeat ex </p>
                <a href="view_products.php" class="btn">shop now </a>
             </div>
             <div class="hero-dec-top">   </div>
             <div class="hero-dec-bottom">   </div>
         </div>
          <!-- slide end -->

          <div class="slider__slider slide2">
             <div class="overlay"></div>
             <div class="slide-detail">
                <h1> Welcome to my shop </h1>
                <p> Lorem ipsum dolor sit amet consectetur adipisicing elit. ID, cum? corrupti placeat ex </p>
                <a href="view_products.php" class="btn">shop now </a>
             </div>
             <div class="hero-dec-top">   </div>
             <div class="hero-dec-bottom">   </div>
         </div>
        <!-- slide end -->

        <div class="slider__slider slide3">
             <div class="overlay"></div>
             <div class="slide-detail">
                <h1> Lorem ipsum dolor sit </h1>
                <p> Lorem ipsum dolor sit amet consectetur adipisicing elit. ID, cum? corrupti placeat ex </p>
                <a href="view_products.php" class="btn">shop now </a>
             </div>
             <div class="hero-dec-top">   </div>
             <div class="hero-dec-bottom">   </div>
         </div>
          <!-- slide end -->

          <div class="slider__slider slide4">
             <div class="overlay"></div>
             <div class="slide-detail">
                <h1> Lorem ipsum dolor sit </h1>
                <p> Lorem ipsum dolor sit amet consectetur adipisicing elit. ID, cum? corrupti placeat ex </p>
                <a href="view_products.php" class="btn">shop now </a>
             </div>
             <div class="hero-dec-top">   </div>
             <div class="hero-dec-bottom">   </div>
         </div>
          <!-- slide end -->

          <div class="slider__slider slide5">
             <div class="overlay"></div>
             <div class="slide-detail">
                <h1> Lorem ipsum dolor sit </h1>
                <p> Lorem ipsum dolor sit amet consectetur adipisicing elit. ID, cum? corrupti placeat ex </p>
                <a href="view_products.php" class="btn">shop now </a>
             </div>
             <div class="hero-dec-top">   </div>
             <div class="hero-dec-bottom">   </div>
         </div>
          <!-- slide end -->
           <div class="left-arrow"> <i class="bx bxs-left-arrow"> </i>    </div>
           <div class="right-arrow"> <i class="bx bxs-right-arrow"> </i>    </div>
    </div> 
      </section>
           <!-- home slider end --> 
            <section class="thumb">
              <div class="box-container">
                 <div class="box">
                   <img src="images\green coffee img\green coffee img\img\thumb2.jpg">
                   <h3>green tea </h3>
                   <p> Lorem, ipsum dolor sit amet consectetur adipisicing elit. </p>
                   <i class="bx bx-chevron-right">               </i>
                 </div>

                 <div class="box">
                   <img src="images\green coffee img\green coffee img\img\thumb0.jpg">
                   <h3>Lemon tea </h3>
                   <p> Lorem, ipsum dolor sit amet consectetur adipisicing elit. </p>
                   <i class="bx bx-chevron-right">               </i>
                 </div>

                 <div class="box">
                   <img src="images\green coffee img\green coffee img\img\thumb1.jpg">
                   <h3>croissant </h3>
                   <p> Lorem, ipsum dolor sit amet consectetur adipisicing elit. </p>
                   <i class="bx bx-chevron-right">               </i>
                 </div>

                 <div class="box">
                   <img src="images/green coffee img/green coffee img/img/thumb.jpg">
                   <h3>green coffee </h3>
                   <p> Lorem, ipsum dolor sit amet consectetur adipisicing elit. </p>
                   <i class="bx bx-chevron-right">               </i>
                 </div>
               </div>
             </section>
            <section class="container">
             <div class="box-container">
               <div class="box">
                  <img src="images/green coffee img/green coffee img/img/about-us.jpg">
               </div>
               <div class="box">
                  <img src="images/green coffee img/green coffee img/img/download.png">
                  <span> healthy tea </span>
                  <h1>save up to 50% off    </h1>
                  <p> Lorem ipsum dolor sit amet consectetur adipisicing elit. Aperiam a deleniti nemo ipsam quas id eveniet provident vero modi vel?</p>
               </div>   
             </div>
            </section>
            <section class="shop">
               <div class="title">
                  <img src="images/green coffee img/green coffee img/img/download.png">
                  <h1> Trending Products  
                  <svg class="heart" viewBox="0 0 32 29.6">
           <path d="M23.6,0c-3.4,0-6.3,2.7-7.6,5.6C14.7,2.7,11.8,0,8.4,0C3.8,0,0,3.8,0,8.4c0,9.4,9.5,11.9,16,21.2
           c6.1-9.3,16-12.1,16-21.2C32,3.8,28.2,0,23.6,0z"/>
       </svg>
                  </h1>
               </div>
               <div class="row">
                  <img src="images/green coffee img/green coffee img/img/about.jpg">
                  <div class="row-detail">
                      <img src="images/green coffee img/green coffee img/img/basil.jpg">
                      <div class="top-footer">
                         <h1> a cup of green tea makes you healthy</h1>

                      </div>
                  </div>
               </div>
               <div class="box-container">
                   <div class="box">
                      <img src="images/green coffee img/green coffee img/img/card.jpg">
                      <a href="view_products.php" class="btn">shop now   </a>
                  </div>

                  <div class="box">
                      <img src="images/green coffee img/green coffee img/img/card0.jpg">
                      <a href="view_products.php" class="btn">shop now   </a>
                  </div>

                  <div class="box">
                      <img src="images/green coffee img/green coffee img/img/card1.jpg">
                      <a href="view_products.php" class="btn">shop now   </a>
                  </div>

                  <div class="box">
                      <img src="images/green coffee img/green coffee img/img/card2.jpg">
                      <a href="view_products.php" class="btn">shop now   </a>
                  </div>

                  <div class="box">
                      <img src="images/green coffee img/green coffee img/img/10.jpg">
                      <a href="view_products.php" class="btn">shop now   </a>
                  </div>

                  <div class="box">
                      <img src="images/green coffee img/green coffee img/img/6.webp">
                      <a href="view_products.php" class="btn">shop now   </a>
                  </div>
               </div>
            </section>
            <section class="shop-category"> 
                 <div class="box-container">
                    <div class="box">
                      <img src="images/green coffee img/green coffee img/img/6.jpg">
                      <div class="detail">
                        <span>BIG OFFERS  </span>
                        <h1>Extra 15% off    </h1>
                        <a href="view_products.php" class="btn">shop now   </a>
                     </div>
                  </div>

                  <div class="box">
                      <img src="images/green coffee img/green coffee img/img/7.jpg">
                      <div class="detail">
                        <span>new in taste  </span>
                        <h1>coffee house    </h1>
                        <a href="view_products.php" class="btn">shop now   </a>
                     </div>
                  </div>
               </div>
            </section>
            <section class="services"> 
                 <div class="box-container">
                    <div class="box" >
                      <img src="images/green coffee img/green coffee img/img/icon2.png">
                      <div class="detail">
                         <h3>great savings  </h3>
                         <p>save big every order  </p>
                      </div>
                  </div>       
                  
                  <div class="box" >
                      <img src="images/green coffee img/green coffee img/img/icon1.png">
                      <div class="detail">
                         <h3>24*7 support  </h3>
                         <p>one-on-one support </p>
                      </div>
                  </div>       

                  <div class="box" >
                      <img src="images/green coffee img/green coffee img/img/icon0.png">
                      <div class="detail">
                         <h3>gift vouchers  </h3>
                         <p>vouchers on every festivals  </p>
                      </div>
                  </div>       

                  <div class="box" >
                      <img src="images/green coffee img/green coffee img/img/icon.png">
                      <div class="detail">
                         <h3>worldwide delivery </h3>
                         <p>dropship worldwide  </p>
                      </div>
                  </div>       
                </div>              
           </section>
             <section class="brand">
               <div class="box-container">
                 <div class="box">
                    <img src="images/green coffee img/green coffee img/img/brand (1).jpg">
                </div>

                <div class="box">
                    <img src="images/green coffee img/green coffee img/img/brand (2).jpg">
                </div>

                <div class="box">
                    <img src="images/green coffee img/green coffee img/img/brand (3).jpg">
                </div>

                <div class="box">
                    <img src="images/green coffee img/green coffee img/img/brand (4).jpg">
                </div>

                <div class="box">
                    <img src="images/green coffee img/green coffee img/img/brand (5).jpg">
                </div>

              </div>
            </section>
            <?php include 'components/footer.php' ; ?>
 </div>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/2.1.2/sweetalert.min.js"> </script>
    <script src="JavaScript/script.js"> </script>
    
    <?php include 'components/alert.php' ; ?>
</body>
</html>
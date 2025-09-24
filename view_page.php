<?php
include 'components/connection.php';
session_start();

$user_id = $_SESSION['user_id'] ?? '';

if (isset($_POST['logout'])) {
    session_destroy();
    header("location: login.php");
    exit();
}

// add_to_wishlist code:
if(isset($_POST['add_to_wishlist'])){
    if(empty($user_id)){
        $_SESSION['warning_msg'][] = 'Please login first!';
        header("Location: login.php");
        exit();
    }
    
    $product_id = (int)$_POST['product_id']; // Ensure it's an integer
    
    // Verify if product exists in products table first
    $check_product = $conn->prepare("SELECT id FROM products WHERE id = ? LIMIT 1");
    $check_product->execute([$product_id]);
    
    if($check_product->rowCount() == 0){
        $_SESSION['warning_msg'][] = 'Product not found!';
    } else {
        // Now check wishlist
        $verify_wishlist = $conn->prepare("SELECT * FROM wishlist WHERE user_id = ? AND product_id = ?");
        $verify_wishlist->execute([$user_id, $product_id]);
        
        if($verify_wishlist->rowCount() > 0){
            $_SESSION['warning_msg'][] = 'Product already exists in your wishlist!';
        } else {
            // Get product price
            $select_price = $conn->prepare("SELECT price FROM products WHERE id = ?");
            $select_price->execute([$product_id]);
            $fetch_price = $select_price->fetch(PDO::FETCH_ASSOC);
            
            // Insert into wishlist
            $insert_wishlist = $conn->prepare("INSERT INTO wishlist (user_id, product_id, price) VALUES (?, ?, ?)");
            if($insert_wishlist->execute([$user_id, $product_id, $fetch_price['price']])){
                $_SESSION['success_msg'][] = 'Product added to wishlist successfully!';
            } else {
                $_SESSION['warning_msg'][] = 'Failed to add product to wishlist!';
            }
        }
    }
    header("Location: ".$_SERVER['PHP_SELF']);
    exit();
}
    // add_to_cart code:
if(isset($_POST['add_to_cart'])){
    if(empty($user_id)){
        $_SESSION['warning_msg'][] = 'Please login first!';
        header("Location: login.php");
        exit();
    }
    
    $product_id = (int)$_POST['product_id']; // Ensure it's an integer
    $qty = (int)$_POST['qty']; // Get quantity from form
    
    // Verify if product exists
    $check_product = $conn->prepare("SELECT * FROM products WHERE id = ? LIMIT 1");
    $check_product->execute([$product_id]);
    $product = $check_product->fetch(PDO::FETCH_ASSOC);
    
    if(!$product){
        $_SESSION['warning_msg'][] = 'Product not found!';
    } else {
        // Check if product already in cart
        $check_cart = $conn->prepare("SELECT * FROM cart WHERE user_id = ? AND product_id = ?");
        $check_cart->execute([$user_id, $product_id]);
        
        if($check_cart->rowCount() > 0){
            // Update quantity if already in cart
            $update_cart = $conn->prepare("UPDATE cart SET qty = qty + ? WHERE user_id = ? AND product_id = ?");
            if($update_cart->execute([$qty, $user_id, $product_id])){
                $_SESSION['success_msg'][] = 'Cart quantity updated successfully!';
            } else {
                $_SESSION['warning_msg'][] = 'Failed to update cart!';
            }
        } else {
            // Add new product to cart
            $insert_cart = $conn->prepare("INSERT INTO cart (user_id, product_id, price, qty) VALUES (?, ?, ?, ?)");
            if($insert_cart->execute([$user_id, $product_id, $product['price'], $qty])){
                $_SESSION['success_msg'][] = 'Product added to cart successfully!';
            } else {
                $_SESSION['warning_msg'][] = 'Failed to add product to cart!';
            }
        }
    }
    
    header("Location: ".$_SERVER['PHP_SELF']);
    exit();
}



?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0 , maximum-scale=1.0, user-scalable=no">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title>Green Coffee - product detail Page</title>
    <link href="https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css" rel="stylesheet">
    <style type="text/css">
        <?php include 'style.css'; ?>
    </style>
</head>
<body>
    <?php include 'components/header.php'; ?>
    
    <div class="main">
        <div class="banner">
            <h1>product detail</h1>
        </div>
        
        <div class="title2">
            <a href="home.php">Home</a><span> / product detail</span>
        </div> 
        
        <section class="view_page">
           <?php
             if(isset($_GET['pid'])) {
                $pid = $_GET['pid'];
                $select_products = $conn->prepare("SELECT * FROM products WHERE id='$pid'");
                $select_products->execute();
                if ($select_products->rowCount()>0) {
                   while($fetch_products = $select_products->fetch(PDO::FETCH_ASSOC)){

             
           ?>
            <form method="post">
               <img src="images/green coffee img/green coffee img/products/<?php echo $fetch_products['image']; ?>">
               <div class="detail">
                   <div class="price">$<?php echo $fetch_products['price']; ?>/-  </div>
                   <div class="name"><?php echo $fetch_products['name']; ?>  </div>
                   <div class="detail">
                      <p>
                        Lorem ipsum dolor sit amet consectetur adipisicing elit. Unde, amet repudiandae quibusdam fugit quos doloribus quam accusamus, dicta blanditiis eligendi reprehenderit sunt culpa commodi tempora maiores fugiat consectetur tenetur consequatur animi aut perspiciatis velit nisi voluptatum aperiam. Corrupti, dolores beatae?
                      </p>
                   </div>
                   <input type="hidden" name="product_id" value="<?php echo $fetch_products['id']; ?>">
                   <div class="button">
                       <button type="submit" name="add_to_wishlist" class="btn">add to wishlist<i class="bx bx-heart"></i></button>
                       <input type="hidden" name="qty" value="1" min="0" class="quantity">
                       <button type="submit" name="add_to_cart" class="btn">add to cart<i class="bx bx-cart"></i></button>
                   </div>
               </div>
            </form>
           <?php
                    }
                 }
             }  
           ?>
        </section>
        
        <?php include 'components/footer.php'; ?>
    </div>
    
    <script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/2.1.2/sweetalert.min.js"></script>
    <script>
    <?php
    if(isset($_SESSION['success_msg'])){
        foreach($_SESSION['success_msg'] as $msg){
            echo "swal('Success!', '".addslashes($msg)."', 'success');";
        }
        unset($_SESSION['success_msg']);
    }
    if(isset($_SESSION['warning_msg'])){
        foreach($_SESSION['warning_msg'] as $msg){
            echo "swal('Warning!', '".addslashes($msg)."', 'warning');";
        }
        unset($_SESSION['warning_msg']);
    }
    ?>
    </script>
    <script src="JavaScript/script.js"></script>
</body>
</html>
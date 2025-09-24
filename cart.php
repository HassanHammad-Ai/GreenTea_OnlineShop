<?php
include 'components/connection.php';
session_start();

$user_id = $_SESSION['user_id'] ?? '';

if (isset($_POST['logout'])) {
    session_destroy();
    header("location: login.php");
    exit();
}


   
//delete item from cart
if(isset($_POST['delete_item'])) {

   $cart_id = $_POST['cart_id'];
   $cart_id = filter_var($cart_id, FILTER_SANITIZE_STRING);

   $varify_delete_items = $conn->prepare("SELECT * FROM cart WHERE id =?");
   $varify_delete_items->execute([$cart_id]);

   if ($varify_delete_items->rowCount()>0) {
      $delete_cart_id = $conn->prepare("DELETE FROM cart WHERE id = ?");
      $delete_cart_id->execute([$cart_id]);
                                                                      
    $_SESSION['success_msg'][] = "cart item deleted successfully";
   }
}

//empty all items from cart
 if(isset($_POST['empty_cart'])) {
    $varify_empty_item = $conn->prepare("SELECT * FROM cart WHERE user_id=?");
    $varify_empty_item->execute([$user_id]);

    if($varify_empty_item->rowCount() > 0) {
        $delete_cart_id = $conn->prepare("DELETE FROM cart WHERE user_id = ?");
        $delete_cart_id->execute([$user_id]);
                                                                         //  $success_msg[] = "wishlist item deleted successfully";
      $_SESSION['success_msg'][] = "empty cart successfully";
    }
 }

 // Add this code near your other POST handlers (after empty_cart logic)
if(isset($_POST['update_cart'])) {
    $cart_id = $_POST['cart_id'];
    $qty = (int)$_POST['qty'];
    
    // Validate quantity
    if($qty < 1) $qty = 1;
    if($qty > 99) $qty = 99;
    
    $update_cart = $conn->prepare("UPDATE cart SET qty = ? WHERE id = ?");
    if($update_cart->execute([$qty, $cart_id])) {
        $_SESSION['success_msg'][] = 'Cart quantity updated!';
    } else {
        $_SESSION['warning_msg'][] = 'Failed to update quantity!';
    }
    header("Location: cart.php");
    exit();
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0 , maximum-scale=1.0, user-scalable=no">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title>Green Coffee - cart Page</title>
    <link href="https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css" rel="stylesheet">
    <style type="text/css">
        <?php include 'style.css'; ?>
    </style>
</head>
<body>
    <?php include 'components/header.php'; ?>
    
    <div class="main">
        <div class="banner">
            <h1>my cart</h1>
        </div>
        
        <div class="title2">
            <a href="home.php">Home</a><span> / cart</span>
        </div> 
         
        <section class="products">
           <h1 class="title">products added in cart</h1>
           <div class="box-container">
           <?php
                  $grand_total = 0;
                  $select_cart = $conn->prepare("SELECT * FROM cart WHERE user_id = ?");
                  $select_cart->execute([$user_id]);
                  if ($select_cart->rowCount()>0) {
                     while($fetch_cart = $select_cart->fetch(PDO::FETCH_ASSOC)){
                        $select_products = $conn->prepare("SELECT * FROM products WHERE id= ?");
                        $select_products->execute([$fetch_cart['product_id']]);
                        if($select_products->rowCount()> 0) {
                           $fetch_products = $select_products->fetch(PDO::FETCH_ASSOC)
                   
              ?>
              <form method="post" action="" class="box">
                  <input type="hidden" name="cart_id" value="<?=$fetch_cart['id']; ?>">
                  <img src="images/green coffee img/green coffee img/products/<?=$fetch_products['image'] ?>" class="img">
                  <h3 class="name"><?=$fetch_products['name']; ?></h3>
                  <div class="flex">
                  <p class="price">price <?=$fetch_products['price']; ?>/-</p>
                  <input type="number" name="qty" required min="1" value="<?=$fetch_cart['qty']; ?>" max="99" maxlenght="2" class="qty">
                  <button type="submit" name="update_cart" class="bx bxs-edit fa-edit"></button>
                  </div>
                 <p class="sub-total">sub total : <span>$<?=$sub_total = ($fetch_cart['qty']* $fetch_cart['price']) ?></span></p>

                 <button type="submit" name="delete_item" class="btn" onclick="return confirm('delete this item from cart?')">delete</button>
              </form>
              <?php
                        $grand_total+=$sub_total;
                       }else{
                           echo '<p class="empty">No products found!</p>';
                       }
                    }
                 } else {
                    echo '<p class="empty">No products added yet!</p>';
                }
              ?>
           </div>
           <?php
             if ($grand_total !=0) {

             
           ?>
           <div class="cart-total">
               <p>total amount payable : <span>$ <?= $grand_total;  ?>/-</span></p>
               <div class="button">
                    <form method="post">
                        <button type="submit" name="empty_cart" class="btn" onclick="return confirm('are you sure to empty your cart!')">empty the whole cart</button>
                    </form>
                    <a href="checkout.php" class="btn">proceed to checkout</a>
               </div>
           </div>
           <?php } ?>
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
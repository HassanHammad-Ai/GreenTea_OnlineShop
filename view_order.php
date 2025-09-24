<?php
include 'components/connection.php';
session_start();

$user_id = $_SESSION['user_id'] ?? '';

if (isset($_POST['logout'])) {
    session_destroy();
    header("location: login.php");
    exit();
}

// Handle order cancellation
if (isset($_POST['cancel'])) {
    if (isset($_GET['get_id'])) {
        $get_id = $_GET['get_id'];
        $update_order = $conn->prepare("UPDATE orders SET status = 'canceled' WHERE id = ? AND user_id = ?");
        $update_order->execute([$get_id, $user_id]);
        
        $_SESSION['success_msg'] = ['Order has been canceled successfully!'];
        header("location: order.php");
        exit();
    }
}

if (isset($_GET['get_id'])) {
    $get_id = $_GET['get_id'];
} else {
    header('location:order.php');
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0 , maximum-scale=1.0, user-scalable=no">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title>Green Coffee - Order Detail Page</title>
    <link href="https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css" rel="stylesheet">
    <style type="text/css">
        <?php include 'style.css'; ?>
        
        /* Additional styles for cancel button */
        .cancel-btn {
            background: #ff4757;
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 5px;
            cursor: pointer;
            margin-top: 15px;
            width: 100%;
            transition: all 0.3s ease;
            font-size: 16px;
        }
        .cancel-btn:hover {
            background: #ff6b81;
        }
    </style>
</head>
<body>
    <?php include 'components/header.php'; ?>
    
    <div class="main">
        <div class="banner">
            <h1>Order Detail</h1>
        </div>
        
        <div class="title2">
            <a href="home.php">Home</a><span> / Order Detail</span>
        </div> 
        
        <section class="order-detail">
            <div class="title">
                <img src="images/green coffee img/green coffee img/img/download.png" class="logo">
                <h1>Order Detail</h1>
                <p>View your order details below. You can cancel orders that haven't been processed yet.</p>
            </div>
            
            <div class="box-container">
                <?php
                $grand_total = 0;
                $select_orders = $conn->prepare("SELECT * FROM orders WHERE id = ? AND user_id = ? LIMIT 1");
                $select_orders->execute([$get_id, $user_id]);
                
                if ($select_orders->rowCount() > 0) {
                    $fetch_order = $select_orders->fetch(PDO::FETCH_ASSOC);
                    $select_product = $conn->prepare("SELECT * FROM products WHERE id = ? LIMIT 1");
                    $select_product->execute([$fetch_order['product_id']]);
                    
                    if ($select_product->rowCount() > 0) {
                        $fetch_product = $select_product->fetch(PDO::FETCH_ASSOC);
                        $sub_total = ($fetch_order['price'] * $fetch_order['qty']);
                        $grand_total += $sub_total;
                ?>
                <div class="box">
                    <div class="col">
                        <p class="title"><i class="bi bi-calendar-fill"></i> <?= $fetch_order['date']; ?></p>
                        <img src="images/green coffee img/green coffee img/products/<?= $fetch_product['image']; ?>" class="image">
                        <p class="price">$<?= $fetch_product['price']; ?> x <?= $fetch_order['qty']; ?></p>
                        <h3 class="name"><?= $fetch_product['name']; ?></h3>
                        <p class="grand-total">Total amount payable: <span>$<?= $grand_total; ?></span></p>
                    </div>
                    <div class="col">
                        <p class="title">Billing Address</p>
                        <p class="user"><i class="bi bi-person-bounding-box"></i> <?= $fetch_order['name']; ?></p>
                        <p class="user"><i class="bi bi-phone"></i> <?= $fetch_order['number']; ?></p>
                        <p class="user"><i class="bi bi-envelope"></i> <?= $fetch_order['email']; ?></p>
                        <p class="user"><i class="bi bi-pin-map-fill"></i> <?= $fetch_order['address']; ?></p>
                        
                        <p class="title">Status</p>
                        <p class="status" style="color: <?php 
                            if($fetch_order['status'] == 'delivered') {
                                echo 'green';
                            } elseif($fetch_order['status'] == 'canceled') {
                                echo 'red';
                            } else {
                                echo 'orange';
                            } 
                        ?>">
                            <?= ucfirst($fetch_order['status']); ?>
                        </p>

                        <?php if ($fetch_order['status'] == 'canceled') { ?>
                            <a href="checkout.php?get_id=<?= $fetch_product['id']; ?>" class="btn">Order Again</a>
                        <?php } else { ?>
                            <form method="post">
                                <button type="submit" name="cancel" class="cancel-btn" 
                                    onclick="return confirm('Are you sure you want to cancel this order?')">
                                    Cancel Order
                                </button>
                            </form>
                        <?php } ?>
                    </div>
                </div>
                <?php
                    } else {
                        echo '<p class="empty">Product not found</p>';
                    }
                } else {
                    echo '<p class="empty">No order found</p>';
                }
                ?>
            </div>
        </section>
        
        <?php include 'components/footer.php'; ?>
    </div>
    
    <script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/2.1.2/sweetalert.min.js"></script>
    <script>
    document.addEventListener('DOMContentLoaded', function() {
        <?php if(isset($_SESSION['success_msg'])): ?>
            swal({
                title: "Success!",
                text: "<?= addslashes(implode('\n', $_SESSION['success_msg'])); ?>",
                icon: "success",
                button: "OK",
            }).then(() => {
                window.location.href = 'order.php';
            });
            <?php unset($_SESSION['success_msg']); ?>
        <?php endif; ?>
        
        <?php if(isset($_SESSION['warning_msg'])): ?>
            swal({
                title: "Warning!",
                text: "<?= addslashes(implode('\n', $_SESSION['warning_msg'])); ?>",
                icon: "warning",
                button: "OK",
            });
            <?php unset($_SESSION['warning_msg']); ?>
        <?php endif; ?>
    });
    </script>
    <script src="JavaScript/script.js"></script>
</body>
</html>
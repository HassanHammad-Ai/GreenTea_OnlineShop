<?php
include 'components/connection.php';
session_start();

$user_id = $_SESSION['user_id'] ?? '';

if (isset($_POST['logout'])) {
    session_destroy();
    header("location: login.php");
    exit();
}

// Cancel order handler
if (isset($_POST['cancel_order']) && isset($_POST['order_id'])) {
    $order_id = $_POST['order_id'];
    try {
        $update_order = $conn->prepare("UPDATE orders SET status = 'canceled' WHERE id = ? AND user_id = ?");
        $update_order->execute([$order_id, $user_id]);
        
        $_SESSION['success_msg'] = ['Order canceled successfully!'];
        header("location: order.php");
        exit();
    } catch (PDOException $e) {
        $_SESSION['warning_msg'] = ['Failed to cancel order'];
        header("location: order.php");
        exit();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0  , maximum-scale=1.0, user-scalable=no">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title>Green Coffee - Order Page</title>
    <link href="https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css" rel="stylesheet">
    <style type="text/css">
        <?php include 'style.css'; ?>
        
        /* Additional styles for cancel button */
        .cancel-btn {
            background: #ff4757;
            color: white;
            border: none;
            padding: 8px 15px;
            border-radius: 4px;
            cursor: pointer;
            margin-top: 10px;
            width: 100%;
            transition: all 0.3s ease;
        }
        .cancel-btn:hover {
            background: #ff6b81;
        }
        .box {
            position: relative;
        }
    </style>
</head>
<body>
    <?php include 'components/header.php'; ?>
    
    <div class="main">
        <div class="banner">
            <h1>My Orders</h1>
        </div>
        
        <div class="title2">
            <a href="home.php">Home</a><span> / Orders</span>
        </div> 
        
        <section class="orders">
            <div class="title">
                <img src="images/green coffee img/green coffee img/img/download.png" class="logo">
                <h1>My Orders</h1>
                <p>View and manage your orders here. You can cancel orders that haven't been processed yet.</p>
            </div>
            
            <div class="box-container">
                <?php
                $select_orders = $conn->prepare("SELECT * FROM orders WHERE user_id = ? ORDER BY date DESC");
                $select_orders->execute([$user_id]);
                
                if ($select_orders->rowCount() > 0) {
                    while($fetch_order = $select_orders->fetch(PDO::FETCH_ASSOC)) {
                        $select_products = $conn->prepare("SELECT * FROM products WHERE id = ?");
                        $select_products->execute([$fetch_order['product_id']]);
                        
                        if ($select_products->rowCount() > 0) {
                            $fetch_product = $select_products->fetch(PDO::FETCH_ASSOC);
                ?>
                <div class="box" <?php if($fetch_order['status'] == 'canceled') { echo 'style="border:2px solid #ff4757"'; } ?>>
                    <a href="view_order.php?get_id=<?= $fetch_order['id']; ?>">
                        <p class="date"><i class="bi bi-calendar-fill"></i> <?= $fetch_order['date']; ?></p>
                        <img src="images/green coffee img/green coffee img/products/<?= $fetch_product['image']; ?>" class="image">
                        <div class="row">
                            <h3 class="name"><?= $fetch_product['name']; ?></h3>
                            <p class="price">Price: $<?= $fetch_order['price']; ?> x <?= $fetch_order['qty']; ?></p>
                            <p class="status" style="color: <?php 
                                echo match($fetch_order['status']) {
                                    'delivered' => 'green',
                                    'canceled' => '#ff4757',
                                    default => 'orange'
                                };
                            ?>">
                                <?= ucfirst($fetch_order['status']); ?>
                            </p>
                        </div>
                    </a>
                    
                    <?php if(!in_array($fetch_order['status'], ['canceled', 'delivered'])): ?>
                    <form method="post" action="order.php" class="cancel-form">
                        <input type="hidden" name="order_id" value="<?= $fetch_order['id']; ?>">
                        <button type="submit" name="cancel_order" class="cancel-btn">
                            Cancel Order
                        </button>
                    </form>
                    <?php endif; ?>
                </div>
                <?php
                        }
                    }
                } else {
                    echo '<p class="empty">No orders placed yet!</p>';
                }
                ?>
            </div>
        </section>
        
        <?php include 'components/footer.php'; ?>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
    document.addEventListener('DOMContentLoaded', function() {
        // Success messages
        <?php if(isset($_SESSION['success_msg'])): ?>
            Swal.fire({
                title: 'Success!',
                text: '<?= addslashes(implode('\n', $_SESSION['success_msg'])); ?>',
                icon: 'success',
                confirmButtonText: 'OK'
            });
            <?php unset($_SESSION['success_msg']); ?>
        <?php endif; ?>

        // Warning messages
        <?php if(isset($_SESSION['warning_msg'])): ?>
            Swal.fire({
                title: 'Warning!',
                text: '<?= addslashes(implode('\n', $_SESSION['warning_msg'])); ?>',
                icon: 'warning',
                confirmButtonText: 'OK'
            });
            <?php unset($_SESSION['warning_msg']); ?>
        <?php endif; ?>

        // Confirm cancellation
        document.querySelectorAll('.cancel-btn').forEach(button => {
            button.addEventListener('click', function(e) {
                if (!confirm('Are you sure you want to cancel this order?')) {
                    e.preventDefault();
                }
            });
        });
    });
    </script>
    <script src="JavaScript/script.js"></script>
</body>
</html>
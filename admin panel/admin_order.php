<?php
include '../components/connect.php';

if (isset($_COOKIE['seller_id'])) {
    $seller_id = $_COOKIE['seller_id'];
} else {
    $seller_id = '';
    header('location: login.php');
    exit();
}

// update order from database
if (isset($_POST['update_order'])) {

    $order_id = $_POST['order_id'];
    $order_id = filter_var($order_id, FILTER_SANITIZE_STRING);

    $update_status = $_POST['update_payment'];
    $update_status = filter_var($update_status, FILTER_SANITIZE_STRING);

    $update_pay = $conn->prepare("UPDATE `orders` SET status = ? WHERE id = ?");
    $update_pay->execute([$update_status, $order_id]);

    $success_msg[] = 'order status updated';
}

// delete order

if (isset($_POST['delete_order'])) {
    $delete_id = $_POST['order_id'];
    $delete_id = filter_var($delete_id, FILTER_SANITIZE_STRING);

    $verify_delete = $conn->prepare("DELETE FROM `orders` WHERE id = ?");
    $verify_delete->execute([$delete_id]);

    if ($verify_delete->rowCount() > 0) {
        $delete_order = $conn->prepare("DELETE FROM `orders` WHERE id = ?");
        $delete_order->execute([$delete_id]);
        $success_msg[] = 'order deleted ';
    } else {
        $warning_msg[] = 'order already deleted ';
    }
}

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ice Cream Delights - Orders Page</title>
    <link rel="stylesheet" type="text/css" href="../css/admin_style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.2.0/css/all.min.css">

    <!-- Boxicons CDN link -->
    <link rel="stylesheet" href="https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css">
</head>

<body>
    <div class="main-container">
        <?php include '../components/admin_header.php'; ?>
        <section class="order-container">
            <div class="heading">
                <h1>Orders</h1>
                <img src="../image/separator-img.png">
            </div>

            <div class="box-container">
                <?php
                $select_order = $conn->prepare("SELECT * FROM `orders` WHERE seller_id = ?");
                $select_order->execute([$seller_id]);

                if ($select_order->rowCount() > 0) {
                    while ($fetch_order = $select_order->fetch(PDO::FETCH_ASSOC)) {
                        ?>
                        <div class="box">
                            <div class="status" style="color: <?php
                            if ($fetch_order['status'] == 'pending') {
                                echo 'red';
                            } elseif ($fetch_order['status'] == 'order delivered') {
                                echo 'green';
                            } else {
                                echo 'black';
                            }
                            ?>">
                                <?= $fetch_order['status']; ?>
                            </div>
                            <div class="details">
                                <p>user Name : <span><?= $fetch_order['name']; ?></span></p>
                                <p>user id : <span><?= $fetch_order['user_id']; ?></span></p>
                                <p>placed on : <span><?= $fetch_order['date']; ?></span></p>
                                <p>User number : <span><?= $fetch_order['number']; ?></span></p>
                                <p>User email : <span><?= $fetch_order['email']; ?></span></p>
                                <p>total price : <span><?= $fetch_order['price']; ?></span></p>
                                <p>payment method : <span><?= $fetch_order['method']; ?></span></p>
                                <p>User address : <span><?= $fetch_order['address']; ?></span></p>
                            </div>

                            <form action="" method="post">
                                <input type="hidden" name="order_id" value="<?= $fetch_order['id']; ?>">
                                <select name="update_payment" class="box">

                                    <option value="pending" <?= ($fetch_order['status'] == 'pending') ? 'selected' : ''; ?>>
                                        Pending
                                    </option>

                                    <option value="order delivered" <?= ($fetch_order['status'] == 'order delivered') ? 'selected' : ''; ?>>
                                        Order Delivered
                                    </option>

                                </select>
                                <div class="flex-btn">
                                    <input type="submit" name="update_order" value="Update Payment" class="btn">
                                    <input type="submit" name="delete_order" value="Delete Order" class="btn">
                                    <input type="submit" name="cancel_order" value="Cancel Order" class="btn"
                                        onclick="return confirm('Cancel this order?');">
                                </div>
                            </form>
                        </div>
                        <?php
                    }
                } else {
                    echo '<div class="empty">
                <p>No orders placed yet!</p>
                </div>';
                }
                ?>
            </div>
        </section>
    </div>
</body>

</html>
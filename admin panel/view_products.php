<?php
include '../components/connect.php';

if (isset($_COOKIE['seller_id'])) {
    $seller_id = $_COOKIE['seller_id'];
} else {
    $seller_id = '';
    header('Location: login.php');
    exit();
}
// delete products
if(isset($_POST['delete'])) {
    $p_id = $_POST['product_id'];
    $p_id = filter_var($p_id, FILTER_SANITIZE_STRING);
    
    $delete_product = $conn->prepare("DELETE  FROM `products` WHERE id = ?");
    $delete_product->execute([$p_id]);
    $success_msg[] = 'Product deleted successfully!';
}

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ice Cream Delights - View Products</title>

    <link rel="stylesheet" type="text/css" href="../css/admin_style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.2.0/css/all.min.css">
    <!-- Boxicons CDN link -->
    <link rel="stylesheet" href="https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css">
</head>

<body>

    <div class="main-container">

        <?php include '../components/admin_header.php'; ?>

        <section class="show-post">
            <div class="heading">
                <h1>Your Products</h1>
                <img src="../image/separator-img.png">
            </div>

            <div class="box-container">

                <?php
                $select_product = $conn->prepare("SELECT * FROM `products` WHERE seller_id = ?");
                $select_product->execute([$seller_id]);

                if ($select_product->rowCount() > 0) {
                    while ($fetch_product = $select_product->fetch(PDO::FETCH_ASSOC)) {
                ?>
                        <form action="" method="post" class="box">

                            <input type="hidden" name="product_id" value="<?= $fetch_product['id']; ?>">
                            <?php if ($fetch_product['image'] != '') { ?>
                                <img src="../uploaded_files/<?= $fetch_product['image']; ?>" class="image">
                            <?php } ?>

                            <div class="status" style="color: <?php
                                    if ($fetch_product['status'] == 'active') {
                                        echo 'limegreen';
                                    } else {
                                        echo 'coral';
                                    }
                                    ?>">
                                <?= $fetch_product['status']; ?>
                            </div>

                            <div class="price">₹<?= $fetch_product['price']; ?>/-</div>
                            <div class="content">
                                <img src="../image/shape-19.png" class="shape">
                                <div class="title"><?= $fetch_product['name']; ?></div>
                                <div class="flex-btn">
                                    <a href="edit_product.php?id=<?= $fetch_product['id']; ?>" class="btn">edit</a>
                                    <button type="submit" name="delete" class="btn" onclick="return confirm('delete this product');">delete</button>
                                    <a href="read_product.php?post_id=<?= $fetch_product['id']; ?>" class="btn">read</a>
                                </div>
                            </div>
                        </form>
                    <?php
                    }
                } else {
                    echo '<div class="empty">
                    <p> No Products Added yet! <br> <a href="add_products.php" class="btn" style="margin-top: 1.5rem; ">Add Products</a></p>
                </div>';
                    }
                    ?>

            </div>
        </section>
    </div>
    <?php include '../components/alert.php'; ?>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/2.1.2/sweetalert.min.js"></script>
    <!-- custom js link  -->
    <script src="../js/admin_script.js"></script>
</body>
</html>
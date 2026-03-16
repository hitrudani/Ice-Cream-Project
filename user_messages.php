<?php
include 'components/connect.php';

if(isset($_COOKIE['user_id'])){
   $user_id = $_COOKIE['user_id'];
}else{
   header('location:login.php');
}
?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">
<title>User Messages</title>

<link rel="stylesheet" href="css/user_style.css">

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.2.0/css/all.min.css">

<link rel="stylesheet" href="https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css">

</head>

<body>

<?php include 'components/user_header.php'; ?>

<div class="banner">
   <div class="detail">
      <h1>My Messages</h1>
      <span>
         <a href="index.php">Home</a>
         <i class="bx bx-right-arrow-alt"></i>Messages
      </span>
   </div>
</div>


<section class="messages">

<div class="heading">
   <h1>Your Messages</h1>
   <img src="image/separator-img.png">
</div>

<div class="box-container">

<?php

$select_message = $conn->prepare("SELECT * FROM `message` WHERE user_id=?");
$select_message->execute([$user_id]);

if($select_message->rowCount() > 0){

   while($fetch_message = $select_message->fetch(PDO::FETCH_ASSOC)){

?>

<div class="box">

<p><strong><i class="bx bx-user"></i> Name :</strong> <?= $fetch_message['name']; ?></p>

<p><strong><i class="bx bx-envelope"></i> Email :</strong> <?= $fetch_message['email']; ?></p>

<p><strong><i class="bx bx-chat"></i> Message :</strong> <?= $fetch_message['message']; ?></p>

</div>

<?php
   }

}else{

echo '<p class="empty">No messages found!</p>';

}

?>

</div>

</section>

<?php include 'components/footer.php'; ?>

<script src="js/user_script.js"></script>

</body>
</html>
<?php
include 'components/connect.php';

if (isset($_COOKIE['user_id'])) {
    $user_id = $_COOKIE['user_id'];
} else {
    $user_id = '';
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ice Cream Delights - About Us Page</title>
    <link rel="stylesheet" type="text/css" href="css/user_style.css">
    <link rel="stylesheet" href="https://unpkg.com/swiper@7/swiper-bundle.min.css" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.2.0/css/all.min.css">
    <!-- Boxicons CDN link -->
    <link rel="stylesheet" href="https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css">
</head>

<body>

    <?php include 'components/user_header.php'; ?>

    <div class="banner">
        <div class="detail">
            <h1>About Us</h1>
            <p>At Ice Cream Delights, We craft the finest ice creams using quality <br> ingredients, creating unforgettable flavors that bring joy to every scoop.</p>
            <i class="bx bx-right-arrow-alt"></i>about us
            <span>
                <a href="menu.php">home</a>
            </span>
        </div>
    </div>

    <div class="journey">
        <div class="box-container">
            <div class="box">
                <div class="heading">
                    <span>The Ice Cream Dream</span>
                    <h1>Our Journey began With a Simple Dream</h1>
                    <img src="image/separator-img.png">
                </div>
                <p>Our goal is to make the the best ice cream using only the finest, natural ingredients. from rich, creamy classics to adventurous new creations, every flavor is meticulously crafted in-house to ensure the highest quality and freshness. We take pride in offering a diverse range of options, including dairy-free, vegan, and gluten-free choices, so everyone can find their perfect scoop.</p>
                
                <div class="flex-btn">
                    <a href="" class="btn">read more</a>
                    <a href="menu.php" class="btn">visit our shop</a>
                </div>
            </div>
            <div class="box">
                <img src="image/journey-image.jpg" class="img">
            </div>
        </div>
    </div>

    <!-- mission section starts-->
     <div class="story">
        <div class="heading">
            <h1>Our Mission</h1>
            <img src="image/separator-img.png">
        </div>
        <p>We strive to foster a welcoming <br> and joyful environment where customers of <br> all ages can gather, celebrate, and make lasting memories. <br> Our commitment extends beyond serving great ice cream.</p>
        <a href="menu.php" class="btn">Our Services</a>
     </div>

     <div class="container">
        <div class="box-container">
            <div class="img-box">
                <img src="image/flavors.jpg">
            </div>
            <div class="box">
                <div class="heading">
                    <h1>Variety Flavors</h1>
                    <img src="image/separator-img.png">
                </div>
                <!-- At Ice Cream Delights, we believe every scoop should tell a story. From classic vanilla and rich chocolate to exotic mango and tangy raspberry sorbet, our flavors are crafted to delight every palate. Whether you prefer dairy-free, vegan, or gluten-free options, we have something for everyone. Discover the joy of variety with every bite! <br> -->
                <a href="" class="btn">view all flavors</a>
            </div>
        </div>
     </div>

    <!-- story section ends -->
   
    <div class="team">
        <div class="heading">
            <span>our team</span>
            <h1>Quality & passion with our services</h1>
            <img src="image/separator-img.png">
        </div>

        <div class="box-container">
            <div class="box">
                <img src="image/team-1.jpg" class="img">
                <div class="content">
                    <img src="image/shape-19.png" class="shap">
                    <h2>James carter</h2>
                    <p>Team Leader</p>
                </div>
            </div>

            <div class="box">
                <img src="image/team-2.jpg" class="img">
                <div class="content">
                    <img src="image/shape-19.png" class="shap">
                    <h2>Sophia Williams</h2>
                    <p>Pastry Chef</p>
                </div>
            </div>

            <div class="box">
                <img src="image/team-3.jpg" class="img">
                <div class="content">
                    <img src="image/shape-19.png" class="shap">
                    <h2>Emily Brown</h2>
                    <p>Creative Team</p>
                </div>
            </div>
        </div>
    </div>

    <!-- team section end -->

    <div class="testimonial">
        <div class="heading">
            <h1>Testimonials</h1>
            <img src="image/separator-img.png">
        </div>
        <div class="testimonial-container">
            <div class="slide-row" id="slide">
                <div class="slide-col">
                    <div class="user-text">
                        <p>"The ice cream here is a game-changer! The flavors are so unique, and the texture is incredibly smooth. Every visit is an unforgettable experience."</p>
                        <h2>Clara Adams</h2>
                        <p>Food Critic</p>
                    </div>
                    <div class="user-img">
                        <img src="image/testimonial (1).jpg">
                    </div>
                </div>

                <div class="slide-col">
                    <div class="user-text">
                        <p>"I can't get enough of their dark chocolate ice cream. It's rich, decadent, and absolutely addictive! The quality keeps me coming back for more."</p>
                        <h2>Jessica Smith</h2>
                        <p>Chef</p>
                    </div>
                    <div class="user-img">
                        <img src="image/testimonial (2).jpg">
                    </div>
                </div>

                <div class="slide-col">
                    <div class="user-text">
                        <p>"Every scoop brings back cherished memories. Their vanilla been ice cream is a must-try for everyone! It's pure nostalgia in every bite."</p>
                        <h2>Amelia Johson</h2>
                        <p>Author</p>
                    </div>
                    <div class="user-img">
                        <img src="image/testimonial (3).jpg">
                    </div>
                </div>

                <div class="slide-col">
                    <div class="user-text">
                        <p>"I admire their commitment to quality and natural ingredients. The strawberry sorbet is my favourite treat! It's refreshing and full of flavor."</p>
                        <h2>Grace Williams</h2>
                        <p>Ice Cream Enthusiast</p>
                    </div>
                    <div class="user-img">
                        <img src="image/testimonial (4).jpg">
                    </div>
                </div>
            </div>
        </div>
        <div class="indicator">
            <span class="btn1 active"></span>
            <span class="btn1"></span>
            <span class="btn1"></span>
            <span class="btn1"></span>
        </div>
    </div>

    <!-- offer section end -->

    <div class="offer">
        <div class="box-container">
            <div class="box">
                <div class="heading">
                    <h1>What We Offer</h1>
                    <img src="image/separator-img.png" class="Separator Image">
                </div>
                <div class="detail">
                    <div class="img-box">
                        <img src="image/mission.webp" alt="Mexican Chocolate">
                    </div>
                    <div>
                        <h2>Mexican Chocolate</h2>
                        <p>Layers of shaped marshmallow candles - bunnies, chicks, and simple flowers - make a memorable gift in a beribboned box.</p>
                    </div>
                </div>

                <div class="detail">
                    <div class="img-box">
                        <img src="image/mission1.webp" alt="Mexican Chocolate">
                    </div>
                    <div>
                        <h2>vanilla with honey</h2>
                        <p>Layers of shaped marshmallow candles - bunnies, chicks, and simple flowers - make a memorable gift in a beribboned box.</p>
                    </div>
                </div>

                <div class="detail">
                    <div class="img-box">
                        <img src="image/mission0.jpg" alt="Mexican Chocolate">
                    </div>
                    <div>
                        <h2>peppermint chip </h2>
                        <p>Layers of shaped marshmallow candles - bunnies, chicks, and simple flowers - make a memorable gift in a beribboned box.</p>
                    </div>
                </div>

                <div class="detail">
                    <div class="img-box">
                        <img src="image/mission.webp" alt="Mexican Chocolate">
                    </div>
                    <div>
                        <h2>raspberry sorbat</h2>
                        <p>Layers of shaped marshmallow candles - bunnies, chicks, and simple flowers - make a memorable gift in a beribboned box.</p>
                    </div>
                </div>
            </div>
            <div class="box">
                <img src="image/form.png" alt="" class="img">
            </div>
        </div>
    </div>

    <!-- offer section ends -->

    <script src="https://unpkg.com/swiper@7/swiper-bundle.min.js"></script>

    <?php include 'components/footer.php'; ?>
    <!-- custom js link -->
    <script src="js/user_script.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/2.1.2/sweetalert.min.js"></script>
    <?php include 'components/alert.php'; ?>
</body>

</html>
<?php
require('connect.php');
 
$error = ' ';

if ($_POST && !empty($_POST['name']) && !empty($_POST['email']) && !empty($_POST['message'])) {

    $name = filter_input(INPUT_POST, 'name', FILTER_SANITIZE_FULL_SPECIAL_CHARS);
    $email = filter_input(INPUT_POST, 'email', FILTER_SANITIZE_FULL_SPECIAL_CHARS);
    $message = filter_input(INPUT_POST, 'message', FILTER_SANITIZE_FULL_SPECIAL_CHARS);

    $query = "INSERT INTO contact (name, email, message) VALUES (:name, :email, :message)";
    $statement = $db->prepare($query);

    $statement->bindValue(':name', $name);
    $statement->bindValue(':email', $email);
    $statement->bindValue(':message', $message);

    if ($statement->execute()) {
        header('Location: contact.php');
        exit();
    }

    $insert_id = $db->lastInsertId();
}
else{
    if($_POST){
        $error = "* Please fill in all the fields.";
    }
}

?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact</title>
    <link rel="stylesheet" href="main.css">
    <!--<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">-->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Mohave:ital,wght@0,300..700;1,300..700&display=swap" rel="stylesheet">
</head>
<body>
    <header>
        <a href="index.html" class="logo"> 
            <img id="navbarLogo" src="images/logo1.png" alt="logo">
        </a>
        <div class="group">
            <ul class="navigation">
                <li><a href="index.html">Home</a></li>
                <li><a href="reviews.php">Posts</a></li>
                <li><a href="contact.php">Contact</a></li>
                <li><a href="members.php">Members</a></li>
            </ul>
            <div class="search">
                <span class="icon">
                    <ion-icon name="search-outline" class="searchBtn"></ion-icon>                
                    <ion-icon name="close-outline" class="closeBtn"></ion-icon>
                </span>
            </div>
        </div>
        
        <ion-icon name="menu-outline" class="menuToggle"></ion-icon>

        <div class="searchBox">
            <input id="movie-search-box" class="form-control" type="text" placeholder="Search Here..." onkeyup="findMovies()" onclick = "findMovies()">

            <div class = "search-list" id = "search-list">
                <!-- list here -->
            </div>
        </div>
    </header>

    <main>
        <div class="contentBox">
            <div class="container">
                <div class="form">
                    <div class="contact-info">
                        <p class="text">Welcome to our Contact Us page, the virtual equivalent of ringing our doorbell, where the only thing we're serving is a heaping helping of movie magic! <br>Whether you're itching to see your favorite flick added to our database, have a movie suggestion that might make even Anton Ego crack a smile, or want to shower us with business opportunities (diamond-encrusted popcorn, anyone?), this is the spot. We promise to handle your requests with the care and attention of a director crafting the perfect scene.<br>So go ahead, drop us a line! </p>
                        <div class="info">
                            <div class="information">
                                <img src="images/email.png" class="icon" alt="email" />
                                <p>storyboard@email.com</p>
                            </div>
                        </div>
                    
                        <div class="social-media">
                            <p>Connect with Us!</p>
                            <div class="social-icons">
                                <a href="#"><img src="images/facebook.png" alt="facebook"  class="media-icon"></a>
                                <a href="#"><img src="images/instagram.png" alt="instagram" class="media-icon"></a>
                                <a href="#"><img src="images/tiktok.png" alt="tiktok" class="media-icon"></a>
                                <a href="#"><img src="images/twitter.png" alt="twitter" class="media-icon"></a>
                            </div>
                        </div>
                    </div>
                
                    <div class="contact-form">
                        <span class="circle one"></span>
                        <span class="circle two"></span>
                        
                        <form id="contact_form" method="post" action="contact.php"> 
                            <h3 class="title">Contact Us!</h3>
                            
                            <?php if (!empty($error)): ?>
                                <p><?php echo $error; ?></p>
                            <?php endif; ?>

                            <div class="input-container">
                                <label for="name" id="name_label">Name :</label>
                                <input type="text" name="name" class="input" id="name" />
                                <!--<p class="contactError error" id="name_error">* Required Field</p> -->
                            </div>
                            <div class="input-container">                                
                                <label for="email" >Email :</label>
                                <input type="email" name="email" class="input" id="email" />
                                <!--<p class="contactError error" id="email_error">* Required field</p>
                                <p class="contactError error" id="emailformat_error">* Invalid Email Address</p>-->
                            </div>
                            <div class="input-container textarea">
                                <label for="message" id="message_id">Message :</label>
                                <textarea name="message" class="input" id="message"></textarea>
                                <!--<p class="contactError error" id="message_error">* Required field</p>--> 
                            </div>
                            <p class="center">
                                <button type="submit" id="submit" class="btn">Submit</button>
                                <button type="reset" id="clear" class="btn">Reset</button>
                            </p>
                        </form>
                    </div>
                </div>
                <!--<span class="big-circle2"></span>-->
            </div>

        </div>
    </main>

    <footer>
        <div class="footerContainer">
            <div class="socialIcons">
                <a href=""><ion-icon name="logo-instagram"></ion-icon></a>
                <a href=""><ion-icon name="logo-facebook"></ion-icon></a>
                <a href=""><ion-icon name="logo-twitter"></ion-icon></a>
                <a href=""><ion-icon name="logo-youtube"></ion-icon></a>
                <a href=""><ion-icon name="logo-tiktok"></ion-icon></a>
            </div>
            <div class="footerNav">
                <ul><li><a href="index.html">Home</a></li>
                    <li><a href="reviews.php">Posts</a></li>
                    <li><a href="contact.html">Contact Us</a></li>
                    <li><a href="members.html">Members</a></li>
                </ul>
            </div>
        </div>
        <div class="footerBottom">
            <p>Copyright &copy;2024; No Wrongs Reserved.</p>
        </div>
    </footer>

    <script type="module" src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.esm.js"></script>
    <script nomodule src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.js"></script> 
    <script src="script.js"></script>
</body>
</html>                 
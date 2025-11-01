<?php
require('connect.php');

session_start();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Check if the form fields are set and not empty
    if (isset($_POST['uid']) && isset($_POST['pwd']) && !empty($_POST['uid']) && !empty($_POST['pwd'])) {
        // Sanitize user input
        $username = filter_input(INPUT_POST, 'uid', FILTER_SANITIZE_FULL_SPECIAL_CHARS);
        $pwd =  filter_input(INPUT_POST, 'pwd', FILTER_SANITIZE_FULL_SPECIAL_CHARS);

        //$username = $_POST["uid"];
        //$pwd = $_POST["pwd"];

        $query = "SELECT * FROM users WHERE username = :username";
        $statement = $db -> prepare($query);
        $statement ->bindValue(':username', $username);
        $statement -> execute();
        $user = $statement->fetch(PDO::FETCH_ASSOC); 

        // Verify password if user exists
        if ($user && password_verify($pwd, $user['password'])) {
            // Set session variables
            $_SESSION['user_id'] = $user['user_id'];
            $_SESSION['username'] = $user['username'];

            // Check if the login is for admin
            if ($username === 'admin' && $pwd === 'abc') {
                // Set session variables for admin
                $_SESSION['admin'] = true;
            }

            // Display success message
            $login_success = "Login successful.";

            // Redirect user to a dashboard or home page
            //header("Location: index.html");
            //exit();
        } else {
            // Display login failure message
            $login_error = "Invalid username or password. Please try again.";
        }
    } else {
        // Display error message if form fields are empty
        $login_error = "Both username and password are required.";
    }
}

// Logout functionality
if(isset($_GET['logout'])) {
    // Destroy the session variables
    session_unset();
    session_destroy();
    // Redirect to login page after logout
    header("Location: login.php");
    exit();
}

?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <link rel="stylesheet" href="main.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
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
                <li><a href="members.html">Members</a></li>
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
        <nav id="main-navigation">
			<ul>
				<li><a href="members.php">SIGN UP</a></li>
                <?php
                    if(isset($_SESSION['user_id'])){
                        echo "<li><strong><a href='login.php?logout=true'>LOGOUT</a></strong></li>";

                        if(isset($_SESSION['admin'])){
                            echo "<li><a href='users.php'>USER MANAGEMENT</a></li>";
                        }
                    }
                    else{
                        echo "<li><strong><a href='login.php'>LOGIN</a></strong></li>";                    
                    }
                ?>
			</ul>
		</nav>

        <div class="contentBox">
            <?php
                if(isset($_SESSION['user_id'])){
                    echo "<h1>Profile</h1/>";
                }
                else{
                    echo "<h1>Login</h1/>";                    
                }
            ?>

            <?php 
                if (isset($login_error)) {
                    echo $login_error;
                } 
                elseif (isset($login_success)) {
                    echo $login_success;
                } 
            ?>

            <div id="signup-form">
                <?php if(!isset($_SESSION['user_id'])): ?>
                    <form action="login.php" method="post">
                        <p>
                            <label for="uid">Username:</label>
                            <input type="text" name="uid" placeholder="Username/Email...">
                        </p>
                        <p>
                            <label for="pwd">Password:</label>
                            <input type="password" name="pwd" placeholder="Password...">
                        </p>
                        <input type="submit" name="submit" value="Log In" />
                    </form>
                <?php endif; ?>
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
                    <li><a href="contact.php">Contact Us</a></li>
                    <li><a href="members.php">Members</a></li>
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
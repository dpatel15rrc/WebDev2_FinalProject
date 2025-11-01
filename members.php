<?php
require('connect.php');

session_start();

$error = ' ';

function invalidUid($username){
    return !preg_match("/^[a-zA-Z0-9]*$/", $username);
}

function pwdMatch($pwd, $pwdrepeat){
    return $pwd !== $pwdrepeat;
}

function uidExists($db, $username, $email){
    $query = "SELECT * FROM users WHERE username = :username OR email = :email";
    $statement = $db -> prepare($query);
    $statement->bindValue(':username', $username);
    $statement->bindValue(':email', $email);
    $statement->execute();
    return $statement->rowCount() > 0;
}

function createUser($db, $name, $email, $username, $pwd){
    $hashedPwd = password_hash($pwd, PASSWORD_DEFAULT);

    $query = "INSERT INTO users (name, email, username, password) VALUES (:name, :email, :username, :password)";
    $statement = $db -> prepare($query);
    
    $statement->bindValue(':name', $name);
    $statement->bindValue(':email', $email);
    $statement->bindValue(':username', $username);
    $statement->bindValue(':password', $hashedPwd);
    $statement->execute();
}


if($_POST && !empty($_POST['name']) && !empty($_POST['email']) && !empty($_POST['uid'])
    && !empty($_POST['pwd']) && !empty($_POST['pwdrepeat'])){
    
    $name = filter_input(INPUT_POST, 'name', FILTER_SANITIZE_FULL_SPECIAL_CHARS);
    $email = filter_input(INPUT_POST, 'email', FILTER_VALIDATE_EMAIL);
    $username = filter_input(INPUT_POST, 'uid', FILTER_SANITIZE_FULL_SPECIAL_CHARS);
    $pwd =  filter_input(INPUT_POST, 'pwd', FILTER_SANITIZE_FULL_SPECIAL_CHARS);
    $pwdrepeat =  filter_input(INPUT_POST, 'pwdrepeat', FILTER_SANITIZE_FULL_SPECIAL_CHARS);
    //$pwdrepeat = $_POST["pwdrepeat"];

    //check if the username is valid
    if(invalidUid($username)){
        $error = "Enter a valid username.";
    }
    //password and retyped password match
    elseif(pwdMatch($pwd, $pwdrepeat)){
        $error = "Passwords don't match";
    }
    //if username already exists
    elseif(uidExists($db, $username, $email)){
        $error = "Username/Email already exists.";
    }
    //create the user account and direct them to the login page.
    else{
        createUser($db, $name, $email, $username, $pwd);

        if(isset($_SESSION['admin'])){
            header('Location: members.php');
            exit(); 
        }
        else{
            header('Location: login.php');
            exit(); 
        }
    }
}
elseif($_POST && empty($name) && empty($email) && empty($username) && empty($pwd) && empty($pwdrepeat)){

    $error = "All input fields must be filled.";
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Members</title>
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
        <nav id="main-navigation">
			<ul>
				<li><strong><a href="members.php">SIGN UP</a></strong></li>
                <?php
                    if(isset($_SESSION['user_id'])){
                        echo "<li><a href='login.php?logout=true'>LOGOUT</a></li>";

                        if(isset($_SESSION['admin'])){
                            echo "<li><a href='users.php'>USER MANAGEMENT</a></li>";
                        }
                    }
                    else{
                        echo "<li><a href='login.php'>LOGIN</a></li>";                    
                    }
                ?>
			</ul>
		</nav>

        <div class="contentBox">
            <h1>Signup</h1>

            <?php 
                if (isset($error)) {
                    echo $error;
                } 
            ?>

            <div id="signup-form">
                <form action="members.php" method="post">
                    <p>
                        <label for="name">Name:</label>
                        <input type="text" name="name" placeholder="Full Name...">
                    </p>
                    <p>
                        <label for="email">Email:</label>
                        <input type="email" name="email" placeholder="email...">
                    </p>
                    <p>
                        <label for="uid">Username:</label>
                        <input type="text" name="uid" placeholder="Username...">
                    </p>
                    <p>
                        <label for="pwd">Password:</label>
                        <input type="password" name="pwd" placeholder="Password...">
                    </p>
                    <p>
                        <label for="pwrepeat">Repeat Password:</label>
                        <input type="password" name="pwdrepeat" placeholder="Re-enter Password...">
                    </p>
                    
                    <input type="submit" name="submit" value="Sign Up" />
                </form>
                <br>
                <a href="login.php">Already have an account? Sign In!</a>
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
<?php
require('connect.php');

session_start();

$error = '';

function invalidUid($username){
    return !preg_match("/^[a-zA-Z0-9]*$/", $username);
}

function uidExists($db, $username, $email, $currentUserId){
    $query = "SELECT * FROM users WHERE (username = :username OR email = :email) AND user_id != :currentUserId";
    $statement = $db -> prepare($query);
    $statement->bindValue(':username', $username);
    $statement->bindValue(':email', $email);
    $statement->bindValue(':currentUserId', $currentUserId, PDO::PARAM_INT);
    $statement->execute();
    return $statement->rowCount() > 0;
}

//data entry logic
$id = $_GET['id'];
$query = "SELECT * FROM users WHERE user_id = ?";
$statement = $db->prepare($query);
$statement->execute([$id]);
$user = $statement->fetch(PDO::FETCH_ASSOC);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    
    $name = filter_input(INPUT_POST, 'name', FILTER_SANITIZE_FULL_SPECIAL_CHARS);
    $email = filter_input(INPUT_POST, 'email', FILTER_VALIDATE_EMAIL);
    $username = $_POST["uid"];

    if(empty($name) || empty($email) || empty($username)){
        $error = "All fields must be filled.";
    }
    else{
        if ($_POST['command'] === 'Update') {
            //check if the username is valid
            if(invalidUid($username)){
                $error = "Enter a valid username.";
            }
        
            //if username already exists
            if(uidExists($db, $username, $email, $id)){
                $error = "Username/Email already exists.";
            }

            if(empty($error)) {
                $query = "UPDATE users SET name = :name, email = :email, username = :username WHERE user_id = :id LIMIT 1";
                
                $statement = $db->prepare($query);
                $statement->bindValue(':name', $name);
                $statement->bindValue(':email', $email);
                $statement->bindValue(':username', $username);
                $statement->bindValue(':id', $id, PDO::PARAM_INT);
                if($statement->execute()){
                    header("Location: users.php");
                    exit();
                }
            }
        }
        elseif ($_POST['command'] === 'Delete') {
            // Delete post from the database
            $query = "DELETE FROM users WHERE user_id = :id LIMIT 1";
            $statement = $db->prepare($query);
            $statement->bindValue(':id', $id, PDO::PARAM_INT);
            if($statement->execute()){
                header("Location: users.php");
                exit();    
            }
        }
    }
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit User</title>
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
				<li><a href="members.php">SIGN UP</a></li>
                <?php
                    if(isset($_SESSION['user_id'])){
                        echo "<li><a href='login.php?logout=true'>LOGOUT</a></li>";

                        if(isset($_SESSION['admin'])){
                            echo "<li><strong><a href='users.php'>USER MANAGEMENT</a></strong></li>";
                        }
                    }
                    else{
                        echo "<li><a href='login.php'>LOGIN</a></li>";                    
                    }
                ?>
			</ul>
		</nav>

        <div class="contentBox">
            <h1>Edit User</h1>

            <?php 
                if (isset($error)) {
                    echo $error;
                } 
            ?>

            <div id="signup-form">
                <form action="editUser.php?id=<?= $user['user_id'] ?>" method="post">
                    <p>
                        <label for="name">Name:</label>
                        <input type="text" name="name" placeholder="Full Name..." value="<?= $user['name']?>" >
                    </p>
                    <p>
                        <label for="email">Email:</label>
                        <input type="email" name="email" placeholder="email..." value="<?= $user['email']?>" >
                    </p>
                    <p>
                        <label for="uid">Username:</label>
                        <input type="text" name="uid" placeholder="Username..." value="<?= $user['username']?>" >
                    </p>
                    <!--
                    <p>
                        <label for="pwd">Password:</label>
                        <input type="password" name="pwd" placeholder="Password...">
                    </p>
                    --->
                    <input type="hidden" name="id" value="<?= $user['user_id'] ?>" />
                    <input type="submit" name="command" value="Update" />
                    <input type="submit" name="command" value="Delete" onclick="return confirm('Are you sure you wish to delete this user?')" />
                </form>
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
<?php

require('connect.php');

$query = "SELECT * FROM movies ORDER BY date DESC LIMIT 10";
$statement = $db->prepare($query);
$statement->execute();
$movies = $statement->fetchAll();

function formatDateTime($dateTimeString) {
    return date("F j, Y, g:i a", strtotime($dateTimeString));
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Movie Reviews</title>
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
				<li><a href="allReviews.php">ALL REVIEWS</a></li>
				<li><strong><a href="reviews.php">RECENT REVIEWS</a></strong></li>
				<li><a href="create.php">NEW REVIEW</a></li>
                <li>
                    <form action="reviewSearch.php" method="GET" class="search-form">
                        <input type="text" name="keyword" placeholder=" Search Reviews..." size="25">
                        <button type="submit1" class="search-btn">Search</button>
                    </form>
                </li>
			</ul>
		</nav>

        <div class="contentBox">
            <h1>Movie Reviews</h1>
            <div id="all_blogs">
                <?php foreach ($movies as $movie): ?>
                    <div class="blog_post">
                        <!--<h2><a href="post.php?id=<?= $movie['movie_id'] ?>"><?= $movie['name']; ?></a></h2>-->
                        <h2><a href="post/<?= $movie['movie_id'] ?>/<?= $movie['slug'] ?>"><?= $movie['name']; ?></a></h2> 
                        <p>
                            <small>
                                <?= formatDateTime($movie['date']) . " - "; ?>
                                <a href="edit.php?id=<?= $movie['movie_id'] ?>">edit</a>
                            </small>
                        </p>
                        <div class="blog_content">
                            <p>
                            <?php $content = $movie['review'];
                                if (strlen($movie['review']) > 200): ?>
                                    <?= substr($content, 0, 200) . '...' ?>
                                    <a href="post.php?id=<?= $movie['movie_id'] ?>">Read Full Post</a>
                                <?php else: ?>
                                    <?php
                                        $decodedContent = html_entity_decode($movie['review']);
                                        echo $decodedContent;
                                    ?>

                                    <!--<?= $movie['review']; ?>-->
                                <?php endif; ?>
                            </p>
                        </div>
                    </div>
                <?php endforeach; ?>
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
                <ul><li><a href="">Home</a></li>
                    <li><a href="">Posts</a></li>
                    <li><a href="">Contact Us</a></li>
                    <li><a href="">Members</a></li>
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
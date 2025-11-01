<?php
//commenting out the authenticate will make the Tiny editor work.

session_start();

require('connect.php');
//require('authenticate.php');

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$error = ' ';

// Generate slug from title
function generate_slug($title) {
    $slug = strtolower($title);
    $slug = str_replace(' ', '-', $slug);
    return $slug;
}

// image logic
// file_upload_path() - Safely build a path String that uses slashes appropriate for our OS.
// Default upload path is an 'uploads' sub-folder in the current folder.
function file_upload_path($original_filename, $upload_subfolder_name = 'uploads') {
   $current_folder = dirname(__FILE__);
   $path_segments = [$current_folder, $upload_subfolder_name, basename($original_filename)];
   return join(DIRECTORY_SEPARATOR, $path_segments);
}

//image resize function
function resize_image($file, $w, $h, $target_file) {
    list($width, $height) = getimagesize($file);
    $source = imagecreatefromjpeg($file);
    $target = imagecreatetruecolor($w, $h);
    imagecopyresampled($target, $source, 0, 0, 0, 0, $w, $h, $width, $height);
    imagejpeg($target, $target_file); 
}

// file_is_an_image() - Checks the mime-type & extension of the uploaded file for "image-ness".
function file_is_an_image($temporary_path, $new_path) {
    $allowed_mime_types      = ['image/gif', 'image/jpeg', 'image/png'];
    $allowed_file_extensions = ['gif', 'jpg', 'jpeg', 'png'];
    
    $actual_file_extension   = pathinfo($new_path, PATHINFO_EXTENSION);
    $actual_mime_type        = getimagesize($temporary_path)['mime'];
    
    $file_extension_is_valid = in_array($actual_file_extension, $allowed_file_extensions);
    $mime_type_is_valid      = in_array($actual_mime_type, $allowed_mime_types);
    
    return $file_extension_is_valid && $mime_type_is_valid;
}

$image_upload_detected = isset($_FILES['image']) && ($_FILES['image']['error'] === 0);
$upload_error_detected = isset($_FILES['image']) && ($_FILES['image']['error'] > 0);
if ($image_upload_detected) { 
    $image_filename        = $_FILES['image']['name'];
    $temporary_image_path  = $_FILES['image']['tmp_name'];
    $new_image_path        = file_upload_path($image_filename);
    if (file_is_an_image($temporary_image_path, $new_image_path)) {
        move_uploaded_file($temporary_image_path, $new_image_path);

        // Resize the uploaded image
        resize_image($new_image_path, 736, 1090, $new_image_path);
    } 
    else {
        $error = 'Uploaded file is not a valid image.';
    }
}

//inserting data into the database.
if ($_POST && !empty($_POST['title']) && !empty($_POST['content'])) {
    $title = filter_input(INPUT_POST, 'title', FILTER_SANITIZE_FULL_SPECIAL_CHARS);
    $content = filter_input(INPUT_POST, 'content', FILTER_SANITIZE_FULL_SPECIAL_CHARS);
    $rating = filter_input(INPUT_POST, 'rating', FILTER_VALIDATE_FLOAT);

    if(isset($_POST['genre']) && !empty($_POST['genre'])){
        $genre = $_POST['genre'];
    }
    else{
        $genre = null;
    }

    if(isset($_POST['type']) && !empty($_POST['type'])){
        $type = $_POST['type'];
    }
    else{
        $type = null;
    }

    if (strlen($title) < 1 || strlen($content) < 1) {
        $error = 'Title and content must be at least 1 character long.';
    } else {
        $slug = generate_slug($title);

        $query = "INSERT INTO movies (name, genre_name, type_name, rating, review, poster, slug) VALUES (:title, :genre, :type, :rating, :content, :poster, :slug)";
        $statement = $db->prepare($query);

        $statement->bindValue(':title', $title);
        $statement->bindValue(':genre', $genre);
        $statement->bindValue(':type', $type);
        $statement->bindValue(':rating', $rating);
        $statement->bindValue(':content', $content);
        $statement->bindValue(':slug', $slug);

        if ($image_upload_detected){
            // If image was uploaded, bind its filename to the query
            $statement->bindValue(':poster', $image_filename);
        } 
        else {
            // If no image was uploaded, bind null to the query
            $statement->bindValue(':poster', null);
        }

        if ($statement->execute()) {
            // Successful insertion, redirect to index.php
            //header('Location: reviews.php?id=' . $insert_id . '&slug=' . $slug);
            header('Location: reviews.php');
            exit();
        }

        $insert_id = $db->lastInsertId();
    }
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>New Review</title>
    <link rel="stylesheet" href="main.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Mohave:ital,wght@0,300..700;1,300..700&display=swap" rel="stylesheet">
    <script src="https://cdn.tiny.cloud/1/344z0jnzcnhgmngzr53enxhvkic6hf7xzvnmw9d4sko9129l/tinymce/7/tinymce.min.js" referrerpolicy="origin"></script>
</head>

<body>
    <script>
      tinymce.init({
        selector: '#content'
      });
    </script>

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
				<li><a href="reviews.php">RECENT REVIEWS</a></li>
				<li><strong><a href="create.php">NEW REVIEW</a></strong></li>
                <li>
                    <form action="reviewSearch.php" method="GET" class="search-form">
                        <input type="text" name="keyword" placeholder=" Search Reviews...">
                        <button type="submit">Search</button>
                    </form>
                </li>
            </ul>
		</nav>

        <div class="contentBox">
            <h1>New Review</h1>
            <div id="all_blogs">
                <?php if (!empty($error)): ?>
                    <p><?php echo $error; ?></p>
                <?php endif; ?>
                
                <form action="create.php" method="post" enctype='multipart/form-data'>
                    <fieldset>
                        <p>
                            <h5><label for="title">Title</label></h5>
                            <input name="title" id="title" size="50" />
                        </p>
                        <p>
                            <h5><label for="genre">Genre</label></h5>
                            <select id="genre" name="genre">
                                <option value=""></option>
                                <option value="Action">Action</option>
                                <option value="Comedy">Comedy</option>
                                <option value="Drama">Drama</option>
                                <option value="Fantasy">Fantasy</option>
                                <option value="Horror">Horror</option>
                                <option value="Romance">Romance</option>
                                <option value="Mystery">Mystery</option>
                                <option value="Thriller">Thriller</option>
                                <option value="Science Fiction">Science Fiction</option>
                                <option value="Adventure">Adventure</option>
                                <option value="TrueCrime">True Crime</option>
                                <option value="Musical">Musical</option>
                                <option value="Historical Fiction">Historical Fiction</option>
                                <option value="Rom-Com">Rom-Com</option>
                                <option value="Animation">Animation</option>
                                <option value="Art">Art</option>
                            </select>
                        </p>
                        <p>
                            <h5><label for="type">Type</label></h5>
						    <ul>
						    	<li id="type">
                                    <p>
						    		    <input id="movie" name="type" type="radio" value="Movie"/>
						    		    <label for="movie">Movie</label>
						    		    <input id="tvSeries" name="type" type="radio" value="TV Series"/>
						    		    <label for="tvSeries">TV Series</label>
						    		    <input id="webSeries" name="type" type="radio" value="Web Series"/>
						    		    <label for="webSeries">Web Series</label>
						    		    <input id="shortFilm" name="type" type="radio" value="Short Film"/>
						    		    <label for="shortFilm">Short Film</label>
						    		    <input id="documentary" name="type" type="radio" value="Documentary"/>
						    		    <label for="documentary">Documentary</label>
						    		    <input id="docuSeries" name="type" type="radio" value="Docu-Series"/>
						    		    <label for="docuSeries">Docu-Series</label>
						    		    <input id="limitedSeries" name="type" type="radio" value="Limited Series"/>
						    		    <label for="limitedSeries">Limited Series</label>
						    		</p>
						    	</li>
						    </ul>
                        </p>
                        <p>
                            <h5><label for="rating">Rating</label></h5>
                            <input type="number" step="0.01" min="0" max="5" name="rating" id="rating" size="5" /> <strong>/ 5</strong>
                        </p>
                        <p>
                            <h5><label for="content">Review</label></h5>
                            <textarea id="content" name="content" rows="4" cols="75"></textarea>
                            <!--<textarea name="content" id="content" rows="4" cols="75"></textarea>-->
                        </p>
                        <p>
                            <!-- Upload Image -->
                            <h5><label for='image'>Upload Poster:</label></h5>
                            <input type='file' name='image' id='image'>
                        </p>
                        <?php if(isset($_SESSION['admin'])): ?>
                        <p>
                            <h5><label for="slug">Slug</label></h5>
                            <input name="slug" id="slug" size="30" />
                        </p>
                        <?php endif; ?>
                        <p>
                            <input type="submit" name="submit" value="Create" />
                        </p>
                    </fieldset>
                </form>

                 <!-- Error handling 
                <?php if (!empty($error)): ?>
                    <p><?php echo $error; ?></p>
                <?php endif; ?>-->

                <!--image errors-->
                <?php if ($upload_error_detected): ?>

                <p>Error Number: <?= $_FILES['image']['error'] ?></p>

                <?php elseif ($image_upload_detected): ?>
                
                <p>Client-Side Filename: <?= $_FILES['image']['name'] ?></p>
                <p>Apparent Mime Type:   <?= $_FILES['image']['type'] ?></p>
                <p>Size in Bytes:        <?= $_FILES['image']['size'] ?></p>
                <p>Temporary Path:       <?= $_FILES['image']['tmp_name'] ?></p>
                
                <?php endif ?>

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
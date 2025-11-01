 <?php

  define('ADMIN_LOGIN','user');

  define('ADMIN_PASSWORD','password');

  // Exclude authentication for the TinyMCE script
  if (strpos($_SERVER['REQUEST_URI'], 'tinymce.min.js') !== false) {
      // Return without performing authentication check
      return;
  }

  if (!isset($_SERVER['PHP_AUTH_USER']) || !isset($_SERVER['PHP_AUTH_PW'])

      || ($_SERVER['PHP_AUTH_USER'] != ADMIN_LOGIN)

      || ($_SERVER['PHP_AUTH_PW'] != ADMIN_PASSWORD)) {

    header('HTTP/1.1 401 Unauthorized');

    header('WWW-Authenticate: Basic realm="Our Blog"');

    exit("Access Denied: Username and password required.");

  }

   

?>
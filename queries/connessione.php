<html>
  <head>
    <title>Connection</title>
  </head>
  <body>
    <?php
    $host = "localhost";  
    $username = "gtesse";
    $dbname = "my_gtesse";
    $conn = new mysqli($host, $username,null, $dbname);
    if ($conn->connect_error) {
        echo "Connessione fallita: " . $conn->connect_error;
        exit;
    }
    ?>
  </body>
</html>
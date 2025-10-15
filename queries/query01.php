<!DOCTYPE html>
<html lang="it">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Informazioni Film</title>
</head>
<body>
<h2>Il nome di tutte le sale di Pisa</h2>
<?php
// Connessione al database
include 'connessione.php';

// Verifica se il parametro è stato passato

  // Query per ottenere le informazioni del film
  $querySale = "SELECT Nome FROM Cinema_Sale WHERE Città = 'Pisa'";
  $resultSale = $conn->query($querySale);

  if ($resultSale->num_rows > 0) {
      echo "<p>Nomi: <br>";
    while ($rowSale = $resultSale->fetch_assoc()) {
      echo $rowSale['Nome'] . "<br> ";
    }
    echo "</p>";

  } else {
    echo "<p>Sale non trovate.</p>";
  }

  $resultSale->free();

// Chiudi la connessione al database
$conn->close();
?>

</body>
</html>

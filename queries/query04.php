<!DOCTYPE html>
<html lang="it">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Informazioni Film</title>
</head>
<body>
<h2>I titolo dei film dello stesso regista di “Casablanca”</h2>
<?php
// Connessione al database
include 'connessione.php';

// Verifica se il parametro è stato passato
  // Query per ottenere le informazioni del film
  $queryFilm = "SELECT f.Titolo
  FROM Cinema_Films f JOIN Cinema_Direzioni d on ('Id_Film') 
  JOIN Cinema_Registi r on ('Id_Regista')
  WHERE (SELECT r.Id_Regista FROM Cinema_Films f JOIN Cinema_Direzioni d on ('Id_Film') 
  JOIN Cinema_Registi r on ('Id_Regista') WHERE f.Titolo='Casablanca')=d.Id_Regista";
  $resultFilm = $conn->query($queryFilm);

  if ($resultFilm->num_rows > 0) {
   echo "<p>Nomi: <br>";
    while ($rowFilm = $resultFilm->fetch_assoc()) {
      echo $rowFilm['Titolo'] . "<br> ";
    }
  } else {
    echo "<p>Film non trovati.</p>";
  }

  $resultFilm->free();

// Chiudi la connessione al database
$conn->close();
?>

</body>
</html>

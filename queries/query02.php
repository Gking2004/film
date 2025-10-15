<!DOCTYPE html>
<html lang="it">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Informazioni Film</title>
</head>
<body>
<h2>Il titolo dei film di F. Fellini prodotti dopo il 1960</h2>
<?php
// Connessione al database
include 'connessione.php';

// Verifica se il parametro è stato passato

  // Query per ottenere le informazioni del film
  $queryFilm = "SELECT f.Titolo 
  FROM Cinema_Films f JOIN Cinema_Direzioni d on f.Id_Film=d.Id_Film
  JOIN Cinema_Registi r on d.Id_Regista=r.Id_Regista
  WHERE r.Cognome = 'Fellini' and f.Anno>1960";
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

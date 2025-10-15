<!DOCTYPE html>
<html lang="it">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Informazioni Film</title>
</head>
<body>
<h2>Per ogni film in cui recita un attore francese, il titolo del film e il nome dell’attore</h2>
<?php
// Connessione al database
include 'connessione.php';

// Verifica se il parametro è stato passato
  // Query per ottenere le informazioni del film
  $queryFilm = "SELECT f.Titolo,att.Nome,att.Cognome
  FROM Cinema_Films f JOIN Cinema_Recitazioni r on r.Id_Film=f.Id_film
  JOIN Cinema_Attori att on r.Id_Attore=att.Id_Attore
  WHERE att.Nazionalità='Francese'";
  $resultFilm = $conn->query($queryFilm);

  if ($resultFilm->num_rows > 0) {
   echo "<p>Nomi: <br>";
    while ($rowFilm = $resultFilm->fetch_assoc()) {
      echo $rowFilm['Titolo'] ."<br> ";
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

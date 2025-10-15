<!DOCTYPE html>
<html lang="it">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Informazioni Film</title>
</head>
<body>
<h2>l titolo e la durata dei film di fantascienza giapponesi o francesi prodotti dopo il 1990</h2>
<?php
// Connessione al database
include 'connessione.php';

// Verifica se il parametro è stato passato

  // Query per ottenere le informazioni del film
  $queryFilm = "SELECT f.Titolo, f.Durata
  FROM Cinema_Films f JOIN Cinema_Appartenenze a on f.Id_film=a.Id_film
  JOIN Cinema_Generi g on g.Id_genere=a.Id_Genere 
  WHERE f.Anno>1990 and (Nazionalita='Francia' or Nazionalita='Giappone')";
  $resultFilm = $conn->query($queryFilm);

  if ($resultFilm->num_rows > 0) {
   echo "<p>Nomi: <br>";
    while ($rowFilm = $resultFilm->fetch_assoc()) {
      echo $rowFilm['Titolo'] . " ".$rowFilm['Durata'] . "<br> ";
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

<!DOCTYPE html>
<html lang="it">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Informazioni Film</title>
</head>
<body>
<h2>Il titolo dei film in cui recita M. Mastroianni oppure S.Loren</h2>
<?php
// Connessione al database
include 'connessione.php';

// Verifica se il parametro è stato passato
  // Query per ottenere le informazioni del film
  $queryFilm = "SELECT DISTINCT f.Titolo
  FROM Cinema_Films f JOIN Cinema_Recitazioni r on r.Id_Film=f.Id_film
  JOIN Cinema_Attori att on r.Id_Attore=att.Id_Attore
  WHERE (att.Nome='Marcello' and att.Cognome='Mastroianni')
  OR (att.Nome='Sophia' and att.Cognome='Loren')";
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

<h2>Il titolo dei film in cui recita M. Mastroianni e S.Loren</h2>
<?php
// Connessione al database
include 'connessione.php';

// Verifica se il parametro è stato passato
  // Query per ottenere le informazioni del film
  $queryFilm = "SELECT f.Titolo
FROM Cinema_Films f
JOIN Cinema_Recitazioni r ON r.Id_Film = f.Id_Film
JOIN Cinema_Attori att ON r.Id_Attore = att.Id_Attore
WHERE (att.Nome = 'Marcello' AND att.Cognome = 'Mastroianni')
   OR (att.Nome = 'Sophia' AND att.Cognome = 'Loren')
GROUP BY f.Titolo
HAVING COUNT(DISTINCT att.Id_Attore) = 2"
;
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

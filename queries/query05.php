<!DOCTYPE html>
<html lang="it">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Informazioni Film</title>
</head>
<body>
<h2>Il titolo ed il genere dei film proiettati il giorno di Natale 2004</h2>
<?php
// Connessione al database
include 'connessione.php';

// Verifica se il parametro è stato passato
  // Query per ottenere le informazioni del film
  $queryFilm = "SELECT f.Titolo,g.Nome
  FROM Cinema_Films f JOIN Cinema_Appartenenze a on a.Id_Film=f.Id_film 
  JOIN Cinema_Generi g on g.Id_Genere=a.Id_Genere
  JOIN Cinema_Proiezione p on p.Id_Film=f.Id_film
  JOIN Cinema_Sale s on p.Id_Sala=p.Id_Sala
  WHERE p.Data='2004-12-25'";
  $resultFilm = $conn->query($queryFilm);

  if ($resultFilm->num_rows > 0) {
   echo "<p>Nomi: <br>";
    while ($rowFilm = $resultFilm->fetch_assoc()) {
      echo $rowFilm['Titolo'] ." ".$rowFilm['Nome'] ."<br> ";
    }
  } else {
    echo "<p>Film non trovati.</p>";
  }

  $resultFilm->free();

// Chiudi la connessione al database
$conn->close();
?>

<h2>Il titolo ed il genere dei film proiettati a Napoli il giorno di Natale 2004</h2>
<?php
// Connessione al database
include 'connessione.php';

// Verifica se il parametro è stato passato
  // Query per ottenere le informazioni del film
  $queryFilm = "SELECT f.Titolo,g.Nome
  FROM Cinema_Films f JOIN Cinema_Appartenenze a on a.Id_Film=f.Id_film 
  JOIN Cinema_Generi g on g.Id_Genere=a.Id_Genere
  JOIN Cinema_Proiezione p on p.Id_Film=f.Id_film
  JOIN Cinema_Sale s on p.Id_Sala=p.Id_Sala
  WHERE p.Data='2004-12-25' and città='Napoli'";
  $resultFilm = $conn->query($queryFilm);

  if ($resultFilm->num_rows > 0) {
   echo "<p>Nomi: <br>";
    while ($rowFilm = $resultFilm->fetch_assoc()) {
      echo $rowFilm['Titolo'] ." ".$rowFilm['Nome'] ."<br> ";
    }
  } else {
    echo "<p>Film non trovati.</p>";
  }

  $resultFilm->free();

// Chiudi la connessione al database
$conn->close();
?>
<h2>I nomi delle sale di Napoli in cui il giorno di Natale 2004 è stato proiettato un film con R.Williams</h2>
<?php
// Connessione al database
include 'connessione.php';

// Verifica se il parametro è stato passato
  // Query per ottenere le informazioni del film
  $queryFilm = "SELECT s.Nome
  FROM Cinema_Films f JOIN Cinema_Appartenenze a on a.Id_Film=f.Id_film 
  JOIN Cinema_Generi g on g.Id_Genere=a.Id_Genere
  JOIN Cinema_Proiezione p on p.Id_Film=f.Id_film
  JOIN Cinema_Sale s on p.Id_Sala=p.Id_Sala
  JOIN Cinema_Recitazioni r on ('Id_Film')
  JOIN Cinema_Attori at on ('Id_Attore')
  WHERE p.Data='2004-12-25' and città='Napoli' and at.Nome='Robin' and at.Cognome='Williams'";
  $resultFilm = $conn->query($queryFilm);

  if ($resultFilm->num_rows > 0) {
   echo "<p>Nomi: <br>";
    while ($rowFilm = $resultFilm->fetch_assoc()) {
      echo $rowFilm['Nome'] ."<br> ";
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

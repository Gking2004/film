<!DOCTYPE html>
<html lang="it">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Informazioni Film</title>
  <style>
    table {
      width: 50%;
      border-collapse: collapse;
      margin: 20px 0;
    }
    th, td {
      border: 1px solid #ddd;
      padding: 8px;
    }
    th {
      background-color: #f4f4f4;
      text-align: left;
    }
    td {
      text-align: center;
    }
  </style>
</head>
<body>
<h2>Per ogni film che è stato proiettato a Pisa nel gennaio 2005, il titolo del film e il nome della sala</h2>
<?php
// Connessione al database
include 'connessione.php';

// Verifica se il parametro è stato passato

  // Query per ottenere le informazioni del film
  $querySale = "SELECT s.Nome, f.Titolo 
FROM Cinema_Sale s
JOIN Cinema_Proiezione p ON p.Id_Sala = s.Id_Sala
JOIN Cinema_Films f ON f.Id_Film = p.Id_Film
WHERE s.Città = 'Pisa' AND YEAR(p.Data) = 2005 AND MONTH(p.Data) = 1";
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


?>

<h2>Il numero di sale di Pisa con più di 60 posti</h2>
<?php


// Verifica se il parametro è stato passato

  // Query per ottenere le informazioni del film
  $querySale = "SELECT COUNT(s.Nome) as Sale
FROM Cinema_Sale s
WHERE s.Città = 'Pisa' AND s.Posti>60";
  $resultSale = $conn->query($querySale);

  if ($resultSale->num_rows > 0) {
      echo "<p>Numero sale: <br>";
    while ($rowSale = $resultSale->fetch_assoc()) {
      echo $rowSale['Sale'] . "<br> ";
    }
    echo "</p>";

  } else {
    echo "<p>Sale non trovate.</p>";
  }

  $resultSale->free();

?>

<h2>Il numero totale di posti nelle sale di Pisa</h2>
<?php

// Verifica se il parametro è stato passato

  // Query per ottenere le informazioni del film
  $querySale = "SELECT SUM(s.Posti) as Posti
FROM Cinema_Sale s
WHERE s.Città = 'Pisa'";
  $resultSale = $conn->query($querySale);

  if ($resultSale->num_rows > 0) {
      echo "<p>Posti totali: <br>";
    while ($rowSale = $resultSale->fetch_assoc()) {
      echo $rowSale['Posti'] . "<br> ";
    }
    echo "</p>";

  } else {
    echo "<p>Sale non trovate.</p>";
  }

  $resultSale->free();

?>

<h2>Per ogni sala di Pisa, che nel mese di gennaio 2005 ha incassato più di 20000 €
, il nome della sala e l’incasso totale
(sempre del mese di gennaio 2005)</h2>
<?php
function stampaTabella($conn, $query, $titoloColonne) {
    $result = $conn->query($query);

    echo "<table>";
    echo "<tr>";
    foreach ($titoloColonne as $colonna) {
        echo "<th>$colonna</th>";
    }
    echo "</tr>";

    if ($result && $result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            echo "<tr>";
            foreach ($titoloColonne as $key => $colonna) {
                echo "<td>" . $row[$key] . "</td>";
            }
            echo "</tr>";
        }
    } else {
        echo "<tr><td colspan='" . count($titoloColonne) . "'>Dati non trovati.</td></tr>";
    }

    echo "</table>";

    if ($result) {
        $result->free();
    }
}

// Query 1: Numero di sale per ogni città
$queryIncassi = "SELECT s.Nome,SUM(p.Incasso) as Incasso
FROM  Cinema_Sale s
JOIN Cinema_Proiezione p on s.Id_Sala=p.Id_Sala
WHERE s.Città='Pisa'and Incasso>20000 and MONTH(p.Data)=1
GROUP BY s.Nome";
stampaTabella($conn, $queryIncassi, ['Nome' => 'Nome Sala', 'Incasso' => 'Incasso']);

?>
<h2>I titoli dei film che non sono mai stati proiettati a Pisa</h2>
<?php
// Query 1: Numero di sale per ogni città
$queryIncassi = "SELECT DISTINCT f.Titolo as Nome
FROM  Cinema_Sale s
JOIN Cinema_Proiezione p on s.Id_Sala=p.Id_Sala
JOIN Cinema_Films f on f.Id_film=p.Id_Film
WHERE NOT s.Città='Pisa'";
stampaTabella($conn, $queryIncassi, ['Nome' => 'Nome']);

?>

<h2>I titoli dei film che sono stati proiettati solo a Pisa</h2>
<?php
// Query 1: Numero di sale per ogni città
$queryIncassi = "SELECT DISTINCT f.Titolo as Nome
FROM  Cinema_Sale s
JOIN Cinema_Proiezione p on s.Id_Sala=p.Id_Sala
JOIN Cinema_Films f on f.Id_film=p.Id_Film
WHERE s.Città='Pisa'
GROUP BY f.Titolo
HAVING COUNT(DISTINCT p.id_Sala) = 1";
stampaTabella($conn, $queryIncassi, ['Nome' => 'Nome']);

// Chiudi la connessione al database
$conn->close();
?>
</body>
</html>

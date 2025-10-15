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
<h2>Per ogni regista, il numero di film diretti dopo il 1990</h2>
<?php
include 'connessione.php';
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
$querySale = "SELECT r.Nome,r.Cognome,COUNT(f.Titolo) as Numero_Film
FROM Cinema_Registi r
JOIN Cinema_Direzioni d on r.Id_Regista=d.Id_Regista
JOIN Cinema_Films f on f.Id_film=d.Id_Film
GROUP BY r.Nome,r.Cognome";
stampaTabella($conn, $querySale, ['Nome' => 'Nome', 'Cognome' => 'Cognome','Numero_Film' => 'Numero Film']);


?>

<h2>Per ogni regista, l’incasso totale di tutte le proiezioni dei suoi film</h2>
<?php
// Query 1: Numero di sale per ogni città
$queryIncassi = "SELECT r.Nome,r.Cognome,SUM(p.Incasso) as Incasso
FROM Cinema_Registi r
JOIN Cinema_Direzioni d on r.Id_Regista=d.Id_Regista
JOIN Cinema_Films f on f.Id_film=d.Id_Film
JOIN Cinema_Proiezione p on d.Id_Film=p.Id_Film
JOIN Cinema_Sale s on s.Id_Sala=p.Id_Sala
GROUP BY r.Nome,r.Cognome";
stampaTabella($conn, $queryIncassi, ['Nome' => 'Nome', 'Cognome' => 'Cognome','Incasso' => 'Incasso']);

?>

<h2> Per ogni film di S.Spielberg, il titolo del film, il numero totale di proiezioni a Pisa e l’incasso totale</h2>
<?php
// Query 1: Numero di sale per ogni città
$queryIncassi = "SELECT r.Nome,r.Cognome,f.Titolo,COUNT(p.Incasso) Proiezioni,SUM(p.Incasso) as Incasso
FROM Cinema_Registi r
JOIN Cinema_Direzioni d on r.Id_Regista=d.Id_Regista
JOIN Cinema_Films f on f.Id_film=d.Id_Film
JOIN Cinema_Proiezione p on d.Id_Film=p.Id_Film
JOIN Cinema_Sale s on s.Id_Sala=p.Id_Sala
WHERE r.Nome='Steven' and r.Cognome='Spielberg' and s.Città='Pisa'";
stampaTabella($conn, $queryIncassi, ['Nome' => 'Nome', 'Cognome' => 'Cognome','Titolo' => 'Titolo','Proiezioni' => 'Proiezioni','Incasso' => 'Incasso']);

?>

<h2> Per ogni regista e per ogni attore, il numero di film del regista con l’attore</h2>
<?php
// Query 1: Numero di sale per ogni città
$queryIncassi = "SELECT DISTINCT r.Nome as nr,r.Cognome as cr,a.Nome as na,a.Cognome as ca,f.Titolo as Film
FROM Cinema_Registi r
JOIN Cinema_Direzioni d on r.Id_Regista=d.Id_Regista
JOIN Cinema_Films f on f.Id_film=d.Id_Film
JOIN Cinema_Recitazioni re on re.Id_Film=f.Id_film
JOIN Cinema_Attori a on a.Id_Attore=re.Id_Attore";
stampaTabella($conn, $queryIncassi, ['nr' => 'Nome Regista', 'cr' => 'Cognome Regista','na' => 'Nome Attore', 'ca' => 'Cognome Attore','Film' => 'Film Totali']);

?>

<h2> Il regista ed il titolo dei film in cui recitano meno di 6 attori</h2>
<?php
// Query 1: Numero di sale per ogni città
$queryIncassi = "SELECT	DISTINCT  r.Nome AS nr, r.Cognome AS cr,COUNT(a.Nome) as Counter,f.Titolo AS Film
FROM Cinema_Registi r
JOIN Cinema_Direzioni d ON r.Id_Regista = d.Id_Regista
JOIN Cinema_Films f ON f.Id_film = d.Id_Film
JOIN Cinema_Recitazioni re ON re.Id_Film = f.Id_film
JOIN Cinema_Attori a ON a.Id_Attore = re.Id_Attore
GROUP BY Film
HAVING COUNT(a.Nome)<6";
stampaTabella($conn, $queryIncassi, ['nr' => 'Nome Regista', 'cr' => 'Cognome Regista','Film' => 'Film','Counter' => 'Attori']);
$conn->close();
?>
</body>
</html>

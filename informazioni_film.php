<!DOCTYPE html>
<html lang="it" data-theme="emerald">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Informazioni Film</title>

  <!-- DaisyUI + Tailwind CDN -->
  <link href="https://cdn.jsdelivr.net/npm/daisyui@4.10.1/dist/full.min.css" rel="stylesheet" />
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-base-200 min-h-screen flex justify-center p-6">

  <div class="card w-full max-w-2xl bg-base-100 shadow-lg p-6">
    <?php
    include 'queries/connessione.php';

    if (isset($_GET['film'])) {
      $nomeFilm = $conn->real_escape_string($_GET['film']);

      $queryFilm = "SELECT * FROM Cinema_Films WHERE Titolo = '$nomeFilm'";
      $resultFilm = $conn->query($queryFilm);

      if ($resultFilm->num_rows > 0) {
        $rowFilm = $resultFilm->fetch_assoc();

        echo "<h2 class='text-2xl font-bold mb-4'>🎬 " . $rowFilm['Titolo'] . "</h2>";
        echo "<p><strong>Anno:</strong> " . $rowFilm['Anno'] . "</p>";
        echo "<p><strong>Nazionalità:</strong> " . $rowFilm['Nazionalita'] . "</p>";

        // Attori
        $queryAttori = "SELECT DISTINCT Cinema_Attori.Nome, Cinema_Attori.Cognome FROM Cinema_Attori
                        JOIN Cinema_Recitazioni ON Cinema_Attori.Id_Attore = Cinema_Recitazioni.Id_Attore
                        WHERE Cinema_Recitazioni.Id_Film = " . $rowFilm['Id_film'];
        $resultAttori = $conn->query($queryAttori);

        echo "<p><strong>Attori:</strong> ";
        while ($rowAttore = $resultAttori->fetch_assoc()) {
          echo $rowAttore['Nome'] . " " . $rowAttore['Cognome'] . ", ";
        }
        echo "</p>";

        // Regista
        $queryRegista = "SELECT DISTINCT Cinema_Registi.Nome, Cinema_Registi.Cognome FROM Cinema_Registi
                         JOIN Cinema_Direzioni ON Cinema_Registi.Id_Regista = Cinema_Direzioni.Id_Regista
                         WHERE Cinema_Direzioni.Id_Film = " . $rowFilm['Id_film'];
        $resultRegista = $conn->query($queryRegista);

        if ($resultRegista->num_rows > 0) {
          $rowRegista = $resultRegista->fetch_assoc();
          echo "<p><strong>Regista:</strong> " . $rowRegista['Nome'] . " " . $rowRegista['Cognome'] . "</p>";
        }

        // Generi
        $queryGeneri = "SELECT DISTINCT Cinema_Generi.Nome FROM Cinema_Generi
                        JOIN Cinema_Appartenenze ON Cinema_Generi.Id_Genere = Cinema_Appartenenze.Id_Genere
                        WHERE Cinema_Appartenenze.Id_Film = " . $rowFilm['Id_film'];
        $resultGeneri = $conn->query($queryGeneri);

        echo "<p><strong>Generi:</strong> ";
        while ($rowGenere = $resultGeneri->fetch_assoc()) {
          echo $rowGenere['Nome'] . ", ";
        }
        echo "</p>";

        // Sale
        $queryProiezioni = "SELECT DISTINCT Cinema_Sale.Nome FROM Cinema_Sale
                            JOIN Cinema_Proiezione ON Cinema_Sale.Id_Sala = Cinema_Proiezione.Id_Sala
                            WHERE Cinema_Proiezione.Id_Film = " . $rowFilm['Id_film'];
        $resultProiezioni = $conn->query($queryProiezioni);

        echo "<p><strong>Proiezioni nelle sale:</strong> ";
        while ($rowSala = $resultProiezioni->fetch_assoc()) {
          echo $rowSala['Nome'] . ", ";
        }
        echo "</p>";

      } else {
        echo "<div class='alert alert-error'>Film non trovato.</div>";
      }

      $resultFilm->free();
      $resultAttori->free();
      $resultRegista->free();
      $resultGeneri->free();
      $resultProiezioni->free();

    } else {
      echo "<div class='alert alert-warning'>Parametro del film mancante.</div>";
    }

    $conn->close();
    ?>

    <div class="mt-6">
      <a href="index.php" class="btn btn-outline">⬅ Torna alla lista film</a>
    </div>
  </div>

</body>
</html>

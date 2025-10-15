<!DOCTYPE html>
<html lang="it" data-theme="emerald">
<head>
  <meta charset="UTF-8">
  <title>Selezione Film</title>

  <!-- Tailwind + DaisyUI CDN -->
  <link href="https://cdn.jsdelivr.net/npm/daisyui@4.10.1/dist/full.min.css" rel="stylesheet" type="text/css" />
  <script src="https://cdn.tailwindcss.com"></script>

  <script>
    function mostraInformazioniFilm() {
      var selectedFilm = document.getElementById("filmSelect").value;
      window.open('http://gtesse.altervista.org/db/film/informazioni_film.php?film=' + encodeURIComponent(selectedFilm), '_blank');
    }
  </script>
</head>
<body class="flex flex-col items-center min-h-screen bg-base-200 p-8">

  <div class="card w-full max-w-lg bg-base-100 shadow-xl p-6">
    <h1 class="text-2xl font-bold text-center mb-4">🎬 Seleziona un Film</h1>
    <form>
      <label for="filmSelect" class="block font-medium mb-2">Scegli un film:</label>
      <select id="filmSelect" name="film" class="select select-bordered w-full mb-4">
        <?php
          include 'queries/connessione.php';
          $tab_nome = "Cinema_Films";
          $sql = "SELECT DISTINCT Cinema_Films.Titolo FROM $tab_nome";
          $result = $conn->query($sql);
          while ($row = $result->fetch_assoc()) {
            echo "<option value=\"" . $row['Titolo'] . "\">" . $row['Titolo'] . "</option> \n";
          }
          $result->free();
          $conn->close();
        ?>
      </select>
      <button type="button" onclick="mostraInformazioniFilm()" class="btn btn-primary w-full">
        Mostra Informazioni
      </button>
    </form>
  </div>

  <!-- Link Query -->
  <div class="mt-8 w-full max-w-2xl grid grid-cols-2 md:grid-cols-4 gap-4">
    <a href="queries/query01.php" class="btn btn-outline">Query 1</a>
    <a href="queries/query02.php" class="btn btn-outline">Query 2</a>
    <a href="queries/query03.php" class="btn btn-outline">Query 3</a>
    <a href="queries/query04.php" class="btn btn-outline">Query 4</a>
    <a href="queries/query05.php" class="btn btn-outline">Query 5</a>
    <a href="queries/query06.php" class="btn btn-outline">Query 6</a>
    <a href="queries/query07.php" class="btn btn-outline">Query 7</a>
    <a href="queries/query08.php" class="btn btn-outline">Query 8</a>
    <a href="queries/query09.php" class="btn btn-outline">Query 9</a>
    <a href="queries/query10.php" class="btn btn-outline">Query 10</a>
    <a href="queries/query11.php" class="btn btn-outline">Query 11</a>
    <a href="queries/query12.php" class="btn btn-outline">Query 12</a>
    <a href="queries/query13.php" class="btn btn-outline">Query 13</a>
    <a href="queries/query14.php" class="btn btn-outline">Query 14</a>
    <a href="queries/query15.php" class="btn btn-outline">Query 15</a>
    <a href="queries/query16.php" class="btn btn-outline">Query 16</a>
  </div>

</body>
</html>

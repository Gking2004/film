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

<h2>Modifica l'anno di nascita di un attore specifico</h2>
<form action="modify.php" method="post">
    <label for="actorSelect">Seleziona un attore:</label><br>
    <select id="actorSelect" name="select">
      <?php
        include 'connessione.php';
        $tab_nome = "Cinema_Attori";
        $sql = "SELECT Nome, Cognome, Id_Attore FROM $tab_nome";
        $result = $conn->query($sql);
        while ($row = $result->fetch_assoc()) {
          echo "<option value=\"" . $row['Id_Attore'] . "\">" . $row['Nome'] . " " . $row['Cognome'] . "</option> \n";
        }
        $result->free();
      ?>
    </select><br>
    <label for="newAge">Inserire il nuovo anno di nascita:</label><br>
    <input type="number" id="newAge" min="1900" name="new" required><br>
    <input type="hidden" name="nameTable" value="Cinema_Attori">
    <input type="hidden" name="variableChange" value="Anno">
    <input type="hidden" name="id_change" value="Id_Attore">
    <button type="submit">Modifica</button>
</form>

<h2>Modifica il titolo di un film esistente</h2>
<form action="modify.php" method="post">
    <label for="filmSelect">Seleziona un film:</label><br>
    <select id="filmSelect" name="select">
      <?php
        $tab_nome = "Cinema_Films";
        $sql = "SELECT Titolo, Id_film FROM $tab_nome";
        $result = $conn->query($sql);
        while ($row = $result->fetch_assoc()) {
          echo "<option value=\"" . $row['Id_film'] . "\">" . $row['Titolo'] . "</option> \n";
        }
        $result->free();
      ?>
    </select><br>
    <label for="newTitle">Inserire il nuovo titolo:</label><br>
    <input type="text" id="newTitle" name="new" required><br>
    <input type="hidden" name="nameTable" value="Cinema_Films">
    <input type="hidden" name="variableChange" value="Titolo">
    <input type="hidden" name="id_change" value="Id_film">
    <button type="submit">Modifica</button>
</form>


<h2>Modifica il numero di posti disponibili in una sala cinematografica</h2>

<form action="modify.php" method="post">
    <label for="filmSelect">Seleziona una sala:</label><br>
    <select id="filmSelect" name="select">
      <?php
        $tab_nome = "Cinema_Sale";
        $sql = "SELECT Nome,Città,Id_Sala FROM $tab_nome";
        $result = $conn->query($sql);
        while ($row = $result->fetch_assoc()) {
          echo "<option value=\"" . $row['Id_Sala'] . "\">" . $row['Nome'] . "-" . $row['Città'] . "</option> \n";
        }
        $result->free();
      ?>
    </select><br>
    <label for="newTitle">Inserire il nuovo numero di posti:</label><br>
    <input type="number" id="newTitle" name="new" min=1 required><br>
    <input type="hidden" name="nameTable" value="Cinema_Sale">
    <input type="hidden" name="variableChange" value="Posti">
    <input type="hidden" name="id_change" value="Id_sala">
    <button type="submit">Modifica</button>
   </form> 
<h2>Rimuovi un film specifico e tutte le proiezioni associate ad esso</h2>
<form action="delete.php" method="post">
    <label for="filmSelect">Seleziona un film:</label><br>
    <select id="filmSelect" name="select">
      <?php
        $tab_nome = "Cinema_Films";
        $sql = "SELECT Titolo, Id_film FROM $tab_nome";
        $result = $conn->query($sql);
        while ($row = $result->fetch_assoc()) {
          echo "<option value=\"" . $row['Id_film'] . "\">" . $row['Titolo'] . "</option> \n";
        }
        $result->free();
      ?>
    </select><br>
    <input type="hidden" name="nameTable" value="Cinema_Films">
    <input type="hidden" name="id_change" value="Id_film">
    <input type="hidden" name="nameTable2" value="Cinema_Proiezione">
    <input type="hidden" name="id_change2" value="Id_Film">
    <button type="submit">Elimina</button>
   </form> 
<h2>Rimuovi una proiezione specifica</h2>
<form action="delete.php" method="post">
    <label for="filmSelect">Seleziona la proiezione:</label><br>
    <select id="filmSelect" name="select">
      <?php
        $tab_nome = "Cinema_Films";
        $tab_name= "Cinema_Sale";
        $tab_name_join= "Cinema_Proiezione";
        $sql = "SELECT $tab_nome.Titolo,$tab_name.Nome,$tab_name_join.Id_Proiezione FROM $tab_nome 
        JOIN $tab_name_join on $tab_name_join.Id_Film=$tab_nome.Id_film 
        JOIN $tab_name on $tab_name.Id_Sala=$tab_name_join.Id_Sala";
        $result = $conn->query($sql);
        while ($row = $result->fetch_assoc()) {
          echo "<option value=\"" . $row['Id_Proiezione'] . "\">" . $row['Titolo'] . "-" . $row['Nome'] . "</option> \n";
        }
        $result->free();
        $conn->close();
      ?>
    </select><br>
    <input type="hidden" name="nameTable" value="Cinema_Proiezione">
    <input type="hidden" name="id_change" value="Id_Proiezione">
    <button type="submit">Elimina</button>
</form>
</body>
</html>

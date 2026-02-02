<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <title>Gestione Padel Club - Dashboard</title>
    <style>
        table, th, tr, td {
            border: 1px solid black;
            border-collapse: collapse;
        }
    </style>
</head>
<body>
    <h1>Gestione Padel Club</h1>
    <h2>Benvenuto nel gestionale del Padel Club</h2>
    <h3>Inserisci un nuovo match</h3>
    <form action="inserisci_match.php" method="POST">
        <label>Nome:</label>
        <input type="text" name="nome_match" required>
        <br>
        <label>Livello:</label>
        <select name="livello" required>
            <option value="Principiante">Principiante</option>
            <option value="Medio">Medio</option>
            <option value="Avanzato">Avanzato</option>
        </select>
        <br>
        <button type="submit">Inserisci match</button>
    </form>

    <h3>Lista match</h3>
    <table>
        <tr>
            <td>Nome</td>
            <td>Livello</td>
            <td>Stato</td>
            <td>Operazioni</td>
        </tr>
        <?php
            require_once('conn.php');
            $sql = "SELECT partite.id, partite.nome, partite.livello, partite.stato, COUNT(*) AS num_iscritti, data_creazione 
            FROM partite LEFT JOIN iscrizioni 
            ON partite.id = iscrizioni.id_match 
            GROUP BY partite.nome
            ORDER BY num_iscritti, data_creazione ASC";
            $res  = mysqli_query($conn, $sql);

            while($row = mysqli_fetch_assoc($res)){
                echo "<tr>";
                echo "<td>$row[nome]</td>";
                echo "<td>$row[livello]</td>";
                echo "<td>$row[stato]</td>";
                echo "<td><a href=inserisci_giocatore.php?id_match=$row[id]>Iscrivi un giocatore</a></td>";
                echo "</tr>";
            }
        ?>
    </table>
</body>
</html>
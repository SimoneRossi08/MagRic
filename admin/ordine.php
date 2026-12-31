<!doctype html>
<?php
    require("../include/common.php");
?>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Magazzino Ricambi</title>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-yEPZ7jP9S0QKiUQ0m3jjsO4ProIW7wvR9gXkI7JOGa2XVsw53Yke2bsdkBbjmmiX" crossorigin="anonymous">
    </head>
    <body class="bg-dark text-light">
        <?php NavBar();?>
        <div class="container-fluid px-5 mt-3 mb-3">
            <div class="d-flex flex-wrap align-items-center gap-2 mb-3">
                <h3 class="mb-0 me-3">Dettaglio Ordine</h3>
                <a class="btn btn-outline-primary" href="ordini.php?scelta=listaOrdini" role="button">Torna indietro</a>
            </div>
            <?php
                if(isset($_REQUEST['scelta'])) $sc = $_REQUEST['scelta']; else $sc = null;
                switch($sc){
                    case "cancellaOrdine":{
                        $idOrdine = $_REQUEST['idOrdine'];
                        $db = new mysqli($DB_HOST, $DB_USER, $DB_PASSWORD, $DB_NAME);

                        $sql = "DELETE FROM ordini WHERE id=?";
                        $stmt = $db->prepare($sql);
                        $stmt->bind_param("i", $idOrdine);
                        $flag = $stmt->execute();

                        /*if($flag){
                            $sql = "DELETE FROM dettagliordini WHERE IdOrdine=?";
                            $stmt = $db->prepare($sql);
                            $stmt->bind_param("i", $idOrdine);
                            $flag = $stmt->execute();
                        } */

                        if($flag)
                            echo('<div class="alert alert-success text-center"><h3>Ordine cancellato</h3><h5>Verifica in Lista Ordini</h5></div>');
                        else
                            echo('<div class="alert alert-warning text-center"><h3>ERRORE in cancellazione ordine</h3></div>');
                        $db->close();
                        break;
                    }
                    default:{
                        if(isset($_REQUEST['id'])) $id = (int)$_REQUEST['id']; else $id = 0;

                        $db = new mysqli($DB_HOST, $DB_USER, $DB_PASSWORD, $DB_NAME);
                        $ordini = "SELECT * FROM ordini WHERE id = $id";
                        $dettagli = "SELECT * FROM dettagliordini WHERE IdOrdine = $id";
                        $rsOrdine = $db->query($ordini);
                        $rsDettagli = $db->query($dettagli);

                        if($rsOrdine->num_rows > 0){
                            $recordOrdine = $rsOrdine->fetch_assoc();
                            $recordDettagli = $rsDettagli->fetch_assoc();
                            echo('<table class="table table-striped">
                                <tbody>
                                    <tr><th scope="row">ID</th><td>'.$recordOrdine['ID'].'</td></tr>
                                    <tr><th scope="row">Articolo</th><td><a href="articolo.php?id='.$recordDettagli['IdArticolo'].'">'.$recordDettagli['IdArticolo'].'</a></td></tr>
                                    <tr><th scope="row">Quantità</th><td>'.$recordDettagli['Quantita'].'</td></tr>
                                    <tr><th scope="row">Data Ordine</th><td>'.$recordOrdine['DataOrdine'].'</td></tr>
                                    <tr><th scope="row">Data Consegna</th><td>'.$recordOrdine['DataConsegna'].'</td></tr>
                                    <tr><th scope="row">Consegnato</th><td>'.$recordOrdine['Consegnato'].'</td></tr>
                                    <tr><th scope="row">Email Cliente</th><td>'.$recordOrdine['EmailCliente'].'</td></tr>
                                </tbody>
                            </table>
                            <a class="btn btn-outline-danger" href="ordine.php?scelta=cancellaOrdine&idOrdine='.$recordOrdine['ID'].'" role="button">Elimina Ordine</a>');
                        }
                        else{
                            echo('<div class="alert alert-warning" role="alert"><h4>Ordine non trovato!</h4></div>');
                        }
                        $db->close();
                        break;
                    }
                }
            ?>
        </div>
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/js/bootstrap.bundle.min.js" integrity="sha384-WyOxWvTyr1QaMPfiPJSv76iReVthorl5uWlFtZPyK0IEB0hGzo9y5Bp9mYanr8Bu" crossorigin="anonymous"></script>
    </body>
</html>
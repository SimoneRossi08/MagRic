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
                    case "dettaglioOrdine":{
                        if(isset($_REQUEST['id'])) $id = (int)$_REQUEST['id']; else $id = 0;
                        $db = new mysqli($DB_HOST, $DB_USER, $DB_PASSWORD, $DB_NAME);
                        $sql = "SELECT * FROM ordini WHERE id = $id";
                        $rs = $db->query($sql);

                        if($rs->num_rows > 0){
                            echo('<table class="table table-striped">
                                <thead>
                                    <tr>
                                    <th scope="col">ID</th>
                                    <th scope="col">Articolo</th>
                                    <th scope="col">Data Ordine</th>
                                    <th scope="col">Data Consegna</th>
                                    <th scope="col">Consegnato</th>
                                    <th scope="col">Email Cliente</th>
                                    </tr>
                                </thead>
                                <tbody>');
                                    <th scope="col">Numero Telefono</th>
                                    </tr>
                                </thead>
                                <tbody>');
                                while($record = $rs->fetch_assoc()){
                                    echo('<tr>
                                        <th scope="row">'.$record['id'].'</th>
                                        <td>'.$record['IdArticolo'].'</td>
                                        <td>'.$record['data_ordine'].'</td>
                                        <td>'.$record['data_consegna'].'</td>
                                        <td>'.$record['consegnato'].'</td>
                                        <td>'.$record['email_cliente'].'</td>
                                    </tr>');
                                }
                                echo('</tbody>
                            </table>');
                        }
                        else{
                            echo('<div class="alert alert-warning" role="alert"><h4>Ordine non trovato!</h4></div>');
                        }
                        $db->close();
                        break;
                    }
                    default:{
                        echo('<div class="alert alert-warning" role="alert"><h4>Attenzione scelta non definita!</h4></div>');
                        break;
                    }
                }
            ?>
        </div>
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/js/bootstrap.bundle.min.js" integrity="sha384-WyOxWvTyr1QaMPfiPJSv76iReVthorl5uWlFtZPyK0IEB0hGzo9y5Bp9mYanr8Bu" crossorigin="anonymous"></script>
    </body>
</html>
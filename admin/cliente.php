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
                <h3 class="mb-0 me-3">Dettaglio Cliente</h3>
                <a class="btn btn-outline-primary" href="clienti.php?scelta=listaClienti" role="button">Torna indietro</a>
            </div>
            <?php
                if(isset($_REQUEST['scelta'])) $sc = $_REQUEST['scelta']; else $sc = null;
                switch($sc){
                    case "cancellaCliente":{
                        $emailCliente = $_REQUEST['Email'];
                        $db = new mysqli($DB_HOST, $DB_USER, $DB_PASSWORD, $DB_NAME);

                        $sql = "DELETE FROM clienti WHERE email=?";
                        $stmt = $db->prepare($sql);
                        $stmt->bind_param("s", $emailCliente);

                        if($stmt->execute())
                            echo('<div class="alert alert-success text-center"><h3>Cliente cancellato</h3><h5>Verifica in Lista Clienti</h5></div>');
                        else
                            echo('<div class="alert alert-warning text-center"><h3>ERRORE in cancellazione cliente</h3></div>');
                        $db->close();
                        break;
                    }
                    default:{
                        if(isset($_REQUEST['Email'])) $email = $_REQUEST['Email']; else $email = 0;

                        $db = new mysqli($DB_HOST, $DB_USER, $DB_PASSWORD, $DB_NAME);
                        $rs = $db->query("SELECT * FROM clienti");

                        $flag = null;
                        while($record = $rs->fetch_assoc()){
                            if($record['Email'] === $email){
                                $flag = $record;
                            }
                        }

                        if($flag !== null){
                            $record = $flag;
                            echo('<table class="table table-striped">
                                <tbody>
                                    <tr><th scope="row">Nome</th><td>'.$record['Nome'].'</td></tr>
                                    <tr><th scope="row">Cognome</th><td>'.$record['Cognome'].'</td></tr>
                                    <tr><th scope="row">Email</th><td>'.$record['Email'].'</td></tr>
                                    <tr><th scope="row">Numero Telefono</th><td>'.$record['NumeroTelefono'].'</td></tr>
                                </tbody>
                            </table>
                            <a class="btn btn-outline-danger" href="cliente.php?scelta=cancellaCliente&Email='.$record['Email'].'" role="button">Elimina Cliente</a>');
                        }
                        else{
                            echo('<div class="alert alert-warning" role="alert"><h4>Cliente non trovato!</h4></div>');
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
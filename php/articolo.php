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
                <h3 class="mb-0 me-3">Dettaglio Articolo</h3>
                <a class="btn btn-outline-primary" href="articoli.php?scelta=listaArticoli" role="button">Lista Articoli</a>
            </div>
            <?php
                if(isset($_REQUEST['id'])) $id = $_REQUEST['id']; else $id = null;

                $db = new mysqli($DB_HOST, $DB_USER, $DB_PASSWORD, $DB_NAME);
                $sql = "SELECT * FROM articoli WHERE id = ?";
                $stmt = $db->prepare($sql);
                $stmt->bind_param("s", $id);
                $stmt->execute();
                $rs = $stmt->get_result();

                if($rs->num_rows > 0){
                    $record = $rs->fetch_assoc();
                    echo('<table class="table table-striped">
                        <tbody>
                            <tr><th scope="row">ID</th><td>'.$record['id'].'</td></tr>
                            <tr><th scope="row">Nome</th><td>'.$record['nome'].'</td></tr>
                            <tr><th scope="row">Prezzo</th><td>'.$record['prezzo'].'</td></tr>
                            <tr><th scope="row">Tipologie</th><td>'.$record['tipologie'].'</td></tr>
                            <tr><th scope="row">Unità</th><td>'.$record['unità'].'</td></tr>
                            <tr><th scope="row">Reparto</th><td>'.$record['reparto'].'</td></tr>
                            <tr><th scope="row">Fornitore</th><td>'.$record['fornitore'].'</td></tr>
                        </tbody>
                    </table>');
                }
                else{
                    echo('<div class="alert alert-warning" role="alert"><h4>Articolo non trovato!</h4></div>');
                }
                $db->close();
            ?>
        </div>
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/js/bootstrap.bundle.min.js" integrity="sha384-WyOxWvTyr1QaMPfiPJSv76iReVthorl5uWlFtZPyK0IEB0hGzo9y5Bp9mYanr8Bu" crossorigin="anonymous"></script>
    </body>
</html>
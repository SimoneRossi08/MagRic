<!doctype html>
<?php
    require("../include/common.php");
?>
<html lang="it">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Magazzino Ricambi</title>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-yEPZ7jP9S0QKiUQ0m3jjsO4ProIW7wvR9gXkI7JOGa2XVsw53Yke2bsdkBbjmmiX" crossorigin="anonymous">
    </head>
    <body class="bg-dark text-light">
        <?php NavBar();?>
        <div class="container-fluid px-5 mt-3 mb-3">
                <div class="row justify-content-center mt-4">
                    <div class="col-8">
                        <img src="../image/magazzino.png" class="d-block w-100 rounded" alt="Magazzino Ricambi">
                        <p class="mt-2 fst-italic" style="color: grey;">Immagine generata con AI</p>
                    </div>
                </div>
                <div class="row justify-content-center align-content-center gap-5">
                    <div class="col-3">
                        <div class="alert alert-light text-center">
                            <h1>Benvenuto nel centro gestione Magazzino Ricambi</h1>
                        </div>
                    </div>
                    <div class="col-4">
                        <?php
                        $db = new mysqli($DB_HOST, $DB_USER, $DB_PASSWORD, $DB_NAME);
                        $sql = "SELECT * FROM articoli";
                        $rs = $db->query($sql);
                        echo('<div class="alert alert-light"><h3>Articoli</h3>');
                        if($rs->num_rows > 0){
                            echo('<ul class="list-group list-group-flush">');
                            while($record = $rs->fetch_assoc()){
                                echo('<li class="list-group-item bg-transparent px-0 text-nowrap text-truncate"><a href="articolo.php?ID='.$record['ID'].'">'.$record['Nome'].' '.$record['Prezzo'].'€ '.$record['Tipologia'].' '.$record['Fornitore'].'</a></li>');
                            }
                            echo('</ul>');
                        }
                        else{
                            echo('<p>Ancora niente da mostrare.</p>');
                        }
                        echo('</div>');
                        $db->close();
                        ?>
                    </div>
                </div>
            </div>
        </div>
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/js/bootstrap.bundle.min.js" integrity="sha384-WyOxWvTyr1QaMPfiPJSv76iReVthorl5uWlFtZPyK0IEB0hGzo9y5Bp9mYanr8Bu" crossorigin="anonymous"></script>
    </body>
</html>
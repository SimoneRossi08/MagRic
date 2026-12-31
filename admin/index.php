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
            <div class="row">
                <div class="col-5">
                    <?php
                    $db = new mysqli($DB_HOST, $DB_USER, $DB_PASSWORD, $DB_NAME);
                    $sql = "SELECT * FROM clienti";
                    $rs = $db->query($sql);
                    echo('<div class="alert alert-light"><h3>Clienti</h3>');
                    if($rs->num_rows > 0){
                        echo('<ul class="list-group list-group-flush">');
                        $i = 0;
                        while($i < 3 && $record = $rs->fetch_assoc()){
                            echo('<li class="list-group-item bg-transparent px-0 text-nowrap text-truncate"><a href="cliente.php?Email='.$record['Email'].'">'.$record['Nome'].' '.$record['Cognome'].' '.$record['Email'].'</a></li>');
                            $i++;
                        }
                        echo('</ul>');  
                    }
                    else{
                        echo('<p>Ancora niente da mostrare.</p>');
                    }
                    echo('</div>');
                    
                    $sql = "SELECT * FROM fornitori";
                    $rs = $db->query($sql);
                    echo('<div class="alert alert-light"><h3>Fornitori</h3>');
                    if($rs->num_rows > 0){
                        echo('<ul class="list-group list-group-flush">');
                        $i = 0;
                        while($i < 3 && $record = $rs->fetch_assoc()){
                            echo('<li class="list-group-item bg-transparent px-0 text-nowrap text-truncate"><a href="fornitore.php?scelta=dettaglioFornitore&CodiceFiscale='.$record['CodiceFiscale'].'">'.$record['RagioneSociale'].' '.$record['Indirizzo'].'</a></li>');
                            $i++;
                        }
                        echo('</ul>');
                    }
                    else{
                        echo('<p>Ancora niente da mostrare.</p>');
                    }
                    echo('</div>');

                    $sql = "SELECT * FROM ordini";
                    $rs = $db->query($sql);
                    echo('<div class="alert alert-light"><h3>Ordini</h3>');
                    if($rs->num_rows > 0){
                        echo('<ul class="list-group list-group-flush">');
                        $i = 0;
                        while($i < 3 && $record = $rs->fetch_assoc()){
                            echo('<li class="list-group-item bg-transparent px-0 text-nowrap text-truncate"><a href="ordine.php?scelta=dettaglioOrdine&id='.$record['ID'].'">'.$record['DataOrdine'].' '.$record['DataConsegna'].' '.$record['Consegnato'].' '.$record['EmailCliente'].'</a></li>');
                            $i++;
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
                <div class="col-3 align-self-center">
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
                            echo('<li class="list-group-item bg-transparent px-0 text-nowrap text-truncate"><a href="articolo.php?id='.$record['ID'].'">'.$record['Nome'].' '.$record['Prezzo'].'€ '.$record['Tipologia'].' '.$record['Fornitore'].'</a></li>');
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
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/js/bootstrap.bundle.min.js" integrity="sha384-WyOxWvTyr1QaMPfiPJSv76iReVthorl5uWlFtZPyK0IEB0hGzo9y5Bp9mYanr8Bu" crossorigin="anonymous"></script>
    </body>
</html>
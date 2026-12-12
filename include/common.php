<?php
$DB_HOST="localhost";
$DB_USER="root";
$DB_PASSWORD="root";
$DB_NAME="MagRic";

function NavBar(){
    echo('<nav class="navbar navbar-expand-lg mb-2" data-bs-theme="dark" style="background-color: #111418;">
        <div class="container-fluid">
            <a class="navbar-brand" href="index.php">Magazzino Ricambi</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarSupportedContent">
                <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                    <li class="nav-item">
                    <a class="nav-link" aria-current="page" href="index.php">Home</a>
                    </li>
                    <li class="nav-item">
                    <a class="nav-link" href="clienti.php?scelta=listaClienti">Clienti</a>
                    </li>
                    <li class="nav-item">
                    <a class="nav-link" href="fornitori.php?scelta=listaFornitori">Fornitori</a>
                    </li>
                    <li class="nav-item">
                    <a class="nav-link" href="ordini.php?scelta=listaOrdini">Ordini</a>
                    </li>                    
                </ul>
            </div>
        </div>
    </nav>');
}
?>
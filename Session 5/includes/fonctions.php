
<?php

function getPortfolio() {

    $fichier = __DIR__ . "/../Data/portfolio.json";
    if (!file_exists($fichier)){
        return [] ;
    }

    $portfolio = json_decode(file_get_contents($fichier), true);

    return is_array($portfolio) ? $portfolio : [];
}

?>

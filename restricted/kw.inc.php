<?php
include_once("/home/dirind/www/".Application::getSiteName()."/restricted/FicheSociete_TabLangues.php");

function getKwRefAssocies($productId) {
    global $tab_langues;
    $sql_kwref = "	SELECT Produit.ID, FrSing, EnSing, DeSing, EsSing, ItSing, ZhSing, JaSing, PtSing, RuSing
                    FROM Produit
                    LEFT JOIN ScenarioKwRef
                        ON ScenarioKwRef.scenarioId = Produit.scenarioId
                    LEFT JOIN KWRef
                        ON KWRef.ID = ScenarioKwRef.kwRefId
                    WHERE
                        Produit.ID = " . $productId . ";";

    $res_kwref = mysql_load_balanced_cache_query($sql_kwref);
    foreach (Application::getAllLanguage(TRUE) as $lg_cours) {
        $alt_kwref[$lg_cours] = array();
    }

    while ($rows_kwref = mysql_fetch_assoc($res_kwref)) {
        foreach (Application::getAllLanguage(TRUE) as $lg_cours){
            $alt_kwref[$lg_cours][] = $rows_kwref[$lg_cours."Sing"];
        }
    }

    return $alt_kwref;
}

?>
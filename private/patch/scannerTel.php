<?php
/*
 * 26/06/08
 * Un test pour vérifier que modifs bien prises en compte par svn
 * Super moulinette pour nettoyer les numéros de téléphone des visiteurs (adapté
 * de la moulinette de nettoyage des contacts by Jeff)
 */




error_reporting(E_ALL^E_NOTICE);
if (!$SITE_NAME) {
    $SITE_ID = $argv[1];
    $SITE_NAME = $argv[2];
    $limit = $argv[3];
    $detail = $argv[4];
    $random = $argv[5];
    $html = false;
    include_once "/home/dirind/www/".$SITE_NAME."/scripts/CronEnvironnement.php";
}
else{
    $html = true;
}

/**
 * Supprime les caractères non-numériques au début du numéro de téléphone
 */
function Nettoyage($tel){
    $tel = trim($tel);
    $pattern = "/^[-./\]/";
    $tel = preg_replace($pattern,"",$tel);
    $tel = trim($tel);
    return $tel;
}

if(isset($detail) && $detail == 1) $detail = true;
else $detail = false;

if(isset($random) && $random == 1) $random = "ORDER BY RAND()";
else $random = "";

//Requête Sélectionnant tous les contact ayant un numéro de téléphones

if(isset($limit) && $limit > 0) {
    $query_limit = "LIMIT $limit";
    $nbMax = intval($limit);
}
else{
    $query_limit = "";
    //NB MAX
    $query="
        SELECT
            Count(1)
        FROM
            Visiteur
            INNER JOIN common.Country ON Country.ID = Visiteur.Localisation
        WHERE
            Visiteur.Telephone IS NOT NULL
            AND Visiteur.Telephone <> ''";
    $nbMax = intval(mysql_result(mysql_load_balanced_query($query),0));
}

echo 'NB de numéro de téléphone à traiter : '.$nbMax;
echo ($html)?"<br/>":"\n";
flush();

$query="
    SELECT
        Visiteur.ID as IDVisiteur,
        Visiteur.Telephone as Telephone,
        Country.IndicatifTel as Indicatif
    FROM
        Visiteur
        INNER JOIN common.Country ON Country.ID = Visiteur.Localisation
    WHERE
        Visiteur.Telephone IS NOT NULL
        AND Visiteur.Telephone <> ''
    $random
    $query_limit";

$i=0;//NB total de numéro
$j=0;//NB de numéro traité
$k=0;
$l=0;

//Liste
$tabIndicatifExclus = array(352,39,1,34,45);

$tabResult = array();
$tabError = array();
$showList = true;
$last_pourcentage = 0;

echo 'Exécution de la requête : ';
$result = mysql_load_balanced_query($query);
echo ($result)?'OK':'Erreur';
echo ($html)?"<br/>":"\n";
echo 'Traitement des résultats :';
echo ($html)?"<br/>":"\n";
while($result && $tab_result = mysql_fetch_assoc($result)){
    $telephone = $tab_result["Telephone"];
    $idVisiteur = $tab_result["IDVisiteur"];
    $indicatifAttendu = $tab_result["Indicatif"];

    if(in_array($indicatifAttendu,$tabIndicatifExclus)) $isExclus = true;
    else $isExclus = false;

    /*
     * 1 - Traitement "Indicatif"
     */
    //Nettoyage
    $pass1 = Nettoyage($telephone);
    $indFind = false;
    if (mb_strpos($pass1, $indicatifAttendu, 0, PROJECT_CHARSET) !== false){

        $listeIndicatif = array($indicatifAttendu => 0,
                                $indicatifAttendu.'\(0\)' => 1,
                                $indicatifAttendu.' \(0\)' => 1,
                                '\+'.$indicatifAttendu => 1,
                                '\+ '.$indicatifAttendu => 1,
                                $indicatifAttendu.'\+' => 1,
                                $indicatifAttendu.' \+' => 1,
                                '\+\+'.$indicatifAttendu => 1,
                                '\+\+ '.$indicatifAttendu => 1,
                                '00'.$indicatifAttendu => 1,
                                '00 '.$indicatifAttendu => 1,
                                '\(00'.$indicatifAttendu.'\)' => 2,
                                '\(00 '.$indicatifAttendu.'\)' => 2,
                                '\( 00'.$indicatifAttendu.' \)' => 2,
                                '\( 00 '.$indicatifAttendu.' \)' => 2,
                                '\('.$indicatifAttendu.'\)' => 2,
                                '\( '.$indicatifAttendu.' \)' => 2,
                                '\(\+'.$indicatifAttendu.'\)' => 3,
                                '\(\+ '.$indicatifAttendu.'\)' => 3,
                                '\( \+'.$indicatifAttendu.' \)' => 3,
                                '\( \+ '.$indicatifAttendu.' \)' => 3,
                                '\+\('.$indicatifAttendu.'\)' => 3,
                                '\('.$indicatifAttendu.'\)\+' => 3,
                                '\+\+ \('.$indicatifAttendu.'\)' => 3
                              );

        $listeIndicatif = array($indicatifAttendu => 0,
                                '\+[ ]*'.$indicatifAttendu => 1,
                                $indicatifAttendu.'[ ]*\+' => 1,
                                '\+\+[ ]*'.$indicatifAttendu => 1,
                                '0+[ ]*'.$indicatifAttendu => 1,
                                '\([ ]*0+[ ]*'.$indicatifAttendu.'[ ]*\)' => 2,
                                '\([ ]*'.$indicatifAttendu.'[ ]*\)' => 2,
                                '\([ ]*\+[ ]*'.$indicatifAttendu.'[ ]*\)' => 3,
                                '\+[ ]*\([ ]*'.$indicatifAttendu.'[ ]*\)' => 3,
                                '\([ ]*'.$indicatifAttendu.'[ ]*\)[ ]*\+' => 3,
                                '\+\+[ ]*\([ ]*'.$indicatifAttendu.'[ ]*\)' => 3
                              );

        $tabIndFind = array();
        foreach($listeIndicatif as $ind => $coef){
            if($showList){
                //echo "'".$ind."' => ".$coef;
                //echo ($html)?"<br/>":"\n";
            }

            $pattern = "/^".$ind."/";
            if(preg_match($pattern,$pass1) !== false ){
                $tabIndFind[$ind] = $coef;
            }
        }
        if($showList) {
            //echo ($html)?"<br/><br/>":"\n\n";
            $showList = false;
        }

        if(count($tabIndFind) > 0){
            arsort($tabIndFind);
            list($indFind,$coef) = each($tabIndFind);
            $pattern = "/^".$indFind."/";
            $pass1 = preg_replace($pattern,"",$pass1);
            $modif1 = true;
        }
        else{
            $modif1 = false;
        }
    }
    else{
        $modif1 = false;
    }
    //Nettoyage
    $pass1 = Nettoyage($pass1);

    /*
     * 2 - Traitement "(0)"
     */
    $pass2 = trim($pass1);
    $pattern = "/^\(0\)/";
    if (!preg_match($pattern,$pass2)){
        $modif2 = false;
    }
    else{
        $pass2 = preg_replace($pattern,"",$pass2);
        $pass2 = trim($pass2);
        $modif2 = true;
    }
    //Nettoyage
    $pass2 = Nettoyage($pass2);

    $final = $pass2;


    if($modif1 || $modif2){
        $j++;
        //Mise à jour de la table visiteur
        $update_query = "
                        UPDATE
                            Visiteur
                        SET
                            `Telephone` = '".addslashes($final)."'
                        WHERE
                            `ID` = '".$idVisiteur."';";
        //Sauvegarde dans la table VisiteurTelephoneBackup
        $insert_query = "
                        INSERT INTO
                            VisiteurTelephoneBackup
                            (
                                `IDVisiteur`,
                                `telephoneOld`,
                                `telephoneNew`,
                                `dateModif`
                            )
                        VALUES
                            (
                                '".$idVisiteur."',
                                '".addslashes($telephone)."',
                                '".addslashes($final)."',
                                NOW()
                            );";
        $resultOnLast = mysql_onlast_balanced_query(array($update_query,$insert_query));
        if(!$resultOnLast){
            /*$tabError[] = array($update_query,$insert_query);
            echo $update_query;
            echo ($html)?"<br/>":"\n";
            echo $insert_query;
            echo ($html)?"<br/><br/>":"\n\n";*/
        }
    }
    if($modif1) $k++;
    if($modif2) $l++;

    $tabResult[] = array(   'Telephone' => $telephone,
                            'Indicatif' => $indicatifAttendu,
                            'Pass1' => array('Tel' => $pass1, 'IndFind' => $indFind,'Modif' => $modif1),
                            'Pass2' => array('Tel' => $pass2,'Modif' => $modif2),
                            'Final' => array('Tel' => $final,'Modif' => $modif1 || $modif2)
                         );
    $i++;
    $current_pourcentage = intval(($i * 100) / $nbMax);
    if($current_pourcentage > $last_pourcentage){
        echo $current_pourcentage;
        if ($current_pourcentage != 100) echo '>';
        //echo ($html)?"<br/>":"\n";
        $last_pourcentage = intval($current_pourcentage);
    }
    flush();
}

/*
 * Affichage
 */
echo ($html)?"<br/><br/>":"\n\n";
if($html){
?>
<style>
    td{
        border:1px solid #000000;
        text-align:center;
    }

    .notTreated{
        background-color:orange;
    }

    .treated{
        background-color:green;
    }

    .grey{
        background-color:#C0C0C0;
    }

    .bold{
        font-weight:bold;
    }
</style>
<table style="border-collapse:collapse;">
<tbody>
<tr class="grey bold">
    <td colspan="2">
        Telephone
    </td>
    <td colspan="3">
        Traitement "Indicatif"
    </td>
    <td>
        Traitement "(0)"
    </td>
    <td>
        Telephone (Final)
    </td>
</tr>
<?php
$treated = 'class="treated"';
$notTreated = 'class="notTreated"';

$cpt=0;
foreach($tabResult as $result){
    if($detail){
    ?>
<tr>
    <td>
        <?=$cpt?>
    </td>
    <td>
        <?=$result['Telephone']?>
    </td>
    <td <?=($result['Pass1']['Modif'])?$treated:$notTreated?>>
        +<?=$result['Indicatif']?>
    </td>
    <td <?=($result['Pass1']['Modif'])?$treated:$notTreated?>>
        <?=$result['Pass1']['IndFind']?>
    </td>
    <td <?=($result['Pass1']['Modif'])?$treated:$notTreated?>>
        <?=$result['Pass1']['Tel']?>
    </td>
    <td <?=($result['Pass2']['Modif'])?$treated:$notTreated?>>
        <?=$result['Pass2']['Tel']?>
    </td>
    <td <?=($result['Final']['Modif'])?$treated:$notTreated?>>
        <?=$result['Final']['Tel']?>
    </td>
</tr>
<?php
    }
    $cpt++;
}
?>
<tr class="grey">
    <td colspan="2">
        Total = <?=$i?>
    </td>
    <td colspan="3">
        Traité = <?=$k?>
    </td>
    <td>
        Traité = <?=$l?>
    </td>
    <td>
        Total Traité = <?=$j*100/$i?>%
    </td>
</tr>
</tbody>
</table>
<?php
}
else{
    $cpt=0;
    echo "Telephone => Indicatif | Telephone (Final)\n";
    foreach($tabResult as $result){
        if($detail){
            echo $cpt.' | '.$result['Telephone'].' => | +'.$result['Indicatif'].' | '.$result['Final']['Tel']."\n";
        }
        $cpt++;
    }
    echo "\nTotal = ".$i." | Traité = ".$j*100/$i."%\n";
}
?>

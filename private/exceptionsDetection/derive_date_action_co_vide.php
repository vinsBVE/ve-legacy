<?php
/**
 * @addtotheme detection_derives detection des derives
 * @section 120_derive_date_action_co_vide 120 La date action co vide. Mettre la date du jour
 *
 * - fichier : derive_date_action_co_vide.php
 */
// partie pour effectuer la requète et effectuer une réponse Ajax.
if (isset($_POST['Ref'])) {
    $result = new stdClass();
    $result->date = date('Y-m-d').' 00:00:00';
    //$q = "UPDATE `Action co` SET DateActionCo=NOW() WHERE Ref = '".$_POST['Ref']."'";
    $q = "UPDATE `Action co` SET DateActionCo='".$result->date."' WHERE Ref = '".$_POST['Ref']."'";
    $res = mysql_load_balanced_query($q);

    if($res){
        $result->state = TRUE;
    } else {
        $result->state = FALSE;
        $result->error = mysql_error();
    }

    $jsonResult = json_encode($result);
    header('X-JSON: ('.$jsonResult.')');
    header("Content-Type: application/json");
    echo $jsonResult;

} else {

    include_once("/home/dirind/www/".$SITE_NAME."/private/exceptionsDetection/derive.fun.php");

    $ID = 120;
    $countError = 0;

    $requete_derive = "".
        "SELECT A.Ref, A.RefFiche ".
        "FROM `Action co` A ".
        "WHERE A.DateActionCo IS NULL;";

    $r = mysql_load_balanced_query($requete_derive);
    $countError = mysql_num_rows($r);

    if ($r && $countError > 0) {
        echo "<span style=\"font-weight:bold;\">".$countError." Résultats</span>\n<br />\n";

        echo "<table id=\"tab_result_$ID\" class=\"sortable\" cellspacing=\"1\" cellpadding=\"3\">\n";

        echo "
            <tr>
            <th class=\"sortcol\" onclick=\"SortableTable.sort($('tab_result_$ID'),1);return false;\">ID</th>\n
            <th class=\"sortcol\" onclick=\"SortableTable.sort($('tab_result_$ID'),2);return false;\">ID Soci&eacute;t&eacute;</th>\n
            <th class=\"sortcol\" onclick=\"SortableTable.sort($('tab_result_$ID'),3);return false;\">DateActionCo</th>\n
            <th class=\"nosort\"></th>\n
            </tr>\n";

        while($r && $d = mysql_fetch_assoc($r)){
            echo "<tr><td>".$d['Ref']."</td><td name='IdSoCiEtE'>".$d['RefFiche']."</td><td id=\"dt".$d["RefFiche"]."\">NULL</td><td><input type=\"button\" value=\"MàJ\" onclick=\"new Ajax.Request('derive_date_action_co_vide.php', {parameters:{Ref:'".$d['Ref']."'},onSuccess: function(t){json = eval(t.getResponseHeader('X-JSON'));$('dt".$d['RefFiche']."').innerHTML= json.date}, onFailure:function(t){ $('dt".$d['RefFiche']."').innerHTML= 'Echec de la MàJ'},contentType: 'application/x-www-form-urlencoded'});\"></td></tr>\n";
        }

    }

    if (0 == $countError) {
        echo "<table cellspacing=1 cellpadding=3>\n";
        echo "<tr><th colspan=3>Tout est OK</th></tr>\n";
    }

    echo "</table>\n";

    include("/home/dirind/www/".$SITE_NAME."/private/exceptionsDetection/derives_footer.inc.php");
}

?>

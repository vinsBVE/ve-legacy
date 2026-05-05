<?php
include_once '/home/dirind/www/' . $SITE_NAME . '/private/exceptionsDetection/derive.fun.php';

echo '<a name="bas_' . $ID . '">';
$requete_derive = addslashes(str_replace(array("\n","\r","\t"), array("<br/>", "", "&nbsp;&nbsp;"), $requete_derive . "\n\n" . mysql_error()));
$req_access = addslashes(str_replace(array("\n", "\r", "\t"), array("<br>", "", "&nbsp;&nbsp;"), $req_access));
echo '<input type="hidden" name="exec_' . $ID . '" id="exec_' . $ID . '" value="' . $requete_derive . '" />';
echo '<input type="hidden" name="access_' . $ID . '" id="access_' . $ID . '" value="' . $req_access . '" />';
set_tout_ok($ID, $countError);
echo '<input type="hidden" name="etat_' . $ID . '" id="etat_' . $ID . '" value="' . $countError . '" />';
echo '</a>';

if($countError > 0) {
    echo '<br /> &nbsp; &nbsp; <a href="#haut_' . $ID . '" class="modal-close">Retourner en haut des résultats</a>';
}

?>

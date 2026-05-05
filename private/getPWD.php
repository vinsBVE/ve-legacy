<?php

/**
 * script appelé en ajax
 * donne le pwd de la societe (en version normale ou jocker w2ai)
 *
 * @param $s = id de la societe
 * @param $avecW2ai = on veut ou pas la version w2ai
 */

include_once("/home/dirind/www/".$SITE_NAME."/restricted/restricted_auth.fun.php");

$sql = "SELECT PWD FROM Societe WHERE ID = ". (int)$s;
$res = mysql_load_balanced_query($sql);

while($rows = mysql_fetch_array($res)){
    $pwd = $rows["PWD"];
    if($avecW2ai){
        $pwd = makeW2aiSoc($pwd);
    }
}

echo $pwd;

?>

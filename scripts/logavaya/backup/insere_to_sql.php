<?php
//-- Fonction envoyer un mail d'alerte
function envoyer_mail($msg_retour)
{
    //-- Mail deroulement ok
    require_once('/home/dirind/www/www/scripts/mail_multipart.fun.php');
    $to         = 'nicolas.fontaine@directindustry.com,vincent.gerard@directindustry.com';
    $subject    = 'STAT_APPEL : KO';
    $html       = null;
    $text       = 'Bonjour,' . "\n\n" . $msg_retour . "\n\n" . 'El supervisor de Statappel.';
    $moreheader = NULL;
    $format     = 'TXT';
    mail_htmltxt($to, $subject, $html, $text, $moreheader, $format);
}

// Désactiver le rapport d'erreurs
error_reporting(E_ALL ^ E_NOTICE);

$retour = mysql_connect("sql.directindustry.com", "dieu", "ueid");
//-- la connexion à la base de marche pas => envoyer un mail
if (!$retour) {
    envoyer_mail('Connexion à la base impossible');
    die("Impossible de se connecter : " . mysql_error());
}

mysql_select_db("DirectIndustryDonnees");


$file = getopt('f') ;
echo ("Ouverture de " . $argv[1] ) ;
$handle = @fopen($argv[1], "r");
if ($handle)
{
    while (!feof($handle))
    {
        $buffer = fgets($handle, 4096);
        $buffer2 = str_replace ( "'", "''", $buffer) ;

        list($ville, $num_1, $num_2, $type_appel, $date_1, $date_2, $num_appele,      $code_destination , $destination, $duree, $montant, $num_appelant ) = split(";", $buffer2, 12 );

        $date = $date_1 . " " . $date_2 ;
        if ($duree!=null)
        {
            $sql = "insert into appels (type_appel, date_appel, numero_appele, code_destination, pays, duree, montant, numero_appelant) values (" ;
            $sql .= "'$type_appel'," ;
            $sql .= "'$date_1',";

            if ( $type_appel == "O" )
              $sql .= "'$num_appele'," ;
            else
              $sql .= "'" . "334861348" . mb_substr(trim($num_appele), -2, NULL, PROJECT_CHARSET)  . "'," ;

            $sql .= "'$code_destination'," ;
            $sql .= "'$destination'," ;
            $sql .= "$duree," ;
            $sql .= "'$montant'," ;

            if ( $type_appel == "O" )
            	$sql .= "'" . "334861348" . mb_substr(trim($num_appelant), -2, NULL, PROJECT_CHARSET)  . "');" ;
            else
            	$sql .= "'" . trim ($num_appelant)  . "');" ;

            echo ("sql = $sql\n");

            $result = mysql_query ($sql);
            //-- la requete ne s'est pas executée correctement => envoyer un mail
            if (!$result) {
                $bErreurRequete = true;
            }
        }
    }

    fclose($handle);
}

mysql_free_result($result);

//-- Un erreur sur une requete - envoi d'un mail d'erreur
if ($bErreurRequete) envoyer_mail('Probleme requete insertion dans la table');

?>

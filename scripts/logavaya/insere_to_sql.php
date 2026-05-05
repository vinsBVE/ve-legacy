<?php
//-- Fonction envoyer un mail d'alerte
function envoyer_mail($msg_retour, $sql, $error)
{
    require_once('/home/dirind/www/www/scripts/mail_multipart.fun.php');
    $to         = 'nicolas.fontaine@directindustry.com,vincent.gerard@directindustry.com';
    $subject    = 'STAT_APPEL : KO';
    $html       = null;
    $text       = 'Bonjour,' . "\n\n" . $msg_retour . "\n\n" . 'El supervisor de Statappel.' . "\n\n" . $sql ."\n\n" . $error;
    $moreheader = NULL;
    $format     = 'TXT';
    mail_htmltxt($to, $subject, $html, $text, $moreheader, $format);
}

function formatNum($num) {
    if(intval($num) < 200) {
        $prefix = "334861348";
    }
    else {
        $prefix = "334865742";
    }
    return "'" . $prefix . mb_substr(trim($num), -2, NULL, PROJECT_CHARSET)  . "'," ;
}

// Désactiver le rapport d'erreurs
error_reporting(E_ALL ^ E_NOTICE);

$retour = mysql_connect("10.80.31.10", "dieu", "ueid");
//-- la connexion à la base de marche pas => envoyer un mail
if (!$retour) {
    envoyer_mail('Connexion à la base impossible');
    die("Impossible de se connecter : " . mysql_error());
}

mysql_select_db("DirectIndustryDonnees");

$sql = "";
$error = "";
$file = getopt('f') ;
echo ("Ouverture de " . getcwd() . $argv[1] ) ;
$handle = @fopen(getcwd() . $argv[1], "r");
if ($handle)
{
    while (!feof($handle))
    {
        $buffer = fgets($handle, 4096);
        $buffer2 = str_replace ( "'", "''", $buffer) ;

        list($ville, $num_1, $num_2, $type_appel, $date_1, $date_2, $num_appele, $code_destination , $destination, $duree, $montant, $num_appelant ) = explode(";", $buffer2, 12 );
        echo "type : " . $type_appel . " -- appele = " . $num_appele . " => appelant = " . $num_appelant ;


        if ($duree!=null)
        {
			// Modification herve pour ne pas travailler sur la table de prod, à decommenter lors du passage en prod et supprimer celle du dessous
            //$sql = "insert into appels (type_appel, date_appel, numero_appele, code_destination, pays, duree, montant, numero_appelant, heure) values (" ;
            $sql = "insert into appels_test (type_appel, date_appel, numero_appele, code_destination, pays, duree, montant, numero_appelant, heure) values (" ;
            $sql .= "'$type_appel'," ;
            $sql .= "'$date_1',";

            if ( $type_appel == "O" ) {
                if(strlen($num_appele) < "4" && !empty($num_appele)) {
                    $sql .= formatNum($num_appele);
                }
                else {
                    $sql .= "'$num_appele'," ;
                }
            }
            else {
                if(strlen($num_appele) < "4") {
                    $sql .= formatNum($num_appele);
                }
                else {
                    if($num_appel['0'] === '4' && strlen($num_appele) === 9) {
                        $deb = "33";
                    }
                    else if(strlen($num_appele)===8){
                        $deb = "334";
                    }
                    $sql .= "'" . $deb . $num_appele . "'," ;
                }
            }
            $sql .= "'$code_destination'," ;
            $sql .= "'$destination'," ;
            $sql .= "$duree," ;
            $sql .= "'$montant'," ;

            if ( $type_appel == "O" ) {
            	$sql .= formatNum($num_appelant);
            }
            else
            	$sql .= "'" . trim ($num_appelant)  . "'," ;

            $sql .= "'" . $date_2  . "');";
            echo $sql . "\n\n";

            $result = mysql_query ($sql);
            //-- la requete ne s'est pas executée correctement => envoyer un mail
            if (!$result) {
                $error = mysql_error();
                $bErreurRequete = true;
            }
        }
    }

    fclose($handle);
}

mysql_close();
//-- Un erreur sur une requete - envoi d'un mail d'erreur
if ($bErreurRequete) envoyer_mail('Probleme requete insertion dans la table', $sql, $error);

?>

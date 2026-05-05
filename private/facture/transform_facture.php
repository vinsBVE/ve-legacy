<?php
ini_set("max_execution_time","0");
/**
 * Ce script effectue les actions : "Transformer les FA cochées en facture"
 * qu'on trouve sur l'interface select_facture.php
 * Selon cette dernière interface :
 *  - Attribution automatique des Num de Facture
 *  - Mise à jour de la date Facture avec la date du jour
 *  - Mise à jour du champs AssoCom de la facture avec l'AssoCom de la fiche commercial
 *  - Si le NbdeProd > 0 alors CoeficientImportance = 50 + insertion de 4 lignes d'action-co pour le réabonnement
 *  .
 *
 */

include("/home/dirind/www/".Application::getSiteName()."/scripts/cookies.fun.php");
include("/home/dirind/www/".Application::getSiteName()."/scripts/Translator.php");
include("/home/dirind/www/".Application::getSiteName()."/scripts/load_balancer.php");
/**
 *  definition des fonctions regroupées dans un fichier d'inclusions.
 */
include("/home/dirind/www/".Application::getSiteName()."/private/facture/transform_facture.fun.php");
include_once("/home/dirind/www/".Application::getSiteName()."/private/facture/InvoiceTool.class.php");
$outilFacture = new InvoiceTool();



define('PAGE_TITLE',"Transformation des propales en factures - ".Application::getSiteName());
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Strict//FR" "DTD/xhtml1-strict.dtd">
<html xmlns="http://www.w3.org/1999/xhtml" xml:lang="fr" lang="fr">
<head>
	<title><?php echo PAGE_TITLE?></title>
	<meta http-equiv="Content-type" content="text/html; charset=<?=PROJECT_CHARSET?>" />
	<meta http-equiv="content-language" content="fr" />
	<meta http-equiv="Content-Style-Type" content="text/css" />
    <script type="text/javascript" src="/scripts/win_utils.js" /></script>
    <link rel="stylesheet" type="text/css" media="all" href="/private/css/select_facture.css" />
	<script type="text/javascript">
	//<![CDATA[
		function submitMail(test) {
			var alreadySend = document.getElementById('sendFlag').value;
			var send = (test ? true : (alreadySend == '0'));
			if(!test) {
				document.getElementById('sendFlag').value = '1';
			}
			if (send) {
				window.open('','popupMailFacture','menubar=no, status=no, scrollbars=yes, menubar=no,'+centered_param(500,760));
				document.getElementById('envoi_mail').value = (test ? 'test' : '');
				document.getElementById('form').submit();
			}
			else {
				alert('Le mail est déjà parti.');
			}
		}
	//]]>
	</script>
</head>

<body>
	<div id="content">
<?php
$outilFacture->sendFeedback('Transformation des FA en factures (transforme_facture.php)', 'logNouveau', true);

$today=date("Y-m-d");
$today_full=date("Y-m-d H:i:s");
$date_today=$today." 00:00:00";
$Envoi_checked=array();
$lstNdeFacture = '';
$sep = '';
$fact_papier=0;

foreach($_REQUEST["Envoi_checked"] as $infos){
	$tab_info=explode("_",$infos);
	$num_facture=$tab_info[0];
    $numPF=$tab_info[1];

    $outilFacture->sendFeedback('<b>- Pour NumPF='.$numPF.' (NdeFacture='.$num_facture.')</b>', 'logNormal', true);

	//si on est bien dans le cas d'une fa
	if($num_facture==0){
        $query="".
            "SELECT NbDeProd, Annonceurs.FacturePapier,
					Facture.Prix, Facture.NbAfich, Facture.DateDebAbon, Facture.Language ,
					Annonceurs.AssocomFr, Facture.DateFA, Facture.AFacture, Facture.NdeFacture, Annonceurs.RefFiche,
					Facture.DateEnvoiFacture, Facture_Multipaiement.DateButoir, Facture.ConditionReglement1, Facture.ConditionReglement2
			FROM " . Application::getContextBean()->getPrefixDatabaseData() . ".Annonceurs
			INNER JOIN Facture ON Facture.RefFiche=Annonceurs.RefFiche
			INNER JOIN Facture_Multipaiement ON Facture_Multipaiement.NumPF = Facture.NumPF AND Facture_Multipaiement.NumEcheance = 1
			WHERE Facture.NumPF='".$numPF."'";
		$res = mysql_load_balanced_query($query);
		if($res && mysql_num_rows($res)>0){
            $info_facture=mysql_fetch_assoc($res);
			$txtProbleme = array();
			if($info_facture["NdeFacture"]!=0)$txtProbleme[]= 'il y a déja un numéro de facture ('.$info_facture["NdeFacture"].')';
			if(empty($info_facture["AFacture"])) $txtProbleme[]= 'le champs AFacture est vide';

            if(count($txtProbleme)==0){
                //on est bien sur une FA existante
				//on recupere le num de fact à attribuer
				$NdeFacture=getNumFacture();
				if($info_facture["FacturePapier"]==0){
					$Envoi_checked[]=$NdeFacture."_".$numPF;
				}
				else{
					$outilFacture->sendFeedback("Facture papier : ".$NdeFacture);
                    $url_papier.=$NdeFacture.",";#xxx
                    $lstNdeFacture .= $sep.$NdeFacture;
                    $sep = ',';
					$fact_papier++;
				}

                $query_update_facture = array();
				// 26-03-2009 - Pascal - Nouvelle façon de calculer la date butoir
                if( (-1 != $info_facture["ConditionReglement1"] ) && (-1 != $info_facture["ConditionReglement2"] ) ) {
                    $timestampDateButoir = strtotime("+".$info_facture["ConditionReglement1"]." day");

                    // On applique la deuxième condition de règlement pour le calcul de la date butoir
                    switch($info_facture["ConditionReglement2"]) {
                    	case "0": //a réception
                            $newTimeStampDateButoir = $timestampDateButoir ; //on change rien, là
                            break;
                        case "1": //fin de mois
                            $newTimeStampDateButoir=mktime(0,0,0,1+date("m",$timestampDateButoir),0,date("Y",$timestampDateButoir));
                            break;
                        case "2": //fin de mois le 10, soit le 10 du mois suivant, quoi...
                            $newTimeStampDateButoir=mktime(0,0,0,1+date("m",$timestampDateButoir),10,date("Y",$timestampDateButoir));
                            break;
                    }

                    //Si ça tombe un samedi ou un dimanche, on décale
                    if(date("D",$newTimeStampDateButoir) == "Sat") {
                    	$newTimeStampDateButoir += 60*60*24*2;
                    } elseif(date("D",$newTimeStampDateButoir) == "Sun") {
                        $newTimeStampDateButoir += 60*60*24;
                    }

                    $dateButoir = date("Y-m-d",$newTimeStampDateButoir);
					$query = array(
						'NdeFacture = '.$NdeFacture,
						'DateFacture = "'.$date_today.'"');
					if($info_facture['FacturePapier'] != 0) {
						$query[] = 'DateEnvoiFacture = "'.$date_today.'"';
					}
					$query_update_facture[] = '
						UPDATE Facture
						SET '.implode(', ', $query).'
						WHERE NumPF = '.$numPF;
                    $query_update_facture[]="
                    	UPDATE Facture_Multipaiement
                    	SET DateButoir = '".$dateButoir." 00:00:00'
                        WHERE NumPF='".$numPF."'";
                } else {
                    //Si une des ConditionReglement est dérogatoire (-1) alors on ne touche pas a DateButoir
					$query = array(
						'NdeFacture = '.$NdeFacture,
						'DateFacture = "'.$date_today.'"');
					if($info_facture['FacturePapier'] != 0) {
						$query[] = 'DateEnvoiFacture = "'.$date_today.'"';
					}
					$query_update_facture[] = '
						UPDATE Facture
						SET '.implode(', ', $query).'
						WHERE NumPF = '.$numPF;
                }

                $res_update = mysql_onlast_balanced_query($query_update_facture);

				if($res_update===false) {
					$outilFacture->sendFeedback("ERREUR MYSQL: ".mysql_error(), 'logErreur', true);
				}
				else {
					$outilFacture->sendFeedback("La transformation de la proposition $numPF en facture s'est déroulée avec succès, son numéro de facture est le $NdeFacture.",'logYoupi', true);
				}

                if($info_facture["Prix"]>0){
					//mise à jour du coefficient d'importance
					$query_nbProd="UPDATE " . Application::getContextBean()->getPrefixDatabaseData() . ".Annonceurs SET CoeficientImportance='50' WHERE RefFiche='".$info_facture["RefFiche"]."'";
					mysql_load_balanced_query($query_nbProd);
				}
			}
            else{
                //on est pas sur une FA existante
                //echo "-3"; //@popmodif TCC 2008-02-18 semble pas correspondre à un appel ajax alors + d'info
                $outilFacture->sendFeedback('Problème (-3) sur le FA n°'.$numPF.': '.implode('<br>',$txtProbleme), 'logErreur', true);
            }
		}
        else{
            // la requète n'a pas donnée de résultats avec le numPF
            //echo "-2";
            $outilFacture->sendFeedback("Problème (-2) la requète n'a pas donnée de résultats pour \$numPF=$numPF", 'logErreur', true);
        }
	}
    else{
        // il exite déjà un numéro de facture rien a transformer
        //echo "-1";
        $outilFacture->sendFeedback("Problème (-1) Il existe déjà un numéro de facture. Rien à transformer", 'logErreur', true);
    }
}


//formulaire de redirection
echo '
		<form id="form" name="form" method="POST" action="mail_facture.php" target="popupMailFacture">
			<input type="hidden" id="typeFacture" name="typeFacture" value="Facture" />
			<input type="hidden" id="sendFlag" name="sendFlag" value="0"/>';

if(count($Envoi_checked)>0){

	foreach($Envoi_checked as $envoi){
        echo '
			<input type="hidden" id="Envoi_checked" name="Envoi_checked[]" value="'.$envoi.'" />';
    }
	echo '
			<input type="hidden" id="envoi_mail" name="envoi_mail" value="" />
			<a onclick="submitMail(true);">
				<span style="text-decoration:underline;font-size:1.2em;color:black;padding-left:100px;cursor: pointer;">
					Envoyer pour test les mails correspondant aux factures générées (pas d\'envoi au client)
				</span>
			</a>
			<br /><br /><br />
			<a 	onclick="submitMail(false);"
				style="cursor:pointer;">
				<span style="text-decoration:underline;font-size:1.2em;color:black;padding-left:100px;">
					Envoyer les mails correspondant aux factures générées
				</span>
			</a>';
}

if ($fact_papier > 0) {

	$url_papier = mb_substr($url_papier, 0, -1, PROJECT_CHARSET);
    $url_papier .= "&sortie=PDF";
    // ajout pour que la DateEnvoiFacture se mette à jour.
    $url_papier .= "&format=papier";
    echo '
			<input type="hidden" id="NdeFacture" name="NdeFacture" value="'.$lstNdeFacture.'" />
			<input type="hidden" id="sortie" name="sortie" value="PDF" />
			<input type="hidden" id="actionCo" name="actionCo" value="1" />
			<input type="hidden" id="copie" name="copie" value="originale" />
			<input type="hidden" id="format" name="format" value="papier" />
			<a 	onclick="document.getElementById(\'form\').action=\'/private/voir_facture.php\';document.getElementById(\'form\').submit();"
				style="cursor:pointer">
				<span style="text-decoration:underline;font-size:1.2em;color:black;padding-left:100px;">
					Afficher les factures papier pour impression
				</span>
			</a>';
}

echo '
		</form>
	</div><!--content-->
	<br /><br />
	<div style="margin:auto; text-align:center">
		<a href="#" onclick="window.close();">Fermer la fenêtre</a>
		<br /><br />
	</div>
</body>
</html>';
?>

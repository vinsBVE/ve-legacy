<?php
//error_reporting(E_ALL);
/**
 * Ce script est destiné a l'affichage de factures, il peut recevoir plusieur id de facture,
 * il appelle /restricted/facture.php pour générer la facture.
 * Ce script est appellé soit de select_facture.php ou de transform_facture.php
 */
/*
!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!
Attention ne pas faire de echo dans cette page : ca tue la sortie du pdf !!!!!
!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!
@popmodif TCC 09-01-2008 seulement si on utilise le header content ( ce n'est plus le cas [header location])
*/
include_once("/home/dirind/www/".$SITE_NAME."/scripts/cookies.fun.php");
include_once("/home/dirind/www/".$SITE_NAME."/scripts/Translator.php");
include_once("/home/dirind/www/".$SITE_NAME."/scripts/load_balancer.php");
include_once("/home/dirind/www/".$SITE_NAME."/private/facture/mail_facture.fun.php");
include_once("/home/dirind/www/".$SITE_NAME."/private/facture/InvoiceTool.class.php");
require_once('/home/dirind/www/www/scripts/mail_multipart.fun.php');
include_once('/home/dirind/www/'.$__GLOB__->SITE_NAME().'/private/facture/select_facture.inc.php');
include_once("/home/dirind/www/".$SITE_NAME."/private/PinPDF.class.php");

$outilFacture = new InvoiceTool(); // (Log pour voir comment est appellé ce script (a priori : select_facture.php ou de transform_facture.php) et voir si on peut rajouter le retour sur la progression dès que isset($format) )

//RECUPERATION DU NUMERO DE LA, OU LES FACTURES A VISUALISER
if (isset($NumPF) && $NumPF != '') {
	// to generate proposal pdf
	$NdeFacture = $NumPF;
	$NdeFacture = explode(",",$NdeFacture);
    if($copie !== 'proforma-essaipayant') {
        $copie = "proforma";
    }
}
elseif( $NdeFacture ){
	$NdeFacture = explode(",",$NdeFacture);
}
elseif( $NdeFacture_min!="" && $NdeFacture_max!="" ){
	$NdeFacture = array();
	for( $i=$NdeFacture_min ; $i <= $NdeFacture_max ; $i++ ){
		$NdeFacture[] = $i;
	}
}
else {
	//petit formulaire pour obtenir la valeur de $NdeFacture si elle n'est pas précisée
    echo '
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml" xml:lang="en" lang="en">
<head>
	<link rel="stylesheet" type="text/css" href="/private/css/select_facture.css">
</head>
<body style="text-align:center;">
	<div class="titreSombre" style="margin-top:20%; margin-bottom:0px;">Aucun numéro de facture précisé, veuillez en choisir un</div>
	<table style="width:40%; border:1px solid white;">
		<tr><td style="padding:20px;">
			<form method="get">
				N° Facture mini <input size=6 type="text" name="NdeFacture_min" value=""><br/>
				N° Facture max <input size=6 type="text" name="NdeFacture_max" value=""><br/><br/>
				- ou - <br/><br/>
				N° Facture = <input size=6 type="text" name="NdeFacture" value=""><br/>
				<br/><br/>
				<input type="hidden" name="sortie" value="PDF">
				<input type="hidden" name="actionCo"   id="actionCo"   value="'.(isset($actionCo) ? $actionCo : '').'">
				<input type="submit" value="Afficher les factures PDF pour impression"><br/>
			</form>
			<br/><br/>
			<a target="_blank"  href="ftp://dirind@'.$SITE_ID.'9.'.make_fin_url().'/www/www/private/factures_'.$SITE_ID.'/">
				ftp://dirind@'.$SITE_ID.'9.'.make_fin_url().'/www/www/private/factures_'.$SITE_ID.'/
			</a>
		</td></tr>
	</table>';
    if($ori=="select") echo '<script language="Javascript">window.close();</script>';
	echo '
</body>';
	die();
}
//petit formulaire pour obtenir la valeur de $copie si elle n'est pas, ou mal précisée
if(!isset($copie) || ($copie!='copie' && $copie!='originale' && $copie != 'proforma' && $copie != 'proforma-essaipayant')){
    echo '
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml" xml:lang="en" lang="en">
<head>
	<link rel="stylesheet" type="text/css" href="/private/css/select_facture.css">
	<script>
		function soumettre(copie){
			document.getElementById("copie").value = copie;
			document.getElementById("formulaireCopie").submit();
		}
	</script>
</head>
<body style="text-align:center;">
	<div class="titreSombre" style="margin-top:20%; margin-bottom:0px;">Veuillez choisir le type de document à imprimer</div>
	<form method="get" name="formulaireCopie" id="formulaireCopie">
		<table style="width:40px; border:1px solid white;">
			<tr><td style="padding:20px;text-align:left;">
				<ul>
					<li><input type="button" onclick="soumettre(\'originale\');" value="Facture"/></li>
					<li><input type="button" onclick="soumettre(\'copie\');" value="Copie de Facture"/></li>
				</ul>
			</td></tr>
		</table>
		<input type="hidden" name="copie"      id="copie"      value="">
		<input type="hidden" name="sortie"     id="sortie"     value="'.(isset($sortie) ? $sortie : 'HTML').'">
		<input type="hidden" name="actionCo"   id="actionCo"   value="'.(isset($actionCo) ? $actionCo : '').'">
		<input type="hidden" name="format"     id="format"     value="'.(isset($format) ? $format : '').'">
		<input type="hidden" name="NdeFacture" id="NdeFacture" value="'.implode(',', $NdeFacture).'">
	</form>
</body>';
	die();
}


if ($NdeFacture) $outilFacture->sendFeedback('Visualisation facture {'.implode(', ',$NdeFacture).'} (voir_facture.php)', 'logNouveau');

// @todo je pense qu'on peut rajouter ces deux cas pour suivre l'evolution depuis les boutons correspondant auss
if(isset($format) && $format=="compta"){
	echo '
<html>
<head>
	<meta http-equiv="Content-Language" content="fr">
	<title>Génération PDF des factures selectionnées</title>
	<link rel="stylesheet" type="text/css" media="all" href="/lib/scriptaculous/scriptaculous.css" />
	<link rel="stylesheet" type="text/css" media="all" href="/private/css/select_facture.css" />

	<script type="text/javascript" >
	var showPrintingSuccess = function(id,type) {
		document.getElementById("p_"+id).setAttribute("class",type);
		document.getElementById("p_"+id).setAttribute("className",type);// pour IE !! pas besoin de detection du navigateur
		if(type="success"){
		   document.getElementById("p_"+id).innerHTML = "Succès de le génération de la facture numéro : "+id;
		}
		else{
			document.getElementById("p_"+id).innerHTML = "Une erreur est survenu lors de la génération de la facture numéro : "+id;
		}
	}
	</script>
</head>
<body>
	<div style="left:50px;top:150px;width:450px;height:250px;">';
    flush();
}

$objPin = new PinPDF($l);

for($i=0;$i<count($NdeFacture);$i++){
    if(isset($format) && $format=="compta"){
        echo ''.
            '<div class="waiting" id="p_'.$NdeFacture[$i].'">'."\n".
            '   <div>Génération facture '.$NdeFacture[$i].'</div>'."\n".
            '   <div class="right">'."\n".
            '       <img src="/images_'.$SITE_ID.'/2ai/wait.gif" height="12px" alt="Please wait..." />'."\n".
            '   </div>'."\n".
            '</div><br />'."\n".
            '<div class="spacer"></div>'."\n";
        flush();
    }
if ($copie == "proforma" || $copie === 'proforma-essaipayant') {
	$q=
"SELECT
	*
FROM
	Facture
INNER JOIN
	" . Application::getContextBean()->getPrefixDatabaseData() . ".Annonceurs
	ON Annonceurs.RefFiche=Facture.RefFiche
INNER JOIN
	Facture_Multipaiement
	ON Facture_Multipaiement.NumPF = Facture.NumPF AND Facture_Multipaiement.NumEcheance = 1
WHERE
	Facture.NumPF='".$NdeFacture[$i]."' AND
	Facture.NdeFacture = 0
	";
}
else {
	$q=
"SELECT
	*
FROM
	Facture
INNER JOIN
	" . Application::getContextBean()->getPrefixDatabaseData() . ".Annonceurs
	ON Annonceurs.RefFiche=Facture.RefFiche
INNER JOIN
	Facture_Multipaiement
	ON Facture_Multipaiement.NumPF = Facture.NumPF AND Facture_Multipaiement.NumEcheance = 1
WHERE
	Facture.NdeFacture='".$NdeFacture[$i]."'";
}
    $r = mysql_load_balanced_query($q);
    if($r && $d=mysql_fetch_assoc($r)){
		$s = $d["RefFiche"];
		$w = $d["PWD"];
		$l = $d["Language"];

		if($actionCo=='1'){
			// on ajoute les lignes d'action_co qui vont bien si on est dans le cas d'une vente d'abonnement //Ticket #2888
			if($d["Prix"]>=0) insertActionCo($d["RefFiche"], $d["AssoComFr"], $d["DateFinAbon"], $d["NbAfich"]);
		}

        $url = 'https://'.make_url_site($l,'admin');
		$url .= "/restricted/facture.php?s=".$s."&w=".$w."&NdeFacture=".$NdeFacture[$i]."&l=".$l."&copie=".$copie;

        if ($sortie=="PDF") {
			$out = array(); $err = "";
			for( $pdf_name_indice=1 ; $pdf_name_indice<=9 ; $pdf_name_indice++ ){
				$societe=traitement_motcle(str_replace(array("'","/"),"",$d["NomSociete"]), 'En', true, false, false, false);
                //$pdf_name = Translate(948,$l).(($pdf_name_indice==1)?(""):($pdf_name_indice))."-".$SITE_LABEL."--".str_replace(" ","-",$societe).".pdf";
                //@popmodif TCC 29-01-2008 je modifie le nom car j'ai eu un exemple de selection qui comportais deux fois la même société (alors je sais pas si c'est normal... ) Celà provoquait l'impression d'une des deux en double et l'autre pas du tout.
                // ajout du NdeFacture dans le titre...
				$pdf_name = Translate(948,$l).($NdeFacture[$i]).(($pdf_name_indice==1)?(""):($pdf_name_indice))."-".$SITE_LABEL."--".str_replace(" ","-",$societe).".pdf";
				$f = "/home/dirind/www/".$SITE_NAME."/data_".$SITE_ID."/facture-pdf/factures_".$SITE_ID."/".$pdf_name;
				if( !file_exists($f) ){
					// je continue tant que le fichier existe
					break;
				}
			}

			$dossier_linux = "/home/dirind/www/".$SITE_NAME."/data_".$SITE_ID."/facture-pdf/factures_".$SITE_ID."/";
			$id_pdf = $d['NdeFacture'].'_'.$d['NumPF'];
			$objPin->addTodo($url,$pdf_name,$dossier_linux,'',$id_pdf);

		}
		else{
			readfile($url);
			die("");
		}
	}
    else{
        // @todo je pense qu'on peut rajouter ces deux cas pour suivre l'evolution depuis les boutons correspondant aussi
        if(isset($format) && $format=="compta"){
            echo '<script language="Javascript">showPrintingSuccess(\''.$NdeFacture[$i].'\',\'error\');</script>';
            flush();
        }
        if ($copie === 'proforma' || $copie === 'proforma-essaipayant') {
        	echo '<html>
<head>
	<meta http-equiv="Content-Language" content="fr">
	<title>Génération PDF des factures selectionnées</title>
	<link rel="stylesheet" type="text/css" media="all" href="/lib/scriptaculous/scriptaculous.css" />
	<link rel="stylesheet" type="text/css" media="all" href="/private/css/select_facture.css" />
</head>
<body>
	<div>Cette propal doit être "Validée" pour pouvoir être éditée en PDF</div>
</body></html>';
        }
    }
}

if ($sortie=="PDF") {

	$pdf_name = "facture_all_".$SITE_ID.".".time().mt_rand(0,1000).".pdf";
	$dossier_linux = "/home/dirind/www/".$SITE_NAME."/data_".$SITE_ID."/facture-pdf/factures_".$SITE_ID."/";
	$objPin->fillJoin($pdf_name,$dossier_linux);
	$tab_info = $objPin->curlPin();

	if( is_array($tab_info) ){

		if(isset($tab_info['liste_pdf']) && is_array($tab_info['liste_pdf']) ){

			foreach($tab_info['liste_pdf'] as $data){
				$num_facture = 0;
				$numPF = 0;
				$f = $data['FILE_NAME'];

				if($data['GENERATION']=='ok' && $data['COPIE']=='ok' && file_exists($f)){

					@chmod($f,0666);

					if(isset($data['ID_PDF'])){
						if (preg_match('/^(\d+)_(\d+)$/',$data['ID_PDF'],$tab)) {
							$num_facture = $tab[1];
							$numPF = $tab[2];
						}
					}

					if($numPF){
						$fSauv = '/home/dirind/www/'.$SITE_NAME.'/data_'.$SITE_ID.'/facture-pdf/relances_'.$SITE_ID.'/factureInitiale/'.$SITE_ID.'-'.$numPF.'-'.$num_facture.'.pdf';
						if(!copy($f, $fSauv)){
							die("pb de copy() ($f, $fSauv)\n");
							$outilFacture->sendFeedback("pb de copy() sur ($f, $fSauv)", 'logErreur', true);
						}
						else{
							//echo("copy() ok ($f, $fSauv)\n");
							@chmod($fSauv, 0666);
							$outilFacture->sendFeedback('pdf créé, et sauvegardé ! ('.$fSauv.')', 'logYoupi', false);
						}
					}
					else{
						die("foirage dans la recup de \$numPF && \$num_facture \n");
					}


					if($format=="compta"){
						echo '<script language="Javascript">showPrintingSuccess(\''.$num_facture.'\',\'success\');</script>';
						flush();
					}

				}
				else{
					if($format=="compta"){
						echo '<script language="Javascript">showPrintingSuccess(\''.$num_facture.'\',\'error\');</script>';
						flush();
					}
				}
			}

		}
		else{
			//echo '!isset($tab_info[\'liste_pdf\'])'."\n";
		}

		if(isset($tab_info['regroup_pdf']) && $tab_info['regroup_pdf']['GENERATION']=='ok' && $tab_info['regroup_pdf']['COPIE']=='ok'){

			//die("");
			//détermination du répertoire à utiliser
			$debUrl = "https://".make_url_site($l);
			if($CONTEXT == 'DEV') $debUrl = str_replace('.www','',$debUrl);

			//si on est en format compta: on fait une redirection javascript sur la facture
			if(isset($format) && $format=="compta"){
				echo '
				<script language="Javascript">
					document.location.href="'.$debUrl.'/data_'.$SITE_ID.'/facture-pdf/factures_'.$SITE_ID.'/'.urlencode($pdf_name).'";
				</script>
			</div>
		</body>
		</html>';
			}
			else{
				//sinon on affiche la facture
				header('Content-type: application/pdf');

				readfile( "/home/dirind/www/".$SITE_NAME.'/data_'.$SITE_ID.'/facture-pdf/factures_'.$SITE_ID.'/'.$pdf_name );
				exit();
			}

		}
	}
	else{
		die('probleme lors de la generation des pdfs');
	}
}

if(isset($ori) && $ori=="select") echo '<script language="Javascript">window.close();</script>';
?>

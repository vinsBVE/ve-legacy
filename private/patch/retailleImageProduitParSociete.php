<?php
/*

Change la taille des images produits:

Action: Change la taille des images de taille $taille pour un ensemble de societe

Parametres:
	LIMIT - profondeur du SELECT dans les 2 tables (defaut '10' par securité, 'nolimit' pour ne pas limiter ) 
	TAILLE - 'g', 'p', 'pp', 'b' ou combinaison séparé par des virgules ('b,p,pp,g')
	SUFFIXE - 'Produit' pour Produit, 'ModifProduitStand' pour ModifProduitStand, 'all' pour les deux (defaut 'Produit')
	CRIT_SOC - filtre de selection des sociétés : <, <=, >, >= ou = (defaut '<=')
	LIMIT_SOC - filtre de selection des sociétés : ID limite de la société (defaut '10')

Notes:la taille des images est définie dans private/DiPopImageNe.class.php (fonctions save_images_societe)";


ex: sur DirectIndustry: changer la taille image de toutes les images 'g'  (modifiées ou non) des société dont l'ID est inferieur à 10
php -q -f /home/dirind/www/www/private/patch/retailleImageProduitParSociete.php  'ae' 'www' 'nolimit' 'g' 'all' '<' '10' | grep 'Retaille ->' 1> /home/dirind/www/logs/ae.image.retaille.out 2>/home/dirind/www/logs/ae.image.retaille.err &

*/
if( !$SITE_ID && $argv[1] ) $SITE_ID = $argv[1];
if( !$SITE_NAME && $argv[2] ) $SITE_NAME = $argv[2];
if($SITE_NAME) {
	include_once("/home/dirind/www/".$SITE_NAME."/scripts/CronEnvironnement.php");
	include_once("/home/dirind/www/".$SITE_NAME."/private/patch/retaille_image.inc.php");
	include_once("/home/dirind/www/".$SITE_NAME."/private/DiPoPImageNe.class.php");
	include_once("/home/dirind/www/".$SITE_NAME."/scripts/load_balancer.php");
}
else{
	die('Script appellé en ligne de commande');
}

if( !$LIMIT && $argv[3] )$LIMIT = $argv[3];
if( !$TAILLE && $argv[4] )$TAILLE = $argv[4];
if( !$SUFFIXE && $argv[5] )$SUFFIXE = $argv[5];
if( !$CRIT_SOC && $argv[6] )$CRIT_SOC = $argv[6];
if( !$LIMIT_SOC && $argv[7] )$LIMIT_SOC = $argv[7];
echo "\nRetaille -><<<<<<<<<<<<<<<<<<<<<<<<<<<<<<<<<<>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>";
echo "\nRetaille ->  - SITE_ID = $SITE_ID";
echo "\nRetaille ->  - SITE_NAME = $SITE_NAME";
echo "\nRetaille ->  - LIMIT = $LIMIT";
echo "\nRetaille ->  - SUFFIXE = $SUFFIXE";
echo "\nRetaille ->  - LIMIT_SOC = $LIMIT_SOC";
echo "\nRetaille ->  - CRIT_SOC = $CRIT_SOC";


if (!$SUFFIXE) $SUFFIXE = 'Produit';

if (!$LIMIT) {$LIMIT = 'LIMIT 10';}
else{
	if ($LIMIT == 'nolimit'){$LIMIT = '';}
	else{$LIMIT = "LIMIT $LIMIT";}
}

if(!$TAILLE) {$tailles = array('g');}
else{
	$tailles = explode(',', str_replace(' ','',$TAILLE));
}

if (!$CRIT_SOC) $CRIT_SOC = '<=';

if (!$LIMIT_SOC) $LIMIT_SOC = 10;

ini_set("max_execution_time","0");
$nbFichiers = 1;
echo "\nRetaille -> Début : ".date('Y/m/d H:i:s ')."\nRetaille ->";
$d1 = time();


//////////////////////////////////////////////////////////////////////// IMAGES ModifProduitStand
if ($SUFFIXE == 'ModifProduitStand' ){

	echo "\nRetaille -> >>>ModifProduitStand";
	echo "\nRetaille -> ";
	echo $req = "SELECT ID, RefSociete FROM ModifProduitStand WHERE ModifImage = '1' AND RefSociete $CRIT_SOC $LIMIT_SOC ORDER BY RefSociete, ID ASC $LIMIT";

	$r = mysql_load_balanced_query($req);
	while ($lig = mysql_fetch_assoc($r)){
		echo "\nRetaille -> Societe ".$lig['RefSociete'].", Produit ".$lig['ID']."Modification";
		retaille($lig['ID'],"Modification");
		$nbFichiers++;
	}
}
//////////////////////////////////////////////////////////////////////// IMAGES Produit
if ($SUFFIXE == 'Produit' || $SUFFIXE == 'all'){
	
	echo "\nRetaille -> >>>Produit";
	echo "\nRetaille -> ";
	echo $req = "SELECT ID, RefSociete FROM Produit WHERE RefSociete $CRIT_SOC $LIMIT_SOC ORDER BY RefSociete, ID ASC $LIMIT";
	
	$r = mysql_load_balanced_query($req);
	while ($lig = mysql_fetch_assoc($r)){
		echo "\nRetaille -> Societe ".$lig['RefSociete'].", Produit ".$lig['ID'];
		retaille($lig['ID'],"");
		retaille($lig['ID'],"Modification");	//pour ancienne modifiée pas retaillée?!? 
		$nbFichiers++;
	}

}

echo "\nRetaille -> Fin : ".date('Y/m/d H:i:s ')."\nRetaille ->";
$d2 = time();
$secIm = ($d2-$d1)/($nbFichiers);
echo "\nRetaille -> $nbFichiers produits, temps global: ".($d2-$d1).", $secIm secondes/logo\nRetaille -> ";



function retaille($id,$suffixe){
	
	global 	$SITE_NAME,$SITE_ID, $tailles, $tabCorrespondanceTailleRep;
	if ($id!=0){
		$rep = "/home/dirind/www/".$SITE_NAME."/images_".$SITE_ID."/photo-vo";
	//	echo "\nRetaille -> $rep";
		
		$ext = getExtensionVo("$id$suffixe");
		
		if($ext=='-1'){
			//echo ("\nRetaille -> plusieurs VO !!! $ext ???");		
		}
		elseif($ext=='-2'){
			//echo ("\nRetaille -> pas de VO !!! $ext ???");
		}
		else{
			//nouvelle image POP
			$img = new DiPopImageNe("$rep/$id$suffixe.".$ext);
			echo ("\n");		
			// retaille
			foreach($tailles as $taille){
				//echo("\nRetaille -> \$img->save_image_".$taille."_produit($id,$suffixe);");
				eval("\$img->save_image_".$taille."_produit(\$id,\$suffixe);");
			}
			//echo "\nRetaille -> $id$suffixe en $taille OK;\n";			
		}
	}				
}



?>

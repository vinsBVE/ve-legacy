<?php
error_reporting(E_ALL^E_NOTICE);
/**
* @theme Fiche Societe : coté client
* Modification de l'ordre d'un produit
*
* @param : $prod = indice du produit a modifier
* @param : $sens = + ou - pour le monter ou le descendre d'un cran
* @param : $s = id de la societe
* @param : $w = mot de passe
*
* Modifie l'ordre d'un produit dans toutes les tables ... sans demande de confirmation aupres de DI
*/
include_once(Application::getPathBeginning()."/scripts/load_balancer.php");
include_once(Application::getPathBeginning()."/scripts/AbstractClass.class.php");
include_once(Application::getPathBeginning()."/restricted/lib/PHPExec.class.php");
//recupere l'ordre des PDFS de la societe
$sql = "
SELECT
    Ordre,
    ID,
    IDRegroup,
    PDFStatus
FROM
    PDF
WHERE
    IDSociete = '".$s."'
	AND PDFStatus != 'Deleted'
ORDER BY
    Ordre ASC,
    IDRegroup ASC,
    PDFStatus DESC,
    ID ASC";
$res = mysql_load_balanced_query($sql);
$i=0;
$tabid=array();
$tabordre=array();
$pos_prod = false;
$PDFdata['IDRegroup'];
$ordre = 1;
while($PDFdata = mysql_fetch_assoc($res)){
	if(!in_array($PDFdata['IDRegroup'],$tabid)){
		$tabid[$i] = $PDFdata['IDRegroup'];
		$tabordre[$i] = $ordre;
		if($PDFdata['IDRegroup'] == $prod){
			$pos_prod = $i;
		}
		$i++;
		$ordre++;
	}
}
$nb_produits = count($tabid);
$i=0;

//si le produit est le premier
if($i == $pos_prod){
	if($sens == "+"){
		//on ne fait rien il est deja tout en haut de la liste
		return "1";
	}
	else{
		//on &change avec $tab[1];
		$tmp = $tabid[$i];
		$tabid[$i] = $tabid[$i+1];
		$tabid[$i+1] = $tmp;
	}
}
//si le produit est le dernier
else if(($nb_produits-1) == $pos_prod){
	if($sens == "-"){
		//on ne fait rien il est deja en bas de la liste
		return "1";
	}
	else{
		//on échange avec celui du dessus
		$tmp = $tabid[$nb_produits-1];
		$tabid[$nb_produits-1] = $tabid[$nb_produits-2];
		$tabid[$nb_produits-2] = $tmp;
	}
}
//si le produit est au milieu de la liste
else{
	$trouve = false;
	$i=1;
	while ($i<=$nb_produits-2 && $trouve==false){
		if($i == $pos_prod){
			if($sens == "-"){
				$tmp = $tabid[$i+1];
				$tabid[$i+1] = $tabid[$i];
				$tabid[$i] = $tmp;
			}
			else{
				$tmp = $tabid[$i-1];
				$tabid[$i-1] = $tabid[$i];
				$tabid[$i] = $tmp;
			}
			$trouve = true;
		}
		$i++;
	}
}

$nbok = 0;
for($i=0;$i<$nb_produits;$i++){
	$sql = "
	UPDATE
	   PDF
	SET
	   Ordre = '".$tabordre[$i]."'
	WHERE
	   IDRegroup = '".$tabid[$i]."'
	   AND IDSociete='".$s."'";
	$res = mysql_load_balanced_query($sql);
	if($res){
		$nbok ++;
	}
}
$sousRep = LibPath::getSousRepWithId($s);
$fichiers_cache = Application::getPathBeginning()."/cache_".Application::getSiteId()."/ElementSociete/*/".$sousRep."/".$s.".inc.php";
if(PHPExec::isValidAbsolutePath($fichiers_cache)){
	PHPExec::run('rm '.$fichiers_cache);
}
else{
	PHPExec::notifyValidationError();
}
if($nbok == $nb_produits){
    echo $r;
}
else{
    echo " ok: ".$nbok." / ".$nb_produits;
}
?>

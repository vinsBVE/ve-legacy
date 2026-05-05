<?php
 
include_once("/home/dirind/www/".$SITE_NAME."/restricted/lecteurVideo.class.php");

class videoList{

	public $produits = array();
	public $lecteurVideo = false;
	
	function __construct($idSoc){
		$req = "SELECT p.id as pid, v.id as vid, v.langue, v.statut, v.verif
				FROM videoProduit v
				INNER JOIN Produit p ON p.ID = v.idProduit
				WHERE v.idProduit = p.ID
				  AND typeVideo='produit'
				  AND p.RefSociete = '".$idSoc."';";
		$rep = mysql_load_balanced_query($req);
		while($lig = mysql_fetch_assoc($rep)){
			$this->produits[$lig['pid']]['Video'.$lig['langue']]['id'] = $lig['vid'];
			$this->produits[$lig['pid']]['Video'.$lig['langue']]['statut'] = $lig['statut'];
			$this->produits[$lig['pid']]['Video'.$lig['langue']]['verif'] = $lig['verif'];
			$this->produits[$lig['pid']]['Video'.$lig['langue']]['type'] = 'produit';
		}
		$this->lecteurVideo = new lecteurVideo('lecteurVideo');
	}
/*	public static function main(){new videoList(54515);}*/	
}
//videoList::main();
?>
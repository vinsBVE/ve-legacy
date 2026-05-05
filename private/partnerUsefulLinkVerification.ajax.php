<?php
include_once ('/home/dirind/www/' . $SITE_NAME . '/restricted/Items/PartnerUsefulLink/ItemPartnerUsefulLink.class.php');
include_once ('/home/dirind/www/' . $SITE_NAME . '/restricted/Items/PartnerUsefulLink/ItemPartnerUsefulLinkCollection.class.php');
$ItemPartnerUsefulLinkCollection = new ItemPartnerUsefulLinkCollection ( );
$scList = $ItemPartnerUsefulLinkCollection->getPartnerWithBoughtLink ();

if (FALSE === $scList) {
    exit();
}

if ($task == 'create') {
	$arr = array_keys ( $scList );
	$ids = join ( ",", $arr );
	echo $ids;
} else {
	$sc = $scList [$id];
	$ID = $sc->getIDofPartner ();
	$name = $sc->getNameOfPartner ();
	$LinkP = $sc->getLinkToWebsiteOfPartner ();
	$LinkDI = $sc->getLinkToDirectindustry ();
	$DateLastVerif = $sc->getDateLastVerif ();

	$objItemPartnerUsefulLink = new ItemPartnerUsefulLink(array('N°4'=>$ID,'Société4'=>$name,'LienPartP'=>$LinkP,'LinkDirectionPayant'=>$LinkDI,'DateLastVerif'=>$DateLastVerif));
	$linkStatut = $objItemPartnerUsefulLink->verifyLinkToWebsiteOfPartner ();
	$sc->save ();

	echo "var array=['" . $ID . "','" . str_replace("'", "\'", $name) . "','" . $LinkP . "','" . $LinkDI . "','" . $DateLastVerif . "','" . $linkStatut . "'];";
}
?>

<?php
/**
 * @theme = Enregistrement des liens IDP sur interface client
 *
 * @param $droit: permet de définir qui fait la modif client ou DI
 */
include_once("/home/dirind/www/".$SITE_NAME."/restricted/FicheSociete_TabLangues.php");
include_once("/home/dirind/www/".$SITE_NAME."/restricted/FicheSociete_Requete.php");
include_once("/home/dirind/www/".$SITE_NAME."/restricted/FicheSociete_DroitDI.php");

$q = "select DegradeInfoProd,Web,StatutCom,IDPFrame,Nom from Societe where ID='".$s."' ";
$r = mysql_load_balanced_query($q,"sql");
if( $r && $d = mysql_fetch_assoc($r) ){
	$DegradeInfoProd = $d["DegradeInfoProd"];
	$SocieteWeb = trim($d["Web"]);
	$SocieteStatutCom = $d["StatutCom"];
	$SocieteNom = $d["Nom"];
	$SocieteWebTest = mb_strtolower($SocieteWeb, PROJECT_CHARSET);
	$idp_frame = $d["IDPFrame"];
}

if($todo == "save_href"){
	list($idprod,$lien_langue) = each($idp_href);
    list($lg,$href) = each($lien_langue);

    list($old_idprod,$old_lien_langue) = each($old_idp_href);
    list($old_lg,$old_href) = each($old_lien_langue);



	$array_tables = array("");
	foreach ($array_tables as $extension_table){

		$q = "update Produit".$extension_table." set ID = ID,";
		$href = trim($href);
		if($modif_plus)
			$href = preg_replace("/§§/","+",$href);
		if( $href == "http://" || !$href)
			$href = "";
		else {
			// - si le client rentre www.site.com ou www.site.com/ ou www.site.com/index.htm ou w ww.site.com/index.html
			// ... tu ne prend pas en compte l'URL
			if ((mb_strtolower($href, PROJECT_CHARSET) == $SocieteWebTest)
                    || (mb_strtolower($href, PROJECT_CHARSET) == $SocieteWebTest . "/")
                    || (mb_strtolower($href, PROJECT_CHARSET) == $SocieteWebTest . "/index.htm")
                    || (mb_strtolower($href, PROJECT_CHARSET) == $SocieteWebTest . "/index.html")
                    || (mb_strtolower($href, PROJECT_CHARSET) == "http://" . $SocieteWebTest)
                    || (mb_strtolower($href, PROJECT_CHARSET) == "http://" . $SocieteWebTest . "/")
                    || (mb_strtolower($href, PROJECT_CHARSET) == "http://" . $SocieteWebTest . "/index.htm")
                    || (mb_strtolower($href, PROJECT_CHARSET) == "http://" . $SocieteWebTest . "/index.html")) {
				$ouvre_alerte = 1;
				$href = "";
			}
		}

		if( $href ){
			$tab = parse_url($href);
			if(!$tab["scheme"]) $href = "http://".$href;
		}

        if($href != $old_href){
        	if(empty($href) and !empty($old_href)){
                $type_modif = 'SUPPRESSION';
            }elseif(!empty($href) and empty($old_href)){
                $type_modif = 'AJOUT';
            }else{
                $type_modif = 'MODIFICATION';
            }
            $profil = isVeUser($w, true);
            logAction($s, $profil, 'IDP_LIEN', $idprod, $type_modif, ucfirst(mb_strtolower($type_modif, PROJECT_CHARSET)) . ' de l\'IDP lien du produit '.$idprod.' :<code>'.$href.'</code> pour la langue '.$lg, $lg);
        }

		$q .= " IDPLien".$lg."='".$href."' ";
		$q .= " where ID='".$idprod."' limit 1";
		$r = mysql_load_balanced_ALL_query($q);
	}
	if($ouvre_alerte)
		echo "alerte";
}?>

<?php

function getImageSiAssertTrue($assert){
	if($assert)
		return '<img src="/images_'.Application::getSiteId().'/2ai/contact/ok.png" alt="ok" border="0"/>';
	else
		return '';
}

function verif_langue_pays($pays,$langue){
	switch($pays){
		case 'France':
			if($langue!="Fr"){return false;}
			break;
		case 'Allemagne':
			if($langue!="De"){return false;}
			break;
		case 'Autriche':
			if($langue!="De"){return false;}
			break;
		case 'Italie':
			if($langue!="It"){return false;}
			break;
		case 'Espagne':
			if($langue!="Es"){return false;}
			break;
		case 'Etats-Unis':
			if($langue!="En"){return false;}
			break;
		case 'Royaume-Uni':
			if($langue!="En"){return false;}
			break;
		default:
			return true;
			break;
	}
	return true;
}

function getCommerciaux() {
    $textCleaningHelper = Application::getIocComponent('TextCleaningHelper');

	$sql = "
		  SELECT DISTINCT AssoCom as AssoCom
		  FROM Societe
		  GROUP BY AssoCom
	UNION
		  SELECT ID as AssoCom
		  FROM common.SignatureVE
		  WHERE profil LIKE 'commercial%'
	ORDER BY AssoCom ASC";

	$tabAssoCom = array();
	$res = mysql_load_balanced_query($sql);
	if($res && mysql_num_rows($res)>0){
		while ($row = mysql_fetch_assoc($res)) {
			if (!empty($row['AssoCom'])) {
                $tabAssoCom[$row['AssoCom']] = $textCleaningHelper->ucFirst(mb_strtolower($row['AssoCom'], PROJECT_CHARSET));
			}
		}
	}
	return $tabAssoCom;
}
?>
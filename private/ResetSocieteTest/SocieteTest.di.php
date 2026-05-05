<?php
// ID Soc = 36706
// ID Prod = 332123
//
// Detail de la Societe de test pour DI
$Societe = array (
  'ID' => 36706,
  'Nom' => 'Pop Factory',
  'AdresseOLD' => '',
  'Web' => 'www.poptract.fr',
  'WebTag' => 'www.poptract.fr',
  'Groupe' => 'Pop',
  'MarqueOLD' => null,
  'Lien' => '',
  'Coef' => 50,
  'MAJ' => '2009-05-21 11:15:09',
  'IDGroup' => 36706,
  'MM' => -1,
  'Langue' => 'Fr',
  'PWD' => '3660111',
  'RefPaysMM' => 76,
  'ExclusifPro' => 0,
  'NbProdMaxClient' => 2,
  'LienFr' => '',
  'LienEn' => '',
  'LienDe' => '',
  'LienIt' => '',
  'LienEs' => '',
  'AssoCom' => 'Claire',
  'LienCAD' => '',
  'StatutCom' => '3',
  'MAJCache' => NULL,
  'DegradeLienwww' => 0,
  'DegradeReroutage' => 0,
  'DegradeInfoProd' => -1,
  'DegradeComPresse' => -1,
  'ListeZoneGeo' => '8318;Mondiale : IN;IN',
  'NomReferencement' => 'pop factory',
  'KWS_OK' => 0,
  'DateClient' => '2009-05-20 15:21:44',
  'IDPFrame' => 1,
  'Derniere_Modif' => '2009-05-19 18:01:24',
  'RemarqueSociete' => 'PoP Factory, est une société de services en informatique, créée en 1998, initialement spécialisée dans les systèmes d\'informations et dans les solutions "temps réel"PoP Factory se spécialise maintenant dans le web marketing et lédition de catalogues numériques, avec le développement de PoP.Tract.',
  'verrouillageSuggestion' => 1,
  'LinkAnalysed' => '1',
);
// Detail company's associated countries
$AvailableGeolocByCompany = array(
  'companyId' => 36706,
  'countryId' => 8318,
  'dateLastModification' => '2009-03-23 08:31:56'
);
// Detail Produit
$Produit = array(
	'ID' => 332123,
	'RefSociete' => 36706,
	'Ordre' => 10,
	'MAJ' => date('Y-m-d H:i:s'),
	'NewProduct' => '2008-02-01',
	'Marque' => 'Produit pour la réalisation de test',
	'VisibleEnLigne' => '1',
	'Longueur' => 0,
	'DateCrea' => '2007-11-22 09:22:22',
	'DateMAJ' => '2009-05-20 13:26:16',
	'RemarqueClient' => null,
	'IDPTexteFr' => '<strong>Produit Pop Tract :</strong><br/>
Notre solution vous permet de transformer le contenu de vos supports papier de façon interactive et de diffuser en ligne vos publications à moindre coût.<br/>
Elle a été conçue pour répondre à vos besoins en vous proposant ce qui se fait de mieux pour la publication de vos tracts, catalogues, brochures, dans le but daméliorer votre image, augmenter votre notoriété et créer du trafic sur votre site.<br/>
Lobjectif est daller plus loin et de réduire  les impressions papier de ces supports en les mettant à disposition sur les sites Web de nos clients ou en pressant des CDs, clés USB et augmenter  ainsi la visibilité du catalogue.<br/>
La solution a été étudiée pour être facile dutilisation et se feuillette comme un véritable support papier.<br/>
Elle sétend également à la publicité sur lieu de vente, statique et dynamique, de nos clients de façon à apporter une interactivité, un dynamisme et une continuité tout en ayant sa vie propre.',
	'IDPTexteEn' => '',
	'IDPTexteDe' => '',
	'IDPTexteEs' => '',
	'IDPTexteIt' => '',
	'IDPLienFr' => 'http://www.virtual-expo.com/',
	'IDPLienEn' => 'http://www.virtual-expo.com/',
	'IDPLienDe' => 'http://www.virtual-expo.com/',
	'IDPLienEs' => 'http://www.virtual-expo.com/',
	'IDPLienIt' => 'http://www.virtual-expo.com/',
	'IDPValide' => 0,
	'IDPTradTexteFr' => '',
	'IDPTradTexteEn' => '',
	'IDPTradTexteDe' => '',
	'IDPTradTexteEs' => '',
	'IDPTradTexteIt' => ''
);

$ProductGroup = array(
	'ID' => 36706,
	'CompanyID' => 36706,
	'GroupOrder' => 1,
    'groupStatus' => 'INITIAL_STATUS',
    'isGenericGroupName' => 0
);

$ProductGroupName = array(
	'groupName' => 'Other products',
	'groupId' => 36706,
	'groupLanguage' => 'En',
);

$ProductGroupOrder = array(
	'GroupID' => 36706,
	'ProductID' => 332123,
	'ProductOrder' => 1,
);

// Details Participation Salon
$Salon = array(
	// 'idsalonparticipation' // je voulais mettre id = 1 mais déjà utilisé ... on laisse le auto increment faire son boulot
	'idSalon' => 270, // idSalon par default modifier par une requete apres, pour etre sur que le salon existe. Si la requete echoue on utilise cette id
	'refSociete' => 36706,
	'hall' => 'TEST',
	'stand' => 'By',
	'dateModif' => date('Y-m-d H:i:s')
);
// Details PDF
$PDF = array (
  'ID' => 63173,
  'Name' => 'pop-factory.pdf',
  'IDSociete' => 36706,
  'Langue' => 'Fr',
  'Title' => 'Présentation de Pop-Factory',
  'ModDate' => '2008-11-20 14:28:23',
  'Pages' => 1,
  'PageSize' => '595.14 x 841.7 pts',
  'FileSize' => 24942,
  'Version' => '1.4',
  'Encrypted' => 'no',
  'PageUn' => 1,
  'PageCouv' => 1,
  'PDFStatus' => 'OK',
  'IDRegroup' => 1,
  'Ordre' => 1,
  'RecoLgStatut' => 'LangueOK',
  'RecoLgLog' => "array (
  'stats' =>
  array (
    'Fr' => 3958,
    'De' => 3864,
    'En' => 3852,
    'Es' => 3767,
    'It' => 3523,
  ),
  'str' => 'Fr (21%)
De (20%)
En (20%)
Es (20%)
It (19%)
',
)",
  'MAJ' => date('Y-m-d H:i:s'), //'2008-11-28 16:35:05',
  'DateCreation' => date('Y-m-d H:i:s', strtotime('-1 month')), //'2008-11-28 15:53:16',
  'DateUploadPDF' => date('Y-m-d H:i:s', strtotime('-1 month')), //'2008-11-28 15:53:26',
  'DateVerif' => date('Y-m-d H:i:s', strtotime('-3 week')), //'2008-12-01 18:03:19',
  'FaitParCommercial' => '0',
  'Colorspace' => 'RGB',
  'HiddenText' => NULL,
  'Infos' => 'Echec du decryptage, on utilise la VO',
  'MoreInfos' => '',
  'PDFStatus' => 'OK'
);
// Detail PDFDetail
$PDFDetails = array (
  'IDPDF' => 63173,
  'Page' => 1,
  'Search' => 'Notre solution vous permet de transformer le contenu de vos supports papier de façon interactive et de diffuser en ligne vos publications à moindre coût. Elle a été conçue pour répondre à vos besoins en vous proposant ce qui se fait de mieux pour la publication de vos tracts, catalogues, brochures, dans le but daméliorer votre image, augmenter votre notoriété et créer du trafic sur votre site. Lobjectif est daller plus loin et de réduire  les impressions papier de ces supports en les mettant à disposition sur les sites Web de nos clients ou en pressant des CDs, clés USB et augmenter  ainsi la visibilité du catalogue.',
  'Indexation' => 'OCR',
  'MAJ' => date('Y-m-d H:i:s', strtotime('-1 month')),
  'TextProcessed' => 1,
  'OCRMsg' => 'None'
);
// Liste des societés à mettre offline.
$tabSocieteOffline = array(1, 2, 3);
?>

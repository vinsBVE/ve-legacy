<?php
/**
 * On sort les regexs utilisées pour les urls afin de ne pas oublier de modifier un jour pour l'analyseur de stats
 *
 * !!valoriser $idSite avec Application::getSiteId() ou autre selon le contexte d'utilisation avant l'inclusion de ce tableau !!
 *
 */

$tabcontexte = array(
    // Accueil Prod Video : doit etre placée avant 'accueil' car la regexp match les deux

	/*
	 * @todo: pour avoir l'opportunité de comprendre quelque chose : remplacer les .+ par des [^\/]+
	 * il est difficile de savoir quelle clef est déterminé car la reconnaissance se fait en "cascade" et si une regexp matche à l'url,
	 * elle peut cacher une regexp matchant EXACTEMENT (et qui aurait donc du etre utilisée) mais placé en aval dans le tableau ci-dessous :
	 *
	 * Please keep the keys in order and en bloc with the most generic regex at the bottom of the block.
	 */

	// Others , Specific but not static
	"sansTG"					=> "^(?:\/[a-z]{2,2})?\/(" . $idSite . "|RD)\.php",
	"DemandeAbonnement" 		=> "^(?:\/[a-z]{2,2})?\/DemandeAbonnement\.html$",
    "DemandeDesabonnement" 		=> "^(?:\/[a-z]{2,2})?\/DemandeDesabonnement\.html$",
	"DemandeDossierPublication" => "^(?:\/[a-z]{2,2})?\/scripts\/DemandeDossierPublication\.php",
    "Demande" 					=> "^(?:\/[a-z]{2,2})?\/Demande\.php",
    "DemandeTypeVis" 			=> "^(?:\/[a-z]{2,2})?\/DemandeTypeVis\.php",
    "DemandeOkTel" 				=> "^(?:\/[a-z]{2,2})?\/DemandeOKTel\.php",
    "DemandeOk" 				=> "^(?:\/[a-z]{2,2})?\/DemandeOK\.php",
	"Captcha" 					=> "^(?:\/[a-z]{2,2})?\/scripts\/captcha\.php",
    "PresentingProducts" 		=> "^(?:\/[a-z]{2,2})?\/scripts\/ddp\.php",
    "sniffedFormPrefilling"		=> "^(?:\/[a-z]{2,2})?\/scripts\/announcerContactForm\.php",
	"CGV"						=> "^(?:\/[a-z]{2,2})?\/scripts\/cgv\.php",
	"CGVPDF"					=> "^(?:\/[a-z]{2,2})?\/pdf\/cgv\.php$",
	"CGVHTML"					=> "^(?:\/[a-z]{2,2})?\/pdf\/cgv\.html$", // source of pdf url for win server
    "test_google" 				=> "^(?:\/[a-z]{2,2})?\/google3d1ef418a2aee6bf.html",
    "sitemap" 					=> "^(?:\/[a-z]{2,2})?\/sitemap\.xml$",
	"sitemap_index" 			=> "^(?:\/[a-z]{2,2})?\/sitemap_([A-Za-z]{1,4})\/([A-Za-z]{1,4})\/(.+)\.xml$",
    "robots" 					=> "^(?:\/[a-z]{2,2})?\/robots\.txt",
    "localisation" 				=> "^(?:\/[a-z]{2,2})?\/Loc\.php",
    "ScamHelp"					=> "^(?:\/[a-z]{2,2})?\/scripts\/AvoidScamHelp\.php",
	"RequestRecap"				=> "^(?:\/[a-z]{2,2})?\/scripts\/requests_recap\.php",
    "ShowRequest"				=> "^(?:\/[a-z]{2,2})?\/scripts\/show_request\.php",
    "image" 					=> "^(?:\/[a-z]{2,2})?\/images_" . $idSite,
	"indexphp" 					=> "^(?:\/[a-z]{2,2})?\/scripts\/index\.php",
	"racine_di" 				=> "^(?:\/[a-z]{2,2})?\/www\.directindustry\.[a-zA-Z]+\/",
    "racine_ne" 				=> "^(?:\/[a-z]{2,2})?\/www\.nauticexpo\.[a-zA-Z]+\/",
    "racine_ae" 				=> "^(?:\/[a-z]{2,2})?\/www\.archiexpo\.[a-zA-Z]+\/",
	"getStatImg" 				=> "^(?:\/[a-z]{2,2})?\/scripts\/get_stat_img\.php",
	"page_error"				=> "^(?:\/[a-z]{2,2})?\/PageError.html$",
	"accueil"					=> "^(?:\/[a-z]{2,2})?\/((index|" . $idSite . ")\.php)?$",
    "cat_aucune"				=> "^(?:\/[a-z]{2,2})?\/cat\/(.+)[_-](Z|ZA)\.html$",
	"pagepart"					=> "\/theme\/([0-9]*)\.html$",

    //Url AJAX => Obsolètes depuis refonte front (Stand produit, TR, Onglet projet ... A long long time ago ... In a far far away galaxy)
    'ajaxConvert'						=> '^(?:\/[a-z]{2,2})?\/ajax\/ajaxConvert\.xml$',
    'ajaxListRecentlyAddedProducts'  	=> '^(?:\/[a-z]{2,2})?\/ajax\/ajaxListRecentlyAddedProducts\.xml$',
    'ajaxSubcategoriesListByCategoryAd'	=> '^(?:\/[a-z]{2,2})?\/ajax\/ajaxSubcategoriesListByCategoryAd\.xml$',
    'ajaxSearchEngine'  		        => '^(?:\/[a-z]{2,2})?\/ajax\/ajaxSearchEngine\.xml$',
    'ajaxCheckUrl' 		 		        => '^(?:\/[a-z]{2,2})?\/ajax\/ajaxCheckUrl\.xml$',
    'ajaxGetCountersValues' 		 	=> '^(?:\/[a-z]{2,2})?\/ajax\/ajaxGetCountersValues\.xml$',
    'ajaxLogVideoViewed'  		        => '^(?:\/[a-z]{2,2})?\/ajax\/ajaxLogVideoViewed\.xml$',
    'ajaxCaptchaCode'					=> '^(?:\/[a-z]{2,2})?\/ajax\/ajaxCaptchaCode\.xml$',
    'ajaxProductCarousel'				=> '^(?:\/[a-z]{2,2})?\/ajax\/ajaxProductCarousel\.xml$',
    'ajaxUpdateSponsor'					=> '^(?:\/[a-z]{2,2})?\/ajax\/ajaxUpdateSponsor\.xml$',
    'ajaxResultTabOtherProducts'        => '^(?:\/[a-z]{2,2})?\/ajax\/ajaxResultTabOtherProducts\.xml$',
	//Place Ajax url before default xml case
	'crossdomain'						=> '^(?:\/[a-z]{2,2})?\/crossdomain\.xml$',
	'xml' 						=> '^(?:\/[a-z]{2,2})?\/[^(restricted\/)](.+)\.xml$',

);

?>

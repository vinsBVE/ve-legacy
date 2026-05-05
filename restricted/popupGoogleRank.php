<!DOCTYPE html PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN" "http://www.w3.org/TR/html4/loose.dtd">
<html>
<head>
	<title><?php echo Application::getSiteLabel() ?> - Google rank</title>
	<meta content="text/html; charset=<?=PROJECT_CHARSET?>" http-equiv="Content-Type" />
</head>
<body>
<?php
include_once(Application::getPathBeginning() . '/restricted/restricted_auth.fun.php');

if(!isset($s) || !isset($w) || !has_right($s, $w)){
    echo 'vous n\'avez pas les droits pour accéder à cette page.<br />
      <button onclick="self.opener = self; self.close();">Fermer la fenêtre</button>';
}else{
    /**
     * Le code html de cette page n'est pas valide car il sert juste pour les
     * commerciaux quand ils envoient des mails aux clients.
     */
    require_once('/home/dirind/www/'.Application::getSiteName().'/restricted/FicheSocieteCommercial.class.php');
    $company = new FicheSocieteCommercial($s, $w);
    $KWRefList = $company->getKWRefListWithGoogleRank();

    echo '<div style="font: 10pt/normal Arial, Verdana, sans-serif;">
    <p style="font-size: 11pt;">'.Translate(1754).'</p';

    $lgToCountries = array(
    	'Fr' => Translate(488),
    	'En' => Translate(489),
    	'De' => Translate(490),
    	'Es' => Translate(491),
    	'It' => Translate(492));

    // sort languages to have the current language in first place.
    $langArray = array(0 => $l);
    foreach(ApplicationConst::$LangArray as $lang) {
    	if($lang != $l) {
    		$langArray[] = $lang;
    	}
    }

    foreach($langArray as $lang) {
    	$ext = ApplicationConst::$domainByLanguage[$lang];
    	$titre = '<br/><b>'.$lgToCountries[$lang].'</b><br/>';
    	$list = '';

            if (TRUE === is_array($KWRefList) && TRUE === isset($KWRefList[$lang])) {
                foreach($KWRefList[$lang] as $KWRef) {
    			if(!isset($IDForGoogleRank) || isset($IDForGoogleRank[$lang.'_'.$KWRef['ID']]) || isset($_GET["ALL"])) {
    				$pos = (int)$KWRef['pos'];
    				if(($pos > 0) && ($pos < 9)) {
    					$word = mb_strtolower(str_replace(' ', '+', $KWRef['Word']), PROJECT_CHARSET);
    					$arrLocalisation = array("fr"=>"FR","de"=>"DE","com"=>"US","es"=>"ES","it"=>"IT");
    					$url = 'http://www.google.'.$ext.'/search?q='.$word.'&hl='.strtolower($lang).'&gl='.$arrLocalisation[$ext].'&sa=N&pws=0&nfpr=1';
    					$list .= '['.$pos.'] '.$KWRef['Word'].' : <a href="'.$url.'">'.$url.'</a><br/>';
    				}
    			}
    		}
    	}
    	if (mb_strlen($list, PROJECT_CHARSET)) {
    		echo $titre . $list;
    	}
    }
    echo '</div>';
}
?>
</body>
</html>

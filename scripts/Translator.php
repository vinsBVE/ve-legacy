<?php
/**
 * @addtogroup function_communes
 * @section translate_iddico Affichage d'un IdDico
 * La fonction Translate retourne le texte d'un IdDico dans le langue demandée ou langue par défaut (cookie)
 * La fonction TranslateReplace un IdDico qui remplace %%nom_var%% par la valeur de la variable
 */
include_once Application::getPathBeginning() . '/scripts/load_balancer.php' ;

if (!function_exists('Translate')) {

    function Translate($ID, $lang = "") {
        // Si aucun ID on retourne uen chaine vide.
        if (TRUE === empty($ID)) {
            return '';
        }

        $lang = mb_substr(trim($lang), 0, 2, PROJECT_CHARSET);

        if (TRUE === empty($lang)) {
            $lang = Application::getLanguage();
        }

        if (FALSE === in_array($lang, ApplicationConst::$LangArray)) {
            $lang = "En";
        }

        $labelKey = 'legacy_dico_' . $ID;
        $labelManager = Application::getLabelManager();
        $label = $labelManager->translate($labelKey, $lang, Application::getSiteCommonId());

		if (TRUE === Application::isSetRequestParameter('IDDICO')) {
			if ('1' == Application::getRequestParameterValue('IDDICO')) {
                return '§' . $ID . '§ ' .  $label;
	        } else if ('2' == Application::getRequestParameterValue('IDDICO')) {
                return '<a style="font-weight: bold; color: #FF0000" href="http://www.directindustry.com/trad/trad_navig.php?choix=id&keyword=' . $ID . '" target="_blank">' . $ID . '</a>' . $label;
	        }
		}

        return $label;
    }

	function TranslateReplace($ID,$lang = "") {
		$x = Translate($ID,$lang);
		if(preg_match_all("/\%\%([^\%]*)\%\%/i",$x,$TabRegs,PREG_PATTERN_ORDER))
			foreach($TabRegs[1] as $from) {
				global $$from;
				$x = str_replace("%%$from%%",$$from,$x);
			}
		return $x;
	}
}

?>

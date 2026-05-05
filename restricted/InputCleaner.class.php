<?php
/**
 * Classe pour le nettoyage des données texte passées en POST qui contiennent 
 * des caractère unicode de ponctuation qui ont été mal transformé durant
 * le transit.
 * 
 * Les caractères incriminés se retrouvent transformés par une chaine commencant par
 * %u suivit de 4 caratères alphanumérique correspondants au code du caractère dans la
 * table unicode.
 * 
 * Peut être utilisé pour nettoyer tout autre sorte de texte ou les même symptomes
 * apparaissent.
 *
 */
class InputCleaner {

    /**
     * Table de correspondance des codes de caractères et de leurs remplacements
     * array (<code unicode> => <caractère(s) de remplacement>)
     *
     * @var array
     * @private
     */
    var $convertionMap = array(
    '0022' => '"',
    '0027' => "'",
    '0060' => "'",
    '00B4' => "'",
    '03B1' => '?',
    '03BC' => 'µ',
    '2013' => '- ',
    '2014' => '-',
    '2018' => "'",
    '2019' => "'",
    '201C' => '"',
    '201D' => '"',
    '2022' => '-',
    '2026' => '...',
    '20AC' => '',
    '2113' => 'l',
    '201E' => '"',
    '2122' => '',
    '2126' => 'Ohm',
    '03A9' => 'Ohm',
    '2264' => '?',
    '3001' => ', ',
    'F0D8' => '- ',
    'FF1A' => ': ',
    'FF02' => '"',
    'FF08' => '(',
    'FF09' => ')',
    '0153' => '',
    '03B2' => 'ß',
    '03C6' => 'phi',
    '2265' => '>=',
    );

    /**
     * Préfixe des codes dans le texte que l'on recoit pour la recherche des codes
     *
     * @var string
     * @private
     */
    var $codePrefix = '%u';

    /**
     * Taille en nombre de caractères des codes que l'on recherche. C'est le nombre de caractères
     * alphanumérique qu'on va rechercher derrière le préfixe
     * 
     * @var int
     */
    var $codeCharSize = 4;

    /**
     * Tous les paramètres sont optionels et prennent la valeur par défaut déclaré dans les propriétés si
     * ils sont null (ou qu'ils ne sont pas du bon type).
     *
     * @param string $codePrefix Prefixe pour la recherche des codes dans le texte
     * @param int $codeCharSize Taille en nombre de caractères des codes à rechercher
     * @param array $convertionMap Table de correspondance code => charactère pour le remplacement.
     * @return PostInputCleaner
     */
    function InputCleaner($codePrefix = null, $codeCharSize = null, $convertionMap = null) {
        $this->setCodePrefix($codePrefix);
        $this->setCodeCharSize($codeCharSize);
        $this->setConvertionMap($convertionMap);
    }

    /**
	 * Défini la table de correspondance pour le remplacement des caractères
	 * autre que celle par défaut définie dans cette classe. Ne définie la valeur
	 * que si le pamamètre est bien un array.
	 * 
	 * @param array $convertionMap La table array (<code a retrouver> => <caractère(s) de remplacement>)
	 * @public
	 */
    function setConvertionMap($convertionMap) {
        if (!is_null($convertionMap) AND is_array($convertionMap)) {
            $this->convertionMap = $convertionMap;
        }
    }

    /**
	 * Récupére de la table de correspondance pour le remplacement des caractères
	 * 
	 * @return array
	 * @public
	 */
    function getConvertionMap() {
        return $this->convertionMap;
    }

    /**
	 * Définie le prefixe de recherche des codes dans le texte si c'est bien un string non null
	 * et escape les caractère spéciaux qui pouraient être mal interprétés dans la regexp
	 *
	 * @param string $prefix
	 * @public
	 */
    function setCodePrefix($prefix) {
        if (!is_null($prefix) AND is_string($prefix)) {
            $this->codePrefix = addcslashes($prefix, '^$[]{}().');
        }
    }

    /**
	 * Récupère le préfixe de recherche des codes
	 * 
	 * @return string
	 * @public
	 */
    function getCodePrefix() {
        return $this->codePrefix;
    }

    /**
	 * Définie de le nombre de caractères des codes à rechercher si c'est bien un int non null
	 *
	 * @param int $size
	 * @public
	 */
    function setCodeCharSize($size) {
        if (!is_null($size) AND is_numeric($size) AND ((int) $size) != 0) {
            $this->codeCharSize = $size;
        }
    }

    /**
	 * Récupère le nombre de caractères des codes à rechercher
	 * 
	 * @return int
	 * @public
	 */
    function getCodeCharSize() {
        return $this->codeCharSize;
    }

    /**
	 * Retourne l'expression régulière permettant de chercher les codes à remplacer si le para
	 * 
	 * @return string L'expression régulière ([0{4})
	 * @private
	 */
    function getCodeSearhRegexp() {
        return '/' . $this->codePrefix . '([A-Z0-9]{' . $this->codeCharSize . '})/';
    }

    /**
     * Retourne un array contenant 2 arrays. Le premier contient les expressions régulière permettant
     * de retrouver les codes qui ont été extrait de l'analyse du texte. Le deuxième contient la subsitution.
     * Chaque array à le même index et les deux peuvent être utilisé dans une fonction preg_replace()
     *
     * @param array $foundCodes Codes qui ont été trouvés
     * @param mixed $replaceUnknownCodes FALSE ou caractère de remplacement pour les codes inconnus.
     * @return array ('search' => array(liste des regexp), 'replace' => array(liste des string de remplacement)
     * @private
     */
    function getReplacementMatrix($foundCodes, $replaceUnknownCodes) {
        $matrix = array();
        $matrix['search'] = array();
        $matrix['replace'] = array();

        if ($replaceUnknownCodes) {
            $fullConvertionMap = $this->getFullConvertionMap($foundCodes, $replaceUnknownCodes);
        }
        else {
            $fullConvertionMap = $this->convertionMap;
        }

        $searchExpressions = array_keys($fullConvertionMap);
        //array_walk($searchExpressions, array($this, 'transformCodeArrayToRegexps'));
        $replacementStrings = array_values($fullConvertionMap);
        foreach($searchExpressions as $k=>$v){
        	$searchExpressions[$k] = '/'.$this->codePrefix.$v.'/';
        }
        $matrix['search'] = $searchExpressions;
        $matrix['replace'] = $replacementStrings;

        return $matrix;
    }
    
    /**
     * Callback pour transformer les codes de caractère brut en expression régulière avec un array_walk
     *
     * @param string $arrayValue La valeur courante dans l'array
     * @param string $key La clef de l'array (pour compatibilité array_walk, pas utilisée)
     * @private
     */
    function transformCodeArrayToRegexps(&$arrayValue, $key) {
        $arrayValue = '/' . $this->codePrefix . $arrayValue . '/';
    }

    /**
     * Retourne un table de convertion complète en ajoutant des clefs pour les codes inconnu
     * avec une correspondance pour le string de remplacement par défaut
     *
     * @param array $foundCodes
     * @param string $defaultReplacmentString
     * @return array
     */
    function getFullConvertionMap($foundCodes, $defaultReplacmentString) {
        $knownCodes = array_keys($this->convertionMap);
        $unknownCodes = array_diff(array_values($foundCodes), $knownCodes);
        $currentMap = $this->convertionMap;
        foreach ($unknownCodes as $anUnknownCode) {
            $currentMap[$anUnknownCode] = $defaultReplacmentString;
        }
        return $currentMap;
    }


    /**
	 * Retourne le texte nettoyé en remplacant les caractère mal codés par leur remplacement.
	 * 
	 * Les codes qui ne sont pas reconnus sont laissé tels quels si $replaceUnknownCodes est FALSE. Sinon
	 * ils sont remplacé par le string donné.
	 *
	 * @param string $inputText Le texte à analyser et à nettoyer
	 * @param mixed $replaceUnknownCodes FALSE (défaut) ou caractère de remplacement
	 * @return string Le texte nettoyé
	 */
    function clean($inputText, $replaceUnknownCodes=false) {
        $matchedOccurences = array();
        if (preg_match_all($this->getCodeSearhRegexp(), $inputText, $matchedOccurences)) {
            $matchedCodes = array_unique($matchedOccurences[1]);
            $replacementMatrix = $this->getReplacementMatrix($matchedCodes, $replaceUnknownCodes);
            $inputText = preg_replace($replacementMatrix['search'], $replacementMatrix['replace'], $inputText);
        }

        return $inputText;
    }
}
?>

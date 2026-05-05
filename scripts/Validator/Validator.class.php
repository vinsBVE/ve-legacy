<?php
/**
 * @package Validator
 * @filesource Validator.class.php
 * @author Camille ATTIA
 * @since 21.10.2008
 * @see /scripts/Validator/Validator.class.js
 * @see /tests/unitaires/testValidator.php
 * @see /tests/unitaires/UnitTestValidator.class.php
 * @uses
 *
 *	Cette classe permet de vérifier/valider des données de type :
 *		-> Date
 *		-> Adresses E-Mails
 *		-> Adresses de sites Internet.
 *
 *	Elle utilise pour cela un jeu d'expressions régulières pour vérifier/valider
 *	ces données via les méthodes, respectivement :
 *		-> validateDate()
 *		-> validateEMail()
 *		-> validateWebSite()
 *	et retourne comme résultat le 'format' qu'elles valident ou 'vrai/faux' si un
 *	'format' particulier est spécifié pour être vérifier.
 *
 *	Pour une utilisation plus poussée, les méthodes, respectivement :
 *		-> addRegExp_Date()
 *		-> addRegExp_EMail()
 *		-> addRegExp_WebSite()
 *	permettent d'ajouter des expressions régulières 'sur mesure' pour valider des
 *	données ayant un 'format' bien particulier.
 *	Ces méthodes ont un paramètre 'overwriteIfExists' permettant d'ecraser les
 *	expressions régulières déjà présentes pour un 'format' donné afin de les
 *	remplacer par ses propres expressions régulières.
 *
 *	Pour compléter l'ajout d'expressions régulières, des méthodes, respectivement
 *		-> removeRegExp_Date()
 *		-> removeRegExp_EMail()
 *		-> removeRegExp_WebSite()
 *	permettent de supprimer les expressions régulières déjà présentes pour un
 *	'format' donné.
 *
 *	Pour exploiter les expressions régulières au sein de Javacript, une méthode
 *		->exportRegExp_toJS()
 *	se charge d'exporter les expressions régulières afin qu'elles puissent être
 *	récupérées par la classe Validator Javascript.
 */

class Validator {

	/**
	 * Expression régulière contenant le format des dates.
	 */
	private $regExp_Date;

	/**
	 * Expression régulière contenant le format d'une adresse E-Mail.
	 */
	private $regExp_EMail;

	/**
	 * Expression régulière contenant le format d'un chaîne de caractères vide.
	 */
	private $regExp_Empty;

	/**
	 * Expression régulière contenant le format d'une adresse de site Internet.
	 */
	private $regExp_WebSite;

	/**
	 * Construire une instance de cette classe.
	 *
	 * @param Validator $anotherValidator Une instance de cette classe pour recopie. (Optionnel)
	 * @return Validator Retourne une nouvelle instance de Validator.
	 */
	public function Validator(Validator $anotherValidator = null) {
		if ((is_object($anotherValidator)) && ($anotherValidator != null)) {
			$this->setRegExp_Date($anotherValidator->getRegExp_Date());
			$this->setRegExp_EMail($anotherValidator->getRegExp_EMail());
			$this->setRegExp_Empty($anotherValidator->getRegExp_Empty());
			$this->setRegExp_WebSite($anotherValidator->getRegExp_WebSite());
		} else {
			$this->setRegExp_Date(
				array(
					'JJMMAAAA'   => '/^(0?[0-9]|[12][0-9]|3[01])(0?[1-9]|1[0-2])(([19]|2[0-9])[0-9]{2})$/',
					'JJ MM AAAA' => '/^(0?[0-9]|[12][0-9]|3[01])(\ )(0?[1-9]|1[0-2])(\ )(([19]|2[0-9])[0-9]{2})$/',
					'JJ.MM.AAAA' => '/^(0?[0-9]|[12][0-9]|3[01])(\.)(0?[1-9]|1[0-2])(\.)(([19]|2[0-9])[0-9]{2})$/',
					'JJ/MM/AAAA' => '/^(0?[0-9]|[12][0-9]|3[01])(\/)(0?[1-9]|1[0-2])(\/)(([19]|2[0-9])[0-9]{2})$/',
					'JJ-MM-AAAA' => '/^(0?[0-9]|[12][0-9]|3[01])(\-)(0?[1-9]|1[0-2])(\-)(([19]|2[0-9])[0-9]{2})$/',
					'AAAAJJMM'   => '/^(([19]|2[0-9])[0-9]{2})(0?[0-9]|[12][0-9]|3[01])(0?[1-9]|1[0-2])$/',
					'AAAA JJ MM' => '/^(([19]|2[0-9])[0-9]{2})(\ )(0?[0-9]|[12][0-9]|3[01])(\ )(0?[1-9]|1[0-2])$/',
					'AAAA.JJ.MM' => '/^(([19]|2[0-9])[0-9]{2})(\.)(0?[0-9]|[12][0-9]|3[01])(\.)(0?[1-9]|1[0-2])$/',
					'AAAA/JJ/MM' => '/^(([19]|2[0-9])[0-9]{2})(\/)(0?[0-9]|[12][0-9]|3[01])(\/)(0?[1-9]|1[0-2])$/',
					'AAAA-JJ-MM' => '/^(([19]|2[0-9])[0-9]{2})(\-)(0?[0-9]|[12][0-9]|3[01])(\-)(0?[1-9]|1[0-2])$/',
				)
			);
			$this->setRegExp_EMail(
				array(
					'CONTACT_EMAIL' => '/^(([\w-.]+)?)(contact)(([\w-.]+)?)(@)([\w-.]+)(\.)([a-z\.]{2,6})$/',
					'DEFAULT_EMAIL' => '/^([\w-.]+)(@)([\w-.]+)(\.)([a-z.]{2,6})$/'
				)
			);
			$this->setRegExp_Empty('/^(\s)*$/');
			$this->setRegExp_WebSite(
				array(
					'HOME_PAGE'    => 	'/^(http[s]?:\/\/)?([0-9]{1,3}([0-9]{1,3}){3}|[a-z][\w.-]*)(:[0-9]+)?'. // debut generique d'url http(s)
										'(\/(index\.[a-z]{2,4})?)?'. // spécifique aux pages index
										'$/i',
					'ANOTHER_PAGE' =>	'/^(http[s]?:\/\/)?([0-9]{1,3}([0-9]{1,3}){3}|[a-z][\w.-]*)(:[0-9]+)?'.
										'\/.*'. // on prend tout
										'$/i',
					'HTTP_REQ'	   => 	'/^(http[s]?:\/\/)([0-9]{1,3}([0-9]{1,3}){3}|[a-z][\w.-]*)(:[0-9]+)?'. // Http a exigé
										'\/?.*'.
										'$/i',
				)
			);
			$this->exportRegExp_toJS();
			$this->exportScript_toJS();
		} // if
	}

	/**
	 * Retourne l'expression régulière permettant de vérifier/valider des dates.
	 *
	 * @return array $regExp_Date
	 */
	public final function getRegExp_Date() {
		return ($this->regExp_Date);
	}

	/**
	 * Retourne l'expression régulière permettant de vérifier/valider des adresses E-Mails.
	 *
	 * @return array $regExp_EMail
	 */
	public final function getRegExp_EMail() {
		return ($this->regExp_EMail);
	}

	/**
	 * Retourne l'expression régulière permettant de vérifier/valider des chaînes de caractères vides.
	 *
	 * @return string $regExp_Empty
	 */
	public final function getRegExp_Empty() {
		return ($this->regExp_Empty);
	}

	/**
	 * Retourne l'expression régulière permettant de vérifier/valider des adresses de sites Internet.
	 *
	 * @return array $regExp_Website
	 */
	public final function getRegExp_WebSite() {
		return ($this->regExp_WebSite);
	}

	/**
	 * Initialiser l'expression régulière permettant de vérifier/valider des dates.
	 *
	 * @param array $newRegExp_Date Tableau d'expressions régulières.
	 * @return void
	 */
	public final function setRegExp_Date($newRegExp_Date) {
		if (is_array($newRegExp_Date)) {
			$this->regExp_Date = $newRegExp_Date;
		} // if
	}

	/**
	 * Initialiser l'expression régulière permettant de vérifier/valider des adresses E-Mails.
	 *
	 * @param array $newRegExp_EMail Tableau d'expressions régulières.
	 * @return void
	 */
	public final function setRegExp_EMail($newRegExp_EMail) {
		if (is_array($newRegExp_EMail)) {
			$this->regExp_EMail = $newRegExp_EMail;
		} // if
	}

	/**
	 * Initialiser l'expression régulière permettant de vérifier/valider des chaînes de caractères vides.
	 *
	 * @param string $newRegExp_Empty Expression régulière d'une chaîne de carcatères vide.
	 * @return void
	 */
	private final function setRegExp_Empty($newRegExp_Empty) {
		if ((is_string($newRegExp_Empty)) && ($newRegExp_Empty != '')) {
			$this->regExp_Empty = $newRegExp_Empty;
		} // if
	}

	/**
	 * Initialiser l'expression régulière permettant de vérifier/valider des adresses de sites Internet.
	 *
	 * @param array $newRegExp_WebSite Tableau d'expressions régulières.
	 * @return void
	 */
	public final function setRegExp_WebSite($newRegExp_WebSite) {
		if (is_array($newRegExp_WebSite)) {
			$this->regExp_WebSite = $newRegExp_WebSite;
		} // if
	}

	/**
	 * Ajouter une expression régulière permettant de vérifier/valider des dates.
	 *
	 * @param string $newFormat_Date Format de date
	 * @param string $newRegExp_Date Expression régulière
	 * @param boolean $overwriteIfExists Ecraser (Oui | Non) si existe déjà. (Optionnel)
	 * @return boolean Retourne true en cas de succès ou false sinon.
	 */
	public final function addRegExp_Date($newFormat_Date, $newRegExp_Date, $overwriteIfExists = false) {
		if ((is_string($newFormat_Date)) && ($newFormat_Date != '') && (is_string($newRegExp_Date)) && ($newRegExp_Date != '')) {
			if (array_key_exists($newFormat_Date, $this->regExp_Date)) {
				if ((is_bool($overwriteIfExists)) && ($overwriteIfExists)) {
					$regExpDate[$newFormat_Date] = $newRegExp_Date;
					return (true);
				} // if
			} else {
				$this->regExp_Date[$newFormat_Date] = $newRegExp_Date;
				return (true);
			} // if
		} // if
		return (false);
	}

	/**
	 * Ajouter une expression régulière permettant de vérifier/valider des adresses E-Mail.
	 *
	 * @param string $newFormat_E-Mail Format d'adresse E-Mail
	 * @param string $newRegExp_Date Expression régulière
	 * @param boolean $overwriteIfExists Ecraser (Oui | Non) si existe déjà. (Optionnel)
	 * @return boolean Retourne true en cas de succès ou false sinon.
	 */
	public final function addRegExp_EMail($newFormat_EMail, $newRegExp_EMail, $overwriteIfExists = false) {
		if ((is_string($newFormat_EMail)) && ($newFormat_EMail != '') && (is_string($newRegExp_EMail)) && ($newRegExp_EMail != '')) {
			if (array_key_exists($newFormat_EMail, $this->regExp_EMail)) {
				if ((is_bool($overwriteIfExists)) && ($overwriteIfExists)) {
					$this->regExp_EMail[$newFormat_EMail] = $newRegExp_EMail;
					return (true);
				} // if
			} else {
				$this->regExp_EMail[$newFormat_EMail] = $newRegExp_EMail;
				return (true);
			} // if
		} // if
		return (false);
	}

	/**
	 * Ajouter une expression régulière permettant de vérifier/valider des adresses de sites Internet.
	 *
	 * @param string $newFormat_WebSite Format d'adresse de site Internet
	 * @param string $newRegExp_WebSite Expression régulière
	 * @param boolean $overwriteIfExists Ecraser (Oui | Non) si existe déjà. (Optionnel)
	 * @return boolean Retourne true en cas de succès ou false sinon.
	 */
	public final function addRegExp_WebSite($newFormat_WebSite, $newRegExp_WebSite, $overwriteIfExists = false) {
		if ((is_string($newFormat_WebSite)) && ($newFormat_WebSite != '') && (is_string($newRegExp_WebSite)) && ($newRegExp_WebSite != '')) {
			if (array_key_exists($newFormat_WebSite, $this->regExp_WebSite)) {
				if ((is_bool($overwriteIfExists)) && ($overwriteIfExists)) {
					$this->regExp_WebSite[$newFormat_WebSite] = $newRegExp_WebSite;
					return (true);
				} // if
			} else {
				$this->regExp_WebSite[$newFormat_WebSite] = $newRegExp_WebSite;
				return (true);
			} // if
		} // if
		return (false);
	}

 	/**
	 * Exporter les expressions règulières de l'objet pour une utilisation dans
	 * la classe Validator Javascript
	 *
	 * @return void
	 */
	public final function exportRegExp_toJS() {
		Application::getPage()->getCSM()->registerHeadVar('GlobalValidator_RegExp_Date', $this->getRegExp_Date(), false);
		Application::getPage()->getCSM()->registerHeadVar('GlobalValidator_RegExp_EMail', $this->getRegExp_EMail(), false);
		Application::getPage()->getCSM()->registerHeadVar('GlobalValidator_RegExp_Empty', $this->getRegExp_Empty(), false);
		Application::getPage()->getCSM()->registerHeadVar('GlobalValidator_RegExp_WebSite', $this->getRegExp_WebSite(), false);
	}

 	/**
	 * Exporter le script Validator.class.js
	 *
	 * @return void
	 */
	public final function exportScript_toJS(){
		Application::getPage()->getCSM()->registerScriptFile('/scripts/Validator/Validator.class.js');
	}

	/**
	 * Enlever une expression régulière permettant de vérifier/valider des dates.
	 *
	 * @param string $oldFormat_Date Format de date
	 * @return boolean Retourne true en cas de succès ou false sinon.
	 */
	public final function removeRegExp_Date($oldFormat_Date) {
		if ((is_string($oldFormat_Date)) && ($oldFormat_Date != '')) {
			if (array_key_exists($oldFormat_Date, $this->regExp_Date)) {
				unset ($this->regExp_Date[$oldFormat_Date]);
				return (true);
			} else {
				return (true);
			} // if
		} // if
		return (false);
	}

	/**
	 * Enlever une expression régulière permettant de vérifier/valider des adresses E-Mails.
	 *
	 * @param string $oldFormat_EMail Format d'adresse E-Mail
	 * @return boolean Retourne true en cas de succès ou false sinon.
	 */
	public final function removeRegExp_EMail($oldFormat_EMail) {
		if ((is_string($oldFormat_EMail)) && ($oldFormat_EMail != '')) {
			if (array_key_exists($oldFormat_EMail, $this->regExp_EMail)) {
				unset ($this->regExp_EMail[$oldFormat_EMail]);
				return (true);
			} else {
				return (true);
			} // if
		} // if
		return (false);
	}

	/**
	 * Enlever une expression régulière permettant de vérifier/valider des adresses de sites Internet.
	 *
	 * @param string $oldFormat_WebSite Format d'adresse de sites Internet.
	 * @return boolean Retourne true en cas de succès ou false sinon.
	 */
	public final function removeRegExp_WebSite($oldFormat_WebSite) {
		if ((is_string($oldFormat_WebSite)) && ($oldFormat_WebSite != '')) {
			if (array_key_exists($oldFormat_WebSite, $this->regExp_WebSite)) {
				unset ($this->regExp_WebSite[$oldFormat_WebSite]);
				return (true);
			} else {
				return (true);
			} // if
		} // if
		return (false);
	}

	/**
	 * Convertir l'objet sous forme de chaîne de caractères.
	 *
	 * @return string Retourne une représentation de l'objet sous forme de var_dump.
	 */
	public final function toString() {
		//DO NOT WORK...
		return(var_dump($this));
	}

	/**
	 * Vérifier/valider une Date.
	 *
	 * @param string $dateToValidate Date à valider
	 * @param string $formatToValidate Format auxquel elle doit répondre. (Optionnel)
	 * @return bool   Si $formatToValidate est spécifié, retourne true en cas de succès ou false sinon.
	 *         string Sinon retourne le $format en cas de succès ou false sinon.
	 */
	public final function validateDate($dateToValidate, $formatToValidate = '') {
		if (is_string($dateToValidate)) {
			if ((is_string($formatToValidate)) && ($formatToValidate != '')) {
				if (array_key_exists($formatToValidate, $this->getRegExp_Date())) {
					$regExpDate = $this->getRegExp_Date();
					if (preg_match($regExpDate[$formatToValidate], $dateToValidate)) {
						return (true);
					} // if
				} // if
			} else {
				foreach ($this->getRegExp_Date() as $formatDate => $regExpDate) {
					if (preg_match($regExpDate, $dateToValidate)) {
						return ($formatDate);
					} // if
				} // foreach
			} // if
		} // if
		return (false);
	}

	/**
	 * Vérifier/valider une adresse E-Mail
	 *
	 * @param string $eMailToValidate Adresse E-Mail à valider.
	 * @param string $formatToValidate  Format auxquel elle doit répondre. (Optionnel)
	 * @return bool   Si $formatToValidate est spécifié, retourne true en cas de succès ou false sinon.
	 *         string Sinon retourne le $format en cas de succès ou false sinon.
	 */
	public final function validateEMail($eMailToValidate, $formatToValidate = '') {
		if (is_string($eMailToValidate)) {
			if ((is_string($formatToValidate)) && ($formatToValidate != '')) {
				if (array_key_exists($formatToValidate, $this->getRegExp_EMail())) {
					$regExpEMail = $this->getRegExp_EMail();
					if (preg_match($regExpEMail[$formatToValidate], $eMailToValidate)) {
						return (true);
					} // if
				} // if
			} else {
				foreach ($this->getRegExp_EMail() as $formatEMail => $regExpEMail) {
					if (preg_match($regExpEMail, $eMailToValidate)) {
						return ($formatEMail);
					} // if
				} // foreach
			} // if
		} // if
		return (false);
	}

	/**
	 * Vérifier/valider une adresse de site Internet
	 *
	 * @param string $webSiteToValidate Adresse de site Internet à valider.
	 * @param string $formatToValidate  Format auxquel elle doit répondre. (Optionnel)
	 * @return bool   Si $formatToValidate est spécifié, retourne true en cas de succès ou false sinon.
	 *         string Sinon retourne le $format en cas de succès ou false sinon.
	 */
	public final function validateWebSite($webSiteToValidate, $formatToValidate = '') {
		if (is_string($webSiteToValidate)) {
			if ((is_string($formatToValidate)) && ($formatToValidate != '')) {
				if (array_key_exists($formatToValidate, $this->getRegExp_WebSite())) {
					$regExpWebSite = $this->getRegExp_WebSite();
					if (preg_match($regExpWebSite[$formatToValidate], $webSiteToValidate)) {
						return (true);
					} // if
				} // if
			} else {
				foreach ($this->getRegExp_WebSite() as $formatWebSite => $regExpWebSite) {
					if (preg_match($regExpWebSite, $webSiteToValidate)) {
						return ($formatWebSite);
					} // if
				} // foreach
			} // if
		} // if
		return (false);
	}


	/**
	 * Fonction de test d'entier, le but premier est de l'utiliser pour vérifier les données issues de la base
	 */
	public static function isInteger($var){
		$return = false;
		//Premier test "basique" si on a un vrai int
		if(is_int($var)){
			$return = true;
		}
		//Suivi d'un preg_match
		elseif(preg_match("/^(?:\-)?[0-9]+$/", $var)){
			$return = true;
		}
		return $return;
	}

	/**
	 * Fonction de test d'un ID de BDD
	 */
	public static function isValidID($ID){
		//Si on a bien affaire a un entier positif > 0
		return (self::isInteger($ID) and ($ID>0));
	}

	/**
	 * Method: isValidAbsolutePath
	 * Description: verifies if the path is an absolute path.  it then checks if it is
	 * 				an authorized path
	 *
	 * @params int $path value to be checked
	 *
	 * @return $return returns true if the value is valid
	 */
	public static function isValidAbsolutePath($path){
		$return = false;
		if(preg_match("/^((http|https):\/\/[a-z0-9]+([\-\.]{1}[a-z0-9]+)*\.[a-z]{2,6}(:[0-9]{1,5})?)?(\/.*)?$/ix",$path) == 1){
			if(preg_match("/^\/home\/dirind\/www\/(.*)$/ix",$path) == 1 || preg_match("/^\/tmp\/(.*)$/ix",$path) == 1 ){
				$return = true;
			}
		}
		return $return;
	}

    /**
     * Method: isValidLanguage
     * Description: verifies if the string is a valid language.  it checks if the string
     * 				is found in one of the languages stored in the global variable
     * 				$tab_langues
     *
     * @params int $language value to be checked
     *
     * @return $return returns true if the value is valid
     */
    public static function isValidLanguage($language){
        //Exception for the cache files without a language associated (ex: stats)
        if ($language=='None') {
            $return = TRUE;
        } elseif(is_string($language) && strlen($language) == 2) {
            $strLanguage = ucfirst(strtolower($language));

            // On retourne TRUE si la langue à valider est une langue traditionnelle ou étendue.
            $return = (TRUE === in_array($strLanguage, Application::getAllLanguage()) ||
                       TRUE === LanguageEnum::isExtended($strLanguage));
        } else {
            $return = FALSE;
        }
        return $return;
    }

	/**
	 * @param string $word
	 * @return bool
	 */
	public static function isIndexableWord($word){
		$isIndexableWord = true;
		$excludedWordsToIndex = array(
			'/^[0-9]$/',		//on indexe pas les mots qui ne sont composé que d'un seul chiffre
			'/^[^0-9a-zA-Z]*$/'	//on indexe pas les mots qui ne contienne que des caractères à la con
		);
		$word = trim($word);
		//On n'indexe pas les mot de 1 caractère
		if(mb_strlen($word, PROJECT_CHARSET) > 1){
			foreach($excludedWordsToIndex as $regex){
				if(preg_match($regex, $word)){
					$isIndexableWord = false;
					break;
				}
			}
		}
		else{
			$isIndexableWord = false;
		}
		return $isIndexableWord;
	}

}
?>

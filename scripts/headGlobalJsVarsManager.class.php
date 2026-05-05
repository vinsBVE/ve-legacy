<?php
if (!class_exists('headGlobalJsVarsManager')) {
	
	/**
	 * Constante qu'on ajoute en préfixe à toute les variables globales déclarées
	 */
	define('HeadGlobalJsVarPrefix', 'HeadGlobalJsVar_');
	
	/**
	 * Constantes pour la gestion de l'output direct et l'embed html
	 * 
	 * @todo Passer en constante de classe (quand passage à php5)
	 */
	define('HeadGlobalJsVars_HTMLEMBED', true);
	define('HeadGlobalJsVars_NOHTMLEMBED', false);
	define('HeadGlobalJsVars_DIRECTOUTPUT', true);
	define('HeadGlobalJsVars_RETURNVALUE', false);
	
	/**
	 * Classe pour la gestion des variables javascript globales
	 *
	 */
	class headGlobalJsVarsManager {
		
		/**
		 * Prefixe utilisé pour nommer toute les variables javascript globales.
		 * 
		 * Utilise par défaut une constante définie en dehors de la classe
		 * @todo Transformer en constante de classe (quand passage à php 5)
		 * @ var string
		 */
		var $varPrefix = HeadGlobalJsVarPrefix;
		
		/**
		 * Tableau contenant les variables à déclarer.
		 * Il s'agit d'un tableau indexé
		 * 'nomDeLaVariable' => array (type, valeur)
		 * Type est égal à 'numeric' ou 'text' et permet de définir si la valeur
		 * sera incluse dans des quotes ou non
		 *
		 * @ var array
		 */
		var $globalVars = array();
		
		/**
		 * Défini si la sortie doit inclure la déclaration de variable
		 * dans des tags &lt;script&gt; ou non.
		 *
		 * @ var boolean
		 */
		var $htmlEmbeded = HeadGlobalJsVars_NOHTMLEMBED;
		
		/**
		 * Défini la valeur du flag script tag
		 *
		 * @param boolean $flag
		 */
		function setHtmlEmbeded ($flag = true) {
			$this->htmlEmbeded = $flag;
		}
		
		/**
		 * Retourne la valeur du flag headGlobalJsVarsManager::htmlEmbeded
		 *
		 * @return boolean
		 */
		function isHtmlEmbeded () {
			return $this->htmlEmbeded;
		}
		
		/**
		 * Constructeur du gestionnaire de variables javascript globales.
		 *
		 * @return headGlobalJsVarsManager
		 */
		function headGlobalJsVarsManager ($htmlEmbeded = false) {
			$this->setHtmlEmbeded($htmlEmbeded);
		}
		
		/**
		 * Ajoute une variable javascript globale de type texte
		 *
		 * @param string $name Nom de la variable
		 * @param mixed $value Valeur ou tableau des valeurs
		 */
		function addTextVar ($name, $value) {
			$this->addVar('text', $name, $value);
		}
		
		/**
		 * Ajoute une variable javascript globale de type numérique
		 *
		 * @param string $name Nom de la variable
		 * @param mixed $value Valeur (integer ou float ou tableau d'integer ou float)
		 */
		function addNumericVar ($name, $value) {
			$this->addVar('numeric', $name, $value);
		}
		
		
		/**
		 * Ajoute une variable globale au tableau headGlobalJsVarsManager::globalVars
		 *
		 * @param string $type Le type de variable ('text', 'numeric')
		 * @param string $name Le nom de la variable
		 * @param mixed $value La valeur (ou un tableau de valeurs)
		 * @access private
		 */
		function addVar ($type, $name, $value) {
			$this->globalVars[$name] = array('type' => $type, 'value' => $value);
		}
		
		/**
		 * Ajoute une tabulation en tête de valeur. Utilisé par
		 * array_walk dans headGlobalJsVarsManager::render()
		 * 
		 * @param string $textLine La valeur ou il faut ajouter le tab.
		 * @param string $arrayKey La valeur de la clé du tableau (pas utilisé)
		 * @access private
		 */
		function addTab (&$textLine, $arrayKey) {
			$textLine = "\t" . $textLine;
		}
		
		/**
		 * Ajoute des apostrophes (single quotes) autour d'une valeur
		 * 
		 * @param mixed $value La valeur qu'il faut entourer de single quotes
		 * @access private
		 */
		function addSingleQuotes (&$arrayValue, $arrayKey) {
			$arrayValue = '\'' . $arrayValue . '\'';
		}
		
		/**
		 * Ajoute des espaces autour de la valeur
		 * 
		 * @param La valeur ou il faut ajouter des espaces
		 * @access public
		 */
		function addSpaces (&$arrayValue, $arrayKey) {
			$arrayValue = ' ' . $arrayValue . ' ';
		}
		
		/**
	 	* retourne toute les variables javascript globale qui pourront être utilisée dans les
	 	* différents javascript ensuite (pour pouvoir faire appel à du
	 	* javascript "pur" et s'affranchir du passage par TraitementGlobal).
	 	* 
	 	* @param boolean $directOutput Doit on envoyer directement l'output ou retourner la valeur du texte
	 	* 
	 	* @return string Les définitions de variables si $directOutput est FALSE
	 	*/
		function render ($directOutput = true) {
			$output = array();
			
			// On transforme chaque variable en une ligne d'ouput
			// => var Prefixe_nomVariable = valeur;
			foreach ($this->globalVars as $name => $varInfo) {
				$value = $varInfo['value'];
				// Si le type n'est pas numérique en rajoute des single quotes
				if ($varInfo['type'] != 'numeric') {
					if (is_array($value)) {
						array_walk($value, array($this, 'addSingleQuotes'));
					} else {
						$this->addSingleQuotes($value, null);
					}
				}
				// Construction de la ligne de déclaration de la variable
				if (is_array($value)) {
					$value = 'Array (' . join(', ', $value) . ')';
				}
				$output[] = 'var ' . $this->varPrefix . $name . ' = ' . $value . ';';
			}
			
			// Si on a demandé l'inclusion dans les tags scripts on les rajoute
			// et on met une tabulation devant chaque ligne pour une belle indentation
			if ($this->isHtmlEmbeded()) {
				array_walk($output, array($this, 'addTab'));
				$output = array_merge(array('<script type="text/javascript">'), $output, array('</script>'));
			}
			
			// On joint toute les valeur du tableau output par un saut de ligne
			$output = join("\n", $output);
			
			// Output direct ou retour de valeur selon le cas.
			if ($directOutput) {
				echo $output;
			} else {
				return $output;
			}
		}
	}
}
?>

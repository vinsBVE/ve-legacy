<?php
/**
 * Classe pour l'affichage d'une section de résultat dans les interfaces
 * de détection des liens cassés.
 *
 */
class BrokenLinksSection {

    /**
     * Titre de la section
     *
     * @var string
     * @private
     */
    var $title;

    /**
     * Noms des champs à afficher pour cette section
     *
     * @var array
     * @private
     */
    var $fieldNames;

    /**
     * Contenu des champs pour chaque ligne. Un tableau de tableau
     * avec la valeur pour chaque champ à afficher.
     *
     * @var array
     * @private
     */
    var $data;

    /**
     * Niveau d'indentation de départ pour le code html pour le rendering
     *
     * @var int
     * @private
     */
    var $baseIndentLevel = 2;

    /**
     * Niveau d'indentation courrant du code
     *
     * @var int;
     * @private
     */
    var $currentIndentLevel;

    /**
     * Valeur de l'indentation en nombre d'espaces
     *
     * @var int
     */
    var $indentSize = 4;

    /**
     * Nom du formulaire contenant le tableau global de résultat.
     * Pas de formulaire ajouté si null.
     *
     * @var array
     */
    var $globalFormName;

    /**
     * Bouton(s) d'action pour le formulaire global
     *
     * @var array ('titre du bouton' => 'action du bouton')
     */
    var $globalActionButtons;

    /**
     * Liens de controle du formulaire global
     *
     * @var array ('texte du lien' => 'action on click')
     */
    var $globalActionLinks;

    /**
     * Tableau contenant toutes les zone d'aides
     * @var array ('ID' => 'object helpzone')
     */
    var $tabHelpZones;

    /**
     * Constructeur de la classe
     *
     * @param $test_tab_lien_home Tableau contenant chacune des Helpzones
     * @param string $title Titre de la section
     * @param array $fieldNames Liste des noms des champs à afficher
     * @param array $data Lignes de data à afficher
     * @return BrokenLinksSection
     * @public
     */
    function BrokenLinksSection($title, $fieldNames, $data, $test_tab_lien_home=null) {
        $this->title = $title;
        $this->fieldNames = $fieldNames;
        $this->data = $data;
        $this->tabHelpZones = $test_tab_lien_home;
    }

    /**
	 * Renseigne le nom du formulaire global entourant le tableau de résultats
	 *
	 * @param string $name
	 */
    function setGlobalFormName($name) {
        $this->globalFormName = $name;
    }

    /**
	 * Données pour les boutons de controle du formulaire global
	 * array ('Texte du bouton' => 'Action onclick')
	 *
	 * @param array $buttonsData
	 */
    function setGlobalActionButtons($buttonsData) {
        $this->globalActionButtons = $buttonsData;
    }

    /**
	 * Données pour les liens de controle du formulaire global
	 * array ('Texte du lien' => 'Action onclick'
	 *
	 * @param array $linksData
	 */
    function setGlobalActionLinks($linksData) {
        $this->globalActionLinks = $linksData;
    }

    /**
	 * Retourne l'html formaté pour le titre de la section
	 *
	 * @return string
	 * @private
	 */
    function getFormatedTitle() {
        $title = '<h2>' . $this->title . '</h2>';
        return $this->indentCode($title);
    }

    /**
	 * Retourne la table html formatée avec le data à l'intérieur
	 *
	 * @return string Le code html de la table
	 */
    function getFormatedTable() {
        $content = '';
        $content .= $this->getTableHead();
        $content .= $this->getTableContent();
        $content .= $this->getTableFoot();
        return $content;
    }

    /**
     * Retourne l'ouverture du tableau de résultat, précédé de l'ouverture du
     * formulaire global s'il y a lieu, avec la première ligne contenant
     * le nom des colonnes
     *
     */
    function getTableHead() {
        $content = '';

        $content .= $this->getFormOpen();
        $content .= $this->indentCode('<table class="brokenLinksResult">');

        $this->indentUp();

        $content .= $this->getHeaderRow();

        return $content;
    }

    /**
     * Retourne le contenu du tableau de résultat (ie une ligne pour chaque résultat)
     *
     * @return string
     */
    function getTableContent() {
        $content = '';
        $i=0;
        foreach ($this->data as $rowData) {
            if( TRUE === isset($rowData['cells']) ){
                $content .= $this->getTableRow($rowData, $i);
                $i++;
            } else {
                $content .= $this->getTableRowSociety($rowData);
            }
        }
        return $content;
    }

    /**
	 * Retourne la ligne d'ouverture du formulaire global s'il y a lieu
	 *
	 */
    function getFormOpen() {
        $content = '';
        if (!is_null($this->globalFormName)) {
            $formOpening = '<form name="' . $this->globalFormName . '">';
            $content .= $this->indentCode($formOpening);
            $this->indentUp();
        }
        return $content;
    }

    /**
	 * Retourne la ligne du tableau avec les titres des colones
	 *
	 * @return string
	 */
    function getHeaderRow() {
        $content = $this->indentCode('<tr class="titleRow">');

        $this->indentUp();

        foreach ($this->fieldNames as $name) {
            $content .= $this->indentCode('<th>' . $name . '</th>');
        }

        $this->indentDown();

        $content .= $this->indentCode('</tr>');

        return $content;
    }

    /**
	 * Retourne le pied du tableau de résultat avec éventuellement
	 * un ligne supplémentaire pour les controle du formulaire global
	 * et la fermeture du formulaire global s'il y a lieu.
	 *
	 * @return string
	 */
    function getTableFoot() {
        $content = '';
        $content .= $this->getFormControlRow();
        $this->indentDown();
        $content .= $this->indentCode('</table>');
        $content .= $this->getFormClose();
        return $content;
    }

    /**
	 * Retourne une ligne de tableau avec les élément de controle
	 * du formulaire global s'il y a lieu
	 *
	 * @return string Le code html (ou un string vide)
	 */
    function getFormControlRow() {
        $buttonCellSpan = count($this->fieldNames) - 2;
        $content = '';
        if (!is_null($this->globalFormName)) {
            $content .= $this->indentCode('<tr class="globalControl">');
            $this->indentUp();

            $content .= $this->indentCode('<td>&nbsp;</td>');

            $content .= $this->indentCode('<td class="buttonCell" colspan="' . $buttonCellSpan . '">');
            $content .= $this->getActionButtons();
            $content .= $this->indentCode('</td>');

            $content .= $this->indentCode('<td>');
            $content .= $this->getActionLinks();
            $content .= $this->indentCode('</td>');

            $this->indentDown();
            $content .= $this->indentCode('</tr>');
        }
        return $content;
    }

    /**
     * Retourne le cote html pour les bouton d'action du formulaire global pour la section
     *
     * @return string
     */
    function getActionButtons() {
        $content = '';

        $this->indentUp();
        foreach ($this->globalActionButtons as $text => $action) {
            $button = '<input type="button" value="' . $text . '" onclick="' . $action . '" />';
            $content .= $this->indentCode($button);
        }
        $this->indentDown();

        return $content;
    }

    /**
     * Retourne les liens de controle du formulaire global pour la section
     *
     * @return string
     */
    function getActionLinks() {
        $content = '';

        $this->indentUp();
        foreach ($this->globalActionLinks as $text => $action) {
            $aLink = '<a href="javascript:' . $action . '">' . $text . '</a>';
            $controlLinks[] = $this->indentCode($aLink);
        }
        $content .= join($controlLinks, $this->indentCode('<br />'));
        $this->indentDown();

        return $content;
    }

    /**
	 * Retourne le tag de cloture du formulaire global s'il y a lieu
	 *
	 * @return string
	 */
    function getFormClose() {
        $content = '';
        if (!is_null($this->globalFormName)) {
            $this->indentDown();
            $content .= $this->indentCode('</form>');
        }
        return $content;
    }

    /**
     * Retourne un ligne complète séparant les sociétés pour le tableau de résultat
     *
     * @param array $rowData Les données pour la ligne
     * @param $indice_ligne numéro ligne affiché
     */
    function getTableRowSociety ($rowData) {
        $content = '';
        $content .= $this->indentCode('</tr>');

        $cellList = $rowData['society'];
        unset($rowData['society']);

        $openingTag = '<tr';
        foreach ($rowData as $optionName => $optionValue) {
            $openingTag .= ' ' . $optionName . '="' . $optionValue . '"';
        }
        $openingTag .= '>';
        $content .= $this->indentCode($openingTag);

        $this->indentUp();

        if (is_array($cellList)) {
            foreach ($cellList as $cell) {
                $content .= $this->getTableCell($cell, -1);
            }
        }

        $this->indentDown();

        $content .= $this->indentCode('</tr>');

        return $content;
    }

    /**
     * Retourne un ligne complète de data pour le tableau de résultat
     *
     * @param array $rowData Les données pour la ligne
     * @param $indice_ligne numéro ligne affiché
     */
    function getTableRow ($rowData, $indice_ligne) {
        $content = '';

        // On extrait les cellules de ce qu'on a recu et
        // on traite les reste comme des options pour le tag
        $cells = $rowData['cells'];
        unset($rowData['cells']);

        $openingTag = '<tr';
        foreach ($rowData as $optionName => $optionValue) {
            $openingTag .= ' ' . $optionName . '="' . $optionValue . '"';
        }
        $openingTag .= '>';
        $content .= $this->indentCode($openingTag);

        $this->indentUp();

        $i=0;
        if (is_array($cells)) {
	        foreach ($cells as $cellData) {
	            // on affiche les Helpzones pour la 1ere ligne uniquement
	        	if ($indice_ligne==0)
	        		 $content .= $this->getTableCell($cellData, $i);
	        	else $content .= $this->getTableCell($cellData, -1);
	            $i++;
	        }
        }

        $this->indentDown();

        $content .= $this->indentCode('</tr>');

        return $content;
    }

    /**
     * Retourne une cellule d'une ligne de tableau de résultat
     *
     * @param array $cellData Les données pour la cellule
     * @param $indice indice du tableau -1: on affiche pas le Helpzone >-1: on affiche le Helpzone
     */
    function getTableCell($cellData, $indice) {
        $content = '';

        // On récupère le contenu et on traite le reste
        // comme des option pour le tag d'ouverture
        $cellContent = $cellData['content'];
        unset($cellData['content']);

        $openingTag = '<td';
        foreach ($cellData as $optionName => $optionValue) {
            $openingTag .= ' ' . $optionName . '="' . $optionValue . '"';
        }
        $openingTag .= '>';

        $content .= $this->indentCode($openingTag);
        $this->indentUp();
		if (($this->tabHelpZones!=null) && ($indice!=-1) && isset($this->tabHelpZones[$indice])){
			$content .= '<div '.$this->tabHelpZones[$indice]->inTheBalise().' >';
		}
        $content .= $this->indentCode($cellContent);
		if (($this->tabHelpZones!=null) && ($indice!=-1)&& isset($this->tabHelpZones[$indice])){
			$content .= $this->tabHelpZones[$indice]->ferme();
		}
        $this->indentDown();
        $content .= $this->indentCode('</td>');

        return $content;
    }

    /**
     * Retourne l'indentation courante pour formater le code
     *
     * @return string Le nombre d'espaces correspondant à l'indentation courrante
     */
    function getIndent() {
        $realIndent = $this->currentIndentLevel * $this->indentSize;
        return str_repeat(' ', $realIndent);
    }

    /**
     * Ajoute un cran d'indentation pour l'ouput
     *
     */
    function indentUp() {
        $this->currentIndentLevel++;
    }

    /**
     * Diminu d'un cran d'indentation pour l'output
     *
     */
    function indentDown() {
        $this->currentIndentLevel--;
    }

    /**
     * Retourne la ligne de code indenté correctement en fonction de l'indentation courrante
     * avec un retour chariot à la fin
     *
     * @param string $code La ligne de code à indenter (sans le retour chariot)
     * @return string La ligne de code identée.
     */
    function indentCode($code) {
        return $this->getIndent() . $code . "\n";
    }

    /**
	 * Retourne le code html correspondant à la section à afficher ou l'envoi
	 * directement en output $directOutput si $direct est TRUE
	 *
	 * @param boolean $directOutput Envoi direct en output (ou retour de la valeur si false)
	 * @return string Le code html (ou rien si $directOutput est TRUE)
	 */
    function render($directOutput = false) {
        $content = '';
        $this->currentIndentLevel = $this->baseIndentLevel;

        $content .= $this->getFormatedTitle();
        $content .= $this->getFormatedTable();

        if ($directOutput) {
            echo $content;
            return;
        }
        else {
            return $content;
        }
    }
}
?>

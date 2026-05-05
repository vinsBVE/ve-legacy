<?php
require_once(Application::getPathBeginning().'/scripts/View/AbstractView.class.php');

abstract class AbstractViewUnit extends AbstractView {
	/**
	 * @var string
	 */
	protected $name;
	/**
	 * @var array
	 */
	protected $subCats;
	/**
	 * @var string
	 */
	protected $imgurl;

	protected function getElementData(){
	}

// #Couper à 150 les IDP textes dans les tableaux de résultat
	protected function cutIDPText($IDP/*text to cut*/, $linkMore = false /* Link to full text page*/,$txtLengthMax = 150, $displayMoreLink = true, $cut_before_max_length = false) {

		if (mb_strlen($IDP, PROJECT_CHARSET) >= $txtLengthMax) {
			$tabPD = explode(" ",$IDP);
			$IDP = "";
			$i = 0;
			while (mb_strlen($IDP, PROJECT_CHARSET) < $txtLengthMax) {
			    /* Si on a choisi l'option "cut_befor_max_length", alors on empêche la dernière concat.
			     * Si le texte est encore plus court que la taille max, mais que l'ajout du prochain mot
			     * l'en ferait dépasser, alors on arrête.
			     */
			    if($cut_before_max_length && mb_strlen($IDP . $tabPD[$i] . " ...", PROJECT_CHARSET) > $txtLengthMax)
			        break;
				$IDP .= $tabPD[$i] . " ";
				$i++;
			}
			if (mb_strlen($IDP, PROJECT_CHARSET) > 0) {
			    $IDP .= '...';
			}
			if($linkMore && $displayMoreLink) {
				$IDP .= ' <a rel="'.LibUrl::getJsUrl($linkMore).'">'.Translate(1919).'</a> ';
			}
		}
		return $IDP;
	}
}
?>

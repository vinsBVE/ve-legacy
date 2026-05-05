<?php
require_once(Application::getPathBeginning().'/scripts/Page/AbstractPageXml.class.php');

class PageXmlAjaxSubcategoriesListByCategoryAd extends AbstractPageXml {

	public function init() {
		$categoryId = Application::getRequestParameterValue('categoryId', 0);
		$varName = 'form_ad_subcat_options';
		$this->getCSM()->registerHeadVarRow($varName, '0', '');
		if ($categoryId) {
			$sql = '
					SELECT
							SousCat.ID AS id,
							SousCat.SubCat'.Application::getLanguage().'Sing AS title,
							SousCat.ParametresProduit as param,
							SousCat.LongueurMin as lengthMin,
							SousCat.LongueurMax as lengthMax
					FROM
							SousCat
							INNER JOIN LienCatSousCat ON LienCatSousCat.RefSousCat = SousCat.ID
					WHERE
							LienCatSousCat.RefCat = \''.$categoryId.'\'
					ORDER BY
							Ordre';
			$res = mysql_load_balanced_query($sql);
			$i = 0;
			while($rows = mysql_fetch_assoc($res)){
				$this->getCSM()->registerHeadVarRow($varName, $i, array(
																'id'=>(int)$rows['id'], 
																'title'=>$rows['title'], 
																'param'=>$rows['param'],
																'lengthmin'=>$rows['lengthMin'],
																'lengthmax'=>$rows['lengthMax'],
																'preview'=>"https://".make_url_site(Application::getLanguage(),"img")."/images_".Application::getSiteId()."/cat/".$rows['id'].".jpg"
																		));
				$i++;
			}
		}
	}
}
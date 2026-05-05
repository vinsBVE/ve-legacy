<?php
BackOffice::includeBFile('BClass/BClass.class.php');
include_once(Application::getPathBeginning().'/restricted/Items/SubCategory/ItemSubCategory.class.php');
include_once(Application::getPathBeginning().'/restricted/Items/SubCategory/ItemSubCategoryCollection.class.php');
/**
 * BClassSubCategory
 */
class BClassSubCategory extends BClass{
	public $countKWinSubcat = false;
	public $countKWRefBySousCatGen = false;
	public $columnSeparator=false;

	public function __construct($ID,$columnSeparator=false){
		$this->columnSeparator=$columnSeparator;
		parent::__construct(array('itSubCategory'=>$ID));
	}

	public function getSubCatID(){
        if (TRUE === $this->itSubCategory instanceof ItemSubCategory) {
            $SubCategoryId = $this->itSubCategory->getSubCategoryId();
        }else{
            $SubCategoryId = NULL;
        }
		return $SubCategoryId;
	}

	public function getSubCatName($language){
		return $this->itSubCategory->getSubCatName($language);
	}

	public function getImage(){
		$filename = $this->itSubCategory->getSubCategoryId().'.jpg';
		$directory = '../images_'.Application::getSiteId().'/cat/'.$filename;
		if( file_exists($directory) ){
			return $filename;
		}else
			return false;
	}

	public function getCatsOfSubCat($language) {
		$cats 			= array();
        $subCatID = $this->getSubCatID();
        if (NULL === $subCatID) {
            return $cats;
        }

		$sql_cat = "SELECT
					   Cat.ID, Cat".$language."
					FROM
					   LienCatSousCat,Cat
					WHERE
					   LienCatSousCat.RefCat = Cat.ID
					   AND LienCatSousCat.RefSousCat=".$subCatID;
		$res_cat = AbstractItem::query($sql_cat);
		while($rows_cat = mysql_fetch_array($res_cat))
		{
			$cats[$rows_cat["ID"]] = $rows_cat["Cat".$language];
		}

		return $cats;
	}

	public function getKWRefCountBySousCatGen($langue_interface) {
		if($this->countKWRefBySousCatGen===false){
			$sql_nb_ref_gen = "SELECT
							Count(DISTINCT KWRef.ID) as ref_gen_count
						FROM
							KWRef,
							Cat,
							SousCat
						WHERE
							Cat.ID=KWRef.CatGenerique AND
							SousCat.ID=KWRef.SousCatGenerique AND
							KWRef.SousCatGenerique=".$this->getSubCatID()." AND
							".$langue_interface."Sing IS NOT NULL AND
							".$langue_interface."Sing!=-1 AND
							".$langue_interface."Sing!=-2";
			$res_nbrefgen 	= AbstractItem::query($sql_nb_ref_gen);
			$rows_nbRefGen 	= mysql_fetch_assoc($res_nbrefgen);
			$this->countKWRefBySousCatGen = $rows_nbRefGen['ref_gen_count'];
		}
		return $this->countKWRefBySousCatGen;
	}

    public function hasKwRefIdBySubCatId(){
        $query = 'SELECT k.ID as KwRefId From SousCat sc
                    INNER JOIN KWRef k on k.EnSing = sc.SubCatEnSing
                    WHERE sc.ID = ' . $this->getSubCatID().'
                    AND k.SousCatGenerique = 0
                    AND k.CatGenerique = ""
                    LIMIT 1;';
         $res = AbstractItem::query($query);
         $arrKwRefId = mysql_fetch_array($res);
         if (TRUE === is_array($arrKwRefId) && array_key_exists(0, $arrKwRefId)) {
             return TRUE;
         }
         return FALSE;

    }

	public function getAssoTech(){
		$sql='SELECT
              	Cat.AssoTech
              FROM
               	SousCat,
                LienCatSousCat,
             	Cat
               WHERE
               	Cat.ID = LienCatSousCat.RefCat
               	AND SousCat.ID = LienCatSousCat.RefSousCat
             	 AND SousCat.ID = '.$this->getSubCatID();
         $res = AbstractItem::query($sql);
         $ssCat = mysql_fetch_array($res);
         return $ssCat['AssoTech'];
	}

	public function getDescription(){
		return $this->itSubCategory->getDescription();
	}

	public function getColumnSeparator(){
		return $this->columnSeparator;
	}
}
?>
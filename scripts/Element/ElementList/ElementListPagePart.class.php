<?php

require_once(Application::getPathBeginning()."/scripts/CatSousCat.fun.php");
require_once(Application::getPathBeginning().'/scripts/Element/ElementList/AbstractElementList.class.php');
require_once(Application::getPathBeginning().'/scripts/SQLFunc.inc.php');
require_once(Application::getPathBeginning()."/scripts/KWRef.fun.php");

class ElementListPagePart extends AbstractElementList {

	/**
	 *
	 * @var string
	 */
	protected $_pagePart;
	public $Title;
	public $SubTitle;
	public $Description;

	public function __construct($pagePart, $language) {
		$this->ID = $pagePart;
		$this->_pagePart = $pagePart;
		$this->_language = $language;
		parent::__construct();
	}

	public function initElementFromBDD() {
		$this->ListeIDSubCatLinked = '';
        if(empty($this->args)){

            Application::getNoteDebug()->Comment('ElementListPagePart::initElementFromBDD() init classique par BDD');
            $query = "
            			SELECT
            					*
            			FROM
            					`LiensUtiles-".mb_strtoupper(Application::getSiteId(), PROJECT_CHARSET)."-donnees`.PagePartenaire
            			WHERE
            					IdPart='".$this->ID."'";

            $res = mysql_force_balanced_query( $query, "SQLSite", Application::getSiteId(), "SQLREAD" );

        	if( $res && $row = mysql_fetch_array($res) ){
            	$this->Title = $row['Titre'.$this->_language];
	            $this->SubTitle = $row['SousTitre'.$this->_language];
	            $this->Url = $row['Url'];

	            if(!empty($row['NbProdMax'])){
	                $this->NbProdMax = $row['NbProdMax'];
	            }

	            if(!empty($row['NbSousCatMax'])){
	                $this->NbSousCatMax = $row['NbSousCatMax'];
	            }

	            $ListeKeyword = $row['Keyword'.$this->_language];
	            if(strcmp($ListeKeyword, '-') === 0){
	            	$ListeKeyword = '';
	            }

	            $this->ListeKeyword = $ListeKeyword;
	            $this->ListeIDKWRef = $row['KWRefID'];
	            $this->ListeIDSubCat = $row['SubCatID'];
	            $this->Description = $row['DescriptifPart'.$this->_language];
            }
        }
        else{
        	Application::getNoteDebug()->Comment('ElementListPagePart::initElementFromBDD() init par les params fournit au constructeur (pas d\'accès BDD)');
            Application::getNoteDebug()->DeplieTab($this->args, 'Constructeur ElementListPagePart $ar_args : ');
            foreach($this->args AS $k=>$val){
                if(isset($this->$k)){
                    $this->$k = $val;
                }
            }
        }

        $query =  getKWRefSelectByProdLang($this->_language);
        $kwref_sing = getSelectField('KWRef.'.$this->_language.'Sing',$this->_language, 0);
        if( !empty($this->ListeKeyword) ){
        	$query .= '
    			WHERE 1 ';
            $tabKeyword = explode("|",$this->ListeKeyword);
            $cond = 'AND (';
            foreach ($tabKeyword as $kw){
                if( !empty($kw) ){
                    $tabMotKeyword=explode(" ",trim($kw));
                   	$cond .= $kwref_sing." LIKE '%".$kw." %' OR ".$kwref_sing." LIKE '% ".$kw."%' OR ".$kwref_sing." = '".$kw."' OR ";
                }
            }
            $cond = mb_substr($cond, 0, -3, PROJECT_CHARSET);
            if(!empty($this->ListeIDKWRef)){
               $cond .= " OR KWRef.ID in(".$this->ListeIDKWRef.")";
            }
            $query .= $cond.")";
        }
        else {
        	$query .= ' WHERE KWRef.ID IN ('.$this->ListeIDKWRef.') ';
        }
        $query .= " AND (
        					(
	        						KWRef.".$this->_language."Sing IS NOT NULL
									AND KWRef.".$this->_language."Sing <> '-'
									AND KWRef.".$this->_language."Sing <> ''
									AND KWRef.".$this->_language."Sing <> ' '
							)
							OR (
									KWRef.".$this->_language."Pl IS NOT NULL
									AND KWRef.".$this->_language."Pl <> '-'
									AND KWRef.".$this->_language."Pl <> ''
									AND KWRef.".$this->_language."Pl <> ' '
								)
					)
					AND KWRef.NivRef".$this->_language."!='1'
			GROUP BY
					KWRef.ID
            ORDER BY
            		nb DESC,
					".$this->_language."Sing,
					".$this->_language."Pl
			LIMIT
					0,".$this->NbProdMax;

        Application::getNoteDebug()->Comment("Requete de selection des keyword de ce partenaire : ".$query);
        $res = mysql_load_balanced_query($query);
        if($res){
        	$listeIDKWRef = array();
            while($row = mysql_fetch_assoc($res)){
                $idKWRef = $row['IDKWRef'];
                $row['Pl'] = $row[$this->_language.'Pl'];
                $row['Sing'] = $row[$this->_language.'Sing'];
				$this->_dataList[$idKWRef] = $row;
				$listeIDKWRef[] = $idKWRef;
			}
        }
        else {
        	echo '<pre>'.mysql_errno().' : '.mysql_error().'</pre>';
        }

		if(!empty($listeIDKWRef)){
			$queryLinkedSubCat = "  SELECT
                                        ScenarioSubCat.subCatId,
                                        count(1) as nb
                                    FROM
                                        ScenarioKwRef
                                    INNER JOIN ScenarioSubCat
                                        ON ScenarioSubCat.scenarioId = ScenarioKwRef.scenarioId
		                            WHERE
		                            		ScenarioKwRef.kwRefId IN (" . implode(',', $listeIDKWRef) . ")
                                    GROUP BY
                                        ScenarioSubCat.subCatId
                                    ORDER BY
                                        nb DESC;";
	        $resLinkedSubCat = mysql_load_balanced_query($queryLinkedSubCat);
	        if($resLinkedSubCat){
	            while($rowLinkedSubCat = mysql_fetch_assoc($resLinkedSubCat)){
	                $this->ListeIDSubCatLinked .= $rowLinkedSubCat['RefSousCat'].",";
				}
				$this->ListeIDSubCatLinked = mb_substr($this->ListeIDSubCatLinked, 0, -1, PROJECT_CHARSET);
			}
		}
	}

	public function getCachingReturnValue(){
		return '[OK]';
	}

}
?>

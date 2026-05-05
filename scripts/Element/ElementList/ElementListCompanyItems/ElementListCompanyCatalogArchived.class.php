<?php
require_once(__DIR__ . "/../../../traitement_global/Application.class.php");
include_once(Application::getPathBeginning().'/scripts/Element/ElementList/ElementListCompanyItems/AbstractElementListCompanyItems.class.php');

class ElementListCompanyCatalogArchived extends AbstractElementListCompanyItems {
	
	public function InitElementFromBDD(){

		$sql = '
			SELECT 
				p.ID			AS _id,
				p.Title			AS _title,
				p.IDRegroup		AS _idRegroup,
				p.Langue		AS _pdfLanguage,
				p.DateCreation	AS _date,
				p.IDSociete		AS _companyId,
				s.Nom			AS _companyName,
				p.Pages			AS _pages,
				p.PageCouv		AS _pageCover
			FROM 
				PDF p 
				INNER JOIN Societe s ON p.IDSociete = s.ID 
			WHERE 
                p.archived = ' . $this->_archived . '
                AND
				p.IDSociete = "' . $this->_companyId . '"
				AND (
					p.Langue = "' . $this->_language . '" 
					OR (
						p.Langue = "En"
						AND p.IDRegroup NOT IN (SELECT IDRegroup  FROM  PDF p  WHERE p.IDSociete = "'.$this->_companyId.'" AND p.Langue = "'.$this->_language.'")
					)
				)
				AND (
					p.PDFStatus = "OK"
					OR (
						p.Recompilation_globale = "1"
						AND	p.PDFStatus != "Error"
					)
				)
			GROUP BY 
				p.IDRegroup
			ORDER BY
				p.DateCreation DESC,
				(	CASE	WHEN _pdfLanguage = "'.$this->_language.'" THEN 0
							WHEN _pdfLanguage = "En" THEN 1
					END
				);
		';

		$res = mysql_load_balanced_query($sql);
		$valide = true && $res;
		$this->ResValide = $valide;
		
		if(is_resource($res)){
			while($lig = mysql_fetch_assoc($res)){
				$this->_dataList[$lig['_id']] = $lig;
			}
		}
	}
}
?>

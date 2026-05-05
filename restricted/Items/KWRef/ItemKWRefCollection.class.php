<?php
include_once(Application::getPathBeginning().'/restricted/Items/Abstract/AbstractItemCollection.class.php');
include_once(Application::getPathBeginning().'/restricted/Items/KWRef/ItemKWRef.class.php');
class ItemKWRefCollection extends AbstractItemCollection {

	public static function getKWRefIDList($companyID) {
		return $this->getIDsFromQuery('
				SELECT DISTINCT
					KWRef.ID
				FROM
					KWRef
				INNER JOIN ScenarioKwRef
                    ON ScenarioKwRef.kwRefId = KWRef.ID
                INNER JOIN
                    DefinitionLight ON ScenarioKwRef.scenarioId = DefinitionLight.scenarioId
                INNER JOIN
                    Produit ON Produit.scenarioId = DefinitionLight.scenarioId
				LEFT JOIN common.KwrefPosition
					ON common.KwrefPosition.kwrefId = KWRef.ID
				INNER JOIN common.Site cs
					ON common.KwrefPosition.siteId = cs.id
				WHERE
					Produit.RefSociete = '.$companyID.'
					AND Produit.VisibleEnLigne != 0
					AND ScenarioKwRef.kwRefId != 0
					AND cs.name = \''. Application::getSiteId().'\'
			UNION ALL
				SELECT
					KWRef.ID
				FROM
					KWRef
                INNER JOIN ScenarioKwRef
                    ON ScenarioKwRef.kwRefId = KWRef.ID
                INNER JOIN ModifProduitStand
                    ON ModifProduitStand.scenarioId = ScenarioKwRef.scenarioId
				LEFT JOIN common.KwrefPosition
					ON common.KwrefPosition.kwrefId = KWRef.ID
				INNER JOIN common.Site cs
					ON common.KwrefPosition.siteId = cs.id
				WHERE
					ModifProduitStand.RefSociete = '.$companyID.'
					AND ScenarioKwRef.kwRefId != 0
					AND cs.name = \''. Application::getSiteId().'\'
		');
	}

}
?>
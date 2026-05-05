<?php

/*
 *
 * This script is related to the outsourcers content interface. The main function getOutsourcersContentInterfaceFromWhereSQL
 * is called both by that interface and by a cron task which is automatically associating outsourcers to societies.
 */




/*
 * SQL code of conditions on societies' content to be inserted in a request's where
 * @param $whereToBuyAndContact bool Determines whether conditions on 'where to buy' and 'contact' links are to be inserted
 * @return string SQL where clause code
 */
function mainContentFilters($whereToBuyAndContact=true) {
	$contentFilters = "
		(
			PDF.ID IS NULL
			AND ( a.ServiceImpossiblePDF IS NULL OR a.ServiceImpossiblePDF  < ( NOW()- INTERVAL 1 YEAR ) )
		)
		OR
		(
			( a.NbDeIDP < ( .95 * ocd.ProductsNumberIncludingModifs + .00 ) OR a.NbDeIDP = '' OR a.NbDeIDP IS NULL )
			AND ( a.ServiceImpossibleIDPLien IS NULL OR a.ServiceImpossibleIDPLien  < ( NOW()- INTERVAL 1 YEAR ) )
		)
		OR
		(
			( a.NbDeIDPTxt < ( .95 * ocd.ProductsNumberIncludingModifs + .00 ) OR a.NbDeIDPTxt = '' OR a.NbDeIDPTxt IS NULL )
			AND ( a.ServiceImpossibleIDPTexte IS NULL OR a.ServiceImpossibleIDPTexte  < ( NOW()- INTERVAL 1 YEAR ) )
		)
		OR
		(
			( a.NbDeVideo = 0 OR a.NbDeVideo = '' OR a.NbDeVideo IS NULL )
			AND ( a.ServiceImpossibleVideo IS NULL OR a.ServiceImpossibleVideo  < ( NOW()- INTERVAL 1 YEAR ) )
		)
/*		OR
		(
			( a.NbGrandePhoto < .5 * ocd.ProductsNumberIncludingModifs )
			AND ( a.ServiceImpossibleGima IS NULL OR a.ServiceImpossibleGima  < ( NOW()- INTERVAL 1 YEAR ) )
		)

*/
	";

	return($contentFilters);
}

function getOutsourcersContentInterfaceFromWhereSQL_Crea() {

}

/*
 * Provides with the SQL code of FROM and WHERE clauses of the request aimed at obtaining the work to be allocated to outsourcers
 * @return string SQL code of FROM and WHERE clauses
 */
function getOutsourcersContentInterfaceFromWhereSQL($negateWhereClause = false) {
	global $SITE_LABEL,$SITE_ID;

$fromWhere = "";
if($negateWhereClause){
	$fromWhere .= " NOT ";
}

$fromWhere .= "(
				( /* Creas work type */
					a.StatuTech = 'A outsourcer'
				)
			   )";

//Virtual Expo want a special MAJ work flow for 2010, until it is back to normal these condition stay here
//ALTER TABLE `Annonceurs` ADD `MAJ2010` TINYINT NOT NULL DEFAULT '0' COMMENT 'Tempo field, to be removed when all 2010 MAJs have been done, when all values are set to 1'
$keepRegularMAJForLater = "
			( /* MAJ work type */
				StatuCom != 'Abonné'
				AND a.PublicationWeb = '-1'
				AND
				(
					(
						a.SocPrioritaire='P'
						AND DerniereMAJContenu < '".date("Y-m-d",strtotime("now -12 month"))."'
					)
					OR
					(
						a.SocPrioritaire='N'
						AND DerniereMAJContenu < '".date("Y-m-d",strtotime("now -24 month"))."'
					)";
if($SITE_ID!="di" && "me" != $SITE_ID) {
	$keepRegularMAJForLater .= "
					OR
					(
						a.SocPrioritaire='V'
						AND DerniereMAJContenu < '".date("Y-m-d",strtotime("now -9 month"))."'
					)";
}
$keepRegularMAJForLater .= "
				)
				AND
				(
					(
						IFNULL(
							(
								SELECT MSS.DateDerniereModif
									FROM ".$SITE_ID.".ModifSocieteStand MSS
									WHERE a.RefFiche = MSS.ID
								UNION
									SELECT MPS.DateDerniereModif
									FROM ".$SITE_ID.".ModifProduitStand MPS
									WHERE a.RefFiche = MPS.RefSociete AND MPS.scenarioId IS NULL
								ORDER BY DateDerniereModif DESC
								LIMIT 0,1
							),
							NOW()
						)
						>= s.DateClient
					) OR (
						".mainContentFilters(true)."
					)
				)
			)
";

return($fromWhere);

}

?>

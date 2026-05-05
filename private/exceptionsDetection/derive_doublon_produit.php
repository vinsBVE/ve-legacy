<?php
/**
 * @addtotheme detection_derives detection des derives
 * @section 19_doublon_produit 19 plusieurs fois le meme produit dans une fiche (avec meme marque)
 * - fichier : derive_doublon_produit.php
 */
include_once(Application::getPathBeginning()."/private/exceptionsDetection/derive.fun.php");
BackOffice::includeBFile('BClass/Modifiable/BClassCompany.class.php');
$tout_ok = true;
$ID = 19;
$countError = 0;

$requete_derive = "
					SELECT
						Produit.RefSociete AS _companyId,
						Produit.ID AS _productId,
						Produit.Marque AS _productModel,
						Produit.Longueur AS _productLength,
						DefinitionLight.id AS _defLight,
						DefinitionLight.content AS _defLightContent
					FROM
						`Produit`
                    LEFT JOIN DefinitionLight
                        ON DefinitionLight.scenarioId = Produit.scenarioId
					INNER JOIN `Societe`
                        ON Societe.ID = Produit.RefSociete
					WHERE
						Produit.VisibleEnLigne != '0'
						AND DefinitionLight.id IS NOT NULL
						AND Societe.StatutCom > 0
                        AND DefinitionLight.language = '" . Application::getLanguage() . "'
                        AND DefinitionLight.numberType = 'S'
					ORDER BY
						Produit.RefSociete, DefinitionLight.id
					";
$res = mysql_load_balanced_query ( $requete_derive ) or die(mysql_error());
$countError = mysql_num_rows($res);

$companyList = array();
$defLightContentList = array();
$duplicateProductList = array();
$totalDuplicateProducts = 0;
while(list($companyId, $productId, $model, $length, $defLightId, $defLightContent) = mysql_fetch_array($res)){
	$defLightContentList[$productId] = $defLightContent;
	if(!array_key_exists($companyId, $companyList)){
		$companyList[$companyId] = array();
	}
	$mainCriteria = $defLightId.' '.$model.' '.$length;
	$index = array_search($mainCriteria, $companyList[$companyId]);
	if($index === false){
		$companyList[$companyId][$productId] = $mainCriteria;
	}
	else{
		if(!isset($duplicateProductList[$companyId])){
			$duplicateProductList[$companyId] = array();
		}
		if(!in_array($index, $duplicateProductList[$companyId])){
			$duplicateProductList[$companyId][] = (int)$index;
			$totalDuplicateProducts++;
		}
		$duplicateProductList[$companyId][] = (int)$productId;
		$totalDuplicateProducts++;
	}
}

unset($companyList);
foreach($duplicateProductList as $companyId => $productList){
	$html .= '
	<tr>
		<td name="IdSoCiEtE">'.$companyId.'</td>
		<td>'.$defLightContentList[$productList[0]].'</td>
		<td>'.join('<br/>',$productList).'</td>
		<td><input type="button" onclick="go_to_soc('.$companyId.',\'on\');" value="GO"></td>
	</tr>';
}

$totalResult = count($duplicateProductList);
unset($defLightContentList);
unset($duplicateProductList);

if (! $id_kw) {
	if ($totalDuplicateProducts > 0) {
		if ($interface) {
?>
<script type="text/javascript" src="/scripts/win_utils.js"></script>
<script type="text/javascript" src="/restricted/XmlHttpGen.js"></script>
<script type="text/vbscript" src="/restricted/vbs/virtualexpo.vbs.php"></script>
<?php
			include(Application::getPathBeginning()."/private/exceptionsDetection/detecter_derives.fun.js.php");
			include(Application::getPathBeginning()."/private/exceptionsDetection/detecter_derives.js.php");
?>
<script type="text/javascript">
<?php
			include(Application::getPathBeginning()."/private/exceptionsDetection/detecter_derives.fun.js");
			include(Application::getPathBeginning()."/private/exceptionsDetection/detecter_derives.util.js");
?>
</script>
<?php
		}
		$tout_ok = false;
		echo('
<span style="font-weight:bold;">'.$totalResult.' Results</span><br/>
<table id="tab_result_'.$ID.'" class="sortable" cellspacing="1" cellpadding="3">
	<thead>
	<tr>
		<th class="sortcol" onclick="SortableTable.sort($(\'tab_result_'.$ID.'\'),1);return false;">ID Societe</th>
		<th class="sortcol" onclick="SortableTable.sort($(\'tab_result_'.$ID.'\'),2);return false;">Fr + En + Es + De + It + Marque</th>
		<th class="sortcol" onclick="SortableTable.sort($(\'tab_result_'.$ID.'\'),3);return false;">IDsProduit</th>
		<th class="nosort">'.$totalDuplicateProducts.' prod</th>
	</tr>
	</thead>
	<tbody>
	'.$html.'
	</tbody>
</table>');
	}
	if ($tout_ok) {
        $countError = 0;
		echo('
<table cellspacing="1" cellpadding="3">
	<tr>
		<th colspan=7>Tout est OK</th>
	</tr>
</table>');
	}
	include(Application::getPathBeginning()."/private/exceptionsDetection/derives_footer.inc.php");
}
else if ($totalDuplicateProducts > 0) {
	echo "1";
}
?>
<?php

if(!$orderedField){
	$orderedField = "ID";
}
if(!$order){
	$order = "DESC";
}
if(!$limit){
	$limit = 0;
}
$nbByPage = 20;
?>
<html>
<head>
<title>Interface visiteur</title>
<style>
input{font-size:10px;font-family:arial,helvetica,sans-serif}
select{font-size:10px;font-family:arial,helvetica,sans-serif}
a.pages{
	text-decoration:none;
}
a.pages:hover{
	text-decoration:underline overline;
}
</style>
<script language="Javascript">
function submitAll(){
	for(i = 0 ; i < document.forms.length ; i++)
		document.forms[i].submit();
}

function resetForm(){
	init(document.formu.Exclu, true);
	init(document.formu.MailingAllow, true);
	init(document.formu.lang, true);
	init(document.formu.ppays, false);
	init(document.formu.sservice, false);
	init(document.formu.ffonction, false);
	init(document.formu.nnbsalaries, false);
	init(document.formu.ssecteur, false);
	oColl = document.formu.elements.tags("input");
	for(i=0 ; i < oColl.length ; i++)
		oColl[i].value='';
}
function init(oSelect, bLast){
	var i = 0;
	if(bLast)
		i = oSelect.options.length - 1;
	oSelect.selectedIndex = i;
}

function orderIt(ordered){
	document.formu.orderedField.value = ordered;
	document.formu.order.value = <?echo ($order == "ASC")?"'DESC'":"'ASC'";?>;
	document.formu.submit();
}

function redirectScript(sParam, ID, o){
	var go;
	var width = '500';
	var height = '580';
	switch(sParam){
		case 'requests_recap' :	go = '/scripts/requests_recap.php?bypass_idv='+ID;
								width = 800;
								height = 600;
								break;
		default : 			break;
	}
	window.open(go, '', 'left=5, top=10, toolbars=0, resizable=1, scrollbars=1, width='+width+', height='+height);
	o.selectedIndex=0;
	o.blur();
}
function del_visiteur(vis_id){
	alert('ATTENTION, cela va supprimer définitivement ce visiteur (' + vis_id + ')');
	window.open('visiteur_del.php?ID='+vis_id,'traitement','left=5, top=10, toolbars=0, resizable=0, scrollbars=0, width=300, height=200');
	window.document.location.reload();
}
</script>
</head>
<body  bgcolor="<?= $SITE_BGCOLOR ?>" marginwidth="0" marginheight="0" leftmargin="0" topmargin="0">
<br/>
<table border="0" width="720" cellspacing="0" cellpadding="2">
	<tr>
		<td align="center" height="40" colspan="1">&nbsp;<input type="button" onClick="resetForm();document.formu.submit()" value="Tout afficher"></td>
    	<td align="left" height="40" colspan="4">&nbsp;<input type="button" onClick="document.formu.submit()" value="Filtrer"></td>
	</tr>
	<tr>
		<td align="center"><div id=prev></div></td>
		<td align="center"><div id="nbresult"></div></td>
		<td align="center" height="40"><div>
<?php
echo('
			<center><font color="#FFFFFF"<b>ordonné par '.$orderedField.(($order == "ASC")?' croissant':' décroissant').'</b></font></center>');
?>
		</div></td>
		<td align="center"><div id="result"></div></td>
		<td align="center"><div id=next></div></td>
	</tr>
</table>
<input type="button" value="Tout valider" onClick="submitAll()">
<table border="0" width="720" cellspacing="0" cellpadding="2" style='font-size:10px;font-family:arial,helvetica,sans-serif'>
	<tr style='color:#FFFFFF' bgcolor="<?= $SITE_FGCOLOR ?>">
		<td></td>
		<td><a href="javascript:orderIt('ID')">ID</a></td>
		<td><a href="javascript:orderIt('isBlacklisted')">Exclu</a></td>
		<td></td>
		<td><a href="javascript:orderIt('DateDemande')">Date</a></td>
		<td><a href="javascript:orderIt('Societe')">Société</a></td>
		<td><a href="javascript:orderIt('Nom')">Nom</a></td>
		<td><a href="javascript:orderIt('Email')">E-mail</a></td>
		<td><a href="javascript:orderIt('MailingAllow')">Mailing</a></td>
		<td><a href="javascript:orderIt('Pays')">Localisation</a></td>
		<td><a href="javascript:orderIt('Langue')">Langue</a></td>
		<td><a href="javascript:orderIt('CP')">CP</a> / <a href="javascript:orderIt('Ville')">Villes</a></td>
		<td><a href="javascript:orderIt('Telephone')">Tél</a></td>
		<td><a href="javascript:orderIt('Fax')">Fax</a></td>
		<td><a href="javascript:orderIt('Service')">Service</a></td>
		<td><a href="javascript:orderIt('Fonction')">Fonction</a></td>
		<td><a href="javascript:orderIt('Effectif')">Nb. de Salariés</a></td>
		<td><a href="javascript:orderIt('Activite')">Secteur d'activité</a></td>
		<td><a href="javascript:orderIt('WebSociete')">Site Web</a></td>
		<td></td>
	</tr>
	<tr bgcolor="<?= $SITE_FGCOLOR ?>">
		<form name="formu" action="visiteur.php" method="post">
			<input type="hidden" name="orderedField" value="<?echo $orderedField?>">
			<input type="hidden" name="order" value="<?echo $order?>">
			<input type="hidden" name="limit" value="<?echo $limit?>">
		<td></td>
		<td><input type="text" name="ID" value="<?echo $ID?>" size="7"></td>
		<td>
			<select name="Exclu" size="1">
                            <option value="0" <?if($Exclu == "0") echo "selected"?>>Non</option>
                            <option value="1" <?if($Exclu == "1") echo "selected"?>>Blacklisté</option>
                            <option value="" <?if($Exclu == "") echo "selected"?>>Tous</option>
			</select>
		</td>
    	<td></td>
    	<td><input type="text" name="Date" value="<?echo $Date?>" size="10"></td>
    	<td><input type="text" name="Societe" value="<?echo $Societe?>" size="20"></td>
    	<td><input type="text" name="Nom" value="<?echo $Nom?>" size="20"></td>
    	<td><input type="text" name="mail" value="<?echo $mail?>" size="35"></td>
    	<td>
	    	<select name="MailingAllow" size="1">
                    <option value="1" <?if($MailingAllow == "1") echo "selected"?>>Oui</option>
                    <option value="0" <?if($MailingAllow == "0") echo "selected"?>>Non</option>
                    <option value="" <?if($MailingAllow == "") echo "selected"?>>Tous</option>
	    	</select>
		</td>
		<td>
			<select name="ppays" size="1" width="50%">
				<option value="-1">........</option>
				<option value="Z_70" <?if($ppays=="Z_70")echo "selected"?>>USA</option>
<?php
$q_zone = "Select ID, C_".$l." as C_XX from common.Country where RefLevelSup='8318'";
$r_zone = mysql_load_balanced_query($q_zone);
while( $r_zone && list($IDPays,$Pays) = mysql_fetch_row($r_zone) ){
	echo('
				<option value="Z_'.$IDPays.'" '.(( $ppays == "Z_".$IDPays )?'selected':'').'>'.$Pays.'</option>');
}
?>
				<option value="-1">........
<?php
$countryIDtoStr = array();
$q_zone = "select ID, C_".$l." as Nom from common.Country where Level = 0 Order by Nom";
$r_zone = mysql_load_balanced_query($q_zone);
while( $r_zone && list($IDPays,$Pays) = mysql_fetch_row($r_zone) ) {
	echo('
				<option value="C_'.$IDPays.'" '.(($ppays == "C_".$IDPays)?'selected':'').'>'.$Pays.'</option>');
	$countryIDtoStr[$IDPays] = $Pays;
}
?>
			</select>
		</td>
		<td>
			<select name="lang" size="1">
				<option value="En" <?if($lang == "En") echo "selected"?>>En</option>
				<option value="De" <?if($lang == "De") echo "selected"?>>De</option>
				<option value="Fr" <?if($lang == "Fr") echo "selected"?>>Fr</option>
				<option value="Es" <?if($lang == "Es") echo "selected"?>>Es</option>
				<option value="It" <?if($lang == "It") echo "selected"?>>It</option>
				<option value="" <?if($lang == "") echo "selected"?>>Toutes</option>
			</select>
		</td>
		<td><input type="text" name="vville" value="<?echo $vville?>" size="14"></td>
		<td><input type="text" name="ttel" value="<?echo $ttel?>" size="14"></td>
		<td><input type="text" name="ffax" value="<?echo $ffax?>" size="14"></td>
		<td>
			<select name="sservice" size="1">

				<option <? if (!$sservice) print "selected"; ?> value="-1">...
				<option value="321" <?if($sservice == 321) echo " selected"?>> <? echo Translate(321); ?></option>
				<option value="322" <?if($sservice == 322) echo " selected"?>> <? echo Translate(322); ?></option>
				<option value="323" <?if($sservice == 323) echo " selected"?>> <? echo Translate(323); ?></option>
				<option value="324" <?if($sservice == 324) echo " selected"?>> <? echo Translate(324); ?></option>
				<option value="325" <?if($sservice == 325) echo " selected"?>> <? echo Translate(325); ?></option>
				<option value="326" <?if($sservice == 326) echo " selected"?>> <? echo Translate(326); ?></option>
				<option value="327" <?if($sservice == 327) echo " selected"?>> <? echo Translate(327); ?></option>
				<option value="328" <?if($sservice == 328) echo " selected"?>> <? echo Translate(328); ?></option>
				<option value="329" <?if($sservice == 329) echo " selected"?>> <? echo Translate(329); ?></option>
				<option value="330" <?if($sservice == 330) echo " selected"?>> <? echo Translate(330); ?></option>
				<option value="331" <?if($sservice == 331) echo " selected"?>> <? echo Translate(331); ?></option>
			</select>
		</td>
		<td>
			<select name="ffonction" size="1">
				<option <? if (!$ffonction) print "selected"; ?> value="-1">...</option>
				<option value="332" <?if($ffonction == 332) echo " selected"?>> <? echo Translate(332); ?></option>
				<option value="333" <?if($ffonction == 333) echo " selected"?>> <? echo Translate(333); ?></option>
				<option value="334" <?if($ffonction == 334) echo " selected"?>> <? echo Translate(334); ?></option>
				<option value="335" <?if($ffonction == 335) echo " selected"?>> <? echo Translate(335); ?></option>
				<option value="331" <?if($ffonction == 331) echo " selected"?>> <? echo Translate(331); ?></option>
			</select>
		</td>
		<td>
                        <?php
                            $labelManager = Application::getLabelManager();
                            $queryBusinessSize = "SELECT
                                                    `BusinessSize`.`id`,
                                                    `BusinessSize`.`size`
                                                 FROM `BusinessSize`;";
                            $results = mysql_load_balanced_query($queryBusinessSize);
                            if (FALSE === $results) {
                                throw new InformationSystemException(__CLASS__, __FUNCTION__, 'Impossible de charger la lister des BusinessSize');
                            }
                        ?>
			<select size="1" name="nnbsalaries">
                            <option value="-1">...
                            <?php
                                while ($businessSize = mysql_fetch_assoc($results)) {
                             ?>
                                    <option value="<?php echo $businessSize['id'] ?>" <?if($nnbsalaries == $businessSize['id'] ) echo " selected"?>><?php echo $businessSize['size'] ?></option>;
                            <?php } ?>
			</select>

		</td>
		<td>
			<select size="1" name="ssecteur">
				<option <?if (!$secteur) print "selected"; ?> value="-1">...</option>
				<option <?if ($ssecteur == 337) print "selected"; ?> value="337"> <? echo Translate(337); ?></option>
				<option <?if ($ssecteur == 338) print "selected"; ?> value="338"> <? echo Translate(338); ?></option>
				<option <?if ($ssecteur == 339) print "selected"; ?> value="339"> <? echo Translate(339); ?></option>
				<option <?if ($ssecteur == 340) print "selected"; ?> value="340"> <? echo Translate(340); ?></option>
				<option <?if ($ssecteur == 342) print "selected"; ?> value="342"> <? echo Translate(342); ?></option>
				<option <?if ($ssecteur == 343) print "selected"; ?> value="343"> <? echo Translate(343); ?></option>
				<option <?if ($ssecteur == 344) print "selected"; ?> value="344"> <? echo Translate(344); ?></option>
				<option <?if ($ssecteur == 345) print "selected"; ?> value="345"> <? echo Translate(345); ?></option>
				<option <?if ($ssecteur == 346) print "selected"; ?> value="346"> <? echo Translate(346); ?></option>
				<option <?if ($ssecteur == 347) print "selected"; ?> value="347"> <? echo Translate(347); ?></option>
				<option <?if ($ssecteur == 497) print "selected"; ?> value="497"> <? echo Translate(497); ?></option>
				<option <?if ($ssecteur == 348) print "selected"; ?> value="348"> <? echo Translate(348); ?></option>
				<option <?if ($ssecteur == 349) print "selected"; ?> value="349"> <? echo Translate(349); ?></option>
				<option <?if ($ssecteur == 331) print "selected"; ?> value="331"> <? echo Translate(331); ?></option>
			</select>
		</td>
		<td><input type="text" name="wwebsociete" value="<?echo $wwebsociete?>" size="14"></td>
		<td><input type="submit" value="  OK  "></td>
	</form>
	</tr>
	<tr><td bgcolor="#FFFFFF" colspan="24"><hr></td></tr>
<?php
if(sizeof($_POST) > 0 || $type || $direct == 1){
	if(!$type){
        $labelManager = Application::getIocComponent('LabelManager');
        $labelManager instanceof LabelManager;
        $contextBean = WebContextManagerImpl::getContextBean();
        $siteBean = $contextBean->getSiteBean();

		$query = "SELECT
                            rv.id as ID,
                            civilityId as MrMme,
                            lastName as Nom,
                            firstName as Prenom,
                            declaredCountryId as Pays,
                            businessSectorId as Activite,
                            company as Societe,
                            companyWebSite as WebSociete,
                            address1 as adresse1,
                            address2 as adresse2,
                            address3 as adresse3,
                            postalCode as CP,
                            city as Ville,
                            phoneNumber as Telephone,
                            email as Email,
                            BusinessDepartments.labelKey as Service,
                            EmployeePosition.labelKey as Fonction,
                            BusinessSectors.labelKey as Activite,
                            BusinessSize.size as Effectif,
                            visitorType as TypeVis,
                            language as Langue,
                            rvm.acceptMailing as MailingAllow,
                            isBlacklisted
                          FROM RegisteredVisitor rv
                            LEFT JOIN RegisteredVisitorMailingStatus rvm on rvm.visitorId = rv.id
                            LEFT JOIN BusinessDepartments on rv.businessDepartmentId = BusinessDepartments.id
                            LEFT JOIN EmployeePosition on rv.employeePositionId = EmployeePosition.id
                            LEFT JOIN BusinessSectors on rv.businessSectorId = BusinessSectors.id
                            LEFT JOIN BusinessSize on rv.businessSizeId = BusinessSize.id

                ";
		$query .= " where 1";
		if($ID != ''){
			$query .= " and rv.id=".$ID;
		}
		if($Date != ''){
			if(preg_match("/</", $Date) || preg_match("/>/", $Date) || preg_match("/=/", $Date)){
				$sign = mb_substr($Date, 0, 1, PROJECT_CHARSET);
				$Date = mb_substr($Date, 1, mb_strlen($Date, PROJECT_CHARSET) - 1, PROJECT_CHARSET);
			}
			else{
				$sign = "=";
			}
		}
		if($Societe != ''){
			$query .= " and rv.company like '%".$Societe."%'";
		}
		if($Nom != ''){
			$query .= " and rv.firstName like '%".$Nom."%'";
		}
		if($mail != ''){
			$query .= " and rv.email like '%".$mail."%'";
		}
		if($MailingAllow != ''){
			$query .= " and rvm.acceptMailing='".$MailingAllow."'";
		}
		if($ppays != -1 && $ppays != ''){
			if( preg_match("/(.)_([0-9]+)/",$ppays, $regs ) ){
				if( $regs[1] == "C" ) {
					$query .= " and rv.declaredCountryId = '".$regs[2]."'";
				}
				else if( $regs[1] == "Z" ){
					$query .= " and rv.declaredCountryId in ('".join("','",DownCountry($regs[2]))."')";
				}
			}
		}
		if($lang != ''){
			$query .= " and rv.language = '".$lang."'";
		}
		if($vville != ''){
			$query .= " and (rv.postalCode = '".$vville."%' OR rv.City = '%".$vville."%')";
		}
		if($ttel != ''){
			$query .= " and rv.phoneNumber = '".$ttel."'";
		}
		if($sservice != -1 && $sservice != ''){
			$query .= " and rv.businessSectorId = ".$sservice;
		}
		if($ffonction != -1 && $ffonction != ''){
			$query .= " and rv.employeePositionId = ".$ffonction;
		}
		if($nnbsalaries != -1 && $nnbsalaries != ''){
			$query .= " and rv.businessSizeId = '".$nnbsalaries."'";
		}
		if($ssecteur != -1 && $ssecteur != ''){
			$query .= " and rv.businessDepartmentId = ".$ssecteur;
		}
		if($wwebsociete != ''){
			$query .= " and rv.companyWebSite like '%".$wwebsociete."%'";
		}
        if($Exclu != ''){
			$query .= " and isBlacklisted=".$Exclu;
		}
	}
	else{
		switch($type){
			case "dem" : $query = "	SELECT rv.*, DDPOnLine.OK FROM DDPOnLine
                                                    INNER JOIN RegisteredVisitor rv ON DDPOnLine.Visiteur = rv.id WHERE (((DDPOnLine.OK) = 0))";
				    break;
			default	 : break;
		}
	}
	$query .= " ORDER BY ".$orderedField." ".$order;
	if( $orderedField!="ID" ){
		$query .= " , ID ASC";
	}

	$sql_link = mysql_load_balanced_query($query);
	$n = mysql_num_rows($sql_link);
	echo('
<script type="text/javascript">
var forms = new Array('.$n.');
nbresult.innerHTML=\'<font color="#FFFFFF">Nombre de résultats : '.$n.'</font>\';
result.innerHTML=\'<font color="#FFFFFF">Résultats : '.($limit + 1).' à '.($limit + $nbByPage).'</font>\';
</script>');
	if($limit > 0){
		echo('
<script type="text/javascript">
prev.innerHTML=\'<a class="pages" href="javascript:document.formu.limit.value='.($limit - $nbByPage).';document.formu.submit();"><font face="Arial" color="#FFFFFF"><strong>< < <</strong></font></a>\';
</script>');
	}
	if($limit + $nbByPage < $n){
		echo('
<script type="text/javascript">
next.innerHTML=\'<a class="pages" href="javascript:document.formu.limit.value='.($limit + $nbByPage).';document.formu.submit();"><font face="Arial" color="#FFFFFF"><strong>> > ></strong></font></a>\';
</script>');
	}
	$k=0;
	$r_visiteur = array();
	while($res = mysql_fetch_assoc($sql_link)){
		$k++;
		if( $k <= $limit ) continue;
		if( $k > ($limit+$nbByPage) ) break;
		$r_visiteur[] = $res;
	}

	$k = 0;
	while(list($null,$res)=each($r_visiteur)){
		$k++;

		$is_online_q = "SELECT
                            count(hv.visitorId) as 'activeSessions'
                        FROM
                            HttpSession hs
                        INNER JOIN
                            HttpVisit hv ON hv.httpSessionId = hs.id
                        WHERE
                            hv.visitorId = '" . $res["ID"] . "';";

    	$is_online_r = mysql_load_balanced_query($is_online_q);
    	$countActiveSession =  mysql_fetch_assoc($is_online_r);
    	$is_online = $countActiveSession['activeSessions'] > 0;

		$tmp = parse_url($res["WebSociete"]);
		$ahref = $res["WebSociete"];
		if(!$tmp["scheme"]){
			$ahref = "http://".$ahref;
		}

		$isBlacklisted = $res["isBlacklisted"] == 1 ? 'Oui' : 'Non';

        // Traduction des libellés "Service", "Fonction" et "Secteur d'activité".
        try {
            $serviceLabel = $labelManager->translate($res["Service"], $contextBean->getLanguage(), $siteBean->getId());
        } catch (Exception $exc) {
            $serviceLabel = $labelManager->translate('fo_statCo_businessDepartments_notSpecified', $contextBean->getLanguage(), $siteBean->getId());
        }

        try {
            $functionLabel = $labelManager->translate($res["Fonction"], $contextBean->getLanguage(), $siteBean->getId());
        } catch (Exception $exc) {
            $functionLabel = $labelManager->translate('bo_statco_employeePosition_notSpecified', $contextBean->getLanguage(), $siteBean->getId());
        }

        try {
            $sectorLabel = $labelManager->translate($res["Activite"], $contextBean->getLanguage(), $siteBean->getId());
        } catch (Exception $exc) {
            $sectorLabel = $labelManager->translate('fo_statCo_businessSectors_notSpecified', $contextBean->getLanguage(), $siteBean->getId());
        }

		echo('
<script language="Javascript">
	forms['.$k.'] = "vis'.$res["ID"].'";
</script>
	<tr style="background-color:'.(($res["isBlacklisted"] == 1)?'#AAAAAA':'#FFFFFF').'">
		<form name="vis'.$res["ID"].'" method="post" action="visiteur_modif.php" target="pop_modif'.$res["ID"].'" onsubmit="window.open(\'\', \'pop_modif'.$res["ID"].'\', \'toolbars=0, top=0, left=0, width=100, height=50\');">
		<td align="center"><input type="submit" value="save">&nbsp;<input type="button" value="del" onclick="javascript:del_visiteur(\''.$res["ID"].'\');"></td>
		<td align="center">' . ($is_online?'<font style="background-color:#12C212">&nbsp;'.$res["ID"].'&nbsp;</font>':'&nbsp;'.$res["ID"].'&nbsp;').'<input type="hidden" name="ID" value="'.$res["ID"].'"></td>
		<td align="center">
			<font color="#FF0000">' . $isBlacklisted . '</font>
			</select>
		</td>
		<td>
			<select name="go" size="1" onchange="redirectScript(this.options[this.selectedIndex].value, \''.$res["ID"].'\', this);">
				<option value="">- - - choix - - -</option>
				<option value="requests_recap">Requests recap</option>
			</select>
		</td>
		<td align="center"><font color="#0000FF">'.$res["DateDemande"].'</font></td>
		<td><font color="#FF0000">'.$res["Societe"].'</font></td>
		<td>'.(($res["MrMme"] == 2)?'Mme ':($res["MrMme"] == 1)?'M ':'').$res["Nom"].' '.$res["Prenom"].'</td>
		<td><input type="text" name="Email" value="'.$res["Email"].'" size="35" style="color:rgb(0,0,255)"></td>
		<td align=center>
			<select name="MailingAllow" size="1" style="color:rgb(255,0,0)">
				<option value="1" '.(($res["MailingAllow"] == '1')?'selected':'').'>Oui</option>
				<option value="0" '.(($res["MailingAllow"] == '0')?'selected':'').'>Non</option>
			</select>
		</td>
		<td><font color="#FF0000">'.$countryIDtoStr[$res["Pays"]].'</font></td>
		<td align="center"><font color="#FF0000">'.$res["Langue"].'</font></td>
		<td><font color="#008080">'.$res["CP"].' '.$res["Ville"].'</font></td>
		<td><input type="text" name="phoneNumber" value="'.$res["Telephone"].'" size="15" style="color:rgb(255,0,0)"></td>
		<td><font color="#8000FF"></font></td>
		<td><font color="#008000">' . $serviceLabel . '</font></td>
		<td><font color="#008000">' . $functionLabel . '</font></td>
		<td><font color="#800040">'.(($res["Effectif"]!="-1")?$res["Effectif"]:"&nbsp").'</font></td>
		<td><font color="#808000">' . $sectorLabel . '</font></td>
		<td><font color="#000000"><a href="'.$ahref.'" target="_blank">'.$res["WebSociete"].'</a></font></td>
		<td></td>
	</form>
	</tr>
	<tr>
		<td bgcolor="#FFFFFF" colspan="24"><hr></td>
	</tr>');
	}
}
?>
</table>
<font color="#FFFFFF"><?echo $query;?></font><br/><br/>
</body>
</html>

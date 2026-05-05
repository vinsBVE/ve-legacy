<?php
include_once("synchro.func.php");
include_once("/home/dirind/www/".$SITE_NAME."/restricted/nifty/divArrondie.class.php");
include_once "/home/dirind/www/".$SITE_NAME."/restricted/ajax.js.php";
$divArr = new divArrondie(array('principale'));
$divArr->setDegrade('principale', true);

//INITIALISATION
$listRepCourant = listeRep($urlsynchro,$masque);
$nbRepOrig = count($listRepCourant);
var_export($_COOKIE);
if(isset($_COOKIE["devUrl"])){
	$devUrl_c = $_COOKIE["devUrl"];
}
if(isset($_COOKIE["destination"])){
	$dev_dest = $_COOKIE["destination"];
}

if($devUrl){
	$dev = $devUrl;
}
else {
	$dev = $devUrl_c;
}

?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=<?=PROJECT_CHARSET?>" />
<link href="/scripts/global.css.php" rel="stylesheet" type="text/css"/>
<link href="synchro.css" type="text/css" rel="stylesheet" />

<title>Synchronisation</title>
<?=$divArr->getHtmlHead();?>
<script type="text/javascript">

	function selectAllOrig(){
	//quand on clique sur le répertoire racine (./), tous les sous-répertoire se cochent
<?php
	foreach ($listRepCourant as $rep){?>
		document.getElementById('<?=$rep?>').checked = document.getElementById('<?=$urlsynchro?>').checked;
<?php
	}?>
	}

	function valider(){
	//validation du formulaire (au moins un repertoire d'origine et au moins une destination

		var resultat = false;
		var origValide = false;
		var destValide = false;

		<?php
		//pour les checkbox de gauche (origine)
		//(gestion un peu bizarre car quand on utilise la syntaxe à crochet, le parcours des elements
		//cochés en javascript ne fonctionne plus... enfin, je n'ai pas su faire autrement)
		?>
		if (document.getElementById('repCourant').checked) origValide = true;
<?php
	foreach ($listRepCourant as $rep){?>
		if (document.getElementById('<?=$rep?>').checked) origValide = true;
<?php
	}?>

		// pour le select de droite (destination)
		var dest = document.getElementById('tabChemBaseDest');
		for (var i=0; i<dest.length; i++){
			if (dest[i].selected) destValide = true;
		}
		//if (document.getElementById('optionBox').checked) destValide = true;


		//test final
		if (!origValide) alert('aucune source n\'a été choisie');
		if (!destValide) alert('aucune destination n\'a été choisie');
		if (origValide && destValide) return true;
		return false;

	}

	function actualiseOption(){
		var url = document.getElementById('optionText').value;
		if ( (url.length>0) && (url.charAt(url.length-1)!='/') ){
			url = url+'/';
		}
		document.getElementById('optionBox').value = url;
		document.getElementById('optionText').value = url;
		document.getElementById('optionBox').checked = 'checked';
	}

	function OnChange(dropdown){
	    var index  = dropdown.options.selectedIndex;
	    var selValue = dropdown.options[index].value;
	    self.location='synchro.php?devUrl=' + selValue;
	}

	function OnSelect(selected){
		 var index  = selected.options.selectedIndex;
		  var selValue = selected.options[index].value;
		document.cookie = 'destination'+"="+selValue
        + ";expires="+0;
	}

</script>
</head>
<body>
<div align="center">
	<div id='principale' style="margin-top:25px; width:800px;" align='center'>
		<font size="+1"><b>Synchronisation à partir de PREPROD</b></font>
		<form name='synchro' action='synchroComparaison.php?compareVersions=<?=$compareVersions?>&devUrl=<?=$devUrl?>' method="post" onsubmit="return valider()">
		<table>
		<tr>
		<td  valign='top' width='450'>
			<table width='100%'>
				<tr bgcolor="#DDDDDD">
					<td width="200" align='center'>
						<b><?=$masque_txt?>
								<select name="select_dev" onChange="javascript:OnChange(select_dev)" style="height:15px; font-size:11px";>
								<?php foreach($destinations as $d){ ?>
									<?php if(getNomRep($d) == $dev){ ?>
								<option value="<?=getNomRep($d)?>" selected><?=getNomRep($d)?></option>
									<?php }else {?>
								<option value="<?=getNomRep($d)?>"><?=getNomRep($d)?></option>
									<?php }
								} ?>
								</select>
						</b>
					</td>
				</tr>
				<tr>
					<td align="left">
						<input type="hidden" name="chemBaseOrig"  value ="<?=$urlsynchro?>" />
						<input type="checkbox" id="<?=$urlsynchro?>" onclick="javascript:selectAllOrig()" style="cursor:pointer">
							Tout cocher<br />
						<input 	type="checkbox" name="repCourant[]" id="repCourant" value ="<?=$urlsynchro?>"/>
							./<br />
						<input type="checkbox" name="ListeRepOrig[]" disabled/>
							<a href="?urlsynchro=<?=getRepSup($urlsynchro)?>"> ../</a><br />
					</td>
					<?php
					if( $listRepCourant ) {
						foreach ($listRepCourant as $r){?>
						  <tr>
							<td  align="left">
								&nbsp;&nbsp;&nbsp;
								<input type="checkbox" name="ListeRepOrig[]" id="<?=$r?>"  value="<?=$r?>" />
								<a href="?urlsynchro=<?="$masque$r"?>">
									<?=getNomRep($r)?>
								</a>
							</td>
						  </tr><?php
						}
					}
					?>
					</td>
				</tr>
			</table>
		</td><td valign='top' width="200">
			<table width='100%'>
				<tr bgcolor="#DDDDDD">
					<td width="200" align='center'>
						<b>Destinations</b>
					</td>
				</tr>
				<tr >
					<td valign='top' align='center'>
						<select name="tabChemBaseDest[]" id="tabChemBaseDest" size="<?= count($destinations) ?>" multiple="multiple" onChange="javascript:OnSelect(tabChemBaseDest)">
                            <?php
							foreach($destinations as $d){
								if($d == $dev_dest){?>
									<option value="<?=$d?>" selected><?=getNomRep($d)?></option>
                                <?php
								} else { ?>
									<option value="<?=$d?>"><?=getNomRep($d)?></option>
                                <?php
								}
							}?>
						</select><br /><br />
					</td>
				</tr>
			</table>
		</td>
	</tr>
	<tr><td valign='top' align='center' colspan='2'>&nbsp;</td></tr>
	<tr>
		<td valign='top' colspan='2' bgcolor="#DDDDDD"   align="left">
			<b>Options</b>
		</td>
	</tr>
	<tr>
		<td valign='top' colspan='2'   align="left">
			Filtre : <br />
			<input type="text" style="width:100%;font-size:9px" name='filtreExpressionReguliere' value="<?=$filtreExpressionReguliere?>" />
		</td>
	</tr>
	<tr><td colspan='2'>&nbsp;</td></tr>
	<tr><td colspan='2'>&nbsp;</td></tr>
	<tr>
		<td valign='middle' align='center' colspan='2' >
			<input type='submit' style='width:100%' value=" >>> Lancer la comparaison" />
		</td>
	</tr>
		</table>
		</form>
	</div>
</div>
<?php
//Sélection par defaut (lors du premier affichage)
if ($urlsynchro == '/home/dirind/www/preprod/'){?>
	<script type="text/javascript">
		document.getElementById('lib/').checked = 'CHECKED';
		document.getElementById('private/').checked = 'CHECKED';
		document.getElementById('scripts/').checked = 'CHECKED';
		document.getElementById('restricted/').checked = 'CHECKED';
		document.getElementById('trad/').checked = 'CHECKED';
		document.getElementById('tests/').checked = 'CHECKED';
	</script>
<?php
}
?>
</body>
</html>

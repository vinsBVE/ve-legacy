<?php

/*
	Multiple Debug :
	DEBUG=on  =< Les requetes et quelques infos par défaut
	DEBUG=soc => Affiche les mysql_num_rows
	DEBUG=KW	=> Les infos concernant la gestion priorité des kwref
	DEBUG=tri	=> Affiche les tableaux produit, societe, tri
	DEBUG=nb  => Affiche les mysql_num_rows

	tous les debugs donnent les temps en bas droit de chaque boucle
*/

include_once "/home/dirind/www/" . $SITE_NAME . "/private/statutcom.inc.php";
include_once "/home/dirind/www/" . $SITE_NAME . "/restricted/Degrade.func.php";
include_once "/home/dirind/www/" . $SITE_NAME . "/scripts/UrlTool.class.php";

//Objet URL pour créer les urls de stands
$objUrl = new UrlTool(FALSE);

if( !$__PDF__ ) {
	$Contexte = "Accueil";
	$MOTEUR_DE_RECHERCHE = false;

	$headerTags["Title"] = Translate(146);
	$headerTags["Abstract"] = Translate(146);
	$headerTags["Description"] = $headerTags["Abstract"] . " / " .str_replace('"',"'",trim(Translate(386)));

	$tmp = traitement_motcle($headerTags["Description"] . " " . Translate(543),$l);
	$tmp = explode(" ",$tmp);
	$tmp = array_unique($tmp);
	while(list($i,$v) = each($tmp)) if(mb_strlen($v, PROJECT_CHARSET)<=4) unset($tmp[$i]);
	$tmp = join(",",$tmp);
	$headerTags["Keywords"] = $tmp;

	include("/home/dirind/www/".$SITE_NAME."/scripts/header_tags.inc.php");
	?>
	<script language='javascript' type='text/javascript'>
	function m_over(o,on)
	{	if(on=="online")
		{	if(typeof(o.style) != 'undefined') o.style.backgroundColor = '#F2F3F7';
		}else
		{	if(typeof(o.style) != 'undefined') o.style.backgroundColor = '#F2E7EB';
		}
	}

	function m_out(o,on)
	{	if(on=="online")
		{	if(typeof(o.style) != 'undefined') o.style.backgroundColor = '';
		}else
		{	if(typeof(o.style) != 'undefined') o.style.backgroundColor = '#CCBBBB';
		}
	}

	function affich_div(num) {
		var item = null;
		if (document.getElementById) {
			item = document.getElementById(num);
		} else if (document.all){
			item = document.all[num];
		} else if (document.layers){
			item = document.layers[num];
		}
		if(item) {
			if(item.style) {
				if(item.style.display == "none") {
					item.style.display = "";
				} else {
					item.style.display = "none";
				}
			}else {
				item.visibility = "show";
			}
		}
	}
	</script>
	</head>
	<body bgcolor="<?=$statutcom?"#D0D0D0":"#FFFFFF"?>" style="margin:0px;">
	<?php
	$MDR=$MOTEUR_DE_RECHERCHE;
	$wait=1;
	flush();
	?>
	<script language="javascript" src="/scripts/footer.js.php?wait=1" type='text/javascript'></script>
	<script language="javascript" src="/scripts/item_id.js" type='text/javascript'></script>
	<script language="javascript" src="/scripts/Wait_JS.js" type='text/javascript'></script>
	<br>
	<center>
	<?php

	/*************************************************************
							MEMO CONCURRENT
	*************************************************************/
	if( $todo=="save_concurrents" )	{
		$old_asso_concurrent = explode(",",str_replace("'","",unserialize(rawurldecode($_POST["old_asso_concurrent"])) ) );
		$old_asso_concurrent_find_more = explode(",",str_replace("'","",unserialize(rawurldecode($_POST["old_asso_concurrent_find_more"])) ));

		if( $old_asso_concurrent_find_more && is_array($old_asso_concurrent_find_more) )
			$old_asso_concurrent = array_merge($old_asso_concurrent, $old_asso_concurrent_find_more);

		$new_asso_concurrent = $_POST["new_asso_concurrent"] ? $_POST["new_asso_concurrent"] : array();

		$ok = array_diff($new_asso_concurrent,$old_asso_concurrent);
		$pasok = array_diff($old_asso_concurrent,$new_asso_concurrent);

		if($ok != array()) {
			foreach( $ok as $new ) {
				$qq = "INSERT INTO `AssoSocieteConcurrente` ( `SocA`, `SocB`) VALUES ('".$IDSoc."','".$new."') "; //`SousCat`, '".$c_souscat."'
				$rr = mysql_load_balanced_query($qq);
			}
		}
		if($pasok != array()) {
			foreach( $pasok as $old ) {
				$qq = "  DELETE FROM `AssoSocieteConcurrente` WHERE ( `SocA`='".$IDSoc."' AND `SocB`='".$old."' ) OR ( `SocB`='".$IDSoc."' AND `SocA`='".$old."' ) ";
				$rr = mysql_load_balanced_query($qq);
			}
		}
	}
}else{ // ! __PDF___
	echo '<link href="/scripts/global.css.php" rel="stylesheet" type="text/css">'."\n";
}

/*************************************************************
				INITIALISATION DES CRITERES ET DE RECHERCHE
*************************************************************/
if($__PDF__)$max_concurrents_par_souscat = 8;
else $max_concurrents_par_souscat = ( $statutcom ? 30 : 10 );

$tablangues = array("Fr","En","It","Es","De");

$ordre_priorite = array("I"=>10,"V"=>20,"P"=>30,"N"=>40);
$aff_prio = array(10=>"I", 20=>"V", 30=>"P", 40=>"N");
$long_motcle = 135;
if(!isset($unic_KWRef)) $unic_KWRef=1;

//MAINTENANT : Existe-telle ?
$q = "SELECT IDgroup, Nom From Societe Where ID='".$IDSoc."' ";
$d = mysql_fetch_assoc(mysql_load_balanced_query($q));
$nomsociete = $d["Nom"];
$idgroup = $d["IDGroup"];

/*********************************************************************************
			-- ON AFFICHE PAR BOUT DE PAGE -- CONCURRENT DIRECT -- LIST SIMILAIRE --
*********************************************************************************/


   if( (!$__PDF__) || ($ds_pdf && $ds_titre_1) ) {
   		if( !$__PDF__) {
   		?>
			<a href="<?=$objUrl->get("standListOtherProduct", array('s' => $IDSoc, 'origin' => 'ViewHeaderStand'));?>"><img src='/images_<?=$SITE_ID?>/logo-p/L<?=$IDSoc?>.gif' border=0></a><br>
<?php		}	?>
		<h1 style='color:#000000;'>&nbsp;<b><?= Translate(608,$l)?></b></h1>
<?php }

$pdf_nombre_cat = 0;
/***************************************************************************
												LISTES DES CONCURRENTS DIRECTS
														[online][prio][id]
***************************************************************************/
	$list_concu = FALSE;

	$prios = array_reverse(array_values($aff_prio));
	$prod_non_tri = array();// liste tmp avant critere DI9
	// je vais chercher les concurrents par la table de liaison join 1=>SocA , 2=>SocB
	$asso_concurrent = array();

	$comStatusCondition = (!$statutcom) ? " and Societe.StatutCom > 0  and `Produit`.`VisibleEnLigne` = '1'" : " and `Produit`.`VisibleEnLigne` != '0'";

	$q = "  SELECT count(1) as NB, Societe.ID as IDsoc, Produit.`RefSociete`, Societe.Nom as NomSociete, Societe.StatutCom, Societe.RefPaysMM, Societe.AssoCom "
        . " FROM `Produit` inner join Societe on Societe.ID = Produit.RefSociete "
        . "inner join "
        . "     AssoSocieteConcurrente on ( "
        . "     ( AssoSocieteConcurrente.SocA='".$IDSoc."' AND SocB=Produit.RefSociete ) OR "
        . "     ( AssoSocieteConcurrente.SocB='".$IDSoc."' AND SocA=Produit.RefSociete ) "
        . ")"
        . " WHERE "
        . "     Produit.`RefSociete`!='".$IDSoc."' "
        . "     and Societe.IDGroup != '".$idgroup."' "
        . "     and ( Societe.MM=-1 OR ( Societe.ListeZoneGeo='8318;Mondiale : IN;IN' AND Societe.MM!=-1) ) " . $comStatusCondition .
        " group by Produit.`RefSociete` order by NB DESC ";
	$r = mysql_load_balanced_query($q);

	if(mysql_num_rows($r) > 0){
    	while( $r && $d=mysql_fetch_assoc($r) )
    	{
    		$list_concu.= ($list_concu ? "','" : "'" ).$d["IDsoc"];
    		$prod_non_tri[ $d["IDsoc"] ] = $d;
    	}
    	$list_concu .= "'";
	}

	if($statutcom) {
		?>
		<script language='javascript' type='text/javascript'>
		function save_concurrents(){
			document.show_near_form.todo.value = 'save_concurrents';
			document.show_near_form.action = '/restricted/show_near.php';
			document.show_near_form.target = '_self';
			document.show_near_form.submit();
		}
		function refresh(){
			document.show_near_form.todo.value = 'refresh';
			document.show_near_form.target = '_self';
			document.show_near_form.submit();
		}
		</script>

		<form name='show_near_form' method='post' action='?'>
		<input type='hidden' name='todo' value=''>
		<input type='hidden' name='IDSoc' value='<?=$IDSoc?>'>
		<input type='hidden' name='statutcom' value='<?=$statutcom?>'>
		<input type='hidden' name='old_asso_concurrent' value='<?= rawurlencode(serialize( $list_concu)) ?>'>
		<input type='button' name='show_near_submit_btn' value='Enregistrer les concurrents' onClick='save_concurrents()'>
		<input type='button' name='show_near_refresh_btn' value='Rafraichir sans enregistrer' onClick='refresh()'>
<?php
	}
	$first = true;
?>
<table style='font-family:arial,helvetica,sans-serif;font-size:13px;border-collapse:collapse;margin-bottom:10px;' cellpadding=8 style='table-layout:fixed'><?php if($statutcom){echo "<col width='50'>";} ?><col width='130'><col width='450'>
<?php
	$sql9 = false;
	$asso_concurrent = array();
	if(count($prios)>0 && count($list_concu)>0 && $list_concu){
		foreach( $prios as $val => $prio )
			$sql9.= ($sql9 ? "," : "" )." Priorite='".$prio."' ";
		$sql9 = "Select SocPrioritaire as Priorite , RefFiche From " . Application::getContextBean()->getPrefixDatabaseData() . ".Annonceurs Where RefFiche in (".$list_concu.") Order by ".$sql9;
		$res = mysql_load_balanced_query($sql9);
		if(@mysql_num_rows($res) ) {
			while( $res && $tab_r = mysql_fetch_array($res) ) {
				$d = $prod_non_tri[ $tab_r['RefFiche'] ];
				$asso_concurrent[ ($d['StatutCom']>0) ? "online" :"offline"  ][ $ordre_priorite[$tab_r['Priorite']] ][ $d["IDsoc"] ] = $d;
			}
		}
	}

	ksort($asso_concurrent);

/*****************************************************
			INFO KWXX des SOCIETES => Description
						CONCURRENTS DIRECTS KWREF
*****************************************************/
	if($list_concu) {
        $qq = "
            SELECT
                dl.content AS KWXX,
                p.`RefSociete`
            FROM `Produit` p
            INNER JOIN DefinitionLight dl
                    ON dl.scenarioId = p.scenarioId AND dl.language = '" . $l ."' AND dl.numberType = 'S'
            WHERE p.`RefSociete` IN (" . $list_concu . ")
            " . ((!$statutcom) ? " AND p.`VisibleEnLigne` = '1'" : " AND p.`VisibleEnLigne` != '0' ") . "
            ORDER BY KWXX ASC
        ";

		$rr = mysql_load_balanced_query($qq) or die(mysql_error());
		while($rr && $dd = mysql_fetch_assoc($rr))
			$produits[ $dd["RefSociete"] ][] = $dd["KWXX"];
	}

/*************************
				INFOS DES NB
*************************/
	if( $statutcom && $list_concu) {
		$q = "select count( distinct PDF.IDRegroup ) as NbDePDF, IDSociete From PDF inner join Societe on ( Societe.ID=IDSociete and Societe.ID in (".$list_concu.") and ".sql_degrade(false)." ) Where PDF.Langue in ( '".$l."', 'En' ) and PDFStatus='OK' group by IDSociete ";
		$r = mysql_load_balanced_query($q);
		while($r && $d = mysql_fetch_assoc($r)) {
			$nb_pdf[$d["IDSociete"]] = $d["NbDePDF"];
		}

		$sql.= "Select count( distinct if( ( isnull(`IDPTexte".$l."`) or IDPTexte".$l."=''  ) , if( ( isnull(`IDPTexteEn`) or IDPTexteEn=''  ) , NULL , Produit.ID ) , Produit.ID ) ) as NbDeIDP , RefSociete as IDSoc From Produit inner join Societe on Societe.ID=RefSociete Where RefSociete in (".$list_concu.")  and ".sql_degrade(false)." group by RefSociete";
		$r = mysql_load_balanced_query($sql);
		while( $r && $d = mysql_fetch_assoc($r) ) {
			$nb_idp[$d["IDSoc"]] = $d["NbDeIDP"];
		}
	}
/*************************************************************
							LES CONCURRENTS DIRECTS
*************************************************************/
if($asso_concurrent != array() ) {	?>
<?php
	krsort($asso_concurrent);
	$pdf_compt_sc = 1;
	if(!isset($ds_scmin)) $ds_scmin=-1;
	while( list($statut_line,$priorite) = each($asso_concurrent) ) {
		ksort($priorite);
		while( list($prio,$concurrent) = each($priorite) ) {
			while(list($id_concurrent, $data_concurrent) = each($concurrent) ) {

				if(!$__PDF__ || ($ds_pdf && $ds_scmin && $pdf_compt_sc >= $ds_scmin && $pdf_compt_sc <= $ds_scmax)){

					$motscles = isset($produits[ $id_concurrent ]) ? join(", ",$produits[ $id_concurrent ]) : '';
					$nomsociete = str_replace(" ","-",traitement_motcle($data_concurrent["NomSociete"],$l));
?>
						<tr style="cursor:pointer;" id="tr_<?= $id_concurrent ?>" height=50 onMouseOut="m_out(this,'<?= $statut_line ?>')" onMouseOver="m_over(this,'<?= $statut_line ?>');">
<?php
					if($statutcom) {
?>
					<td align=center><input type='checkbox' name='new_asso_concurrent[]' value="<?= $id_concurrent ?>" checked >&nbsp;&nbsp;&nbsp;<?= $aff_prio[$prio] ?></td>
<?php 					}
?>
					<td align='center'>
                        <a href="<?=$objUrl->get("standListOtherProduct",array('s' => $id_concurrent, 'origin' => 'ViewHeaderStand'));?>" target="_blank">
                            <img border="0" src="/images_<?=$SITE_ID?>/logo-pp/L<?=$id_concurrent?>.gif"
                                 alt="<?=htmlentities($data_concurrent["NomSociete"], ENT_COMPAT, PROJECT_CHARSET)?>">
                        </a>
                    </td>
					<td>
                        <a href="<?=$objUrl->get("standListOtherProduct",array('s' => $id_concurrent, 'origin' => 'ViewHeaderStand'));?>" target="_blank">
                            <img border="0" height="6" src="/images_<?=$SITE_ID?>/2ai/p-car.gif" alt="" width="7">
                            <?=$data_concurrent["NomSociete"]?>
                            <?php
                                if($statutcom) {
                                    echo "(<b>".$StatutCom2Txt[$data_concurrent["StatutCom"]]."</b> / ".getCountryName($data_concurrent["RefPaysMM"],$l).") ";
                                    if($nb_pdf[$id_concurrent])
                                        echo " / <b>".$nb_pdf[$id_concurrent]."&nbsp;PDF</b>";
                                    if($nb_idp[$id_concurrent])
                                        echo " / <b>".$nb_idp[$id_concurrent]."&nbsp;IDP text</b>";
                                    echo "<b>&nbsp;/&nbsp;AssoCom:</b>&nbsp;" . $data_concurrent["AssoCom"];
                                }
                            ?>
                            <br><font size=1 color='#808080'> - <?=(mb_strlen($motscles, PROJECT_CHARSET)> $long_motcle) ? (mb_substr($motscles, 0, $long_motcle, PROJECT_CHARSET)."...") : ($motscles) ?></font>
                            </a>
						</td>
					</tr>
<?php
					if($statutcom) {
?>
						<script type="text/javascript" language="Javascript"> m_out(document.getElementById('tr_<?= $id_concurrent ?>'),'<?= $statut_line ?>'); </script>
<?php					}
				}// if(!$__PDF__ ||
				$pdf_compt_sc++;
			} // each concurrent
		}	// each priorite
	}	// each asso_concurrent
}	// else

flush();
echo "<!-- LES FICHES SIMILAIRES PAR KWREF TRIE EN ORDRE [KW/NbProd][online.concu][priorite.annonceur][liste des ids]--> \n";
echo "\n";
/***************************************************************
								LES SIMILAIRES PAR KWREF
				BOUCLE DE LISTE selon TRI : [KW][online][priorite][ids]
***************************************************************/
$prios = array_reverse(array_values($aff_prio));

$prod_non_tri = array();// liste tmp avant critere DI9
$idsocs = array();			// list intermediaire de IdSoc

$tri = array();					// Resultat tout propre
$produits = array();		// info prod
$ids = array();					// liste des societes tout kwref compris
$kwref = array();
/*	----- listons les KWRef	------	*/
$sql = "SELECT DISTINCT k.ID AS kwref, ".$l."Pl AS labelPl,".$l."Sing AS label,type, NivRef".$l." AS seoLevel
FROM Produit AS p INNER JOIN ScenarioKwRef AS skwr ON skwr.scenarioId = p.scenarioId
     INNER JOIN KWRef AS k ON k.ID = skwr.kwRefId
     LEFT JOIN FeatureValuePropertyByLanguage fvpl ON fvpl.featureValueId = k.featureValue1Id AND fvpl.language = '".$l."' and k.conceptTermId = fvpl.conceptTermId
     LEFT JOIN FeatureValueProperty fvl ON fvl.featureValueId = k.featureValue1Id and k.conceptTermId = fvl.conceptTermId AND fvl.defaultValue != 1
     LEFT OUTER JOIN common.KwrefPosition AS kp ON kp.kwrefId = k.ID AND kp.kwrefLanguage = '".$l."'
WHERE p.RefSociete = ".$IDSoc." AND p.VisibleEnLigne != 0 AND k.NivRef".$l." = 0 AND k.ValidForLinking = 1 AND (fvpl.mute IS NULL OR fvpl.mute = 0)
     ORDER BY kp.numberOfGoogleSearch DESC;";
$l_kw = mysql_load_balanced_query($sql);
while( $kw = mysql_fetch_assoc($l_kw) ) {
	$tmp_kw = ( $kw['labelPl'] && $kw['labelPl']!="-" ? $kw['labelPl'] : $kw['label']);
	if(isset($kwref[ $kw['kwref'] ])) {
		$tmp = explode(",",$kwref[ $kw['kwref'] ]);
		$ok = true;
		foreach( $tmp as $k => $val) {
			if($val == $tmp_kw) $ok = false;
		}
		if($ok) $kwref[ $kw['kwref'] ].= ",".$tmp_kw;
	}else {
		$kwref[ $kw['kwref'] ] = $tmp_kw;
	}
}

$refKWref = array();
$refKwID = array();
$sql = "Select "
    . "     count( p.ID ) as NB , "
    . "     k.".$l."Sing as KW, "
    . "     k.ID as IDKWRef, "
    . "     p.RefKW as RefKW "
    . "FROM "
    . "     `Produit` p "
    . "INNER JOIN "
    . "     Scenario s ON s.id = p.scenarioId "
    . "INNER JOIN "
    . "     KWRef k ON k.conceptId = s.conceptId AND k.conceptTermId = s.conceptTermId "
    . "WHERE "
    . "     p.RefSociete='".$IDSoc."' "
    . "group by "
    . "     KW Order By NB DESC";
$l_kw = mysql_load_balanced_query($sql);
while( $l_kw && $res = mysql_fetch_array($l_kw) ) {
	$refKWref[ $res["RefKW"] ][ $res['IDKWRef'] ] += $res['NB'];
}

foreach( $refKWref as $ref => $tab ) {
	foreach( $tab as $IDKW => $NB ) {
		$refKwID[ $IDKW ] = $ref;
	}
}

/*	 ISOLER LES PETITS MOTS SEUL 	*/
foreach( $kwref as $ref => $kw) {
	foreach( $kwref as $ref2 => $kw2) {
		if($ref2 != $ref && $kw && $kw2) {
			if(mb_strlen($kw, PROJECT_CHARSET) < mb_strlen($kw2, PROJECT_CHARSET)) {
				$mot1 = $kw;
				$motref = $ref;
				$mot2 = $kw2;
			}else {
				$mot1 = $kw2;
				$motref = $ref2;
				$mot2 = $kw;
			}
			if (mb_strpos($mot2, $mot1, 0, PROJECT_CHARSET) !== false) {
				if ((mb_strpos($kwref[$motref], " ", 0, PROJECT_CHARSET) === false) || !strcmp($mot1, $mot2) ) {
					unset( $kwref[$motref] );
					unset( $refKWref[ $refKwID[$motref] ][ $motref ] );
					if( !count($refKWref[ $refKwID[$motref] ]) ) {
						unset($refKWref[ $refKwID[$motref] ]);
					}
				}
			}
		}
	}
}
	$NbProdKwref = array();
	foreach( $refKWref as $ref => $tab ) {
		$NbProdKwref[ $ref ] = 0;
		foreach( $tab as $IDKW => $NB ) {
			$NbProdKwref[ $ref ]+= $NB;
		}
	}
	arsort($NbProdKwref);
	/*		-----------------------			*/

	$refKW = array_keys($kwref);
	$liste_kw = "'".join("','",$refKW)."'";



	/*	------		recup prod par KWRef pour trié selon NbProd	=> Liste non trié des socs	------	*/
	$prod_non_tri = array();
	$qq = "SELECT "
        . "   count(1) as NB, "
        . "   KWRef.".$l."Sing as KW, "
        . "   Produit.RefKW, "
        . "   KWRef.ID AS IDKWRef, "
        . "   Societe.ID as IDsoc, "
        . "   Produit.`RefSociete`, "
        . "   Societe.Nom as NomSociete, "
        . "   Societe.StatutCom , "
        . "   Societe.RefPaysMM, "
        . "   Societe.AssoCom "
        . "FROM "
        . "    `Produit` "
        . "inner join "
        . "    Scenario s ON s.id = Produit.scenarioId "
        . "inner join "
        . "    KWRef on KWRef.conceptId = s.conceptId AND KWRef.conceptTermId = s.conceptTermId "
        . "inner join "
        . "    Societe on ( Societe.ID = Produit.RefSociete ";
	if($list_concu)
	    $qq .= " and Societe.ID not in (".$list_concu.")";
	$qq .= " )";
	$qq .= " WHERE Produit.`RefSociete`!='".$IDSoc."'and KWRef.ID in (".$liste_kw.") ";
	$qq .= " and Societe.IDGroup != '".$idgroup."' and ( Societe.MM=-1 OR ( Societe.ListeZoneGeo='8318;Mondiale : IN;IN' AND Societe.MM!=-1) ) ";
	$qq .= (!$statutcom) ? " and Societe.StatutCom > 0  and `Produit`.`VisibleEnLigne` = '1'" : " and `Produit`.`VisibleEnLigne` != '0'";
	$qq .= " group by Produit.`RefSociete` order by NB DESC ";
	$rr = mysql_load_balanced_query($qq);

	while($rr && $dd = mysql_fetch_assoc($rr) ) {
		$prod_non_tri[$dd["IDsoc"]] = $dd;
		$idsocs[ $dd['IDKWRef'] ][] = $dd["IDsoc"];
	}

	reset($kwref);

/*	----	INFO priorite de DI9 	----	*/
foreach( $NbProdKwref as $KWrefID => $InfoKW ) {
	foreach( $refKWref[ $KWrefID ] as $RefKW => $null ) {
		$KW = $kwref[$RefKW];
		if(count($idsocs[ $RefKW ])) {
			$idsocs[ $RefKW ] = array_unique($idsocs[ $RefKW ]);
			$IDsociete = "'".join("','",array_values($idsocs[ $RefKW ]))."'";
			$sql9 = false;
			foreach( $prios as $val => $prio )
				$sql9.= ($sql9 ? "," : "" )." Priorite='".$prio."' ";
			$sql9 = "Select SocPrioritaire as Priorite , RefFiche From " . Application::getContextBean()->getPrefixDatabaseData() . ".Annonceurs Where RefFiche in (".$IDsociete.") Order by ".$sql9." DESC LIMIT 0 , ".$max_concurrents_par_souscat." ";
			$res = mysql_load_balanced_query($sql9);
			if (@mysql_num_rows($res)) {
				while( $tab_r = mysql_fetch_array($res) ) {
					$dd = $prod_non_tri[ $tab_r['RefFiche'] ];
					$ids[] = $tab_r['RefFiche'];
					$tri[ $KW ][($dd['StatutCom']>0 ) ? "online" : "offline"][ $ordre_priorite[$tab_r['Priorite']] ][$dd["RefSociete"]] = $dd;
				}
			}
		}
	}
}

/*****************************************************
			INFO KWXX des SOCIETES => Description
						SIMILAIRES KWREF
*****************************************************/
	$ids = array_unique($ids);
	$ids_societe = count($ids) ? "'".join("','",array_values($ids))."'" : "";

	if($ids_societe) {
		$qq = "
            SELECT
                dl.content AS KWXX,
                p.`RefSociete`
            FROM `Produit` p
            INNER JOIN DefinitionLight dl
                    ON dl.scenarioId = p.scenarioId AND dl.language = '" . $l ."' AND dl.numberType = 'S'
            WHERE p.`RefSociete` in (" . $ids_societe . ")
            " . ((!$statutcom) ? " AND p.`VisibleEnLigne` = '1'" : " AND p.`VisibleEnLigne` != '0' ") . "
            ORDER BY KWXX ASC
        ";

		$rr = mysql_load_balanced_query($qq) or die(mysql_error());
		while($rr && $dd = mysql_fetch_assoc($rr))
			$produits[ $dd["RefSociete"] ][] = $dd["KWXX"];
	}

/*************************
				INFOS DES NB
*************************/
	if( $statutcom && $ids_societe) {
		$q = "select count( distinct PDF.IDRegroup ) as NbDePDF, IDSociete From PDF inner join Societe on ( Societe.ID=IDSociete and Societe.ID in (".$ids_societe.") and ".sql_degrade(false)." ) Where PDF.Langue in ( '".$l."', 'En' ) and PDFStatus='OK' group by IDSociete ";
		$r = mysql_load_balanced_query($q);

		while($r && $d = mysql_fetch_assoc($r)) {
			$nb_pdf[ $d["IDSociete"] ]	= $d['NbDePDF'];
		}

		$sql = "Select count( distinct if( ( isnull(`IDPTexte".$l."`) or IDPTexte".$l."=''  ) , if( ( isnull(`IDPTexteEn`) or IDPTexteEn=''  ) , NULL , Produit.ID ) , Produit.ID ) ) as NbDeIDP , RefSociete as IDSoc From Produit inner join Societe on Societe.ID=RefSociete Where RefSociete in (".$ids_societe.")  and ".sql_degrade(false)." group by RefSociete";
		$r = mysql_load_balanced_query($sql);
		while( $r && $d = mysql_fetch_assoc($r) ) {
			$nb_idp[$d["IDSoc"]] = $d["NbDeIDP"];
		}
	}


/***********************************************************
		AFFICHE		LES SOCIETES SIMILAIRES PAR KWREF
***********************************************************/

?>
		<tr style="line-height:10px;"><td colspan="<?= ($statutcom ? 3:2) ?>">&nbsp;</td></tr>
<?php
if($tri == array()) {
 ?>
		<tr><td colspan='<?=($statutcom ? 3:2)?>' align=center><br><br><p align='center' class='s'><?= Translate(505) ?></p></td></tr>
<?php }
else {

	$pdf_compt_scprod = 1;

	$first = true;
	while(list($kw, $online) = each($tri)) {
		krsort($online);
		$tmp_kw = explode(",",$kw);
		$tmp_kw = array_unique($tmp_kw);
		$kw = join(',',$tmp_kw);
		$pdf_nombre_cat++;

		if( $__PDF__ ){
			if( $ds_pdf && $pdf_compt_scprod >= $ds_scprodmin && $pdf_compt_scprod <= $ds_scprodmax && $ds_cat >= $pdf_nombre_cat) {

				if( $first ) $first = false;
				else echo "<tr><td colspan=".($statutcom ? 3 : 2).">&nbsp;</td></tr>\n";

				?>
					<tr>
						<td colspan='<?= ($statutcom ? 3:2) ?>' align=center style="border-bottom: 1px solid <?= $SITE_FGCOLOR ?>">
							<font color='#000000'><?= ucfirst(Translate(919)) ?></font>
							<font color='<?= $SITE_FGCOLOR ?>'><b><?= $kw ?></b></font>
						</td>
					</tr>
				<?php
			}
		}
		else {

			if( $first ) $first = false;
			else echo "<tr><td colspan=".($statutcom ? 3 : 2).">&nbsp;</td></tr>\n";

			?>
			<tr>
				<td colspan='<?= ($statutcom ? 3:2) ?>' align=center style="border-bottom: 1px solid <?= $SITE_FGCOLOR ?>">
					<font color='#000000'><?= ucfirst(Translate(919)) ?></font>
					<font color='<?= $SITE_FGCOLOR ?>'><b><?= $kw ?></b></font>
				</td>
			</tr>
			<tr style="line-height:4px;"><td colspan='<?= ($statutcom ? 3:2) ?>'>&nbsp;</td></tr>
			<?php
		}
		flush();
		while( list($statut_line,$priorite) = each($online) )	{
			ksort($priorite);
			while( list($prio,$concurrent) = each($priorite) ) {
				while(list($id_concurrent, $data_concurrent) = each($concurrent)) {

					if(!$__PDF__ || ($ds_pdf && $pdf_compt_scprod >= $ds_scprodmin && $pdf_compt_scprod <= $ds_scprodmax)){

						$motscles = isset($produits[ $id_concurrent ]) ? join(", ",$produits[ $id_concurrent ]) : '';
						$nomsociete = str_replace(" ","-",traitement_motcle($data_concurrent["NomSociete"],$l));
						?>
						<tr style="cursor:pointer;" id="tr_<?= $id_concurrent ?>" height=50 onMouseOut="m_out(this,'<?= $statut_line ?>')" onMouseOver="m_over(this,'<?= $statut_line ?>');">
						<?php if($statutcom){?>
							<td align="center"><input type="checkbox" name="new_asso_concurrent[]" value="<?= $id_concurrent ?>" >&nbsp;&nbsp;&nbsp;<?= $aff_prio[$prio] ?></td>
						<?php } ?>
							<td align="center">
                                <a href="<?=$objUrl->get("standListOtherProduct", array('s' => $id_concurrent, 'origin' => 'ViewHeaderStand'));?>" target="_blank">
                                    <img border="0" src="/images_<?=$SITE_ID?>/logo-pp/L<?=$id_concurrent?>.gif"
                                         alt="<?= htmlentities($data_concurrent["NomSociete"], ENT_COMPAT, PROJECT_CHARSET) ?>">
                                </a>
                            </td>
							<td>
                                <a href="<?=$objUrl->get("standListOtherProduct", array('s' => $id_concurrent, 'origin' => 'ViewHeaderStand'));?>" target="_blank">
                                    <img border="0" height="6" src="/images_<?=$SITE_ID?>/2ai/p-car.gif" alt="" width="7">
                                    <?= $data_concurrent["NomSociete"] ?>
                                    <?php
                                    if($statutcom) {
                                        echo "(<b>".$StatutCom2Txt[$data_concurrent["StatutCom"]]."</b> / ".getCountryName($data_concurrent["RefPaysMM"],$l).") ";
                                        if($nb_pdf[$id_concurrent])
                                            echo " / <b>".$nb_pdf[$id_concurrent]."&nbsp;PDF</b>";
                                        if($nb_idp[$id_concurrent])
                                            echo " / <b>".$nb_idp[$id_concurrent]."&nbsp;IDP text</b>";
                                        echo "<b>&nbsp;/&nbsp;AssoCom:</b>&nbsp;" . $data_concurrent["AssoCom"];
                                    }
                                    ?>
                                    <br><font size="1" color="#808080"> - <?=(mb_strlen($motscles, PROJECT_CHARSET)> $long_motcle) ? (mb_substr($motscles, 0, $long_motcle, PROJECT_CHARSET) . "...") : ($motscles) ?></font>
                                </a>
                            </td>
						</tr>
						<?php if($statutcom) { ?>
								<script type="text/javascript" language="Javascript">
									m_out(document.getElementById('tr_<?= $id_concurrent ?>'),'<?= $statut_line ?>');
								</script>
							<?php
						}
					}//if !$__PDF__
					$pdf_compt_scprod ++;
				} // while concu
			}// while prio
		}// while online
	}// while tri
}// if tri

?>
</table>
<?php

/******************************************
			ON EN VEUT PLUS ??
******************************************/

if( $statutcom ) {
?>
<br>
	<input type='hidden' name='kwref' value='<?= rawurlencode(serialize( $liste_kw)) ?>'>
	<input type='hidden' name='idgroup' value='<?= $idgroup ?>'>
<script language='javascript'>
function show_near_search(){
	document.show_near_form.todo.value = 'find_more';
	document.show_near_form.action = '/restricted/show_near_find_more.php';
	document.show_near_form.target = 'show_near_iframe';
	document.show_near_form.submit();
}
</script>
<hr style='color:<?=$SITE_FGCOLOR?>;height:3px;width:570px'>
<font size=2 face="arial,helvetica,sans-serif">
Recherche de nouveaux concurrents</font><br><input type='text' name='show_near_kw' value='ID ou Nom de Société'  onKeyDown="if( event.keyCode==13 ){show_near_search();event.cancelBubble=true;return false;}"  onClick='if(this.value=="ID ou Nom de Société")this.value="";'><input type='button' name='show_near_search_btn' value='Rechercher' onClick='show_near_search()'>
<br><br>
<iframe id='show_near_iframe' name='show_near_iframe' width=0 height=0>
	</iframe>
		<br><input type='button' name='show_near_submit_btn' value='Enregistrer les concurrents' onClick='save_concurrents()' />
		<input type='button' name='show_near_refresh_btn' value='Rafraichir sans enregistrer' onClick='refresh()' />
<div id='show_near_div' width='570' style='display:none'></div>
</form>
<?php
}
if( !$__PDF__ ) {
	include("/home/dirind/www/".$SITE_NAME."/scripts/footer.php");
?>
	</center>
	<br><br>
	<script type="text/javascript" language="javascript"> hide_waitsearch(); </script>
	</body>
	</html>
<?php } ?>

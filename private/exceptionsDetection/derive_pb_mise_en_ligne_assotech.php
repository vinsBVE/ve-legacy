<?php

/** 
 * Detection de derive: 75) Societe.assoTech != Annonceurs.AssoTech
 * 
 * @popmodif OCL 24.07.2007 Suppression de la vérification de la synchro
 * du contact par défaut (contactFiche et contactFicheMail). On prend maintenant
 * l'info à la source dans la table annonceurs.
 * 
 * @popmodif OCL 31.07.2007 Suppression de la vérification de la synchro de ExclureMailingMail.
 * On prend maintenant cette info directement dans la table Annonceurs.
 */

include("/home/dirind/www/".$SITE_NAME."/restricted/restricted_auth.fun.php");
include_once("/home/dirind/www/".$SITE_NAME."/private/exceptionsDetection/derive.fun.php");

$ID = 75;

$requete_derive = "SELECT Annonceurs.RefFiche, \n"
                  ."    Annonceurs.PWD as PWDa, \n"
                  ."    Societe.PWD as PWDs, \n"
                  ."    Annonceurs.CoeficientImportance, \n"
                  ."    Societe.Coef, \n"
                  ."    Annonceurs.AssoFamille, \n"
                  ."    Societe.IDGroup, \n"
                  ."    Annonceurs.Language, \n"
                  ."    Societe.Langue, \n"
                  ."    Annonceurs.AssoComFr, \n"
                  ."    Societe.AssoCom, \n"
                  ."    Annonceurs.AssoTech as TechA, \n"
                  ."    Societe.AssoTech as TechS, \n"
                  ."    Annonceurs.RefPaysMM as RefPaysA, \n"
                  ."    Societe.RefPaysMM as RefPaysS \n"
                  ."FROM " . Application::getContextBean()->getPrefixDatabaseData() . ".Annonceurs \n"
                  ."INNER JOIN ".$SITE_ID.".Societe ON Annonceurs.RefFiche = Societe.ID \n"
                  ."WHERE Annonceurs.PublicationWeb=-1 \n"
                  ." AND ( \n"
                  ."    Annonceurs.PWD!=Societe.PWD \n"
                  ."    OR Annonceurs.CoeficientImportance!=Societe.Coef \n"
                  ."    OR Annonceurs.AssoFamille!=Societe.IDGroup \n"
                  ."    OR Annonceurs.Language!=Societe.Langue \n"
                  ."    OR Annonceurs.AssoComFr!=Societe.AssoCom \n"
                  ."    OR Annonceurs.AssoTech!=Societe.AssoTech \n"
                  ."    OR Annonceurs.RefPaysMM!=Societe.RefPaysMM \n"
                  .") ";
	$res = mysql_load_balanced_query($requete_derive);

	$tout_ok = true;
	echo "<table cellspacing='1' cellpadding='3'>\n";
    if(!$res) {
        $tout_ok = false;
        echo "<tr><th align='center' colspan='3'>Requête Echouée</td></tr>\n";
    }elseif( mysql_num_rows($res)>0){
		echo "<tr><td align='center' colspan='3'>".mysql_num_rows($res)." Résultats</td></tr>\n";
		echo "<tr><th>IDSociete</th><th align='center'>Différence(s)</th></tr>\n";
		$tout_ok = false;
		while($row = mysql_fetch_assoc($res)){
		    $infoCause = false;
		    if( $row['PWDa']!=$row['PWDs']) {
		        if($infoCause) $infoCause.= " - ";
		        $infoCause.= 'PWD';
		    }
		    if( $row['CoeficientImportance']!=$row['Coef'])  {
		        if($infoCause) $infoCause.= " - ";
		        $infoCause.= 'Coef';
		    }
		    if( $row['AssoFamille']!=$row['IDGroup']) {
		        if($infoCause) $infoCause.= " - ";
		        $infoCause.= 'AssoFamille';
		    }
		    if( $row['Language']!=$row['Langue']) {
		        if($infoCause) $infoCause.= " - ";
		        $infoCause.= 'Langue';
		    }
		    if( $row['AssoComFr']!=$row['AssoCom']) {
		        if($infoCause) $infoCause.= " - ";
		        $infoCause.= 'AssoCom';
		    }
		    if( $row['TechA']!=$row['TechS']) {
		        if($infoCause) $infoCause.= " - ";
		        $infoCause.= 'AssoTech';
		    }
		    if( $row['RefPaysA']!=$row['RefPaysS']) {
		        if($infoCause) $infoCause.= " - ";
		        $infoCause.= 'RefPaysMM';
		    }
			echo '<tr>'
				.'	<td align="center" name="IdSoCiEtE">'.$row['RefFiche'].'</td>'
				.'	<td align="center">'.$infoCause.'</td>'
				.'</tr>'."\n";
		}
	}

	if( $tout_ok ) {
		echo "<tr><th align='center' colspan='3'>Tout est OK</td></tr>\n";
	}
	echo "</table>\n";


include "/home/dirind/www/".$SITE_NAME."/private/exceptionsDetection/derives_footer.inc.php";
?>

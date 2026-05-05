<?php
/**
 * Script de détection des liens cassés.
 */
if (!$SITE_ID && $argv[1]) {
    $SITE_ID = $argv[1];
}
if (!$SITE_NAME && $argv[2]) {
    $SITE_NAME = $argv[2];
}
if (!$TYPE && $argv[3]) {
    $TYPE = $argv[3];
}
if (!$LAST && isset($argv[4])) {
    $LAST = $argv[4];
}
include_once("/home/dirind/www/".$SITE_NAME."/scripts/CronEnvironnement.php");
include_once("/home/dirind/www/".$SITE_NAME."/restricted/Degrade.func.php");
include_once("/home/dirind/www/".$SITE_NAME."/private/PoPImage.class.php");
include_once('/home/dirind/www/'.$SITE_NAME.'/private/find_broken_links.inc.php');

$verbose = true;
$langues = array("Fr","En","Es","De","It");

if ($TYPE=="TEST") {
    $verbose = true;
    test_url($argv[4]);
}
if ($TYPE == "Societe" || $TYPE == "ALL") {

    // Vide la table avant le traitement.
    $delQueryProd = "DELETE FROM " . $SITE_ID . ".SocieteBrokenLinks";
    mysql_load_balanced_query($delQueryProd);

    //------------------------------------ Web/Adresse des sociétés ---------------------------------
    $q = "
		SELECT
			ID,
			Web,
			LienCAD
        FROM
			Societe
		WHERE
			Societe.StatutCom > 0";
    if (isset($LAST)) {
    	$q .= "
    			AND RIGHT(Societe.ID, 1) = '".$LAST."'";
    }
    if( isset($_GET["SO"])) {
    	$q .= " AND Societe.ID = ".$_GET["SO"]." ";
    }
    $q .= "
    	ORDER BY
    		ID ASC ";
    echo $q."\n";

    $r = mysql_load_balanced_query($q);
    $total = mysql_num_rows($r);
    $cpt=0;
    while($r && $d=mysql_fetch_assoc($r)){
        if($verbose) echo ($cpt++)."/".$total."\n";
        // test de 'http://Web'
        $web_statut = test_url($d["Web"]);
        echo "TEST de : ".$d["Web"]." => ".$web_statut."\n";
        // test de 'LienCAD'.$langues[$i];

        $cad_statut = test_url($d["LienCAD".$langues[$i]]);
        $tout_ok = true;
        $tout_ok = $tout_ok && ($web_statut == "ok") && ($cad_statut == "ok");
        for($i=0;$i<count($langues);$i++){
            $tout_ok = $tout_ok && ($doc_statut[$langues[$i]]=="ok") && ($devis_statut[$langues[$i]]=="ok") && ($ou_statut[$langues[$i]]=="ok") && ($tel_statut[$langues[$i]]=="ok");
        }

        if( $tout_ok ){
            $qq = "delete from SocieteBrokenLinks where RefSociete='".$d["ID"]."' limit 1";
            if($verbose) echo $qq."\n";
            $rr = mysql_load_balanced_query($qq);
        }
        else{
            $qq = "insert ignore into SocieteBrokenLinks (RefSociete,LienWeb,LienCAD,LienWebReason,LienCADReason ";
            $qq .= " , MAJ) ";
            $qq .= " values ('".$d["ID"]."' ";
            $qq .= ", '".(($web_statut=="ok")?('0'):('1'))."','".(($cad_statut=="ok")?('0'):('1'))."'";
            $qq .= ", '".(($web_statut=="ok")?(''):($web_statut))."','".(($cad_statut=="ok")?(''):($cad_statut))."'";
            $qq .= " , now()) ";
            if($verbose) echo $qq."\n";
            $rr = mysql_load_balanced_query($qq);
            if($rr && (mysql_affected_rows()!=1)){
                $qqq = "update SocieteBrokenLinks set MAJ=now() ";
                if($web_statut!="ok") {
                    $qqq .= " , LienWeb = LienWeb+1 ";
                    $qqq .= " , LienWebReason = '".$web_statut."' ";
                }
                else{
                    $qqq .= " , LienWeb = 0 ";
                    $qqq .= " , LienWebReason = '' ";
                }
                if($cad_statut!="ok") {
                    $qqq .= " , LienCAD = LienCAD+1 ";
                    $qqq .= " , LienCADReason = '".$cad_statut."' ";
                }
                else{
                    $qqq .= " , LienCAD = 0 ";
                    $qqq .= " , LienCADReason = '' ";
                }

                $qqq .= " where RefSociete='".$d["ID"]."' limit 1";
                if($verbose) echo $qqq."\n";
                $rrr = mysql_load_balanced_query($qqq);
            }
        }
    }
}

if ($TYPE=="ProdDetail" || $TYPE=="ALL") {
    //on vide la table avant traitement.
    $delQueryProd = "DELETE FROM " . $SITE_ID . ".ProdDetailBrokenLinks";
    mysql_load_balanced_query($delQueryProd);

    /*----------------------------- Liens infos details produits (ProdDetail) -----------------------*/
    $q =  "
		SELECT
			Produit.ID,
			Produit.IDPLienFr,
			Produit.IDPLienEn,
			Produit.IDPLienEs,
			Produit.IDPLienDe,
			Produit.IDPLienIt
		FROM
			Produit
			INNER JOIN Societe ON Societe.ID = Produit.RefSociete
		WHERE
			".Permissions::getSQLFilterOnLine('SHOW_IDP_LINK')."
			AND
			Produit.VisibleEnLigne='1'
			AND
			not (
				Produit.IDPLienFr is null
				AND
				Produit.IDPLienEn is null
				AND
				Produit.IDPLienEs is null
				AND
				Produit.IDPLienDe is null
				AND
				Produit.IDPLienIt is null
			)
			";
    if( isset($LAST) )$q .= " and RIGHT(Produit.ID,1) = '".$LAST."'";
    $q .= " ORDER BY Produit.ID asc ";
    $r = mysql_load_balanced_query($q);
    $total = mysql_num_rows($r);
    $cpt=0;
    while($r && $d=mysql_fetch_assoc($r)){
        if($verbose) echo ($cpt++)."/".$total." => (".$d["ID"].")\n";
        for($i=0;$i<count($langues);$i++){
            // test de 'Lien'.$langues[$i];
            $lien_statut[$langues[$i]] = test_url($d["IDPLien".$langues[$i]]);
        }
        $tout_ok = true;
        for($i=0;$i<count($langues);$i++){
            $tout_ok = $tout_ok && ($lien_statut[$langues[$i]]=="ok");
        }
        if( $tout_ok ){
            $qq = "delete from ProdDetailBrokenLinks where RefProduit='".$d["ID"]."' limit 1";
            if($verbose) echo $qq."\n";
            $rr = mysql_load_balanced_query($qq);
        }
        else{
            $id_prod=$d["ID"];
            $query1="select MAJ from Produit where ID='".$id_prod."'";
            $req1 = mysql_load_balanced_query($query1);
            if($req1){
                $res1=mysql_fetch_assoc($req1);
                $date_modif_produit=$res1["MAJ"];
            }
            $query2="select DateTraitement from ProdDetailBrokenLinks where RefProduit='".$id_prod."'";
            $req2 = mysql_load_balanced_query($query2);
            if($req2){
                $res2=mysql_fetch_assoc($req2);
                $date_traitement=$res2["DateTraitement"];
            }
            //on verifie si la date d'envoi de mail est plus petite que la date de modif du produit
            //donc si le client est allé modifié la page produit depuis qu'il a recu le mail l'informant que son lien était cassé
            if($date_traitement<$date_modif_produit){
                $qq = "insert ignore into ProdDetailBrokenLinks (RefProduit";
                for($i=0;$i<count($langues);$i++){
                    $qq .= " , Lien".$langues[$i]."NB ";
                    $qq .= " , Lien".$langues[$i]."Reason ";
                }
                $qq .= " , MAJ, DateTraitement) ";
                $qq .= " values ('".$d["ID"]."' ";
                for($i=0;$i<count($langues);$i++){
                    $qq .= ",'".(($lien_statut[$langues[$i]]=="ok")?('0'):('1'))."'";
                    $qq .= ",'".(($lien_statut[$langues[$i]]=="ok")?(''):($lien_statut[$langues[$i]]))."'";
                }
                $qq .= " , now(), '0000-00-00 00:00:00') ";
                if($verbose) echo $qq."\n";
                $rr = mysql_load_balanced_query($qq);
                if($rr && (mysql_affected_rows()!=1)){
                    $qqq = "update ProdDetailBrokenLinks set MAJ=now(), DateTraitement='0000-00-00 00:00:00' ";
                    for($i=0;$i<count($langues);$i++){
                        if( $lien_statut[$langues[$i]]!="ok" ){
                            $qqq .= " , Lien".$langues[$i]."NB = Lien".$langues[$i]."NB+1 ";
                            $qqq .= " , Lien".$langues[$i]."Reason = '".$lien_statut[$langues[$i]]."' ";
                        }
                        else{
                            $qqq .= " , Lien".$langues[$i]."NB = 0 ";
                            $qqq .= " , Lien".$langues[$i]."Reason = '' ";
                        }
                    }
                    $qqq .= " where RefProduit='".$d["ID"]."' limit 1";
                    if($verbose) echo $qqq."\n";
                    $rrr = mysql_load_balanced_query($qqq);
                }
            }
        }
    }
}

if ($TYPE=="LienSalon" || $TYPE=="ALL") {
	$q="	SELECT idSalon_Trad, lienWeb
			FROM Salon_Trad S
			INNER JOIN Salon S2 ON S2.ID=S.idSalon
			WHERE S2.online='-1' AND S2.dateFin>NOW()";
    if( isset($LAST) )$q .= " and RIGHT(S.idSalon_Trad,1) = '".$LAST."'";
    $r = mysql_load_balanced_query($q);
    $total = mysql_num_rows($r);
    $cpt=0;
    while($r && $d=mysql_fetch_assoc($r)){
    	$lienSalonStatut=array();
        if($verbose){
        	echo ($cpt++)."/".$total."\n";
        }
		$lienSalonStatut["LienWeb"] = test_url($d["lienWeb"]);
        $tout_ok = $lienSalonStatut["LienWeb"]=="ok";
		if( $tout_ok ){
			$qq = "DELETE FROM LienSalonBrokenLinks WHERE ID='".$d["idSalon_Trad"]."';";
            $rr = mysql_load_balanced_query($qq);
			if($verbose){
				echo $qq."\n";
			}
        }
        else{
        	$qq="SELECT COUNT(*) as nbOK FROM LienSalonBrokenLinks WHERE ID='".$d["idSalon_Trad"]."';";
        	$rr = mysql_load_balanced_query($qq);
        	if($rr){
        		$d2=mysql_fetch_array($rr);
        	}
        	if($d2["nbOK"]>0){
                $qqq = "UPDATE LienSalonBrokenLinks SET ";
				if( $lienSalonStatut["LienWeb"]!="ok" ){
					$qqq .= " LienWebNB = LienWebNB+1, LienWebReason = '".$lienSalonStatut["LienWeb"]."' ";
				}
				else{
					$qqq .= " LienWebNB = 0 , LienWebReason = '' ";
				}

                $qqq .= " , LienInscriptionNB = 0 , LienInscriptionReason = '' ";

                $qqq .= " WHERE ID='".$d["idSalon_Trad"]."';";
                if($verbose){
                	echo $qqq."\n";
                }
                $rrr = mysql_load_balanced_query($qqq);
        	}
        	else{
	            $qqq = "	INSERT INTO LienSalonBrokenLinks (ID,LienInscriptionNB,LienInscriptionReason,LienWebNB,LienWebReason)
	            			VALUES ('".$d["idSalon_Trad"]."','1','','".(($lienSalonStatut["LienWeb"]=="ok")?('0'):('1'))."','".(($lienSalonStatut["LienWeb"]=="ok")?(''):($lienSalonStatut["LienWeb"]))."')";
	            if($verbose){
	            	echo $qqq."\n";
	            }
	            $rrr = mysql_load_balanced_query($qqq);
        	}
        }
    }
    #696
    $q_DeleteOldSalonBrokenLinks = "Delete from LienSalonBrokenLinks WHERE
	LienSalonBrokenLinks.ID IN
		(	SELECT S1.idSalon_Trad from Salon_Trad S1
			INNER JOIN Salon S2 ON S2.ID=S1.idSalon
			WHERE S2.dateFin <NOW()	)";
    $r_DeleteOldSalonBrokenLinks = mysql_load_balanced_query($q_DeleteOldSalonBrokenLinks);

}
if ($TYPE=="ImageSoc" || $TYPE=="ALL") {
	echo "clearstatcache()\n";
    clearstatcache();
    $qq = "delete from ImageSocBrokenLinks";
    $rr = mysql_load_balanced_query($qq);
    if($verbose) echo $qq."\n";
    $q = "select ID from Societe where Societe.StatutCom > 0 order by ID asc";
    $r = mysql_load_balanced_query($q);
    $total = mysql_num_rows($r);
    $cpt=0;
    while($r && $d=mysql_fetch_assoc($r)){
        if($verbose) echo ($cpt++)."/".$total."\n";
        $pp_missing = $p_missing = $g_missing = $vo_missing = 0;
        if(!file_exists("/home/dirind/www/".$SITE_NAME."/images_".$SITE_ID."/logo-pp/L".$d["ID"].".gif")){
            $pp_missing=1;
			PoPImage::imageManquante('logo-pp',$d["ID"],'gif');
        }
        if(!file_exists("/home/dirind/www/".$SITE_NAME."/images_".$SITE_ID."/logo-p/L".$d["ID"].".gif")){
            $p_missing=1;
			PoPImage::imageManquante('logo-p',$d["ID"],'gif');
        }
        if(!file_exists("/home/dirind/www/".$SITE_NAME."/images_".$SITE_ID."/logo-g/L".$d["ID"].".gif")){
            $g_missing=1;
			PoPImage::imageManquante('logo-g',$d["ID"],'gif');
        }
        if( $pp_missing || $p_missing || $g_missing ){
            if(!file_exists("/home/dirind/www/".$SITE_NAME."/images_".$SITE_ID."/logo-vo/L".$d["ID"].".jpg")){
                $vo_missing = 1;
            }
            $qq = "insert ignore into ImageSocBrokenLinks (ID,pp,p,g,vo,MAJ) values ('".$d["ID"]."','".$pp_missing."','".$p_missing."','".$g_missing."','".$vo_missing."',NOW()) ";
            if($verbose){
            	echo $qq."\n";
            }
            $rr = mysql_load_balanced_query($qq);
        }
    }
}

if ($TYPE=="ImageSalon" || $TYPE=="ALL") {
    clearstatcache();
    $qq = "DELETE FROM ImageSalonBrokenLinks";
    $rr = mysql_load_balanced_query($qq);
    if($verbose){
    	echo $qq."\n";
    }
    $q = "	SELECT ID
    		FROM Salon
    		WHERE online=-1 AND dateFin>NOW()
    		ORDER BY ID ASC";
    $r = mysql_load_balanced_query($q);
    $total = mysql_num_rows($r);
    $cpt=0;
    while($r && $d=mysql_fetch_assoc($r)){
        if($verbose){
        	echo ($cpt++)."/".$total."\n";
        }
        $pp_missing=$p_missing=$vo_missing=$g_missing= false;
        if(!file_exists("/home/dirind/www/".$SITE_NAME."/images_".$SITE_ID."/salon/salon-pp/W".$d["ID"].".gif")){
            $pp_missing=true;
        }
        if(!file_exists("/home/dirind/www/".$SITE_NAME."/images_".$SITE_ID."/salon/salon-p/W".$d["ID"].".gif")){
            $p_missing=true;
        }
        if(!file_exists("/home/dirind/www/".$SITE_NAME."/images_".$SITE_ID."/salon/salon-g/W".$d["ID"].".gif")){
            $g_missing=true;
        }
        $tabext=array("jpg","gif","GIF","JPG","png","PNG","jpeg","JPEG","psd","PSD");
        $vo_ok=false;
        foreach($tabext as $ext){
        	$vo_ok=$vo_ok || file_exists("/home/dirind/www/".$SITE_NAME."/images_".$SITE_ID."/salon/salon-vo/W".$d["ID"].".".$ext);
		}
		if(!$vo_ok){
			$vo_missing=true;
		}
        if( $pp_missing || $p_missing || $g_missing || $vo_missing ){
            $qq = "INSERT INTO ImageSalonBrokenLinks (IDSalon,pp,p,g,vo) values ('".$d["ID"]."','".$pp_missing."','".$p_missing."','".$g_missing."','".$vo_missing."') ";
            if($verbose){
            	echo $qq."\n";
            }
            $rr = mysql_load_balanced_query($qq);
        }
    }
}
?>

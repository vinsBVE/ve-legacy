<?php 
	if( !$SITE_ID && $argv[1] ) {
		$SITE_ID = $argv[1];
		$SITE_NAME = $argv[2];
		if( is_numeric($argv[3]) ) {
			$ID = $argv[3];
			$CommDerive = stripslashes($argv[4]);
		}
		else {
			$Section = $argv[3];
			$Condition = $argv[4];
		}
		include "/home/dirind/www/".$SITE_NAME."/scripts/CronEnvironnement.php";
	}
	error_reporting( E_ALL ^ E_NOTICE );
	$NoteDebug->Affiche = true;
	$NoteDebug->DirectActif( 2 );
    include_once "/home/dirind/www/".$SITE_NAME."/private/exceptionsDetection/derive.fun.php";
    if($ID && ( $NomDerive || $CommDerive || $ReqAcs || $Spec ) ) {
		// informations
		echo SaveInfos($ID , rawurldecode($NomDerive), rawurldecode($CommDerive), rawurldecode($ReqAcs), rawurldecode($Spec),  $modifDemande );
	}
	elseif( $id_d && $Section && $Condition ) {
		// création
		echo CreerRequete( rawurldecode($Section), rawurldecode($Condition), $id_d );
	}
	elseif( isset($Modif) ) {
		// modification
		echo SaveModif( $ID , $Modif );
		
	}
	elseif( $ID && isset($RequeteDerive) && isset($ChampDerive) ) {
		// Mise a jour pour l'automate
		echo AutoMaj( $ID , rawurldecode($RequeteDerive) , rawurldecode($ChampDerive) );
	}
	elseif( $ID && $RemizEnJeu ) {
		// Remise en jeu : Ordre ne sera plus 0
		echo RemiseEnJeu( $ID );
		
	}
	elseif( $ID && $ReActive ) {
		// ReActivation : Etat sera on en gardant l'ordre
		$retour = ReActive( $ID );
		if(!$boucle){
    		$liste_serveurs = array("directindustry","nauticexpo","archiexpo");
    		foreach($liste_serveurs as $nom_site){
                if($nom_site != strtolower($SITE_LABEL)){
                    if($SITE_NAME!="www"){
                        $prefix = $SITE_NAME;
                    }
                    else {
                        $prefix = "admin";
                    }
    		        $retourArr = file("http://$prefix.".$nom_site.".com/restricted/detecter_derives.base.php?ID=".$ID."&ReActive=ok&boucle=1");
    		        $retour = $retour && $retourArr[0];
    		    }
    		}
		}
		echo $retour;
	}
	elseif( $SUPP_REQ && is_numeric($SUPP_REQ) ) {
		// Suppression
		echo SupprimerRequete( $SUPP_REQ );
	}
	elseif( $FAIRE_REQ ) {
		// enregistre juste un champ
		echo faireEnreg( $FAIRE_REQ , $valChamp , $IDreq );
	}
	elseif( $pattern && $ch_site) {
		include "/home/dirind/www/".$SITE_NAME."/restricted/FicheSociete_TabLangues.php";
		// derive_dico
		$tab_pattern=explode(",",$pattern);
		foreach($tab_pattern as $patt){
			$q = " select ID ";
			for($j=0;$j<count($tab_langues);$j++){
				$q .= " , ".$ch_site."_".$tab_langues[$j]." as ".$tab_langues[$j].", instr(".$ch_site."_".$tab_langues[$j].",'".$patt."') as ".$tab_langues[$j]."Pos ";
			}
			$q .= " from Dico where ( 0 ";
			for($j=0;$j<count($tab_langues);$j++){
				$q .= " OR instr(".$ch_site."_".$tab_langues[$j].",'".$patt."') ";
			}
			$q .= " ) ";
			$q .= " order by ID ";
			$r = mysql_load_balanced_query($q);
			while($r && $d = mysql_fetch_assoc($r)){
				echo "<tr>";
				echo "<td>".$d["ID"]."</td>";
				for($j=0;$j<count($tab_langues);$j++){
					if( $d[$tab_langues[$j]."Pos"] ) {
						$txt = nl2br(htmlentities($d[$tab_langues[$j]], ENT_COMPAT, PROJECT_CHARSET));
						$txt = preg_replace("/" . $patt . "/","<font size=3 color='red'><b>".$patt."</b></font>",$txt);
					}
					else{
						$txt = "OK";
					}
					echo "<td style='line-height:12px; border:1px solid #DEDEDE; padding:4px;'>".$txt."</td>\n";
				}
				echo "<td><input type='button' onClick='go_to_dico(".$d["ID"].")' value='GO'></td></tr>\n";
			}
		}		
	}
	else {
		echo "Pas_d'enreg_effectué : ".$_SERVER['REQUEST_URI']."<br>\n";
	}
?>

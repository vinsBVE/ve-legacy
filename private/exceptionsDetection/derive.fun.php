<?php

/**
 * @addtotheme detection_derives detection des derives
 * fonctions communes aux différents scripts
 */
require_once VE_COMMONS_CONFIG_PATH . "enums/SiteEnum.class.php";
include_once ("/home/dirind/www/".$SITE_NAME."/restricted/FicheSociete_TabLangues.php");

$sites = array("di","ne","ae","me","ag","ar");

$bd_access_marseille = array("di"=>"DirectIndustryDonnees","ne"=>"NauticExpoDonnees","ae"=>"ArchiExpoDonnees","me"=>"MedicalExpoDonnees","ag"=>"AgriExpoDonnees","ar"=>"AeroExpoDonnees");

/**
 * Enregistre le nombre de groupes de dérives
 * @param integer $id         identifiant du test
 * @param integer $countError nombre de dérives
 *
 * @return void
 */
function set_tout_ok($id, $countError) {
	$q = "Update DetecterDerives Set Statut='{$countError}', DateTraitement = NOW() Where ID='{$id}' ";
	$r = mysql_load_balanced_query($q);
	flush();
}

function check_email($m) {
	if(!$m) return false;
	$m = preg_split("/[,;]/",$m);
	for($j=0;$j<count($m);$j++){
		if( $m[$j] && !preg_match("/^[a-zA-Z0-9_\.-]+@[a-zA-Z0-9\.-]+\.[a-zA-Z]{2,4}$/",trim($m[$j])) ){
			return false;
		}
	}
	return true;
}

////////////////////////////////////////////
//IGNORE LIST MANAGEMENT
////////////////////////////////////////////

function ignoreListLoad( $id , $nb_elem = 0) {
	$sql = "Select Exception From DetecterDerives Where ID='".$id."' ";
	$r = mysql_load_balanced_query($sql);
	if($r && mysql_num_rows($r) ) {
		list( $tmp ) = mysql_fetch_array($r);
		if (mb_strpos($tmp,'§§', 0, PROJECT_CHARSET) !== FALSE) {
			$array = explode('§§',stripslashes($tmp));
			foreach( $array as $k => $val ) {
				if(!$val) unset( $array[$k] );
				else {
					$tmp = explode('§!§',$array[$k]);
					if( $nb_elem && is_numeric($nb_elem) ) {
						foreach($tmp as $i => $val) {
							if($i>$nb_elem) unset($tmp[$i]);
						}
						$array[$k] = $tmp;
					}elseif(!$nb_elem) {
						$array[$k] = $tmp[0];
					}
				}
			}
			return $array;
		}else return array($tmp);
	}else {
		return array();
	}
}

/**
 * Enter description here...
 *
 * @param int $id exception's ID
 * @param array $vals , en mode text plusieurs info pour chaque entrée utilisé §!§  : info1§!§info2 ...
 * @return execution ignoreListSave
 */
function ignoreListAddValue($id, $vals) {
	$tab = ignoreListLoad( $id , "all");
	foreach( $vals as $val ) {
		if(!in_array($val,$tab)){ //added by THIN for REDMINE ISSUE # 408 -- to filter the unique IDs when added the IDs into Exception List
			array_push( $tab, $val );
		}else{
			return;
		}
	}
	return ignoreListSave( $tab , $id );
}

function ignoreListSave( $tab, $id ) {
	if( is_array($tab) ) {
		foreach( $tab as $j => $test ){
			if(!$test) unset($tab[$j]);
		}
		$val = join('§§',$tab);
	}
	else $val = $tab;
	$sql = "Update DetecterDerives Set Exception='".addslashes($val)."' Where ID='".$id."' ";
	$r = mysql_load_balanced_query($sql);
	return($r?'1':'0').$sql." ".mysql_error();
}

function ignoreListRemoveValue($id , $list ) {
	$tab = ignoreListLoad( $id , "all");
	if( !is_array($list) ) {
		$list = array( $list );
	}
	foreach( $list as $k => $num ) {
		unset($tab[$num]);
	}

	return ignoreListSave( $tab , $id );
}

/**
 * Displays the ignore list associated with an exception script
 *
 * @param int $ID : exception's ID
 * @param unknown_type $param :
 *  - soit array(table, référent (ID ou autre ce qui sera en table derive champ exception) ,  liste des champs de la base et du tableau )  (mode base)
 *  - soit string champ§§champ ... format de restitution mais aussi de la sauvegarde (mode text)
 *  .
 * @param array $func liste des fonctionnalitées pour la resitution (lien, bouton) array( Champ=>array("href"=>lien) , champ2=>array(button=>lien) )
 * particularité : %%1%% récupére le premier (indice 0) des champs donc /r/page.php?param1=%%1%%&param2=%%2%% sera interpreté
 * @param array $defaut dans le cas de plusieurs champs, en cas de non définition valeur par défaut pouvant etre spécifié array(2=>"En")
 * @param string $grpSelonParam permet de grouper (grp) des lignes en fonction du contenu de la colonne désignée par ce paramètre;
 * on reprend une des colonnes désignées dans le paramètre $param.
 * @param string $grpVideSignifieTous dans le cas du groupage, un champ vide signifie que l'exception est affichée dans toutes les tables des groupage
 * @return code html par echo sortie direct
 */
function ignoreListDisplay( $ID , $param , $func = false , $defaut = false , $grpSelonParam = false, $grpVideSignifieTous = false, $changeStyle=false) {
	$funcAttr = array( array("href","onclick","target","style") , array("buttton"));

	$tab = ignoreListLoad($ID,"all"); // on obtient un tableau d'exceptions
	if( count($tab) && !empty($tab[0])  ) {
		if( is_array($param) ) {
			$table = $param[0];
			$champ = $param[1];
			$champs = explode("§",$champ);
			$champ = join(", ", $champs);
			$vals = array();
			$sql = " Select ".(isset($param[2])&&$param[2]?$param[2]:'ID').", ".$champ." From ".$table." Where ID in ('".join("', '",$tab)."') ";
			$req = mysql_load_balanced_query($sql);
			while( $req && $values = mysql_fetch_row($req) ) {
				$vals[ $values[0] ] = $values;
			}
		}else {
			$champs = explode("§",$param);
		}

		$affichageDataArr=array();
		if($grpSelonParam) {
			$arrayFlipTempo=array_flip($champs);
			$indexColGroupage=$arrayFlipTempo[$grpSelonParam];
		}

		foreach( $tab as $i => $v ) {
			if( isset($vals) ) {
				$row = $vals[$v];
			}else {
				$row = explode('§!§',$v);
				if($defaut) {
					foreach( $defaut as $j => $def ) {
						if( !isset($row[$j])) $row[$j] = $def;
					}
				}
				if( isset($defaut["pad"])) {
					$row = array_pad($row, count($champs) , "Toutes");
				}
			}
			if($row) {
				$lignePourAffichage="	    <tr id='except_".$ID."_".$i."'>\n";
				foreach( $champs as $k => $ch ) {
					if($ch!==$grpSelonParam) {
						$lignePourAffichage.="<td>";
						if( isset($func[$ch]) ){
							$lignePourAffichage.="<a ";
							foreach( $funcAttr[0] as $fc ) {
								if( isset($func[$ch][$fc])) {
									$valfc = $func[$ch][$fc];
									foreach( $champs as $pos => $chp ) {
										$valfc = str_replace("%%".($pos+1)."%%",$row[$pos], $valfc);
									}
									$lignePourAffichage.=$fc.'="'.$valfc.'"';
								}
							}
							$lignePourAffichage.=">";
							$fermeA = true;
						}else $fermeA = false;
						$lignePourAffichage.=$row[$k];
						if( $fermeA  ){
							$lignePourAffichage.="</a>";
						}
					    $lignePourAffichage.="</td>";
					}
				}
				$lignePourAffichage.="      <td align='center'><input type='checkbox' name='unexcept[]' value='".$i."' /></td></tr>\n";

			    if($grpSelonParam) {
					if(!isset($row[$indexColGroupage])) {
						if($grpVideSignifieTous) {
                            $row[$indexColGroupage]="Toutes";
						} else {
                            $row[$indexColGroupage]="indefini";
					    }
					}
	                $affichageDataArr[$row[$indexColGroupage]][$i]=$lignePourAffichage;
			    } else {
			    	$affichageDataArr["main"][$i]=$lignePourAffichage;
			    }
			}
		}
		if(isset($affichageDataArr["Toutes"])) {
            $nbGroupes=count($affichageDataArr)-1;
        } else {
            $nbGroupes=count($affichageDataArr);
        }

       	echo "  <form action='#' method='get' name='unexcept_".$ID."' id='unexcept_".$ID."'>\n";
        echo "  <table cellpadding=3 cellspacing=1 border='0'>\n";
        //------------Le titre
        echo "      <thead<tr><th colspan='".$nbGroupes."' align='center'> &nbsp; Les Exceptions &nbsp; </th></tr>\n";
        //------------Les titres des groupes s'ils sont gérés
        if($grpSelonParam) {
	        echo "      <tr>\n";
	        foreach($affichageDataArr as $groupe => $affichageGroupeArr) {
	        	if($groupe != "Toutes") {
	        	   echo "          <th align='center'> &nbsp; ".$grpSelonParam."= ".$groupe."&nbsp; </th>\n";
	        	}
	        }
            echo "      </tr>\n";
        }
        echo "      </thead>";
        //------------Les entêtes
        echo "      <tbody><tr>\n";
        foreach($affichageDataArr as $groupe => $affichageGroupeArr) {
        	if($groupe != "Toutes") {
        		echo "<td style='vertical-align: top;'>";
        		echo "    <table cellpadding=3 cellspacing=1 border='0'>";
                echo "    <thead><tr>";
                foreach( $champs as $ch ) {
                    if($ch!==$grpSelonParam) {
                       echo "<th>".$ch."</th>";
                    }
                }
                echo '<th><a style="cursor:pointer;" onclick="'."select_all('unexcept_".$ID."');".'" title="selectionner tous">Selec</a></th>'."\n";
                echo "    </tr></thead>";
                echo "    <tbody>";
                foreach($affichageGroupeArr as $lignePourAffichage) {
                    echo($lignePourAffichage);
                }
                echo "    </tbody>";
                echo "    </table>";
        		echo "</td>";
        	}
        }

        echo "      </tr></tbody>\n";
        //-------------Le pied de table
        echo "<tfoot><tr><th colspan='".$nbGroupes."' align='center'><input id='ignoreListManagerButton' type='button' name='unexcept_".$ID."' onclick=\"unexcept('".$ID."');".( $changeStyle ? "changeDisplay('".$ID."');" : "")."\" value='Annuler les exceptions sélectionnées' /></th></tr></tfoot>\n";
		echo "	</table>\n";
		echo "	</form>\n";
		}
}





//////////////////////////////////////////////
//			GESTION DES INFORMATIONS		//
//////////////////////////////////////////////

function faireEnreg( $ch , $val , $id ) {
	$sql = "UPDATE DetecterDerives Set ".$ch."='".$val."' Where ID='".$id."' ";
	$r = mysql_load_balanced_query($sql);
	return($r?'1':'0').mysql_error();
}

function faireEnregMulti( $param ) {
	global $SITE_NAME;
	$urlParam = false;
	foreach( $param as $var => $val ) {
		$urlParam.= ($urlParam?"&":"?").$var."=".addslashes($val);
	}
	ob_start();
    foreach (SiteEnum::getAllSites() as $siteName) {
        $hostname = Application::getIocComponent('UrlHelper')->getDefaultHostForSiteName($siteName);
        $url = "https://" . $SITE_NAME . "." . $hostname . "/restricted/detecter_derives.base.php" . $urlParam;
        $out = file($url);
        var_export($out, true);
    }
    $info = str_replace( array("Array","(",")","[","]","\n","\r","\t","=>","[0]"), "" , ob_get_clean() );

	$tmp = str_replace(" ","",$info);
	return $info;
}

function RecupDef( $ID ) {
	$sql = "Select Ordre, Section From DetecterDerives Where ID='".$ID."' ";
	$rr =mysql_load_balanced_query($sql);
	return mysql_fetch_array($rr);
}

function RecupInfos( $ID ) {
	$sql = "Select NomDerive, Commentaire, RequeteAccess, specifique, modification From DetecterDerives Where ID='".$ID."' ";
	$rr = mysql_load_balanced_query($sql);
	$data = mysql_fetch_array($rr);
	return $data;
}

function SaveInfos( $ID, $nom, $com, $acs, $spec, $modif ) {
	if(!$modif) $modif = '0';
	else $modif = '1';
	$sql = "Update DetecterDerives Set ";
	$deb = "";
	if( $nom != -1 ) {
		$sql.= $deb." NomDerive='".addslashes($nom)."' ";
		$deb = ",";
	}
	if( $com != -1 ) {
		$sql.= $deb." Commentaire='".addslashes($com)."' ";
		$deb = ",";
	}
	if( $acs != -1 ) {
		$sql.= $deb." RequeteAccess='".addslashes($acs)."' ";
		$deb = ",";
	}
	if( $deb ) {
		$sql.= $deb." DateMajInfo=NOW() ";
	}
	$sql.= $deb."modification='".$modif."' , specifique='".$spec."'  Where ID='".$ID."' ";
	$r = mysql_load_balanced_query($sql);
	return( $r?"1":"0").mysql_error();
}



////////////////////////////////////////////
//				Gestion de la gazette						//
////////////////////////////////////////////

function RecupModif( $ID ) {
	$sql = "Select modification , DateModif , DateMajInfo , DateCrea From DetecterDerives Where ID='".$ID."' ";
	$rr = mysql_load_balanced_query($sql);
	return mysql_fetch_array($rr);
}

function SaveModif( $id , $modif ) {
	$sql = "Update DetecterDerives Set modification = '".$modif."' , DateModif=".( !$modif?"''":"NOW()" )." ";
	$sql.= "Where ID='".$id."' ";
	$rr = mysql_load_balanced_query($sql);
	return( $rr?"1".mysql_error():0);
}

function ReActive( $IDderive ) {
	$sql = "Update DetecterDerives Set Etat='on' , DateMajInfo=NOW() Where ID='".$IDderive."' ";
	$rr = mysql_load_balanced_query($sql);
	if($rr) return "1";
	return( "0".mysql_error() );
}

function RemiseEnJeu( $IDderive ) {
	$sql = "Select Section From DetecterDerives Where ID='".$IDderive."' ";
	list( $section ) = mysql_fetch_array(mysql_load_balanced_query($sql));
	if( $section) {
		$sql = "Select MAX( Ordre ) as position From DetecterDerives Where Section='".$section."' ";
		list( $position ) = mysql_fetch_array(mysql_load_balanced_query($sql));
		if( $position ) {
			$sql = "Update DetecterDerives Set Ordre='".($position+1)."' Where ID='".$IDderive."' ";
			$rr = mysql_load_balanced_query($sql);
			if($rr) return 1;
		}
	}
	return( "0".mysql_error() );
}

function IsNewInfos( $timeMaj , $timeCrea , $Gazette = false ) {
	$sql = "Select * From DetecterDerives Where DateMajInfo>'".date("Y-m-d H:i:s",$timeMaj)."' AND ( DateCrea<'".date("Y-m-d H:i:s",$timeCrea)."' Or DateCrea is null ) And Ordre".($Gazette?'':'!')."=0 ";
	$rr = mysql_load_balanced_query($sql);
	if( $rr && mysql_num_rows($rr) ) {
		$info = false;
		while( $rr && $data = mysql_fetch_assoc($rr ) ) {
			$info.= ($info?"§!§":"").$data['Section']."_".$data['ID']."_".$data['Ordre']."§".stripslashes($data['NomDerive']."§".$data['Commentaire']."§".$data['RequeteAccess'])."§".$data['Etat'];
		}
		return $info?'1§!§'.strtotime(" NOW() ").'§!§'.$info:'0'.$sql." ".mysql_error();
	}
	return '0'.$sql." ".mysql_error();
}

function ListeNews( $type ) {
	$sql = "Select * From DetecterDerives Where ";
	if( $type ) {
		switch( $type ) {

			case 'modif' :
				$sql.= " modification='1' AND Ordre>0 AND Etat='on' ";
				$ord = ", DateModif";
			break;

			case 'hsmodif' :
				$sql.= " (modification='1' AND Ordre=0 ) OR ( Etat!='on' AND Ordre>0)";
				$ord = ", DateMajInfo";
			break;

			case 'hs' :
				$sql.= " Ordre=0 AND modification!='1' ";
				$ord = ", DateMajInfo";
			break;
		}
	}else {
		return( array() );
	}
	$sql.= " Order By DateCrea ".$ord." DESC";
	$rrr = mysql_load_balanced_query($sql);
	return array( $rrr , $rrr?mysql_num_rows($rrr):0 );
}



////////////////////////////////////////////
//				Gestion de l'automate						//
////////////////////////////////////////////

function AutoMaj( $idd , $requete , $champs ) {
	if (!$requete || ( mb_strpos("delete", mb_strtolower($requete, PROJECT_CHARSET), 0, PROJECT_CHARSET) === FALSE && mb_strpos("update", mb_strtolower($requete, PROJECT_CHARSET), 0, PROJECT_CHARSET)===false && mb_strpos("insert", mb_strtolower($requete, PROJECT_CHARSET), 0, PROJECT_CHARSET) === FALSE)) {
		$sql = "Update DetecterDerives Set AutoRequete='".addslashes( stripslashes( $requete ))."' , ListeChamps='".addslashes( stripslashes($champs))."' Where ID='".$idd."' ";
		$rrr = mysql_load_balanced_query($sql);
		return( "1".mysql_error() );
	}
	return false;
}

function AutoInfo( $idd ) {
	$sql = "Select AutoRequete , ListeChamps From DetecterDerives WHere ID='".$idd."' ";
	$rr = mysql_load_balanced_query($sql);
	$ret = ( $rr ? mysql_fetch_array($rr) : mysql_error() );
	return $ret;
}



////////////////////////////////////////////
//				CREER UNE ENTREE EN BASE				//
////////////////////////////////////////////

function CreerRequete( $section, $onof , $idd=false) {
	if(!$idd) {
		$sql_new = "Select Max(ID) From DetecterDerives ";
		$rnew = mysql_load_balanced_query($sql_new);
		if($rnew) {
			list( $idd ) = mysql_fetch_array($rnew);
			$idd++;
		}
	}
	if( $section && $onof && $idd ) {
		$sql_ord = "Select count(ID) From DetecterDerives Where Section = '".$section."' And Ordre>0 ";
		$r = mysql_load_balanced_query($sql_ord);
		if($r) {
			list( $pos_in ) = mysql_fetch_array($r);
			if( $pos_in ) {
				$pos_in++;
				$sql = "INSERT INTO DetecterDerives ( ID, Section, Etat, Ordre, DateCrea ) VALUES ( '".$idd."' , '".$section."' , '".$onof."' , '".$pos_in."' , NOW() ) ";
				$rr = mysql_load_balanced_query($sql);
				if($rr && $idd) {
					return $idd;
				}else return $sql."<br>\n".mysql_error();
			}else return "pas d'ordre positif :: '".$pos_in."'\n";
		}else return $sql_ord."<br>\n".mysql_error();
	}else return "manque d'information pour créer la requête\n";
}

function SupprimerRequete( $idd ) {
	if( $idd ) {
		list( $ord , $sec ) = RecupDef($idd);
		$sql_supp = "Delete From DetecterDerives Where ID='".$idd."' ";
		$r = mysql_load_balanced_query($sql_supp);
		if($r && $sec && $ord ) {
			$sql_maj = "Update DetecterDerives Set Ordre=Ordre-1 Where Section='".$sec."' AND Ordre>".$ord." ";
			$r = mysql_load_balanced_query($sql_maj);
			return "1";
		}else return $r?"1":"0";
	}else return "0";
}


function PrepaRequetes() {
	global $config_test, $script_deriv, $param_deriv, $range_derive, $date_traitement, $deriv_comm, $info_deriv;
	echo "<center style='background-color:#000000; font-size:11px; color:#FF3333;'>";
	$relance = false;

	// on prend le pool des requetes hors jeu => lesquels sont réactivables
	$qq = "select ID, Section, NomDerive, AutoRequete, Listechamps From DetecterDerives Where Ordre = 0 ";
	$rr = mysql_load_balanced_query($qq);
	while( $rr && list( $id_der , $section , $nom,  $reqA , $chA ) = mysql_fetch_array($rr) ) {
		// on vérifie soit un script soit les infos automates
		if( ( $script_deriv[$id_der] && file_exists("exceptionsDetection/".$script_deriv[$id_der]) ) || ( $reqA && $chA ) ) {
			$sql = "Select max(Ordre) as ord From DetecterDerives Where Section='".$section."' ";
			$rrr = mysql_load_balanced_query($sql);
			list( $ord ) = mysql_fetch_array($rrr);

			$sql = "Update DetecterDerives Set Ordre='".($ord+1)."' Where ID='".$id_der."' ";
			mysql_load_balanced_query($sql);
			$relance.= "Activation de la requete ".$id_der."(".$section.") = ".$nom.".<br>\n";
		}
	}

	// on reprend le pool pour vérifier les ordres (sinon js HS)
	$q = "
		SELECT
			ID,
			DateTraitement,
			CONCAT(UPPER(LEFT(Section, 1)),LOWER(RIGHT(Section,LENGTH(Section) - 1))) AS Section,
			Ordre,
			Etat,
			Commentaire,
			NomDerive,
			AutoRequete,
			ListeChamps
		FROM
			DetecterDerives
		WHERE
			Ordre IS NOT NULL
			AND Ordre > 0
		ORDER BY
			Section ASC,
			Ordre ASC";
	$r = mysql_load_balanced_query($q);

	// on recupére les derives ayant un ordre de liste
	$err = false;
	$memo_ord = array("Manuel"=>0,"Auto"=>0);
	while($r && list($id,$date, $typ, $place, $stat, $comm , $titre, $AutoReq, $AutoCh)=mysql_fetch_row($r)){
		// il n'y a pas 1 d'écart entre deux dérives
		if( $place-$memo_ord[$typ]!=1 && $place>0) {
			// moins de 1
			if( $place-$memo_ord[$typ]<1) {
				if($place-$memo_ord[$typ]==0) $aj = 1;
				else $aj = -($place-$memo_ord[$typ]-1);
				$place+=$aj;
				$secu = "Update DetecterDerives Set Ordre='".$place."' Where ID='".$id."' ";
				$rs = mysql_load_balanced_query($secu);
				if($config_test) echo $secu.($rs?" FAIT ":mysql_error())."<br>\n";
			}
			// plus de 1
			elseif( $place-$memo_ord[$typ]>1 ) {
				$place-=($place-$memo_ord[$typ]-1);
				$secu3 = "Update DetecterDerives Set Ordre='".$place."' Where ID='".$id."' ";
				$rs3 = mysql_load_balanced_query($secu3);
				if($config_test) echo $secu3.($rs3?" FAIT ":mysql_error())."<br>\n";
			}
			// autre
			else {
				$err.= "même place : ".$typ." ".$place." (id=".$id.") <br />\n";
			}
		}

		// attribution du protoype si définion par Automate
		if( $AutoReq && $AutoCh ) {
			$script_deriv[$id] = "derives_prototype.php";
			$param_deriv[$id] = "?ID=".$id;
		}

		// verification d'exploitation : mise hors jeu des non scripts
		if( !isset($script_deriv[$id]) || empty($script_deriv[$id]) || !file_exists("exceptionsDetection/".$script_deriv[$id]) ) {
			$err.= "Requete ".$id." mal configuré manque script ou info => mise en attente avec Ordre=0 (identique creation)<br />\n";
			$secu1 = "Update DetecterDerives Set Ordre=0 , DateModif=NOW() Where ID='".$id."' ";
			mysql_load_balanced_query($secu1);
			$secu2 = "Update DetecterDerives Set Ordre=Ordre-1 Where Ordre>'".$place."' And Section='".$typ."' ";
			mysql_load_balanced_query($secu2);
		}
		// Ok c bon on prend
		else {

			$date_traitement[$id] = $date;
			$range_derive[$typ][$place] = array( $id, $stat );
			$memo_ord[$typ] = $place;
			/*
			 * Ticket : #2601
			 * Sujet  : Interface de détection des dérives - Le cadrage sur FF ne fonctionne pas
			 *
			 * Auteur : Camille ATTIA
			 * Date   : 27.08.2008
			 *
			 * Code PHP clarifié et ré-indenté.
			 */

			// Remplacement de la balise <br> par <br/>
			// Ajout de :
			//    &
			//    <
			//    >
			$deriv_comm[$id] = str_replace(array('&', '"', '<', '>', "\n"), array('&amp;', '&quot;', '&lt;', '&gt;', '<br/>'), stripslashes($comm));
			$info_deriv[$id] = stripslashes($titre);
		}
	}
	// un afffichage des ID requetes avec log d'erreur et un message comme quoi les ordres sont bloqués
	if($relance) echo "<b>".$relance."</b><br /><br />\n";
	if($err) {
		echo "UN DECALAGE DANS LES ORDRES A EU LIEU <br>Contacter technical@directindustry.com<br /><br />\n";
		if($config_test) echo $err;
		echo "VOUS POUVEZ EFFECTUER LES DERIVES MAIS PAS DE CHANGER LES ORDRES \n";
		echo '<script type="text/javascript" language="javascript">no_change_ordre=true;</script>'."\n";
	}
	echo '</center>'."\n";
}

/**
 * Retourne un tableau où on a remplacé les clés par les valeurs, et les valeurs par un tableau des clés redondantes.
 *
 * @param array $tableau : tableau à traiter
 * @return array : tableau obtenu
 */
function arrayFlipSansPerte($tableau) {
	$returnTab=array();

	foreach($tableau as $cle => $valeur) {
		$nextIndex=0;
        if(isset($returnTab[$valeur])) {
        	$nextIndex=count($returnTab[$valeur])+1;
        }
        $returnTab[$valeur][$nextIndex]=$cle;
	}

	return($returnTab);
}

?>

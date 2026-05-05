<?php
/*This is the ajax script that handles all ajax function call
 * 		1. newex => new exhibition, returns the url var to js to be redirected
 * 		2. autoload => this the auto complete data for our auto complete jquery API
 * 		3. modiftable => returns the html for modifying or adding the RDV
 * We uses a LibSpecialCharReplace.class.php created by Richard to solve the encoding problem when we return data back to js
 *  */
include_once("/home/dirind/www/".Application::getSiteName()."/restricted/lib/LibDate.class.php");
include_once("/home/dirind/www/".Application::getSiteName()."/restricted/lib/LibSpecialCharReplace.class.php");
include_once '/home/dirind/www/'.$SITE_NAME.'/private/salon/SalonRDV.class.php';
$salonRDV = new SalonRDV();
$convert = new LibSpecialCharReplace();

switch($type){
	case "newex":
		$sql = "SELECT a.PWD, a.RefFiche
		FROM " . Application::getContextBean()->getPrefixDatabaseData() . ".Annonceurs a
		WHERE a.RefFiche = ".$arg;
		$res = mysql_load_balanced_query($sql);
		$row = mysql_fetch_assoc($res);
		echo Application::getSiteName()."-".Application::getSiteLabel()."-".$row['RefFiche']."-".$row['PWD'];
	break;
	case "autoloadSociete":
		$sql = 'SELECT NomSociete,RefFiche FROM ' . Application::getContextBean()->getPrefixDatabaseData() . '.Annonceurs';
		$res = mysql_load_balanced_query($sql);
		if($res){
			while($row = mysql_fetch_assoc($res)){
    					if(trim($row['RefFiche'])!="") {
        					$returnArr[]=$row['NomSociete'];
        				}
    				}
		}else{
			die(mysql_error());
		}
		if(!empty($returnArr)){
		$rs = array_unique($returnArr);
		$rs = array_values($rs);
		$return = implode("~:~",$rs);
		echo $return;
		}else{
			echo "";
		}
	break;
	case "autoloadSalon":
		$sql = 'SELECT DISTINCT nom FROM Salon WHERE';
		if(!empty($arg1)){
			$sql.=' dateDebut LIKE \''.$arg1.'%\'';
		}else{
			$sql.=' dateDebut > now()';
		}
		if(!empty($arg)){
				$sql.=' AND pays = '.$arg.' ';
		}
	    $sql.= ' ORDER BY nom ASC';
	    $res = mysql_load_balanced_query($sql);
		if($res){
			while($row = mysql_fetch_assoc($res)){
    					if(trim($row['nom'])!="") {
        					$returnArr[]=($row['nom']);
        				}
    				}
		}else{
			die(mysql_error());
		}
		if(!empty($returnArr)){
		$rs = array_unique($returnArr);
		$rs = array_values($rs);
		echo $rs = implode("~:~",$rs);
		}else{
			echo "";
		}
	break;
	case "modifTable":
		$results = array();
		$sql = 'SELECT
						s.ID,
						s.nom,
						s.pays,
						s.ville,
						s.dateDebut,
						s.dateFin,
						a.RefFiche,
						a.NomSociete,
						a.RefPaysMM,
						a.MrMme4,
						a.Nom4,
						a.PreNom4,
            			a.RefPaysMM,
						sr.dateRDV,
						sr.heureRDV,
						sr.telephone,
						sr.commentaire,
            			a.RefFiche,
						c.C_FR As SalonPays
				 FROM	common.Country c,' . Application::getContextBean()->getPrefixDatabaseData() . '.Annonceurs a,SalonParticipation sp
         				LEFT JOIN Salon s ON sp.idSalon = s.ID
         				LEFT JOIN SalonRDV sr ON sp.idsalonparticipation = sr.idsalonparticipation
         		 WHERE
         		 a.RefFiche = sp.refSociete
         	     AND c.ID = s.pays
         		 AND sp.idsalonparticipation ='.$arg.'
         		 GROUP BY sp.idsalonparticipation
         		 ';
				$res = mysql_load_balanced_query($sql);
				if($res){
					$html = "<table>";
				while($row = mysql_fetch_assoc($res)){
						$results=$row;
					}
				$sql = 'SELECT C_Fr FROM common.Country WHERE ID = '.$results['RefPaysMM'];
				$res = mysql_load_balanced_query($sql);
				if($res){
					while($row = mysql_fetch_assoc($res)){
					$results["AnPay"] = $row['C_Fr'];
					}
					}
				}else{
					die(mysql_error());
				}
				list($y,$m,$d) = preg_split('/[\/.-]/', $results['dateDebut']);
				$trtDateDebut = $d.'-'.$m.'-'.$y;
				list($y,$m,$d) = preg_split('/[\/.-]/', $results['dateFin']);
				$trtDateFin = $d.'-'.$m.'-'.$y;
				if(isset($results['dateRDV'])){
					list($y,$m,$d) = preg_split('/[\/.-]/', $results['dateRDV']);
					$trtDateRDV = $d.'/'.$m.'/'.$y;
				}
	$html ='
			<table width="100%">
				<tr>
					<td class="modif"><u><b>Infos Salon</b></u></td><td align="right" class="modif"><u><b>Infos Societe</b></u></td>
				</tr>
				<tr>
					<td class="modif"><img src="/images_'.Application::getSiteId().'/salon/salon-p/W'.$results['ID'].'.gif" ></td><td align="right" class="modif"><img src="'.LibUrl::getUrlCompanyLogo('p',$results['RefFiche']).'"></td>
				</tr>
				<tr>
					<td id="mNom" class="modif">'.$convert->specialCharReplace($results['nom']).'</td><td class="modif" id="mNomSociete" align="right">'.$convert->specialCharReplace($results['NomSociete']).'</td>
				</tr>
				<tr>
					<td id="mVille" class="modif">'.$convert->specialCharReplace($results['ville']).'('.$convert->specialCharReplace($results['SalonPays']).')</td><td class="modif" id="mCountry" align="right">('.$convert->specialCharReplace($results['AnPay']).')</td>
				</tr>
				<tr>
					<td id="mDateDebut" class="modif">'.$convert->specialCharReplace(LibDate::simpleTranslatedDate($results['dateDebut'],"Fr")).'</td><td class="modif" id="mStatucom" align="right">'.$convert->specialCharReplace($results['MrMme4']).' '.$convert->specialCharReplace($results['Nom4']).' '.$convert->specialCharReplace($results['PreNom4']).'</td>
				</tr>
				<tr>
					<td id="mDateFin" class="modif">'.$convert->specialCharReplace(LibDate::simpleTranslatedDate($results['dateFin'],"Fr")).'</td><td class="modif" align="right">&nbsp</td>
				</tr>
			</table>
			<table width="350px" cellspacing="10" id="modtbl">
				<tr>
					<td align="right">Date:</td><td><input type="text" value="'.$trtDateRDV.'" id="dateRDV" name="dateRDV"><span style="font-weight:normal">&nbsp;(JJ/MM/AAAA)</span></td>
				</tr>
				<tr>
					<td align="right">Heure:</td><td><input type="text" value="'.$results['heureRDV'].'" id="heureRDV"name="heureRDV"></td>
				</tr>
				<tr>
					<td align="right">Telephone:</td><td><input type="text" value="'.$results['telephone'].'" id="telephone" name="telephone"></td>
				</tr>
				<tr>
					<td align="right">Commentaire:</td><td><textarea id="commentaire" name="commentaire">'.$results['commentaire'].'</textarea></td>
				</tr>
			</table>
			<table width="100%">';
	if(isset($results['commentaire'])||isset($results['telephone'])||isset($results['heureRDV'])||isset($results['dateRDV'])){
		$html.='
			<tr>
			<td align="right">
			<input type="button" name="delete" value="Supprimer" onclick="actionbtn(\'delete\');"></td>
			<td align="center"><input onclick="actionbtn(\'update\');"name="update" id="update" type="button" value="Modifier"></td>
			<td><input type="button" name="cancelk" value="Annuler" onclick="cancelbtn();"></td>
			</tr>';
	}else{
		$html.='
			<tr>
			<td align="center" colspan="3">
			<input type="button" name="Add" value="Ajouter" onclick="actionbtn(\'add\');">
			<input type="button" name="cancelk" value="Annuler" onclick="cancelbtn();">
			</td>
			</tr>';
	}
			$html.='</table>
			<input type="hidden" name="dateDebut_num" id="dateDebut_num" value="'.$trtDateDebut.'">
			<input type="hidden" name="dateFin_num" id="dateFin_num" value="'.$trtDateFin .'">
			<input type="hidden" name="idsalonparticipation" id="idsalonparticipation" value="'.$arg.'">
			';
			echo($html);
			break;
	case"add":
		$rdvArray = array();
		$rdvArray["dateRDV"] = treatDate($dateRDV);
        if(!empty($heureRDV)){
            $rdvArray["heureRDV"] = $heureRDV;
        }
		if(!empty($telephone)){
            $rdvArray["telephone"] = $telephone;
        }
        if(!empty($commentaire)){
            $rdvArray["commentaire"] = $commentaire;
        }
		 $rdvArray['idsalonparticipation'] = $idsp;
		if($salonRDV->add($rdvArray)){
			$rdvArray["dateRDV"] = $dateRDV;
			array_pop($rdvArray);
			$res = 'true';
			foreach($rdvArray as $key=>$value){
				$res.='~'.$key."|".$value;
			}
		}else{
			$res = 'false';
		}
		echo $res;
	break;
	case"update":
		$rdvArray = array();
		$rdvArray["dateRDV"] = treatDate($dateRDV);
		$rdvArray["heureRDV"] = $heureRDV;
		$rdvArray["telephone"] = $telephone;
		$rdvArray["commentaire"] = $commentaire;
		$rdvArray['idsalonparticipation'] = $idsp;
		if($salonRDV->update($rdvArray)){
			$rdvArray["dateRDV"] = $dateRDV;
			array_pop($rdvArray);
			$res = 'true';
			foreach($rdvArray as $key=>$value){
				$res.='~'.$key."|".$value;
			}
		}else{
			$res = 'false';
		}
		echo $res;
	break;
	case"delete":
		if($salonRDV->delete($idsp)){
			echo "true";
		}
	break;
}
function treatDate($date){
	$dateArray = explode("/",$date);
	$dateTreated = $dateArray[2]."-".$dateArray[1]."-".$dateArray[0];
	return $dateTreated;
}


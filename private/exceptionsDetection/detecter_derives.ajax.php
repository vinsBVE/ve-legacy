<?php
	include "/home/dirind/www/".$SITE_NAME."/private/exceptionsDetection/derive.fun.php";
	switch( $actionAjax ) {

//////////////////////////
//////	Suppression définitif
		case "supprim" :
		{
			list( $ord , $section ) = RecupDef( $id );
			$info = faireEnregMulti( array("SUPP_REQ" => $id ) );
			if( $info=='1' || $info=='111') {
				echo "1§" . $ord . "§" . mb_strtolower($section);
			}else echo '0'.$info;
		}
		break;

//////////////////////////
///////	Actualisation sans recharge
		case "info" :
		{
			echo IsNewInfos( $timeMaj, $timeCrea , $Gazette );
		}
		break;

//////////////////////////
///////  maj base switch change	depuis plateforme index
		case "maj" :
		{
			$cplt = FALSE;

            $textCleaningHelper = Application::getIocComponent('TextCleaningHelper');
			$type = $textCleaningHelper->ucFirst(mb_strtolower($type, PROJECT_CHARSET));

			if($ch=='Etat') {
				$param = array("FAIRE_REQ"=>"Etat", "valChamp"=>$val , "IDreq"=>$id);
				echo faireEnregMulti( $param );
			}else
			{
				switch($ch) {
					case "Ordre":
					{	// on déplace l'autre
						$sql = "Update DetecterDerives Set ".$ch."='".$old."' Where ID='".$id2."' ";
						$rr = mysql_load_balanced_query($sql);
					}
					break;

					case "Section" :
					{	// on recup les infos en cours
						$sql3 = "Select Ordre,Etat From DetecterDerives Where ID='".$id."' ";
						$rrr = mysql_load_balanced_query($sql3);
						list( $pos , $stat) = mysql_fetch_array($rrr);

						// on met à jour les ordres supérieurs
						if($pos) {
							$sql2 = "Update DetecterDerives Set Ordre=Ordre-1 Where Section='".$old."' And Ordre>".$pos." ";
							$rr = mysql_load_balanced_query($sql2);
						}
						$sql1 = "Select count(ID) From DetecterDerives Where Section='".$val."' And Ordre>0";
						$r = mysql_load_balanced_query($sql1);
						list( $nb ) = mysql_fetch_array($r);
						$cplt = " , Ordre='".($nb+1)."' ";
					}
					break;
				}

				$sql = "Update DetecterDerives Set ".$ch."='".$val."' ".$cplt." Where ID='".$id."' ";
				if( mysql_load_balanced_query($sql) ) {
					echo '1';
				}else{
					echo '0';
				}
			}
		}
		break;

//----- Add Company ID Into Ignore List ------
		case "except" :
		{
			$ignoreList = array();
			array_push($ignoreList,$ignoreID."§!§".$date);
			$ignoreList = array_unique($ignoreList);
			ignoreListAddValue($ID,$ignoreList);
			ignoreListDisplay($ID,"RefFiche",false,false,false,false,true);
		}

///////	Removes data from the ignore list
		case "unexcept" :
		{
			echo ignoreListRemoveValue( $ID , $unexcept );
		}
		break;
	}
?>

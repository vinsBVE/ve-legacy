<?php
include_once('/home/dirind/www/'.$SITE_NAME.'/private/GestionLog.class.php');
include_once('/home/dirind/www/'.$SITE_NAME.'/restricted/lib/PHPExec.class.php');
$olog = new GestionLog();
$ffp = $olog->generateFileFullPath('rotation_catalogue.log','Daily');
$fp = fopen($ffp,"a+");
fwrite($fp,"************* ".date("Y/m/d - H:i:s")." - catalogue $pdf_id *****************\n");
fwrite($fp,"\$ffp = $ffp \n");
$sql_update = "UPDATE PDF SET MoreInfos='Rotation en cours' WHERE ID=$pdf_id";
$res = mysql_load_balanced_query($sql_update);
fwrite($fp,"\t$sql_update\n");
$echec = 0;
$succes = 0;
$pages_traitees = 0;
$pdf_rep = "/home/dirind/www/".$SITE_NAME."/pdf";
$q = "select Pages, IDSociete from PDF WHERE ID=$pdf_id";
$res = mysql_load_balanced_query($q);
fwrite($fp,"\t$q\n");
if($res){
	$nb_res = mysql_num_rows($res);
	if($nb_res==1){
		if($row = mysql_fetch_assoc($res)){
			if( $todo == "rotate_moins" ){
				for($page=1;$page<=$row["Pages"];$page++){
                    foreach (array('b.jpg', '.jpg', 'mg.jpg', 'm.jpg') as $extension) {
                        $url = $pdf_rep."/repository_".$SITE_ID."/".$row["IDSociete"]."/".$pdf_id."_".$page.$extension;
                        $commande = "convert -rotate 270 ".$url." ".$url;
                        $commande_asynchrone = $commande." >/dev/null 2>&1 &";
                        fwrite($fp,"$commande\n");
                        exec($commande);
                        if ($extension == 'b.jpg') {
                            list($width, $height) = getimagesize($url);
                            $q = "UPDATE PDFDetails SET Width = '" . $width. "', Height = '" . $height . "' WHERE IDPDF = '".$pdf_id."' AND Page = '" . $page . "' LIMIT 1";
                            $r = mysql_load_balanced_query($q);
                        }
                    }
					$pages_traitees ++;
				}
			}

			if( $todo == "rotate_plus" ){
				for($page=1;$page<=$row["Pages"];$page++){
                    foreach (array('b.jpg', '.jpg', 'mg.jpg', 'm.jpg') as $extension) {
                        $url = $pdf_rep."/repository_".$SITE_ID."/".$row["IDSociete"]."/".$pdf_id."_".$page.$extension;
                        $commande = "convert -rotate 90 ".$url." ".$url;
                        $commande_asynchrone = $commande." >/dev/null 2>&1 &";
                        fwrite($fp,"$commande\n");
                        exec($commande);
                        if ($extension == 'b.jpg') {
                            list($width, $height) = getimagesize($url);
                            $q = "UPDATE PDFDetails SET Width = '" . $width. "', Height = '" . $height . "' WHERE IDPDF = '".$pdf_id."' AND Page = '" . $page . "' LIMIT 1";
                            $r = mysql_load_balanced_query($q);
                        }
                    }

					$pages_traitees ++;
				}
			}
		}
	}
}
$sql_update = "UPDATE PDF SET MoreInfos='' WHERE ID='$pdf_id'";
$res = mysql_load_balanced_query($sql_update);
fwrite($fp,"\t$sql_update\n");
fclose($fp);
echo "§§$pages_traitees pages traitees\n";
?>

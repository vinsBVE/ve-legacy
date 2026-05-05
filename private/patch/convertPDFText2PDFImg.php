<?php
/*
 * Interface permettant de remplacer une VO par sa version 100% image
 */
include_once('/home/dirind/www/'.$SITE_NAME.'/private/GestionLog.class.php');
include_once('/home/dirind/www/'.$SITE_NAME.'/restricted/lib/PHPExec.class.php');
include_once('/home/dirind/www/'.$SITE_NAME.'/restricted/lib/LibString.class.php');

$gestionLog = new GestionLog();
$originalPDFSaveFolder= $gestionLog->generateFileFullPath('ErrorPDF', 'Permanent');
$tempConvertedPDFFolder = $gestionLog->generateFileFullPath('ErrorPDF', 'Daily');

if(isset($_GET['path'])){
	if(Validator::isValidAbsolutePath($_GET['path'])){
		header("Content-Type: application/pdf;");
	    header("Content-Disposition: inline; filename=converted.pdf");
	    header("Expires: 0");
	    header('Cache-Control: pre-check=0, post-check=0, max-age=0');
		readfile($_GET['path']);
		exit();
	}else{
		die('Bad Path');
	}
}

if(isset($_POST['density']) and isset($_POST['sourceID'])){

	$error = array();
	$filePathPreffix = '/home/dirind/www/'.$SITE_NAME.'/pdf/vo_'.$SITE_ID.'/';
	$saveFolderPath = 
	$sourceID = $_POST['sourceID'];
	$density = $_POST['density'];
	$final = $_POST['final'];
	if(Validator::isValidID($density)){
		if(Validator::isValidID($sourceID)){
			$query = '
				SELECT
					ID,
					IDSociete AS IDSociete
				FROM
					PDF
				WHERE ID = "'.$sourceID.'"
				LIMIT 1';
			$ressource = mysql_load_balanced_query($query);
			if(is_resource($ressource)){
				if(mysql_num_rows($ressource)==1){
					$row = mysql_fetch_assoc($ressource);
					$IDSociete = $row['IDSociete'];
					$IDPDF = $row['ID'];
					$filePath = $filePathPreffix.$IDSociete.'/'.$IDPDF.'_VO.pdf';
					$savedFilePath = $originalPDFSaveFolder.'/S'.$IDSociete.'_P'.$IDPDF.'.pdf';
					if(file_exists($filePath)){
						//On commence par copier le PDF dans son répertoire de sauvegarde (pour pouvoir le reverter)
						if(copy($filePath, $savedFilePath)){
							if(!$final){
								$convertCmd = 'convert -density '.$density.' '.$filePath.' '.$tempConvertedPDFFolder.'/'.$IDPDF.'_VO.pdf';
							}else{
								$convertCmd = 'convert -density '.$density.' '.$filePath.' '.$filePath;
							}
							PHPExec::run( $convertCmd );
							if($final){
								mysql_load_balanced_query('UPDATE PDF SET PDFStatus="AwaitingProcess" WHERE ID="'.$IDPDF.'"');
							}
							
						}else{
							$error[] = 'The copy failed';
						}
					}else{
						$error[] = 'The file doesn\'t exists: '.$filePath;
					}
					
				}else{
					$error[] = 'No PDF for this ID';
				}		
			}else{
				$error[] = 'SQL Error for this request: '.$query;
			}
		}else{
			$error[] = 'Invalid ID format';
		}
	}else{
		$error[] = 'Invalid density format';
	}	
	if(count($error)>0){
		$error = '<div style="color:red">'. implode('<br/>', $error).'</div>';
		$link = '';
	}else{
		$error = '<div style="green">DONE</div>';
		if($final){
			$link = $filePath;
		}else{
			$link = $tempConvertedPDFFolder.'/'.$IDPDF.'_VO.pdf';
		}
		$size = LibString::humanReadableFileSize(filesize($link));
		$link = '<a href="'.$_SERVER['PHP_SELF'].'?path='.$link.'" target="_blank" >Voir le pdf converti ('.$size.')</a>'; 
	}	
}else{
	$density = '125';
	$sourceID = '';
}


?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml" lang="fr" xml:lang="fr">
	<head>
		<meta http-equiv="Content-Type" content="text/html; charset=UTF-8" />
			<title>Convertisseur PDF "Standard" - PDF 100% image</title>
		</head>
	<body>
		<center>
			<?= $error ?>
			<form action="<?= $_SERVER['PHP_SELF'] ?>" method="post">
				<table>
					<tr>
						<td><label for="density">Résolution:</label></td>
						<td><input name="density" type="text" value="<?= $density ?>" /> ppi</td>
					</tr>
					<tr>
						<td><label for="sourceID">IDPDF:</label></td>
						<td><input name="sourceID" type="text" value="<?= $sourceID ?>" /></td>
					</tr>
					<tr>
						<td><label for="test">Ecraser la VO:</label></td>
						<td><input name="final" type="checkbox" /></td>
					</tr>
					<tr>
						<td>&nbsp;</td>
						<td><input type="submit" value="Convert !" /></td>
					</tr>
				</table>
				
			</form>
			<?= $link ?>
		</center>
	</body>
</html>

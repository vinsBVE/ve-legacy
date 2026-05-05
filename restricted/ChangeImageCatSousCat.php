<?php
include_once("/home/dirind/www/".$SITE_NAME."/restricted/waitSearch.class.php");
$waitSearch = new waitSearch("Traitement des images en cours... Veuillez patienter");

$Language = $__GLOB__->GetVar('l');
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Strict//EN"
        "http://www.w3.org/TR/xhtml1/DTD/xhtml1-strict.dtd">
<html xmlns="http://www.w3.org/1999/xhtml" xml:lang="<?php echo $Language ?>" lang="<?php echo $Language ?>">
	<head>
		<title><?php echo $__GLOB__->SITE_NAME() ?></title>
		<meta http-equiv="content-type" content="text/html;charset=<?=PROJECT_CHARSET?>" />
		<meta http-equiv="Content-Style-Type" content="text/css" />
		<?echo $waitSearch->getHtmlHead() ?>
		<style type="text/css">
			html {
				background-color: <?php echo $__GLOB__->SITE_FGCOLOR() ?>;
				font: 12px/180% Arial, Verdana, sans-serif;
			}
			#FormTable {
				width: 100%;
				text-align: left;
				color: #FFFFFF;
			}
			.center {
				text-align: center;
			}
		</style>
	</head>
	<body>
<?php
echo $waitSearch->getHtmlBody();

// Gestion de la réception du formulaire
if(isset($_POST['ImageSubmit'])) {
	include_once('/home/dirind/www/'.$__GLOB__->SITE_NAME().'/private/DiPoPImageNe.class.php');

	$FilePath = '';
	$existe = false;
	// cas d'un upload d'image
	if($_FILES['ImageFile']['error'] == UPLOAD_ERR_NO_FILE) {
        try {
            include_once Application::getPathBeginning() . '/restricted/BackOffice/BClass/Modifiable/BClassProduct.class.php';
            $backProductBean = new BClassProduct($idProd);
            $bigImageBean    = $backProductBean->getMainPicture('g');
            $FilePath        = $bigImageBean->getMediaRepositoryBasePath() . $bigImageBean->getFilePath();
            $existe          = file_exists($FilePath);
        } catch (Exception $e) {
            $existe = FALSE;
        }
	}
	elseif($_FILES['ImageFile']['error'] == UPLOAD_ERR_OK) {
		$FilePath = '/home/dirind/www/'.$__GLOB__->SITE_NAME().'/images_'.$__GLOB__->SITE_ID().'/tmp/'.$Id.'.jpg';
		$existe = move_uploaded_file($_FILES['ImageFile']['tmp_name'], $FilePath);
	}

	// si l'upload a fonctionné ou que l'image existe
	if($existe) {
		$img = new DiPoPImageNe($FilePath);
		if(strcmp($Type, 'Cat') === 0) {
			$img->save_images_categorie($Id);
		}elseif(strcmp($Type, 'CatMc') === 0){
            $img->save_images_categorie_mc($Id);
            $img->save_images_categorie_mpc($Id);
        }else{
            if($img->src_h > $img->src_w){
                echo '<div style="color:#f00;"><b>Image non compatible, vous devez choisir une photo horizontale.</b></div>';
                echo $waitSearch->cacher();
                die;
            }
            $img->save_images_sousCategorie($Id);
        }
		echo '<script type="text/javascript">window.opener = self; self.close()</script>';
	}
	else {
		echo '<center>Une erreur s\'est produite !</center>';
		echo $waitSearch->cacher();
	}
}
// sinon le formulaire de changement de l'image
else {
    $warning = NULL;
	if(isset($souscat_sel) && !empty($souscat_sel)) {
		$Table = 'SousCat';
		$Field = 'SubCat'.$Language;
        $Type = 'SousCat';
		$strType = 'sous-catégorie';
		$Items = array_unique(explode('_',$souscat_sel));

        // On vérifie que l'image du produit sélectionné soit bien horizontale (largeur > hauteur).
        include_once Application::getPathBeginning() . '/restricted/BackOffice/BClass/Modifiable/BClassProduct.class.php';
        $backProductBean = new BClassProduct($idProd);
        $bigImageBean    = $backProductBean->getMainPicture('g');
        $FilePath        = $bigImageBean->getMediaRepositoryBasePath() . $bigImageBean->getFilePath();
        $img = new DiPoPImageNe($FilePath);
        if($img->src_h > $img->src_w){
            $warning = 'Attention !! L\'image du produit que vous avez choisi est plus haute que large.';
        }
	}
	elseif(isset($cat_sel) && !empty($cat_sel)) {
		$Table = 'Cat';
		$Field = $Table.$Language;
        $Type = 'Cat';
		$strType = 'catégorie (Page d\'accueil)';
		$Items = array_unique(explode('_',$cat_sel));
	}elseif(isset($cat_selmc) && !empty($cat_selmc)) {
		$Table = 'Cat';
		$Field = $Table.$Language;
        $Type = 'CatMc';
		$strType = 'catégorie (Page Cat)';
		$Items = array_unique(explode('_',$cat_selmc));
	}

	$FormOptions = array();
	$FirstItem = array('Id' => $Items[0]);

	$query = 'SELECT ID, '.$Field.' AS Name FROM '.$Table.' WHERE ID IN (\''.implode('\', \'', $Items).'\')';
	$results = mysql_load_balanced_query($query);
	while($results && ($result = mysql_fetch_assoc($results))) {
		$FormOptions[$result['ID']] = $result['Name'];
	}
	$FirstItem['Name'] = $FormOptions[$FirstItem['Id']];
?>
		<form name="<?php $Table ?>ImageChange" action="ChangeImageCatSousCat.php" method="post" enctype="multipart/form-data"/>
			<table id="FormTable">
				<colgroup>
					<col width="70%"/>
					<col width="30%"/>
				</colgroup>
				<tr>
					<td colspan="2" class="center"><i>Nouvelle image pour la <?php echo $strType ?> <b><?php echo $FirstItem['Name']?></b></i></td>
				</tr>
				<tr>
					<td colspan="2">
						<?php echo ucfirst($strType) ?><br/>
						<select name="List" onchange="document.getElementById('Id').value = this.value;">
							<?php foreach($FormOptions as $id => $name): ?>
							<option value="<?php echo $id ?>"<?php echo ($id == $FirstItem['Id'] ? ' selected="selected"' : '') ?>><?php echo $name ?></option>
							<?php endforeach; ?>
						</select>
					</td>
				</tr>
				<tr>
					<td>
						Nom :<br/>
						<input id="Id" type="text" name="Id" value="<?php echo $FirstItem['Id'] ?>" size="5" style="text-align: right;"/>.jpg<br/>
					</td>
					<td>
						Surface :<br/>
						<input type="text" name="Surface" value="7000" size="10" style="text-align: right;"/> pixels
					</td>
				<tr>
				</tr>
					<td colspan="2">
						Option : télécharger une nouvelle image<br/>
						<input type="file" name="ImageFile" size="35"/>
					</td>
				</tr>
				<tr>
					<td colspan="2" class="center">
						<input type="hidden" name="idProd" value="<?php echo $idProd ?>"/>
						<input type="hidden" name="Type" value="<?php echo $Type ?>"/>
                        <?php
                        if(NULL != $warning){
                            echo '<div style="color:#f00;"><b>'.$warning.'</b></div>';
                        }
                        ?>
						<input type="submit" name="ImageSubmit" value="Changer la Photo"/>
					</td>
				</tr>
			</table>
		</form>
<?php
echo $waitSearch->cacher();
}
?>
	</body>
</html>

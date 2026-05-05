<?php
/**
 * Created on : April 1, 2010
 * ~ BW ~
 * 
 * This is a patch file to :
 * - resize existing images ( for categories and sub-categories )
 * - create a new image size ( for products and news images ) 
 * 
 * php -q -f /home/dirind/www/devs/private/patch/resizeImage.php di devs
 */	
	if( !isset($argv[1]) && !isset($argv[2]) ){
		die('Incomplete parameters !!');
	}
	
	$SITE_ID = $argv[1];
	$SITE_NAME = $argv[2];
		
	include_once("/home/dirind/www/".$SITE_NAME."/scripts/CronEnvironnement.php");
	include_once("/home/dirind/www/".$SITE_NAME."/private/DiPoPImageNe.class.php");
	
	//==================================================================================================================================
	//												RESIZE CATEGORIES IMAGES
	//==================================================================================================================================
	$sql = "
			SELECT
						ID
			FROM
						Cat
			WHERE
						ID NOT LIKE '%-%'
			ORDER BY
						NULL";

	$res = mysql_load_balanced_query($sql);
	if($res){
		while($row = mysql_fetch_assoc($res)){
			$imagePath = Application::getPathBeginning().'/images_'.Application::getSiteId().'/cat/'.$row['ID'].'.jpg';
			if(file_exists($imagePath)){
				$diPoPImageNe = new DiPoPImageNe($imagePath);
				$diPoPImageNe->save_images_categorie($row['ID']);
			}
		}
	}
	
	//==================================================================================================================================
	//												RESIZE SUB CATEGORIES IMAGES
	//==================================================================================================================================
	$sql = "
			SELECT
						ID
			FROM
						SousCat
			ORDER BY
						NULL";

	$res = mysql_load_balanced_query($sql);
	if($res){
		while($row = mysql_fetch_assoc($res)){
			$imagePath = Application::getPathBeginning().'/images_'.Application::getSiteId().'/cat/'.$row['ID'].'.jpg';
			if(file_exists($imagePath)){
				$diPoPImageNe = new DiPoPImageNe($imagePath);
				$diPoPImageNe->save_images_sousCategorie($row['ID']);
			}
		}
	}
	

?>
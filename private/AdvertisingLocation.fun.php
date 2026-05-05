<?php
/**
 * AdvertisingLocation.fun.php: file to handle the AdvertisingLocation table related to the pub table
 * MDZ-2009-07-20
 * USAGE
 * include_once("/home/dirind/www/".$SITE_NAME."/private/AdvertisingLocation.fun.php");
 * getPubAdvertisingLocation($id)
 * updatePubAdvertisingLocation($id,$language,$file = '',$link = '')
 */

/**
 * getPubAdvertisingLocation()
 * get all the pub details for every languages ("En","Fr","Es","It","De")
 * @param $id, pud's id
 * @param $language, ("En","Fr","Es","It","De"), optional, if only one language is required
 * @return false if empty, otherwise will return an array for each language,
 * 	FORMAT:
 * 		language => array( file => value, link => value )
 */
function getPubAdvertisingLocation($id,$language = ''){
	$query = '
        SELECT AdvLocLanguage, AdvLocDisplay, AdvLocTarget
        FROM AdvertisingLocation
		WHERE ID = "'.$id.'"
	';
	if( $language != '' ){
		$query .= 'AND AdvLocLanguage = "'.$language.'"';
	}
	$advs = mysql_load_balanced_query($query) or die(mysql_error());
	if( $advs ){
		$locations = array();
		while( $adv = mysql_fetch_assoc($advs) ) {
			$locations[$adv['AdvLocLanguage']] = array(
				"file" => $adv['AdvLocDisplay'],
				"link" => $adv['AdvLocTarget']
			);
		}
		return $locations;
	}
	else{
		return false;
	}
}
/**
 * updatePubAdvertisingLocation()
 * updates the image $file and link $link for the specified pub $id and language $language
 * Will delete the row if both link and file are empty ''
 * Will keep the data if link or file is NULL
 * @param $id, pud's id to update (INT)
 * @param $language, pud's languagege to update ("En","Fr","Es","It","De")
 * @param $file, name of displayed image ("name.ext")
 * @param $link, link to the advertised website ("http://www.website.com")
 * @return true if added, false if not added or deleted
 */
function updatePubAdvertisingLocation($id,$language,$file,$link){
	global $SITE_NAME,$SITE_ID;
	$adv = mysql_fetch_assoc(mysql_load_balanced_query('
		SELECT AdvLocDisplay, AdvLocTarget
		FROM AdvertisingLocation
		WHERE ID = "'.$id.'" AND AdvLocLanguage = "'.$language.'"
	;'));
	if( $file === NULL && $adv ){
		$file = '"'.$adv['AdvLocDisplay'].'"';
	}
	else if( $file != '' && is_file('/home/dirind/www/'.$SITE_NAME.'/images_'.$SITE_ID.'/pub/'.$language.'/'.$file) ){
		$file = '"'.$file.'"';
	}
	else{
		$file = '""';
	}
	if( $link === NULL && $adv ){
		$link = '"'.$adv['AdvLocTarget'].'"';
	}
	elseif (mb_strlen($link, PROJECT_CHARSET) > 8) { // 'http://' <=> mb_strlen($target, PROJECT_CHARSET) < 8 == empty
		$link = '"'.$link.'"';
	}
	else {
		$link = '""';
	}
	if( $file != '""' || $link != '""' ){
		if( $adv ){
			mysql_load_balanced_query('
        		REPLACE INTO AdvertisingLocation(
					ID,
					AdvLocLanguage,
					AdvLocDisplay,
					AdvLocTarget
				)
		        VALUES(
					"'.$id.'",
					"'.$language.'",
					'.$file.',
					'.$link.'
				)
        	') or die(mysql_error());
		}
		else{
			mysql_load_balanced_query('
				INSERT INTO AdvertisingLocation
						(ID,AdvLocLanguage,AdvLocDisplay,AdvLocTarget)
				VALUES ("'.$id.'","'.$language.'",'.$file.','.$link.');
			') or die(mysql_error());
		}
		return true;
	}
	else if( $advs > 0 ){
		mysql_load_balanced_query('
			DELETE FROM AdvertisingLocation
			WHERE ID = "'.$id.'" AND AdvLocLanguage = "'.$language.'";
		') or die(mysql_error());
	}
	return false;
}
?>
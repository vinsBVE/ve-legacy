<?php
/**
 * Obligé de se taper de faire un proxy pour taper sur différent
 * domaine avec ajax : comment constater que la pseudo sécurité ne
 * sert strictement à rien d'autres que de faire chier le monde
 *
 */
//on place nos url dans un tableau
$url= array(
            'https://admin.directindustry.com/restricted/helpZone/aide.php?',
            'https://admin.nauticexpo.com/restricted/helpZone/aide.php?',
            'https://admin.archiexpo.com/restricted/helpZone/aide.php?',
            'https://admin.medicalexpo.com/restricted/helpZone/aide.php?',
            'https://admin.agriexpo.com/restricted/helpZone/aide.php?',
            'https://admin.aeroexpo.com/restricted/helpZone/aide.php?'
           );

if ($_POST['id'])
{
	$postvars = "";
	foreach($_POST as $key=>$valeur)
	{
		$postvars .= $key."=".urlencode(stripslashes($valeur))."&";
	}
	foreach ($url as $uneurl)
	{
        $session = curl_init($uneurl);
		curl_setopt($session, CURLOPT_FOLLOWLOCATION, TRUE);
		curl_setopt($session, CURLOPT_POST, true);
		curl_setopt($session, CURLOPT_POSTFIELDS, $postvars);
		// on veut juste le texte en réponse
		curl_setopt($session, CURLOPT_HEADER, false);
		curl_setopt($session, CURLOPT_RETURNTRANSFER, true);
		// 	et hop on choppe la réponse dans $xml
		$xml = curl_exec($session);
		curl_close($session);
	}
}
// On est censé récuppérer ça :
header('Content-type: text/html; charset=' . PROJECT_CHARSET );
print_r($postvars);

?>

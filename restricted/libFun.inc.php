<?php
include_once(Application::getPathBeginning().'/restricted/lib/PHPExec.class.php');
include_once(Application::getPathBeginning().'/restricted/lib/LibFile.class.php');
/**
 * Fonction d'appel de find pour supprimer les fichiers de plus de 
 * x minutes
 * 
 * @param int $delai = nb minutes
 * @param string $path = repertoire sur lequel faire le find
 * @param boolean $affiche = oui ou non on affiche la commande
 * 
 * @return array $retour = tabluea de retour effectués par la commande
 */
function findOldFile($delai,$path,$affiche=false){

	//on s'assure qu'on n'a pas mis n'importe quoi dans le path
	if($path && $path != "/" && preg_match("/cache|configBase|logs/",$path)){
		//on regarde qu'il y ait bien un path ... et qu'il soit sous www

		$retour = true;
		LibFile::multipleDelete($path,"-type f -mmin +".$delai); //activate again this line with the new method optimized
		if($affiche){
			echo("find ".$path." -type f -mmin +".$delai." -print0 | xargs -0 rm -f"); //see #681	
		}
	}
	else{
		$retour = array("path incorrect!");
	}
	return $retour;
}
/**
 * cree le fichier de lock avec le nom de fiochier passé en parametre
 * a l'interieur du fichier on écrit le pid du process
 *
 * @param string $filename : chemin du fichier
 */
function makeLock($filename){
    $fp = fopen($filename, "w+");
    fwrite($fp, getmypid());
    fclose($fp);
    
    chmod($filename, 0777);
}

/**
 * supprime le fichier de lock
 *
 * @param string $filename
 */
function unLock($filename){
    unlink($filename);
}

/**
 * verifie que le process
 * bloqué par un fichier de lock est bien entrain de tourner
 * encore
 * sinon on supprime le lock histoire que ca soit pas debloqué
 * trop longtemps apres (quand on s'en rend compte)
 * 
 *
 * @param string $filename
 * @param boolean $deleteFile = est-ce qu'on supprime le fichier de lock si le process ne tourne plus ?
 * 
 * @return int $status:
 *   - 1 pas de lock
 *   - 2 un lock mais le process tourne encore
 * 	 - 0 un lock mais le process ne tourne plus!
 */
function isLockedProcess($filename,$deleteFile=true){
    //regarde si le fichier de lock existe
    if(file_exists($filename)){
        //est-ce que le process tourne ?
        $processIsRunning =PHPExec::run("ps -hp `cat $filename` 2> /dev/null ");
        if($processIsRunning){ // le process tourne encore
            $status = 2; 
        }
        else{
        	//le process ne tourne plus
            $status = 0;
            if($deleteFile){
                unlink($filename);
            }
        }
    }
    else{
        $status = 1;
    }
    return $status;
}
?>

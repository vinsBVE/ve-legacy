<?php

/**
 * classe de creation du fichier de configuration de la couche d'abstraction
 * @addtotheme : abstractBDD
 * 
 * ouvre le fichier de configuration en ecriture et y insere les données construites
 * a partir des tableaux de configuration
 * 
 * on cree un fichier par table pour alleger le traitement
 * on tente maintenant de ne plus passer par un fichier XML mais par des fichiers php contenant de petits tableaux pour *
 * optimiser
 */

class genereConfigFile{
    
    //chemin d'acces au fichier de configuration
    var $fileConf;
    
    //valorise le tableau de configuration
    var $tabConfig;
    
    /*
     * Constructeur
     * 
     * @return genereConfigFile
     */
    function genereConfigFile(){
        
    }
    
    /**
     * retourne le chemin d'acces au fichier xml
     * de configuration 
     *
     * @return string
     */
    function getFileConf(){
        return $this->fileConf;
    }
    
    /**
     * modifie fileConf = le chemin d'acces au fichier de conf
     *
     * @param string $file
     */
    function setFileConf($file){
        $this->fileConf = $file;
    }
    
    /**
     * met a jour le tableau de configuration
     *
     * @param array $tab
     */
    function setTableauConfig($tab){
        $this->tabConfig = $tab;
    }
    
    /**
     * retourne le tableau de configuration
     *
     * @return array
     */
    function getTableauConfig(){
        return $this->tabConfig;
    }
    
    /**
     * cree le fichier de configuration et y saisi les données de config
     * 
     * return boolean true si tout s'est bien passé false sinon
     *
     */
    function genereConfig(){
		$FileFailed = array();
        if(count($this->tabConfig) > 0){
	        foreach($this->tabConfig as $table => $infoTable){
	        	// {{{ Génération du contenu du fichier
	            $phpContent =	'<?php'."\n".
								'$tabConfig["db"]="'.$infoTable['BDD'].'";'."\n".
								'$tabConfig["priorite"]="'.$infoTable['PRIORITY'].'";'."\n";
	            
	            //serveurs en ecriture pour cette table
	            foreach($infoTable['SERV']['W'] as $contexte => $serveurWrite){
	            	$phpContent .= '$tabConfig["sqlwrite"]["'.$contexte.'"]="'.$serveurWrite.'";'."\n";
	            }
	            //serveurs en lecture
	        	foreach($infoTable['SERV']['R'] as $contexte => $serveurRead){
	            	$phpContent .= '$tabConfig["sqlread"]["'.$contexte.'"]="'.$serveurRead.'";'."\n";
	            }
	            $phpContent .= '?>'."\n";
	            // }}}
	            
	            if(file_put_contents($this->getFileConf().'/'.$table.'.inc.php', $phpContent) === false) {
	            	$FileFailed[$table.'.inc.php'] = $phpContent;
	            }
	        }
	        
	        // Il arrive que la création du fichier plante.
	        // Si c'est le cas on refait un tour sur ces fichiers.
	        if(count($FileFailed) > 0) {
	        	foreach($FileFailed as $file => $content) {
	        		if(file_put_contents($this->getFileConf().'/'.$file, $content) !== false) {
	        			unset($FileFailed[$file]);
	        		}
	        	}
	        }
        }
        return $FileFailed;
    }
}

?>

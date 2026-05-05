<?php
/**
 * @addtotheme GestionLog Gestion des logs
 *
 * Classe de gestion des logs
 *
 * Elle permet d'harmoniser l'utilisation des logs et de s'assurer du respect de l'arborescence de stockage.
 * Ainsi, tous les logs sont stockés dans /home/dirind/www/logs/SITE_ID/SITE_NAME/FREQUENCE où FREQUENCE pourra prendre comme valeur :
 *     Daily :      Les fichiers de log stockés dans ce répertoire ne seront conservés que 24h (per ex : logs de debug / développement)
 *     Weekly :     Les fichiers seront supprimés toutes les semaines.
 *     Monthly :    Les fichiers seront conserver pendant 1 mois.
 *     Permanent :  Les fichiers ne seront jamais supprimer. (Attention ce répertoire doit être utilisé UNIQUEMENT pour les archives ou fichiers auxquels il est IMPORTANT de pouvoir accéder à nimporte quel moment)
 *     Lock :       Réservé aux fichier de lock uniquement.
 * Le nettoyage des répertoire selon la fréquence associée est assuré automatiquement par des tâches cron.
 *
 * Rappels des types d'accès de fopen() :
 *   'r'  Ouvre en lecture seule et place le pointeur de fichier au début du fichier.
 *   'r+' Similaire à 'r' mais ouvre en lecture ET écriture.
 *   'w'  Ouvre en écriture seule puis place le pointeur de fichier au début du fichier et réduit la taille du fichier à 0.
 *        Si le fichier n'existe pas, on tente de le créer.
 *   'w+' Similaire à 'w' mais mais ouvre en écriture ET lecture.
 *   'a'  Ouvre en écriture seule et place le pointeur de fichier à la fin du fichier.
 *        Si le fichier n'existe pas, on tente de le créer.
 *   'a+' Similaire à 'a' mais ouvre en écriture ET lecture.
 *   'x'  Crée et ouvre le fichier en lecture seule ; place le pointeur de fichier au début du fichier.
 *        Si le fichier existe déjà, fopen() va échouer, en retournant FALSE sinon fopen() tente de le créer.
 *   'x+' Similaire à 'x' mais crée et ouvre le fichier en lecture ET écriture.
 */

class GestionLog{
    /**
     * Descripteur sur le fichier
     * @var ressource
     */
    private $fileDesc = false;
    /**
     * Nom du fichier de log
     * @var string
     */
    private $fileName = '';
    /**
     * Chemin du sous-répertoire de log (sans /home/dirind/www/logs/SITE_ID/$SITE_NAME/FREQUENCE)
     * @var string
     */
    private $subDirectoryPath = '';
    /**
     * Chemin du répertoire racine (/home/dirind/www/logs/SITE_ID/$SITE_NAME)
     * @var string
     */
    private $rootDirectoryPath = '';
    /**
     * Fréquence de suppression du fichier de log (Daily,Weekly,Monthly,Permanent)
     * @var string
     */
    private $fileFrequency = false;
    /**
     * Liste des fréquences autorisées
     * @var array
     */
    private $listAvailableFrequency = array('Daily', 'Weekly', 'Monthly', 'Permanent', 'Lock');
    /**
     * Type d'accés au fichier (r, r+, w, w+, a, a+, x, x+)
     * @var string
     */
    private $mode = false;
    /**
     * Liste des modes autorisées
     * @var array
     */
    private $listAvailableMode = array('r', 'r+', 'w', 'w+', 'a', 'a+', 'x', 'x+');
    /**
     * Constructeur
     */
    public function __construct(){
        $this->rootDirectoryPath = '/home/dirind/www/logs/'.Application::getSiteId().'/'.Application::getSiteName();
    }
    /**
     * Destructeur
     */
    public function __destruct(){
        $this->close();
        unset($this->fileDesc);
        unset($this->fileFrequency);
        unset($this->rootDirectoryPath);
        unset($this->fileName);
        unset($this->subDirectoryPath);
        unset($this->listAvailableFrequency);
        unset($this->listAvailableMode);
        unset($this->mode);
    }
    /**
     * Crée/Ouvre le fichier, retourne true si l'initialisation a réussie, false sinon.
     * @param string $filePath   Le chemin du fichier à partir de /home/dirind/www/logs/SITE_ID/$SITE_NAME/FREQUENCE
     * @param string $frequency  Durée de vie du fichier (Daily, Weekly, Monthly, Permanent)
     * @param string $mode       Le type d'accès au fichier (r, r+, w, w+, a, a+, x, x+)
     * @return bool
     */
	public function init($filePath, $frequency = 'Daily', $mode = 'w'){
        $bool = false;
        try{
            //Vérification de la frequence
            if($this->isValidFrequency($frequency)){
                //Vérification du mode
                if($this->isValidMode($mode)){
                    //Nettoyage
                    if($this->fileDesc != false){
                        $this->close();
                        $this->fileDesc = false;
                        $this->fileName= '';
                        $this->subDirectoryPath = '';
                        $this->fileFrequency = false;
                        $this->mode = false;
                    }

                    /**
                     * generateFileFullPath
                     */
                    $fileName = basename($filePath);
                    //Récupération du sous-répertoire de log
                    $tempPath = dirname($filePath);
                    if($tempPath != '.'){
                        if (mb_strpos($tempPath, '/', 0, PROJECT_CHARSET) !== 0){
                            $tempPath = '/'.$tempPath;
                        }
                    }
                    else{
                        $tempPath = false;
                    }
                    //Vérification de l'existance du répertoire de log et création de celui-ci le cas échéant
                    $directoryFullPath = $this->rootDirectoryPath.'/'.$frequency;
                    if($tempPath != false){
                    	$directoryFullPath .= $tempPath;
                    }
                    if(!file_exists($directoryFullPath)){
                        $mask = umask(0);
						mkdir($directoryFullPath, 0777, true);
						umask($mask);
                    }
                    $fileFullPath = $directoryFullPath.'/'.$fileName;
                    /**
                     * Fin
                     */

                    //Création/Ouverture du fichier de log
                    if(!file_exists($fileFullPath) && ($mode == "r" || $mode == "r+" ) ){
                        throw new Exception('Can\'t create "'.$fileFullPath.'" if mode is "'.$mode.'" !');
                    }
                    else{
                        if(file_exists($fileFullPath) && ($mode == "x" || $mode == "x+" ) ){
                            throw new Exception('Can\'t open "'.$fileFullPath.'" if mode is "'.$mode.'" (Creation only) !');
                        }
                        else{
                            $this->fileDesc = fopen($fileFullPath,$mode);
                            if(!is_dir($fileFullPath)) @chmod($fileFullPath, 0666);

                            if(!$this->fileDesc){
                                throw new Exception('fopen("'.$fileFullPath.'",'.$mode.') has returned false !');
                            }
                            else{
                                $this->fileName = $fileName;
                                $this->subDirectoryPath = $tempPath;
                                $this->fileFrequency = $frequency;
                                $this->mode = $mode;
                                $bool = true;
                            }
                        }
                    }
                }
                else{
                    throw new Exception('Unknow Mode : "'.$mode.'" ! (Available mode : '.implode(', ',$this->listAvailableMode).')');
                }
            }
            else{
                throw new Exception('Unknow Frequency : "'.$frequency.'" ! (Available frequency : '.implode(', ',$this->listAvailableFrequency).')');
    		}
        }
        catch(Exception $e){
            echo $e->getMessage().'<br/>';
        }
        return $bool;
    }
    /**
     * Ferme le fichier de log
     */
    public function close(){
        if($this->fileDesc !== false){
            fclose($this->fileDesc);
            $this->fileDesc = false;
        }
    }
    /**
     * Génére le chemin complet du fichier de log et crée le(s) repertoire(s)si createPath est vrai.
     * Peut être utilisé independement de la fonction init()
     * @param string $filePath
     * @param string $frequency
     * @param bool $createPath
     * @return string
     */
    public function generateFileFullPath($filePath, $frequency, $createPath = true){
        $fileFullPath = false;
        if($this->isValidFrequency($frequency)){
            $fileName = basename($filePath);
            //Récupération du sous-répertoire de log
            $tempPath = dirname($filePath);
            if($tempPath != '.'){
                if (mb_strpos($tempPath, '/', 0, PROJECT_CHARSET) !== 0) {
                    $tempPath = '/'.$tempPath;
                }
            }
            else{
                $tempPath = false;
            }
            //Vérification de l'existance du répertoire de log et création si on l'a demandé
            $directoryFullPath = $this->rootDirectoryPath.'/'.$frequency;
            if($tempPath != false){
                $directoryFullPath .= $tempPath;
            }
            if($createPath){
                if(!file_exists($directoryFullPath)){
                	$mask = umask(0);
                    mkdir($directoryFullPath, 0777, true);
					umask($mask);
                }
            }
            $fileFullPath = $directoryFullPath.'/'.$fileName;
        }
        return $fileFullPath;
    }

    public function tmpFileToFinalFile($tmp, $final)
    {
        return rename($tmp,$final);
    }
    /**
     * Retourne true si la fréquence est valide, false sinon
     * @param string $frequency
     * @return bool
     */
    private function isValidFrequency($frequency){
        return in_array($frequency, $this->listAvailableFrequency);
    }
    /**
     * Retourne true si le mode d'accés est valide, false sinon
     * @param string $mode
     * @return bool
     */
    private function isValidMode($mode){
         return in_array($mode, $this->listAvailableMode);
    }
    /**
     * Ecrit $text dans le fichier précédemment ouvert et retourne true si ca sest bien passé, false sinon.
     * @param string $newText
     * @return bool
     */
    public function write($newText, $autoAddTime=false){
        $bool = false;
        if($this->fileDesc != false && !$this->isReadOnly()){
            //if(is_writable($this->getFileFullPath())){
                if( $autoAddTime ) $newText= "\n".date("H:i:s")."\t".$newText;
                $bool = fwrite($this->fileDesc,$newText);
                if($bool != false) $bool = true;
            //}
        }
        return $bool;
    }
    /**
     * Ecrit $text dans le fichier précédemment ouvert et retourne true si ca sest bien passé, false sinon.
     * @param string $newText
     * @return bool
     */
    public function w($newText, $sup='', $infosGlobales=true){
		global ${'_'.$_SERVER['REQUEST_METHOD']};
        $bool = false;
        if($this->fileDesc != false && !$this->isReadOnly()){
			$newText = "\n".date("Y/m/d H:i:s").(Application::getVisitorIp() ? " par ".Application::getVisitorIp() : '')."\t".$newText;
			if($infosGlobales){
				$newText.= str_repeat("_",150)."\n\n".$sup."\n".'
APPEL:
------
 - Methode = '.$_SERVER['REQUEST_METHOD'].'
 - Args = '.var_export(${'_'.$_SERVER['REQUEST_METHOD']}, true).'

OBJET GLOBAL:
-------------
 - SCRIPT_URI = '.Application::getScriptUri().'
 - QUERY_STRING = '.Application::getQueryString().'
 - CONTEXT = '.Application::getContext().'
';
			}
            $bool = fwrite($this->fileDesc,$newText);
            if($bool != false){
            	$bool = true;
            }
        }
        return $bool;
    }


    /**
     * Ecrit des infos courantes dans le fichier précédemment ouvert et retourne true si ca sest bien passé, false sinon.
     * @return bool
     */
	public function trace(){
		return $this->write("\n"
			.'------------------------ '.Application::getVisitorIp().' '.date('Y-m-d H:i:s').' ------------------------'."\n"
			.'GET =>'.trim(str_replace("\n", '', var_export($_GET, true)))."\n"
			.'SERVER[\'HTTP_COOKIE\'] =>'.var_export($_SERVER['HTTP_COOKIE'], true)."\n"
			.'SERVER[\'PHP_AUTH_USER\'] =>'.var_export($_SERVER['PHP_AUTH_USER'], true)."\n"
		);
	}
    /**
     * Lit le fichier et retourne une chaine de caractères (chaque ligne séparée par un \n), false sinon.
     * @return string
     */
    public function readAsString(){
        $string_result = false;
        if($this->fileDesc != false && !$this->isWriteOnly()){
            $lines = file($this->getFileFullPath());
            if($lines){
                $string_result = implode("\n", $lines);
            }
            else{
                $string_result =  "";
            }
            //$string_result = file_get_contents($this->getFileFullPath());
        }
        return $string_result;
    }
    /**
     * Lit le fichier et retourne chaque ligne dans une cellule dun tableau, false sinon.
     * @return array
     */
    public function readAsArray($flag=null){
        $array_result = false;
        if($this->fileDesc != false && !$this->isWriteOnly()){
        	if(!is_null($flag)) {
        		$array_result = file($this->getFileFullPath(), $flag);
			}
            else {
            	$array_result = file($this->getFileFullPath());
			}
        }
        return $array_result;
    }
    /**
     * Retourne le nom du fichier de log
     * @return string
     */
    public function getFileName(){
        return $this->fileName;
    }
    /**
     * Retourne le chemin du répertoire contenant le fichier de log, false sinon
     * @return string
     */
    public function getFilePath(){
        $filePath = false;
        if($this->fileDesc != false){
            $filePath = $this->rootDirectoryPath.'/'.$this->fileFrequency;
            if($this->subDirectoryPath != false){
            	$filePath .= $this->subDirectoryPath;
            }
        }
        return $filePath;
    }
    /**
     * Retourne le chemin complet du fichier de log, false sinon
     * @return string
     */
    public function getFileFullPath(){
		$fileFullPath = false;
		if($this->fileName != false){
       		$fileFullPath = $this->getFilePath().'/';
            $fileFullPath .= $this->fileName;
        }
        return $fileFullPath;
    }
    /**
     * Retourne la durée de vie (fréquence de suppression) du fichier de log
     * @return string
     */
    public function getFileFrequency(){
        return $this->fileFrequency;
    }
    /**
     * Retourne le chemin du répertoire racine de log
     * @return string
     */
    public function getRootDirectoryPath(){
        return $this->rootDirectoryPath;
    }
    /**
     * Retourne true si l'accés est en lecture seule, false sinon
     * @return bool
     */
    private function isReadOnly(){
        return ($this->mode == 'r' || $this->mode == 'x');
    }
    /**
     * Retourne true si l'accés est en écriture seule, false sinon
     * @return bool
     */
    private function isWriteOnly(){
        return ($this->mode == 'w' || $this->mode == 'a');
    }

    public function getFileHandle(){
    	return $this->fileDesc;
    }
}

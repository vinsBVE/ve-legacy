<?php
include_once(Application::getPathBeginning() . '/scripts/traitement_global/ClientScriptManager.class.php');

/**
 * Objet contenant l'ensemble des variables globales utiles
 * et une méthode pour créer les objets en un seul exemplaire.
 *
 */
class GlobalVar {

    /**
	 * Tableau des variables "globales"
	 *
	 * @var array
	 */
    var $tabGlobals;

    /**
	 * Tableau contenant une liste des noms des classes créés + leur id
	 *
	 * @var array
	 */
    var $ListElemCree;

    /**
	 * Référence à l'objet NoteDebug pour debug et commentaires
	 *
	 * @var NoteDebug
	 */
    var $NoteDebug;

	/**
	 * L'instance de l'objet ClientScriptManager
	 * Chargé de gérer les inclusions JS et CSS
	 */
	var $CSM = false;

    /**
	 * Construit l'objet global en initialisant les variables globales
	 * passé dans le tableau en paramètre
	 *
	 * @param array $global Le tableau des variables globales à initialiser à la construction
	 * @return GlobalVar
	 */
	function GlobalVar($global){
        foreach ($global as $id => $val)
        $this->tabGlobals[$id] = $val;
    }


	/**
	 * Mutateur du ClientScriptManager
	 */
	function setClientScriptManager(&$CSM){
		$this->CSM = $CSM;
	}

	/**
	 * Ascesseur du ClientScriptManager
	 */
	function getClientScriptManager(){
		if($this->CSM===false){
			$script = $_SERVER['SCRIPT_URL'];
			if( !$script ){  // !$script => cron
				$script = '/'.implode('/',array_slice(explode('/',$_SERVER["SCRIPT_NAME"]),5));
			}
			if(self::isBackofficeInterface($script) ){
				global $SITE_NAME;
				include_once("/home/dirind/www/".$SITE_NAME."/scripts/traitement_global/BackOfficeInterface.class.php");
				include_once("/home/dirind/www/".$SITE_NAME."/scripts/traitement_global/ClientScriptManagerBackoffice.class.php");
				//création de l'objet BackOfficeInterface
				//cas particulier pour les fiches société: elle doivent etre considérées différentes selon le droit
				$parametres = BackOfficeInterface::determineParam($script, $_REQUEST);
				$CSM = new ClientScriptManagerBackoffice($script, $parametres, true, 'm');
			}
			else{
				$CSM = new ClientScriptManager(true, 'm');
			}
			$this->CSM = $CSM;
		}
		return $this->CSM;
	}

	/**
	 * Ascesseur du ClientScriptManager (ALIAS)
	 */
	function getCSM(){
		return Application::getPage()->getClientScriptManager();
	}



    /**
	 * Accesseur de la variable SiteID
	 *
	 * @return string
	 */
    function SITE_ID(){
        return Application::getSiteId();
    }

    /**
	 * Accesseur de la variable SiteLABEL
	 *
	 * @return string
	 */
    function SITE_LABEL(){
        return Application::getSiteLabel();
    }

    /**
	 * Accesseur de la variable SiteName
	 *
	 * @return string
	 */
    function SITE_NAME(){
        return Application::getSiteName();
    }

    /**
	 * Accesseur de la variable SiteBgColor
	 *
	 * @return string
	 */
    function SITE_BGCOLOR(){
        return Application::getSiteBgColor();
    }

    /**
	 * Accesseur de la variable SiteFgColor
	 *
	 * @return string
	 */
    function SITE_FGCOLOR(){
        return Application::getSiteFgColor();
    }

    /**
	 * Accesseur de la variable SiteLnkColor
	 *
	 * @return string
	 */
    function SITE_LNKCOLOR(){
        return Application::getSiteLnkColor();
    }

    /**
	 * Accesseur de la variable CAT_AUCUNE
	 *
	 * @return string
	 */
    function CAT_AUCUNE(){
        return $this->tabGlobals["CAT_AUCUNE"];
    }

    /**
	 * Accesseur de la variable Context
	 *
	 * @return string
	 */
    function CONTEXT(){
        return Application::getContext();
    }

    /**
	 * Accesseur de la variable MoteurDeRecherche
	 *
	 * @return string
	 */
    function MOTEUR_DE_RECHERCHE(){
        return $this->tabGlobals["MOTEUR_DE_RECHERCHE"];
    }

    /**
     * retourne la racine du repertoire ou ecrire les logs
     *
     * @return string
     *
     */
    function LOG_PATH(){
        return $this->tabGlobals["LOG_PATH"];
    }

    /**
     * retourne la variable l (langue)
     *
     * @return string
     *
     */
    function LANGUAGE(){
        return $this->tabGlobals["l"];
    }

    /**
	 * Retourne la valeur d'une variable globale d'après son nom
	 *
	 * @param string $nom Le nom de la variable à récupérer
	 * @return string La valeur de la variable globale
	 */
    function GetVar($nom){
        if(in_array($nom,array_keys($this->tabGlobals))){
            return $this->tabGlobals[$nom];
        }
        else{
            return null;
        }
    }

    /**
	 * Ajoute une nouvelle variable globale
	 *
	 * @param string $nom Le nom de la variable
	 * @param string $val Valeur de la variable
	 */
    function AddNewVar($nom,$val){
        $this->tabGlobals[$nom] = $val;
    }

    /**
	 * Ajoute des valeurs à une variable globale de type tableau existante.
	 * Cré le tableau s'il n'existe pas
	 *
	 * @param string $nom Nom de la variable globale de type tableau
	 * @param array $val La valeur à ajouter, S'assurer que $val est bien un array ou utiliser le type cast
	 * (dans l'optique d'un passage à php5).
	 */
    function AddArrayValue($nom,$val){
        if(in_array($nom,array_keys($this->tabGlobals))){
            if(!is_array($val)){
                $val = array($val);
            }
            $this->tabGlobals[$nom] = array_merge($this->tabGlobals[$nom],$val);
        }
        else{
            $this->tabGlobals[$nom]=$val;
        }
    }

    /**
	 * Modifie la valeur d'une variable globale
     * A modifier ou passer en deprecated. Dans l'état actuel, même fonction que GlobalVar::AddNewVar()
	 *
	 * @param string $nom Le nom de la variable
	 * @param string $val La valeur à modifier
	 */
    function SetVar($nom,$val){
        $this->tabGlobals[$nom] = $val;
    }

    /**
	 * Supprime la variable globale passée en paramètre
	 *
	 * @param string $nom Nom de la variable globale à supprimer
	 */
    function UnsetVar($nom){
        unset($this->tabGlobals[$nom]);
    }

    /**
	 * Supprime toutes les variables globales référencées.
	 *
	 */
    function VideGlobalVar(){
        foreach ($this->tabGlobals as $k => $v){
            $this->tabGlobals[$k] = "";
            unset($this->tabGlobals[$k]);
        }
    }

    /**
	 * Méthode de création d'un objet. Regarde si l'element à créer existe déjà
	 * dans le tableau statique $globalRef de la méthode.
	 * - si l'élément existe, on retourne direune référence à cet élément.
	 * - sinon on appelle le constructeur, on stocke l'objet
	 * dans $globalRef et on retourne la référence.
	 * .
	 * Les objets peuvent être créés en plusieurs exemplaires
	 * en utilisant un paramètre $id différent pour chacuns d'eux
	 *
	 * @param string $nomClasse Nom de la classe à instancier
	 * @param string $id Identifiant pour l'objet à créer
	 * @param array $listeArgs Liste des arguments à passer au constructeur de l'objet
	 * @param boolean $resetObjects Mettre à zéro la variables statique contenant les objets.
	 */
    function &createObject($nomClasse, $id, $listeArgs, $resetObjects = false) {
        // Tableau statique contenant les objets instanciés
        static $globalRef;

        // On a demandé le nettoyage des objets créés, on s'occupe juste de ca.
        if ($resetObjects) {
            $globalRef = array();
            unset($globalRef);
        }
        // Sinon on retourne l'objet demandé.
        else {

            $tmp = "";
            $this->getIDCreate($listeArgs,$tmp);
            $id = $tmp;

            if(is_array($globalRef) && in_array($nomClasse,array_keys($globalRef))){
                $listeElem = $globalRef[$nomClasse];

                // On vérifie si l'objet existe déjà
                if (count($listeElem)>0) {
                    $existeDeja = -1;
                    foreach($listeElem as $idElem => $elem){
                        if($idElem == $id){
                            $existeDeja = $idElem;
                        }
                    }
                }
                else {
                    $existeDeja = -1;
                }
            }
            else {
                $existeDeja = -1;
            }

			global $__GLOB__;


            // On retourne la référence à l'objet s'il est déjà là
            if($existeDeja>=0){
                //$myNewObj = & $listeElem[$existeDeja];
				$__GLOB__->NoteDebug->Comment("GlobalVar::createObject l'objet $nomClasse (id=$id) existe deja");
                return $globalRef[$nomClasse][$existeDeja];
            }
            // Si l'objet n'éxiste pas on le cré, on le stocke et on le retourne
            else {
                $indice = 0;
                // On reconstruit la liste des paramètres pour les envoyer en string dans un eval
                $param = "";
                if($listeArgs && is_array($listeArgs) ){
                    foreach ($listeArgs as $val){
                        if(is_array($val)){
                            $param_tmp = "array(";
                            foreach($val as $k => $v){
                                if(is_array($v)) {
                                    $param_tmp .= "\"$k\" => array(";
                                    foreach($v as $cle => $valu) {
                                        $param_tmp .= "\"$cle\" => \"$valu\", ";
                                    }
                                    $param_tmp .= "), ";
                                }else {
                                    $param_tmp .= "\"$k\" => \"$v\", ";
                                }
                            }
                            $param_tmp = mb_substr($param_tmp, 0, -2, PROJECT_CHARSET);
                            $param_tmp .= ")";
                        }
                        else {
                            $param_tmp = "\"".$val."\"";
                        }

                        if($indice > 0){
                            $param .= ",".$param_tmp;
                        }
                        else {
                            $param .= $param_tmp;
                        }

                        $indice++;
                    }
                }

                // Si la classe de l'objet n'est pas encore connue, on inclue le fichier correspondant
                if (!class_exists($nomClasse,false)){
                	die('ERREUR: la classe ' . $nomClasse . ' n\'a pas été incluse correctement');
                    //global $__GLOB__, $SITE_NAME, $SITE_ID;
                }

                // On instancie l'objet avec ses paramètres
				$__GLOB__->NoteDebug->Comment("GlobalVar::createObject l'objet $nomClasse (id=$id) n'existe pas, on le crée : '\$myNewObj = new ".$nomClasse."(".$param.");'");
                eval("\$myNewObj = new ".$nomClasse."(".$param.");");

                // On stocke l'objet dans le tableau statique
                $globalRef[$nomClasse][$id] = $myNewObj;

                if(isset($this->ListElemCree[$nomClasse."§§".$id."§§".$param])){
                    $this->ListElemCree[$nomClasse."§§".$id."§§".$param] ++;
                }
                else{
                    $this->ListElemCree[$nomClasse."§§".$id."§§".$param]=1;
                }

                // On retourne la référence à l'objet
                return $globalRef[$nomClasse][$id];

            }
        }
    }

    /**
	 * creation de l'id d'indexation des elements crees
	 * pour etre sur de ne pas creer plusieurs fois le meme element
	 * ou visuel
	 *
	 * @param $var : la liste des arguments pour la construction de l'objet
	 * @param string $id : variable contenant l'id généré
	 */
    function getIDCreate($var,&$id){

        foreach($var as $val){
            if(!is_array($val)){
                if(mb_strlen($id, PROJECT_CHARSET)>0){
                    $id .= "-";
                }

                $id .= $val;
            }
            else{
                $this->getIDCreate($val,$id);
            }
        }
    }

	public static function isBackofficeInterface($script){
		return (preg_match('/(\/r(estricted)?\/)|(\/p(rivate)?\/)|(\/t(rad)?\/)/', $script));
	}
}
?>

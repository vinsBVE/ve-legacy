<?php

/**
 * @author MA
 * @version 1.0
 * @created 04-mars-2008 11:03:21
 *
 * Classe de gestion de la personnalisation des réponses aux demandes
 *
 */
class SaisieReponseDemande {

	/**
	 * Le format de la saisie
	 * @var string
	 */
	protected $format;
	/**
	 * La langue de la saisie
	 * @var string
	 */
	protected $langue;
	/**
	 * Le contenu de la saisie
	 * @var string
	 */
	protected $contenu;
	/**
	 * Le type de la demande à laquelle correspond la saisie
	 * @var string
	 */
	protected $type;
	/**
	 * L'id de la société à qui appartient la saisie
	 * @var int
	 */
	protected $IDSociete;

	/**
	 * Tableau regroupant les "paramètres dynamique" dans les différentes langues
	 * @var array
	 */
    private $tabParam = array();

    /**
	 * Tableau regroupant les différentes langues
	 * @var array
	 */
    private $tabLangue=array('En','De','Fr','Es','It');

/* ----------------------------------------------------------------
 *  Constructeur et destructeur
 * ----------------------------------------------------------------
 */
    /**
     * Constructeur
     */
	function __construct(){
	    foreach($this->tabLangue as $lang){
	        $this->tabParam[$lang] = array('name' => Translate(1385,$lang),'mail' => Translate(1386,$lang),'prod' => Translate(1388,$lang));
	    }
	}

	/**
	 * Destructeur
	 */
	function __destruct(){
	    unset($this->format);
	    unset($this->langue);
	    unset($this->contenu);
	    unset($this->type);
	    unset($this->IDSociete);
	    unset($this->tabParam);
	    unset($this->tabLangue);
	}

/* ----------------------------------------------------------------
 *  Les méthodes de traitement
 * ----------------------------------------------------------------
 */
	/**
	 * Initialise la SaisieReponseDemande en récuppérant les infos dans la base
	 *
	 * @param string $format   Le format de la saisie
	 * @param string $langue   La langue de la saisie
	 * @param string $type     Le type de la demande
	 * @param int $idSociete   L'id de la saisie
	 * @return bool    true si l'initialisation a réussie, false sinon
	 */
	public function initFromBD($format, $langue, $type, $idSociete){
        $initIsOk = false;

        $this->format = mb_strtoupper($format, PROJECT_CHARSET);
	    $this->langue = ucfirst(strtolower($langue));
	    $this->type = ucfirst(strtolower($type));
	    $this->IDSociete = $idSociete;

	    $sql_query="SELECT
	    			    Reponse
	              	FROM
	                	SaisieReponseDemande
	                WHERE
	                	IDSociete = $this->IDSociete
	                	AND TypeDemande = '$this->type'
	                	AND Langue = '$this->langue'
	                	AND Format = '$this->format'
	               ";

        $sql_result = mysql_load_balanced_query($sql_query);

		if($sql_result && $row_result = mysql_fetch_array($sql_result)){
            $this->contenu = stripslashes($row_result['Reponse']);
            $initIsOk = true;
		}

		return $initIsOk;
	}

	/**
	 * Initialise la SaisieReponseDemande
	 *
	 * @param string $format   Le format de la saisie
	 * @param string $langue   La langue de la saisie
	 * @param string $type     Le type de la demande
	 * @param int $idSociete   L'id de la saisie
	 * @param string $contenu  Le contenu de la saisie
	 */
	public function initFullParam($format, $langue, $type, $idSociete, $contenu){
	    $this->format = mb_strtoupper($format, PROJECT_CHARSET);
	    $this->langue = ucfirst(strtolower($langue));
	    $this->type = ucfirst(strtolower($type));;
	    $this->IDSociete = $idSociete;
	    $this->contenu = $contenu;
	}

	/**
	 * Sauvegarde une nouvelle SaisieReponseDemande instanciée via initFullParam
	 * @return bool
	 */
	public function save(){
        $insertIsOk = false;

	    $sql_query="INSERT INTO
        				SaisieReponseDemande
        				(
        					IDSociete,
	                		TypeDemande,
	                		Langue,
	                		Format,
	                		Reponse
	                	)
        			VALUES
        				(
            				$this->IDSociete,
    	                	'$this->type',
    	                	'$this->langue',
    	                	'$this->format',
    	    			    '".addslashes($this->contenu)."'
    	    			)
	               ";
	    $sql_result = mysql_load_balanced_query($sql_query);
	    if($sql_result){
            $insertIsOk = true;
	    }

	    return $insertIsOk;
	}

	/**
	 * Enregistre les modifications sur une SaisieReponseDemande existante
	 * @return bool
	 */
	public function update(){
        $updateIsOk = false;

	    $sql_query="UPDATE
        				SaisieReponseDemande
        			SET
	    			    Reponse = '".addslashes($this->contenu)."'
	                WHERE
	                	IDSociete = $this->IDSociete
	                	AND TypeDemande = '$this->type'
	                	AND Langue = '$this->langue'
	                	AND Format = '$this->format'
	               ";

	    $sql_result = mysql_load_balanced_query($sql_query);
	    if($sql_result){
            $updateIsOk = true;
	    }

	    return $updateIsOk;
	}

	/**
	 * Retourne vrai si la SaisieReponseDemande est déjà présente dans la base de données, faux sinon
	 * @return bool
	 */
	public function exists(){
	    $exists = false;

	    $sql_query="SELECT
	                   Count(1) as Nb
	              	FROM
	                	SaisieReponseDemande
	                WHERE
	                	IDSociete = $this->IDSociete
	                	AND TypeDemande = '$this->type'
	                	AND Langue = '$this->langue'
	                	AND Format = '$this->format'
	               ";

        $sql_result = mysql_load_balanced_query($sql_query);

		if($sql_result && $row_result = mysql_fetch_array($sql_result)){
            if($row_result['Nb'] > 0){
                $exists = true;
            }
		}

		return $exists;
	}

	/**
	 * Supprime la SaisieReponseDemande de la base de données
	 * @return bool
	 */
	public function delete(){
	    $deleteIsOk = false;

	    $sql_query="DELETE FROM
        				SaisieReponseDemande
	                WHERE
	                	IDSociete = $this->IDSociete
	                	AND TypeDemande = '$this->type'
	                	AND Langue = '$this->langue'
	                	AND Format = '$this->format'
	               ";

	    $sql_result = mysql_load_balanced_query($sql_query);
	    if($sql_result){
            $deleteIsOk = true;
	    }

	    return $deleteIsOk;
	}

	/**
	 * Retourne vrai si le format de la saisie affichée est HTML, faux sinon
	 * @return bool
	 */
	public function isFormatHTML(){
	    $isHTML = false;
	    if($this->format == 'HTML'){
            $isHTML = true;
	    }
	    return $isHTML;
	}

	/**
	 * Retourne la valeur par défaut d'une saisie selon le type
	 * @return string
	 */
	public function getDefaultReponse(){
	    global $l,$NOM_DU_PRODUIT,$EMAIL_DU_CONTACT,$TEL_SERVICE_CLIENT;
	    $NOM_DU_PRODUIT = $this->getTabParam($l,'prod');
	    $EMAIL_DU_CONTACT = $this->getTabParam($l,'mail');
	    switch($this->type){
	        case 'Doc' :
				$defaultSaisieHTML = TranslateReplace(1359,$this->langue);
				break;
	        case 'Devis' :
				$defaultSaisieHTML = TranslateReplace(1358,$this->langue);
				break;
	        case 'Ou' :
				$defaultSaisieHTML = TranslateReplace(1366,$this->langue);
				break;
	        case 'Rdv' :
				$defaultSaisieHTML = TranslateReplace(1585,$this->langue);
				break;
		}

	    //le format TXT n'est pas géré ds le système actuel
	    if($this->format == 'TXT'){
            $defaultSaisie = $defaultSaisieHTML;
        }
        else{
            $defaultSaisie = $defaultSaisieHTML;
        }

        return $defaultSaisie;
	}

/* ----------------------------------------------------------------
 *  Les accesseurs
 * ----------------------------------------------------------------
 */
	public function getFormat(){
	    return $this->format;
	}

    public function getLangue(){
	    return $this->langue;
	}

    public function getContenu(){

	    return $this->contenu;
	}

    public function getType(){
	    return $this->type;
	}

    public function getIDSociete(){
	    return $this->IDSociete;
	}

	public function getTabParam($langue,$name){
	    return $this->tabParam[$langue][$name];
	}


/* ----------------------------------------------------------------
 *  Les modificateurs
 * ----------------------------------------------------------------
 */

    public function setFormat($format){
	    $this->format = mb_strtoupper($format, PROJECT_CHARSET);
	}

    public function setLangue($langue){
	    $this->langue=ucfirst(strtolower($langue));
	}

    public function setContenu($contenu){
	    $this->contenu = $contenu;
	}

    public function setType($type){
	    $this->type=ucfirst(strtolower($type));
	}

    public function setIDSociete($idsoc){
	    $this->IDSociete = $idsoc;
	}
}
?>

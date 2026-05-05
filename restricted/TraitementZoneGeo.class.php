<?php

/**
 * classe de traitement de la zone Geo
 *
 * deux versions de la zone d'une societe
 * ListeZoneGeo dans Societe (formatage des pays IN et des pays OUT)
 * RefPays dans AssoSocietePays (liste des pays in)
 */

include_once(Application::getPathBeginning()."/scripts/UpCountry.fun.php");
include_once(Application::getPathBeginning()."/scripts/DownCountry.fun.php");

class TraitementZoneGeo{

    /**
     * @var string
     * liste zone geo telle qu'elle est dans le champ ListeZoneGeo de Societe
     */
    private $listeZoneGeo;

    /**
     * @var array
     * liste des pays de la zone couverte
     */
    private $listePays;

    public function __construct(){

    }

    /**
     * modifie listeZoneGeo
     *
     * @param string $listeZone
     */
    public function setListeZoneGeo($listeZone){
        $this->listeZoneGeo = $listeZone;
    }

    /**
     * retourne listeZoneGeo
     *
     * @return string
     */
    public function getListeZoneGeo(){
        return $this->listeZoneGeo;
    }

    /**
     * modifie l'attribut listePays
     *
     * @param array $liste
     */
    public function setListePays($liste){
        $this->listePays = $liste;
    }

    /**
     * retourne listePays
     *
     * @return array
     */
    public function getListePays(){
        return $this->listePays;
    }

    /**
     * ajoute un pays a la liste des pays
     *
     * @param int $pays
     */
    public function addPays($pays){
        if(!in_array($pays,$this->listePays)){
            $this->listePays[] = (int)$pays;
        }
    }

    /**
     * enleve un pays de la liste
     *
     * @param id
     */
    public function removePays($pays){

        $listeTmp = array();
        foreach($this->listePays as $idPays){
            if($idPays != $pays){
                $listeTmp[] = $idPays;
            }
        }

        $this->listePays = $listeTmp;
    }

    /**
     * transforme listeZoneGeo en listePays
     * en prenant en compte les pays exclus
     *
     * @return array
     *
     */
    public function translateToListePays(){

        //on s'assure de partir de 0
        $this->listePays = array();

        //on decoupe listeZoneGeo par rapport au ;
        $decoupeZone = preg_split("/;/",$this->listeZoneGeo);
        $nbZone = count($decoupeZone);

        //les infos sont par groupe de 3
        //1 l'id du pays
        //2 le nom du pays : IN(ou out)
        //3 IN ou OUT
        for($i=0;$i<$nbZone;$i=$i+3){
            $idPays = $decoupeZone[$i];
            $detailPays = $decoupeZone[$i+1];
            $inOut = $decoupeZone[$i+2];

            //on reorganise les infos
            $liste[$inOut][] = (int)$idPays;
        }

        $listeTmpOut = array();
        if (array_key_exists('OUT',$liste)) {
	        foreach($liste["OUT"] as $paysOut){
	            //on prend tous les peres
	            $listePlusOut = UpCountry($paysOut);
	            $listeTmpOut = array_merge($listePlusOut,$listeTmpOut);
	        }
        }

        $listeTmpOut = array_unique($listeTmpOut);

        //on traite les pays IN
        if (array_key_exists('IN',$liste)) {
	        foreach($liste["IN"] as $idPays){
	            //on met tous les fils (de niveau le plus bas)
	            $lesFils = DownCountry($idPays);
	            if(count($lesFils)<1){
	                $this->addPays($idPays);
	            }
	            else{
	                foreach($lesFils as $unFils){
	                    if(!in_array($unFils,$listeTmpOut)){
	                        $this->addPays($unFils);
	                    }
	                }
	            }
	        }
        }

        //on enleve le monde qui sera rajouté s'il faut dans minimalizeZone
        $this->removePays(8318);

        //on traite les pays OUT
        if (array_key_exists('OUT',$liste)) {
	        foreach($liste["OUT"] as $indice => $idPays){
	            //il faut enlever de la liste le pays au-dessus (s'il y est)
	            //et mettre tous ses fils sauf le pays out dans la liste
	            //valable uniquement si le pays est de niveau 0
	            //sinon on enleve tous les fils
	            $sqlLevel = "SELECT Level,C_Fr FROM common.Country WHERE ID = '".$idPays."'";
	            $resLevel = mysql_load_balanced_query($sqlLevel);
	            $rowsLevel = mysql_fetch_assoc($resLevel);
	            $levelPays = $rowsLevel["Level"];

	            if($levelPays == 0){
		            //on recupere les pays au-dessus
		            $paysUp = UpCountry($idPays);
		            foreach($paysUp as $unPaysUp){
		                $indice = array_search($unPaysUp,$this->listePays);
		                if($indice !== FALSE){//le pere est dans la liste
		                    //on l'enleve et on rajoute tous ses fils
		                    $this->removePays($unPaysUp);

		                    //on ajoute ses fils (1er niveau uniquement)
		                    $sql = "SELECT ID,C_Fr FROM common.Country WHERE RefLevelSup = ".$unPaysUp;
		                    $res = mysql_load_balanced_query($sql);
		                    while($rows = mysql_fetch_assoc($res)){
		                        $unPaysDown = $rows["ID"];
		                        if($unPaysDown != $idPays && $unPaysDown != $unPaysUp){
		                            $this->addPays($unPaysDown);
		                        }
		                    }
		                }
		            }
	            }
	            else{
	                //on prend les fils et on les enleve de la liste
	                $paysDown = DownCountry($idPays);
	                foreach($paysDown as $unPaysDown){
	                    $this->removePays($unPaysDown);
	                }
	            }
	        }
        }

        array_unique($this->listePays);
        $this->minimalizeZone();

        return $this->listePays;
    }

    /**
     * minimalise la liste des pays en essayant de regrouper par contient / groupements de pays
     * pour chaque pays de niveau > 0 regarde si tousles enfants sont presents
     * si c'est le cas on enleve les enfants et on met le groupe a la place
     */
    function minimalizeZone(){
        $sql = "SELECT ID FROM common.Country WHERE Level != 0 ORDER BY Level ASC";
        $res = mysql_load_balanced_query($sql);
        while($rows = mysql_fetch_assoc($res)){

            //on prend que les enfants directs
            $sqlEnfants = "SELECT ID FROM common.Country WHERE RefLevelSup = ".$rows["ID"];
            $resEnfants = mysql_load_balanced_query($sqlEnfants);
            $lesEnfants = array();
            while($rowsEnfants = mysql_fetch_assoc($resEnfants)){
                $lesEnfants[] = $rowsEnfants["ID"];
            }

            $tousLesEnfantsPresents = true;
            $onEnleve = array();
            foreach($lesEnfants as $unEnfant){
                //echo "regarde si ".$unEnfant." est dans la liste";
                if(!in_array($unEnfant,$this->listePays)){
                    $tousLesEnfantsPresents = false;
                    break;
                }
                else{
                    $onEnleve[] = $unEnfant;
                }
            }

            if($tousLesEnfantsPresents){ //on enleve les enfants
                foreach($onEnleve as $paysAenlever){
                    $this->removePays($paysAenlever);
                }

                //on met le pere
                if(!in_array($rows["ID"],$this->listePays)){
                    $this->addPays($rows["ID"]);
                }
            }
        }
    }

    /**
     * retourne true si listePays correspond a listeZoneGeo
     * false sinon
     *
     * @return boolean
     */
    public function compareListeZoneGeoEtListePays(){
        $listePaysDepart = $this->listePays;
        $this->translateToListePays();

        //on compare la liste cree avec la liste de depart
        foreach($listePaysDepart as $idPaysDepart){
            if(in_array($idPaysDepart,$this->listePays)){
                $nbOK++;
            }
        }

        //dans l'autre sens
        foreach($this->listePays as $idPaysDepart){
            if(in_array($idPaysDepart,$listePaysDepart)){
                $nbOK2++;
            }
        }

        if($nbOK == count($listePaysDepart) && $nbOK2 == count($this->listePays)){
            return true;
        }
        else{
            return false;
        }
    }

    /**
     * verifie que les zones geo couvertes par les deux attributs sont identiques
     * meme si les tableaux ne sont aps exactement les meme
     *
     * @return boolean
     */
    public function compareCouvertureZone(){

        $listeDepart = $this->listePays;

        //on recupere la zone couverte par lisetZoneGeo
        $this->translateToListePays();
        foreach($this->listePays as $idPays){
            $down = DownCountry($idPays);
            $down[] = $idPays;
            $sql = "SELECT Level,ID FROM common.Country WHERE ID IN (".implode(",",$down).")";
            $res = mysql_load_balanced_query($sql);
            while($rows = mysql_fetch_assoc($res)){
                if($rows["Level"]==0){
                    $couvertureListeZoneGeo[] = $rows["ID"];
                }
            }
        }
        array_unique($couvertureListeZoneGeo);



        //on recupere la zone couverte par ListePays
        foreach($listeDepart as $idPays){
            $down = DownCountry($idPays);
            $down[] = $idPays;
            $sql = "SELECT Level,ID FROM common.Country WHERE ID IN (".implode(",",$down).")";
            $res = mysql_load_balanced_query($sql);
            while($rows = mysql_fetch_assoc($res)){

                if($rows["Level"]==0){
                    $couvertureListePays[] = $rows["ID"];
                }
            }
        }
        array_unique($couvertureListePays);

        //on verifie que c'est la meme
        foreach($couvertureListeZoneGeo as $idPays){
            if(in_array($idPays,$couvertureListePays)){
                $nbOK++;
            }
        }

        foreach($couvertureListePays as $idPays){
            if(in_array($idPays,$couvertureListeZoneGeo)){
                $nbOK2++;
            }
        }

        if($nbOK == count($couvertureListeZoneGeo) && $nbOK2 == count($couvertureListePays)){
            return true;
        }
        else{
            return false;
        }
    }
}

?>

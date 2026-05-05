<?php
/**
 * Classe chargée d'opérations élémentaires de selection sur une table
 */
class TableBdd {

    /**
     * Nom de la table sur laquelle la classe opère
     * @private
     * @var string
     */
    var $table;
    /**
     * Liste des champs contenu dans la table
     * @var array
     */
    var $fieldList;
    /**
     * Constructeur
     * @public
     * @return &object
     */
    function TableBdd() {

    }

    /**
     * Retourne le tuple dont l'id est passé en param
     * @public
     * @param mixed $id l'id du tuple à récupérer
     * @return &object ou false si aucun enregistrement n'est retourné
     */
    function &get($id) {
        $query = "SELECT * FROM ".$this->table." WHERE ID = '$id';";
        $res = mysql_load_balanced_cache_query($query);
        return mysql_fetch_object($res);
    }

    /**
     * Retourne une liste de tuple correspondant au critères passés en param
     * @public
     * @param string $field le nom du champ sur lequel la condition de selection opère
     * @param mixed $value la valeur du champ de selection
     * @return &object array la liste des enregistrements retournés.
     */
    function &getBy($field, $value){
        $query = "SELECT * FROM ".$this->table." WHERE $field = '$value';";
        $res = mysql_load_balanced_cache_query($query);
        $retour = array();
        if(is_resource($res))
            while( $obj= mysql_fetch_object($res) ){$retour[$obj->ID] = $obj;}
        return $retour;
    }

    /**
     * Retourne une liste des tuples de la table correspondante ($this->table)
     * @public
     * @return &object array la liste des enregistrements retournés.
     */
    function &getAll(){
        $query = "SELECT * FROM ".$this->table.";";
        $res = mysql_load_balanced_cache_query($query);
        $retour = array();
        if(is_resource($res))
            while( $obj= mysql_fetch_object($res) ){$retour[$obj->ID] = $obj;}
        return $retour;
    }

    /**
     * Retourne la liste des champs de la table correspondante ($this->table)
     * @public
     * @return &object array la liste des enregistrements retournés.
     */
    function &getFieldList(){
    	global $SITE_ID;
    	if(empty($this->fieldList)) {
    	    $res =  mysql_force_balanced_query("SHOW COLUMNS FROM ".$this->table,"SQLAdmin",$SITE_ID,"SQLREAD");
            $this->fieldList = array();
            if(is_resource($res))
                while( $obj= mysql_fetch_object($res) ){$this->fieldList[] = $obj->Field;}
    	}
        return $this->fieldList;
    }
    
    /**
     * Retourne une liste de tuples dont les ids appartiennent à ceux passés en param
     * @public
     * @param mixed $ids tableau ou chaine csv des ids 
     * @return &object array la liste des enregistrements retournés.
     */
    function &getByIdIn($ids){
        $retour = false;
        if(!empty($ids)){
            if(is_array($ids))
                $str_ids = "'".implode('\', \'', $ids)."'";
            else
                $str_ids = $ids;
            $query = "SELECT * FROM ".$this->table." WHERE ID IN ($str_ids);";
            $res =  mysql_load_balanced_cache_query($query);
            $retour = array();
            if(is_resource($res))
                while( $obj= mysql_fetch_object($res) ){
                    $retour[$obj->ID] = $obj;
            }
        }
        return $retour;
    }

    /**
     * Efface les tuples dont le champ passé en paramètre vaut le second paramètre. 
     * @public
     * @param string $field nom du champ sur lequel opère la condition
     * @param mixed $value valeur du champ sur lequel opère la condition
     * @return integer retourne le nombre de lignes affectées.
     */
    function deleteBy($field,$value){
        $value = $value == 'null' ? $value : "'$value'";
        $query = "DELETE FROM ".$this->table." WHERE $field = $value;";
        $res =  mysql_load_balanced_cache_query($query);
        return $res;
    }

    /**
     * Efface les tuples dont les ids appartiennent à ceux passés en param
     * @public
     * @param mixed $ids tableau ou chaine csv des ids 
     * @return integer retourne le nombre de lignes affectées.
     */
    function deleteByIdIn($ids){
        $retour = false;
        if(!empty($ids)){
            if(is_array($ids))
                $str_ids = "'".implode('\', \'', $ids)."'";
            else
                $str_ids = $ids;
            $query = "DELETE FROM ".$this->table." WHERE ID IN ($str_ids);";
            $res =  mysql_load_balanced_cache_query($query);
        }
        return $res;
    }

    /**
     * passe les champs fournis en param à null pour les ids passés
     * @public
     * @param mixed $ids tableau ou chaine csv des ids 
     * @param array $fiels champs à mettre à null 
     * @return integer retourne le nombre de lignes affectées.
     */
    function update2Null($ids, $fields){
        $retour = false;
        if(!empty($ids)&&!empty($fields)){
            $field_list = implode(' = NULL, ', $fields);
            $field_list .= ' = NULL';
            if(is_array($ids))
                $str_ids = "'".implode('\', \'', $ids)."'";
            else
                $str_ids = $ids;
            $query = "UPDATE ".$this->table." SET $field_list WHERE ID IN ($str_ids);";
            $res =  mysql_load_balanced_cache_query($query);
        }
        return $res;
    }

}

?>

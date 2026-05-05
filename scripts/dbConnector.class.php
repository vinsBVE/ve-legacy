<?php
/*
 * Created on 15 mars. 07
 * by Jeff
 * 
 */
 /**
  * Classe permettant une couche d'abstraction mysql basique
  * 
  */
  class dbConnector
  {
  	private  $compteur=0;   // compteur de requêtes
  	private  $result_query; // Résultat d'une requête
  	private  $error;        // message d'erreur
  	private  $last_id=-1;   // Dernier id rentré (auto increment) dans la bd par Insert
  	private  $lastquery;
  
  	/**
  	 *  Constructeur de la classe : Ne fait rien vu que le lien à la base est déjà créé
  	 * @return boolean vrai tout le temps
  	 * @author Jeff
  	 * @since version 0.1 - 15 mars 07
  	 */  	
  	public function dbConnector()
  	{
  				return true;
  	}
  	/**
  	 * Change la base en cours sur le serveur mysql
  	 * @param string $dbname Nom de la base de donnée à laquelle on veut accéder
  	 * @return boolean vrai si tout se passe bien faux dans les autres cas
  	 * @author Jeff
  	 * @since version 0.1 - 15 mars 07
  	 */ 
  	public function changeBaseTo($dbname)
  	{
  		$this->base=$dbname;
 		if (mysql_select_db($this->base))
  			return true;
  		else
			return false;
  	}
   	/**
   	 * Effectue une requète de type "SELECT" sur la base de données
   	 * @param string $query La requète SQL
  	 * @author Jeff
  	 * @since version 0.1 - 15 mars 07
   	 */ 	  	
  	public function select($query)
  	{
  		$this->lastquery=$query;
  		if ($this->result_query=mysql_load_balanced_cache_query($query))
  		{
  			$this->compteur++;
  		}
  		else
  		{
  			$this->error=$this->formateError("Problème lors d'un select");
  		}
  	}
   	/**
   	 * Effectue une requète de type "INSERT" sur la base de données
   	 * @param string $query La requète SQL
  	 * @author Jeff
  	 * @since version 0.1 - 15 mars 07
   	 */ 	  	
  	public function insert($query)
  	{
  		$this->lastquery=$query;
  		if($this->result_query=mysql_load_balanced_cache_query($query))
  		{
	  		$this->last_id=mysql_insert_id();
  			$this->compteur++;
  		}
  		else
  		{
  			$this->error=$this->formateError("Problème lors d'un insert");
  		}
  	}
    /**
   	 * Effectue une requète de type "UPDATE" sur la base de données
   	 * @param string $query La requète SQL
  	 * @author Jeff
  	 * @since version 0.1 - 15 mars 07
   	 */ 	  	
  	public function update($query)
  	{
  		$this->lastquery=$query;
  		if($this->result_query=mysql_load_balanced_cache_query($query))
  		{
  			$this->compteur++;
  		}
  		else
  		{
  			$this->error=$this->formateError("Problème lors d'un update");
  		}  			
  	}
   	/**
   	 * Effectue une requète de type "DELETE" sur la base de données
   	 * @param string $query La requète SQL
  	 * @author Jeff
  	 * @since version 0.1 - 15 mars 07
   	 */ 	  	
  	public function delete($query)
  	{
  		$this->lastquery=$query;
  		if($this->result_query=mysql_load_balanced_cache_query($query))
  		{
  			$this->compteur++;
  		}
  		else
  		{
  			$this->error=$this->formateError("Problème lors d'un delete");
  		}  			
  	}
  	/**
  	 * retourne les infos concernant la dernière requête effectuée
  	 * @return string Infos mysql
  	 * @author Jeff
  	 * @since version 0.1 - 15 mars 07
  	 */
  	public function infos()
  	{
  		return mysql_info();
  	}
	/**
	 * Ferme la connexion à la base de données
	 * @return boolean vrai si on arrive à fermer la connexion, faux dans les autres cas
  	 * @author Jeff
  	 * @since version 0.1 - 15 mars 07
	 */
  	public function close()
  	{
  		return mysql_close();
  	}
	/**
	 * retourne la dernière erreur mysql
	 * @return string Message d'erreur
  	 * @author Jeff
  	 * @since version 0.1 - 15 mars 07
	 */
  	public function getError()
  	{
  		return $this->error;
  	}
  	/**
  	 * Retourne le dernier id rentré dans la base -1=inconnu
  	 * @return int dernier id entré dans la base
  	 * @author Jeff
  	 * @since version 0.1 - 15 mars 07
  	 */
  	public function getLastId()
  	{
  		return $this->last_id;
  	}
  	/**
  	 * retourne le nombre de requètes effectuées depuis la création de l'objet
  	 * @return int nombre de requête effectué avec une instance de cet objet
  	 * @author Jeff
  	 * @since version 0.1 - 15 mars 07
  	 */
  	public function getNbRequetes()
  	{
  		return $this->compteur;
  	}
  	/**
  	 * Vide la mémoire de mysql
  	 * @author Jeff
  	 * @since version 0.1 - 15 mars 07
  	 */
  	public function vide()
  	{
  		mysql_free_result();
  	}
  	/**
  	 * Permet de récuppérer le résultat en accédant par son numéro de ligne. Utile dans le cas d'un requète "count"
  	 * @param int $numligne Numéro de la ligne dont on veut le résultat
  	 * @author Jeff
  	 * @since version 0.1 - 15 mars 07
  	 */
  	public function getResult($numligne)
  	{
  		if ($this->result_query)
  			return mysql_result($this->result_query,$numligne);
  		else
  		{
  			$this->error="Impossible de trouver le résultat, requête invalide :<br/>".mysql_error()."<br/>La requète était :".$this->lastquery;
  			return false;
  		}	
  	}
  	/**
  	 * retourne le résultat de la requête sous la forme d'un tableau
  	 * @param constant $typearray Tableau associatif = MYSQL_ASSOC (par défaut), tableau indexé = MYSQL_NUM, ou les deux = MYSQL_BOTH
  	 * @author Jeff
  	 * @since version 0.1 - 15 mars 07
  	 */
  	public function arrayResult($typearray=MYSQL_ASSOC)
  	{
  		if ($this->result_query)
  			return mysql_fetch_array($this->result_query,$typearray);
  		else
  		{
  			$this->error="Aucun résultat pour effectuer un affichage";
  			return false;
  		}
  	}
  	/**
  	 * retourne le résultat de la requête sous sa forme brute
  	 * @return resource Résultat de la dernière requète  
  	 * @author Jeff
  	 * @since version 0.1 - 15 mars 07
  	 */
  	public function getResult_Query()
  	{
  		return $this->result_query;
  	}
  	/**
  	 * Fonction permettant de formatter le message d'erreur
  	 * @param string $message Un message permettant de préciser dans quel cas on se trouve
  	 * @return string le pied du message d'erreur
  	 * @author Jeff
  	 * @since version 0.1 - 16 mars 07
  	 */
  	private function formateError($message)
  	{
  		return $message." :<br/>".mysql_error()."<br/>La requète était :".$this->lastquery;
  	}  
  	/**
  	 * Retourne le nombre de lignes du résultat
  	 * @author Jeff
  	 * @since version 0.1 - 19 mars 07
  	 */
  	public function NbResult()
  	{
  		return mysql_num_rows($this->result_query);
  	}	
  }
  
?>

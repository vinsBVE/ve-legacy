<?php
/*
 * Created on 13 mars 07
 *
 */
 /**
  * Class permettant de gérer le buffer de lien
  * Pour cela on utilise une table dans une base 
  * de données ou on va stocker les liens à parcourir
  */
 class linksBuffer
 {
 	
 	private $nbliens=0;
 	private $nblienst;
 	private $database;
 	private $lastlink;
 	private $lastlinks;
 	private $lastlinkprofondeur;
 	
 	/**
 	 * Constructeur de la classe
 	 * Connexion à la base
 	 * @param dbConnector database Link de base mysql
 	 * @author jeff
 	 * @version 0.1 
 	 * @access public
 	 */
 	public function linksBuffer($database)
 	{
		if (!$this->database=$database)
		{
   			die('Impossible de se connecter : ' . $this->database->getError().print_r($this->database));			
		}
 	}
	/**
	 * Calcul le nombre de liens total contenu dans le buffer 
	 * et le place dans $nblienst 
	 * @author Jeff
	 * @version 0.1
	 * @access public
	 */
  	public function calculNbLienst()
 	{
 		$query="SELECT COUNT(Url) FROM CrawlerBuffer";
 		$this->database->select($query);
 		if (!$this->database->getResult_Query()) 
 		{
    		die("Requête calculnblienst invalide : ".$this->database->getError()."\n");
		}
		$this->nblienst=$this->database->getResult(0); 
 	}
 	/**
 	 * Calcul le nombre de lien qu'il reste à parcourrir et le place dans 
 	 * $nbliens
 	 * @author Jeff
 	 * @version 0.1
 	 * @access public
 	 */
  	public function calculNbLiens()
 	{
 		$query="SELECT COUNT(Url) FROM CrawlerBuffer WHERE (Traitement=FALSE);";
 		$this->database->select($query);
 		if (!$this->database->getResult_Query()) 
 		{
    		die("Requête calculnbliens invalide : ".$this->database->getError()."\n");
		}
		$this->nblienst=$this->database->getResult(0); 
 	}
 	/**
 	 * Permet de récuppérer les 30 derniers liens non traités
 	 * ainsi que le dernier lien à traiter (setup les variables, 
 	 * utiliser accesseurs pour avoir les résultats)
	 * @author Jeff
	 * @version 0.1 - 13 mars 07
	 * @access public
 	 */
 	public function lastLinks()
 	{
 		$query="SELECT Url,Profondeur FROM CrawlerBuffer WHERE (Traitement=FALSE) LIMIT 0,30";
 		$this->database->select($query);
 		if (!$this->database->getResult_Query()) 
 		{
    		die("Requête lastLinks invalide : ".$this->database->getError().$query."\n");
		}
		$i=0;
		while ($row = $this->database->arrayResult(MYSQL_NUM))
		{
			if ($i==0)
			{
				$this->lastlink=$row[0];
				$this->lastlinkprofondeur=$row[1];
			}
			else
			{
				$this->lastlinks[sizeof($this->lastlinks)]=$row[0];
			}
   			$i++;
		}	
 	}
 	/**
 	 * Permet d'ajouter des liens dans le buffer
 	 * les doublons sont géré par mysql
 	 * @param int $profondeur profondeur du tableau de liens reçu 
 	 * 						  (les liens sont tous sur la même page donc même profondeur)
 	 * @param Array of string $meslinks Tableau de liens à ajouter dans le buffer
 	 * @author Jeff
 	 * @version 0.1
 	 */
 	public function addLink($meslinks,$profondeur)
 	{
 		$j=sizeof($meslinks);
 		for($i=0;$i<$j;$i++)
 		{
 			//$insertlink=addslashes();
	 		$query="INSERT INTO CrawlerBuffer(Url,Traitement,Profondeur) VALUES(\"".$meslinks[$i]."\",0,$profondeur);";
 			// On execute la requète peut importe si elle marche ou non
 			$this->database->insert($query);
 			$this->database->vide();
 		}
 	}
 	/**
 	 * update le champ traitement du lien pour dire qu'on l'a déjà parcouru.
 	 * @param string url : url à updater dans le buffer
 	 * @author Jeff
 	 * @version 0.1
 	 */
 	public function updateLink($link)
 	{
	 		$query="UPDATE CrawlerBuffer SET Traitement=TRUE WHERE (Url=\"".$link."\");";
 			//@mysql_query($query);
 			$this->database->update($query);
 	}
 	 /**
 	 * Accesseur au lien suivant du buffer à traiter
 	 * @return string lien à traiter
 	 * @author Jeff
 	 * @version 0.1
 	 * @access public
 	 */
 	public function getLastLink()
 	{
 		return $this->lastlink;
 	}
 	 /**
 	 * Accesseur aux 30 derniers liens du buffer
 	 * @return array of string 30 derniers liens du buffer
 	 * @author Jeff
 	 * @version 0.1
 	 * @access public
 	 */
 	public function getLastLinks()
 	{
 		return $this->lastlinks;
 	}	
 	/**
 	 * Accesseur au nombre de liens contenus dans le buffer
 	 * @return int nombre de liens contenus dans le buffer
 	 * @author Jeff
 	 * @version 0.1
 	 * @access public
 	 */
  	public function getNbLiens()
 	{
 		return $this->nbliens;
 	}
 	/**
 	 * Accesseur au nombre de liens à traiter
 	 * @return int nombre de liens à traiter
 	 * @author Jeff
 	 * @version 0.1
 	 * @access public
 	 */
  	public function getNbLienst()
 	{
 		return $this->nblienst;
 	}
 	/**
 	 * Accesseur à la profondeur du lien à traiter
 	 * @return int Profondeur du prochain lien à traiter
 	 * @author Jeff
 	 * @version 0.1
 	 * @access public
 	 */
   	public function getProfondeur()
 	{
 		return $this->lastlinkprofondeur;
 	}
 }
 
 
 
 
?>

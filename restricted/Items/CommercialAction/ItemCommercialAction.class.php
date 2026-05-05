<?php
include_once(Application::getPathBeginning().'/restricted/Items/Abstract/AbstractItem.class.php');
class ItemCommercialAction extends AbstractItem{

    protected function getFieldList(){
        return array(
            'Ref' 			=> true, 
            'RefFiche' 		=> false, 
            'Titre' 		=> false, 
            'Comentaires' 	=> false, 
            'DateActionCo' 	=> false, 
            'IdentifCom' 	=> false, 
            'Validation' 	=> false, 
            'priority' 		=> false,
            'DoMail' 		=> false
        ); 
    }
    
    protected function getTableName(){
        return '`Action co`';
    }

	public function getCommercialActionID(){
        return $this->Ref;
    }
    
    public function getCompanyID(){
        return $this->RefFiche;
    }   
     
    public function setCompanyID($id){
        $this->RefFiche = $id;
    }
    
    public function getTitle(){
        return $this->Titre;
    }
    
    public function setTitle($title){
        $this->Titre = $title;
    }
    
    public function getComment(){
        return $this->Comentaires;
    }
    
    public function setComment($comment){
        $this->Comentaires = $comment;
    }
    
    public function getDate(){
        return $this->DateActionCo;
    }
    
    public function setDate($date='now'){
		if( $value == 'now' ) {
			$this->DateActionCo = date("Y-m-d H:i:s");
		}
		else {
			$this->DateActionCo = $date;
		}
	}
    
    public function getCommercialName(){
        return $this->IdentifCom;
    }
    
    public function setCommercialName($name){
        $this->IdentifCom = $name;
    }
    
    public function getValidationStatus(){
        return $this->Validation;
    }
    
    public function setValidationStatus($state){
        $this->Validation = $state;
    }
    
    public function getPriority(){
        return $this->priority;
    }
    
    public function setPriority($priority){
        $this->priority = $priority;
    }
    
    public function getMailStatus(){
        return $this->DoMail;
    }
    
    public function setMailStatus($state){
        $this->DoMail = $state;
    }
    
	/**
	 * add() adds an action co
	 * preventing from having the same action co twice
	 * @param int $announcerID
	 * @param string $identifcom, name of the commercial
	 * @param string $titre, title of the action co
	 * @param string $comments, action co's comentary field
	 * @param string $validation
	 */
	public function add($announcerID,$identifcom,$titre,$comments,$validation) {
	    $rescheck = self::query("
	    	SELECT DateActionCo 
	    	FROM `Action co`
	    	WHERE
				RefFiche = '".$announcerID."' 
				AND Titre = '".$titre."'
				AND Comentaires = '".addslashes($comments)."'
				AND DateActionCo = '".date("Y-m-d")." 00:00:00'
				AND IdentifCom = '".$identifcom."' 
		");
	    if( mysql_num_rows($rescheck) == 0 ) {
	    	$this->setCompanyID($announcerID);
	    	$this->setDate(date("Y-m-d").' 00:00:00');
	    	$this->setTitle($titre);
	    	$this->setComment(addslashes($comments));
	    	$this->setCommercialName($identifcom);
	    	$this->setValidationStatus($validation);
	    	$this->setPriority('0');
	    	$this->setMailStatus('T');
	        $this->save();        
	    }
	}
	
}

?>
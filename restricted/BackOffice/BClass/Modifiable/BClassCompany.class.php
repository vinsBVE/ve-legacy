<?php
BackOffice::includeBFile('BClass/Modifiable/BClassModifiable.class.php');
BackOffice::includeBFile('BClass/ProductContainer/BClassProductContainerGroup.class.php');

BackOffice::includeItem('ProductVideo/ItemProductVideoCollection.class.php');
BackOffice::includeItem('Product/ItemProductCollection.class.php');
BackOffice::includeItem('KWRef/ItemKWRefCollection.class.php');
BackOffice::includeItem('ProductGroup/ItemProductGroupCollection.class.php');
BackOffice::includeItem('ProductModification/ItemProductModification.class.php');
BackOffice::includeItem('ProductModification/ItemProductModificationCollection.class.php');
/**
 * BClassCompany manages a company through itCompany, itAnnouncer and itCompanyModification tables
 * @author mike
 */
class BClassCompany extends BClassModifiable{

	public $doublonList= false;
	const KeywordAndSpec = 'KeywordAndSpec';
	const Keyword = 'Keyword';
	const Spec = 'Spec';

    /**
     * Instance du service VENG de gestion des groupes de produits.
     *
     * @var ProductGroupService
     */
    private $_productGroupService;

    /**
     * Service de duplication de produit.
     *
     * @var DuplicateProductService
     */
    private $_duplicateProductService;

    /**
     * Map des BClassProduct mis en cache.
     *
     * @var Map
     */
    private $_cachedBClassProductMap;

    /**
     * Liste des ScenarioFullBean mis en cache.
     *
     * @var Map
     */
    private $_cachedScenarioFullBeanMap;

    /**
	 * __construct() will prepare itCompany & itCompanyModification + itAnnouncer
	 * @param int $companyID
	 */
	public function __construct($companyID){
		parent::__construct('itCompany',$companyID,array('itAnnouncer'=>$companyID));
	}

	public function getCompanyID(){
		return (int)$this->itCompany->getID();
	}

	public function getCompanyPassword(){
		return $this->itCompany->getPassword();
	}

	/** ===========================================================================================
	 * Customer Attributes (saved in the modification table)
	 */

	public function getName(){ // company name
		return $this->get('Name');
	}

	public function setName($name){
		$this->set('Name',$name);
	}

	public function getNote(){ // remarque
		return $this->get('RemarqueSociete');
	}

	public function setNote($text){
		$this->set('RemarqueSociete',$text);
	}

	public function getGroup(){ // group name
		return $this->get('Group');
	}

	public function setGroup($name){
		$this->set('Group',$name);
	}

    public function getLabelSocieteRefId(){ // LabelSocieteRefId
		return $this->itCompany->getLabelSocieteRefId();
	}

	public function getWebSite(){ // href to company
		return $this->get('Web');
	}

	public function setWebSite($url){
		$this->set('Web',$url);
	}

	public function getVisibleLink(){ // display link
		return $this->get('WebTag');
	}

	public function setVisibleLink($name){
		$this->set('WebTag',$name);
	}

	public function getCADLink(){
		return $this->get('CADLink');
	}

	public function setCADLink($value){
		$this->set('CADLink',$value);
	}

	public function getJobType(){
		return $this->itAnnouncer->getJobType();
	}

	public function setJobType($value){
		$this->itAnnouncer->setJobType($value);
	}

	public function getExclusMAJAutomatique(){
		return $this->itAnnouncer->getExclusMAJAutomatique();
	}

		public function setExclusMAJAutomatique($value){
		$this->itAnnouncer->setExclusMAJAutomatique($value);
	}



	/**
	 * getLastContentUpdateDate()
	 * @param boolean $notime
	 * 	true  0000-00-00
	 * 	false 0000-00-00 00:00
	 */
	public function getLastContentUpdateDate($notime=false){
		if( $notime ){
			return  substr($this->itAnnouncer->getLastContentUpdateDate(),0,10);
		}
		return $this->itAnnouncer->getLastContentUpdateDate();
	}

    /**
     * Valide la fiche société.
     *
     * @param integer $updateDate Met à jour la date de dernière MAJ.
     *
     * @return void
    */
    function ValidateItemAnnouncer($updateDate = 0) {
        if ($updateDate == 1) {
            $this->itAnnouncer->setLastContentUpdateDate();
            $this->itAnnouncer->save();

            // Reset des champs produits.isChecked.
            $productService = Application::getIocComponent('ProductService');
            $productService->resetIsCheckedFlagsByCompanyId($this->getCompanyID(), WebContextManagerImpl::getSiteId());
        }
    }

	/**
	 * getLastModificationDate()
	 * @param boolean $notime
	 * 	true  0000-00-00
	 * 	false 0000-00-00 00:00
	 */
	public function getLastModificationDate($notime=false){
		if( $notime ){
			return  substr($this->get('LastModificationDate'),0,10);
		}
		return $this->get('LastModificationDate');
	}

	public function setLastModificationDate($date){
		$this->set('LastModificationDate',$date);
	}

	public function getFrame(){ // IDP Frame?
		return $this->get('Frame');
	}

	public function setFrame($useFrame){
		$this->set('Frame',$useFrame);
	}

	public function getVEHTMLCode($language){  //Code HTML VirtualExpo
		return $this->get('HTMLLink',$language);
	}

	public function setVEHTMLCode($language,$value){
		return $this->set('HTMLLink',$language,$value);
	}

	/**
	 * validateChanges() will save the change from ModifCompanyStand to Company
	 * @param boolean $updateDate (if the checkbox update date is checked, we changed the setLastContentUpdateDate in Produit)
	 * TODO note: I started this function, almost complete. only need to check if nothing is missing
	 * TODO need to rename the image as well
	 */
	public function validateChanges($updateDate=true){

		$this->itCompany->setName($this->getName());
		$this->itAnnouncer->setCompanyName($this->getName());
		$this->itCompany->setRemarqueSociete($this->getNote());
		$this->itCompany->setGroup($this->getGroup());
		$this->itCompany->setWeb($this->getWebSite());
		$this->itCompany->setWebTag($this->getVisibleLink());
		$this->itCompany->setCADLink($this->getCADLink());
		$this->itCompany->setLastModificationDate($this->getLastModificationDate());
		$this->itCompany->setFrame($this->getFrame());
		foreach( Application::getAllLanguage() as $language ){
			$this->itCompany->setHTMLLink($language,$this->getVEHTMLCode($language));
		}
		$this->itCompanyModification->delete();
		$this->itCompany->setLastUpDate();
		if( $updateDate ){
			$this->itAnnouncer->setLastContentUpdateDate();
            // Reset des champs produits.isChecked.
            $productService = Application::getIocComponent('ProductService');
            $productService->resetIsCheckedFlagsByCompanyId($this->getCompanyID(), WebContextManagerImpl::getSiteId());
		}
		if( $this->itCompanyModification->getLogoModified() ){
			//$objRecModif->copyLogo($s);
		}
	}

	/** ===========================================================================================
	 * Normal Attributes
	 */

	/**
	 * When a user is validating its modifications, we set the last validation date to now. If no comparable modification, we save the order into the online table
	 * @param $date
	 * @return unknown_type
	 */
	public function setValidClientDate($date = 'now'){
		if( !$this->hasPendingModifications() ) {
			$this->ValidateItemAnnouncer();
		}
        $this->logActionValidation();
		$this->itCompany->setValidClientDate($date);
	}

	public function getCompanyLocation_world(){
		return LibCountry::getLabel($this->itAnnouncer->getCountryID(), Application::getLanguage());
	}

	public function getCompanyLanguage(){
		return $this->itAnnouncer->getLanguage();
	}

	/**
	 * getStatus() gives the satusCom of the company
	 * note: more functions are implemented to interpret this value!
	 * @param optional boolean $absolute, true if you want the absolute value of the StatutCom
	 * @return int, from 1 to 16...
	 * 	<0 offline
	 * 	>0 online
	 */
	public function getStatus($absolute=false){
		if( $absolute ){
			return abs($this->itCompany->getStatutCom());
		}
		return $this->itCompany->getStatutCom();
	}

	public function setStatus($status){
		$this->itCompany->setStatutCom($status);
		$this->itAnnouncer->setCompanyStatus($status);
	}

	/**
	 * getIVPNStatus() returns the company ranking, importance
	 * I > V > P > N
	 * @return I or V or P or N
	 */
	public function getIVPNStatus(){
		return $this->itAnnouncer->getIVPNStatus();
	}

	public function getMAJ2010(){
		return $this->itAnnouncer->getMAJ2010();
	}

	public function getCommercialName(){
		return $this->itCompany->getCommercial();
	}

	public function getTechnicalName(){
		return $this->itCompany->getTechnical();
	}

	public function getPDFsCount(){
		return $this->itAnnouncer->getPDFsCount();
	}

	public function getNewsCount(){
		return $this->itAnnouncer->getNewsCount();
	}

	public function getProductsCount($excludeDeleted = false, $excludeOffline = false){
		if($excludeOffline || $excludeDeleted){
			$itemProductCollection = new ItemProductCollection();
			return count($itemProductCollection->getProductsID($this->itCompany->getID(), $excludeDeleted, $excludeOffline));
		}
		else
			return $this->itAnnouncer->getProductsCount();
	}

	public function getSalonCount(){
		return $this->itAnnouncer->getSalonCount();
	}

	public function getCompaniesInGroupCount(){
		return $this->itAnnouncer->getCompaniesInGroupCount();
	}

	public function getMaxProductCustomer(){
		return $this->itCompany->getMaxProductCustomer();
	}

	public function setMaxProductCustomer($max){
		$this->itCompany->setMaxProductCustomer($max);
	}

	public function getHaveWebSite($language){
		return $this->itAnnouncer->getHaveWebSite($language);
	}

	public function setHaveWebSite($language,$have){
		$this->itAnnouncer->setHaveWebSite($language,$have);
	}

	/**
	 * getCorporateVideos() gets the company's videos, for each language when available
	 * @return ItemProductVideo[language]
	 */
	public function getCorporateVideos(){
		$videos = array();
		$collection = new ItemProductVideoCollection();
		foreach( $collection->getCorporateVideos($this->itCompany->getID()) as $video ){
			$videos[$video->getLanguage()] = $video;
		}
		return $videos;
	}

	/**
	 * getGeographicalZones() parses a zone into 2 array IN and OUT
	 * @example 391;AMERIQUE DU NORD : IN;IN;8334;AMERIQUE LATINE : IN;IN;387;ASIE : OUT;OUT;399;OCEANIE : IN;IN
	 * @return array(
	 *	  'IN'=> array(
	 *		  391 => 'AMERIQUE DU NORD'
	 *		  ,8334 => 'AMERIQUE LATINE'
	 *		  ,399 => 'OCEANIE'
	 *	  )
	 *	  ,'OUT'=> array(
	 *		  387 => 'ASIE'
	 *	  )
	 * )
	 */
	public function getGeographicalZones(){
		$geoZones = array('IN'=>array(),'OUT'=>array());
		$zones = explode(';',$this->itCompany->getGeoZoneList());
		while( $zone = array_shift($zones) ){
			list($name,$status) = explode(' : ',array_shift($zones));
			$geoZones[$status][$zone] = $name;
			array_shift($zones);
		}
		return $geoZones;
	}

	/**
	 * getDivision() gets the name of the division the company is in, if any
	 * @return string, name of the division
	 */
	public function getDivision(){
		return $this->itAnnouncer->getDivision();
	}

	public function setDivision($name){
		$this->itAnnouncer->setDivision($name);
	}

	/**
	 * getUnavailableData() returns the unavailable item $name
	 * @param String $name ('IDPLien','IDPTexte','PDF','Gima','Video','ContactUs','OuAcheter')
	 * @return date
	 */
	public function getUnavailableData($name){
		$serviceImpossibleDate = explode(' ',$this->itAnnouncer->{'getServiceImpossible'.$name}());
		$serviceImpossibleDate = explode('-', $serviceImpossibleDate[0]);
		if(checkdate(intval($serviceImpossibleDate[1]),intval($serviceImpossibleDate[2]),intval($serviceImpossibleDate[0])))
			$serviceImpossibleDate = $serviceImpossibleDate[2].' / '.$serviceImpossibleDate[1].' / '.$serviceImpossibleDate[0];
		else
			$serviceImpossibleDate = '';

		return  $serviceImpossibleDate;
	}

	public function setUnavailableData($Link,$Text,$PDF,$Gima,$Video,$Contact,$WhereToBuyLink){
		foreach( array(
			 'IDPLien'		=> $Link
			,'IDPTexte'		=> $Text
			,'PDF'			=> $PDF
			,'Gima'			=> $Gima
			,'Video'		=> $Video
			,'ContactUs'	=> $Contact
			,'OuAcheter'	=> $WhereToBuyLink
		) as $name => $value ){
			$this->itAnnouncer->{'setServiceImpossible'.$name}($value);
		}
	}

	/**
	 * isOnline() tells whether the company is online or offline
	 * @return boolean, true if online
	 */
	public function isOnline(){
		return Permissions::isOnLine($this->itCompany->getStatutCom());
	}

	static function alphaOrder($subCatA,$subCatB){
		return strcasecmp(
			 $subCatA->getCatName()
			,$subCatB->getCatName()
		);
	}

	/**
	 * getGroupList() returns the groups related to this company
	 * @return BClassProductContainerGroup[groupID]
	 */
	public function getGroupList(){
        // Utilisé pour déterminer si on est sur l'interface de comparaison.
        global $profil;

        // On récupère les groupes (sans les produits pour l'instant).
        $groupList = array();
		$collection = new ItemProductGroupCollection();

		foreach ($collection->getCompanyGroups($this->getCompanyID()) as $groupID => $groupItem) {
			$groupList[$groupID] = new BClassProductContainerGroup($groupItem);
		}

		if (count($groupList) == 0) { // If no group found, we will create the default group
			$bClassProductContainerGroup = $this->_createOtherProductsGroup();
			$groupList[$bClassProductContainerGroup->getID()] = $bClassProductContainerGroup;
		}

        // On va hydrater les produits de chaque groupe (dans l'ordre).
        $productGroupService = Application::getIocComponent('ProductGroupService');
        $siteName = WebContextManagerImpl::getSiteId();

        // Si on est sur droit=ON, CLIENT, STAG ou COMMERCIAL, on ne va afficher :
        // - ni les produits supprimés en attente de validation,
        // - ni les produits créés mais pas encore validés.
        // (Sauf bien sûr si les modifs ont été effectuées par le profil courant.)
        $permission = strtoupper($this->getPermission());
        $excludeModifiedUnlessBy = $permission;
        if ($permission === 'ON' && $profil === 'comp') {
            $excludeModifiedUnlessBy = NULL;
        }

        foreach ($groupList as $groupId => &$group) {
            // On récupère les ids de produits de ce groupe.
            try {
                $productGroupOrderBeanList = $productGroupService->getProductGroupOrderBeansListByGroupId($groupId,
                                                                                                      $siteName,
                                                                                                      $excludeModifiedUnlessBy);
            } catch (FunctionalException $e) {
                $productGroupOrderBeanList = new TypedArrayList('ProductGroupOrderBean');
                Application::getLogManagerInstance()->logStackTrace('groupId', $e);
            }

            foreach ($productGroupOrderBeanList as $productGroupOrderBean) {
                $product = new BClassProduct($productGroupOrderBean->getProductID());
                $group->productList[$productGroupOrderBean->getProductOrder()] = $product;
            }
        }

        return $groupList;
	}

	/**
	 * getKWRefs() returns the KWRef's ID related to this company
	 * @return int[]
	 */
	public function getKWRefs(){
		return ItemKWRefCollection::getKWRefIDList($this->itCompany->getID());
	}

	/**
	 * emptyIDPs() will reset the date of each field $fields in the database
	 * @param string[] $fields array('IDPTexteFr','IDPLienFr',...)
	 */
	public function emptyIDPs($fields){
		return ItemProductCollection::emptyIDPs($this->getCompanyID(),$fields);
	}

	public function getOnlineProductsID(){
		$itemProductCollection = new ItemProductCollection();
		return $itemProductCollection->getOnlineProductsID($this->itCompany->getID());
	}

	public function getOnlineProductsModifiedID(){
		$itemProductCollection = new ItemProductCollection();
		return $itemProductCollection->getOnlineProductsModifiedID($this->itCompany->getID());
	}

	public function hasDuplicateValuesProduct($checkOnlyStrictDoublons=false){
		if( $this->doublonList === false ) {
			$this->initDoublonList();
		}

		if( $checkOnlyStrictDoublons === true ) {
			foreach( $this->doublonList as $idProduct => $product ) {
				if( array_key_exists(self::KeywordAndSpec, $product) )
					return true;
			}
			return false;
		}
		return(!empty($this->doublonList));
	}

	public function getDuplicateValue( $idProduct , &$color){
		if( $this->doublonList === false ) {
			$this->initDoublonList();
		}

		if(array_key_exists($idProduct, $this->doublonList)){
			if(array_key_exists(self::KeywordAndSpec, $this->doublonList[$idProduct])){
				$color = 'red';
				return count($this->doublonList[$idProduct][self::KeywordAndSpec])+1;
			}
			else{
				$color = 'green';
				return count($this->doublonList[$idProduct][self::Keyword])+count($this->doublonList[$idProduct][self::Spec])+1;
			}
		}else{
			return false;
		}
	}

	/**
	 * Initializing the doublon list
	 * Consist of
	 * 'KeywordAndSpec' => ids belonging to this  group
	 * 'Keyword' => ids belonging to this  group
	 * 'Spec' => ids belonging to this  group
	 * '12(productId)'=>array('KeywordAndSpec'=>'matched id','Keyword'=>'matched id','Spec'=>'matched id')
	 * '14(productId)'=>array('KeywordAndSpec'=>'matched id','Keyword'=>'matched id','Spec'=>'matched id')
	 * .....
	 */
	public function initDoublonList(){
        #DefParam Récupération du service de gestion des doublons.
        $duplicateProductService = $this->_getDuplicateProductService();
        $contextBean = WebContextManagerImpl::getContextBean();

        // Initialisation des listes d'objet mis en cache pour optimiser le traitement des doublons.
        $this->_initializeCachedMap();

		$this->doublonList = array();
		$products =array();
		$itemProductCollection = new ItemProductCollection();
		$itemProductCollection->AddWithUniqueID=false;
		$productIDs= $itemProductCollection->getProductsForScenarioComparision($this->itCompany->getID());
		foreach ($productIDs as $ID ){
			$products[] = new BClassProduct($ID);
		}
		$nb_produits = count($products);

        for($i=0;$i<$nb_produits-1;$i++){
            // On récupère les données du scenario du deuxième produit.
            $firstScenarioFullBean = $this->_getCachedScenarioFullBean($contextBean, $products[$i]->getProductID());
            if(NULL === $firstScenarioFullBean) {
                continue;
            }

            for($j=$i+1;$j<$nb_produits;$j++){
                // On récupère les données du scenario du deuxième produit.
                $secondScenarioFullBean = $this->_getCachedScenarioFullBean($contextBean, $products[$j]->getProductID());
                if(NULL === $secondScenarioFullBean) {
                    continue;
                }

                // Initialisation de la variable qui définit si 2 produits ont la m?me def.
                $same_motcle = FALSE;

                #DefParam Vérification des même définitions de scenario ("conceptTermId" + "featureValueId").
                $same_motcle = $duplicateProductService->hasSameDefinition($firstScenarioFullBean,
                                                                           $secondScenarioFullBean);

                // Initialisation de la variable qui définit si 2 produits ont la même spec.
                $sameSpec = FALSE;

                // Si les produits ont la même marque.
                $product_i_spec = trim($products[$i]->getSpecification());
                $product_j_spec	= trim($products[$j]->getSpecification());
                if($product_i_spec == $product_j_spec){
                    if(!empty($product_i_spec)||($product_i_spec==''&&$same_motcle)){

                        #DefParam On vérifie si les produits ont les même specs (Specification.id + ScenarioSpecUnitValue.standardValue).
                        $sameSpec = $duplicateProductService->hasSameScenarioSpecificationUnitValue($firstScenarioFullBean,
                                                                                                    $secondScenarioFullBean);
                    }
                }

                $productID_i = $products[$i]->getProductID();
                $productID_j = $products[$j]->getProductID();

                if($sameSpec && $same_motcle){
                    $this->setDoublonList($productID_i, $productID_j, self::KeywordAndSpec);
                }else if($sameSpec){
                    $this->setDoublonList($productID_i, $productID_j, self::Spec);
                }else if($same_motcle){
                    $this->setDoublonList($productID_i, $productID_j, self::Keyword);
                }
            }
        }
	}

	public function setDoublonList($i,  $j, $listToAdd){
		$this->doublonList[$i][$listToAdd][$j] = $j;
		$this->doublonList[$j][$listToAdd][$i] = $i;

		if(!array_key_exists($listToAdd, $this->doublonList)){
			$this->doublonList[$listToAdd] = array($i);
		}else if(!in_array($i, $this->doublonList[$listToAdd])){
			$this->doublonList[$listToAdd][] = $i;
		}

		if(!array_key_exists($listToAdd, $this->doublonList)){
			$this->doublonList[$listToAdd] = array($i);
		}else if(!in_array($j, $this->doublonList[$listToAdd])){
			$this->doublonList[$listToAdd][] = $j;
		}
	}

	/**
	 * getLogo() returns the logo partial URL of the current company
	 * @return string, partial URL
	 */
	public function getLogo(){
		$filename = '../images_'.Application::getSiteId().'/logo-p/L'.$this->itCompany->getID();
		if( $this->itCompanyModification && $this->itCompanyModification->getLogoModified() && file_exists($filename.'Modification.gif') ){
			return 'logo-p/L'.$this->itCompany->getID().'Modification.gif';
		}
		else if( file_exists($filename.'.gif') ){
			return 'logo-p/L'.$this->itCompany->getID().'.gif';
		}
		else{
			return '2ai/ls-'.$langue.'.gif';
		}
	}

	/**
	 * setLogo() only sets a flag inside the modification table
	 * TODO this function should be modified and take the actual image once the popup will be imported
	 * @param boolean $modified, true if modified
	 */
	public function setLogo($modified){
		$this->itCompanyModification->setLogoModified($modified);
	}

	/** ===========================================================================================
	 * Company Detail Info
	 * (Info fiche in 1. Product DROIT=ON)
	 * Asso Commercial = $this->getCommercialName()
	 * Date dernière modif = $this->getLastModificationDate()
	 * Ouverture IDP + presse dans popup avec Frame di = $this->getFrame() / $this->setFrame($useFrame)
	 */

	public function getContactName(){ // Contact fiche
		return $this->itAnnouncer->getContactName();
	}

	public function getContactEmail(){ // mail
		return $this->itAnnouncer->getContactEmail();
	}

	public function getContactEmailFormat(){ // format du mail
		return $this->itAnnouncer->getContactEmailFormat();
	}

	public function getNoNewsMail(){ // exclure des mailing
		return $this->itAnnouncer->getNoNewsMail();
	}

	public function getContactPhone(){ // Téléphone
		return $this->itAnnouncer->getNewsPhone();
	}

	public function getRating(){ // Coef d'importance
		return $this->itCompany->getRating();
	}

	public function getIsLockedSuggestion(){ //Bloquer la suggestion des KW pour les non abonnés
		$status = abs($this->itCompany->getStatutCom());
		return $this->itCompany->getIsLockedSuggestion() && $status != 3 && $status !=13;
		// does not lock for subscriber and branding
	}

	public function setIsLockedSuggestion($isLocked){ //Bloquer la suggestion des KW pour les non abonnés
		$this->itCompany->setIsLockedSuggestion($isLocked);
	}

	/**
	 * Return TechnicalContactInfo if it is not null. Else return Main Contact Info.
	 * Contains MrMme, Prenom, Nom, Email
	 */
	public function getTechnicalContactInfo() {
		$contactInfo = array();
		if ($this->itAnnouncer->getTechnicalContactLastName() && $this->itAnnouncer->getTechnicalContactEmail()) {
				$contactInfo['MrMme'] = $this->itAnnouncer->getTechnicalContactGender();
				$contactInfo['Prenom'] = $this->itAnnouncer->getTechnicalContactFirstName();
				$contactInfo['Nom'] = $this->itAnnouncer->getTechnicalContactLastName();
				$contactInfo['Email'] = $this->itAnnouncer->getTechnicalContactEmail();
		}else{
				$contactInfo = $this->getMainContactInfo();
		}

		return $contactInfo;
	}

	/**
	 * Return return Main Contact Info.
	 * Contains MrMme, Prenom, Nom, Email
	 */
	public function getMainContactInfo() {
		$contactInfo = array();
		$contactInfo['MrMme'] = $this->itAnnouncer->getMainContactGender();
		$contactInfo['Prenom'] = $this->itAnnouncer->getMainContactFirstName();
		$contactInfo['Nom'] = $this->itAnnouncer->getMainContactLastName();
		$contactInfo['Email'] = $this->itAnnouncer->getMainContactEmail();
		$contactInfo['Telephone'] = $this->itAnnouncer->getMainContactPhone();
		$contactInfo['Language'] = $this->itAnnouncer->getLanguage();
		$contactInfo['MailFormat'] = $this->itAnnouncer->getContactEMailFormat();
		include_once(Application::getPathBeginning().'/restricted/FSProperty.php');
		$contactInfo['FullName'] = getContactFullName($contactInfo);
		return $contactInfo;
	}

	/**
	 * Return News Contact Info.
	 * Contains MrMme, Prenom, Nom, Email
	 */
	public function getNewsContactInfo() {
		$contactInfo = array();
		if ($this->itAnnouncer->getNewsContactLastName() && $this->itAnnouncer->getNewsContactEmail()) {
			$contactInfo['MrMme'] = $this->itAnnouncer->getNewsContactGender();
			$contactInfo['Prenom'] = $this->itAnnouncer->getNewsContactFirstName();
			$contactInfo['Nom'] = $this->itAnnouncer->getNewsContactLastName();
			$contactInfo['Email'] = $this->itAnnouncer->getNewsContactEmail();
			$contactInfo['Telephone'] = $this->itAnnouncer->getNewsContactPhone();
			$contactInfo['Language'] = $this->itAnnouncer->getNewsContactLanguage();
			$contactInfo['MailFormat'] = $this->itAnnouncer->getNewsContactEMailFormat();
		}else{
			$contactInfo = $this->getMainContactInfo();
		}
		return $contactInfo;
	}

	/**
	 * Refer to issue 1299
     *
     * @deprecated
	 */

	public function check_unavailable_IDPLien(){
		if (count(ItemProductCollection::getProductIDsWithFilledEngIDPLink($this->getCompanyID())) > (0.95 * $this->getProductsCount(true, true))) {
			return TRUE;
        } else {
			return FALSE;
        }
	}

    /**
     *
     * @return boolean
     *
     * @deprecated
     */
	public function check_unavailable_IDPTexte(){
		if(count(ItemProductCollection::getProductIDsWithFilledEngIDPText($this->getCompanyID()))>(0.95*$this->getProductsCount(true, true)))
			return TRUE;
		else
			return FALSE;
	}

	public function check_unavailable_PDF(){
		if($this->itAnnouncer->getPDFsCount()>0)
			return true;
		else
			return false;
	}

	public function check_unavailable_Gima(){
	    try {
	        $companyManager = Application::getCompanyManagerInstance();
	        return $companyManager->hasAvailableGimaService($this->getCompanyID(), Application::getSiteId());
	    } catch (Exception $e) {
	        Application::getLogManagerInstance()->logStackTrace('company', $e);
	    }
	}

	public function check_unavailable_Video(){
		return ($this->itAnnouncer->getVideoCount()>0);
	}

	/**
	 * Additional Queries
	 */

	public function getAssoCat(){
		$assoCat = '';
		$query = AbstractItem::query("
			SELECT Cat.AssoTech
			FROM ".Application::getSiteId().".Cat
			WHERE ID IN
				(
					SELECT CatDefSite
					FROM " . Application::getContextBean()->getPrefixDatabaseData() . ".Annonceurs
					WHERE RefFiche = ".$this->getCompanyID()."
				)
		");
		while( $info = mysql_fetch_assoc($query) ){
			$assoCat = $info['AssoTech'];
		}
		return $assoCat;
	}

	/**
	 * Returns an associative array with a list of kwref with their google rank.
	 * $KWRefList = array(
	 * 			Null => array( // PositionGoogleG = null
	 * 				ID_KWREF_1 => kwref_1_detail,
	 * 				ID_KWREF_2 => kwref_2_detail,
	 * 				...),
	 * 			NC => array( // PositionGoogleG = 0
	 * 				ID_KWREF_3 => kwref_3_detail,
	 * 				ID_KWREF_4 => kwref_4_detail,
	 * 				...),
	 * 			Fr => array( // order by PositionGoogleG with PositionGoogleG > 0
	 * 				ID_KWREF_5 => kwref_5_detail,
	 * 				ID_KWREF_6 => kwref_6_detail,
	 * 				...),
	 * 			En => array( // order by PositionGoogleG with PositionGoogleG > 0
	 * 				ID_KWREF_5 => kwref_5_detail,
	 * 				ID_KWREF_7 => kwref_7_detail,
	 * 				...),
	 * 			...))
	 *
	 * @return Array
	 */
	public function getKWRefListWithGoogleRank() {

		$query = $this->getQueryForGoogleRankKWRefList();

        $KWRefList = array();
		$result = AbstractItem::query($query);
        while($result && ($kwref = mysql_fetch_assoc($result))) {
			if(is_null($kwref['pos'])) {
				$kwref['pos'] = '-';
				$kwref['cssClass'] = 'none';
				$KWRefList['Null'][$kwref['ID']] = $kwref;
			}
			elseif($kwref['pos'] == -1) {
				$kwref['pos'] = '>50';
				$kwref['cssClass'] = 'veryBad';
				$KWRefList['Temp'][$kwref['Langue']][$kwref['ID']] = $kwref;
			}
			elseif($kwref['pos'] == 0) {
				$kwref['pos'] = 'nc';
				$kwref['cssClass'] = 'veryBad';
				$KWRefList['NC'][$kwref['ID']] = $kwref;
			}
			else {
				if(!isset($KWRefList[$kwref['Langue']][$kwref['ID']]) || ($kwref['pos'] < $KWRefList[$kwref['Langue']][$kwref['ID']]['pos'])) {
					$kwref['cssClass'] = 'bad';
					if($kwref['pos'] < 6) $kwref['cssClass'] = 'excelent';
					elseif($kwref['pos'] < 11) $kwref['cssClass'] = 'good';
					$KWRefList[$kwref['Langue']][$kwref['ID']] = $kwref;
				}
			}
		}
		if (array_key_exists('Temp',$KWRefList)) {
			foreach($KWRefList['Temp'] as $lang => $KWRefArray) {
				foreach($KWRefArray as $IDKWRef => $data) {
					if (!isset($KWRefList[$lang][$IDKWRef]))#2586-c28 : duplicate keyword
					  $KWRefList[$lang][$IDKWRef] = $data;
				}
			}
		}
		unset($KWRefList['Temp']);

		return $KWRefList;
	}

	/**
	 * Returns query string to get KWRef list with its google rank.
	 *
	 * @return String
	 */
	protected function getQueryForGoogleRankKWRefList() {
		$sqlKWRefSgList = array();
		foreach(Application::getAllLanguage() as $lang) {
			$sqlKWRefSgList[] = 'KWRef.'.$lang.'Sing AS '.$lang;
		}

		$query = '
		SELECT DISTINCT
			KWRef.ID,
			NivRefFr,
			NivRefEn,
			NivRefDe,
			NivRefEs,
			NivRefIt,
                        Concept.status,
			' . implode(', ', $sqlKWRefSgList) . '
		FROM
			KWRef
        INNER JOIN ScenarioKwRef
            ON ScenarioKwRef.kwRefId = KWRef.ID
		INNER JOIN Produit
            ON Produit.scenarioId = ScenarioKwRef.scenarioId
        INNER JOIN Concept
            ON KWRef.conceptId = Concept.ID
		WHERE
			Produit.RefSociete = '.$this->getCompanyID().'
			AND Produit.VisibleEnLigne != 0
		UNION ALL
		SELECT
			KWRef.ID,
			NivRefFr,
			NivRefEn,
			NivRefDe,
			NivRefEs,
			NivRefIt,
                        Concept.status,
			' . implode(', ', $sqlKWRefSgList) . '

		FROM
			KWRef
        INNER JOIN ScenarioKwRef
            ON ScenarioKwRef.kwRefId = KWRef.ID
		INNER JOIN ModifProduitStand
            ON ModifProduitStand.scenarioId = ScenarioKwRef.kwRefId
        INNER JOIN Concept
            ON KWRef.conceptId = Concept.ID
		WHERE
			ModifProduitStand.RefSociete = ' . $this->getCompanyID()
		;

		return $query;
	}

	/**
	 * getModificationProfil() returns the profil of the user currently editing this company
	 * @return ON, STAG, COMMERCIAL, CLIENT, or empty string if no body is currently editing
	 */
	public function getModificationProfil(){
		if( $this->itCompanyModification ){
			return $this->itCompanyModification->getProfil();
		}
		return '';
	}

	/**
	 * canEditCompany() tells whether the logged profil can edit or not
	 * @return boolean
	 */
	public function canEditCompany(){
		$isModifiedByUser = $this->isModificationByUser();
		if($isModifiedByUser === -1) //TODO add an option to know whether we are coming from validation!
			return true; // no modification, anyone can edit
		else
			return $isModifiedByUser;
	}

	/**
	 * Tell whether modfication is done by user
	 * @return boolean
	 */
	public function isModificationByUser(){
		if( $this->itCompanyModification ){
			return $this->isAuthenticatedAs($this->getModificationProfil());
		}
		$collection = new ItemProductModificationCollection();
		$productModifications = $collection->getProductModifications($this->getCompanyID());
		if( $productModification = current($productModifications) ){
			return $this->isAuthenticatedAs($productModification->getProfil());
		}

		return -1; //means no modification
	}

	public function getModificationBy(&$profile, &$firstModifUser){
		if( $this->itCompanyModification ){
			$profile = $this->itCompanyModification->getProfil();
			$firstModifUser = $this->itCompanyModification->getfirstModifUser();
			return true;
		}
		$collection = new ItemProductModificationCollection();
		$productModifications = $collection->getProductModifications($this->getCompanyID());
		if( $productModification = current($productModifications) ){
			$profile = $productModification->getProfil();
			$firstModifUser = $productModification->getfirstModifUser();
			return true;
		}

		return false; //means no modification
	}

	/**
	 * Check if the company has not yet validated modifications
	 * @param boolean $onlyCheckCompanyModification if set to true, stop on ModifSocieteStand table check
	 * @return boolean
	 */
	public function hasPendingModifications($onlyCheckCompanyModification=false) {
		if( $this->itCompanyModification ) return true;

		// Stop before product check is $onlyCheckCompanyModification is set
		if( $onlyCheckCompanyModification ) return false;

		$collection = new ItemProductModificationCollection();
		$productModifications = $collection->getProductModifications($this->getCompanyID());
		if( is_array( $productModifications ) && count( $productModifications ) > 0 ) return true;
		return false;
	}

	/**
	 * cancelChanges() undo all changes made on the company AND its products
	 */
	public function cancelChanges(){
		$collection = new ItemProductModificationCollection();
		foreach( $collection->getProductModifications($this->getCompanyID(),"AND ModifImage IS NOT NULL AND Profil!='ON'")  as $modification ){
			$this->logActionBasedOnValue($modification->getID(), false , $this->getCompanyID(), 'PRODUIT', $modification->getID(), 'Suppression du produit: <code>'.$modification->getID().'</code>', Application::getLanguage());
			$this->logActionBasedOnValue($modification->getID(), false , $this->getCompanyID(), 'PRODUIT', $modification->getID(), 'Suppression du produit: <code>'.$modification->getID().'</code>', Application::getLanguage());
		}
		//delete new products firsts
		ItemProductCollection::deleteNewProducts($this->getCompanyID());
		ItemProductModificationCollection::cancelChanges($this->getCompanyID());
		if( $this->itCompanyModification ){
			$this->itCompanyModification->delete(" AND Profil != 'ON'");
		}
	}

	public function isDownGraded(){
		return(!BackOffice::isOutsourcer() && !BackOffice::isAdmin() && $this->isDownGradedCompany());
	}

        public function isDownGradedCompany() {
            return in_array((integer)$this->getStatus(true),array(4,5,6,7,8,9,15,16));
        }

	public function isSubscribed(){
		return ($this->getStatus(true) == '3');
	}

	/**
	 * getBillCount() returns how many bills have been issued for this company
	 * TODO getBillCount? WHAT IS Facture.NdeFacture ??? is this query correct?
	 * @return int
	 */
	public function getBillCount(){
		return mysql_num_rows(AbstractItem::query("
			SELECT
				Facture.NdeFacture
			FROM
				Facture
			WHERE
				Facture.RefFiche = '".$this->getCompanyID()."'
				AND (
						(	Facture.NdeFacture!=0
						AND Facture.DateFacture = (	SELECT max(F.DateFacture)
													FROM Facture F
													WHERE F.RefFiche = Facture.RefFiche
													  AND F.NdeFacture!=0
												   )
						AND (	Facture.DateFinAbon = (	SELECT max(F1.DateFinAbon)
														FROM Facture F1
														WHERE F1.RefFiche = Facture.RefFiche
														  AND F1.NdeFacture!=0
													   )
							OR 	Facture.DateFinAbon IS NULL
							)
						)
					OR 	Facture.DateFA IS NOT NULL
				)
				AND Facture.NbProd IS NOT NULL
				AND Facture.NbProd !=0
			ORDER BY DateFacture DESC;
		"));
	}

	/**
	 * getProducts() returns the list of Product for this company
	 * @return BClassProduct[]
	 */
	public function getProducts(){

		$collection = new ItemProductCollection();
		 // Integrity check : deletes new and empty products
		foreach( $collection->getProductsCanceled($this->getCompanyID()) as $prodID ) {
			$prod = new BClassProduct( $prodID );
			$prod->delete(true);
		}
		// get actual products
		$products = array();
		foreach ( $collection->getProductsID($this->getCompanyID(), true) as $productID ){
			$products[$productID] = new BClassProduct($productID);
		}
		return $products;
	}

	static function getStatusToTxt($status){
		switch( $status ){
			case 0: return "Offline";
			case 1: return "Essai";
			case 2: return "Relance";
			case 3: return "Abonné";
			case 4: return "Dégradé";
			case 5: return "Abandon";
			case 6: return "NonReabo";
			case 7: return "NonPaiem"; // nouveau
			case 8: return "Retiré"; // nouveau
			case 9: return "Dégradé Définitif"; // nouveau
			case 11: return "EssaiDemo"; // nouveau
			case 12: return "EssaiPayant"; // nouveau
			case 13: return "AbonneBranding"; // nouveau
			case 14: return "EssaiDefinitif"; // nouveau
			case 15: return "DégradéIVP"; // nouveau
			case 16: return "DégradéDéfinitifIVP"; // nouveau

			case -1: return "--- / Pas visible en ligne";
			case -2: return "Relance / Pas visible en ligne";
			case -3: return "Abonné / Pas visible en ligne";
			case -4: return "Dégradé / Pas visible en ligne";
			case -5: return "Abandon / Pas visible en ligne";
			case -6: return "NonReabo / Pas visible en ligne";
			case -7: return "NonPaiem / Pas visible en ligne"; // nouveau
			case -8: return "Retiré / Pas visible en ligne"; // nouveau
			case -9: return "Dégradé Définitif / Pas visible en ligne"; // nouveau
			case -11: return "EssaiDemo / Pas visible en ligne"; // nouveau
			case -12: return "EssaiPayant / Pas visible en ligne"; // nouveau
			case -13: return "AbonneBranding / Pas visible en ligne"; // nouveau
			case -14: return "EssaiDefinitif / Pas visible en ligne"; // nouveau
			case -15: return "DégradéIVP / Pas visible en ligne"; // nouveau
			case -16: return "DégradéDéfinitifIVP / Pas visible en ligne"; // nouveau
		}
	}

    /**
     * Méthode pour créer un premier groupe "Autres produits".
     *
     * @return BClassProductContainerGroup
     */
    private function _createOtherProductsGroup()
    {
        try {
            $this->_productGroupService = Application::getIocComponent('ProductGroupService');

            $companyId = TypeCaster::toInteger($this->getCompanyID());
            $siteName = Application::getContextBean()->getSiteBean()->getName();
            $productGroupBean = $this->_productGroupService->createProductGroup($companyId, 'Other products', 'En', $siteName);
            $productGroupNameBean = $this->_productGroupService->findProductGroupNameBeanByGroupIdAndLanguage($productGroupBean->getId(), 'En', $siteName);

            // Mapping de l'objet pour l'ancien code.
            $bClassProductContainerGroup = new BClassProductContainerGroup();
            $bClassProductContainerGroup->setName($productGroupNameBean->getName());
            $bClassProductContainerGroup->setCompanyID($productGroupBean->getCompanyId());
            $bClassProductContainerGroup->setID($productGroupBean->getId());
            $bClassProductContainerGroup->setOrder($productGroupBean->getOrder());
            return $bClassProductContainerGroup;
        } catch (Exception $exc) {
            // Erreur lors lors de la création d'un groupe de produit par défaut. => envoi de mail() + log.
            $logManager = Application::getLogManagerInstance();
            $message = "[BClassCompany] Une erreur est survenue lors de la création d'un groupe de produit par défaut :\n
              Site: " . Application::getSiteId() . "\n
              Exception reçue : " . $exc->getMessage() . "\n
              StackTrace : " . $exc->getTraceAsString() . "\n
              POST: " . var_export($_POST, TRUE) . "\n
              GET: " . var_export($_GET, TRUE) . "\n
              REMOTE ADDRESS: " . Application::getVisitorIp();
            $logManager->logAndSendEmail(LogLevels::ERROR, $message);
        }
    }

    /**
     * LogAction pour signaler l'echec de la validation du stand à cause de doublons de produits.
     * @param integer Nombre de doublons.
     * @return void
     */
    public function logActionValidationAvecDoublon( $nbDoublon )
    {
        $commentaire = 'Validation échouée en raison de ';
        $commentaire .= $nbDoublon;
        if ($nbDoublon > 1) {
            $commentaire .= ' doublons';
        } else {
            $commentaire .= ' doublon';
        }
        $commentaire .= ' bloquant - validée par '.$_COOKIE['VE_USER'] . ' le ' . date("d/m/Y");

        logAction($this->getCompanyID() , 'INTERNE', 'ACTION_CO', $this->getCompanyID(), 'AJOUT', $commentaire);
    }

    /**
     * LogAction pour signaler la validation du stand.
     *
     * @return void
     */
    public function logActionValidation(){
        $commentaire = "Modifications effectuées: - validées par ".$_COOKIE['VE_USER']." le ".date("d/m/Y");
        logAction( $this->getCompanyID(), 'INTERNE', 'ACTION_CO', $this->getCompanyID(), 'AJOUT', $commentaire);
    }

    /**
     * Récupération du service VENG de gestion des produits.
     *
     * @return DuplicateProductService
     */
    protected function _getDuplicateProductService()
    {
        if (NULL === $this->_duplicateProductService) {
            $this->_duplicateProductService = Application::getIocComponent('DuplicateProductService');
        }

        return $this->_duplicateProductService;
    }

    /**
     *
     * @param type $lang
     */
    public function isLocked($lang)
    {
        // On récupère le companyService.
        $companyService = Application::getIocComponent('CompanyService');
        return $companyService->isLocked(TypeCaster::toInteger($this->getCompanyID()),
                                              TypeCaster::toString($lang),
                                              WebContextManagerImpl::getSiteId());
    }

    /**
     * Retourne le BClassProduct mis en cache.
     *
     * @param integer $productId ID du produit mis en cache.
     *
     * @return BClassProduct
     */
    private function _getCachedBClassProduct($productId)
    {
        if (FALSE === $this->_cachedBClassProductMap->containsKey($productId)) {
            $bClassProduct = new BClassProduct($productId);
            $this->_cachedBClassProductMap->add($productId, $bClassProduct);
        }

        return $this->_cachedBClassProductMap->get($productId);
    }

    /**
     * Récupère le "ScenarioFullBean" mis en cache.
     *
     * @param ContextBean   $contextBean   Contexte d'application.
     * @param BClassProduct $bClassProduct Produit courant.
     *
     * @return ScenarioFullBean
     */
    private function _getCachedScenarioFullBean(ContextBean $contextBean, $productId)
    {
        // Récupération du BClassProduct.
        $bClassProduct = $this->_getCachedBClassProduct($productId);

        // Récupération du scenarioId s'il existe.
        $scenarioId = $bClassProduct->getScenarioId();
        if (NULL === $scenarioId) {
            // Si le produit courant n'a pas de scenarioId on considère être dans une proposition de def.
            return NULL;
        }

        $intScenarioId = TypeCaster::toInteger($scenarioId);
        if (FALSE === $this->_cachedScenarioFullBeanMap->containsKey($intScenarioId)) {
            $scenarioFullBean = $this->_duplicateProductService->getScenarioFullBeanByScenarioId($contextBean, $scenarioId);
            $this->_cachedScenarioFullBeanMap->add($scenarioId, $scenarioFullBean);
        }

        return $this->_cachedScenarioFullBeanMap->get($scenarioId);
    }

    /**
     * Initialise les listes d'objets à mettre en cache.
     *
     * @return void
     */
    private function _initializeCachedMap()
    {
        if (NULL === $this->_cachedBClassProductMap) {
            $this->_cachedBClassProductMap = new TypedMap('BClassProduct');
        }

        if (NULL === $this->_cachedScenarioFullBeanMap) {
            $this->_cachedScenarioFullBeanMap = new TypedMap('ScenarioFullBean');
        }
    }
}
?>

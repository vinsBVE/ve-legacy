<?php
	/**
	* class AnnounceService introduced to provide
	* ability of making actions over the groups of
	* announcements
	**/
    require_once(__DIR__ . "/../traitement_global/Application.class.php");
	include_once('/home/dirind/www/'.Application::getSiteName().'/scripts/Element/AbstractElement.class.php');
	include_once('/home/dirind/www/'.Application::getSiteName().'/scripts/Element/ElementUnit/ElementAds.class.php');
	include_once('/home/dirind/www/'.Application::getSiteName().'/restricted/libFun.inc.php');
	include_once('/home/dirind/www/'.Application::getSiteName().'/scripts/encryptOptions.const.php');
    require_once('/home/dirind/www/www/scripts/mail_multipart.fun.php');
	include_once('/home/dirind/www/'.Application::getSiteName().'/private/GestionLog.class.php');
	include_once('/home/dirind/www/'.Application::getSiteName().'/restricted/lib/LibFile.class.php');
	include_once('/home/dirind/www/'.Application::getSiteName().'/restricted/lib/LibCache.class.php');
	include_once('/home/dirind/www/'.Application::getSiteName().'/restricted/lib/PHPExec.class.php');

	class AnnounceService extends AbstractElement {


	    protected $language = null;

	    //
	    // HACK: to reduce warning messages
	    //

	    public $NonRemplissage = false;



	    /**
	    * function __construct()
	    * class constructor
	    *
	    * @param    $className  string
	    * @param    $classId    string
	    * @param    $language   string
	    * @return   object                  (AnnounceService)
	    **/
	    public function __construct($className, $classId, $language) {
	        $this->language = $this->_language = $language;
	        $this->ID = $classId;
	        parent::__construct($className, $classId, $language);
	    }



	    /**
	    *
	    *
	    **/
	    public function InitElementFromBDD() {
	        $this->ResValide = true;
	    }



	    /**
	    *
	    *
	    **/
	    public function VideElement() {
	    }


	    /**
	    * function ActivateAnnounceList()
	    * activates list of announcements (status = 2 "confirmed")
	    *
	    * @param    $announceList   array
	    * @return   boolean
	    **/
	    public function ActivateAnnounceList(array $announceList = array()) {
	        if (!empty($announceList)) {
	            $sqlQuery = '
				    UPDATE
					    `PetiteAnnonce`
				    SET
					    `Statut` = ' . ElementAds::AS_CONFIRMED . ',
					    `DateActivation` = CURRENT_TIMESTAMP()
				    WHERE `ID` IN ("' . implode('","', $announceList) . '");
			    ';

			    $queryResult = mysql_load_balanced_query($sqlQuery);
			    if ($queryResult && mysql_affected_rows()) {
					$log = new GestionLog();
					$log->init('AdsStatusSwitching_'.Date("d_m_Y").'.log', 'Monthly', "a+");
					$log->write('#'.implode('#,#', $announceList).'# to Status: '.ElementAds::AS_CONFIRMED."\n");
					$User = "";
					if(Application::isSetCookieVariable('VE_USER')){
						$User = "VE_USER: ".Application::getCookieValue('VE_USER');
					}
					else if(Application::isSetCookieVariable('visitor')){
						$User = "IDV: ".Application::getCookieValue('visitor');
					}
					$log->write(Date('M d, Y h:i:s A')."\n");
					$log->write($User."\n");
					$log->write(Application::getServerValue("REQUEST_URI")."\n");
					$log->write("-----------------------------------------------\n");

			    	LibCache::rebuildAdsCache($announceList);
    			    return true;
    			};
	        };

	        return false;
	    }



	    /**
	    * function ValidateAnnounceList()
	    * validates list of announcements (status = 1 "good")
	    *
	    * @param    $announceList   array
	    * @return   boolean
	    **/
	    public function ValidateAnnounceList(array $announceList = array()) {
	        if (!empty($announceList)) {
	            $sqlQuery = '
				    UPDATE
					    `PetiteAnnonce`
				    SET
					    `Statut` = ' . ElementAds::AS_DO_DISPLAY . ',
					    `DateActivation` = CURRENT_TIMESTAMP()
				    WHERE `ID` IN ("' . implode('","', $announceList) . '");
			    ';

			    $queryResult = mysql_load_balanced_query($sqlQuery);
			    if ($queryResult && mysql_affected_rows()) {
					$log = new GestionLog();
					$log->init('AdsStatusSwitching_'.Date("d_m_Y").'.log', 'Monthly', "a+");
					$log->write('#'.implode('#,#', $announceList).'# to Status: '.ElementAds::AS_DO_DISPLAY."\n");
					$User = "";
					if(Application::isSetCookieVariable('VE_USER')){
						$User = "VE_USER: ".Application::getCookieValue('VE_USER');
					}
					else if(Application::isSetCookieVariable('visitor')){
						$User = "IDV: ".Application::getCookieValue('visitor');
					}
					$log->write(Date('M d, Y h:i:s A')."\n");
					$log->write($User."\n");
					$log->write(Application::getServerValue("REQUEST_URI")."\n");
					$log->write("-----------------------------------------------\n");

			    	LibCache::rebuildAdsCache($announceList);
    			    return true;
    			};
	        };

	        return false;
	    }



	    /**
	    * function RevalidateAnnounceList()
	    * revalidates list of announcements (status = 1 "good")
	    *
	    * @param    $announceList   array
	    * @return   boolean
	    **/
	    public function RevalidateAnnounceList(array $announceList = array()) {
	        return $this->ValidateAnnounceList($announceList);
	    }



	    /**
	    * function UnvalidateAnnounceList()
	    * unvalidates list of announcements (status = 0 "bad")
	    *
	    * @param    $announceList   array
	    * @return   boolean
	    **/
	    public function UnvalidateAnnounceList(array $announceList = array()) {
	        if (!empty($announceList)) {
	            $sqlQuery = '
				    UPDATE
					    `PetiteAnnonce`
				    SET
					    `Statut` = ' . ElementAds::AS_DO_NOT_DISPLAY . ',
					    `DateActivation` = CURRENT_TIMESTAMP()
				    WHERE `ID` IN ("' . implode('","', $announceList) . '");
			    ';

			    $queryResult = mysql_load_balanced_query($sqlQuery);
    			if ($queryResult && mysql_affected_rows()) {
					$log = new GestionLog();
					$log->init('AdsStatusSwitching_'.Date("d_m_Y").'.log', 'Monthly', "a+");
					$log->write('#'.implode('#,#', $announceList).'# to Status: '.ElementAds::AS_DO_NOT_DISPLAY."\n");
					$User = "";
					if(Application::isSetCookieVariable('VE_USER')){
						$User = "VE_USER: ".Application::getCookieValue('VE_USER');
					}
					else if(Application::isSetCookieVariable('visitor')){
						$User = "IDV: ".Application::getCookieValue('visitor');
					}
					$log->write(Date('M d, Y h:i:s A')."\n");
					$log->write($User."\n");
					$log->write(Application::getServerValue("REQUEST_URI")."\n");
					$log->write("-----------------------------------------------\n");

    				LibCache::rebuildAdsCache($announceList);
    			    return true;
    			};
	        };

	        return false;
	    }



	    /**
	    * function CloseAnnounceList()
	    * closes list of announcements (status = 3 "closed")
	    **/
	    public function CloseAnnounceList(array $announceList = array()) {
	        if (!empty($announceList)) {
	            $sqlQuery = '
				    UPDATE
					    `PetiteAnnonce`
				    SET
					    `Statut` = ' . ElementAds::AS_CLOSED . '
				    WHERE `ID` IN ("' . implode('","', $announceList) . '");
			    ';

			    $queryResult = mysql_load_balanced_query($sqlQuery);
			    if ($queryResult && mysql_affected_rows()) {
					$log = new GestionLog();
					$log->init('AdsStatusSwitching_'.Date("d_m_Y").'.log', 'Monthly', "a+");
					$log->write('#'.implode('#,#', $announceList).'# to Status: '.ElementAds::AS_CLOSED."\n");
					$User = "";
					if(Application::isSetCookieVariable('VE_USER')){
						$User = "VE_USER: ".Application::getCookieValue('VE_USER');
					}
					else if(Application::isSetCookieVariable('visitor')){
						$User = "IDV: ".Application::getCookieValue('visitor');
					}
					$log->write(Date('M d, Y h:i:s A')."\n");
					$log->write($User."\n");
					$log->write(Application::getServerValue("REQUEST_URI")."\n");
					$log->write("-----------------------------------------------\n");

			    	LibCache::rebuildAdsCache($announceList);
    			    return true;
    			};
	        };

	        return false;
	    }



	    /**
	    * function RejectAnnounceList()
	    * rejects list of announcements (status = 0 "bad")
	    *
	    * @param    $announceList   array
	    * @return   boolean
	    **/
	    public function RejectAnnounceList(array $announceList = array()) {
	        return $this->UnvalidateAnnounceList($announceList);
	    }



	    /**
	    * function UpdateEmailNotification()
	    * updates the `DateMailActivation` field for
	    * announcements supplied
	    *
	    * @param    $announceList   array
	    * @return   boolean
	    **/
	    public function UpdateEmailNotification(array $announceList = array()) {
	        if (!empty($announceList)) {
	            $sqlQuery = '
				    UPDATE
					    `PetiteAnnonce`
				    SET
					    `DateMailActivation` = CURRENT_TIMESTAMP()
				    WHERE `ID` IN ("' . implode('","', $announceList) . '");
			    ';

			    $queryResult = mysql_load_balanced_query($sqlQuery);
    			if ($queryResult && mysql_affected_rows()) {
    			    return true;
    			};
	        };

	        return false;
	    }

	    /** Deprecated
	     * @see LibCache::rebuildAdsCache
	     * appelle le script pour refaire le cache des annonces dans
	     * toutes les langues
	     *
	     * @param array $announceList
	     */
	    public function makeAnnounceListCache(array $announceList){
	        foreach($announceList as $idAnnonce){
	        	/*$phpDetachPath = Application::getPathBeginning()."/private/";
	        	$phpDetachCommand = "php -q -f ".$phpDetachPath."CacheAnnonce.php ".Application::getSiteId()." ".Application::getSiteName()." ".$idAnnonce;
				//Save into PHPExec, then run command.  Send mail for errors.
				if( PHPExec::isValidAbsolutePath($phpDetachPath) && PHPExec::isValidID($idAnnonce)){
					PHPExec::detach($phpDetachCommand);
				}
				else{
					PHPExec::notifyValidationError();
				}*/

	        	//new cache
	        	LibCache::rebuildElementCache('ElementAds',array('id' => $idAnnonce,'language' => true));
	        }
	    }

	    /**
	    * function SendConfirmationEmail()
	    * sends confirmation e-mails to the owner of the announcement
	    *
	    * @param    $announce   ElementAnnonce
	    * @return   boolean
	    **/
	    public function SendConfirmationEmail(ElementAds $announce) {

	        die("la?");

	        $mailSubject = '';
	        $mailTo = '';
	        $mailFrom = '';
	        $mailContentHTML = '';

	        if($announce->getBrokerId()) {
	            $mailSubject = 'Confirm the Announce: "' . stripslashes($announce->getTitle()) . '"';

	            $sql_mail = "SELECT *
	            			 FROM common.MessageMail
	            			 WHERE Nom = 'PetiteAnnonceDepot'";
			    $res_mail = mysql_load_balanced_query($sql_mail);

	            if ($res_mail) {
	                $num_rows = mysql_num_rows($res_mail);
	                $this->objGlobal->NoteDebug->Comment("AnnounceService::SendConfirmationEmail  $sql_mail => $num_rows resultats");
	                if ($row = mysql_fetch_array($res_mail)) {
	                    $mailSubject = $row['Objet-' . $this->language];
					    $mailContentHTML = $row['TexteHTM-' . $this->language];

					    $this->objGlobal->NoteDebug->Comment("AnnounceService::SendConfirmationEmail \$mailSubject = $mailSubject");
					    $this->objGlobal->NoteDebug->Comment("AnnounceService::SendConfirmationEmail \$mailContentHTML = $mailContentHTML");

					    $mailSubject = str_replace('%%SiteName%%', Application::getSiteLabel(), $mailSubject);

					    $mailContentHTML = str_replace('%%SiteName%%', Application::getSiteLabel(), $mailContentHTML);
					    $mailContentHTML = str_replace('%%Prénom%%', $announce->getBrokerFirstName(), $mailContentHTML);
					    $mailContentHTML = str_replace('%%Nom%%', $announce->getBrokerLastName(), $mailContentHTML);
					    $mailContentHTML = str_replace('%%marque%%', $announce->getManufacturer(), $mailContentHTML);
					    $mailContentHTML = str_replace('%%model%%', $announce->getModel(), $mailContentHTML);
					    $mailContentHTML = str_replace('§?web-com?§', make_url_site($this->language), $mailContentHTML);
					    $mailContentHTML = str_replace('§?web-img?§', make_url_site($this->language, 'img'), $mailContentHTML);
					    $mailContentHTML = str_replace('§?ParaImage?§', 'images_' . Application::getSiteId(), $mailContentHTML);
					    include_once("/home/dirind/www/" . Application::getSiteName() . "/scripts/UrlTool.class.php");
					    include_once("/home/dirind/www/" . Application::getSiteName() . "/scripts/UrlTgAnnounce.class.php");

					    $objUrlTool = new UrlTool();

					    //

					    $url_visualize = $objUrlTool->getFullUrl("announce_details", array('id' => $announce->getId()));
					    $visualizeLinkText = '<a href=\'' . $url_visualize . '\'>' . Translate(1453, $this->language) . '</a>';

					    //

					    $url_activate  = 'https://' . make_url_site($this->language, 'add') . '/scripts/confirmAnnounceEmail.php?id=' . $announce->getId() . '&amp;IDV=' . idv_encode($announce->getBrokerId()) . '&amp;action=activate';
					    $activateLinkText = '<a href="' . $url_activate . '">' . Translate(1455,$this->language) . '</a>';
					    $defaultLinkText = '<a href="' . $url_activate . '">' . Translate(1464,$this->language) . '</a>';

    					//

					    $url_validate  = 'https://' . make_url_site($this->language, 'add') . '/scripts/confirmAnnounceEmail.php?id=' . $announce->getId() . '&amp;IDV=' . idv_encode($announce->getBrokerId()) . '&amp;action=validate';
					    $validateLinkText = '<a href="' . $url_validate . '">' . Translate(1454, $this->language) . '</a>';

    			        //

					    $url_cancel  = 'https://' . make_url_site($this->language, 'add') . '/scripts/confirmAnnounceEmail.php?id=' . $announce->getId() . '&amp;IDV=' . idv_encode($announce->getBrokerId()) . '&amp;action=close';
					    $cancelLinkText = '<a href="' . $url_cancel . '">' . Translate(178, $this->language) . '</a>';

    					//

					    $url_modify  = 'https://' . make_url_site($this->language, 'add') . '/scripts/AnnounceEditForm/announceEditForm.php?id=' . $announce->getId() . '&amp;IDV=' . idv_encode($announce->getBrokerId());
					    $modifyLinkText = '<a href="' . $url_modify . '">' . Translate(487, $this->language) . '</a>';

					    //url vers page d'administration
					    //creation de l'id
					    $idv =  idv_encode($announce->getBrokerId());
					    $tab = array($idv,$announce->getBrokerEmail(),mktime());

				        $tabString = serialize($tab);
				        $encrypte = mcrypt_encrypt(ENCRYPT_CIPHER,ENCRYPT_KEY,$tabString,ENCRYPT_MODE,ENCRYPT_IV);
				        $encrypte = base64_encode($encrypte);
				        $encrypte = rawurlencode($encrypte);
					    $url_manage = '<a href="https://'.make_url_site($this->language,'add').'/scripts/manageAnnounce.php?id='.$encrypte.'">'.Translate(1493,$this->Langue).'</a>';

					    $mailContentHTML = str_replace('%%Activez mon annonce%%', $defaultLinkText, $mailContentHTML);
					    $mailContentHTML = str_replace('%%Visualiser%%', $visualizeLinkText, $mailContentHTML);
					    $mailContentHTML = str_replace('%%Modifier%%', $modifyLinkText, $mailContentHTML);
					    $mailContentHTML = str_replace('%%Retirer%%', $cancelLinkText, $mailContentHTML);
					    $mailContentHTML = str_replace('%%Réactiver%%', $activateLinkText, $mailContentHTML);
					    $mailContentHTML = str_replace('%%InterfaceGestion%%', $url_manage, $mailContentHTML);

					    $this->objGlobal->NoteDebug->Comment("AnnounceService::SendConfirmationEmail \$mailSubject = $mailSubject");
					    $this->objGlobal->NoteDebug->Comment("AnnounceService::SendConfirmationEmail \$mailContentHTML = $mailContentHTML");
	                };
	            };

	            $mailTo = $announce->getBrokerEmail();
			    $mailFrom = 'add-announce@' . make_fin_url($this->language);
	        };

	        return $this->SendEmail($mailFrom, $mailTo, $mailSubject, $mailContentHTML);
	    }



	    /**
	    * function SendReactivationEmail()
	    * sends reactivation e-mail to the owner of the announcement
	    *
	    * @param    $announce   ElementAnnonce
	    * @return   boolean
	    **/
	    public function SendReactivationEmail(ElementAds $announce) {
	        $mailSubject = '';
	        $mailTo = '';
	        $mailFrom = '';
	        $mailContentHTML = '';

	        if ($announce->getBrokerId()) {
	            $mailSubject = 'Confirm the Announce: "' . stripslashes($announce->getTitle()) . '"';

	            $sql_mail = "SELECT *
	            			 FROM common.MessageMail
	            			 WHERE Nom = 'PetiteAnnonceReactiver'";
			    $res_mail = mysql_load_balanced_query($sql_mail);

			    if ($res_mail) {
			        $num_rows = mysql_num_rows($res_mail);

			        if ($row = mysql_fetch_array($res_mail)) {
			            $mailSubject = $row['Objet-' . $this->language];
					    $mailContentHTML = $row['TexteHTM-' . $this->language];

					    $mailSubject = str_replace('%%SiteName%%', Application::getSiteLabel(), $mailSubject);
					    $mailContentHTML = str_replace('§?web-com?§',make_url_site($this->language),$mailContentHTML);
					    $mailContentHTML = str_replace('§?web-img?§',make_url_site($this->language,'img'),$mailContentHTML);
					    $mailContentHTML = str_replace('§?ParaImage?§','images_'.Application::getSiteId(),$mailContentHTML);
					    $mailContentHTML = str_replace('%%Prénom%%', $announce->getBrokerFirstName(), $mailContentHTML);
					    $mailContentHTML = str_replace('%%Nom%%', $announce->getBrokerLastName(), $mailContentHTML);
					    $mailContentHTML = str_replace('%%SiteName%%', Application::getSiteLabel(), $mailContentHTML);
					    $mailContentHTML = str_replace('%%marque%%', $announce->getManufacturer(), $mailContentHTML);
					    $mailContentHTML = str_replace('%%model%%', $announce->getModel(), $mailContentHTML);

    					include_once("/home/dirind/www/".Application::getSiteName()."/scripts/UrlTool.class.php");
					    include_once("/home/dirind/www/".Application::getSiteName()."/scripts/UrlTgAnnounce.class.php");

					    $objUrlTool = new UrlTool();

					    // url preview

					    $url_visualize = $objUrlTool->getFullUrl("announce_details", array('id' => $announce->getId()));
					    $visualizeLinkText = '<a href=\''.$url_visualize.'\'>'.Translate(1453, $this->language).'</a>';

					    // url activate

					    $url_activate  = 'https://' . make_url_site($this->language, 'add') . '/scripts/confirmAnnounceEmail.php?id=' . $announce->getId() . '&amp;IDV=' . idv_encode($announce->getBrokerId()).'&amp;action=activate';
					    $defaultLinkText = '<a href="' . $url_activate . '">' . Translate(1464, $this->language) . '</a>';
					    $activateLinkText = '<a href="' . $url_activate . '">' . Translate(1455, $this->language) . '</a>';

					    // url validate

					    $url_validate  = 'https://' . make_url_site($this->language, 'add') . '/scripts/confirmAnnounceEmail.php?id=' . $announce->getId() . '&amp;IDV='.idv_encode($announce->getBrokerId()).'&amp;action=validate';
					    $validateLinkText = '<a href="' . $url_validate . '">' . Translate(1454, $this->language) . '</a>';

					    // url close

					    $url_cancel  = 'https://' . make_url_site($this->language, 'add') . '/scripts/confirmAnnounceEmail.php?id=' . $announce->getId() . '&amp;IDV='.idv_encode($announce->getBrokerId()).'&amp;action=close';
					    $cancelLinkText = '<a href="' . $url_cancel . '">' . Translate(178, $this->language) . '</a>';

					    // url modify

					    $url_modify  = 'https://' . make_url_site($this->language, 'add') . '/scripts/announceEditForm.php?id=' . $announce->getId() . '&amp;IDV='.idv_encode($announce->getBrokerId());
					    $modifyLinkText = '<a href="' . $url_modify . '">' . Translate(487, $this->language) . '</a>';

					    //url vers page d'administration
					    //creation de l'id
					    $idv =  idv_encode($announce->getBrokerId());
					    $tab = array($idv,$announce->getBrokerEmail(),mktime());

				        $tabString = serialize($tab);
				        $encrypte = mcrypt_encrypt(ENCRYPT_CIPHER,ENCRYPT_KEY,$tabString,ENCRYPT_MODE,ENCRYPT_IV);
				        $encrypte = base64_encode($encrypte);
				        $encrypte = rawurlencode($encrypte);
					    $url_manage = '<a href="https://'.make_url_site($this->language,'add').'/scripts/manageAnnounce.php?id='.$encrypte.'">'.Translate(1493,$this->Langue).'</a>';

					    $mailContentHTML = str_replace('%%Activez mon annonce%%', $defaultLinkText, $mailContentHTML);
					    $mailContentHTML = str_replace('%%lienActivation%%', $defaultLinkText, $mailContentHTML);
					    $mailContentHTML = str_replace('%%Visualiser%%', $visualizeLinkText, $mailContentHTML);
					    $mailContentHTML = str_replace('%%Modifier%%', $modifyLinkText, $mailContentHTML);
					    $mailContentHTML = str_replace('%%Retirer%%', $cancelLinkText, $mailContentHTML);
					    $mailContentHTML = str_replace('%%Réactiver%%', $activateLinkText, $mailContentHTML);
					    $mailContentHTML = str_replace('%%InterfaceGestion%%', $url_manage, $mailContentHTML);
			        };
			    };

			    $mailTo = $announce->getBrokerEmail();
			    $mailFrom = 'add-announce@'.make_fin_url($this->language);
	        };

	        return $this->SendEmail($mailFrom, $mailTo, $mailSubject, $mailContentHTML);
	    }

	/**
	    * function SendReactivationEmail()
	    * sends reactivation e-mail to the owner of the announcement
	    *
	    * @param    $announce   ElementAds
	    * @return   boolean
	    **/
	    public function SendWaitActivation(ElementAds $announce) {
	        $mailSubject = '';
	        $mailTo = '';
	        $mailFrom = '';
	        $mailContentHTML = '';

	        if ($announce->getBrokerId()) {
	            $mailSubject = 'Confirm the Announce: "' . stripslashes($announce->getTitle()) . '"';

	            $sql_mail = "SELECT *
	            			 FROM common.MessageMail
	            			 WHERE Nom = 'AdminAnnoncesAttenteConfirm'";
			    $res_mail = mysql_load_balanced_query($sql_mail);

			    if ($res_mail) {
			        $num_rows = mysql_num_rows($res_mail);

			        if ($row = mysql_fetch_array($res_mail)) {
			            $mailSubject = $row['Objet-' . $announce->getOriginalLanguage()];
					    $mailContentHTML = $row['TexteHTM-' . $announce->getOriginalLanguage()];
					    $mailSubject = str_replace('§?SiteName?§', Application::getSiteLabel(), $mailSubject);
					    $mailSubject = str_replace("%%Marque%%", $announce->getManufacturer(), $mailSubject);
			            $mailSubject = str_replace("%%Modèle%%", $announce->getModel(), $mailSubject);

					    $mailContentHTML = str_replace('§?web-com?§',make_url_site($announce->getOriginalLanguage()),$mailContentHTML);
					    $mailContentHTML = str_replace('§?web-img?§',make_url_site($announce->getOriginalLanguage(),'img'),$mailContentHTML);
					    $mailContentHTML = str_replace('§?ParaImage?§','images_'.Application::getSiteId(),$mailContentHTML);
					    $mailContentHTML = str_replace('%%Prénom%%', $announce->getBrokerFirstName(), $mailContentHTML);
					    $mailContentHTML = str_replace('%%Nom%%', $announce->getBrokerLastName(), $mailContentHTML);
					    $mailContentHTML = str_replace('%%SiteName%%', Application::getSiteLabel(), $mailContentHTML);

					    // url modify

					    $url_modify  = 'https://' . make_url_site($announce->getOriginalLanguage(), 'add') . '/scripts/announceEditForm.php?id=' . $announce->getId() . '&amp;IDV='.idv_encode($announce->getBrokerId());
					    $modifyLinkText = '<a href="' . $url_modify . '">' . Translate(487, $announce->getOriginalLanguage()) . '</a>';

					    $modifyLinkText2 = '<a href="' . $url_modify . '">%%Marque%% %%Modèle%%</a>';

					    $mailContentHTML = preg_replace("/%%Marque%%[^%]*%%Modèle%%/",$modifyLinkText2,$mailContentHTML);

					    $mailContentHTML = str_replace('%%Marque%%', $announce->getManufacturer(), $mailContentHTML);
					    $mailContentHTML = str_replace('%%Modèle%%', $announce->getModel(), $mailContentHTML);

    					include_once("/home/dirind/www/".Application::getSiteName()."/scripts/UrlTool.class.php");
					    include_once("/home/dirind/www/".Application::getSiteName()."/scripts/UrlTgAnnounce.class.php");

					    $objUrlTool = new UrlTool();

					    // url preview

					    $url_visualize = $objUrlTool->getFullUrl("announce_details", array('id' => $announce->getId()));
					    $visualizeLinkText = '<a href=\''.$url_visualize.'\'>'.Translate(1453, $announce->getOriginalLanguage()).'</a>';

					    // url activate

					    $url_activate  = 'https://' . make_url_site($announce->getOriginalLanguage(), 'add') . '/scripts/confirmAnnounceEmail.php?id=' . $announce->getId() . '&amp;IDV=' . idv_encode($announce->getBrokerId()).'&amp;action=activate';
					    $defaultLinkText = '<a href="' . $url_activate . '">' . Translate(1464, $announce->getOriginalLanguage()) . '</a>';
					    $activateLinkText = '<a href="' . $url_activate . '">' . Translate(1455, $announce->getOriginalLanguage()) . '</a>';

					    // url validate

					    $url_validate  = 'https://' . make_url_site($announce->getOriginalLanguage(), 'add') . '/scripts/confirmAnnounceEmail.php?id=' . $announce->getId() . '&amp;IDV='.idv_encode($announce->getBrokerId()).'&amp;action=validate';
					    $validateLinkText = '<a href="' . $url_validate . '">' . Translate(1454, $announce->getOriginalLanguage()) . '</a>';

					    // url close

					    $url_cancel  = 'https://' . make_url_site($this->language, 'add') . '/scripts/confirmAnnounceEmail.php?id=' . $announce->getId() . '&amp;IDV='.idv_encode($announce->getBrokerId()).'&amp;action=close';
					    $cancelLinkText = '<a href="' . $url_cancel . '">' . Translate(178, $announce->getOriginalLanguage()) . '</a>';

					    $mailContentHTML = str_replace('%%ActiveAnnonce%%', $defaultLinkText, $mailContentHTML);
					    $mailContentHTML = str_replace('%%suppAnnonce%%', $cancelLinkText, $mailContentHTML);
			        };
			    };

			    $mailTo = $announce->getBrokerEmail();
			    $mailFrom = 'add-announce@'.make_fin_url($announce->getOriginalLanguage());
	        };

	        return $this->SendEmail($mailFrom, $mailTo, $mailSubject, $mailContentHTML);
	    }

	    /**
	     * returns an array with e-mail's elements of a rejected announce
	     *
	     * @param    $announce   ElementAds
	     * @param    $state      boolean
	     * @param    $price      boolean
	     * @param    $length     boolean
	     * @return   array
	     **/
	    public function getSendRejectEmailContent(ElementAds $announce, $state = false, $price = false, $length = false, $product = false) {
	    $mailSubject = '';
	        $mailTo = '';
	        $mailFrom = '';
	        $mailContentHTML = '';

	        if ($announce->getBrokerId()) {
	            $sql_mail = "SELECT *
	            			 FROM common.MessageMail
	            			 WHERE Nom = 'AdminAnnoncesRefus'";
			    $res_mail = mysql_load_balanced_query($sql_mail);

			    if ($res_mail) {
			        $num_rows = mysql_num_rows($res_mail);

			        if ($row = mysql_fetch_array($res_mail)) {
			            $mailSubject = $row['Objet-' . $announce->getOriginalLanguage()];
			            $mailSubject = str_replace('§?SiteName?§', Application::getSiteLabel(), $mailSubject);
			            $mailSubject = str_replace("%%Marque%%", $announce->getManufacturer(), $mailSubject);
			            $mailSubject = str_replace("%%Modèle%%", $announce->getModel(), $mailSubject);

					    $mailContentHTML = $row['TexteHTM-' . $announce->getOriginalLanguage()];

					    $mailContentHTML = str_replace('§?web-com?§',make_url_site($announce->getOriginalLanguage()),$mailContentHTML);
					    $mailContentHTML = str_replace('§?web-img?§',make_url_site($announce->getOriginalLanguage(),'img'),$mailContentHTML);
					    $mailContentHTML = str_replace('§?ParaImage?§','images_'.Application::getSiteId(),$mailContentHTML);
					    $mailContentHTML = str_replace("%%Prénom%%",$announce->getBrokerFirstName(),$mailContentHTML);
					    $mailContentHTML = str_replace("%%Nom%%",$announce->getBrokerLastName(),$mailContentHTML);

					    $url_modify  = 'https://' . make_url_site($announce->getOriginalLanguage(), 'add') . '/scripts/announceEditForm.php?id=' . $announce->getId() . '&amp;IDV='.idv_encode($announce->getBrokerId());
					    $modifyLinkText = '<a href="' . $url_modify . '">' . Translate(487, $announce->getOriginalLanguage()) . '</a>';

					    $modifyLinkText2 = '<a href="' . $url_modify . '">%%Marque%% %%Modèle%%</a>';

					    $mailContentHTML = preg_replace("/%%Marque%%[^%]*%%Modèle%%/",$modifyLinkText2,$mailContentHTML);

					    $mailContentHTML = str_replace("%%Marque%%", $announce->getManufacturer(),$mailContentHTML);
					    $mailContentHTML = str_replace("%%Modèle%%", $announce->getModel(),$mailContentHTML);
					    $mailContentHTML = str_replace("%%SiteName%%", Application::getSiteLabel(),$mailContentHTML);

					    if ($state) {
					        $mailContentHTML = preg_replace("/\%\%badState\%\%/","",$mailContentHTML);
					    }
					    else{
					        $mailContentHTML = preg_replace("/\%\%badState\%\%\- ([^<]+)<br \/>/","",$mailContentHTML);
					    }

					    if ($price) {
					        $mailContentHTML = preg_replace("/\%\%badPrice\%\%/","",$mailContentHTML);
					    }
					    else{
					        $mailContentHTML = preg_replace("/\%\%badPrice\%\%\- ([^<]+)<br \/>/","",$mailContentHTML);
					    }

					    if ($length) {
					        $mailContentHTML = preg_replace("/\%\%badLength\%\%/","",$mailContentHTML);
					    }
					    else{
					        $mailContentHTML = preg_replace("/\%\%badLength\%\%\- ([^<]+)<br \/>/","",$mailContentHTML);
					    }

			        	if ($product) {
					        $mailContentHTML = preg_replace(array("/\%\%badProduct\%\%/","/\§\?SiteName\?\§/"),array("",Application::getSiteLabel()),$mailContentHTML);
					    }
					    else{
					        $mailContentHTML = preg_replace("/\%\%badProduct\%\%\- ([^<]+)<br \/>/","",$mailContentHTML);
					    }

					    $mailContentHTML = str_replace("%%modifier%%", $modifyLinkText,$mailContentHTML);

					    $url_cancel  = 'https://' . make_url_site($announce->getOriginalLanguage(), 'add') . '/scripts/confirmAnnounceEmail.php?id=' . $announce->getId() . '&amp;IDV='.idv_encode($announce->getBrokerId()).'&amp;action=close';
					    $cancelLinkText = '<a href="' . $url_cancel . '">' . Translate(178, $announce->getOriginalLanguage()) . '</a>';
					    $mailContentHTML = str_replace("%%suppAnnonce%%", $cancelLinkText,$mailContentHTML);

					    $mailFrom = 'add-annonce@' . make_fin_url($announce->getOriginalLanguage());
					    $mailTo = $announce->getBrokerEmail();

	                    return array('From' => $mailFrom, 'To' => $mailTo, 'Subject' => $mailSubject, 'Message' => $mailContentHTML);
			        }
			    }
	        }
	    }

	    /**
	    * function SendRejectEmail()
	    * sends the reject e-mail to the owner of the announcement
	    * and, if specified, declares the reason: why announcement was
	    * rejected
	    *
	    * @param    $announce   ElementAds
	    * @param    $state      boolean
	    * @param    $price      boolean
	    * @param    $length     boolean
	    * @return   boolean
	    **/
	    public function SendRejectEmail(ElementAds $announce, $state = false, $price = false, $length = false, $product = false) {
	    	$mailSubject = '';
	        $mailTo = '';
	        $mailFrom = '';
	        $mailContentHTML = '';

	        if ($announce->getBrokerId()) {
	            $sql_mail = "SELECT *
	            			 FROM common.MessageMail
	            			 WHERE Nom = 'AdminAnnoncesRefus'";
			    $res_mail = mysql_load_balanced_query($sql_mail);

			    if ($res_mail) {
			        $num_rows = mysql_num_rows($res_mail);

			        if ($row = mysql_fetch_array($res_mail)) {
			            $mailSubject = $row['Objet-' . $announce->getOriginalLanguage()];
			            $mailSubject = str_replace('§?SiteName?§', Application::getSiteLabel(), $mailSubject);
			            $mailSubject = str_replace("%%Marque%%", $announce->getManufacturer(), $mailSubject);
			            $mailSubject = str_replace("%%Modèle%%", $announce->getModel(), $mailSubject);

					    $mailContentHTML = $row['TexteHTM-' . $announce->getOriginalLanguage()];

					    $mailContentHTML = str_replace('§?web-com?§',make_url_site($announce->getOriginalLanguage()),$mailContentHTML);
					    $mailContentHTML = str_replace('§?web-img?§',make_url_site($announce->getOriginalLanguage(),'img'),$mailContentHTML);
					    $mailContentHTML = str_replace('§?ParaImage?§','images_'.Application::getSiteId(),$mailContentHTML);
					    $mailContentHTML = str_replace("%%Prénom%%",$announce->getBrokerFirstName(),$mailContentHTML);
					    $mailContentHTML = str_replace("%%Nom%%",$announce->getBrokerLastName(),$mailContentHTML);

					    $url_modify  = 'https://' . make_url_site($announce->getOriginalLanguage(), 'add') . '/scripts/announceEditForm.php?id=' . $announce->getId() . '&amp;IDV='.idv_encode($announce->getBrokerId());
					    $modifyLinkText = '<a href="' . $url_modify . '">' . Translate(487, $announce->getOriginalLanguage()) . '</a>';

					    $modifyLinkText2 = '<a href="' . $url_modify . '">%%Marque%% %%Modèle%%</a>';

					    $mailContentHTML = preg_replace("/%%Marque%%[^%]*%%Modèle%%/",$modifyLinkText2,$mailContentHTML);

					    $mailContentHTML = str_replace("%%Marque%%", $announce->getManufacturer(),$mailContentHTML);
					    $mailContentHTML = str_replace("%%Modèle%%", $announce->getModel(),$mailContentHTML);

					    $mailContentHTML = str_replace("%%SiteName%%", Application::getSiteLabel(),$mailContentHTML);

					    if ($state) {
					        $mailContentHTML = preg_replace("/\%\%badState\%\%/","",$mailContentHTML);
					    }
					    else{
					        $mailContentHTML = preg_replace("/\%\%badState\%\%\- ([^<]+)<br \/>/","",$mailContentHTML);
					    }

					    if ($price) {
					        $mailContentHTML = preg_replace("/\%\%badPrice\%\%/","",$mailContentHTML);
					    }
					    else{
					        $mailContentHTML = preg_replace("/\%\%badPrice\%\%\- ([^<]+)<br \/>/","",$mailContentHTML);
					    }

					    if ($length) {
					        $mailContentHTML = preg_replace("/\%\%badLength\%\%/","",$mailContentHTML);
					    }
					    else{
					        $mailContentHTML = preg_replace("/\%\%badLength\%\%\- ([^<]+)<br \/>/","",$mailContentHTML);
					    }

			        	if ($product) {
					        $mailContentHTML = preg_replace(array("/\%\%badProduct\%\%/","/\§\?SiteName\?\§/"),array("",Application::getSiteLabel()),$mailContentHTML);
					    }
					    else{
					        $mailContentHTML = preg_replace("/\%\%badProduct\%\%\- ([^<]+)<br \/>/","",$mailContentHTML);
					    }

					    $mailContentHTML = str_replace("%%modifier%%", $modifyLinkText,$mailContentHTML);

					    $url_cancel  = 'https://' . make_url_site($announce->getOriginalLanguage(), 'add') . '/scripts/confirmAnnounceEmail.php?id=' . $announce->getId() . '&amp;IDV='.idv_encode($announce->getBrokerId()).'&amp;action=close';
					    $cancelLinkText = '<a href="' . $url_cancel . '">' . Translate(178, $announce->getOriginalLanguage()) . '</a>';
					    $mailContentHTML = str_replace("%%suppAnnonce%%", $cancelLinkText,$mailContentHTML);

					    $mailFrom = 'add-annonce@' . make_fin_url($announce->getOriginalLanguage());
					    $mailTo = $announce->getBrokerEmail();

	                    return $this->SendEmail($mailFrom, $mailTo, $mailSubject, $mailContentHTML);
			        }
			    }
	        }
	    }



	    //
	    ////////////////////////////////////////////////////////////////////////////
	    //



	    /**
	    *
	    *
	    **/
	    protected function SendEmail($from, $to, $subject, $contentHTML, $contentText = null, $contentType = 'HTML') {
	        $from = 'From: ' . $from;
	        return mail_htmltxt($to, $subject, $contentHTML, $contentText, $from, $contentType);
	    }



	    //
	    ////////////////////////////////////////////////////////////////////////////
	    //



	    /**
		* function SelectAnnouncesReactivationMailList()
		* filling the list of announcements to send
		* re-activation e-mails
		*
		* @return array
		**/
		public function SelectAnnounceReactivationMailList() {
		    $sqlQuery = '
				SELECT
					`ID` as `ID`
				FROM
					`PetiteAnnonce`
				WHERE
					`Statut` = ' . ElementAds::AS_DO_DISPLAY . '
					AND `DateActivation` IS NOT NULL
					AND PERIOD_DIFF(DATE_FORMAT(CURDATE(), "%Y%m"), DATE_FORMAT(`DateActivation`, "%Y%m")) > 0;
			';

			$announcesList = array();

			if ($queryResult = mysql_load_balanced_query($sqlQuery) && mysql_num_rows($queryResult)) {
				while ($queryData = mysql_fetch_object($queryResult)) {
					$elementId = $queryData->ID;
					$announcesList[$elementId] = $elementId;
				};
			};

			return $announcesList;
		}


		/**
		* function SelectAnnouncesCloseList()
		* filling the list of announcements, that
		* have to be closed
		*
		* @return array
		**/
		protected function SelectAnnounceCloseList() {
		    $sqlQuery = '
				SELECT
					`ID` as `ID`
				FROM
					`PetiteAnnonce`
				WHERE
					`Statut` IN(' . ElementAds::AS_AWAITS_CONFIRMATION . ', ' . ElementAds::AS_AWAITS_REACTIVATION . ')
					AND (`DateMailActivation` IS NULL OR DATEDIFF(DATE_FORMAT(CURDATE(), "%Y-%m-%d"), DATE_FORMAT(`DateMailActivation`, "%Y-%m-%d")) > 7);
			';

			$announcesList = array();

			if ($queryResult = mysql_load_balanced_query($sqlQuery) && mysql_num_rows($queryResult)) {
				while ($queryData = mysql_fetch_object($queryResult)) {
					$elementId = $queryData->ID;
					$announcesList[$elementId] = $elementId;
				};
			};

			return $announcesList;
		}

		/**
		* function SelectAnnounceExpiredList()
		* retrieve the list of announcements, that
		* are more than one year old since DateActivation
		*
		* @return array
		**/
		public function SelectAnnounceExpiredList() {
		    $sqlQuery = '
				SELECT
					ID
				FROM
					PetiteAnnonce
				WHERE
 					DateActivation IS NOT NULL
 					AND Statut NOT IN(' . ElementAds::AS_CLOSED .')
					AND CURDATE() > DATE_FORMAT(DateActivation, "%Y-%m-%d") + INTERVAL 1 YEAR
					';

			$announcesList = array();

			$queryResult = mysql_load_balanced_query($sqlQuery);
			if ( $queryResult && mysql_num_rows($queryResult)) {
				while ($queryData = mysql_fetch_object($queryResult)) {
					$elementId = $queryData->ID;
					$announcesList[$elementId] = $elementId;
				}
			}

			return $announcesList;
		}

		/**
		 * function DelAnnounceWithNullIdv()
		 * Cleans Announce with null idv where announce ID is in $announceList if it is not empty.
		 *
		 * @param Array $announceList contains Announce ID
		 * @return Array contains deleted Announce ID
		 */
		public function DelAnnounceWithNullIdv($announceList = null) {

			// si on passe un tableau vide rien n'est supprimé
			if(is_array($announceList) && !count($announceList)) return array();

			$log = new GestionLog();
			$log->init('PetitesAnnonces_Nettoyage.log', 'Weekly');
			$err = new GestionLog();
			$err->init('PetitesAnnonces_Nettoyage.err', 'Weekly');

			$log->write('================================== Nettoyage du '.date('d/m/Y à H:i:s').' =================================='."\n");

			// Selectionne les ID des petites annonces qui n'ont plus de visiteur
			$sqlAnnounce = 'SELECT
								P.ID,
								P.IDVisiteur
							FROM
								PetiteAnnonce AS P
							LEFT JOIN
								Visiteur AS V
							ON
								P.IDVisiteur = V.ID
							WHERE
								V.ID IS NULL';
			if(is_array($announceList)) {
				$sqlAnnounce .= "\n\t".'AND P.ID IN ('.implode(', ', $announceList).')';
			}
			$resultAnnounce = mysql_load_balanced_query($sqlAnnounce);
			$ids = array();
			while($resultAnnounce && ($r = mysql_fetch_object($resultAnnounce))) {
				$ids[] = $r->ID;
			}
			if(!count($ids)) {
				$log->write('Aucune petites annonces à nettoyer'."\n");
				return array();
			}
			$log->write('Liste des ID de petites annonces à supprimer ['.implode(', ', $ids)."]\n");
			$sqlDel = 'DELETE FROM DemandeAnnonce WHERE IDAnnonce IN ('.implode(', ', $ids).')';
			$resultDel = mysql_load_balanced_query($sqlDel);
			if($resultDel) {
				$log->write('Suppression Des demandes concernant les petites annonces OK'."\n");
			} else {
				$log->write('Erreur lors de la suppression Des demandes concernant les petites annonces'."\n");
				$err->write(date('d/m/Y à H:i:s').' - ERREUR ('.mysql_errno().') : '.mysql_erreo()."\n".$sqlDel."\n\n");
			}

			$log->write('suppression des images et du cache'."\n");
			foreach($ids as $id){
				$phpExecPath = Application::getPathBeginning().'/images_'.Application::getSiteId().'/annonces-*/';
				$fichierImage = $phpExecPath.$id.'_*';
				$phpExecCommand = 'rm -f '.$fichierImage;
				//Save into PHPExec, then run command.  Send mail for errors.
				if(PHPExec::isValidAbsolutePath($phpExecPath) && PHPExec::isValidID($id)){
					PHPExec::run($phpExecCommand);
				}
				else{
					PHPExec::notifyValidationError();
				}
				$langues = array('En','De','Fr','It','Es');
				$sousRep = LibPath::getSousRepWithId($id);
				foreach($langues as $langue) {
					$phpExecPath = Application::getPathBeginning().'/cache_'.Application::getSiteId().'/ElementAnnonce/'.$langue.'/'.$sousRep.'/';
					$fichierCache = $phpExecPath.$id.'.inc.php';
					//Save into PHPExec, then run command.  Send mail for errors.
					if(PHPExec::isValidAbsolutePath($phpExecPath) && PHPExec::isValidID($id) && PHPExec::isValidLanguage($langue)){
						$_file = new LibFile($fichierCache);
						$_file->delete();
					}
					else{
						PHPExec::notifyValidationError();
					}
				}
			}

			$sqlDel = 'DELETE FROM PetiteAnnonce
					   WHERE ID IN ('.implode(', ', $ids).')';
			$resultDel = mysql_load_balanced_query($sqlDel);
			if($resultDel) {
				$log->write('Suppression Des petites annonces OK'."\n");
			} else {
				$log->write('Erreur lors de la suppression des petites annonces'."\n");
				$err->write(date('d/m/Y à H:i:s').' - ERREUR ('.mysql_errno().') : '.mysql_erreo()."\n".$sqlDel."\n\n");
			}
			return $ids;
		}



	};
?>

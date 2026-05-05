<?php

require_once Application::getPathBeginning() . '/scripts/mail_multipart.fun.php';
require_once VE_COMMONS_CONFIG_PATH . 'enums/SiteEnum.class.php';
require_once VE_COMMONS_CONFIG_PATH . 'enums/TypeMailFAEnum.class.php';

/**
 * Classe générant automatiquement un mail
 */
class GenerateMail {

    /**
     * ID de la societe
     * @var integer
     */
    private $_societeId;

    /**
     * Le type du mail
     * @var string
     */
    private $_typeMail;

    /**
     * La langue de l'interface
     * @var string
     */
    private $_language;

    /**
     * Le sujet du mail
     * @var string
     */
    private $_subjectMail = '';

    /**
     * Le corps du mail
     * @var string
     */
    private $_bodyMail = '';

    /**
     * Le from du mail
     * @var string
     */
    private $_from = '';

    /**
     * La copie carbone du mail (facultatif).
     *
     * @var string
     */
    private $_cc = '';

    /**
     * La copie carbone caché du mail
     *
     * @var string
     */
    private $_bcc = '';

    /**
     * Le to du mail
     * @var string
     */
    private $_to = '';

    /**
     * Liste de correspondance des contacts en copie avec le type de mail.
     *
     * @var array
     */
    private static $_arrCcEmailMapping = array(
        TypeMailFAEnum::MAIL_REFUS_FA_CHINE => 'janusz.groth@virtual-expo.com'
    );

    /**
     * Liste de correspondance des contacts en copie cachée avec le type de mail.
     *
     * @var array
     */
    private static $_arrBccEmailMapping = array(
        TypeMailFAEnum::MAIL_RDV_FA_CHINE => 'janusz.groth@virtual-expo.com',
        TypeMailFAEnum::MAIL_REFUS_FA_CHINE => 'janusz.groth@virtual-expo.com'
    );

    /**
	 * Constructeur
	 * @param string $idDemande
	 * @param string $langue
	 */
    public function __construct($typeMail, $societe){
	    global $l;

	    $this->_typeMail  = $typeMail;
	    $this->_societeId = $societe;
	    $this->_language  = $l;
	}

	public function getHtmlContent() {
	    global $SITE_ID;
	    $initialisation = $this->initMailHtml();
	    if(FALSE === $initialisation) {
	        ob_start()
	        ?>
	        <div class="info-message error">
	        	<p>Erreur lors de la récupération des données pour le mail : <?=$this->_typeMail?></p>
	        </div>
	        <?php
	        return ob_get_clean();
	    }

	    ob_start();
	    ?>
	    <div id="blocHeader">
    	    <div style="padding-bottom:10px;float:left;width:911px;background-color:#EFEFDE;border-top:1px solid #000000;border-left:1px solid #000000;border-right:1px solid #000000;">
    	        <form id="form_mail" name="form_mail" enctype="multipart/form-data" action="/private/GenerateMail.php?action=send" method="post" >
    	        <div style="font-size:20pt;font-weight:bold;color:#000000;letter-spacing:2pt;margin-top:20px;margin-bottom:30px;"><?=$this->_typeMail?></div>
    	        <div style="float:left;">
        	        <div style="float:left;width:598px;">
        	            <div class="labelBloc"><?=Translate(1293,$this->_language)?></div>
                    	<input type="text" name="from" class="inputBloc disabled" value="<?=$this->_from?>" readonly="true" />
                    	<div class="labelBloc"><?=Translate(1294,$this->_language)?></div>
                    	<input type="text" name="to" class="inputBloc disabled" value="<?=$this->_to?>" readonly="true" />
                    	<div class="labelBloc">Cc :</div>
                    	<input type="text" name="cc" class="inputBloc disabled" value="<?=$this->_cc?>" readonly="true" />
                    	<div class="labelBloc">Bcc :</div>
                    	<input type="text" name="bcc" class="inputBloc disabled" value="<?=$this->_bcc?>" readonly="true" />
                    	<div class="labelBloc"><?=Translate(1295,$this->_language)?></div>
                    	<input type="text" name="subject" class="inputBloc" value="<?=$this->_subjectMail?>" />
                        <input type="hidden" name="langue" value="<?=$this->_language?>"/>
                        <input type="hidden" name="s" value="<?=$this->_societeId?>"/>
                        <input type="hidden" id="reponse_mail" name="reponse" value="" />
                        <input type="hidden" name="type" value="<?=$this->_typeMail?>" />
        	        </div>
        	        <button type="button" style="float:left;height:90px;width:195px;font-size:20px;margin-right:5px;cursor:pointer;" onclick="javascript:send();">
        	            <img src="http://<?=make_url_site($this->_language,"img")?>/images_<?=$SITE_ID?>/2ai/demandes/sendmail.png" style="height:39px;width:49px;border-width:0px;vertical-align:middle;" />
        	            &nbsp;<?=Translate(175,$this->_language)?>
        	        </button>
    	        </div>
    	        </form>
    	    </div>
	    </div>
	    <div id="blocReponse">
	    	<textarea id="editableZone" style="border-width:0px;float:left;width:100%;height:950px;">
	    	    <?=$this->_bodyMail?>
    	    </textarea>
    	</div>
    	<script type="text/javascript">
        	//<![CDATA[
        	    	initFCKeditor();
            //]]>
        </script>
	    <?php
	    return ob_get_clean();
	}


	public function initMailHtml() {
        global $SITE_ID;

            $regexMailDatasInfos = '#§!(.*)!§#U';
            $regexMailParameters = '#§\?(.*)\?§#U';
            $regexSignUp         = '#§-(.*)-§#U';
            $regexMailDatas      = '#§(.*)§#U';
            $signatureMail       = '<br /><br />';

	    // Récupération des informations société, Signature Mail.
	    $selectDatasMail = 'SELECT
                                A.RefFiche,
                                A.Language,
                                A.NomSociete,
                                A.SiteWeb,
                                A.Ville,
                                A.Email, A.ContactActif4, A.Nom4, A.Prenom4, A.Fontion4, A.MrMme4, A.Remarque4, A.Telephone4,
                                A.Email5, A.ContactActif5, A.Nom5, A.Prenom5, A.Fontion5, A.MrMme5, A.Telephone5,
                                A.Email6, A.ContactActif6, A.Nom6, A.Prenom6, A.Fontion6, A.MrMme6, A.Telephone6,
                                A.AssoComFr as AssoCom,
                                A.AssoTech,
                                A.DateFAVisiteur,
                                S.PWD
	    				    FROM
                                %s.Annonceurs AS A
	    				    INNER JOIN
                                Societe AS S ON S.ID = A.RefFiche
	    				    WHERE
                                RefFiche = %d';

	    $selectDatasMail = sprintf(
            $selectDatasMail,
            Application::getContextBean()->getPrefixDatabaseData(),
            $this->_societeId
        );

	    $resultSelectDatasMail = mysql_load_balanced_query($selectDatasMail);

        if( !$resultSelectDatasMail ) {
            return FALSE;
        }

	    $datasMail = mysql_fetch_assoc($resultSelectDatasMail);

	    // On détermine le to
	    if( -1 == $datasMail['ContactActif4'] && !empty($datasMail['Email'])) {
	        $this->_to .= $datasMail['Email'];
	    }
	    if( -1 == $datasMail['ContactActif5'] && !empty($datasMail['Email5'])) {
	        if(!empty($this->_to)) {
	            $this->_to .= ', ';
	        }
	        $this->_to .= $datasMail['Email5'];
	    }
	    if( -1 == $datasMail['ContactActif6'] && !empty($datasMail['Email6'])) {
	    	if(!empty($this->_to)) {
	            $this->_to .= ', ';
	        }
	        $this->_to .= $datasMail['Email6'];
	    }

	    // Récupération du template de mail HTML
	    $selectTemplateMail = 'SELECT MM.`Objet-%s` as subject, MM.`TexteHTM-%s` as template, MM.`Avec AR` as ar, MM.`SignTech`
	    				       FROM common.`MessageMail` as MM
	    				       WHERE Nom = \'%s\'';

	    $selectTemplateMail = sprintf($selectTemplateMail,
                                      $datasMail['Language'],
                                      $datasMail['Language'],
                                      $this->_typeMail);

	    $resultSelectTemplateMail = mysql_load_balanced_query($selectTemplateMail);

	    if( !$resultSelectTemplateMail ) {
            return FALSE;
        }

        $templateHtml = mysql_fetch_assoc($resultSelectTemplateMail);

        // Récupération des paramètres du template de mail HTML
        $selectTemplateParametersMail = 'SELECT Name, `mail%s-%s` as Value
	    				                 FROM common.`MessageMailParametres`';

	    $selectTemplateParametersMail = sprintf($selectTemplateParametersMail, mb_strtoupper(Application::getSiteId(), PROJECT_CHARSET),
	                                                      $datasMail['Language'],
	                                                      Application::getSiteLabel());

	    $resultSelectTemplateParametersMail = mysql_load_balanced_query($selectTemplateParametersMail);

	    if( !$resultSelectTemplateParametersMail ) {
            return FALSE;
        }

        while( $rowSelectTemplateParametersMail = mysql_fetch_assoc($resultSelectTemplateParametersMail)) {
            $templateParameters[$rowSelectTemplateParametersMail['Name']] = $rowSelectTemplateParametersMail['Value'];
        }

        // Contruction du mail.

        // Corps.
        $bodyMail = $templateParameters['Intro'];
        if( -1 == $datasMail['ContactActif4'] ) {
            $bodyMail .= $templateParameters['Intro4'];
        }
        if( -1 == $datasMail['ContactActif5'] ) {
            $bodyMail .= $templateParameters['Intro5'];
        }
        if( -1 == $datasMail['ContactActif6'] ) {
            $bodyMail .= $templateParameters['Intro6'];
        }
        $bodyMail .= '<br />';
        $bodyMail .= $templateHtml['template'];
        $bodyMail .= $templateParameters['Signature'];

        $bodyMail = $this->replaceTag($regexMailParameters, $templateParameters, $bodyMail);
        $bodyMail = $this->replaceTag($regexMailDatasInfos, $templateParameters, $bodyMail);
        $bodyMail = $this->replaceTag($regexMailDatasInfos, $datasMail, $bodyMail);
        $bodyMail = $this->replaceTag($regexMailDatas, $datasMail, $bodyMail);

        $assoId = $datasMail['AssoCom'];

        if ('Techos' == $templateHtml['SignTech']) {
            $assoId = $datasMail['AssoTech'];
        }

        $selectSignatureMail = 'SELECT * FROM common.SignatureVE WHERE ID = \'%s\'';

        $selectSignatureMail = sprintf($selectSignatureMail, $assoId);
        $resultSelectSignatureMail = mysql_load_balanced_query($selectSignatureMail);

    	if( !$resultSelectSignatureMail ) {
    	    return FALSE;
    	}

    	$rowSelectSignatureMail = mysql_fetch_assoc($resultSelectSignatureMail);

        $bodyMail = $this->replaceTag($regexMailDatas, $rowSelectSignatureMail, $bodyMail);
        $bodyMail = $this->replaceTag($regexSignUp, $rowSelectSignatureMail, $bodyMail);
        $bodyMail = $this->replaceTag($regexMailParameters, $templateParameters, $bodyMail);
        $this->_bodyMail = $bodyMail;

        // Sujet.
        $subjectMail = $templateHtml['subject'];

        $subjectMail = $this->replaceTag($regexSignUp, $rowSelectSignatureMail, $subjectMail);
        $subjectMail = $this->replaceTag($regexMailParameters, $templateParameters, $subjectMail);
        $subjectMail = $this->replaceTag($regexMailDatas, $datasMail, $subjectMail);

        $this->_subjectMail = $subjectMail;

        // Fin construction du mail.

        $this->_from = str_replace('§?web-com?§', make_fin_url(), $rowSelectSignatureMail['email']);
        $this->_bcc = $this->_getBccEmailFromTypeMail($this->_typeMail);
        $this->_cc = $this->_getCcEmailFromTypeMail($this->_typeMail);

        return TRUE;
	}

    /**
     * Envoie du mail.
     *
     * @param string $to      Destinataire du mail.
     * @param string $from    Emetteur du mail.
     * @param string $subject Sujet du mail.
     * @param string $content Contenu du mail.
     * @param string $cc      Personnes en copie carbone du mail.
     * @param string $bcc     Personnes en copie carbone cachée du mail.
     *
     * @return boolean
     */
    public function send($to, $from, $subject, $content, $cc = NULL, $bcc = NULL)
    {
        // Construction du header du mail.
        $headerMail = '';

        $headerMail .= 'From: ' . $from . "\n";
        $headerMail .= 'Reply-To: ' . $from . "\n";

        if (!empty($bcc)) {
            $headerMail .= 'Bcc: '. $bcc ."\n";
        }

        if (!empty($cc)) {
            $headerMail .= 'Cc: ' . $cc . "\n";
        }

        $format = "HTML";
        $txt = '';

        //Envoi du mail
        $result = mail_htmltxt($to, $subject, $content, $txt, $headerMail, $format, '', '');

        return $result;
    }

    /**
     * Remplace un tag dans une chaine par sa valeur.
     * @param string $regex
     * @param array  $datas
     * @param string $content
     * @return string
     */
    private function replaceTag($regex, $datas, $content)
    {
    	if (preg_match_all($regex, $content, $matches)) {
            foreach ($matches[0] as $key => $match) {
                if (key_exists($matches[1][$key], $datas)) {
                    $content = str_replace($match, $datas[$matches[1][$key]], $content);
                }
            }
        }

        return $content;
    }

    /**
     * Récupère le contact bbc à partir du type de mail.
     *
     * @param string $typeMail Type de mail (Ex. "MAIL RDV FA Chine").
     *
     * @return string
     */
    private function _getBccEmailFromTypeMail($typeMail) {
        global $SITE_ID;
        // On recupere le type de la société.
        $resulTypeSociete = $this->_getTypeSociete();
        // Si le type = Revendeur alors le mail sera envoyé en copie a Etienne.
        if(TRUE === $resulTypeSociete && $typeMail === TypeMailFAEnum::MAIL_REFUS_FA){
            return self::$_arrBccEmailMapping[$typeMail] = 'etienne.piccio@virtual-expo.com';
	}
        if (FALSE === array_key_exists($typeMail, self::$_arrBccEmailMapping)) {
            return $this->_from;
        }

        return self::$_arrBccEmailMapping[$typeMail];
    }

    /**
     * Retourne l'email en copie selon le type d'email.
     *
     * @param string $typeMail Le type d'email.
     *
     * @return string
     */
    private function _getCcEmailFromTypeMail($typeMail) {
        if (FALSE === array_key_exists($typeMail, self::$_arrCcEmailMapping)) {
            return '';
        }

        $resulTypeSociete = $this->_getTypeSociete();
        // Si le type = Revendeur alors le mail sera envoyé en copie a Etienne.
        if(TRUE === $resulTypeSociete && $typeMail === TypeMailFAEnum::MAIL_REFUS_FA_CHINE){
            return self::$_arrCcEmailMapping[$typeMail] = 'etienne.piccio@virtual-expo.com';
	}
        return self::$_arrCcEmailMapping[$typeMail];
    }

     /**
      * Retourne vrai si le type de la société (FabriRevend) est Revendeur.
      *
      * @return boolean
      */
    private function _getTypeSociete()
    {
        $sqlTypeSociete = 'select FabriRevend from ' . Application::getContextBean()->getPrefixDatabaseData() . '.Annonceurs where RefFiche =' . $this->_societeId;
        $resultSql = mysql_load_balanced_query($sqlTypeSociete);
        $rowSelectTypeSociete = mysql_fetch_assoc($resultSql);

        if ($resultSql && $rowSelectTypeSociete['FabriRevend'] === 'Revendeur') {
            return TRUE;
        } else {
            return FALSE;
        }
    }
}
?>

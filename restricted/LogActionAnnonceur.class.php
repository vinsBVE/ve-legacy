<?php
global $__GLOB__;
include_once("/home/dirind/www/".$__GLOB__->SITE_NAME()."/scripts/AbstractClass.class.php");
include_once("/home/dirind/www/".$__GLOB__->SITE_NAME()."/restricted/simuleTitle.class.php");
include_once("/home/dirind/www/".$__GLOB__->SITE_NAME()."/restricted/restricted_auth.fun.php");
include_once("/home/dirind/www/".$__GLOB__->SITE_NAME()."/restricted/FSProperty.php");
include_once("/home/dirind/www/".$__GLOB__->SITE_NAME()."/restricted/helpZone/helpZoneAffichage.class.php");

class LogActionAnnonceur extends AbstractClass
{
    var $signatureVeData = false;
    var $assoComData = false;
    var $assoTechData = false;
    var $statutTechData = false;
    var $contactsPrincipaux = array();
    var $parameters;                // Les parametres GET
    var $filtre;					// On affiche client et/ou interne et/ou stats
    var $id_societes;               // IDSocietes (avec -)
    var $id_temps;                	// temps
    var $asso_com;                  // id assocom (prenom)
    var $asso_tech;                 // id assotech (prenom)
    var $id_societesArray;          // explode de $id_societes
    var $keys;                      // les clef de trie
    var $keysArray;                 // explode de $keys
    var $level;                     // nombre de clef a trier
    var $user;                      // filtre modificateur
    var $from;                      // periode start
    var $fromSQL;                   // date en sql
    var $to;                        // periode stop
    var $toSQL;                     // date en sql
    var $statutcom;					// le statutcom de la societe au moment du log
    var $statutech;					// le statutcom de la societe au moment du log
    var $nbDetails = array('CLIENT'=>0, 'INTERNE'=>0);
    var $barreModifCreated = false;
    var $sumOfEstimateTime = 0;
    var $sumOfDiffTime = 0;
    var $mois=array(
                1 => 'Jan',
                2 => 'Fév',
                3 => 'Mar',
                4 => 'Avr',
                5 => 'Mai',
                6 => 'Juin',
                7 => 'Juil',
                8 => 'Aoû',
                9 => 'Sep',
                10=> 'Oct',
                11=> 'Nov',
                12=> 'Déc'
            );
    /***
     * Fonction de filtre sur les statutcom au moment du log
     *
        1er choix du menu déroulant : Dégradé
            0 = Offline
            4 = Dégradé
            5 = Abandon
            6 = NonReabo?
            7 = NonPaiem? // nouveau
            8 = Retiré // nouveau
            9 = Dégradé Définitif // nouveau
            -4 = Dégradé / Pas visible en ligne
            -5 = Abandon / Pas visible en ligne
            -6 = NonReabo? / Pas visible en ligne
            -7 = NonPaiem? / Pas visible en ligne // nouveau
            -8 = Retiré / Pas visible en ligne // nouveau
            -9 = Dégradé Définitif / Pas visible en ligne // nouveau

        2eme choix du menu déroulant : Essai
            1 = Essai
            2 = Relance
            11 = EssaiDemo? // nouveau
            12 = EssaiPayant? // nouveau
            14 = EssaiDefinitif? // nouveau
            -1 = A l'essai / Pas visible en ligne
            -2 = Relance / Pas visible en ligne
            -11 = EssaiDemo? / Pas visible en ligne // nouveau
            -12 = EssaiPayant? / Pas visible en ligne // nouveau
            -14 = EssaiDefinitif? / Pas visible en ligne // nouveau

        3eme choix du menu déroulant : Abonnée
            3 = Abonné
            13 = AbonneBranding? // nouveau
            -3 = Abonné / Pas visible en ligne
            -13 = AbonneBranding? / Pas visible en ligne // nouveau
     */
    var $correspondanceStatutCom = array(
        'degrade'=>array(0,4,5,6,7,8,9,-4,-5,-6,-7,-8,-9),
        'essai'=>array(1,2,11,12,14,-1,-2,-11,-12,-14),
        'abonnee'=>array(3,13,-3,-13)
    );
    var $key_title = array(
        'date'	=> 'Date',
        'assoc'	=> 'AssoCom',
        'assot'	=> 'AssoTech',
        'soc'	=> 'Société',
        'user'	=> 'Modificateur',
        'statut' => 'StatuTech',
        'statuc' => 'StatutCom'
    );                          // Conversion clef en texte
    var $key_order = array(
        'date'	=> 'DateAction',
        'assoc'	=> 'AssoKey',
        'assot'	=> 'AssoTech',
        'soc'	=> 'IDSociete',
        'user'	=> 'User',
        'statut' => 'StatuTech',
        'statuc' => 'StatutCom'
    );                          // Conversion clef<=>champ SQL
    var $key_order_by = array(
        'date'	=> 'DateAction DESC, Heure DESC',
        'assoc'	=> 'AssoKey ASC',
        'assot'	=> 'AssoTech ASC',
        'soc'	=> 'IDSociete ASC',
        'user'	=> 'User ASC',
        'statut' => 'StatuTech ASC',
        'statuc' => 'StatutCom ASC'
    );                          // Conversion clef<=>champ SQL

    var $societe = array();     // idSoc=>NomSoc
    var $totaux = array();
    var $objSimuleTitle;        // tooltip


    var $Langue='En';
    var $dico=array(
        'AJOUT'			=> 'Ajout',
        'MODIFICATION'	=> 'Modif',
        'SUPPRESSION'	=> 'Suppr',
        'IMPOSSIBLE'	=> 'Imposs',
        'OFFLINE'		=> 'Offline',
        'URL'			=> 'Url',
        //Ticket 1965: Identify cancelled new products
        'ANNULATION'    => 'Annulation',
        '???'			=> '???',
        'SERVICE_IMPOSSIBLE'    => 'Service impossibe',
        'CONTACT_PRESSE'    => 'Modification du contact presse',
        'PRODUIT'		=> 'Produit',
        'DEF_PROD'		=> 'Déf Prod',
        'PHOTO_PROD'	=> 'Photo Prod',
        'IDP_TEXT'		=> 'IDP txt',
        'IDP_LIEN'		=> 'IDP lien',
        'VIDEO_PROD'	=> 'Vidéo',
        'LOGO_SOC'		=> 'Logo',
        'PDF'			=> 'PDF',
        'SALON'			=> 'Salons',
        'SALON_CREA'	=> 'Création<br/>Salons',
        'BTN_SALON'		=> 'Spécialisation produit',
        'CONTACT_DEM'	=> 'Re-Rout',
        'SPEC_PROD'		=> 'Marque',
        'ACTION_CO'		=> 'Action co',
        'STATUTECH'		=> 'StatuTech',
        'STATUTCOM'		=> 'StatutCom',
        'STATS'			=> 'Stats',
        'LISTE_ZONE_GEO'=> 'ListeZoneGeo',
        'MAIL'                      => 'Envoi de mail',
        'MAIL_DOUBLE'               => 'Envoi de mail doublon',
        'MAIL_INCOMPLETE'           => 'Envoi de mail incomplet',
        'MAIL_MODIFICATION_EXT'     => 'Envoi de mail modification externe',
        'MAIL_MODIFICATION_INT'     => 'Envoi de mail modification interne',
        'MAIL_OUTSOURCEUR'          => 'Envoi de mail Outsourceur',
        'MAIL_NONE'                 => 'Envoi de mail inconnu',
        'REF_PRODUCT'               => 'Ref produit'
    );

    /**
     * Helper de texte.
     *
     * @var TextCleaningHelper
     */
    private $_textCleaningHelper;

    /*
     * Constructeur de la classe
     * @param $params Tableau des parametres de l'URL
     */
    function LogActionAnnonceur($params){
        global $SITE_NAME, $l;

        $this->_textCleaningHelper = Application::getIocComponent('TextCleaningHelper');

        $this->Langue = $l;
        $this->parameters = $params;
        $this->filtre = array_flip(preg_split("/[^A-Za-z0-9]/", $params['filtre']));
        $this->asso_com = $this->checkAssoCom($params['asso_com']);
        $this->asso_tech = $this->checkAssoTech($params['asso_tech']);
        if(isset($params['id_societes']) and $params['id_societes']){
            $this->id_societes = $params['id_societes'];
            $this->id_societesArray = preg_split("/[^A-Za-z0-9]/",$params['id_societes']);
        }
        if(isset($params['id_temps'])){
            $this->id_temps = ($params['id_temps']==1)? true : false;
        }
        $this->keys = $params['keys'];
        $this->keysArray = preg_split("/[^A-Za-z0-9]/",$params['keys']);
        $this->level = count($this->keysArray);
        $this->statutcom = $params['statutcom'];
        $this->statuttech = $params['statuttech'];
        $this->user =        $this->checkSignatureVe($params['user']);

        $this->from =        preg_replace("/[^A-Za-z0-9]/", '/', $params['from']);

            $fromArray = preg_split("/[^A-Za-z0-9]/", $params['from']);
            $from = $fromArray[2].'/'.$fromArray[1].'/'.$fromArray[0];
        $this->fromSQL = $from;
        $this->to =          $params['to'];
        if(empty($this->to))    $this->to = date('d-m-Y');
            $toArray = preg_split("/[^A-Za-z0-9]/", $this->to);
            $to = $toArray[2].'/'.$toArray[1].'/'.$toArray[0];
        $this->toSQL = $to;

        //Création du tooltip
        $this->objSimuleTitle = new simuleTitle('#E4E7EE', '1px dotted #9B9FAB', 475, true);
        $this->objSimuleTitle->set('transparance', 85);
    }

    function InitElementFromBDD() {
        parent::InitElementFromBDD();
    }

    function checkSignatureVe($user){
        $users = $this->getSignatureVeData();
        if(isset($users[$user])){
            return $user;
        }else{
            return '';
        }
    }

    function checkAssoCom($assocom){
        $assoComs = $this->getAssoComData();
        if(isset($assoComs[$assocom])){
            return $assocom;
        }else{
            return '';
        }
    }

    function checkAssoTech($assotech){
        $assoTechs = $this->getAssoTechData();
        if(isset($assoTechs[$assotech])){
            return $assotech;
        }else{
            return '';
        }
    }

/**
 * LES COMMERCIAUX VE
 */
    function getSignatureVeData(){
        if(!$this->signatureVeData){
            global $SITE_ID;
            // herve debug
            $sql = "SELECT
                        DISTINCT ID
                    FROM
                        common.SignatureVE
                    WHERE
                        ID!='Default'
                        AND
                        Charge".mb_strtoupper($SITE_ID, PROJECT_CHARSET).">0
                        AND IsAnActiveUser = 1
                    ORDER BY ID";

            $res = mysql_load_balanced_query($sql);
            if($res and mysql_num_rows($res)>0){
                while($row = mysql_fetch_assoc($res)){
                    $this->signatureVeData[strtolower($row['ID'])] = $this->_textCleaningHelper->ucFirst(strtolower($row['ID']));
                }
            }
            $this->signatureVeData['pop'] = '--PoP--';

        }
        return $this->signatureVeData;
    }

    function getComboBoxVe(){
        global $SITE_ID;
        //On genere le select des User
        $select_array = array();
        $signatureVe = $this->getSignatureVeData();

        $select_array['---'] = '<option value="---" style="font-style:italic;" >- Sélectionner un utilisateur -</option>'."\n";
        foreach($signatureVe as $ID=>$User){
            $selected = ($ID==$this->user?'selected="selected"':'');
            $select_array[$ID]='<option value="'.$ID.'" '.$selected.' >'.$User.'</option>'."\n";
        }
        $select = '<select id="user" name="user" >'."\n";
        $select.= implode("\n", $select_array);
        $select.='</select>'."\n";
        return $select;
    }


/**
 * LES ASSOCOM
 */
    function getAssoComData(){
        if(!$this->assoComData){
            $sql_assoc = "
                  SELECT
                      DISTINCT AssoCom
                  FROM
                      Societe
                  GROUP BY
                      AssoCom
                  ORDER BY
                      AssoCom ASC
                    ";

            $res_assoc = mysql_load_balanced_query($sql_assoc);
            if($res_assoc and mysql_num_rows($res_assoc)>0){
                while($row = mysql_fetch_assoc($res_assoc)){
                    if(empty($row['AssoCom'])){
                        $this->assoComData['na'] = 'Non-attribuées';
                    }else{
                        $this->assoComData[mb_strtolower($row['AssoCom'], PROJECT_CHARSET)] = $this->_textCleaningHelper->ucFirst(mb_strtolower($row['AssoCom'], PROJECT_CHARSET));
                    }
                }
            }
        }
        return $this->assoComData;
    }

    function getComboBoxAssoCom(){

        //On genere le select des id_soc
        $select_array = array();
        $assoComData = $this->getAssoComData();

        $select_array['---']= '<option value="---" style="font-style:italic;" >- Sélectionner un utilisateur -</option>'."\n";
        foreach($assoComData as $ID=>$AssoCom){
            $selected = ($ID==$this->asso_com?'selected="selected"':'');
            $select_array[$ID]= '<option value="'.$ID.'" '.$selected.' >'.$AssoCom.'</option>'."\n";
        }
        $select_assoc = '<select id="asso_com" name="asso_com" >'."\n";
        $select_assoc.= implode("\n", $select_array);
        $select_assoc.= '</select>'."\n";
        return $select_assoc;
    }

/**
 * LES ASSOTECH
 */
    function getAssoTechData(){
        if(!$this->assoTechData){
            $sql_assoc = "
                  SELECT
                      DISTINCT AssoTech
                  FROM
                      Societe
                  GROUP BY
                      AssoTech
                  ORDER BY
                      AssoTech ASC
                    ";

            $res_assoc = mysql_load_balanced_query($sql_assoc);
            if($res_assoc and mysql_num_rows($res_assoc)>0){
                while($row = mysql_fetch_assoc($res_assoc)){
                    if(empty($row['AssoTech'])){
                        $this->assoTechData['na'] = 'Non-attribuées';
                    }else{
                        $this->assoTechData[mb_strtolower($row['AssoTech'], PROJECT_CHARSET)] = $this->_textCleaningHelper->ucFirst(mb_strtolower($row['AssoTech'], PROJECT_CHARSET));
                    }
                }
            }
        }
        return $this->assoTechData;
    }
    function getComboBoxAssoTech(){
        //On genere le select des id_soc
        $select_array = array();
        $assoTechData = $this->getAssoTechData();
        $select_array['---']= '<option value="---" style="font-style:italic;" >- Sélectionner un utilisateur -</option>'."\n";
        foreach($assoTechData as $ID=>$assoTech){
            $selected = ($ID==$this->asso_tech?'selected="selected"':'');
            $select_array[$ID]= '<option value="'.$assoTech.'" '.$selected.' >'.$assoTech.'</option>'."\n";
        }
        $select_assoc = '<select id="asso_tech" name="asso_tech" >'."\n";
        $select_assoc.= implode("\n", $select_array);
        $select_assoc.= '</select>'."\n";
        return $select_assoc;
    }



    function getComboStatutCom(){

        $data = array();
        $data['Dégradé'] = 	'degrade';
        $data['Essai'] = 	'essai';
        $data['Abonnée'] = 	'abonnee';
        $combo = '<select id="statutcom" name="statutcom" >'."\n";
        $combo.='	<option value="---" style="font-style:italic;" >- Sélectionner un statutCom -</option>'."\n";
        foreach($data as $k=>$v){
            $selected = ($v==$this->statutcom?'selected="selected"':'');
            $combo.='	<option value="'.$v.'" '.$selected.' >'.$k.'</option>'."\n";
        }
        $combo.='</select>';
        return $combo;
    }


    function getDatabaseDonnees(){
        global $SITE_ID;
        if($SITE_ID=='di'){
            return 'DirectIndustryDonnees';
        }
        elseif($SITE_ID=='ne'){
            return 'NauticExpoDonnees';
        }
        elseif($SITE_ID=='ae'){
            return 'ArchiExpoDonnees';
        }
        elseif($SITE_ID=='me'){
            return 'MedicalExpoDonnees';
        }
        elseif($SITE_ID=='ag'){
            return 'AgriExpoDonnees';
        }
        elseif($SITE_ID=='ar'){
            return 'AeroExpoDonnees';
        }
        else{
            return false;
        }
    }

    /**
 * LES STATUTECH
 */
    function getStatutTechData(){
        if(!$this->statutTechData){
            $bd = $this->getDatabaseDonnees();
            if(!$bd){
                echo "<!-- getStatutTechData => impossible de récupérer la BD -->\n";
                return false;
            }
            $sql_statutech = "
                  SELECT
                      DISTINCT StatuTech
                  FROM
                      ".$bd.".Annonceurs
                  GROUP BY
                      StatuTech
                  ORDER BY
                      StatuTech ASC
                    ";

            $res_statutech = mysql_load_balanced_query($sql_statutech);
            if($res_statutech and mysql_num_rows($res_statutech)>0){
                echo "\n<!--\n getStatutTechData $sql_statutech  -->\n";
                while($row = mysql_fetch_assoc($res_statutech)){
                    echo "\n<!--\n getStatutTechData \$row['StatuTech'] = ".$row['StatuTech']." -->\n";
                    if(empty($row['StatuTech'])){
                        $this->statutTechData['null'] = 'NULL';
                    }else{
                        $this->statutTechData[mb_strtolower($row['StatuTech'], PROJECT_CHARSET)] = $this->_textCleaningHelper->ucFirst(mb_strtolower($row['StatuTech'], PROJECT_CHARSET));
                    }
                }
            }
            else{
                echo "\n<!--\n getStatutTechData $sql_statutech \n => ".mysql_error()."\n -->\n";
            }
        }
        else{
            echo "<!-- getStatutTechData => statuTechData = ".var_export($this->statuTechData,true)." -->\n";
        }
        return $this->statutTechData;
    }

    function getComboStatutTech(){
        //On genere le select des id_soc
        $select_array = array();
        $statuTechData = $this->getStatutTechData();
        $select_array['---']= '<option value="---" style="font-style:italic;" >- Sélectionner un StatuTech -</option>'."\n";
        foreach($statuTechData as $ID=>$statutTech){
            $selected = ($ID==$this->statuttech?'selected="selected"':'');
            $select_array[$ID]= '<option value="'.$ID.'" '.$selected.' >'.$statutTech.'</option>'."\n";
        }
        $select_statuttech = '<select id="statuttech" name="statuttech" >'."\n";
        $select_statuttech.= implode("\n", $select_array);
        $select_statuttech.= '</select>'."\n";
        return $select_statuttech;
    }

    /*
     * Génération du formulaire de recherche
     */
    function getRecherche($helpzone1=null,$helpzone2=null,$helpzone3=null){
        global $SITE_BGCOLOR,$SITE_ID;

        //On génère le select des statutCom
        $select_statutcom = $this->getComboStatutCom();

        //On genere le select des User
        $select = $this->getComboBoxVe();

        //On genere le select des id_soc
        $select_assoc=$this->getComboBoxAssoCom();
        $select_assot=$this->getComboBoxAssoTech();


        //On génère le select des statutTech
        $select_statuttech = $this->getComboStatutTech();


        //On gere la list sortable
        $baseKeys = array('date', 'assoc', 'assot', 'soc', 'user', 'statut', 'statuc');
        $no_ListKeysArray = array_diff($baseKeys, $this->keysArray);

        //La liste rouge
        $no_listKeys='';
        foreach($no_ListKeysArray as $key){
            $no_listKeys .='<li class="purple" id="regroup_'.$key.'">'.$this->key_title[$key].'</li>'."\n";
        }
        //La liste verte
        $listKeys = '';
        foreach($this->keysArray as $key){
            $listKeys .='<li class="purple" id="regroup_'.$key.'">'.$this->key_title[$key].'</li>'."\n";
        }


        $ckeckClient = (isset($this->filtre['client'])?' checked="checked"':'');
        $ckeckInterne = (isset($this->filtre['interne'])?' checked="checked"':'');
        $ckeckStats = (isset($this->filtre['stats'])?' checked="checked"':'');
        //Le formulaire de recherche
        $html = '
            <form name="search" id="search" method="get">
                <center>
                    <table class="search_table" width="100%" cellpadding="0" cellspacing="3">
                        <tr class="search_head">
                            <td width="225" ' ;
                            if (isset ($helpzone1)) $html .= $helpzone1->InTheBalise();
                                $html .= ' >Période</td>
                            <td ' ;
                            if (isset ($helpzone2)) $html .= $helpzone2->InTheBalise();
                                $html .= ' >Filtre Société / User</td>
                            <td width="500" ' ;
                            if (isset ($helpzone3)) $html .= $helpzone3->InTheBalise();
                                $html .= ' >Regrouper par</td>
                        </tr>
                        <tr class="search_input">
                            <td style="text-align:right;">
                                <input type="text" name="from" id="from" value="'.$this->from.'" size="10" onclick=\'return showCalendar(this.id, "%d/%m/%Y");\' />
                                AU
                                <input type="text" name="to" id="to" value="'.$this->to.'" size="10" onclick=\'return showCalendar(this.id, "%d/%m/%Y");\' />
                                Inclus
                                &nbsp;
                                <br/>
                                <div style="text-align:right">
                                    <label for="filtre_client">Client</label><input type="checkbox" id="filtre_client" value="client" onclick="updateFiltre();"'.$ckeckClient.' />&nbsp;<br/>
                                    <label for="filtre_interne">Interne</label><input type="checkbox" id="filtre_interne" value="interne" onclick="updateFiltre();"'.$ckeckInterne.' />&nbsp;<br/>
                                    <label for="filtre_stats">Stats</label><input type="checkbox" id="filtre_stats" value="stats" onclick="updateFiltre();"'.$ckeckStats.' />&nbsp;
                                    <input type="hidden" id="filtre" name="filtre" value="'.implode('-', array_keys($this->filtre)).'" />
                                </div>
                            </td>
                            <td style="text-align:right;">
                                <table align="right" class="noborder">
                                    <tr><td style="text-align:right;">StatutCom:</td><td>'.$select_statutcom.'</td></tr>
                                    <tr><td style="text-align:right;">StatutTech:</td><td>'.$select_statuttech.'</td></tr>
                                    <tr><td style="text-align:right;">Modifications effectuées par:</td><td>'.$select.'</td></tr>
                                    <tr><td style="text-align:right;">AssoCom:</td><td>'.$select_assoc.'</td></tr>
                                    <tr><td style="text-align:right;">AssoTech:</td><td>'.$select_assot.'</td></tr>
                                    <tr><td style="text-align:right;">ID société(s) séparées par un "-":</td><td><input type="text" name="id_societes" size="37" id="id_societes" value="'.$this->id_societes.'" /></td></tr>
                                    <tr><td style="text-align:right;">Afficher la colonne temps:</td><td>
                                        <input type="checkbox" name="id_temps" id="id_temps" value="1" '.($this->id_temps?"checked":"").' /></td>
                                    </tr>
                                </table>
                            </td>
                            <td style="text-align:right;">
                                <table align="right" class="noborder">
                                <tr>
                                    <td style="text-align:left;" valign="top">
                                        <ul class="sortable_green" id="regroup" style="height:145px;width:150px;">
                                            '.$listKeys.'
                                        </ul>
                                        <input type="hidden" id="keys" name="keys" size="60" value="'.$this->keys.'" />
                                    </td>
                                    <td style="text-align:left;" valign="top">
                                        <ul class="sortable_red" id="regroup_no" style="height:145px;width:150px;">
                                            '.$no_listKeys.'
                                        </ul>
                                    </td>
                                </tr>
                                </table>
                            </td>
                        </tr>
                        <tr>
                            <td colspan="3" onclick="document.forms.search.submit();"><center onmouseover=\'this.className="search_submit_hover"\' onmouseout=\'this.className="search_submit"\' class="search_submit" style="font-size:18px;font-weight:bolder;cursor:pointer;">Filtrer</center></td>
                        </tr>
                    </table>
                </center>
            </form>
            <script language="JavaScript" type="text/javascript">
                Event.observe("search", "keypress", function(e){
                                                        if(e.keyCode==13){
                                                            this.submit();
                                                        }
                                                    });
            </script>

            ';

        return $html;
    }

    /*
     * Récupération des données de la BDD
     */
    function requestData($profil){
        global $SITE_NAME, $SITE_ID,$NoteDebug;
        $where = array();
        $where[] = "Profil='".$profil."'";
        if($this->fromSQL==$this->toSQL){
            $where[] = "DateAction='".$this->fromSQL."'";
        }else{
            $where[] = "DateAction>='".$this->fromSQL."'";
            $where[] = "DateAction<='".$this->toSQL."'";
        }
        if($this->id_societes and $this->id_societes!='---'){
            $idsArray = explode('-',$this->id_societes);
            $where[] = "IDSociete IN ('".implode("','",$idsArray)."')";
        }

        if($this->asso_com and $this->asso_com!='---'){
            if($this->asso_com=='na') $where[] = "LOWER(S.AssoCom) = ''";
            else            $where[] = "LOWER(S.AssoCom) = '" . mb_strtolower($this->asso_com, PROJECT_CHARSET) . "'";
        }
        if($this->asso_tech and $this->asso_tech!='---'){
            if($this->asso_tech=='na') $where[] = "LOWER(S.AssoTech) = ''";
            else            $where[] = "LOWER(S.AssoTech) = '" . mb_strtolower($this->asso_tech, PROJECT_CHARSET) . "'";
        }

        if($this->user and $this->user!='---'){
            $where[] = "LOWER(User) = '" . mb_strtolower($this->user, PROJECT_CHARSET) . "'";
        }


        if($this->statutcom and $this->statutcom!='---'){
            $where[] = "L.StatutCom IN ('".implode("', '", $this->correspondanceStatutCom[$this->statutcom])."')";
        }

        if($this->statuttech and $this->statuttech!='---'){
            if($this->statuttech=='null'){
                $where[] = 'L.StatuTech is null';
            }
            else{
                $where[] = "LOWER(L.StatuTech) = '" . mb_strtolower($this->statuttech, PROJECT_CHARSET) . "'";
            }
        }


        $where_string = implode(' AND ', $where);


       /*
        * ORDER BY
          1>Date, Société, Utilisateur VE
          2>Société, Utilisateur VE, Date
          3>Utilisateur VE, Société, Date
          4>Utilisateur VE, Date, Société
        */
        $orderArray=array();

        foreach($this->keysArray as $key){
          $orderArray[] = $this->key_order_by[$key];
        }
        $order = 'ORDER BY '.implode(', ', $orderArray);
        switch($SITE_ID){
            case 'di':
                $baseAccess = 'DirectIndustry';
            break;
            case 'ne':
                $baseAccess = 'NauticExpo';
            break;
            case 'me':
                $baseAccess = 'MedicalExpo';
            break;
            case 'ae':
                $baseAccess = 'ArchiExpo';
            break;
            case 'ag':
                $baseAccess = 'AgriExpo';
            break;
            case 'ar':
                $baseAccess = 'AeroExpo';
            break;
        }

        $sql = "
            SELECT
                IDSociete,
                S.Nom,
                S.PWD,
                S.ListeZoneGeo,
                A.SocPrioritaire,
                DateAction,
                S.AssoCom AS AssoKey,
                S.AssoTech AS AssoTech,
                L.StatuTech AS StatuTech,
                TypeModif,
                TypeElementModifie,
                IDElementModifie,
                NbProduit,
                NbPDF,
                L.StatutCom,
                Detail,
                Heure,
                User,
                ModifInterneSurInterfaceClient,
                NbImagesModified
            FROM
                LogActionAnnonceur L
                INNER JOIN $SITE_ID.Societe S ON S.ID = L.IDSociete
                INNER JOIN " . Application::getContextBean()->getPrefixDatabaseData() . ".Annonceurs A ON A.RefFiche = L.IDSociete
            WHERE
                ".$where_string."
                ".$order;

        echo '<!-- '.$sql.' -->';
        $NoteDebug->Comment("requestData($profil) => $sql");
        //echo $this->toggle('SQL '.$profil, $sql);
        $res = mysql_load_balanced_query($sql);
        return $res;
    }

    /*
     * Transformation des données SQL en tableau multidimensionnel respectant l'ordre et le nombre des clef
     */
    function getModificationData($profil){
        global $NoteDebug;
        $this->totaux[$profil]=array();
        $res = $this->requestData($profil);
        if($res and mysql_num_rows($res)>0){
            $results = array();
            $results_bis = array();

            $key1 = $this->key_order[$this->keysArray[0]];
            $key2 = isset($this->keysArray[1]) ? $this->key_order[$this->keysArray[1]] : '';
            $key3 = isset($this->keysArray[2]) ? $this->key_order[$this->keysArray[2]] : '';
            $key4 = isset($this->keysArray[3]) ? $this->key_order[$this->keysArray[3]] : '';
            $key5 = isset($this->keysArray[4]) ? $this->key_order[$this->keysArray[4]] : '';
            $key6 = isset($this->keysArray[5]) ? $this->key_order[$this->keysArray[5]] : '';
            $key7 = isset($this->keysArray[6]) ? $this->key_order[$this->keysArray[6]] : '';
            $cmpt=  0;
            while($row = mysql_fetch_assoc($res)){
                $intNbModif = 1;
                if($profil=='CLIENT'){
                    $this->contactsPrincipaux[$row["IDSociete"]] = $row["IDSociete"];
                    //Trop long de faire une requete par societe, donc on les recupere en block et on met l'idSociete à la place pour le reperer apres
                    $row['User'] = $row["IDSociete"];
                }
                if($profil=='INTERNE' and $row['ModifInterneSurInterfaceClient']=='1'){
                    $row['User'] = $row['User'].' (Int. CLIENT)';
                }
                $this->societe[$row["IDSociete"]]=array("Nom"=>$row["Nom"], "PWD"=>$row["PWD"], "IVPN"=>$row['SocPrioritaire']);
                if(FALSE === in_array($row['TypeModif'], array('AJOUT', 'MODIFICATION', 'SUPPRESSION', 'IMPOSSIBLE','ANNULATION', 'URL', 'SERVICE_IMPOSSIBLE', 'CONTACT_PRESSE', 'OFFLINE', 'MAIL'))){
                    $row['TypeModif'] = '?';
                }else if(TRUE === in_array($row['TypeModif'], array('PDF', 'GIMA', 'IDPLIEN', 'IDPTEXTE','CONTACTUS', 'OUACHETER', 'VIDEO'))){
                    $row['TypeModif'] = 'Service impossible';
                }
                //utilisation du eval car on ne connait ni la profondeur ni l'ordre des clefs du tableau à créer
                //pourrait se faire avec des pointeurs

                $eval = '$results_bis';

                //Création de la structure du tableau
                for($i=1; $i<=$this->level; $i++){
                    $eval.='[$row[$key'.$i.']]';
                    if($i < $this->level){
                       eval('if(!isset('.$eval.')){'.$eval.'=array();}');
                    }else{
                        eval('$isset=isset('.$eval.');');
                        if(!$isset){
                         $eval_final = $eval.'= array(
                                        "IDSociete"     =>  $row["IDSociete"],
                                        "Nom"           =>  $row["Nom"],
                                        "DateAction"    =>  $row["DateAction"],
                                        "NbProduit"     =>  $row["NbProduit"],
                                        "NbPDF"         =>  $row["NbPDF"],
                                        "ListeZoneGeo"  =>  $row["ListeZoneGeo"],
                                        "StatutCom"     =>  $row["StatutCom"],
                                        "StatuTech"     =>  $row["StatuTech"],
                                        "User"          =>  $row["User"],
                                        "Actions"       => array()
                            );';
                            eval($eval_final);
                        }
                        eval('$pointeur = &'.$eval.';');

                    }
                }
                //Particular case for STATUTCOM modification types
                switch($row['TypeElementModifie']) {
                    case 'STATUTCOM':
                        $logCode = Permissions::getLabel($row['IDElementModifie']);
                    break;
                    default:
                        $logCode = $row['IDElementModifie'];
                    break;
                }

                //remplissage du tableau
                //$detailsArray = explode('@@', $row['Detail']);
                $finalDetailsArray = array(
                    'AJOUT' => array(),
                    'MODIFICATION' => array(),
                    'SUPPRESSION' => array(),
                    'IMPOSSIBLE' => array(),
                    'ANNULATION' => array(),
                    'URL' => array(),
                    'OFFLINE' => array(),
                    '?' => array(),
                    'SERVICE_IMPOSSIBLE' => array(),
                    'CONTACT_PRESSE' => array(),
                    'MAIL' => array()
                );
                $detail = trim(preg_replace("/\[[0-9]{10}\]/", "", $row['Detail']));
                if(!isset($pointeur['Actions'][$row['TypeElementModifie']])){
                    if (FALSE === empty($detail)) {
                        if('PHOTO_PROD' == $row['TypeElementModifie'] && ('AJOUT' == $row['TypeModif'] || 'SUPPRESSION' == $row['TypeModif'])) {
                            $finalDetailsArray[$row['TypeModif']][] = $row['Heure'].'- <i>['.$logCode.']</i> '.$row['NbImagesModified'] . ' ' . $detail;
                        } else {
                            $finalDetailsArray[$row['TypeModif']][] = $row['Heure'].'- <i>['.$logCode.']</i> '.$detail;
                        }
                    }

                    if('PHOTO_PROD' == $row['TypeElementModifie'] && ('AJOUT' == $row['TypeModif'] || 'SUPPRESSION' == $row['TypeModif'])) {
                        $intNbModif = (integer) $row['NbImagesModified'];
                    }
                    $pointeur['Actions'][$row['TypeElementModifie']]=array($row['TypeModif']=>$intNbModif, 'ALT'=>$finalDetailsArray);
                } else {
                    if ('PHOTO_PROD' == $row['TypeElementModifie']  && ('AJOUT' == $row['TypeModif'] || 'SUPPRESSION' == $row['TypeModif'])) {
                        $intNbModif = (integer) $row['NbImagesModified'];
                    }
                    if (FALSE === empty($detail)) {
                        if('PHOTO_PROD' == $row['TypeElementModifie'] && ('AJOUT' == $row['TypeModif'] || 'SUPPRESSION' == $row['TypeModif'])) {
                            $pointeur['Actions'][$row['TypeElementModifie']]['ALT'][$row['TypeModif']][] = $row['Heure'].'- <i>['.$logCode.']</i> '.$row['NbImagesModified'] . ' ' . $detail;
                        } else {
                            $pointeur['Actions'][$row['TypeElementModifie']]['ALT'][$row['TypeModif']][] = $row['Heure'].'- <i>['.$logCode.']</i> '.$detail;
                        }
                    }

                    $pointeur['Actions'][$row['TypeElementModifie']][$row['TypeModif']] += $intNbModif;
                }
                $pointeur['Heure'][$row['Heure']] = $row['Heure'];
                $this->totaux[$profil][$row['TypeElementModifie']][$row['TypeModif']] += $intNbModif;
            }
            // Apres la boucles des résultats on va chercher les contacts principaux en block
            if ($profil == 'CLIENT') {
                $this->contactsPrincipaux = getTechnicalContactInfo($this->contactsPrincipaux);
                foreach ($this->contactsPrincipaux as $ids => $contact) {
                    $this->contactsPrincipaux[$ids] = $contact['MrMme'].' ' . mb_strtoupper($contact['Nom'], PROJECT_CHARSET) . ' '. $this->_textCleaningHelper->ucFirst($contact['Prenom']);
                }
            }
            return $results_bis;
        }else{
          return false;
        }
    }

    /*
     * Création de la barre de recherche qui suit le scroll, en fonction du nombre de clef et de leur ordre
     */
    function generateHeader($array, $levelMax, $profil, $level=1){

        $style=($level==1?' style="position:absolute;"':'');
        $class=($level==1?' class="tbl"':' class="tbl_noborder"');
        $html = '<table'.$class.' '.$style.' border="0" cellpadding="0" cellspacing="0">';
        $i=0;
        foreach($array as $cle => $valeur){
            if($i==0){
                $style='';
                if($this->keysArray[$level-1]=='soc'){
                    $w=130;
                }elseif($this->keysArray[$level-1]=='date'){
                    $w=100;
                }elseif($this->keysArray[$level-1]=='statuc'){
                    $style='display: none;';
                }else{
                    $w=120;
                }

                $html.='<tr><td width="'.$w.'" style="background-color:#DFDFDF;'.$style.'">'.$this->key_title[$this->keysArray[$level-1]].'</td>';
                if($level<$levelMax){
                    $html.='<td style="border-bottom:none;background-color:#DFDFDF;text-align:left;">'.$this->generateHeader($valeur, $levelMax, $profil, $level+1).'</td>';
                }else{
                    $html.= $this->lastLevel($valeur, $profil, true);
                }
                $html.='</tr>';
            }
            $i++;
        }
        $html.='</table>';
        return $html;
    }

    /*
     * Création de la barre des totaux
     */
    function generateTotal($array, $levelMax, $profil, $level=1){

        $class=($level==1?' class="tbl"':' class="tbl_noborder"');
        $html = '<table'.$class.' border="0" cellpadding="0" cellspacing="0">';
        $i=0;
        foreach($array as $cle => $valeur){
            if($i==0){
                $style='';
                if($this->keysArray[$level-1]=='soc'){
                    $w=130;
                }elseif($this->keysArray[$level-1]=='date'){
                    $w=100;
                }elseif($this->keysArray[$level-1]=='statuc'){
                    $style='display: none;';
                }else{
                    $w=120;
                }

                $html.='<tr><td width="'.$w.'" style="background-color:#B6B6B6;'.$style.'">-</td>';
                if($level<$levelMax){
                    $html.='<td style="border-bottom:none;background-color:#B6B6B6;text-align:left;">'.$this->generateTotal($valeur, $levelMax, $profil, $level+1).'</td>';
                }else{
                    $html.= $this->lastLevelTotal($profil);
                }
                $html.='</tr>';
            }
            $i++;
        }
        $html.='</table>';
        return $html;
    }

    /*
     * Fonction récursive de création du tableau HTML final, boucle sur elle meme jusqu'au niveau $levelMax
     */
    function generateSubTable($array, $levelMax, $profil, $level=1, $bg=false){
        global $SITE_ID, $SITE_NAME, $__GLOB__;

        $__GLOB__->NoteDebug->Comment("generateSubTable(\$array, $levelMax, $profil, $level, $bg)");
        $__GLOB__->NoteDebug->Comment("\$array = ".var_export($array,true));

        $class=($level == 1 ? ' class="tbl"' : ' class="tbl_noborder"');
        $id = ($level==1?' id="table_'.$profil.'"':'');

        $userLogguedIn= $_COOKIE['VE_USER'];
        if( empty( $userLogguedIn ) && !empty( $user ) ) $userLogguedIn= $user;

        // Par défaut on pointe vers droit=ON
        if( empty( $userLogguedIn ) ) $ficheSocieteDroit= 'on';
        else {
            // On instancie un UserVE pour avoir le profil de l'utilisateur en cours afin de le redirriger vers la bonne fiche société
            include_once("/home/dirind/www/".$SITE_NAME."/restricted/UserVE.class.php");
            $userVe= new UserVE();
            $userVe->Init( $userLogguedIn );
            $ficheSocieteDroit= $userVe->GetProfil();
            if( empty( $ficheSocieteDroit ) ) $ficheSocieteDroit= 'on';
        }


        $html = '<table'.$class.' '.$id.' border="0" cellpadding="0" cellspacing="0">';
            $i=0;
            foreach($array as $cle => $valeur){
                $i++;
                $height=($level==$levelMax?' style="height:40px;"':'');
                if($bg===false){
                    $bg2=(($i%2)?'#E7E7E7':'#F5F5F5');
                }else{
                  $bg2=$bg;
                }
                $transformCle = $cle;
                $w=120;
                $title = 'title="'.$cle.'"';
                if($this->keysArray[$level-1]=='user'){

                    if(empty($cle)){
                        $transformCle = '&nbsp;&nbsp;&nbsp;-&nbsp;&nbsp;&nbsp;';
                    }elseif($profil=='CLIENT'){
                        $transformCle = $this->contactsPrincipaux[$cle];
                    }
                    $resumeColor = ($profil=='CLIENT'?'#D2E6FF':'D5FFCA');
                }elseif($this->keysArray[$level-1]=='soc'){
                    $passmagique=makeW2aiSoc($this->societe[$cle]['PWD']);


                    $lien_fiche_soc="https://".make_url_site($this->Langue,'admin')."/restricted/FicheSociete.php?s=".$cle."&amp;w=".$passmagique."&amp;droit=".$ficheSocieteDroit;

                    $transformCle = '<a name="soc_'.$cle.'" href="'.$lien_fiche_soc.'" target="_blank"><img border="0" src="https://'.make_url_site('En', 'img').'/images_'.$SITE_ID.'/logo-pp/L'.$cle.'.gif" alt="'.$cle.'" title="'.$cle.' - '.$this->societe[$cle]['Nom'].' - '.$this->societe[$cle]['IVPN'].'" /></a>';
                    $w=130;
                    $title = '';

                }elseif($this->keysArray[$level-1]=='date'){
                    $w=100;
                    $transformCle = preg_replace('/([0-9]{4})-([0-9]{2})-([0-9]{2})/', '$3/$2/$1', $transformCle);
                }elseif($this->keysArray[$level-1]=='statuc'){
                    $resumeColor = Permissions::getColor($transformCle).'; color: #FFFFFF; font-weight: bold; display: none;';
                    $transformCle = Permissions::getLabel($transformCle);
                }
                if(isset($resumeColor)){
                    $color = $resumeColor;
                }else{
                    $color = $bg2;
                }
                $html.="<tr".$height."><td width=\"".$w."\" style=\"background-color:".$color.";\" ".$title." >".$transformCle."</td>";

                if($level<$levelMax){
                    $html.="<td style=\"border-bottom:none;text-align:left;\">\n".$this->generateSubTable($valeur, $levelMax, $profil, $level+1, $bg2)."</td>\n";
                }else{
                  $html.= $this->lastLevel($valeur, $profil);
                }
                $html.="</tr>\n";
            }
        $html.="</table>\n";
        return $html;
    }

    /*
     * Fonction appelée quand $this->generateSubTable() a atteint le niveauMax
     * Génère la fin de la table
     */
    function lastLevel($array, $profil, $header=false){
        $resumeColor = ($profil=='CLIENT'?'#D2E6FF':'D5FFCA');
        $html = "";
        if($header){
            if($this->id_temps) {
                $html.='<td class="tbl_nbs" style="background-color:#D0D0D0;">Temps</td>';
            }
            $html.='
            <td class="tbl_champ" style="background-color:#D0D0D0;width:280px;">Résumé</td>';
            if($this->isToDisplay('statuc')) {
                $html .= '
            <td style="width:130px;background-color:#D0D0D0;"><strong>Statut</strong></td>
            <td class="tbl_nbs" style="background-color:#DFDFDF;">Modif<br/>Statut Com</td>';
            }
            $html .= '
            <td class="tbl_nbs" style="background-color:#DFDFDF;">ListeZoneGeo</td>
            <td class="tbl_champ" style="background-color:#D0D0D0;">Nb<br />Prod</td>
            <td class="tbl_champ" style="background-color:#D0D0D0;">Nb<br />PDF</td>
            <td class="tbl_champ" style="background-color:#D0D0D0;">Nb<br />Press</td>
            <td class="tbl_nbs" style="background-color:#DFDFDF;width:280px;">Validation</td>
            <td class="tbl_nbs" style="background-color:#DFDFDF;">Logo</td>
            <td class="tbl_nbs" style="background-color:#DFDFDF;">Déf<br />produit</td>
            <td class="tbl_nbs" style="background-color:#DFDFDF;">Ref produit</td>
            <td class="tbl_nbs" style="background-color:#DFDFDF;">Model<br/>Marque</td>
            <td class="tbl_nbs" style="background-color:#DFDFDF;">Photos<br />produit</td>
            <td class="tbl_nbs" style="background-color:#DFDFDF;">IDP<br />txt</td>
            <td class="tbl_nbs" style="background-color:#DFDFDF;">IDP<br />lien</td>
            <td class="tbl_nbs" style="background-color:#DFDFDF;">Vidéo</td>
            <td class="tbl_nbs" style="background-color:#DFDFDF;">PDF</td>

            <td class="tbl_nbs" style="background-color:#DFDFDF;">Salons</td>
            <td class="tbl_nbs" style="background-color:#DFDFDF;">Création<br/>Salons</td>
            <td class="tbl_nbs" style="background-color:#DFDFDF;">Spécialisation produit</td>

            <td class="tbl_nbs" style="background-color:#DFDFDF;">Stats</td>
            <td class="tbl_nbs" style="background-color:#DFDFDF;">Service impossible</td>
            ';
        }else{
            $this->nbDetails[$profil]++;
            if($this->id_temps) {
                $html.='<td class="tbl_nbs" style="text-align:left;background-color:'.$resumeColor.';">'.$this->makeTemps($array['Heure']).'</td>';
            }
            $html.='
            <td class="tbl_champ" style="width:280px;text-align:left;background-color:'.$resumeColor.'">'.$this->makeResume($array['Actions']).'</td>';
            if($this->isToDisplay('statuc')){
                $html .= '
                <td style="width:130px;background-color:'.Permissions::getColor($array['StatutCom']).';color:white;"><strong>'.Permissions::getLabel($array['StatutCom']).'</strong></td>
                <td class="tbl_nbs" style="background-color:'.$resumeColor.'" '.$this->objSimuleTitle->getMouseFunctions($this->getAlts($array['Actions']['STATUTCOM'])).' >'.$this->getActions($array['Actions']['STATUTCOM'], 'STATUTCOM').'</td>';
            }
            $html .= '
            <td class="tbl_nbs" style="background-color:'.$resumeColor.'" '.$this->objSimuleTitle->getMouseFunctions($this->getAlts($array['Actions']['LISTE_ZONE_GEO'])).' >'.$this->getActions($array['Actions']['LISTE_ZONE_GEO'], 'LISTE_ZONE_GEO').'</td>
            <td class="tbl_champ" style="background-color:'.$resumeColor.'">'.$array['NbProduit'].'</td>
            <td class="tbl_champ" style="background-color:'.$resumeColor.'">'.$array['NbPDF'].'</td>
            <td class="tbl_champ" style="background-color:'.$resumeColor.'">&nbsp;</td>
            <td class="tbl_nbs" style="background-color:'.$resumeColor.';width:280px;" '.$this->objSimuleTitle->getMouseFunctions($this->getAlts($array['Actions']['ACTION_CO'], false, 'ACTION_CO')).' >'.$this->getActions($array['Actions']['ACTION_CO'], 'ACTION_CO').'</td>
            <td class="tbl_nbs" style="background-color:'.$resumeColor.'" '.$this->objSimuleTitle->getMouseFunctions($this->getAlts($array['Actions']['LOGO_SOC'])).' >'.$this->getActions($array['Actions']['LOGO_SOC'], 'LOGO_SOC').'</td>
            <td class="tbl_nbs" style="background-color:'.$resumeColor.'" '.$this->objSimuleTitle->getMouseFunctions($this->getAlts($array['Actions']['DEF_PROD'])).' >'.$this->getActions($array['Actions']['DEF_PROD'], 'DEF_PROD').'</td>
            <td class="tbl_nbs" style="background-color:'.$resumeColor.'" '.$this->objSimuleTitle->getMouseFunctions($this->getAlts($array['Actions']['REF_PRODUCT'])).' >'.$this->getActions($array['Actions']['REF_PRODUCT'], 'REF_PRODUCT').'</td>
            <td class="tbl_nbs" style="background-color:'.$resumeColor.'" '.$this->objSimuleTitle->getMouseFunctions($this->getAlts($array['Actions']['SPEC_PROD'])).' >'.$this->getActions($array['Actions']['SPEC_PROD'], 'SPEC_PROD').'</td>
            <td class="tbl_nbs" style="background-color:'.$resumeColor.'" '.$this->objSimuleTitle->getMouseFunctions($this->getAlts($array['Actions']['PHOTO_PROD'])).' >'.$this->getActions($array['Actions']['PHOTO_PROD'], 'PHOTO_PROD').'</td>
            <td class="tbl_nbs" style="background-color:'.$resumeColor.'" '.$this->objSimuleTitle->getMouseFunctions($this->getAlts($array['Actions']['IDP_TEXT'])).' >'.$this->getActions($array['Actions']['IDP_TEXT'], 'IDP_TEXT').'</td>
            <td class="tbl_nbs" style="background-color:'.$resumeColor.'" '.$this->objSimuleTitle->getMouseFunctions($this->getAlts($array['Actions']['IDP_LIEN'])).' >'.$this->getActions($array['Actions']['IDP_LIEN'], 'IDP_LIEN').'</td>
            <td class="tbl_nbs" style="background-color:'.$resumeColor.'" '.$this->objSimuleTitle->getMouseFunctions($this->getAlts($array['Actions']['VIDEO_PROD'])).' >'.$this->getActions($array['Actions']['VIDEO_PROD'], 'VIDEO_PROD').'</td>
            <td class="tbl_nbs" style="background-color:'.$resumeColor.'" '.$this->objSimuleTitle->getMouseFunctions($this->getAlts($array['Actions']['PDF'])).' >'.$this->getActions($array['Actions']['PDF'], 'PDF').'</td>

            <td class="tbl_nbs" style="background-color:'.$resumeColor.'" '.$this->objSimuleTitle->getMouseFunctions($this->getAlts($array['Actions']['SALON'])).' >'.$this->getActions($array['Actions']['SALON'], 'SALON').'</td>
            <td class="tbl_nbs" style="background-color:'.$resumeColor.'" '.$this->objSimuleTitle->getMouseFunctions($this->getAlts($array['Actions']['SALON_CREA'])).' >'.$this->getActions($array['Actions']['SALON_CREA'], 'SALON_CREA').'</td>
            <td class="tbl_nbs" style="background-color:'.$resumeColor.'" '.$this->objSimuleTitle->getMouseFunctions($this->getAlts($array['Actions']['BTN_SALON'])).' >'.$this->getActions($array['Actions']['BTN_SALON'], 'BTN_SALON').'</td>

            <td class="tbl_nbs" style="background-color:'.$resumeColor.'" '.$this->objSimuleTitle->getMouseFunctions($this->getAlts($array['Actions']['STATS'])).' >'.$this->getActions($array['Actions']['STATS'], 'STATS').'</td>
            <td class="tbl_nbs" style="background-color:'.$resumeColor.'" '.$this->objSimuleTitle->getMouseFunctions($this->getAlts($array['Actions']['SERVICE_IMPOSSIBLE'])).' >'.$this->getActions($array['Actions']['SERVICE_IMPOSSIBLE'], 'SERVICE_IMPOSSIBLE').'</td>
            ';
        }
      return $html;
    }

    function makeTemps($data) {
        $heure 		= array_values($data);
        $first_log 	= $heure[count($heure)-1];
        $last_log 	= $heure[0];
        $max_diff	= 0;
        foreach($heure as $i=>$h) {
            $max_diff_insec = strtotime($heure[$i-1])-strtotime($h);
            if($max_diff < $max_diff_insec) {
                $max_diff	= $max_diff_insec;
            }
        }
        $diff_inhrs 	= floor($max_diff/(60*60));
        $diff_inmin 	= Date("i",$max_diff-(60*60*$diff_inhrs));

        $est_time_insec = strtotime($last_log)-strtotime($first_log)-$max_diff;
        $est_time_inhrs	= floor($est_time_insec/(60*60));
        $est_time_inmin	= Date("i",$est_time_insec-(60*60*$est_time_inhrs));

        $this->sumOfEstimateTime = $this->sumOfEstimateTime+$est_time_insec;
        $this->sumOfDiffTime = $this->sumOfDiffTime+$max_diff;

        $html = "
        <strong>Début:</strong> ".$first_log."<br />
        <strong>Fin:</strong> ".$last_log."<br />
        <strong>Ecart max.:</strong> ".$diff_inhrs.":".$diff_inmin."<br />
        <strong>Durée estimée:</strong> ".$est_time_inhrs.":".$est_time_inmin."<br />";
        return $html;
    }

    function makeResume($data) {
        $return = array(
            'AJOUT'=>array(),
            'MODIFICATION'=>array(),
            'SUPPRESSION'=>array(),
            'IMPOSSIBLE'=>array(),
            'ANNULATION'=>array(),
            'URL'=>array(),
            'OFFLINE'=>array(),
            '???'=>array(),
            'SERVICE_IMPOSSIBLE'=>array(),
            'CONTACT_PRESSE'=>array(),
            'MAIL'=>array()
        );

        $html = array();
        foreach ($data as $element => $array) {
            if(isset($array['AJOUT']))							        $return['AJOUT'][$element] = $array['AJOUT'];
            if(isset($array['MODIFICATION']))					        $return['MODIFICATION'][$element] = $array['MODIFICATION'];
            if(isset($array['SUPPRESSION']))					        $return['SUPPRESSION'][$element] = $array['SUPPRESSION'];
            if(isset($array['IMPOSSIBLE']))						        $return['IMPOSSIBLE'][$element] = $array['IMPOSSIBLE'];
            if(isset($array['ANNULATION']))     				        $return['ANNULATION'][$element] = $array['ANNULATION'];
            if(isset($array['URL']))							        $return['URL'][$element] = $array['URL'];
            if(isset($array['OFFLINE']))	    				        $return['OFFLINE'][$element] = $array['OFFLINE'];
            if(isset($array['CONTACT_PRESSE']))							$return['CONTACT_PRESSE'][$element] = $array['CONTACT_PRESSE'];
            if(isset($array['MAIL']))                                   $return['MAIL'][$element] = $array['MAIL'];
            if(TRUE === isset($array['?']) && 'SERVICE_IMPOSSIBLE' != $element){
                $return['???'][$element]=$array['?'];
            }
            if('SERVICE_IMPOSSIBLE' == $element){
                $return['SERVICE_IMPOSSIBLE']= array();
            }
        }

        foreach ($return as $typeModif => $summary){
            if (TRUE === is_array($summary) && count($summary) > 0) {
                $html[$typeModif] = array();
                foreach ($summary as $elem => $nb) {
                    if ($typeModif == 'IMPOSSIBLE'){
                        $html[$typeModif][] = $this->dico[$elem];
                    } else if (($typeModif=='AJOUT' or $typeModif=='SUPPRESSION' or $typeModif == 'ANNULATION') and $elem=='DEF_PROD'){	//Cas particulier de DEF_PROD a mettre en gras
                        $html[$typeModif][] = $nb.' <strong>'.$this->dico[$elem].'</strong>';
                    } else {
                        $html[$typeModif][] = $nb.' '.$this->dico[$elem];
                    }
                }
            }
        }
        // VLR 22/05/08 Ticket #2233
        // Cas particulier du Ajout: x Action co a modifier

        $actionco = '';
        $final = array();
        foreach ($html as $typeModif => $modifs) {
            if ($typeModif=='AJOUT' || $typeModif=='SUPPRESSION' || $typeModif == 'ANNULATION') {
                if ($typeModif=='AJOUT') $txt_modif = 'Validation(s)';
                else $txt_modif = 'Invalidation(s)';
                foreach ($modifs as $x => $modif) {
                    $pos = mb_strpos($modif, $this->dico['ACTION_CO'], 0, PROJECT_CHARSET);
                    if ($pos !== false) {
                        $actionco .= mb_substr($modif, 0, $pos, PROJECT_CHARSET) . ' <strong>' . $txt_modif . '</strong><br/>';
                        unset($modifs[$x]);
                        //Si il n'y a plus d'ajout
                        if (count($modifs) == 0) {
                            unset($html[$typeModif]);
                        }
                    }
                }
            }
            if(count($modifs)>0)	$final[] = '<strong>'.$this->dico[$typeModif].':</strong> '.implode(', ', $modifs);
        }

        return $actionco.implode('<br />', $final);


    }

    function getSumOfEstimateTime() {
        $est_time_insec = $this->sumOfEstimateTime;
        $est_time_inhrs	= floor($est_time_insec/(60*60));
        $est_time_inmin	= Date("i",$est_time_insec-(60*60*$est_time_inhrs));

        $diff_time_inhrs	= floor($this->sumOfDiffTime/(60*60));
        $diff_time_inmin	= Date("i",$this->sumOfDiffTime-(60*60*$diff_time_inhrs));


        $html = '';
        $html.='<strong>Durée estimée:</strong> '.$est_time_inhrs.":".$est_time_inmin;
        $html.='<br/><strong>Ecart Max.:</strong> '.$diff_time_inhrs.":".$diff_time_inmin;
        $html.='<br/><br/><br/><br/><br/><br/><br/><br/><br/><br/><br/>';
        $html.= '<hr/>';
        $html.= '<strong>'.$est_time_inhrs.":".$est_time_inmin.'&nbsp;</strong>';
        return $html;
    }

    function getTotal($data1, $type_modif1, $data2 = false, $type_modif2 = false){

        $html = '';
        if(isset($data1['AJOUT'])){
            $html.= '<strong>Ajout: </strong>'.$data1['AJOUT'].' '.$this->dico[$type_modif1].'<br/>';
        }
        else	$html.='<br/>';
        if(isset($data2['AJOUT'])){
            $html.= '<strong>Ajout: </strong>'.$data2['AJOUT'].' '.$this->dico[$type_modif2].'<br/>';
        }
        else	$html.='<br/>';

        if(isset($data1['MODIFICATION'])){
            $html.= '<strong>Modif: </strong>'.$data1['MODIFICATION'].' '.$this->dico[$type_modif1].'<br/>';
        }
        else	$html.='<br/>';
        if(isset($data2['MODIFICATION'])){
            $html.= '<strong>Modif: </strong>'.$data2['MODIFICATION'].' '.$this->dico[$type_modif2].'<br/>';
        }
        else	$html.='<br/>';

        if(isset($data1['SUPPRESSION'])){
            $html.= '<strong>Suppr: </strong>'.$data1['SUPPRESSION'].' '.$this->dico[$type_modif1].'<br/>';
        }
        else	$html.='<br/>';
        if(isset($data2['SUPPRESSION'])){
            $html.= '<strong>Suppr: </strong>'.$data2['SUPPRESSION'].' '.$this->dico[$type_modif2].'<br/>';
        }
        else	$html.='<br/>';

        if(isset($data1['IMPOSSIBLE'])){
            $html.= '<strong>Imposs: </strong>'.$data1['IMPOSSIBLE'].' '.$this->dico[$type_modif1].'<br/>';
        }
        else	$html.='<br/>';
        if(isset($data2['IMPOSSIBLE'])){
            $html.= '<strong>Imposs: </strong>'.$data2['IMPOSSIBLE'].' '.$this->dico[$type_modif2].'<br/>';
        }
        else	$html.='<br/>';

        if(isset($data1['URL'])){
            $html.= '<strong>Url: </strong>'.$data1['URL'].' '.$this->dico[$type_modif1].'<br/>';
        }
        else	$html.='<br/>';
        if(isset($data2['URL'])){
            $html.= '<strong>Url: </strong>'.$data2['URL'].' '.$this->dico[$type_modif2].'<br/>';
        }
        else	$html.='<br/>';

        if(isset($data1['OFFLINE'])){
            $html.= '<strong>Url: </strong>'.$data1['OFFLINE'].' '.$this->dico[$type_modif1].'<br/>';
        }
        else	$html.='<br/>';
        if(isset($data2['OFFLINE'])){
            $html.= '<strong>Url: </strong>'.$data2['OFFLINE'].' '.$this->dico[$type_modif2].'<br/>';
        }
        else	$html.='<br/>';

        if(TRUE === isset($data1['?']) && 'SERVICE_IMPOSSIBLE' != $type_modif1){
            $html.= '<strong>???: </strong>'.$data1['?'].' '.$this->dico[$type_modif1].'<br/>';
        }
        else {
            $html.='<br/>';
        }

        if(TRUE === isset($data2['?']) && 'SERVICE_IMPOSSIBLE' != $type_modif2){
            $html.= '<strong>???: </strong>'.$data2['?'].' '.$this->dico[$type_modif2].'<br/>';
        }
        else	$html.='<br/>';

        // Service impossible
        if(TRUE === isset($data1['?']) && 'SERVICE_IMPOSSIBLE' == $type_modif1){
            $html.= '';
        }
        else {
            $html.='<br/>';
        }

        if(TRUE === isset($data2['SERVICE_IMPOSSIBLE']) && 'SERVICE_IMPOSSIBLE' == $type_modif2){
            $html.= '';
        }
        else {
            $html.='<br/>';
        }
        // CONTACT_PRESSE
        if(TRUE === isset($data1['?']) && 'CONTACT_PRESSE' == $type_modif1){
            $html.= '';
        }
        else {
            $html.='<br/>';
        }

        if(TRUE === isset($data2['CONTACT_PRESSE']) && 'CONTACT_PRESSE' == $type_modif2){
            $html.= '';
        }
        else {
            $html.='<br/>';
        }
        $html.= '<hr/>';
        if(is_array($data1) || is_array($data2)){
            $sum1= is_array($data1)?array_sum($data1):0;
            $sum2= is_array($data2)?array_sum($data2):0;
            $html.= '<strong>'.( $sum1 + $sum2 ).'&nbsp;</strong>';
        }
        else{
            $html.= '<strong>0&nbsp;</strong>';
        }

        return $html;
    }

    /*
     * Fonction appelée quand $this->generateTotaux() a atteint le niveauMax
     * Génère le total de fin
     */
    function lastLevelTotal($profil){
        $profil = mb_strtoupper($profil, PROJECT_CHARSET);
        $html = "";
        if($this->id_temps) {
            $html.='<td class="tbl_nbs" style="background-color:#B6B6B6;text-align:right;">'.$this->getSumOfEstimateTime().'</td>';
        }
        $html.='
        <td class="tbl_champ" style="background-color:#B6B6B6;width:280px;">-</td>';
        if($this->isToDisplay('statuc')){
            $html .= '
        <td style="width:130px;background-color:#B6B6B6;"><strong>-</strong></td>
        <td class="tbl_nbs" style="background-color:#B6B6B6;text-align:right;">'.$this->getTotal($this->totaux[$profil]['STATUTCOM'], 'STATUTCOM').'</td>';
        }
        $html .= '
        <td class="tbl_nbs" style="background-color:#B6B6B6;text-align:right;">'.$this->getTotal($this->totaux[$profil]['LISTE_ZONE_GEO'], 'LISTE_ZONE_GEO').'</td>
        <td class="tbl_champ" style="background-color:#B6B6B6;">-</td>
        <td class="tbl_champ" style="background-color:#B6B6B6;">-</td>
        <td class="tbl_champ" style="background-color:#B6B6B6;">-</td>
        <td class="tbl_nbs" style="background-color:#B6B6B6;text-align:right;width:280px;">'.$this->getTotal($this->totaux[$profil]['ACTION_CO'], 'ACTION_CO').'</td>
        <td class="tbl_nbs" style="background-color:#B6B6B6;text-align:right;">'.$this->getTotal($this->totaux[$profil]['LOGO_SOC'], 'LOGO_SOC').'</td>
        <td class="tbl_nbs" style="background-color:#B6B6B6;text-align:right;">'.$this->getTotal($this->totaux[$profil]['DEF_PROD'], 'DEF_PROD').'</td>
        <td class="tbl_nbs" style="background-color:#B6B6B6;text-align:right;">'.$this->getTotal($this->totaux[$profil]['REF_PRODUCT'], 'REF_PRODUCT').'</td>
        <td class="tbl_nbs" style="background-color:#B6B6B6;text-align:right;">'.$this->getTotal($this->totaux[$profil]['SPEC_PROD'], 'SPEC_PROD').'</td>
        <td class="tbl_nbs" style="background-color:#B6B6B6;text-align:right;">'.$this->getTotal($this->totaux[$profil]['PHOTO_PROD'], 'PHOTO_PROD').'</td>
        <td class="tbl_nbs" style="background-color:#B6B6B6;text-align:right;">'.$this->getTotal($this->totaux[$profil]['IDP_TEXT'], 'IDP_TEXT').'</td>
        <td class="tbl_nbs" style="background-color:#B6B6B6;text-align:right;">'.$this->getTotal($this->totaux[$profil]['IDP_LIEN'], 'IDP_LIEN').'</td>
        <td class="tbl_nbs" style="background-color:#B6B6B6;text-align:right;">'.$this->getTotal($this->totaux[$profil]['VIDEO_PROD'], 'VIDEO_PROD').'</td>
        <td class="tbl_nbs" style="background-color:#B6B6B6;text-align:right;">'.$this->getTotal($this->totaux[$profil]['PDF'], 'PDF').'</td>

        <td class="tbl_nbs" style="background-color:#B6B6B6;text-align:right;">'.$this->getTotal($this->totaux[$profil]['SALON'], 'SALON').'</td>
        <td class="tbl_nbs" style="background-color:#B6B6B6;text-align:right;">'.$this->getTotal($this->totaux[$profil]['SALON_CREA'], 'SALON_CREA').'</td>
        <td class="tbl_nbs" style="background-color:#B6B6B6;text-align:right;">'.$this->getTotal($this->totaux[$profil]['BTN_SALON'], 'BTN_SALON').'</td>

        <td class="tbl_nbs" style="background-color:#B6B6B6;text-align:right;">'.$this->getTotal($this->totaux[$profil]['STATS'], 'STATS').'</td>
        <td class="tbl_nbs" style="background-color:#B6B6B6;text-align:right;">'.$this->getTotal($this->totaux[$profil]['SERVICE_IMPOSSIBLE'], 'SERVICE_IMPOSSIBLE').'</td>
        ';
      return $html;
    }

    /*
     * fonction d'appel pour construire le résultat par profil
     * @param	String	$profil	-INTERNE -CLIENT -STATS
     */
    function createTabResult($profil,$helpzone1=null,$helpzone2=null,$helpzone3=null,$helpzone4=null){
        global $SITE_ID, $CONTEXT, $__GLOB__;

        $__GLOB__->NoteDebug->Comment("createTabResult($profil)");

        $html='';
        if($profil=='STATS'){
            $html = $this->generateStatsTable($helpzone1,$helpzone2,$helpzone3,$helpzone4);
        }else{
            if($data = $this->getModificationData($profil)){
                $__GLOB__->NoteDebug->Comment("\$data = ".var_export($data,true));

                if(!$this->barreModifCreated){
                    $html .= '
                        <div id="head">
                            Aller à :
                            <a class="ancre" href="#TOP">Filtre / Recherche</a> -';
                    if(isset($this->filtre['client']))	$html.='<a class="ancre" href="#CLIENT">Modification Client</a> -';
                    if(isset($this->filtre['interne']))	$html.='<a class="ancre" href="#INTERNE">Modification Interne</a> -';
                    if(isset($this->filtre['stats']))	$html.='<a class="ancre" href="#STATS">Visualisation des Stats</a>';
                    if($CONTEXT=='DEV')	$html.='<a class="ancre" id="debug" >Debug</a>';

                    $html.=		'<br />'.$this->generateHeader($data, $this->level, $profil).'<br /><br />
                        </div>
                        <br />
                        <br />
                        <br />
                        <script type="text/javascript">
                            Event.observe(window, "scroll", scrollPage, this);
                            Event.observe(window, "resize", scrollPage, this);
                        </script>';
                    $this->barreModifCreated = true;
                }
                $color = ($profil=='CLIENT'?'#395DEF':'319663');
                $html .= '
                <br />
                <br />
                <br />
                <a name="' . mb_strtoupper($profil, PROJECT_CHARSET) . '"></a>
                <br />
                <br />
                <h1 style="color:'.$color.';" class="' . mb_strtoupper($profil, PROJECT_CHARSET) . '">Modifications ' . mb_strtolower($profil, PROJECT_CHARSET) . '</h1>
                ';

                $subTable = $this->generateSubTable($data, $this->level, $profil);
                $total = $this->generateTotal($data, $this->level, $profil);
                $nbResults = '<h2>'.$this->nbDetails[$profil].' Lignes de résultats</h2>';

                $html = $html.$nbResults.$subTable.$total;
            }
        }
        return $html;
    }

    /*
     * Récupération des données des STATS de la base
     */
    function getStatsData(){


        $where = array();
        if($this->fromSQL==$this->toSQL){
            $where[] = "L.DateVisite='".$this->fromSQL."'";
        }else{
            $where[] = "L.DateVisite>'".$this->fromSQL."'";
            $where[] = "L.DateVisite<='".$this->toSQL."'";
        }

        if($this->id_societes and $this->id_societes!='---'){
            $idsArray = explode('-',$this->id_societes);
            $where[] = "IDSociete IN ('".implode("','",$idsArray)."')";
        }
        if($this->asso_com and $this->asso_com!='---'){
            if($this->asso_com=='na') 	$where[] = "LOWER(S.AssoCom) = ''";
            else            			$where[] = "LOWER(S.AssoCom) = '" . mb_strtolower($this->asso_com, PROJECT_CHARSET) . "'";
        }
        if($this->asso_tech and $this->asso_tech!='---'){
            if($this->asso_tech=='na') 	$where[] = "LOWER(S.AssoTech) = ''";
            else            			$where[] = "LOWER(S.AssoTech) = '" . mb_strtolower($this->asso_tech, PROJECT_CHARSET) . "'";
        }
        if($this->statutcom and $this->statutcom!='---'){
            $where[] = "S.StatutCom IN ('".implode("', '", $this->correspondanceStatutCom[$this->statutcom])."')";
        }

        if($this->statuttech and $this->statuttech!='---'){
            if($this->statuttech=='null'){
                $where[] = 'A.StatuTech is null';
            }
            else{
                $where[] = "LOWER(A.StatuTech) = '" . mb_strtolower($this->statuttech, PROJECT_CHARSET) . "'";
            }
        }

        $where_string = 'WHERE '.implode(' AND ', $where);

        global $SITE_ID;
        switch($SITE_ID){
            case 'di':
                $baseAccess = 'DirectIndustry';
            break;
            case 'ne':
                $baseAccess = 'NauticExpo';
            break;
            case 'me':
                $baseAccess = 'MedicalExpo';
            break;
            case 'ae':
                $baseAccess = 'ArchiExpo';
            break;
            case 'ag':
                $baseAccess = 'agriexpo';
            break;
            case 'ar':
                $baseAccess = 'aeroexpo';
            break;
        }

        $sql = "
            SELECT
                L.DateVisite,
                S.Nom,
                S.PWD,
                S.StatutCom,
                A.StatuTech,
                IDSociete,
                Type,
                COUNT(UrlStats) AS Nb,
                GROUP_CONCAT(UrlStats) AS Details
            FROM
                LogVisualisationStat L
                LEFT OUTER JOIN Societe S ON S.ID = L.IDSociete
                LEFT OUTER JOIN " . Application::getContextBean()->getPrefixDatabaseData() . ".Annonceurs A ON A.RefFiche = L.IDSociete
            $where_string
            GROUP BY
                IDSociete,
                L.DateVisite,
                Type
            ORDER BY L.DateVisite DESC ";

        echo '<!-- '.$sql.' -->';
        //echo $this->toggle('SQL STATS', $sql);

        global $__GLOB__;
        $__GLOB__->NoteDebug->Comment($sql);

        $res = mysql_load_balanced_query($sql);
        return $res;
    }

    /*
     * Création de la table HTML de résultats des STATS
     */
    function generateStatsTable ($helpzone1=null,$helpzone2=null,$helpzone3=null,$helpzone4=null) {
      global $SITE_ID, $SITE_NAME;
      $res = $this->getStatsData();
      $html = '';
        if($res and mysql_num_rows($res)>0){
            $results = array();
            while($row = mysql_fetch_assoc($res)){
                $this->societe[$row["IDSociete"]]=array("Nom"=>$row["Nom"], "PWD"=>$row["PWD"], "IVPN"=>$row['SocPrioritaire'], "StatutCom"=>$row['StatutCom']);
                if(!isset($results[$row['IDSociete']][$row['DateVisite']])){
                  $results[$row['IDSociete']][$row['DateVisite']]=array(	'CONSULTATION'=>array('NB'=>0, 'ALT'=>''),
                                                                            'CONSULTATION_DETAILS'=>array('NB'=>0, 'ALT'=>''),
                                                                            'CONSULTATION_PUB_BAN'=>array('NB'=>0, 'ALT'=>''),
                                                                            'EXPORT_DEM'=>array('NB'=>0, 'ALT'=>''),
                                                                            'EXPORT_VIS'=>array('NB'=>0, 'ALT'=>''));
                }
                $results[$row['IDSociete']][$row['DateVisite']][$row['Type']]['NB']=$row['Nb'];
                $results[$row['IDSociete']][$row['DateVisite']][$row['Type']]['ALT']=$row['Details'];
                }


            $html = '
                <a name="STATS"></a>
                <h1 style="color:#395DEF;" class="STATS">Consultation des stats par le client</h1>
                <br/>
                <table id="headStats" class="tableStats" cellspacing="1" cellpadding="5">
                    <tr>
                        <th width="120">Societe</th>
                        <th width="120">StatutCom Actuel</th>
                        <!-- <th width="120">StatuTech Actuel</th> -->
                        <th width="120">Date</th>
                        <th width="120" >';
                        if (isset ($helpzone1)) $html .= '<div '.$helpzone1->InTheBalise().'style="position:relative;float:left;width:100%;"'.' >';
                        $html.= 'Consultation Récap Demandes';
                        if (isset($helpzone1)) $html .= '</div>';
                        $html .= '</th>';
                        // Visualisation détails
                        $html .= '<th width="120" >';
                        if (isset ($helpzone2)) $html .= '<div '.$helpzone2->InTheBalise().'style="position:relative;float:left;width:100%;"'.' >';
                        $html.= 'Consultation Détails';
                        if (isset($helpzone2)) $html .= '</div>';
                        $html .= '</th>';
                        // Les visualisations bannières
                        $html .= '<th width="120" >';
                        if (isset ($helpzone5)) $html .= '<div '.$helpzone5->InTheBalise().'style="position:relative;float:left;width:100%;"'.' >';
                        $html.= 'Consultation Bannières';
                        if (isset($helpzone5)) $html .= '</div>';
                        $html .= '</th>';
                        // Exports XLS
                        $html .= '<th width="120" >';
                        if (isset ($helpzone3)) $html .= '<div '.$helpzone3->InTheBalise().'style="position:relative;float:left;width:100%;"'.' >';
                        $html.= 'Export Demande XLS';
                        if (isset($helpzone3)) $html .= '</div>';
                        $html .= '</th>';
                        // Exports visiteurs identifiés
                        $html .= '<th width="120" >';
                        if (isset ($helpzone4)) $html .= '<div '.$helpzone4->InTheBalise().'style="position:relative;float:left;width:100%;"'.' >';
                        $html.= 'Export Visiteurs Identifiés';
                        if (isset($helpzone4)) $html .= '</div>';
                        $html .= '</th>';
                    $html .= '</tr>
                </table>
                <table class="tableStats" cellspacing="1" cellpadding="5">
                    ';

            $userLogguedIn= $_COOKIE['VE_USER'];
            if( empty( $userLogguedIn ) && !empty( $user ) ) $userLogguedIn= $user;

            // Par défaut on pointe vers droit=ON
            if( empty( $userLogguedIn ) ) $ficheSocieteDroit= 'on';
            else {
                // On instancie un UserVE pour avoir le profil de l'utilisateur en cours afin de le redirriger vers la bonne fiche société
                include_once("/home/dirind/www/".$SITE_NAME."/restricted/UserVE.class.php");
                $userVe= new UserVE();
                $userVe->Init( $userLogguedIn );
                $ficheSocieteDroit= $userVe->GetProfil();
                if( empty( $ficheSocieteDroit ) ) $ficheSocieteDroit= 'on';
            }


            foreach($results as $IDSoc=>$dates){
                $passmagique=makeW2aiSoc($this->societe[$IDSoc]['PWD']);
                $statut=$this->societe[$IDSoc]['StatutCom'];
                $lien_fiche_soc="https://".make_url_site($this->Langue,'admin')."/restricted/FicheSociete.php?s=".$IDSoc."&amp;w=".$passmagique."&amp;droit=".$ficheSocieteDroit;
                $img = '<img onclick=\'document.location.href="' . $lien_fiche_soc . '"\' src="https://'.make_url_site('En', 'img').'/images_'.$SITE_ID.'/logo-pp/L'.$IDSoc.'.gif" alt="'.$IDSoc.'" title="'.$IDSoc.' - '.$this->societe[$IDSoc]['Nom'].' - '.$this->societe[$IDSoc]['IVPN'].'" />';
                $html.= '
                    <tr>
                        <td width="120" rowspan="'.count($dates).'">'.$img.'</td>
                        <td width="120" style="background-color:'.Permissions::getColor($statut).';color:white;" rowspan="'.count($dates).'">'.Permissions::getLabel($statut).'</td>
                        <!--<td width="120" rowspan="'.count($dates).'">'.$this->statutech.'</td>-->';
                $tr=false;
                foreach($dates as $date=>$visites){
                    $date = preg_replace('/([0-9]{4})-([0-9]{2})-([0-9]{2})/', '$3/$2/$1', $date);
                    if($tr)    $html.='<tr>';
                    $html.='<td  width="120">'.$date.'</td>';
                    $html.='<td  width="120" '.$this->objSimuleTitle->getMouseFunctions($this->getAltsStats($visites['CONSULTATION']['ALT'])).'>'.$visites['CONSULTATION']['NB'].'</td>';
                    $html.='<td  width="120" '.$this->objSimuleTitle->getMouseFunctions($this->getAltsStats($visites['CONSULTATION_DETAILS']['ALT'])).'>'.$visites['CONSULTATION_DETAILS']['NB'].'</td>';
                    $html.='<td  width="120" '.$this->objSimuleTitle->getMouseFunctions($this->getAltsStats($visites['CONSULTATION_PUB_BAN']['ALT'])).'>'.$visites['CONSULTATION_PUB_BAN']['NB'].'</td>';
                    $html.='<td  width="120" '.$this->objSimuleTitle->getMouseFunctions($this->getAltsStats($visites['EXPORT_DEM']['ALT'])).'>'.$visites['EXPORT_DEM']['NB'].'</td>';
                    $html.='<td  width="120" '.$this->objSimuleTitle->getMouseFunctions($this->getAltsStats($visites['EXPORT_VIS']['ALT'])).'>'.$visites['EXPORT_VIS']['NB'].'</td>';
                    $html.='</tr>';
                    $tr=true;
                }

            }
            $html.='</table>';
        }

        return $html;
    }

    /*
     * Retourne les commentaires a afficher au survol de la souris
     * pour les stats
     */
    function getAltsStats($alts){
        $txt = '';
        if(!empty($alts)){
            $urls = explode(',',$alts);
            foreach($urls as $n=>$url){
                $url = explode('?', $url);
                $txt .= '<strong>'.$url[0].'</strong><hr/>';
                $params = explode('&', $url[1]);
                $txt.='<table>';
                foreach($params as $param){
                    $param = explode('=', $param);
                    $txt .= '<tr><td style=\'text-align:right;font-weight:bolder;\'>'.$param[0].' : </td><td>'.$param[1].'</td></tr>';
                }
                $txt .= '</table><br/>';
            }
        }
        return $txt;
    }

    /*
     * Retourne les commentaires a afficher au survol de la souris
     * pour les logs
     */
    function getAlts($alts1, $alts2 = false, $type=false){
        $alts1 = $alts1['ALT'];
        $alts2 = $alts2['ALT'];

        $html=array();
        if(!empty($alts1['AJOUT']) || !empty($alts2['AJOUT']) ){
            if($type=='ACTION_CO'){
                //foreach($alts['AJOUT'] as $n=>$_alt){
                    $alts1['AJOUT'] = str_replace('§§§', '<br/><i>Commentaire: </i>', $alts1['AJOUT']);
                //}
            }
            if( is_array( $alts1['AJOUT'] ) ) $html['Ajouts'] = implode('<hr />',$alts1['AJOUT']);
            if( !empty($alts1['AJOUT']) && !empty($alts2['AJOUT']) ){
                $html['Ajouts'] .= '<hr/>';
            }
            if( is_array( $alts2['AJOUT'] ) ) $html['Ajouts'] .= implode('<hr />',$alts2['AJOUT']);
        }
        if(!empty($alts1['MODIFICATION']) || !empty($alts2['MODIFICATION']) ){
            if( is_array( $alts1['MODIFICATION'] ) ) $html['Modifications'] = implode('<br />',$alts1['MODIFICATION']);
            if( !empty($alts1['MODIFICATION']) && !empty($alts2['MODIFICATION']) ){
                $html['Modifications'] .= '<hr/>';
            }
            if( is_array( $alts2['MODIFICATION'] ) ) $html['Modifications'] .= implode('<hr />',$alts2['MODIFICATION']);
        }
        if(!empty($alts1['SUPPRESSION']) || !empty($alts2['SUPPRESSION']) ){
            if( is_array( $alts1['SUPPRESSION'] ) ) $html['Suppressions'] = implode('<hr />',$alts1['SUPPRESSION']);
            if( !empty($alts1['SUPPRESSION']) && !empty($alts2['SUPPRESSION']) ){
                $html['Suppressions'] .= '<hr/>';
            }
            if( is_array( $alts2['SUPPRESSION'] ) ) $html['Suppressions'] .= implode('<hr />',$alts2['SUPPRESSION']);
        }
        if(!empty($alts1['IMPOSSIBLE']) || !empty($alts2['IMPOSSIBLE']) ){
            if( is_array( $alts1['IMPOSSIBLE'] ) ) $html['Impossibles'] = implode('<br />',$alts1['IMPOSSIBLE']);
            if( !empty($alts1['IMPOSSIBLE']) && !empty($alts2['IMPOSSIBLE']) ){
                $html['Impossibles'] .= '<hr/>';
            }
            if( is_array( $alts2['IMPOSSIBLE'] ) ) $html['Impossibles'] .= implode('<hr />',$alts2['IMPOSSIBLE']);
        }
        if(!empty($alts1['URL']) || !empty($alts2['URL']) ){
            if( is_array( $alts1['URL'] ) ) $html['Urls'] = implode('<br />',$alts1['URL']);
            if( !empty($alts1['URL']) && !empty($alts2['URL']) ){
                $html['Urls'] .= '<hr/>';
            }
            if( is_array( $alts2['URL'] ) ) $html['Urls'] .= implode('<hr />',$alts2['URL']);
        }
        if(!empty($alts1['OFFLINE']) || !empty($alts2['OFFLINE']) ){
            if( is_array( $alts1['OFFLINE'] ) ) $html['Offline'] = implode('<br />',$alts1['OFFLINE']);
            if( !empty($alts1['OFFLINE']) && !empty($alts2['OFFLINE']) ){
                $html['Offline'] .= '<hr/>';
            }
            if( is_array( $alts2['OFFLINE'] ) ) $html['Offline'] .= implode('<hr />',$alts2['OFFLINE']);
        }
        if(!empty($alts1['?']) || !empty($alts2['?']) ){
            if( is_array( $alts1['?'] ) ) $html['?'] = implode('<br />',$alts1['?']);
            if( !empty($alts1['?']) && !empty($alts2['?']) ){
                $html['?'] .= '<hr/>';
            }
            if( is_array( $alts2['?'] ) ) $html['?'] .= implode('<hr />',$alts2['?']);
        }

        $return = '';
        foreach($html as $type=>$details){
            if(count($details)>0){
              $return .= '<strong>'.$type.'</strong><hr />'.$details.'<br /><br />';
            }
        }
        return $return;
    }

    /*
     * Retourne les résultats des logs (3 Ajouts, 1 Modif, 2 Suppressions)
     */
    function getActions($actions, $type_modif){

        $html = array();
        if(isset($actions['AJOUT']) and $actions['AJOUT']>0){
            if($type_modif!='ACTION_CO'){
                $html[] = '<strong>Ajout: </strong>'.$actions['AJOUT'].' '.$this->dico[$type_modif];
            }else{
                foreach($actions['ALT']['AJOUT'] as $action_co){
                    $action_co = explode('§§§', $action_co);
                    $html[] = $action_co[0];
                }
            }
        }
        if(isset($actions['MODIFICATION']) and $actions['MODIFICATION']>0){
            $html[] = '<strong>Modif: </strong>'.$actions['MODIFICATION'].' '.$this->dico[$type_modif];
        }
        if(isset($actions['SUPPRESSION']) and $actions['SUPPRESSION']>0){
            if($type_modif!='ACTION_CO'){
                $html[] = '<strong>Suppr: </strong>'.$actions['SUPPRESSION'].' '.$this->dico[$type_modif];
            }
            else{
                foreach($actions['ALT']['SUPPRESSION'] as $action_co){
                    $action_co = explode('§§§', $action_co);
                    $html[] = $action_co[0];
                }
            }
        }
        if(isset($actions['ANNULATION']) AND $actions['ANNULATION'] > 0){
            $html[] = '<strong>Annulation: </strong>'.$actions['ANNULATION'].' '.$this->dico[$type_modif];

        }

        if(isset($actions['IMPOSSIBLE']) and $actions['IMPOSSIBLE']>0){
            $html[] = '<strong>Imposs: </strong>'./*$actions['IMPOSSIBLE'].*/' '.$this->dico[$type_modif];
        }
        if(isset($actions['URL']) and $actions['URL']>0){
            $html[] = '<strong>Url: </strong>'.' '.$this->dico[$type_modif];
        }
        if(isset($actions['OFFLINE']) and $actions['OFFLINE']>0){
            $html[] = '<strong>Offline: </strong>'.' '.$this->dico[$type_modif];
        }
        if(TRUE === isset($actions['?']) && $actions['?']>0 && 'SERVICE_IMPOSSIBLE' != $type_modif){
            $html[] = '<strong>???: </strong>'.$actions['?'];
        }

        if(TRUE === isset($actions['?']) && $actions['?']>0 && 'SERVICE_IMPOSSIBLE' == $type_modif){

            $html[] = '<strong>Service Impossible: </strong>'.$actions['?'];
        }

        if(count($html)>0){
            return implode('<br />', $html);
        }
        else{
            return '&#160;';
        }
    }
    /*
     * Fonction de toggle pour le débug
     */
    function toggle($small, $big){
        $big = addslashes(str_replace("\n", "", nl2br($big)));
        $id = time().'-'.rand(1,10000);
        $onclick = "if(this.innerHTML=='".$small."'){this.innerHTML='<pre>".$big."</pre>';}else{this.innerHTML='".$small."';}";
        $html = '<div id="'.$id.'" style="border:1px dotted red;" onclick="'.$onclick.'">'.$small.'</div>';
        return $html;
    }

    /**
     * fonction qui retourne si on doit afficher une colonne ou pas
     *
     * @param $col titre de colonne
     * @return Boolean
     */
    function isToDisplay($col) {
        $display = true;
        switch($col) {
            case 'statuc':
                $display = in_array('statuc', $this->keysArray);
                break;
            default: $display = true;
        }
        return $display;
    }

}

?>

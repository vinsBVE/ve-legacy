<?php
include_once(Application::getPathBeginning() . '/private/statutcom.inc.php');
include_once(Application::getPathBeginning() . '/private/statutcom.func.php');
include_once(Application::getPathBeginning() . '/restricted/FicheSociete_TabLangues.php');
include_once(Application::getPathBeginning() . '/restricted/FicheSociete_NiveauKWRef.php');
include_once(Application::getPathBeginning() . '/restricted/Degrade.func.php');
include_once(Application::getPathBeginning() . '/restricted/helpZone/helpZoneAffichage.class.php');
include_once(Application::getPathBeginning() . '/restricted/OutilsDeModification.class.php');
include_once(Application::getPathBeginning() . '/restricted/lecteurVideo.class.php');
include_once(Application::getPathBeginning() . '/restricted/afficheNewProduct.php');
include_once(Application::getPathBeginning() . '/restricted/nifty/divArrondie.class.php');
include_once(Application::getPathBeginning() . '/restricted/waitSearch.class.php');
include_once(Application::getPathBeginning() . '/restricted/FicheSociete_Utils.func.php');
include_once(Application::getPathBeginning() . '/restricted/FicheSociete.const.php');
include_once(Application::getPathBeginning() . '/restricted/string.inc.php');
include_once(Application::getPathBeginning() . '/restricted/generique.inc.php');
include_once(Application::getPathBeginning() . '/restricted/FSProperty.php');
include_once Application::getPathBeginning() . '/restricted/BackOffice/BClass/Modifiable/BClassProduct.class.php';

/**
 * classe mere des différentes fiches société. (ex. FicheSocieteDroitOn, FicheSocieteDroitStagiaire, etc. )
 * Notes:
 * Cette classe DOIT contenir toute méthode du type getHtml_Xxx() déclarée par une de ses filles.
 * La méthode getHtml() appelle toutes les méthodes du type getHtml_Xxx() dans un certain ordre, mais elle peut être
 * redéfinie dans chacune de ses filles.
 */
class AbstractFicheSociete
{

    ////////////////////// SOCIETE //////////////////////////////////////////////////////////////////////////////
    /**
     *    tableau remplit de tous les champs de la table société: array('ID'=>'0','Nom'=>'socToto', ...)
     *    array('ID'=>'0','Nom'=>'socToto', ...)
     *    @var array
     */
    var $societeAvantModif = array();

    /**
     *    tableau remplit de tous les champs de la table société,
     *    apres les avoir actualisé avec modificationSociete: array('ID'=>'0','Nom'=>'socToto', ...)
     *    array('ID'=>'0','Nom'=>'socToto', ...)
     *    @var array
     */
    var $societe = array();

    /**
     *    tableau remplit des champs non nuls de la table ModifSocieteStand (pour la société courante):
     *    array('id'=>'0', 'nom'=>'Tutu'))
     *    @var array
     */
    var $modificationsSociete = array();

    /**
     *    Dernier Profil ayant modifié une info societe ('', 'ON', 'STAG' ou 'COMM')
     *    @var string
     */
    var $dernierProfilModifSociete = '';

    /**
     *    Dernier Profil ayant modifié une info produit ('', 'ON', 'STAG' ou 'COMM')
     *    @var string
     */
    var $dernierProfilModifProduit = '';

    /**
     *    Date de derniere mise à jour du contenu (dans "Annonceurs.DerniereMAJContenu")
     *    @var string
     */
    var $derniereMajContenu = '';

	/**
	 * Indicates whether this announcer has gone through the special MAJ performed by outsourcers or not. 0 = not yet; 1 = done
	 */
	private $MAJ2010 = '0';

    ////////////////////// PRODUITS //////////////////////////////////////////////////////////////////////////////
    /**
     *    tableau à deux dimensions remplit de tous les champs des produits associés à la société:
     *    array(ID=>array(ID=>1, RefSociete=>...)
     *    @var array
     */
    var $produitsAvantModif = array();

    /**
     *    tableau à deux dimensions remplit de tous les champs des produits associés à la société,
     *    apres les avoir actualisés avec modificationsProduits:
     *    array(ID=>array(ID=>1, RefSociete=>...)
     *    @var array
     */
    var $produits = array();

    /**
     *    tableau à deux dimensions remplit des champs non nuls de la table ModifProduitStand (pour la société courante):
     *    array(ID=>array(ID=>1, RefSociete=>...)
     *    @var array
     */
    var $modificationsProduits = array();

    ////////////////////// AUTRES //////////////////////
    /**
     * nombre de pdf de la société
     * @var int
     */
    var $NbDePDF = 0;
    /**
     * nombre de communiqués de presse de la société
     * @var int
     */
    var $NbDePresse = 0;
    /**
     * nombre de produit off-line de la société
     * @var int
     */
    var $nb_prod_offline = 0;
    /**
     * nombre de produits visibles de la société
     * @var int
     */
    var $nb_prod_visible = 0;
    /**
     * nombre de produits valides visibles de la société (état indifférent)
     * @var int
     */
    var $nb_produit_reel = 0;
    /**
     * nombre de produits valides visibles de la société, online
     * @var int
     */
    var $nb_produit_reel_online = 0;
    var $profil = '';
	var $ordre_tri = false;
    /**
     * langue d'affichage
     */
    var $l;
    /**
     * localisation
     */
    var $c;
    /**
     * mdp
     */
    var $w2ai = "";
    /**
     * mot de passe utilisateur
     */
    var $w = "";
    /**
     * img.xxx.xxx
     */
    var $urlSiteImg = "";
    /**
     * idDico en fonction du statut
     */
    var $tab_translate_statut;
    /**
     * tableau des langues
     */
    var $tab_langues;
    /**
     * couleur en fonction du niveau de référencement d'un kwref
     */
    var $tab_couleur;
    var $bgcolor_ici = "";
    /**
     * est-ce-qu'on met à jour la date de mise à jour?
     */
    var $majDateBoxIsChecked;
    /**
     * Le nombre de produits maximum autorisé pour une société dégradée
     * @access private
     */
    var $nbProdPourSocDegrade = 5;
    var $SITE_BGCOLOR;
    var $SITE_FGCOLOR ;
    var $SITE_LABEL;
    var $SITE_NAME;
    var $SITE_ID;
	var $objGlob = false;
    var $DEBUG;
    var $CONTEXTE;
	var $langToDom;
    /**
     * Tableau des videos corporate par langue
     * @var array
     */
    var $videoCorporate= array();
    var $tools;
    var $lecteurVideo;
    var $waitSearch;
    var $chrono = false;
    /**
     * Liste des Urls des fichiers javascript complémentaires
     * à inclure dans le header de la page (vide par défaut). Cette propriété
     * est gérée par la fonction AbstractFicheSociete::addComplementHeadJs()
     */
	var $complementHeadJs = array();

    /**
     * Constructeur de la classe
     * @param $s = id de la societe
     * @param $w = mot de passe de la societe
     * @return AbstractFicheSociete
     */
    function AbstractFicheSociete($s, $w, $page_r = false)
    {
		global $__GLOB__;
		$this->objGlob = &$__GLOB__;
        if (!$page_r) {
			$page_r = "FicheSociete";
		}
        if (isset($GLOBALS['chronoFS'])) {
            if ($GLOBALS['chronoFS'] !== false) {
				$this->chrono = $GLOBALS['chronoFS']; // à virer : c'etait pour le chrono déclaré dans FicheSociete.php (alertChrono)
			}
		}
		$this->PAGE_RESTRICTED = $page_r;
		//création de la boite à outil, et de divers accessoires
        if ($this->chrono) {
			$this->chrono->marque("debut initialisation");
		}
		$this->tools = new OutilsDeModification();
		//initialisation des attributs
		$this->initialisation();
		if($this->chrono){
			$this->chrono->marque("fin initialisation");
		}
		if($this->chrono){
			$this->chrono->marque("debut initFromBDD");
		}
		$this->initFromBDD($s);
		if($this->chrono){
			$this->chrono->marque("fin initFromBDD");
			$this->chrono->marque("fin super constructeur");
		}
    }
    ////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
    //                                                     INITIALISATION
    ////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////

    /**
     * Initialise l'objet à partir de la base
     *
     * rempli le tableau $societeAvantModif (array('nomChamps1'=>'valeurChamps1',...)) avec les valeurs de la table Societe
     * rempli le tableau $modificationsSociete (même remplissage) avec les valeurs de la table ModifSocieteStand
     * actualise le tableau $societe avec les valeurs du tableau $modificationsSociete
     *
     * rempli le tableau $produitsAvantModif (array('nomChamps1'=>'valeurChamps1',...)) avec les valeurs de la table Produit
     * rempli le tableau $modificationsProduits (même remplissage) avec les valeurs de la table ModifProduitStand
     * actualise le tableau $produits avec les valeurs du tableau $modificationsProduits
     *
     */
    function initFromBDD($s) {
        // On force le typage de l'id société en int afin de se prémunir des injections sql depuis le paramètre GET `s`.
        // Ex. ?s=126391'||(SELECT 0x7a58466d FROM DUAL WHERE 8269=8269 AND SLEEP(5))||'
        $s = (int)$s;

        // SOCIETE /////////////////////////////////////////////////////////////////

		//rempli le tableau $societe avec les valeurs de la table societe
        $req = "SELECT * "
              ."FROM Societe "
              ."WHERE ID=" . $s;
        if($this->chrono) $this->chrono->marque("debut $req");
        $rep = mysql_load_balanced_query($req);
        if($this->chrono) $this->chrono->marque("fin $req");
        if (mysql_num_rows($rep)==0)
            die("    <div align='center' style='position:absolute;top:300px;width:100%;'>
                        <b>La société $s n'existe pas</b> dans la base de données en ligne... <br/>
                        il faut d'abord la mettre en ligne.<br/>
                        <a href='javascript:window.history.back();'>Retour</a>
                    </div>");
        while ($rep && $lig = mysql_fetch_assoc($rep)){
            foreach($lig as $c=>$v){
                $this->societeAvantModif[$c] = $v;
            }
        }

		$this->societeAvantModif['PreRDocDe'] = 0;
		$this->societeAvantModif['PreRDocEn'] = 0;
		$this->societeAvantModif['PreRDocEs'] = 0;
		$this->societeAvantModif['PreRDocFr'] = 0;
		$this->societeAvantModif['PreRDocIt'] = 0;
		$this->societeAvantModif['PreRDevisDe'] = 0;
		$this->societeAvantModif['PreRDevisEn'] = 0;
		$this->societeAvantModif['PreRDevisEs'] = 0;
		$this->societeAvantModif['PreRDevisFr'] = 0;
		$this->societeAvantModif['PreRDevisIt'] = 0;
		$this->societeAvantModif['PreROuDe'] = 0;
		$this->societeAvantModif['PreROuEn'] = 0;
		$this->societeAvantModif['PreROuEs'] = 0;
		$this->societeAvantModif['PreROuFr'] = 0;
		$this->societeAvantModif['PreROuIt'] = 0;
		$this->societeAvantModif['PreRTelDe'] = 0;
		$this->societeAvantModif['PreRTelEn'] = 0;
		$this->societeAvantModif['PreRTelEs'] = 0;
		$this->societeAvantModif['PreRTelFr'] = 0;
		$this->societeAvantModif['PreRTelIt'] = 0;
		$this->societeAvantModif['PreRRdvDe'] = 0;
		$this->societeAvantModif['PreRRdvEn'] = 0;
		$this->societeAvantModif['PreRRdvEs'] = 0;
		$this->societeAvantModif['PreRRdvFr'] = 0;
		$this->societeAvantModif['PreRRdvIt'] = 0;

		$sql = "SELECT
				AF.ID, AF.TypeFormulaire, AF.Actif
				FROM FormulaireClientLiaison F
				LEFT JOIN AssoFormulaireClientType AF on AF.RefFormulaire = F.ID
				WHERE
				F.IDSociete=" . $s;

		$res = mysql_load_balanced_query($sql);
        if($res){
			$nbres = mysql_num_rows($res);
			if($nbres){
				while($rows_preRemplissage = mysql_fetch_assoc($res)){
					$preRType = "PreR" . mb_substr($rows_preRemplissage["TypeFormulaire"], 4, NULL, PROJECT_CHARSET);
					$this->societeAvantModif[$preRType] = $rows_preRemplissage["Actif"];
				}
			}
		}


        //on utilise une autre technique pour récuppérer
        if($this->chrono) $this->chrono->marque("debut recupération infos facture");

        // quand j'ai rien, je vais mettre un truc par defaut ?
        $this->societeAvantModif["NbdeProdAbo"]=0;
        $this->societeAvantModif["NbdeProdOffert"]=0;
        $this->societeAvantModif["DateFinAbo"]="0000-00-00";
        //récupération du nombre de produit autorisé, ainsi que le nombre de produit offerts de la table facture
        $this->factNdeFacture = false;

		$this->nb_prod_interface_client = $this->tools->getNbProd($s,true);
        if($this->chrono) $this->chrono->marque("fin recupération infos facture");
        // @popmodif OCL 26.07.2007
        // Chargements des différents contacts dans le tableau de résultat société
        // en utilisant les fonctions adhoc dans FSProperty.php
        if($this->chrono) $this->chrono->marque("debut getDefaultContactInfo()");
        $contacts['Defaut'] = getDefaultContactInfo($s, TEXTUAL_MAIL_FORMAT);
        $contacts['Technique'] = getTechnicalContactInfo($s);
        foreach ($contacts as $contactName => $contactInfo) {
            $contactInfo['FullName'] = getContactFullName($contactInfo);
            foreach ($contactInfo as $infoName => $infoValue) {
                $this->societeAvantModif['Contact'.$contactName.$infoName] = $infoValue;
            }
        }
        if($this->chrono) $this->chrono->marque("fin getDefaultContactInfo()");
        $this->societe = $this->societeAvantModif;
        
        //rempli le tableau $modificationsSociete avec les valeurs de la table ModifProduitStand
        $req = "SELECT *
                FROM ModifSocieteStand
                WHERE ID = " . $s;
        if($this->chrono) $this->chrono->marque("debut $req");
        $rep = mysql_load_balanced_cache_query($req);
        if($this->chrono) $this->chrono->marque("fin $req");
        while ($rep && $lig = mysql_fetch_assoc($rep)){
            foreach($lig as $c=>$v){
                if ($v!='') $this->modificationsSociete[$c] = $v;
                if ($c=='Profil') $this->dernierProfilModifSociete = $v;
            }
        }
        //actualise le tableau $this->societe avec les nouvelles valeurs (modificationsSociete)
        foreach($this->modificationsSociete as $k=>$v){
            $this->societe[$k] = $v;
        }
        if($this->PAGE_RESTRICTED=="FicheSociete") {
            // PRODUIT /////////////////////////////////////////////////////////////////
            //rempli le tableau $produitsAvantModif avec les valeurs de la table Produit
			$sql_ordre_recherche = " Ordre ASC";
            if($this->ordre_tri=="longueur" && $this->SITE_ID=="ne") {
                $sql_ordre_recherche = " scenarioId IS NULL, Longueur = '0' , Longueur ASC";
            }
            $req = "SELECT     p.*,
                            COALESCE(m.VisibleEnLigne, p.VisibleEnLigne) as Visible
                    FROM Produit p
                    LEFT JOIN ModifProduitStand m ON m.ID = p.ID
                    WHERE p.RefSociete = " . $s . "
                    ORDER BY	Visible='0',
                                Visible='1',
                                Visible='-1',
                                ".$sql_ordre_recherche;
            if($this->chrono) $this->chrono->marque("debut $req");
            $rep = mysql_load_balanced_query($req);
            if($this->chrono) $this->chrono->marque("fin $req");
            //pour chaque produits selectionnés
            while ($rep && $lig = mysql_fetch_assoc($rep)){
                $produit = array();
                //pour chaque champs
                foreach($lig as $c=>$v){
                    //récupère l'id du produit
                    if($c=='ID') $idProd = $v;
                    //offline, visible ou visible dégradé
                    //remplissage du produit
                    $produit[$c] = $v;
                }
                //refill products
                $this->produitsAvantModif[$idProd] = $produit;
            }
            $this->produits = $this->produitsAvantModif;
            //rempli le tableau $modificationsProduits avec les valeurs de la table ModifProduitStand
            $req = "SELECT *
                    FROM ModifProduitStand
                    WHERE RefSociete= " . $s;
            if($this->chrono) $this->chrono->marque("debut $req");
            $rep = mysql_load_balanced_cache_query($req);
            if($this->chrono) $this->chrono->marque("fin $req");
            while ($rep && $lig = mysql_fetch_assoc($rep)){
                $modificationProduit = array();
				$motCleVidesSignificatifs = (isset($lig['scenarioId']) && $lig['scenarioId'] != '' && $lig['deleted']!='1');
                foreach($lig as $c=>$v){
                    if ($c=='ID') $idProd = $v;
                    if ($c=='Profil') $this->dernierProfilModifProduit = $v;
                    if ($v!='' || ($motCleVidesSignificatifs && mb_substr($c, 0, 6, PROJECT_CHARSET) == 'MotCle' )) $modificationProduit[$c] = $v;
                }
                $this->modificationsProduits[$idProd] = $modificationProduit;
            }

            //actualise le tableau $this->produits avec les nouvelles valeurs (modificationsProduits)
            foreach($this->modificationsProduits as $id=>$modificationProduit){
                foreach($modificationProduit as $k=>$v){
                    if ($k=='deleted' && $v=='1'){
                        //cas particulier pour la suppression d'un produit
                        unset($this->produits[$id]);
                        continue;
                    }else{
                        $this->produits[$id][$k] = "$v";
                    }
                }
            }

            //initialisation particulieres:
            foreach($this->produits as $id=>$produit){
                    if ($produit['VisibleEnLigne']=='0'){$this->nb_prod_offline++;}
                    else{$this->nb_prod_visible++;}
                    //1 longueur des bateaux divisée par 100
                    $this->produits[$id]['Longueur'] = intval($this->produits[$id]['Longueur'])/100;
                    //2 Recherche des parametre Doc, Devis et Ou des SousCat
                    $req2 = "";
                    if (isset($this->produits[$id]['RefSousCat'])) {
                         //cas particuliers des kw suggérés: (ie: il n'y a pas de scenarioId avant la validation, mais il y a l'IdSousCat)
                        $req2 = "SELECT SousCat.ParametresProduit,
                                        SousCat.ID as ID,
                                        SousCat.SubCatFr,
                                        SousCat.SubCatDoc,
                                        SousCat.SubCatDevis,
                                        SousCat.SubCatOu
                                FROM SousCat
                                    WHERE ID = '".$this->produits[$id]['RefSousCat']."'";
                    } elseif (isset($this->produits[$id]['scenarioId'])) {
                       //regarde si affiche la longueur et la marque d'un produit
                        $req2 = "SELECT SousCat.ParametresProduit,
                                        SousCat.ID as ID,
                                        SousCat.SubCatFr,
                                        SousCat.SubCatDoc,
                                        SousCat.SubCatDevis,
                                        SousCat.SubCatOu
                                    FROM SousCat
                                INNER JOIN ScenarioSubCat
                                    ON ScenarioSubCat.subCatId = ID
                                    AND ScenarioSubCat.scenarioID = " . $this->produits[$id]['scenarioId'] . ";";
                    }

                    if (FALSE === empty($req2)) {
                    if($this->chrono) $this->chrono->marque("debut $req2");
                    $rep2 = mysql_load_balanced_cache_query($req2);
                    if($this->chrono) $this->chrono->marque("fin $req2");
					$this->paramDocDevisOu[$id] = '';
                    while ($lig2 = mysql_fetch_array($rep2)) {
                        $this->paramDocDevisOu[$id] .= $lig2["ParametresProduit"];
                    }
                    }

                    //3 Récupération des infos video du produit
                    $req3 = "SELECT id, langue, statut, verif
                                FROM videoProduit
                                WHERE idProduit = '".$id."'
                                AND typeVideo='produit';";
                    if($this->chrono) $this->chrono->marque("debut $req3");
                    $rep3 = mysql_load_balanced_query($req3);
                    if($this->chrono) $this->chrono->marque("fin $req3");
                    while($lig3 = mysql_fetch_assoc($rep3)){
                        $this->produits[$id]['Video'.$lig3['langue']]['id'] = $lig3['id'];
                        $this->produits[$id]['Video'.$lig3['langue']]['statut'] = $lig3['statut'];
                        $this->produits[$id]['Video'.$lig3['langue']]['verif'] = $lig3['verif'];
                        $this->produits[$id]['Video'.$lig3['langue']]['type'] = 'produit';
                    }
            }
            //Initialisation du nombre de pdf et du nombre de communiqués de presse
            $req = "SELECT NbDePDF, NbDePresse
                    FROM " . Application::getContextBean()->getPrefixDatabaseData() . ".Annonceurs
                    WHERE RefFiche=" . $s;
            if($this->chrono) $this->chrono->marque("debut $req");
            $rep = mysql_load_balanced_query($req);
            if($this->chrono) $this->chrono->marque("fin $req");
            if ($rep) list( $this->NbDePDF , $this->NbDePresse ) = mysql_fetch_array($rep);
        }
        //Initialisation du nombre de produits
        $req = "    SELECT p.ID
                    FROM Produit p
                    WHERE p.RefSociete = " . $s . "
                UNION
                    SELECT m.ID
                    FROM ModifProduitStand m
                    WHERE m.RefSociete = " . $s . "
                      AND m.deleted IS NULL";
        if($this->chrono) $this->chrono->marque("debut $req");
        $rep = mysql_load_balanced_cache_query($req);
        if($this->chrono) $this->chrono->marque("fin $req");
        $this->nb_produit_reel = mysql_num_rows($rep);
        //Initialisation du nombre de produits réels online ?
        $req = "    SELECT p.ID
                    FROM Produit p
                    WHERE p.RefSociete = " . $s . " AND p.VisibleEnLigne != '0'
               ";
        if($this->chrono) $this->chrono->marque("debut $req");
        $rep = mysql_load_balanced_cache_query($req);
        if($this->chrono) $this->chrono->marque("fin $req");
        $this->nb_produit_reel_online = mysql_num_rows($rep);
        //Inits from 'Annonceurs' table
        $req = "SELECT
					FabriRevend,
					DerniereMAJContenu,
					MAJ2010
                FROM
					" . Application::getContextBean()->getPrefixDatabaseData() . ".Annonceurs
                WHERE
					RefFiche = $s;";
        if($this->chrono) $this->chrono->marque("debut $req");
        $rep = mysql_load_balanced_query($req);
        if($this->chrono) $this->chrono->marque("fin $req");
        $lig = mysql_fetch_assoc($rep);
		$this->FabriRevend = $lig['FabriRevend'];
        $this->derniereMajContenu = $lig['DerniereMAJContenu'];
        $this->MAJ2010 = $lig['MAJ2010'];
        //3 Récupération des infos video du produit
        $req = "    SELECT id, langue, statut, verif
                     FROM videoProduit
                     WHERE idProduit = " . $s . "
                     AND typeVideo='corporate';";
        $rep = mysql_load_balanced_query($req);
        while($lig = mysql_fetch_assoc($rep)){
            $this->videoCorporate[$lig['langue']]['id'] = $lig['id'];
            $this->videoCorporate[$lig['langue']]['statut'] = $lig['statut'];
            $this->videoCorporate[$lig['langue']]['verif'] = $lig['verif'];
            $this->videoCorporate[$lig['langue']]['type'] = 'corporate';
       }
    }
    /**
     * Initialise les attributs de la classe (partie spécifique)
     * Cette fonction PEUT être utilisée pour initialiser des variables différement dans les classes filles
     */
    function initFromBddSpecifique($s){
    }
    /**
     * Initialise l'objet à partir de la base
     */
    function initialisation(){
        global  $StatutCom2Txt, $l, $c, $w2ai, $w,
                $SITE_BGCOLOR, $SITE_FGCOLOR, $SITE_LABEL, $SITE_NAME, $SITE_ID, $DEBUG, $CONTEXTE, $TABLE_PUB,
                $tab_translate_statut, $tab_langues, $tab_couleur,
                $tableConversion,
				$ordre_tri;
        //référence vers attributs en lecture
        $this->StatutCom2Txt = &$StatutCom2Txt;
        $tab_colstatut = Permissions::getColorArray();
        $this->tab_colstatut = &$tab_colstatut;
        //initialisation
        $this->l = $l;
        $this->c = $c;
        $this->w2ai = $w2ai;
        $this->w = $w;
		$this->ordre_tri = $ordre_tri;
        //////////////////
        $this->urlSiteImg = make_url_site($l,"img"); //pour ne pas être perturbé par le delai de flush des images
        $this->tab_translate_statut = $tab_translate_statut;
        $this->tab_langues = $tab_langues;
        $this->tab_couleur = $tab_couleur;
        //////////////////
        $this->SITE_BGCOLOR = $SITE_BGCOLOR;
        $this->SITE_FGCOLOR = $SITE_FGCOLOR ;
        $this->SITE_LABEL = $SITE_LABEL;
        $this->SITE_NAME = $SITE_NAME;
        $this->SITE_ID = $SITE_ID;
        $this->DEBUG = $DEBUG;
        $this->CONTEXTE = $CONTEXTE;
        $this->TABLE_PUB = $TABLE_PUB;
		$this->langToDom =  Application::getDomainByLanguage();
        ///////////////////
        $this->lecteurVideo = new lecteurVideo('lecteurVideo');
        $this->lecteurVideo->nouvelleVideoAuthorise = true;
        $this->lecteurVideo->menuAjouter = true;
        $this->lecteurVideo->menuSupprimer = true;
        ///////////////////
        $this->waitSearch = new waitSearch(Translate(1218, $this->l));
        ///////////////////
        //Initialisation de la couleur de fond en fonction du mot de passe (initialisé autrement dans le constructeur de DroitOn)
        $this->bgcolor_ici = (isVeUser($this->w)) ? "#339966" : $this->SITE_BGCOLOR;
    }

    /**
     * Ajoute une url de script à inclure en tête du header de la page html.
     * Voir la construction du header html dans AbstractFicheSociete::getHtml_Head()
     * @param string $scriptUrl Url du script js à inclure
     */
    function addComplementHeadJs($scriptUrl) {
        $this->complementHeadJs[] = $scriptUrl;
    }
    /**
     * Code html de l'en-tete. Les urls de scripts présents
     * dans AbstractFicheSociete::complementHeadJs sont ajouté en tête de tous les scripts.
     */
    function getHtml_Head(){
		Application::getPage()->getCSM()->registerCSSFile('/scripts/lightbox.css');
		Application::getPage()->getCSM()->registerCSSFile('/restricted/FicheSociete_Style.css');
		Application::getPage()->getCSM()->registerCSSFile('/restricted/css/idptext-rewrite.tpl.css');
		Application::getPage()->getCSM()->registerCSSFile('/restricted/css/contactList.tpl.css');
		Application::getPage()->getCSM()->registerCSSFile('/restricted/FicheSociete_GestionLien.tpl.css');

		foreach ($this->complementHeadJs as $jsScriptPath) {
			Application::getPage()->getCSM()->registerScriptFile($jsScriptPath);
		}

		$this->getSpecificHtmlHead();

		Application::getPage()->getCSM()->registerScriptFile('/restricted/XmlHttpGen.js');
		Application::getPage()->getCSM()->registerScriptFile('/scripts/win_utils.js');
		Application::getPage()->getCSM()->registerScriptFile('/lib/jquery/jquery.js');

		if($this->chrono) $this->chrono->marque("debut jsAide()");
		jsAide();
		if($this->chrono) $this->chrono->marque("fin jsAide()");

		$this->objGlob->NoteDebug->AffichageJS();
		$this->objGlob->NoteDebug->loadCSS();


		//CAT20090731 todo virer les variables dyn (societe.js.php)
		$nomSoc = rawurlencode($this->societe['Nom']);
		$out = '
		<script type="text/javascript" src="/restricted/societe.js.php?l='.$this->l.'&s='.$this->societe['ID'].'&Nom='.$nomSoc.'&source=0"></script>';
		Application::getPage()->getCSM()->registerHeadComplement('abstractFicheSociete::getHtmlHead', $out);

		//etat_fiche
		$out = "window.onfocus = function(){etat_fiche('".$this->societe['ID']."','".$this->w."','".$this->droit."');}";
		Application::getPage()->getCSM()->registerEndEval('onfocus', $out);

		//CAT20090731 todo virer les variables dyn (FicheSociete.js.php)
		$w = $this->w;
		$l = $this->l;
		$c = $this->c;
		$w2ai = $this->w2ai;
		$ext_temp = 'Modification';
		$droit = $this->droit;
		$profil = $this->profil;
		$SITE_ID = $this->SITE_ID;
		$SITE_LABEL = $this->SITE_LABEL;
		$tab_langues = $this->tab_langues;
		$nb_prod_interface_client = $this->nb_prod_interface_client;
		$factNbProd = $this->factNbProd;
		$factNbProdOffert = $this->factNbProdOffert;
		$factNdeFacture = $this->factNdeFacture;
		$dateDebAbo = $this->societe["DateDebAbo"];
		$timeStampDebAbo = strtotime($dateDebAbo);
		$dateFinAbo = $this->societe["DateFinAbo"];
		$timeStampFinAbo = strtotime($dateFinAbo);
		$s = $this->societe['ID'];
		$Nom_societe = $this->societe['Nom'];
		//$max_produits = $this->societe['NbProdMaxClient'];
		$StatutCom_societe = $this->societe['StatutCom'];
		$couleur_kws = array();
		$couleur_kws["En"] = "#FF0000";
		$couleur_kws["Fr"] = "#0000FF";
		$couleur_kws["De"] = "";
		$couleur_kws["Es"] = "#FF9900";
		$couleur_kws["It"] = "#008080";
		ob_start();

		include(Application::getPathBeginning()."/restricted/FicheSociete.js.php");
		$out = ob_get_clean();
		Application::getPage()->getCSM()->registerStartEval('ficheSociete.js.php', $out);

		//barre de chargement
		$this->waitSearch->loadHeader("if(document.getElementById('fiche_societe')) document.getElementById('fiche_societe').style.display='';");

		//lecteur Video (la fonction porte mal son nom => devra s'appeller loadHeader())
		$this->lecteurVideo->getHEAD();

		//ce qu'on ne peut pas encore mettre dans les fonction register (todo)
		Application::getPage()->getCSM()->registerHeadComplement('titre', '<title>'.$this->SITE_LABEL.' - '.Translate(479,$this->l).'</title>');
		Application::getPage()->getCSM()->registerHeadComplement('vbs', '<script type="text/vbscript" src="/restricted/vbs/virtualexpo.vbs.php"></script>');


    }
    /**
     * Retourne le contenu des champs ServiceImpossible de la table Annonceur
     * @param string $service les services à obtenir, si NULL alors tous
     * @return array
     */
    function getDateServiceImpossible($services = NULL) {
    	if($services == NULL) {
            $sql = "SELECT
                    ServiceImpossibleIDPLien,
                    ServiceImpossibleIDPTexte,
                    ServiceImpossiblePDF,
                    ServiceImpossibleGima,
                    ServiceImpossibleVideo,
                    ServiceImpossibleContactUs,
                    ServiceImpossibleOuAcheter
                    FROM
                    " . Application::getContextBean()->getPrefixDatabaseData() . ".Annonceurs
                    WHERE
                    RefFiche = ".$this->societe['ID'];
    	} else {
            $sql = "SELECT
                    ".$services."
                    FROM
                    " . Application::getContextBean()->getPrefixDatabaseData() . ".Annonceurs
                    WHERE
                    RefFiche = ".$this->societe['ID'];
    	}
        $res = mysql_load_balanced_query($sql);
        $ret = mysql_fetch_row($res);
        return $ret;
    }

    /**
     * code html de l'en-tete "Services impossibles à récupérer
     */
    function getHtml_ServiceImpossible(){
		list($ServiceImpossibleIDPLien,$ServiceImpossibleIDPTexte,$ServiceImpossiblePDF,$ServiceImpossibleGima,$ServiceImpossibleVideo,$ServiceImpossibleContactUs,$ServiceImpossibleOuAcheter) = $this->getDateServiceImpossible();
		$tmp = explode(' ', $ServiceImpossibleGima);
		$tmp = explode('-', $tmp[0]);
		if(checkdate(intval($tmp[1]),intval($tmp[2]),intval($tmp[0]))){
			$ServiceImpossibleGima = $tmp[2].' / '.$tmp[1].' / '.$tmp[0];
		}
        else{
			$ServiceImpossibleGima = '';
        }
        $tmp = explode(' ', $ServiceImpossibleVideo);
        $tmp = explode('-', $tmp[0]);
		if(checkdate(intval($tmp[1]),intval($tmp[2]),intval($tmp[0]))){
			$ServiceImpossibleVideo = $tmp[2].' / '.$tmp[1].' / '.$tmp[0];
		}
		else{
			$ServiceImpossibleVideo = '';
		}
        $tmp = explode(' ', $ServiceImpossibleContactUs);
        $tmp = explode('-', $tmp[0]);
		if(checkdate(intval($tmp[1]),intval($tmp[2]),intval($tmp[0]))){
			$ServiceImpossibleContactUs = $tmp[2].' / '.$tmp[1].' / '.$tmp[0];
		}
		else{
			$ServiceImpossibleContactUs = '';
		}
        $tmp = explode(' ', $ServiceImpossibleOuAcheter);
        $tmp = explode('-', $tmp[0]);
		if(checkdate(intval($tmp[1]),intval($tmp[2]),intval($tmp[0]))){
			$ServiceImpossibleOuAcheter = $tmp[2].' / '.$tmp[1].' / '.$tmp[0];
		}
		else{
			$ServiceImpossibleOuAcheter = '';
		}
		$tmp = explode(' ', $ServiceImpossibleIDPLien);
		$tmp = explode('-', $tmp[0]);
		if(checkdate(intval($tmp[1]),intval($tmp[2]),intval($tmp[0]))){
			$ServiceImpossibleIDPLien = $tmp[2].' / '.$tmp[1].' / '.$tmp[0];
		}
		else{
        	$ServiceImpossibleIDPLien = '';
        }
		$tmp = explode(' ', $ServiceImpossibleIDPTexte);
		$tmp = explode('-', $tmp[0]);
		if(checkdate(intval($tmp[1]),intval($tmp[2]),intval($tmp[0]))){
			$ServiceImpossibleIDPTexte = $tmp[2].' / '.$tmp[1].' / '.$tmp[0];
		}
		else{
			$ServiceImpossibleIDPTexte = '';
		}
		$tmp = explode(' ', $ServiceImpossiblePDF);
		$tmp = explode('-', $tmp[0]);
		if(checkdate(intval($tmp[1]),intval($tmp[2]),intval($tmp[0]))) $ServiceImpossiblePDF = $tmp[2].' / '.$tmp[1].' / '.$tmp[0];
        else $ServiceImpossiblePDF = '';

        ob_start();
        ?>
        <script type="text/javascript">
            //<![CDATA[
            function getDayDate(){
                var now = new Date();
                var day = now.getDate();
                if(day < 10) day = '0' + day;
                var monthnumber = now.getMonth()+ 1;
                if(monthnumber < 10) monthnumber = '0' + monthnumber;
                var year = now.getFullYear();
                var dateString = day+' / '+monthnumber +' / '+year;
                return dateString;
            }
            function onKeyPressAlert(e,f,id){
                var key = window.event ? e.keyCode : e.which;
                key = key.toString();
                if(key==13) enregistreServiceImpossible(f,id);
                return false;
                //var keychar = String.fromCharCode(key);
            }
            //]]>
        </script>

        <div title="Double-Click. Les IDP lien, texte ou les PDF ne sont pas récupérables" style="cursor:pointer;" >
            <table>
                <tr>
                    <td colspan="10" style="text-align:center;height:30px;line-height:30px;font-weight:bold;">
                        Services impossibles à récupérer
                    </td>
                </tr>
                <tr>
                    <td style="text-align:right;">&nbsp;IDP&nbsp;Lien&nbsp;</td>
                    <td>
                        <input type="text" id="dt_idp_lien" size="15" name="dt_idp_lien" value="<?=$ServiceImpossibleIDPLien?>" ondblclick="this.value=getDayDate();"/>
                    </td>
                    <td style="text-align:right;">&nbsp;Video&nbsp;</td>
                    <td>
                        <input type="text" id="dt_video" size="15" name="dt_video" value="<?=$ServiceImpossibleVideo?>" ondblclick="this.value=getDayDate();"/>
                    </td>
                    <td style="text-align:right;">&nbsp;Où&nbsp;acheter&nbsp;</td>
                    <td>
                        <input  type="text" id="dt_ou" size="15" name="dt_ou" value="<?=$ServiceImpossibleOuAcheter?>" ondblclick="this.value=getDayDate();"/>
                    </td>
					<td style="text-align:right;">&nbsp;PDF&nbsp;</td>
					<td>
                        <input  type="text" id="dt_pdf" size="15" name="dt_pdf" value="<?=$ServiceImpossiblePDF?>" onkeypress="onKeyPressAlert(event,this,<?=$this->societe['ID']?>);" ondblclick="this.value=getDayDate();"/>
					</td>
                </tr>
                <tr>
                    <td style="text-align:right;">&nbsp;IDP&nbsp;Texte&nbsp;</td>
                    <td>
						<input  type="text" id="dt_idp_text" size="15" name="dt_idp_text" value="<?=$ServiceImpossibleIDPTexte?>" ondblclick="this.value=getDayDate();"/>
                    </td>
                    <td style="text-align:right;">&nbsp;Gima&nbsp;</td>
                    <td>
						<input  type="text" id="dt_gima" size="15" name="dt_gima" value="<?=$ServiceImpossibleGima?>" ondblclick="this.value=getDayDate();"/>
                    </td>
                    <td style="text-align:right;">&nbsp;Contact&nbsp;Us&nbsp;</td>
                    <td>
						<input  type="text" id="dt_contact_us" size="15" name="dt_contact_us" value="<?=$ServiceImpossibleContactUs?>" onkeypress="onKeyPressAlert(event,this,<?=$this->societe['ID']?>);" ondblclick="this.value=getDayDate();"/>
                    </td>
					<td></td>
					<td></td>
                    <td></td>
                    <td></td>
                </tr>
                <tr>
                    <td colspan="10" style="text-align:center;">
                        <button type="button" id="serviceImpossibleButton" onclick="enregistreServiceImpossible(<?=$this->societe['ID']?>);" title="Enregistrer une nouvelle date">
                            Enregistrer
                        </button>
                        <br/><br/>
                        <?=Translate(1320,'Fr')?>
                    </td>
                </tr>
            </table>
        </div>
        <?php
        echo ob_get_clean();
    }
    /**
     * Definition du formulaire de la page
     */
    function getHtml_DebutFormulaire($scriptAction="FicheSociete_ValideFS.php"){
		$url = '?';
		if($this->DEBUG) $url.= "&DEBUG=".$this->DEBUG;
		if($this->CONTEXTE) $url.= "&CONTEXTE=".$this->CONTEXTE;
		if(isset($_GET['provenance']) && ($_GET['provenance'] == 'comparaison') && (mb_strtolower($this->profil, PROJECT_CHARSET) == 'on')) $url .= '&provenance=comparaison';

		$action = "";
		if($scriptAction){
			$action = $scriptAction.$url;
		}


		echo '
		<!-- getHtml_DebutFormulaire() -->
		<form id="InfoSociete" name="InfoSociete" action="'.$action.'" method="post" onSubmit="javascript:if(this.action.value==\'\'){return false;}">
		<input type="hidden" name="ajout_new" 		id="ajout_new" 		value=""/>
		<input type="hidden" name="majDate" 		id="majDate" 		value="'.($this->majDateBoxIsChecked ? '1' : '0').'"/>
		<input type="hidden" name="action" 			id="action"			value=""/>
		<input type="hidden" name="aspiration_idp" 	id="aspiration_idp" value=""/>
		<input type="hidden" name="ancre_fs" 		id="ancre_fs" 		value=""/>
		<input type="hidden" name="KWS_select" 		id="KWS_select" 	value=""/>
		<input type="hidden" name="droit" 			id="droit" 			value="'.$this->droit.'" id="droit"/>
		<input type="hidden" name="profil" 			id="profil" 		value="'.$this->profil.'" id="profil"/>
		<input type="hidden" name="type_valide" 	id="type_valide" 	value="valide"/>
		<input type="hidden" name="Publication" 	id="Publication" 	value="'.($this->societe['StatutCom']>0 ? '1' : '0').'"/>
		<input type="hidden" name="enreg" 			id="enreg" 			value="0"/>
		<input type="hidden" name="ordre_tri" 		id="ordre_tri" 		value=""/>
		<input type="hidden" name="MAJ2010"			id="MAJ2010"		value=""/>
		<input type="hidden" name="w" value="'.$this->w.'"/>
        <input type="hidden" name="s" value="'.$this->societe['ID'].'">

		<!-- /getHtml_DebutFormulaire() -->';

	}
    /**
     * Cloture du formulaire de la page
     */
    function getHtml_FinFormulaire(){?>
        <!-- getHtml_FinFormulaire() -->
        <input type="checkbox" name="check_idp" id="check_idp" style="display:none;" <?if($this->societe['IDPFrame']==1) echo 'checked=checked';?>/>
        </form>
        <!-- /getHtml_FinFormulaire() -->

<?php

    }
    /**
     * Retourne code html du menu permettant au client d'acceder à ses différentes interfaces de gestion
	 * CAT20091006: todo inclure restricted_header.*.php ici car il n'est pas utilisé seul ailleurs
     */
    function getHtml_MenuInterfaces($ecritureDirecte = true){

        //menu des différentes interfaces annonceur
		global $__GLOB__; //utilisé dans restricted_header.inc.... oui c'est moche, mais en voie de rémission

        $SITE_FGCOLOR = $this->SITE_FGCOLOR;
        $SITE_LABEL = $this->SITE_LABEL;
        $SITE_NAME = $this->SITE_NAME;
        $SITE_ID = $this->SITE_ID;
        $TABLE_PUB = $this->TABLE_PUB;
        $s = $this->societe['ID'];
        $statutCom = $this->societe['StatutCom'];
        $page_id = $this->PAGE_RESTRICTED;
        $droit = $this->droit;
        $l = $this->l;
        $w = $this->w;
        include_once("/home/dirind/www/".$SITE_NAME."/scripts/See.inc.php");                        //pour fonction SeeInThis
		if($ecritureDirecte){
			include("/home/dirind/www/".$SITE_NAME."/restricted/restricted_header.inc.php");
			if($this->PAGE_RESTRICTED=="FicheSociete"){
				echo '
	            <!-- getHtml_MenuInterfaces() -->
				<table style="width:635px;">
					<tr>
						<td>
							<p style="line-height:16px;text-align:justify;color:#FFFFFF;">
								'.Translate(1117,$this->l).'
							</p>
						</td>
					</tr>
				</table>
				<!-- /getHtml_MenuInterfaces() -->';
			}
		}
		else{
			include("/home/dirind/www/".$SITE_NAME."/restricted/restricted_header.func.php");
			$return = restricted_header($page_id, $droit, $s, $w, $l);
			if($this->PAGE_RESTRICTED=="FicheSociete"){
				$return.='
	            <!-- getHtml_MenuInterfaces() -->
				<table style="width:635px;">
					<tr>
						<td><p style="line-height:16px;text-align:justify;color:#FFFFFF;">'.Translate(1117,$this->l).'</p></td>
					</tr>
				</table>
				<!-- /getHtml_MenuInterfaces() -->';
			}
			return $return;

		}
    }
    /**
     * Retourne code html des infos: statut - commercial attaché - nombre max de produits - nbPdf - nbPress
     * Cette fonction vient de F S_InfoSoc.func.php, fonction infos_fiche()
     * @param [option=null] $helpzone Objet de la classe note.class.php pour l'ajout des zones d'aide
     */
    function getHtml_InfosFicheDi($helpzone=null){
        $coulStat = $this->tab_colstatut[$this->societe['StatutCom']];
        $statut = $this->StatutCom2Txt[abs($this->societe['StatutCom'])];
        $nbMax = $this->societe['NbProdMaxClient'];
        $nbPdf = $this->NbDePDF;
        $nbPress = $this->NbDePresse;
        $s = $this->societe['ID'];
        $comm = $this->societe['AssoCom'];
        $tech = $this->societe['AssoTech'];
		$droit = $this->droit;
        $l = $this->l;
        $w = $this->w;
		global $user;
		return '
        <!-- getHtml_InfosFicheDi() -->
		'.((isset($helpzone))?'<div '.$helpzone->InTheBalise().' style="postion:relative;margin:1px;">':'').'
        <table border="1" cellpadding="3" style="border-collapse:collapse;background-color:'.$coulStat.';border-color:#C0C0C0;" cellspacing="0">
			<tr>
				<td style="text-align:center;color:#FFFFFF;">'.$statut.'</td>
				<td style="text-align:center;color:#FFFFFF;width:200px;">'.$tech.'&nbsp;/&nbsp;'.$comm.'</td>
				<td style="text-align:center;width:200px;color:#FFFFFF;">
					MAX Prod Client : <input type="text" size="3" name="max_produits" value="'.$nbMax.'" onchange="modif_nbMax(\''.$s.'\',\''.$w.'\',this.value,\''.$nbMax.'\',this,\'Mise à jour du max produit client effectué\',\'Echec du changement du MaxProd Client\');"/>
				</td>
				<td style="width:100px;font-size:11px; padding-left:25px;text-align:left;">
					<a target="_blank" style="text-decoration:none; color:#FFFFFF" href="https://'.make_url_site($l).'/restricted/PDFList.php?s='.$s.'&w='.$w.'&user='.$user.'">Nb PDF : '.$nbPdf.'</a><br/>
				</td>
			</tr>
		</table>
		'.((isset($helpzone))?$helpzone->ferme():'').'
        <!-- /getHtml_InfosFicheDi() -->';
    }

    /**
     * Retourne le nombre de produit online réel d'une société formaté en xhtml,
     * c'est le nombre de produit affiché sur le stand du client, donc quand soc dégradé,
     * on affiche pas forcément le nombre de produits en ligne, il faut qu'il soit inférieur au max autorisé.
     * @return string forme xhtml du nombre de prod
     */
    function getDescriptionNbProd(){
   		$nbproduits=$this->nb_produit_reel_online;
        $result='<span style="font-weight:bold;color:#FFFFFF;">'.$nbproduits.'</span>';
        return $result;
    }
    /**
     * Redéfinie par FicheSociete_droitOn et FicheSociete_droitStag
     */
    function getHtml_cadreAlerte(){

    }
    /**
     * Affiche un message d'alerte indiquant au client qu'il a fait des modifs qui ne sont pas encore validées par di
     */
    function getHtml_cadreAlerteClient(){
        $dpms = $this->dernierProfilModifSociete;
        $dpmp = $this->dernierProfilModifProduit;
        //ne s'affiche que si la société à été modifié par un client, un stagiaire ou un commercial
        if ( (($dpmp!='ON') && ($dpmp!='STAG') && ($dpmp!='')) || (($dpms!='ON') && ($dpms!='STAG') && ($dpms!='')) ){
            ?>
            <!-- getHtml_cadreAlerteClient() -->
            <table style="width:50%;border:2px white solid;">
                <tr>
                    <td style="text-align:center;color:#FFFFFF;"><?=Translate(763,$this->l)?></td>
                </tr>
            </table>
            <br/><br/><br/>
            <!-- /getHtml_cadreAlerteClient() -->
    <?php
        }
    }

	function getHtml_Manufacturer(){
	}

    /**
     * Retourne la petite phrase "listing de vos produits..."
     */
    function getHtml_TitreListe(){
        ?>
        <!-- getHtml_TitreListe() -->
        <br/><br/>
        <table border="0" cellpadding="0" cellspacing="0" style="width:100%;">
            <tr><td style="text-align:left;color:#FFFFFF;font-style:italic;"><?=Translate(475,$this->l)?></td></tr>
        </table>
        <!-- /getHtml_TitreListe() -->
		<?php
    }
    /**
     * Retourne code html présentant le logo de la société
     * Définie pour client
     * Redéfinie DroitOn et stag
     */
    function getHtml_Logo(){
        $id_site = $this->SITE_ID;
        $soc = $this->societe['ID'];
        $type = ($this->modificationsSociete['ModifLogo']==1) ? ('Modification') : ('');
        $langue = $this->l;
        $droit = $this->droit;
        $StatutCom_societe = $this->societe['StatutCom'];
        $interface_di = isVeUser($this->w);
        $langue_mm="";
        $url_image = self::getUrlLogo($id_site, $soc, $type, $langue);
        if(applique_degrade($StatutCom_societe,$interface_di,$droit)) $action = 'popup_degrade();';
        else $action = "ajoute_image('L$soc','logo');";
        ob_start();
        ?>
        <!-- getHtml_Logo() -->
        <table cellpadding="0" cellspacing="0" style="padding-bottom:10px;">
            <tr>
                <td style="width:200px;">&nbsp;</td>
                <td style="text-align:center;vertical-align:middle;">
                    <img name="img_L<?=$soc?>" src="<?=$url_image.'?'.rand(0,100)?>" alt="Changer le logo"/>
                    <div style="font-size:10px;color:#0000FF;cursor:pointer;" onclick="<?=$action?>">[<?=Translate(668,$langue)?>]</div>
                </td>
                <td style="width:200px;text-align:right;">
                    <?=$this->GetHtml_VideoCorporate()?>
                </td>
            </tr>
        </table>
        <!-- /getHtml_Logo() -->
        <?php
        echo ob_get_clean();
    }
    /**
     * @theme Ecrit le code html présentant les videos corporates de la société par langue
     * Redéfinie pour droit=ON
     */
    function GetHtml_VideoCorporate($helpzone=null) {
        $interface_di = isVeUser($this->w);
        ob_start();
        ?>
        <!-- GetHtml_VideoCorporate() -->
        <?php if(isset($helpzone)) echo '<div style="width:130px;height:130px;" '.$helpzone->InTheBalise().' >';?>
        <table cellpadding="0" cellpacing="0" border="0" style="text-align:right;height:125px;">
            <tr>
                <td colspan="2" style="text-align:center;font-size:10px;color:#999999;font-weight:bold;"><?=Translate(1343,$this->l)?></td>
            </tr>
            <?php
            $index = 0;
            foreach (Application::getOrderedLanguages(TRUE) as $langue_cours){
                if(!isset($this->videoCorporate[$langue_cours])|| empty( $this->videoCorporate[$langue_cours]['id'])){
                    $color="#0000FF";$bgcolor="#FFFFFF";
                    $messageVideo = $this->lecteurVideo->getLibelleAction($this->videoCorporate[$langue_cours]['id']);
                    $onClick = $this->lecteurVideo->getOnClick('-1',$this->societe['ID'],$langue_cours,false,false,'corporate');
                }
                else{
                    if($this->videoCorporate[$langue_cours]['statut']=='1'){
                        $color="#FFFFFF";$bgcolor="#0000FF";
                        $messageVideo = $this->lecteurVideo->getLibelleAction($this->videoCorporate[$langue_cours]['id']);
                        $onClick = $this->lecteurVideo->getOnClick($this->videoCorporate[$langue_cours]['id'], $this->societe['ID'], $langue_cours, false, false, 'corporate');
                    }
                    elseif($this->videoCorporate[$langue_cours]['statut']=='0'){
                        $messageVideo = $this->lecteurVideo->getLibelleAction($this->videoCorporate[$langue_cours]['id']);
                        $onClick = $this->lecteurVideo->getOnClick($this->videoCorporate[$langue_cours]['id'], $this->societe['ID'], $langue_cours, false, false, 'corporate');
                        $color="#0000FF";$bgcolor="#FFFFFF";
                    }
                    else{
                        $messageVideo = $this->lecteurVideo->getLibelleAction($this->videoCorporate[$langue_cours]['id']);
                        $onClick = "";
                        $color="#0000FF";$bgcolor="#AAAAFF";
                    }
                }
                if(applique_degrade($this->societe['StatutCom'],$interface_di,$this->droit)){
                    $onClick = ' onclick="popup_degrade();" ';
                }
                ?>
                <tr>
                    <td style="text-align:center;vertical-align:middle;">
                        <img src="http://<?=$this->urlSiteImg?>/images_<?=$this->SITE_ID?>/2ai/flag-<?=$langue_cours?>.gif"/>
                    </td>
                    <td style="text-align:center;">
                        <input  type="button"
                                style="cursor:pointer;width:70px;height:20px;font-size:7pt;border:1px solid #0000FF;background-color:<?=$bgcolor?>;color:<?=$color?>;"
                                id="video_corporate_<?=$langue_cours?>"
                                value="Video-<?=$langue_cours?>"
                                <?=$onClick?>
                                title="<?=$messageVideo?>"/>
                    </td>
                </tr>
                <?php
                $index++;
            }?>
        </table>
        <?php if(isset($helpzone)) echo $helpzone->Ferme();?>
        <!-- /GetHtml_VideoCorporate() -->
        <?php
        echo ob_get_clean();
    }

    /**
     * Retourne code html présentant l'appartenance de la société à un groupe
     * @param [option=null] $helpzone1 Objet de la classe note.class.php pour l'ajout des zones d'aide
     * @param [option=null] $helpzone2 Objet de la classe note.class.php pour l'ajout des zones d'aide
     */
    function getHtml_Groupe( $helpzone1=null, $helpzone2=null ){
        $nom_soc = str_replace('"','&quot;',(stripslashes($this->societe['Nom'])));
        $groupe = str_replace('"','&quot;',(stripslashes($this->societe['Groupe'])));
        $out = '<!-- getHtml_Groupe() -->
                <div '.( isset($helpzone1) ? $helpzone1->InTheBalise() : '').' style="margin-bottom:5px;" align="left">
					<div style="position:relative;float:left;color:blue;width:30%;text-align:right;height:20px;">
                        <strong>'.Translate(111,$this->l).' &nbsp;</strong>
                    </div>
                    <span>
                        <input type="text" value="'.$nom_soc.'" name="nom_societe" id="nom_societe" size="70">
                        <input type="hidden" value="'.$nom_soc.'" id="SVG_nom_societe">
                    </span>
				</div>
                <div '.( isset($helpzone2) ? $helpzone2->InTheBalise() : '').' style="margin-bottom:30px;" align="left">
					<div style="position:relative;float:left;color:blue;width:30%;text-align:right;height:20px;">
                        '.Translate(167,$this->l).' &nbsp;
                    </div>
                    <span>
                        <input type="text" value="'.$groupe.'" name="nom_groupe" id="nom_groupe" size="70">
                        <input type="hidden" value="'.$groupe.'" id="SVG_nom_groupe">
                    </span>
				</div>
                <!-- /getHtml_Groupe() -->';
        echo $out;
        flush();
    }

    /**
     * Retourne code html présentant les remarque associées à cette fiche
     * @param [option=null] $helpzone1 Objet de la classe note.class.php pour l'ajout des zones d'aide
     */
    function getHtml_Remarque( $helpzone1=null ){
        $RemarqueSociete = htmlentities(stripslashes($this->societe['RemarqueSociete']), ENT_COMPAT, PROJECT_CHARSET);
        $out= "
            <!-- getHtml_Remarque() -->
                <div ".( isset($helpzone1) ? $helpzone1->InTheBalise() : '')." style=\"text-align:left; \">
                    <div style='position:relative;float:left;color:blue;width:30%;text-align:right;height:20px;'>
                        &nbsp;
                    </div>
                    <span>Remarques sur la fiche</span><br/>
                    <span >
                        <textarea name='RemarqueSociete' id='RemarqueSociete' cols='69' rows='4'>".$RemarqueSociete."</TEXTAREA>
                        <input type='hidden' value='".$RemarqueSociete."' id='SVG_RemarqueSociete'>
                    </span>
                </div>
                <div style='clear:both'>&nbsp;</div>
            <!-- /getHtml_Remarque() -->";
        echo $out; flush();
    }
    /**
     * Retourne code html representant le lien CAD associé au client
     * Redéfinie âr droit=on
     * @param [option=null] $helpzone1 Objet de la classe note.class.php pour l'ajout des zones d'aide
     */
   function getHtml_LienCad( $helpzone=null ){
        $lienCAD = htmlentities(stripslashes($this->societe['LienCAD']), ENT_COMPAT, PROJECT_CHARSET);
        $out = "
            <!-- getHtml_LienCad() -->
            <div style=\"text-align:center;\" ";
        if (isset($helpzone)) $out.= $helpzone->InTheBalise();
        $out .= " style=\"position:relative;width:700px;\">";
        $out .= "<img src='https://".$this->urlSiteImg."/images_".$this->SITE_ID."/2ai/lien-cad.gif'/>&nbsp;
                <input type='text' id='cad' name='cad' size='90' value='".$lienCAD."'>
                <input type='hidden' value='".$lienCAD."' id='SVG_cad'>
                <img src='https://".$this->urlSiteImg."/images_".$this->SITE_ID."/2ai/loupe.gif' style='cursor:pointer' onclick=\"affiche_lien('cad');\"/>
            </div>
            <!-- /getHtml_LienCad() -->";
        echo $out; flush();
    }

    /**
     * code html du lien pour trier
     * @param [option=null] $helpzone1 Objet de la classe note.class.php pour l'ajout des zones d'aide
     * @param [option=null] $helpzone2 Objet de la classe note.class.php pour l'ajout des zones d'aide
     */
    function getHtml_Tri( $helpzone1=null, $helpzone2=null ){
        $s = $this->societe['ID'];
        $droit = $this->droit;
        $SITE_ID = $this->SITE_ID;
        ?>
        <!-- getHtml_Tri() -->
        <br/><br/>
        <table border="0" cellspacing="5" colspadding="0" style="width:270px;">
            <tr>
                <td align="center">
                    <?php if (isset($helpzone1)) echo '<div '.$helpzone1->InTheBalise().' style="position:relative;width:135px;" >' ?>
                    <font color="#0000FF" style="cursor:pointer" onclick="ordre('<?=$s?>','alpha','<?=$droit?>')">Tri Alphabétique</font>
                    <?php if (isset($helpzone1)) echo $helpzone1->Ferme() ?>
                </td>
            <?php if($SITE_ID == "ne"){?>
                <td align="center">
                    <?php if(isset($helpzone2)) echo '<div '.$helpzone2->InTheBalise().' style="position:relative;width:135px;">';?>
                    <font color="#0000FF" style="cursor:pointer" onclick="ordre('<?=$s?>','longueur','<?=$droit?>')">Tri Longueurs</font>
                    <?php if(isset($helpzone2)) echo $helpzone2->Ferme();?>
                </td>
            <?php }?>
            </tr>
        </table>
        <!-- /getHtml_Tri() -->
        <?php
    }

    /**
     * Affiche le code HTML de la photo
     * redéfinie par FicheSocieteClient
     */
    function getHtml_PhotoProduit($id_prod){
        if($this->chrono) $this->chrono->marque("debut de getHtml_PhotoProduit($id_prod)");
        $id_site = $this->SITE_ID;
        $date_crea = $this->produits[$id_prod]['DateCrea'];
        $date_maj = $this->produits[$id_prod]['DateMAJ'];
        $mod = $this->modificationsProduits[$id_prod]['ModifImage'];
        $type = 'Modification';
        $langue = $this->l;
        $droit = $this->droit;?>
        <table border="0" cellpadding="0" cellspacing="0">
            <tr>
                <td style="width:1px;height:1px"><img border="0" src="http://<?=$this->urlSiteImg?>/images_<?=$id_site?>/2ai/c-1.gif" alt=""/></td>
                <td style="background-image:url(http://<?=$this->urlSiteImg?>/images_<?=$id_site?>/2ai/c-2.gif)" style="width:150px;"></td>
                <td style="width:1px;height:1px"><img border="0" src="http://<?=$this->urlSiteImg?>/images_<?=$id_site?>/2ai/c-3.gif" alt=""/></td>
            </tr>
            <tr style="height:150px;">
                <td style="background-image:url(http://<?=$this->urlSiteImg?>/images_<?=$id_site?>/2ai/c-8.gif)"></td>
                <td style="text-align:center;vertical-align:middle;width:150px;">
                <?php
                if($this->chrono) $this->chrono->marque("etape 1 de getHtml_PhotoProduit($id_prod)");
                $url_image = $this->getUrlImageProduit($id_prod);
                if($this->chrono) $this->chrono->marque("etape 2 de getHtml_PhotoProduit($id_prod)");
                $alt = 'alt="'.$id_prod.' -Créa '.$date_crea.' - MAJ '.$date_maj.'"';

                $onClick = 'onclick="change_produit('.$id_prod.',\'photo\');"';
                $oncontextmenu = 'oncontextmenu="if(typeof(MenuDroitdisplayMenu)!=\'undefine\') MenuDroitdisplayMenu(this);return false;"';

                ?>
                <img border="0" <?=$alt?> id="img_<?=$id_prod?>" name="img_<?=$id_prod?>" src='<?=$url_image?>?<?=rand(0,100)?>' style="cursor:pointer;" <?=$onClick?> <?=$oncontextmenu?> />
                <div>
                    <?=afficheNewProduct($this->produits[$id_prod]['NewProduct'],$this->l,$this->SITE_ID);?>
                </div>
                <?php if($this->chrono) $this->chrono->marque("etape 3 de getHtml_PhotoProduit($id_prod)");?>
                </td>
                <td style="background-image: url(http://<?=$this->urlSiteImg?>/images_<?=$id_site?>/2ai/c-4.gif)"></td>
            </tr>
            <tr>
                <td style="width:1px;height:1px"><img border="0" src="http://<?=$this->urlSiteImg?>/images_<?=$id_site?>/2ai/c-7.gif" alt=""/></td>
                <td style="background-image: url(http://<?=$this->urlSiteImg?>/images_<?=$id_site?>/2ai/c-6.gif)"></td>
                <td style="width:1px;height:1px"><img border="0" src="http://<?=$this->urlSiteImg?>/images_<?=$id_site?>/2ai/c-5.gif" alt=""/></td>
            </tr>

        </table>
        <?php if($this->chrono) $this->chrono->marque("fin de getHtml_PhotoProduit($id_prod)");
    }

    /**
     * Retourne code html du lien permettant d'ajouter un nouveau produit
     * @param [option=null] $helpzone Objet de la classe note.class.php pour l'ajout des zones d'aide
     */
    function getHtml_RajouterProduit( $helpzone=null ){
        ?>
        <!-- getHtml_RajouterProduit() -->
        <table border="0" cellpadding="0" cellspacing="0" style="width:100%;">
            <tr>
                <td style="text-align:center;background-color:#F8F8F8;"><br/>
                    <?php if(isset($helpzone)) echo '<div '.$helpzone->InTheBalise().' style="position:relative;width:400px;" >';?>
                    <input type="button" name="suppr" value="<?=Translate(672,$this->l)?>" onclick="<?=(applique_degrade($this->societe['StatutCom'],isVeUser($this->w),$this->droit))?'popup_degrade()':'ajout_produit(1)'?>;" style="cursor:pointer;font-weight:bold;font-size:14px;"/>
                    <?php if(isset($helpzone)) echo $helpzone->Ferme();?>
                    <br/><br/>
                </td>
            </tr>
        </table>
        <!-- /getHtml_RajouterProduit() -->
        <?php
    }

    /**
     * Retourne code html affichant la signature du service technique de DI
     * Redéfinie (vidé) dans Droit DI et Droit ON
     */
    function getHtml_SignatureTechnique(){

        $SocieteAssoCom = $this->societe['AssoTech'];
        $SocieteAssoTech = $this->societe['AssoCom'];
        $s = $this->societe['ID'];
        $w = $this->w;
        $id_site = $this->SITE_ID;
        $width=770;

        $signature_commercial = recup_signature($SocieteAssoCom,$s,$w,$_POST,$_GET,$id_site);
        $signature_technique = recup_signature($SocieteAssoTech,$s,$w,$_POST,$_GET,$id_site);

        $out = '
        <!-- getHtml_SignatureTechnique() -->
        <br/><br/>
        <table style="width:'.$width.';" border="0" cellspacing="0" cellpadding="5" align="center">';

        if($signature_commercial && $signature_technique || true){
            $out.= '
            <tr>
                <td align="left"><font color="#FFFFFF" size="2" align="left"><i>'.Translate(535).'</i></font></td>
                <td style="width:10px;"></td>
                <td align="left"><font color="#FFFFFF" size="2" align="left"><i>'.Translate(977).'</i></font></td>
            </tr>
            <tr valign="top">
                <td align="center">
                    <div id="divContactComm">
                        <br/>'.$signature_technique.'<br/><br/>
                    </div>
                </td>
                <td style="width:10px"></td>
                <td align="center">
                    <div id="divContactPress">
                        <br/>'.$signature_commercial.'<br/><br/>
                    </div>
                </td>';
        }else{
            $out.= '
            <tr>
                <td align="center" style="background-color:#FFFFFF;">
                    <font color="#000000" size="2">
                    <br/>
                    '.$signature_commercial.$signature_technique.'
                    <br/><br/>
                    </font>
                </td>';
        }
        $out.= '
            </tr>
        </table>
        <br/>
        <!-- /getHtml_SignatureTechnique() -->';
        return $out;
    }

    /**
     * Retourne code html affichant la signature du service technique
     */
    function getViewBackOfficeHtml_SignatureTechnique(){
        $SocieteAssoTech = $this->societe['AssoTech'];
        $SocieteAssoCom = $this->societe['AssoCom'];
        $s = $this->societe['ID'];
        $w = $this->w;
        $id_site = $this->SITE_ID;
        $signature_commercial = recup_signature($SocieteAssoCom,$s,$w,$_POST,$_GET,$id_site);
        $signature_technique = recup_signature($SocieteAssoTech,$s,$w,$_POST,$_GET,$id_site);
        ob_start();?>
        <!-- getViewBackOfficeHtml_SignatureTechnique() -->
        <ul id="signature">
        	<li>
        		<h4><?=Translate(535)?></h4>
            	<div id="divContactComm">
                        	<div>
                        		<?=$signature_commercial?>
                        	</div>
                </div>
        	</li>
        	<li>
        		<h4><?=Translate(977)?></h4>
        		<div id="divContactPress">
                    	<div>
                    		<?=$signature_technique?>
                    	</div>
                </div>
        	</li>
        </ul>
        <!-- /getViewBackOfficeHtml_SignatureTechnique() -->
        <?php
        return ob_get_clean();
    }

	/**
	 * Retourne code html permettant de faire des recherche sur le nom de la societe sur overture et google
	 * @param [option=null] $helpz1... Objet de la classe note.class.php pour l'ajout des zones d'aide
	 */
	function getHtml_TestNomSociete( $helpz1=null, $helpz2=null, $helpz3=null, $helpz4=null, $helpz5=null, $helpz6=null){
        return '
        <!-- getHtml_TestNomSociete() -->
        <a name="gestion_kws" class="titre">Gestion des KWRef</a><br/><br/>
		'.((isset($helpz6))?'<div '.$helpz6->InThebalise().' style="position:relative;text-align:center;width:300px;">':'').'
			<a href="http://www.google.fr/search?hl=fr&q=%22'.urlencode($this->societe['Nom']).'%22&meta=" target="_blank">'.$this->societe['Nom'].' sur Google</a>
		'.((isset($helpz6))?$helpz6->Ferme():'').'
		<br/>
        <!-- getHtml_TestNomSociete() -->';
	}
	/**
	 * Retourne code html des formulaires permettant d'effectuer une recherche sur overture
	 */
    function getHtml_TestNomSociete_Formulaires(){
		return '
		<form action="http://inventory.overture.com/d/searchinventory/suggestion/" method="post" target="_blank" id="overtureEn">
			<input type="hidden" name="mkt" value="en" /> <input type="hidden" name="lang" value="en_EN" />
			<input type="text" style="display:none" name="term" size="20" value="'.htmlspecialchars($this->societe['Nom'], ENT_QUOTES, PROJECT_CHARSET).'" />
		</form>
		<form action="http://inventory.fr.overture.com/d/searchinventory/suggestion/" method="post" target="_blank" id="overtureFr">
			<input type="hidden" name="mkt" value="fr" /> <input type="hidden" name="lang" value="fr_FR" />
			<input type="text" style="display:none" name="term" size="20" value="'.htmlspecialchars($this->societe['Nom'], ENT_QUOTES, PROJECT_CHARSET).'" />
		</form>
		<form action="http://inventory.de.overture.com/d/searchinventory/suggestion/" method="post" target="_blank" id="overtureDe">
			<input type="hidden" name="mkt" value="de" /> <input type="hidden" name="lang" value="de_DE" />
			<input type="text" style="display:none" name="term" size="20" value="'.htmlspecialchars($this->societe['Nom'], ENT_QUOTES, PROJECT_CHARSET).'" />
		</form>
		<form action="http://inventory.it.overture.com/d/searchinventory/suggestion/" method="post" target="_blank" id="overtureIt">
			<input type="hidden" name="mkt" value="it" /> <input type="hidden" name="lang" value="it_IT" />
			<input type="text" style="display:none" name="term" size="20" value="'.htmlspecialchars($this->societe['Nom'], ENT_QUOTES, PROJECT_CHARSET).'" />
		</form>
		<form action="http://inventory.es.overture.com/d/searchinventory/suggestion/" method="post" target="_blank" id="overtureEs">
			<input type="hidden" name="mkt" value="es" /> <input type="hidden" name="lang" value="es_ES" />
			<input type="text" style="display:none" name="term" size="20" value="'.htmlspecialchars($this->societe['Nom'], ENT_QUOTES, PROJECT_CHARSET).'" />
		</form>';
	}
    /**
     * Retourne code html affichant les kwref associés aux kw de la fiche
     * Redéfinie (à vide) par Client
     * Redéfinie par Droit DI
     * @param [option=null] $helpzone Objet de la classe note.class.php pour l'ajout des zones d'aide
     */
    function getHtml_RecapKwRef( $helpzone=null ){
		$KWRefList = $this->getKWRefListWithGoogleRank();
		$maxWordsCount = 0;
		foreach(Application::getAllLanguage() as $lang) {
			if(count($KWRefList[$lang]) > $maxWordsCount){
				$maxWordsCount = count($KWRefList[$lang]);
			}
		}
		$out='
        <!-- getHtml_RecapKwRef() abs-->
        <br />
        <div id="gestion_kws" style="visibility:visible">
        <div '.((isset($helpzone))?$helpzone->InTheBalise():'').' style="margin-left:10px;margin-right:10px;position:relative;">
			<table id="KWRefArray">
				<tr>';
		foreach(Application::getAllLanguage() as $lang) {
			$out.='
				<th class="kwrPos">GG</th>
				<th class="kwrWord"><img src="/images_'.$this->SITE_ID.'/2ai/flag-'.$lang.'.gif" alt="'.$lang.'"/></th>';
		}
		$out.='
				</tr>';
		for($i=0; $i<$maxWordsCount; $i++) {
			$out.='
				<tr>';
			foreach(Application::getAllLanguage() as $lang) {
				$kwref = array_shift($KWRefList[$lang]);
				if(is_null($kwref)){
					$kwref = array('pos' => '', 'Word' => '&nbsp;', 'cssClass' => '');
				}
				$out.='
                        <td class="kwrPos '.$kwref['cssClass'].'">'.((mb_strlen($kwref['pos'], PROJECT_CHARSET) == 0)?'&nbsp;':'<a href="http://www.google.'.$this->langToDom[$lang].'/search?hl='.$lang.'&q=' . mb_strtolower(str_replace(' ', '+', $kwref['Word']), PROJECT_CHARSET) . '" onclick="window.open(this.href); return false;">'.$kwref['pos'].'</a>').'</td>
					<td id="KWRef_'.$kwref['ID'].'_'.$lang.'" class="kwrWord '.$kwref['cssClass'].(mb_strlen($kwref['cssClass'], PROJECT_CHARSET) ? ' clickNcopy' : '' ).'">'.$kwref['Word'].'</td>';
			}
			$out.='
				</tr>';
		}
		if (array_key_exists('NC',$KWRefList) && is_array($KWRefList['NC'])) {
			foreach($KWRefList['NC'] as $kwref) {
				$out.='
				<tr>';
				foreach(Application::getAllLanguage() as $lang) {
					if(mb_strpos($kwref[$lang], '§', 0, PROJECT_CHARSET) === false) {
						$out.='
					<td class="kwrPos '.$kwref['cssClass'].'">'.((mb_strlen($kwref['pos'], PROJECT_CHARSET) == 0)?'&nbsp;':'<a href="http://www.google.'.$this->langToDom[$lang].'/search?hl='.$lang.'&q=' . mb_strtolower(str_replace(' ', '+', $kwref['Word']), PROJECT_CHARSET) . '" onclick="window.open(this.href); return false;">'.$kwref['pos'].'</a>').'</td>
					<td id="KWRef_'.$kwref['ID'].'_'.$lang.'" class="kwrWord clickNcopy">'.$kwref['Word'].'</td>';
					}
					else {
						$out.='
					<td class="kwrPos">&nbsp;</td>
					<td class="kwrWord" style="background-color: #FFFFFF;">&nbsp;</td>';
					}
				}
				$out.='
				</tr>';
			}
		}
		if (array_key_exists('Null',$KWRefList) && is_array($KWRefList['Null'])) {
			foreach($KWRefList['Null'] as $kwref) {
				$out.='
				<tr class="none">';
				foreach(Application::getAllLanguage() as $lang) {
					if(mb_strpos($kwref[$lang], '§', 0, PROJECT_CHARSET) === false) {
						$out.='
					<td class="kwrPos"><a href="http://www.google.'.$this->langToDom[$lang].'/search?hl='.$lang.'&q=' . mb_strtolower(str_replace(' ', '+', $kwref[$lang]), PROJECT_CHARSET) . '" onclick="window.open(this.href); return false;">-</a></td>
					<td id="KWRef_'.$kwref['ID'].'_'.$lang.'" class="kwrWord '.$kwref['cssClass'].(mb_strlen($kwref['cssClass'], PROJECT_CHARSET) ? ' clickNcopy' : '' ).'">'.$kwref[$lang].'</td>';
					}
					else {
						$out.='
					<td class="kwrPos">&nbsp;</td>
					<td class="kwrWord" style="background-color: #FFFFFF;">&nbsp;</td>';
					}
				}
				$out.='
				</tr>';
			}
		}
		$out.='
			</table>';
		$obj = array();
		foreach($this->langToDom as $lg => $dom) {
			$obj[] = $lg.': "'.$dom.'"';
		}
		$obj = '{ '.implode(', ', $obj).' }';
		$out.='
			<script type="text/javascript">
				//<![CDATA[
				var lg2dom = '.$obj.';
				if(window.clipboardData) {
					$(\'.clickNcopy\').css(\'cursor\', \'pointer\').attr(\'title\', \'Click to copy to clipboard with google search link\').click(function(elem) {
						var hl = $(this).attr(\'id\').match(/[a-z]{2}$/i).shift();
						var get = {
							hl: hl,
							q: $(this).text()
						}
						var url = \'http://www.google.\' + lg2dom[get.hl] + \'/search?\' + $.param(get).toLowerCase();
						var copytext = $(this).text() + \' : \' + url;
						window.clipboardData.setData(\'Text\', copytext);
					});
				}
				//]]>
			</script>
			</div>
        </div>
        <!-- getHtml_RecapKwRef() -->';
		return $out;
	}
    /**
     * Retourne code html présentant code html injecté par DI
     * @param [option=null] $helpzone... Objet de la classe note.class.php pour l'ajout des zones d'aide
     */
    function getHtml_CodeHtmlDi( $helpzone=null ){?>
        <!-- getHtml_CodeHtmlDi() -->
        <a name="htms"></a>
        <div class="titre">Code HTML VirtualExpo</div><br />
        <div <?php if (isset($helpzone)) echo $helpzone->InTheBalise(); ?> style="width:70%;position:relative;">
        <table border="0">
            <tr>
                <td colspan="3" align="center">
                    <font color="#C0C0CA"><i><?=getSpecialCharacters()?></i></font>
                </td>
            </tr>
            <tr>
                <td colspan="3" align="center">
                <font color="#C0C0CA"><i>&lt;a href=http://www.xxxx.com target=_blank&gt;www.xxxx.com&lt;/a&gt;</i></font>
                </td>
            </tr>
            <?php foreach ($this->tab_langues as $langue_cours){?>
            <tr>
                <td style="text-align:center;width:24px;">
                    <img src="http://<?=$this->urlSiteImg?>/images_<?=$this->SITE_ID?>/2ai/flag-<?=$langue_cours?>.gif"/>
                </td>
                <td align="left">
                    <textarea cols="110" rows="5" name="lien_<?=$langue_cours?>" class="text_<?=$langue_cours?>">
                        <?=$this->societe['Lien'.$langue_cours]?>
                    </textarea>
                </td>
            </tr>
            <?php } ?>
        </table>
        </div>
        <!-- /getHtml_CodeHtmlDi() -->
        <?php
    }


    /**
     * Retourne code html présentant les infos générales sur la fiche (contact, asso commerciale, etc...)
     * @param [option=null] $helpz1... Objet de la classe note.class.php pour l'ajout des zones d'aide
     */
    function getHtml_InfoFiche( $helpz1=null, $helpz2=null, $helpz3=null ){
        // @popmodif OCL 24.07.2007: Le contact fiche est maintenant le contact par défaut
        // de la table Annonceur récupéré lors de l'initialisation (initFromBdd) par la fonction
        // getDefaultContactInfo de FSProperty.php.
        $contact                = $this->societe['ContactDefautFullName'];
        $mail                   = $this->societe['ContactDefautEmail'];
        $format_du_mail         = $this->societe['ContactDefautMailFormat'];
        $exc_mail               = $this->societe['ContactPresseExcluMailing'];
        $tel                    = $this->societe['ContactPresseTelephone'];
        $comm                   = $this->societe['AssoCom'];
        $coef                   = $this->societe['Coef'];
        $modif                  = $this->societe['Derniere_Modif'];
        $IDPFrame               = $this->societe['IDPFrame'];
        $verrouillageSuggestion = $this->societe['verrouillageSuggestion'];
        $SITE_ID                = $this->SITE_ID;
        $SITE_NAME              = $this->SITE_NAME;
        ?>
        <!-- getHtml_InfoFiche() -->
        <div class="titre">Info fiche</div><br />
        <div <?php if (isset($helpz1)) echo $helpz1->InTheBalise(); ?> style="width:60%;position:relative;">
        <table border="0" style="width:700px;">
            <tr>
                <td style="text-align:center;width:100%;">
                    <table border="1" style="border-collapse:collapse;border-color:#000000;width:100%;">
                        <tr>
                            <td style="width:60%;" class="titre_info"><font size="2">Contact fiche&nbsp;</font></td>
                            <td style="width:40%;text-align:left;"><font size="2">&nbsp;&nbsp;<?=$contact?></font></td>
                        </tr>
                        <tr>
                            <td style="width:60%;" class="titre_info"><font size="2">mail&nbsp;</font></td>
                            <td style="width:40%;text-align:left;"><font size="2">&nbsp;&nbsp;<?=$mail?></font></td>
                        </tr>
                        <tr>
                            <td style="width:60%;" class="titre_info"><font size="2">format du mail&nbsp;</font></td>
                            <td style="width:40%;text-align:left;"><font size="2">&nbsp;&nbsp;<?=$format_du_mail?></font></td>
                        </tr>
                        <tr>
                            <td style="width:60%;" class="titre_info"><font size="2">exclure des mailing&nbsp;</font></td>
                            <td style="width:40%;text-align:left;"><font size="2">&nbsp;&nbsp;<?=($exc_mail==0)?"NON":"OUI"?></font></td>
                        </tr>
                        <tr>
                            <td style="width:60%;" class="titre_info"><font size="2">Téléphone&nbsp;</font></td>
                            <td style="width:40%;text-align:left;"><font size="2">&nbsp;&nbsp;<?=$tel?></font></td>
                        </tr>
                        <tr>
                            <td style="width:60%;" class="titre_info"><font size="2">Asso Commercial&nbsp;</font></td>
                            <td style="width:40%;text-align:left;"><font size="2">&nbsp;&nbsp;<?=$comm?></font></td>
                        </tr>
                        <tr>
                            <td style="width:60%;" class="titre_info"><font size="2">Coef d'importance&nbsp;</font></td>
                            <td style="width:40%;text-align:left;"><font size="2">&nbsp;&nbsp;<?=$coef?></font></td>
                        </tr>
                        <tr>
                            <td style="width:60%;" class="titre_info"><font size="2">Date dernière modif&nbsp;</font></td>
                            <td style="width:40%;text-align:left;"><font size="2">&nbsp;&nbsp;<?php echo($modif); ?></font></td>
                        </tr>
                        <tr>
                            <td style="width:60%;" class="titre_info">
                                <font size="2">Ouverture IDP + presse dans popup avec Frame <?= $SITE_ID ?>&nbsp;</font>
                            </td>
                            <td style="width:40%;">
                                <div <?php if (isset($helpz3)) echo $helpz3->InTheBalise(); ?> style="position:relative;text-align:left;">
                                &nbsp;&nbsp;<input type="checkbox" value="1" id="IDPFrame" name="IDPFrame" <?=$IDPFrame?'checked="checked"':false?>/>
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <td style="width:60%;" class="titre_info">
                               Bloquer la suggestion des KW pour les non abonnés&nbsp;<br/>
                               (suggestion toujours autorisée pour les Abonnés)&nbsp;
                            </td>
                            <td style="width:40%;text-align:left;">
                                &nbsp;&nbsp;<input type="checkbox" value="1" id="verrouillageSuggestion" name="verrouillageSuggestion" <?=$verrouillageSuggestion?'checked="checked"':false?>/>
                            </td>
                        </tr>
                    </table>
                </td>
            </tr>
        </table>
        </div>
        <!-- /getHtml_InfoFiche() -->
        <?php
    }

    /**
     * Retourne code html du bouton permettant de supprimer la fiche produit de la société
     * @param [option=null] $helpzone... Objet de la classe note.class.php pour l'ajout des zones d'aide
     */
    function getHtml_SuppFiche( $helpzone=null ){
		echo '<br/><br/><br/>'; //ticket #2280
    }

    ////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
    //                                                     FONCTIONS UTLITAIRES
    ////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
    /**
     * Trace la valeur de l'objet
     */
    function toString(){
		$curs = "style='cursor:pointer'";
		$out = '
		<b><h1>Présentation de la société '.$this->societe['ID'].'</h1></b>
		<b>/////////////////////////VARIABLE DE CLASSE/////////////////////////////////////</b><br/>';
		foreach($this as $k=>$v){
			if (!is_array($v)) {
				$out.='
		<b>$this->'.$k.' = </b>'.$v.'<br/>';
			}
		}
        $out.='
		<b>$this->paramDocDevisOu =<br/>';
		if ($this->paramDocDevisOu){
			foreach($this->paramDocDevisOu as $k1=>$v1){
				$out.='
		<div style="width:50px;float:left">&nbsp;</div>'.$k1.'=>'.$v1.'<br/>';
			}
		}
		$c = (count($this->societeAvantModif)==0) ? ('') : ($curs);
		$out.= '
		<br/><b>//////////////////////////SOCIETE////////////////////////////////////</b><br/>
		<div onclick="document.getElementById(\'societeAvantModif\').style.display=\'\';" '.$c.'>
			<b>$this->societe avant modification :</b>
		</div>
		<div id="societeAvantModif" style="display:none" onclick="this.style.display=\'none\';">----------------------------------------------------<br/>';
		foreach($this->societeAvantModif as $c=>$v){
			$out.= '
			- '.$c.' = '.$v.'<br/>';
		}
		$c = (count($this->modificationsSociete)==0) ? ('') : ($curs);
        $out.= '
        </div>
		<div onclick="document.getElementById(\'modificationsSociete\').style.display=\'\';" '.$c.'>
			<b>$this->modificationsSociete :</b>
		</div>
		<div id="modificationsSociete" style="display:none;" onclick="this.style.display=\'none\';">----------------------------------------------------<br/>';
		foreach($this->modificationsSociete as $c=>$v){
			$out.= '
			- '.$c.' = '.$v.'<br/>';
		}
		$c = (count($this->societe)==0) ? ('') : ($curs);
		$out.= "</div>\n";
		$out.= "<div onclick=\"document.getElementById('societe').style.display=''\" $c>\n";
		$out.= "<b>\$this->societe apres modification:</b>\n</div>\n";
		$out.= "<div id='societe' style=\"display:none\" onclick=\"this.style.display='none'\">\n";
		$out.="----------------------------------------------------<br/>\n";
		foreach($this->societe as $c=>$v){
			$out.= '
			- '.$c.' = '.$v.'<br/>';
		}
		$out.= "</div>\n";
		$out.= "<br/><b>///////////////////////////PRODUIT///////////////////////////////////</b><br/>\n";
		$c = (count($this->produitsAvantModif)==0) ? ('') : ($curs);
		$out.= "<div onclick=\"document.getElementById('produitsAvantModif').style.display=''\" $c>\n";
		$out.= "<b>\$this->produitsAvantModif:</b>\n</div>";
		$out.= "<div id='produitsAvantModif' style=\"display:none\" onclick=\"this.style.display='none'\">\n";
		$out.="----------------------------------------------------<br/>\n";
		foreach($this->produitsAvantModif as $produit){
			foreach($produit as $c=>$v){
				if($c=='ID'){
					$out.="<br/><hr><br/>\n";
				}
				$out.= "    - $c = $v<br/>\n";
			}
		}
		$out.= "</div>\n";
		$c = (count($this->modificationsProduits)==0) ? ('') : ($curs);
		$out.= "<div onclick=\"document.getElementById('modificationsProduits').style.display=''\" $c>";
		$out.= "\n<b>\$this->modifications produits:</b></div>\n";
		$out.= "<div id='modificationsProduits' style=\"display:none\" onclick=\"this.style.display='none'\">\n";
		$out.="----------------------------------------------------<br/>\n";
		foreach($this->modificationsProduits as $modificationProduit){
			foreach($modificationProduit as $c=>$v){
				if($c=='ID'){
					$out.="<br/><hr><br/>\n";
				}
				$out.= "- $c = $v<br/>\n";
			}
		}
		$out.= "</div>\n";
		$c = (count($this->produits)==0) ? ('') : ($curs);
		$out.= "<div onclick=\"document.getElementById('produits').style.display=''\" $c>\n";
		$out.= "<b>\$this->produits:</b>\n</div>\n";
		$out.= "<div id='produits' style=\"display:none\" onclick=\"this.style.display='none'\">\n";
		$out.="----------------------------------------------------<br/>\n";
		foreach($this->produits as $produit){
			foreach($produit as $c=>$v){
				if($c=='ID'){
					$out.="<br/><hr><br/>\n";
				}
				$out.= "- $c = $v<br/>\n";
			}
		}
		$out.= "</div>\n";
		return $out;
    }
	/**
	 * Verify that size of a picture > 600px x 600px
	 * @param string $urlImage Url of picture to verify
	 */
	function isAssezGrande($urlImage){
		$isAssezGrande = true; // no red border for empty images > no red border by default
		//When we do a getimagesize => we do an access at internal server.
		//It's better to access at file.
		if( file_exists( $urlImage ) ) {
			$pattern = '/images.*/';
			$matches=array();
			if (preg_match($pattern, $urlImage, $matches)){
				$urlImage="../".$matches[0];
			}
			//remove the ?r='.rand(0,10000)
			$pos = mb_strpos($urlImage, "?r=", 0, PROJECT_CHARSET);
			if ($pos != false) {
				$urlImage = mb_substr($urlImage, 0, $pos, PROJECT_CHARSET);
			}
			if( $dim = @getimagesize($urlImage) ) {
				$x = $dim[0];
				$y = $dim[1];
				if( ($x<600) && ($y<600) ){
					$isAssezGrande = false;
				}
			}
		}
		return $isAssezGrande;
	}

    function getUrlImageProduit($id_prod, $rep = 'p'){
        $id_site       = $this->SITE_ID;
        $bClassProduct = new BClassProduct($id_prod);

        try {
            $imageBean = $bClassProduct->getMainPicture($rep);
            $url_image = LibUrl::getUrlBackOfficeProductPicture($imageBean);
        } catch (Exception $e) {
            $url_image = LibUrl::getNoImageFileUrl($rep);
        }
        return $url_image;
    }
    ////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
    //                                                     FONCTIONS IMPORTEES
    ////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
    /**
    * Crée la phrase de statut du client
    * @param $_TEST = 1 si en version test 0 sinon
    * @param $tab_data = données en version test
    * @return string $phrase = phrase a afficher selon le statut
    */
    function phrase_statut($_TEST=0,$tab_data=array()){
        if($_TEST){
            $statut = $tab_data["statutcom"];
            $l = $tab_data["langue"];
            $nb_prod_abo = $tab_data["nbProdAbo"];
            $nb_prod_offert = $tab_data["nbProdOffert"];
            $date_fin_abo = $tab_data["dateFinAbo"];
        }
        else{
            $statut = $this->societe['StatutCom'];
            $nb_prod_abo = $this->societe['NbdeProdAbo'];
            $nb_prod_offert = $this->societe['NbdeProdOffert'];
            $date_fin_abo = $this->societe['DateFinAbo'];
            $l = $this->l;
        }
        $phrase = Translate(694,$l);
        $trad_2 = "<br /><b>".Translate($this->tab_translate_statut[$statut],$l)."</b>";
        if(preg_match("/§NbProd§/",$trad_2)) $date = $date_fin_abo;
        else $date = "";
        if(!($date_fin_abo == "0000-00-00" && $nb_prod_abo == 0 && abs($statut) == 3)){
            $phrase .= str_replace("§NbProd§",$nb_prod_abo,$trad_2);
            $phrase .= " ".$date;
        }
        return $phrase;
    }
    /**
     * Permet de setupper la langue indépendamment de ce que contient la variable globale $l
     * @author Jeff
     */
    function setLangue($l){
        $this->l=$l;
    }
    /**
     * teste l'existance du logo demandé, et fourni l'url d'une image de remplacement si aucune
     * des deux versions (modif et pas modif) n'est présente
     */
    public static function getUrlLogo($id_site, $soc, $type, $langue){
		global $l;
		//si le logo est modifié : affiche le logo modifié s'il existe et une image particuliere sinon
		if(file_exists('../images_'.$id_site.'/logo-p/L'.$soc.$type.'.gif')){
			$url_image = 'https://'.make_url_site($l).'/images_'.$id_site.'/logo-p/L'.$soc.$type.'.gif';
		}
		elseif(file_exists('../images_'.$id_site.'/logo-p/L'.$soc.'.gif')){
			$url_image = 'https://'.make_url_site($l).'/images_'.$id_site.'/logo-p/L'.$soc.'.gif';
		}
		else{
			$url_image = 'https://'.make_url_site($l).'/images_'.$id_site.'/2ai/ls-'.$langue.'.gif';
		}
		return $url_image;
	}
    /**
     * Retourne le StatutCom de la société parce qu'on l'a pas à tous les coups
     * dans la page et que ça peut être utile
     * @return int StatutCom de la société
     */
    function getStatutCom(){
        return $this->societe["StatutCom"];
    }

    public static function getHtml_newProd($id_prod){
        global $SITE_NAME;
        $today = date("Y-m-d");
        $tools = new OutilsDeModification();
        $s = $tools->getChampsProduitActualise($id_prod, 'RefSociete');
        $newProduct = htmlentities($tools->getChampsProduitActualise($id_prod, 'NewProduct'), ENT_COMPAT, PROJECT_CHARSET);
        $onclick = 'document.getElementById(\'newProduct_'.$id_prod.'\').value = \''.$today.'\';enregistreDirectConfirm(document.getElementById(\'newProduct_'.$id_prod.'\'),\'NewProduct\',\''.$s.'\',\''.$id_prod.'\',\''.stripslashes($newProduct).'\');';
        $html = '
            New :
            <input  type="text"
                    size="12"
                    name="newProduct_'.$id_prod.'"
                    id="newProduct_'.$id_prod.'"
                    value="'.stripslashes($newProduct).'"
                    onblur="enregistreDirectConfirm(this,\'NewProduct\',\''.$s.'\',\''.$id_prod.'\',\''.stripslashes($newProduct).'\');"
                    style="text-align:center;"/>
            <a style="color:#0000FF;cursor: pointer;" onclick="'.$onclick.'">day</a>';
        return $html;
    }

    /**
     * Retourne le contenu du champ URLSalon de la table Annonceurs
     * PBL ALTER TABLE `Annonceurs` ADD `URLSalon` VARCHAR( 255 ) NULL ; ALTER TABLE `Annonceurs` ADD `DateURLSalon` DATETIME NULL ;
     * @return string
     */
    function getURLSalon() {
            $sql = "SELECT
                        URLSalon
                    FROM
                        " . Application::getContextBean()->getPrefixDatabaseData() . ".Annonceurs
                    WHERE
                        RefFiche = ".$this->societe['ID'];

            $res = mysql_load_balanced_query($sql);
            $row = mysql_fetch_assoc($res);

            return($row['URLSalon']);
    }
        /**
     * Retourne le contenu du champ URLNews de la table Annonceurs
     * PBL ALTER TABLE `Annonceurs` ADD `URLNews` VARCHAR( 255 ) NULL ; ALTER TABLE `Annonceurs` ADD `DateURLNews` DATETIME NULL ;
     * @return string
     */
    function getURLNews() {
            $sql = "SELECT
                        URLNews
                    FROM
                        " . Application::getContextBean()->getPrefixDatabaseData() . ".Annonceurs
                    WHERE
                        RefFiche = ".$this->societe['ID'];

            $res = mysql_load_balanced_query($sql);
            $row = mysql_fetch_assoc($res);

            return($row['URLNews']);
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
        $result = mysql_load_balanced_query($query);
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
                    '.implode(', ', $sqlKWRefSgList).',
                    KwrefPosition.kwref AS Word,
                    KwrefPosition.kwrefPositionOnGoogle AS pos,
                    KwrefPosition.kwrefLanguage
                FROM
                    KWRef
                INNER JOIN ScenarioKwRef
                    ON ScenarioKwRef.kwRefId = KWRef.ID
                INNER JOIN
                    DefinitionLight ON ScenarioKwRef.scenarioId = DefinitionLight.scenarioId
                INNER JOIN
                    Produit ON Produit.scenarioId = DefinitionLight.scenarioId
                LEFT JOIN common.KwrefPosition
                	ON common.KwrefPosition.kwrefId = KWRef.ID
                INNER JOIN common.Site cs
                	ON common.KwrefPosition.siteId = cs.id
                WHERE
                    Produit.RefSociete = '.$this->societe['ID'].'
                    AND Produit.VisibleEnLigne != 0
                    AND DefinitionLight.id != 0
                    AND cs.name = \''. Application::getSiteId().'\'
            UNION ALL
                SELECT
                    KWRef.ID,
                    '.implode(', ', $sqlKWRefSgList).',
                    KwrefPosition.kwref AS Word,
                    KwrefPosition.kwrefPositionOnGoogle AS pos,
                    KwrefPosition.kwrefLanguage
                FROM
                    KWRef
                INNER JOIN ScenarioKwRef
                    ON ScenarioKwRef.kwRefId = KWRef.ID
                INNER JOIN ModifProduitStand
                    ON ModifProduitStand.scenarioId = ScenarioKwRef.scenarioId
                INNER JOIN
                    DefinitionLight ON ScenarioKwRef.scenarioId = DefinitionLight.scenarioId
                INNER JOIN
                    Produit ON Produit.scenarioId = DefinitionLight.scenarioId
                LEFT JOIN common.KwrefPosition
                	ON common.KwrefPosition.kwrefId = KWRef.ID
                INNER JOIN common.Site cs
                	ON common.KwrefPosition.siteId = cs.id
                WHERE
                    ModifProduitStand.RefSociete = '.$this->societe['ID'].'
                    AND DefinitionLight.id != 0
                    AND cs.name = \''. Application::getSiteId().'\'
            ORDER BY pos';

        return $query;
	}
}
?>

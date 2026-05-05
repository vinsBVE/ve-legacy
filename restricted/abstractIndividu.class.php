<?php
include_once(Application::getPathBeginning().'/scripts/Country.fun.php');
include_once(Application::getPathBeginning().'/scripts/Translator.php');
/**
 * @author Jean-François JOLY
 * @version 1.0
 * @created 04-mars-2008 11:09:14
 */
abstract class AbstractIndividu{
	/**
	 * @var int L'id de notre individu (IDV pour un visiteur par exemple)
	 * Possibilité que l'individu n'en possède pas
	 */
	protected $ID=null;
	/**
	 * Adresse mail de l'individu
	 */
	protected $Email;
	/**
	 * sert pour eventuellement utiliser du xml sur les champs
	 */
	protected $validEmail=true;
	/**
	 * @var string(100) Numéro de téléphone brut (sans indicatif)
	 */
	protected $Telephone=null;
	/**
	 * sert pour eventuellement utiliser du xml sur les champs
	 */
	protected $validTelephone=true;
	/**
	 * TimeZone de l'individu
	 */
	protected $TimeZone;
	/**
	 * @var string(10) Le genre (civilité) de notre visiteur
	 */
	protected $MrMme=null;
	/**
	 * @var string(100) Le nom du visiteur
	 */
	protected $Nom=null;
	/**
	 * sert pour eventuellement utiliser du xml sur les champs
	 */
	protected $validNom=true;
	/**
	 * @var string(100) Le prénom du visiteur
	 */
	protected $Prenom=null;
	/**
	 * sert pour eventuellement utiliser du xml sur les champs
	 */
	protected $validPrenom=true;
	/**
	 * @var int indicatif téléphonique de l'individu
	 */
	protected $IndicatifTel=null;
	/**
	 * @var int Localisation de l'individu
	 */
	protected $Localisation=null;
	/**
	 * @var string(3) Langue de l'individu
	 */
	protected $Langue='En';
	/**
	 * La langue d'affichage pour les infos traduisible (pays, etc)
	 */
	protected $langueTrad="En";
	/**
	 * ça peut être utile le jour ou on ajoute le chinois, le japonnais et
	 * l'hébreu ancien ( ça aurait du être une constante mais const ne marche
	 * que pour les scalaires => array ça marche pas)
	 */
	protected $LISTE_LANGUE=array("Fr","En","It","Es","De");
	/**
	 * Les noms du pays indexés par langue quand initfrombd
	 */
	protected $arrayPays=null;
	/**
	 * Permet d'ajouter un texte avec les erreurs rencontrées lors des
	 * différentes opérations
	 */
	protected $error="";
	/**
	 * Le constructeur permettant d'initialiser la plupart des attributs de
	 * l'objet
	 */
	function __construct(array $data){
		if(isset($data["ID"])){
			$this->ID=$data["ID"];
		}
		if(isset($data["MrMme"])){
			$this->MrMme=$data["MrMme"];
		}
		if(isset($data["Nom"])){
			$this->Nom=$data["Nom"];
		}
		if(isset($data["Prenom"])){
			$this->Prenom=$data["Prenom"];
		}
		if(isset($data["Telephone"])){
			$this->Telephone=$data["Telephone"];
		}
		if(isset($data["Email"])){
			$this->Email=$data["Email"];
		}
		if(isset($data["Localisation"])){
			$this->Localisation=$data["Localisation"];
		}
		if(isset($data["Langue"])){
			$this->Langue=$data["Langue"];
		}
		if(isset($data["IndicatifTel"])){
			$this->IndicatifTel=$data["IndicatifTel"];
		}
		if(isset($data["TimeZone"])){
			$this->TimeZone=$data["TimeZone"];
		}
		$this->initArrayPays($data);
	}

	public function __destruct(){
		unset($this->arrayPays);
		unset($this->Email);
		unset($this->error);
		unset($this->ID);
		unset($this->IndicatifTel);
		unset($this->Langue);
		unset($this->langueTrad);
		unset($this->LISTE_LANGUE);
		unset($this->Localisation);
		unset($this->MrMme);
		unset($this->Nom);
		unset($this->Prenom);
		unset($this->Telephone);
		unset($this->TimeZone);
		unset($this->validEmail);
		unset($this->validNom);
		unset($this->validPrenom);
		unset($this->validTelephone);
	}
	/**
	 * Accesseur à $Email
	 */
	public function getEmail(){
    	return $this->Email;
	}
	/**
	 * Modificateur de $Email
	 */
    public function setEmail($email){
    	$this->Email=$email;
    }
	/**
	 * Accesseur à $Telephone
	 */
    public function getTelephone(){
    	return $this->Telephone;
    }
	/**
	 * Modificateur de $Telephone
	 */
    public function setTelephone($telephone){
    	$this->Telephone=$telephone;
    }
	/**
	 * Accesseur à $TimeZone
	 */
	public function getTimeZone(){
		return $this->TimeZone;
	}
	/**
	 * Modificateur de $TimeZone
	 *
	 * @param $TimeZone
	 */
	public function setTimeZone($TimeZone){
		$this->TimeZone=$TimeZone;
	}
    /**
     * setup $MrMme
     */
    public function setMrMme($mrmme){
    	$this->MrMme=$mrmme;
    }
    /**
     * Accesseur à $MrMme
     */
    public function getMrMme(){
    	return $this->MrMme;
    }
    /**
     * setup $Nom
     */
    public function setNom($nom){
    	$this->Nom=$nom;
    }
    /**
     * Accesseur à $Nom
     */
    public function getNom(){
    	return $this->Nom;
    }
    /**
     * setup $Prenom
     */
    public function setPrenom($prenom){
    	$this->Prenom=$prenom;
    }
    /**
     * Accesseur à $Prenom
     */
    public function getPrenom(){
    	return $this->Prenom;
    }
    /**
     * setup $IndicatifTel
     */
    public function setIndicatifTel($IndicatifTel){
    	$this->IndicatifTel=$IndicatifTel;
    }
    /**
     * Accesseur à $IndicatifTel
     */
    public function getIndicatifTel(){
    	return $this->IndicatifTel;
    }
	/**
	 * setup de la langue de trad des infos
	 * @param string $langueTrad la langue dans laquelle on veut les infos
	 */
	public function setLangueTrad($langueTrad){
		$this->langueTrad=$langueTrad;
	}
	/**
	 * Retourne la langue courante d'affichage des infos
	 * @return string la langue courante des infos retournées
	 */
	public function getLangueTrad(){
		return $this->langueTrad;
	}
    /**
     * setup $Localisation
     */
    public function setLocalisation($localisation){
    	$this->Localisation=$localisation;
    	// il faut penser à réinitialiser le(s) nom(s) du pays
    	$this->initArrayPays(array());
    }
    /**
     * Accesseur à $Localisation
     */
    public function getLocalisation(){
    	return $this->Localisation;
    }
    /**
     * setup $Langue
     */
    public function setLangue($langue){
    	$this->Langue=$langue;
    }
    /**
     * Accesseur à $Langue
     */
    public function getLangue(){
    	return $this->Langue;
    }
    /**
     * setup $ID
     */
    public function setID($id){
    	$this->ID=$id;
    }
    /**
     * Accesseur à $ID
     */
    public function getID(){
    	return $this->ID;
    }
	/**
	 * Vérification de la validité de l'écriture d'une adresse Email Respect de RFC
	 * 2822 (voir faq.org)
	 * @return boolean true si il correspond aux règles false sinon
	 */
	public function verifMail(){
		if(!is_null($this->Email) && !empty($this->Email)){
			$test=trim($this->Email);
			if(empty($test)){
				$this->validMail=false;
				return false;
			}
			else{
				// ici le test de regexp
				// Va falloir prendre en compte plusieurs adresse : ( séparée par ; ou ,)
				$tabemail=explode(";",$this->Email);
				// là on a peut être un tableau de mails ou une liste séparée de virgule :
				if(count($tabemail)==1){
					// c'est peut être une liste séparée par des virgules :
					$tabemail=explode(",",$this->Email);
				}
				$result=true;
				foreach($tabemail as $email){
					if(!$this->regExpEmail($email)){
						$this->validMail=false;
						return false;
					}
				}
				$this->validMail=true;
				return true;

			}
		}
		else{
			$this->validMail=false;
			return false;
		}
	}
	/**
	 * Test la validité d'un mail
	 */
	private function regExpEmail($email){
		// test les répétitions de lettres => si + de 5 => pas bon
		$patternbasic='/(.)(\1{5,})/';
		if(!preg_match($patternbasic,$email)){
        	#
        	# NO-WS-CTL       =       %d1-8 /         ; US-ASCII control characters
        	#                         %d11 /          ;  that do not include the
        	#                         %d12 /          ;  carriage return, line feed,
        	#                         %d14-31 /       ;  and white space characters
        	#                         %d127
        	# ALPHA          =  %x41-5A / %x61-7A   ; A-Z / a-z
        	# DIGIT          =  %x30-39
			$no_ws_ctl= "[\\x01-\\x08\\x0b\\x0c\\x0e-\\x1f\\x7f]";
        	$alpha= "[\\x41-\\x5a\\x61-\\x7a]";
        	$digit= "[\\x30-\\x39]";
        	$cr= "\\x0d";
        	$lf= "\\x0a";
        	$crlf= "($cr$lf)";
        	# obs-char        =       %d0-9 / %d11 /          ; %d0-127 except CR and
        	#                         %d12 / %d14-127         ;  LF
        	# obs-text        =       *LF *CR *(obs-char *LF *CR)
        	# text            =       %d1-9 /         ; Characters excluding CR and LF
        	#                         %d11 /
        	#                         %d12 /
        	#                         %d14-127 /
        	#                         obs-text
        	# obs-qp          =       "\" (%d0-127)
        	# quoted-pair     =       ("\" text) / obs-qp
        	$obs_char    = "[\\x00-\\x09\\x0b\\x0c\\x0e-\\x7f]";
        	$obs_text    = "($lf*$cr*($obs_char$lf*$cr*)*)";
        	$text        = "([\\x01-\\x09\\x0b\\x0c\\x0e-\\x7f]|$obs_text)";
        	$obs_qp        = "(\\x5c[\\x00-\\x7f])";
        	$quoted_pair    = "(\\x5c$text|$obs_qp)";
        	# obs-FWS         =       1*WSP *(CRLF 1*WSP)
        	# FWS             =       ([*WSP CRLF] 1*WSP) /   ; Folding white space
        	#                         obs-FWS
        	# ctext           =       NO-WS-CTL /     ; Non white space controls
        	#                         %d33-39 /       ; The rest of the US-ASCII
        	#                         %d42-91 /       ;  characters not including "(",
        	#                         %d93-126        ;  ")", or "\"
        	# ccontent        =       ctext / quoted-pair / comment
        	# comment         =       "(" *([FWS] ccontent) [FWS] ")"
        	# CFWS            =       *([FWS] comment) (([FWS] comment) / FWS)
        	#
        	# note: we translate ccontent only partially to avoid an infinite loop
        	# instead, we'll recursively strip comments before processing the input
        	#
        	$wsp        = "[\\x20\\x09]";
        	$obs_fws    = "($wsp+($crlf$wsp+)*)";
        	$fws        = "((($wsp*$crlf)?$wsp+)|$obs_fws)";
        	$ctext        = "($no_ws_ctl|[\\x21-\\x27\\x2A-\\x5b\\x5d-\\x7e])";
        	$ccontent    = "($ctext|$quoted_pair)";
        	$comment    = "(\\x28($fws?$ccontent)*$fws?\\x29)";
        	$cfws        = "(($fws?$comment)*($fws?$comment|$fws))";
        	$cfws        = "$fws*";
        	# atext           =       ALPHA / DIGIT / ; Any character except controls,
        	#                         "!" / "#" /     ;  SP, and specials.
        	#                         "$" / "%" /     ;  Used for atoms
        	#                         "&" / "'" /
        	#                         "*" / "+" /
        	#                         "-" / "/" /
        	#                         "=" / "?" /
        	#                         "^" / "_" /
        	#                         "`" / "{" /
        	#                         "|" / "}" /
        	#                         "~"
        	# atom            =       [CFWS] 1*atext [CFWS]
        	$atext        = "($alpha|$digit|[\\x21\\x23-\\x27\\x2a\\x2b\\x2d\\x2f\\x3d\\x3f\\x5e\\x5f\\x60\\x7b-\\x7e])";
        	$atom        = "($cfws?$atext+$cfws?)";
        	# qtext           =       NO-WS-CTL /     ; Non white space controls
        	#                         %d33 /          ; The rest of the US-ASCII
        	#                         %d35-91 /       ;  characters not including "\"
        	#                         %d93-126        ;  or the quote character
        	# qcontent        =       qtext / quoted-pair
        	# quoted-string   =       [CFWS]
        	#                         DQUOTE *([FWS] qcontent) [FWS] DQUOTE
        	#                         [CFWS]
        	# word            =       atom / quoted-string
			$qtext        = "($no_ws_ctl|[\\x21\\x23-\\x5b\\x5d-\\x7e])";
			$qcontent    = "($qtext|$quoted_pair)";
			$quoted_string    = "($cfws?\\x22($fws?$qcontent)*$fws?\\x22$cfws?)";
			$word        = "($atom|$quoted_string)";
        	# obs-local-part  =       word *("." word)
        	# obs-domain      =       atom *("." atom)
			$obs_local_part    = "($word(\\x2e$word)*)";
			$obs_domain    = "($atom(\\x2e$atom)*)";
        	# dot-atom-text   =       1*atext *("." 1*atext)
        	# dot-atom        =       [CFWS] dot-atom-text [CFWS]
			$dot_atom_text    = "($atext+(\\x2e$atext+)*)";
			$dot_atom    = "($cfws?$dot_atom_text$cfws?)";
        	# domain-literal  =       [CFWS] "[" *([FWS] dcontent) [FWS] "]" [CFWS]
        	# dcontent        =       dtext / quoted-pair
        	# dtext           =       NO-WS-CTL /     ; Non white space controls
        	#
        	#                         %d33-90 /       ; The rest of the US-ASCII
        	#                         %d94-126        ;  characters not including "[",
        	#                                         ;  "]", or "\"
			$dtext        = "($no_ws_ctl|[\\x21-\\x5a\\x5e-\\x7e])";
			$dcontent    = "($dtext|$quoted_pair)";
			$domain_literal    = "($cfws?\\x5b($fws?$dcontent)*$fws?\\x5d$cfws?)";
        	# local-part      =       dot-atom / quoted-string / obs-local-part
        	# domain          =       dot-atom / domain-literal / obs-domain
        	# addr-spec       =       local-part "@" domain
			$local_part    = "($dot_atom|$quoted_string|$obs_local_part)";
			$domain        = "($dot_atom|$domain_literal|$obs_domain)";
			$addr_spec    = "($local_part\\x40$domain)";
        	#
        	# we need to strip comments first (repeat until we can't find any more)
        	#
        	$done = 0;
        	while(!$done){
            	$new = preg_replace("!$comment!", '', $email);
            	if (mb_strlen($new, PROJECT_CHARSET) == mb_strlen($email, PROJECT_CHARSET)){
            		$done = 1;
            	}
            	$email = $new;
        	}
        	#
        	# now match what's left
        	#
			if(preg_match("!^$addr_spec$!", $email)){
				return true;
			}
			else{
				return false;
			}
		}
		else{
			return false;
		}
	}
	/**
	 * Vérification de la validité du numéro de teléphone
	 * @return boolean true si il correspond aux règles d'un numéro de tel false sinon
	 */
	public function verifTel(){
		if(!is_null($this->Telephone) && !empty($this->Telephone)){
			$test=trim($this->Telephone);
			if(empty($test)){
				$this->Telephone=null;
				$this->validTelephone=true;
				return true;
			}
			else{
				//$patternbasic='/(.)(\1{5,})/';
				//if(!preg_match($patternbasic,$this->Telephone)){
					$pattern='/(\+)?([-\._\(\) ]?[\d]{2,20}[-\._\(\) ]?[\d-\._\(\) ]){2,10}/';
					if(!preg_match('/^[0]{3}/',$this->Telephone) && preg_match($pattern,$this->Telephone)){
						$this->validTelephone=true;
						return true;
					}
					else{
						$this->error.=Translate(1375,$this->langueTrad)."\n";
						$this->validTelephone=false;
						return false;
					}
				//}
				//else{
				//	$this->error.="Plus de 5 lettres identiques à la suite.\n";
				//	$this->validTelephone=false;
				//	return false;
				//}
			}
		}
		else{
			$this->validTelephone=true;
			return true;
		}
	}
	/**
	 * Vérification de la validité du nom
	 * @return boolean true si il correspond aux règles d'un nom false sinon
	 */
	public function verifNom(){
		if(!is_null($this->Nom) && !empty($this->Nom)){
			$test=trim($this->Nom);
			if(empty($test)){
				$this->error.="Tentative de tricherie en mettant que des espace dans le nom.\n";
				$this->validNom=false;
				return false;
			}
			else{
				$patternbasic='/(.)(\1{5,})/';
				if(!preg_match($patternbasic,$this->Nom)){
					$this->validNom=true;
					return true;
				}
				else{
					$this->error.="Plus de 5 lettres identiques à la suite.\n";
					$this->validNom=false;
					return false;
				}
			}
		}
		else{
			$this->error.="Le nom n'est pas remplit.\n";
			$this->validNom=false;
			return false;
		}
	}
	/**
	 * Vérification de la validité du prénom
	 * @return boolean true si il correspond aux règles d'un prénom false sinon
	 */
	public function verifPrenom(){
		if(!is_null($this->Prenom) && !empty($this->Prenom)){
			$test=trim($this->Prenom);
			if(empty($test)){
                            $this->error.="Tentative de tricherie en mettant que des espace dans le prénom.\n";
                            $this->validPrenom=false;
                            return false;
			} else {
                            $patternbasic='/(.)(\1{5,})/';
                            if(!preg_match($patternbasic,$this->Prenom)){
                                $this->validPrenom=true;
                                return true;
                            }
                            else{
                                $this->error.="Plus de 5 lettres identiques à la suite.\n";
                                $this->validPrenom=false;
                                return false;
                            }
			}
		}
		else{
                    $this->error.="Le prénom n'est pas remplit.\n";
                    $this->validPrenom=false;
                    return false;
		}
	}
	/**
	 * Renvoit l'heure GMT chez l'individu exemple : heure GMT=4h20 pm France(GMT+1):
	 * 5h20 Chine : 0h20am
	 * @param string $format le format auquel on veut l'heure (ex : "Y-m-d H:
	 * i:s")
	 * @return mixed boolean false si on a pas de timezone, ou l'heure chez l'individu
	 * format Y-m-d H:i:s par défaut
	 */
	public function whatTimeIsIt($format="Y-m-d H:i:s"){
		if(!is_null($this->TimeZone)){
                    $madate=new DateTime();
                    if($madate->setTimezone(new DateTimeZone($this->TimeZone))===false){
                        return false;
                    }
                    else{
                        return $madate->format($format);
                    }
		} else {
                    return false;
		}
	}
   	/**
	 * Renvoit le genre du visiteur dans la bonne langue. Quand on arrive pas à
	 * trouver, on renvoit ""
	 * @return string le genre du visiteur dans la bonne langue
	 */
	public function getGenreVisiteur(){
        if(!empty($this->MrMme) && is_numeric($this->MrMme)){
            $labelManager = Application::getLabelManager();
            $queryCivility = "SELECT
                        civ.`id`,
                        civ.`labelKey`
                        FROM common.`REF_Civility` civ
                        WHERE civ.`id` = " . $this->MrMme . "; ";
            $results = mysql_load_balanced_query($queryCivility);
            if (FALSE === $results) {
                throw new InformationSystemException(__CLASS__, __FUNCTION__, 'Impossible de charger la civilité');
            }

            $civility = NULL;
            while ($civilityResult = mysql_fetch_assoc($results)) {
               $civility = $labelManager->translate($civilityResult['labelKey'], $this->langueTrad, Application::getSiteCommonId());
            }

            return $civility;
		} else {
            return $this->MrMme;
		}
	}
	/**
	 * Retourne le numéro de téléphone formté à la mode internationnale basique
	 * @return string numéro de tel de la forme +33 (0) 467252525
	 */
	public function getFullTelephone(){
            $result=' ';
            if(!is_null($this->IndicatifTel) && !is_null($this->Telephone) && !empty($this->Telephone)){
                if($this->IndicatifTel!="352" &&$this->IndicatifTel!="39" && $this->IndicatifTel!="1" && $this->IndicatifTel!="34" && $this->IndicatifTel!="45"){
                    $result.="+".$this->IndicatifTel." (0) ";
                }
                else{
                    $result.="+".$this->IndicatifTel." ";
                }
            }

            $result.=$this->Telephone;
            return $result;
	}

	/**
	 * Retourne le numéro de téléphone formté à la mode internationnale basique
	 * @return string numéro de tel de la forme +330467252525
	 */
	public function getPhoneNumberToCall() {
            $result=' ';
            if (FALSE === is_null($this->IndicatifTel) && FALSE === is_null($this->Telephone) && FALSE === empty($this->Telephone)){
                $result.="+".$this->IndicatifTel;
            }
            $result .= $this->Telephone;
            return $result;
	}

	/**
	 * Sert à formater plusieurs champ de manières usuelles
	 */
	abstract public function getIntitule();

	/**
	 * Permet de renvoyer l'objet sous une forme XML afin de pouvoir facilement
	 * interragir avec de l'ajax
	 * @return string la représentation en XML de l'objet
	 */
	abstract public function getXMLView();

	/**
	 * Le nom du pays du visiteur dans la langue de trad
	 * false si on a rien et qu'on arrive pas à l'avoir
	 * @return string le nom du pays traduit
	 */
	public function getNomPays(){
            if(!is_null($this->Localisation)){
                if(!is_null($this->arrayPays)){
                    if(isset($this->arrayPays[$this->langueTrad])&&!is_null($this->arrayPays[$this->langueTrad])){
                        return $this->arrayPays[$this->langueTrad];
                    } else {
                        return getFullCountryName($this->Localisation,$this->langueTrad);
                    }
                } else {
                    return getFullCountryName($this->Localisation,$this->langueTrad);
                }
            } else {
                return false;
            }
	}

	/**
	 * Initialise les noms du pays où est localisé le contact. On peut les
	 * récuppérer de deux façons : soit dans $data, soit en utilisant les
	 * fonctions dédiées qui vont voir le cache.
	 * @param array $data tableau pouvant contenir l'info
	 */
	protected function initArrayPays($data){
            $this->arrayPays=array();
            foreach($this->LISTE_LANGUE as $lg){
                if(isset($data["C_".$lg])){
                    $this->arrayPays[$lg]=$data["C_".$lg];
                } else {
                    if(!is_null($this->Localisation)){
                        $this->arrayPays[$lg]=getFullCountryName($this->Localisation,$lg);
                    }
                }
            }
	}

    /**
     * Test à l'aide de la civilité si on a à faire à un homme.
     * Attention c'est dégueux !!!!
     *
     * @param string $civility
     *
     * @return bool TRUE pour un homme, FALSE pour une femme.
     */
    public function isAMan() {
        // Par defaut considerer le client comme un homme.
        $isAMan = TRUE;
        if (!empty($this->MrMme)){
            $civility = str_replace(".", "", trim(mb_strtolower($this->MrMme, PROJECT_CHARSET)));
            switch ($civility) {
                case "dottssa":
                case "drssa":
                case "frau":
                case "madame":
                case "mlle":
                case "mme":
                case "mrs":
                case "ms":
                case "señora":
                case "sigra":
                    $isAMan = FALSE;
                    break;

                case "dott":
                case "dr":
                case "herr":
                case "m":
                case "monsieur":
                case "mr":
                case "señor":
                case "sig":
                case "sr":
                    $isAMan = TRUE;
                    break;

                case "arch":
                case "ing":
                default :
                    break;
            }

        }

        return $isAMan;
    }

}
?>

<?php

class UserVE {

	var $ID;

	var $data;

    /**
     * Constructeur. Ne fait rien de special
     */
    function UserVE() {
    	$this->data= array();
    }

    /**
     * Initialise les données de l'objet : récupère les données de la table SignatureVE
     * @param string $user Identifiant du UserVE
     * @return boolean
     */
    public function Init( $user ) {

    	if( $user == 'PoP' ) {
    		return $this->InitPoPUser();
    	}

    	$user = mb_strtolower($user, PROJECT_CHARSET);
		$qu = "SELECT * FROM common.SignatureVE WHERE LOWER(ID) = '" . $user . "'";
		$res= mysql_load_balanced_cache_query( $qu );
		if( !$res || mysql_num_rows($res) != 1 ) {
			return false;
		}

		// Initialise les attributs de la classe avec les données en BD
		$row = mysql_fetch_assoc($res);
		$this->ID= $row['ID'];
		$this->data= $row;

		return true;
    }

    /**
     * Simule une initialisation BD lorsque le UserVE fournit est PoP car il n'est pas présent en BD
     */
     private function InitPoPUser() {
		$this->ID= -1;
		$this->data= array( 'ID'       => -1,
							'Profil'   => 'technique',
							'En'   => 1,
							'Fr'   => 1,
							'De'   => 1,
							'Es'   => 1,
							'It'   => 1,
							'NbActionCoMax'   => 0,
							'ChargeDI'   => 1,
							'ChargeNE'   => 1,
							'ChargeAE'   => 1,
							'email'   => '',
							'SignatureDetailHTM'   => '',
							'NomComplet'   => '',
							'Fonction'   => '',
							'Telephone'   => '',

		);
		return true;
    }

    /**
     * Retourne le profil de l'utilisateur
     * Valeurs possibles : on | stag | commercial | pop
     * @return string
     */
    function GetProfil() {

		$profil = mb_strtolower($this->data['Profil'], PROJECT_CHARSET);

		// Liste des Profils existants dans la table Signature VE
		switch( $profil )
		{
			case 'stagiaire':
			case 'outsourcing':
				return 'stag';

			case 'commercial':
			case 'commercial fidelisateur':
			case 'marketing':
				return 'commercial';

			case 'administratif':
			case 'direction-technique':
			case 'technique':
				return 'on';

			default :

			// Si pas un droit existant (mettre la fonction a jour), on tente de le deduire :
			if( preg_match( '/tech/', $profil ) ) return 'on';
			if( preg_match( '/comm/', $profil ) ) return 'commerical';
			if( preg_match( '/stag/', $profil ) ) return 'stag';
		}
		return false;

    }

    /**
     * Retourne un tableau de langues associées au UserVE.
     * Format du retour : array( 'Fr' => true, 'It' => true ) pour un utilisateur associé a Fr et It
     * @return array
     */
    function GetLangue() {
		$ret= array();
		if( $this->data['Fr'] == 1 ) $ret['Fr']= true;
		if( $this->data['En'] == 1 ) $ret['En']= true;
		if( $this->data['De'] == 1 ) $ret['De']= true;
		if( $this->data['It'] == 1 ) $ret['It']= true;
		if( $this->data['Es'] == 1 ) $ret['Es']= true;

		if( count( $ret ) == 0 ) return false;

		return $ret;
    }

    /**
     * Retourne l'adresse mail d'un UserVE. Alias de l'appel GetChamp( 'email')
     * @return string
     */
    function GetEmail() {
    	return $this->GetChamp( 'email' );
    }

     /**
     * Retourne la signature HTML d'un UserVE. Alias de l'appel GetChamp( 'SignatureDetailHTM')
     * @return string
     */
    function GetSignature() {
    	return $this->GetChamp( 'SignatureDetailHTM' );
    }

    /**
     * Retourne la valeur de l'attribut demandé pour l'utilisateur.
     * Ex: GetChamp( 'Telephone' ) retourne l'attribut Telephone enregistré en BD pour ce UserVE
     * @return mixed
     */
     function GetChamp( $champ ) {
		if( !isset( $this->data[$champ]) ){
			return false;
		}

		return $this->data[$champ];
    }
}
?>

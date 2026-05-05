<?php
/**
* Intranet : modification des mails
*/
class MailIntranet{

	var $Objet;
	var $Destinataire;
	var $PJ1;
	var $PJ2;
	var $PJ3;
	var $Corps;
	var $AR;
	var $SignTech;
	var $Langue;
	var $User;
	var $Contact4;
	var $Contact5;
	var $Contact6;
	var $TextSupp;
	var $ListeParamMail;
	var $NbProdAbo;
	var $DateFinAbo;
	var $DateDebAbo;
	var $DateButoir;
	var $ParamAnnonceur;
	var $FormatMail;

	function MailIntranet($Objet,$Corps,$pj1="",$pj2="",$pj3="",$AR,$signtech,$lg,$user="",$contact4,$contact5,$contact6,$listeparam,$nbprodabo,$datefinabo,$datedebabo,$datebutoir,$paramAnnonceur) {
		$this->Objet = $Objet;
		$this->Corps = $Corps;
		$this->PJ1 = $pj1;
		$this->PJ2 = $pj2;
		$this->PJ3 = $pj3;
		$this->AR = $AR;
		$this->SignTech = $signtech;
		$this->Langue = $lg;
		$this->User = $user;
		$this->Contact4 = $contact4;
		$this->Contact5 = $contact5;
		$this->Contact6 = $contact6;
		$this->ListeParamMail = $listeparam;
		$this->NbProdAbo = $nbprodabo;
		$this->DateFinAbo = $datefinabo;
		$this->DateDebAbo = $datedebabo;
		$this->DateButoir = $datebutoir;
		$this->ParamAnnonceur = $paramAnnonceur;
		$this->NomModifFiche = $paramAnnonceur['Nom4'];
		$this->MailModifFiche = $paramAnnonceur['Email'];
		$this->TutoieVousvoie = $paramAnnonceur['TutoieVousvoie'];
	}

	function prepareMail(){
		//on definit qui signe le mail
		if(!$this->SignTech)
			$signataire = "Annonceurs";
		else{
			$signataire = $this->User;
			$lg = $this->Langue;
		}

		$Intro = "§?Intro?§";

		if ($this->Contact4 <> 0) {
			if($this->TutoieVousvoie=='Formel'){
			    $Intro .= "§?Intro4?§<br>\n";
			}
			else{
				$Intro .= "§?Intro42?§<br>\n";
			}
		} else {
            // BUG #31957 : Il manque l'ouverture de la table si on n'ajoute pas les "Intro 4" ou "Intro 42".
            $Intro .= '<!-- DEBUT CONTENT -->
                <table width="700" border="0" cellspacing="0" cellpadding="0">
                  <tr>
                    <td><img src="http://www.' . make_fin_url($this->Langue) . '/§?ParaImage?§/2ai/mail/blank.gif" width="10" height="10" alt="" /></td>
                    <td><font style=" font-family: \'Century Gothic\', Verdana, sans-serif; font-size: 14px; color: #646464; margin:0;">';
        }


		$texte = $Intro.$this->Corps."\n".$this->TextSupp."\n§?Signature?§";

		$objet = $this->Objet;
		$pj1 = $this->PJ1;
		$pj2 = $this->PJ2;
		$pj3 = $this->PJ3;

		if(is_array($this->ListeParamMail) && count($this->ListeParamMail)>0){
			foreach ($this->ListeParamMail as $nom => $val){
				$texte = preg_replace("/§\?".$nom."\?§/",$val,$texte);
				$objet = preg_replace("/§\?".$nom."\?§/",$val,$objet);
				$pj1 = preg_replace("/§\?".$nom."\?§/",$val,$pj1);
				$pj2 = preg_replace("/§\?".$nom."\?§/",$val,$pj2);
				$pj3 = preg_replace("/§\?".$nom."\?§/",$val,$pj3);
			}
		}
		$texte = preg_replace("/§NbProduitsFactures§/",$this->NbProdAbo,$texte);
		$objet = preg_replace("/§NbProduitsFactures§/",$this->NbProdAbo,$objet);

		$texte = preg_replace("/§DateFinAbonnementEnCours§/",$this->DateFinAbo,$texte);
		$objet = preg_replace("/§DateFinAbonnementEnCours§/",$this->DateFinAbo,$objet);

		$texte = preg_replace("/§DateDebutAbonnementProposition§/",$this->DateDebAbo,$texte);
		$objet = preg_replace("/§DateDebutAbonnementProposition§/",$this->DateDebAbo,$objet);

		$texte = preg_replace("/§DateButoir§/",$this->DateButoir,$texte);
		$objet = preg_replace("/§DateButoir§/",$this->DateButoir,$objet);

		foreach ($this->ParamAnnonceur as $champ => $val){
            $texte = preg_replace("/§" . $champ . "§/", $val, $texte);
			$texte = preg_replace("/§" . mb_strtolower($champ, PROJECT_CHARSET) . "§/", $val, $texte);
            $objet = preg_replace("/§" . $champ . "§/", $val, $objet);
			$objet = preg_replace("/§" . mb_strtolower($champ, PROJECT_CHARSET) . "§/", $val, $objet);
		}

    	$destinataires = $this->MailModifFiche;

		if($this->ParamAnnonceur["MailTxtHtm"] == -1)
		{
			$this->FormatMail = "TXT";
			//on transforme le mail en version TXT
		}
		else {
			$this->FormatMail = "HTM";
		}

		$this->Objet = $objet;
		$this->Corps = $texte;
		$this->Destinataire = $destinataires;
		$this->PJ1 = $pj1;
		$this->PJ2 = $pj2;
		$this->PJ3 = $pj3;
	}

	function getObjet(){
		return $this->Objet;
	}

	function getCorps(){
		return $this->Corps;
	}

	function getDestinataire(){
		return $this->Destinataire;
	}

	function getPJ1(){
		return $this->PJ1;
	}

	function getPJ2(){
		return $this->PJ2;
	}

	function getPJ3(){
		return $this->PJ3;
	}

	function getFormat(){
		return $this->FormatMail;
	}

	function getLangue(){
		return $this->Langue;
	}
}
?>

<?php

if (!$SITE_ID && $argv[1]) {
	$SITE_ID = $argv[1];
	$SITE_NAME = $argv[2];
	include "/home/dirind/www/" . $SITE_NAME . "/scripts/CronEnvironnement.php";
}

require_once '/home/dirind/www/www/scripts/mail_multipart.fun.php';
include_once "/home/dirind/www/" . $SITE_NAME . "/restricted/FSProperty.php";

/**
 * Envoi le mail poiur signaler les liens cassés sur les produits
 *
 * @param int $socid Identifiant de la société
 * @param array $prodids Identifiants des produits concernés
 * @param string $langues Liste des langues à vérifier
 * @param string $table La table de la BDD à vérifier
 */
function send_mail($socid, $prodids, $langues, $table)
{
	global $SITE_ID, $SITE_NAME, $SITE_BGCOLOR, $SITE_FGCOLOR, $SITE_LABEL;
	// @popmodif OCL 24.07.2007 Les infos du contact fiche sont récupéré
	// avec la fonction getDefaultContactInfo() de FSProperty.php.
	// Le format de mail était forcé en HTML, j'ai laissé tel quel.
    $contactInfo = getDefaultContactInfo($socid);
    $contactInfo['MailFormat'] = 'HTML';

    $querySelect = '';
    $queryJoin = '';
    foreach (Application::getAllLanguage() as $language) {
        $tmpTable = "defLgt" . ucfirst($language) . ContentNumberTypeEnum::SINGULAR;
        $querySelect .= ", " . $tmpTable . ".content AS DefinitionLight" . ucfirst($language) . ContentNumberTypeEnum::SINGULAR;
        $queryJoin .= " LEFT JOIN DefinitionLight AS " . $tmpTable . "
            ON " . $tmpTable . ".scenarioId = Scenario.id AND " . $tmpTable . ".language = '" . ucfirst($language) . "' AND " . $tmpTable . ".numberType = '" . ContentNumberTypeEnum::SINGULAR . "'";
    }

	if ($table == "ProdDetail") {
		$q = "SELECT
                Societe.PWD,
                Societe.AssoCom,
                Produit.ID as RefProd
                " . $querySelect . "
            FROM
                Produit,
                Societe,
                LEFT JOIN ModifProduitStand
                    ON ModifProduitStand.ID = Produit.ID
                LEFT JOIN Scenario
                    ON Scenario.id = IF(ModifProduitStand.scenarioId, ModifProduitStand.scenarioId, Produit.scenarioId)
                " . $queryJoin . "
            WHERE
                Produit.ID in (" . join(',', $prodids) . ")
                AND Societe.ID = Produit.RefSociete";
	}

	$r = mysql_load_balanced_query($q);

	while ($r && $d = mysql_fetch_assoc($r)) {
		$socpwd = $d["PWD"];
		$socassocom = $d["AssoCom"];
        foreach (Application::getAllLanguage() as $language) {
            $prodstr[$d["RefProd"]]["$language"]= $d["DefinitionLight" . ucfirst($language) . ContentNumberTypeEnum::SINGULAR];;
        }
	}

	if ($contactInfo && $contactInfo["Email"] && $socpwd) {
		$l = $contactInfo["Language"];
		if ($socassocom) {
			$qqq = "select email, SignatureDetailHTM from common.SignatureVE where ID='" . $socassocom . "' limit 1";
			$rrr = mysql_load_balanced_query($qqq, "www");
			if ($rrr && 1 === mysql_num_rows($rrr)) {
				$ddd = mysql_fetch_assoc($rrr);
				$email_commercial = str_replace("§?web-com?§", make_fin_url("En"), $ddd["email"]);
				$signature_commercial = str_replace("§?ParaMin?§", $SITE_ID, $ddd["SignatureDetailHTM"]);
				$signature_commercial = str_replace("§?web-com?§", make_fin_url("En"), $signature_commercial);
				$signature_commercial = str_replace("§?web?§", make_fin_url($l), $signature_commercial);
			} else {
                $to         = _SUPPORT_MAIL_;
                $subject    = 'find_broken_links_avertir / Pas de mail/signature pour ' . $socassocom . ' en ' . $l . ' s=' . $socid;
                $html       = NULL;
                $text       = "\n--\n" . 'find_broken_links_avertir@' . make_url_site($l, 'admin') . ' - ' . date('Y-m-d H:i:s');
                $moreheader = 'From: find_broken_links_avertir@' . make_url_site($l, 'admin') . "\n" . 'Reply-To:find_broken_links_avertir@' . make_url_site($l, 'admin') . "\n" . 'Return-Path:find_broken_links_avertir@' . make_url_site($l, 'admin') . "\n" . 'Content-Description: AssoComID=' . $socassocom;
                $format     = 'TXT';
                mail_htmltxt($to, $subject, $html, $text, $moreheader, $format);

				$qqq = "SELECT email, SignatureDetailHTM from common.SignatureVE where ID='Default' limit 1";
				$rrr = mysql_load_balanced_query($qqq, "www");
				if ($rrr && 1 === mysql_num_rows($rrr)) {
					$ddd = mysql_fetch_assoc($rrr);
					$email_commercial = str_replace("§?web-com?§", make_fin_url("En"), $ddd["email"]);
					$signature_commercial = str_replace("§?ParaMin?§", $SITE_ID, $ddd["SignatureDetailHTM"]);
					$signature_commercial = str_replace("§?web-com?§", make_fin_url("En"), $signature_commercial);
					$signature_commercial = str_replace("§?web?§", make_fin_url($l), $signature_commercial);
				}
			}
		} else {
            $to         = _SUPPORT_MAIL_;
            $subject    = 'find_broken_links_avertir / Pas de asso com pour ' . $socid;
            $html       = null;
            $text       = "\n--\n" . 'find_broken_links_avertir@' . make_url_site($l, 'admin') . ' - ' . date('Y-m-d H:i:s');
            $moreheader = 'From: find_broken_links_avertir@' . make_url_site($l, 'admin') . "\n" . 'Reply-To:find_broken_links_avertir@' . make_url_site($l, 'admin') . "\n" . 'Return-Path:find_broken_links_avertir@' . make_url_site($l, 'admin') . "\n" . 'Content-Description: SocID=' . $socid;
            $format     = 'TXT';
            mail_htmltxt($to, $subject, $html, $text, $moreheader, $format);
		}

		if( !$email_commercial){
			$email_commercial = "info@" . make_fin_url();
		}

		if (!$signature_commercial) {
			$signature_commercial = "For any further information, feel free to contact us.<br><br>Best regards<br><br>Customer Department<br><a href=\"mailto:info@" . make_fin_url() . "\">info@" . make_fin_url() . "</a>";
		}

		$html = Translate(578,$l);
		$fullName = getContactFullName($contactInfo);
		$html = str_replace("%%Contact%%", $fullName, $html);
		$html = str_replace("%%RefFiche%%", $socid, $html);
		$html = str_replace("%%PWD%%", $socpwd, $html);
		$liste = "";

		// je construits la liste des produits qui vont pas bien...
		for($i = 0; $i < count($prodids); $i++) {
			$langues_tab = explode(",", $langues[$prodids[$i]]);
			$liste .= "<br>";
			for ($j = 0; $j < count($langues_tab); $j++) {
				$lg = $langues_tab[$j];
				$liste .= str_repeat("&nbsp;", 5) . "- " . str_replace("&#39;", "'", $prodstr[$prodids[$i]][$lg]) . "<br>";
				$cpt++;
			}
		}

		$html = str_replace("%%ProductList%%", $liste, $html);
		$html = str_replace("%%SignatureCom%%", Translate(464, $l) . $signature_commercial, $html);
		$txt = html2txt($html);
		$txt = str_replace("<i>", '"', $txt);
		$txt = str_replace("</i>", '"', $txt);
		$txt = str_replace('""', '"', $txt);
		$txt = str_replace("\r\n\r\n\r\n", "\r\n", $txt);
		$subject = Translate(537, $l);
		$format = $contactInfo["MailFormat"]; //"HTML";
		$to_adr = $contactInfo["Email"]; //$email_commercial;

		if ($SITE_ID == "di") {
			$bcc = "Bcc:vincent.vilarrasa@" . make_fin_url() . "\r\n";
		}

		$from_adr = $email_commercial;
		$headers = "Reply-To:" . $from_adr . "\nFrom:" . $from_adr . "\nReturn-Path:" . $from_adr . "\nContent-Description:SocID=" . $socid . "\r\n" . $bcc;
		if ("ProdDetail" === $table) {
			echo "J'averti <b>" . $to_adr . "</b> pour le compte de la société <b>" . $socid . "</b> au sujet des produits <b>" . join(", ", $prodids) . "</b>\n";
			mail_htmltxt($to_adr, $subject, $html, $txt, $headers, $format);
		}

		$q = "update " . $table . "BrokenLinks set DateTraitement = now() where RefProduit in (" . join(',', $prodids) . ") ";
		mysql_load_balanced_query($q);
	}
}

?>
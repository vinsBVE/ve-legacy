<?php
include_once('/home/dirind/www/www/private/facture/InvoiceTool.class.php');

/**
 *
 * reArchivingSentEmails
 * @author dev
 *
 */
class reArchivingSentEmails {
	private $emailsArray;

	private $SITE_ID;

	private $emailNumFacture;

	private $invoiceInstance;

	private $logger = FALSE;

	public function __construct($siteID, $invoicingInstance=null)
	{
	    $this->SITE_ID = $siteID;
	    if(is_object($invoicingInstance)) {
	        $this->invoiceInstance = $invoicingInstance;
	        $this->logger = TRUE;
	    }
	}
	public function proceedToReArchiving() {
		$mailBox = imap_open ("{imap.gmail.com:993/ssl}", "relance-facture@virtual-expo.com", "rholmovaipayeur");
		if($mailBox) {
			echo("Mailbox opening done<br/>\n");
			$search = imap_search($mailBox,'ALL');
			echo("Search ALL done<br/>\n");
			foreach($search as $mailID) {
				$relanceNumber = $this->guessRelanceNumber($mailBox,$mailID);
				if($relanceNumber != 1 && $relanceNumber != 2 && $relanceNumber != 3 && $relanceNumber != 4) {
					echo($mailID." - Not a relance<br/>\n");
				}
				else {
					$fileName = $this->extractFileNameFromBody($mailBox,$mailID);
					if(!$fileName) {
						echo($mailID." - File name not extracted, email for other server or in dev environment<br/>\n");
					}
					else {
						echo($fileName."<br/>\n");
						$baseRep = PJ_BASEDIR.'/relances_'.$this->SITE_ID;
						$filePath = $baseRep.'/niveau'.$relanceNumber.'/'.$fileName;
						echo($filePath."<br/>");
						if(file_exists($filePath)) {
							echo("LE FICHIER EXISTE DEJA<br/>\n");
							imap_delete($mailBox, $mailID);
						}
						else {
							$return = imap_savebody($mailBox, $filePath, $mailID);
							if($return) {
								imap_delete($mailBox, $mailID);
								echo("SAUVEGARDE REUSSIE<br/>\n");
                                if($this->logger) {
                                    $this->invoiceInstance->sendFeedback(
                                    	'récupération et sauvegarde du mail fraichement envoyé pour la facture n°'.$this->emailNumFacture,
                                		'logNormal',
                                        true
                                    );
                                    $this->invoiceInstance->sendFeedback('OK', 'logYoupi', true);
                                }
                                else {
                                    echo('<div class="logNormal" >- récupération et sauvegarde du mail fraichement envoyé pour la facture n°'.$this->emailNumFacture.'</div>');
                                    echo('<div class="logYoupi">OK</div>');
                                }
							}
							else {
								echo("Probleme de sauvegarde de l email<br/>\n");
								if($this->logger) {
								    $this->invoiceInstance->sendFeedback('ERREUR facture  n°'.$this->emailNumFacture, 'logErreur', true);
								}
								else {
								    echo("<div class='logErreur'>ERREUR facture  n°'.$this->emailNumFacture.'</div>\n");
								}
							}
						}
					}
				}
			}
			imap_expunge($mailBox);
			imap_close($mailBox);
		}
		else {
			echo("Impossible d'ouvrir la boite 'relance-facture'<br/>\n");
		}
	}
	public function guessRelanceNumber($mailBox,$mailId) {
		$emailHeaders = imap_headerinfo($mailBox,$mailId);
		$relanceNumbersArray = array(
		"Relance Paiement n°1"=>1,
		"First Payment reminder"=>1,
		"Primo sollecito pagamento"=>1,
        "Zahlungsaufforderung n° 1"=>1,
        "Reclamación de pago n.° 1"=>1,

		"Relance Paiement n°2"=>2,
		"Second Payment Reminder"=>2,
		"Secondo sollecito pagamento"=>2,
        "Zahlungsaufforderung n°2"=>2,
        "Reclamación de pago n.° 2"=>2,

		"Delayed payment"=>3,
		"Retard paiement"=>3,
		"Zahlungsverzug"=>3,
		"Aviso de impago"=>3,
		"Fattura insoluta"=>3,

		"Injonction de Paiement"=>4,
		"Legal Summons for Payment"=>4
		);
		foreach($relanceNumbersArray as $subjectToSearch => $relanceNumber) {
			$decoded = imap_mime_header_decode($emailHeaders->Subject);
			$mySubject="";
			for ($i=0; $i<count($decoded); $i++) {
				$mySubject.=$decoded[$i]->text;
			}
			if(strstr($mySubject,$subjectToSearch)) {
				return($relanceNumber);
			}
		}
		return(-1);
	}
	public function extractFileNameFromBody($mailBox,$mailId) {
		$emailBody = imap_body($mailBox,$mailId);
        $emailBody = str_replace("=\r\n", "", $emailBody);
        $emailBody = str_replace("&lt;", "<", $emailBody);
        $emailBody = str_replace("&gt;", ">", $emailBody);
		//print($emailBody);
		preg_match("¤<!--{([a-z]*)-([0-9]*)-([0-9]*)}-->¤iU",$emailBody,$matches);
		if(!empty($matches)) {
			$emailSiteId = $matches[1];
			$emailNumPF = $matches[2];
			$this->emailNumFacture = $matches[3];
			if($emailSiteId == $this->SITE_ID) {
				return($emailSiteId.'-'.$emailNumPF.'-'.$this->emailNumFacture.'.eml');
			}
		}
		return(false);
	}
}
?>

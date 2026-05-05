<?php
/* GR 2010-06-03
 * #4585 Add a new task working every days - Change the Business Manager owner on an Exhibitor ID
modification de la requête: ajout dans le where
        AND A.StatuCom = "Dégradé"
        AND A.NoBascule <> -1
        AND (A.NoTransfertDate is null OR ADDDATE(A.NoTransfertDate,INTERVAL 2 MONTH)<CURDATE())
 */
function getSql($arg,$Base,$ref="",$lang="En"){
	global $__GLOB__;
    $ID = $__GLOB__->SITE_ID();
	$sql = array();
    $sql['condition'] = 'SELECT
                        A.RefFiche,
                        A.Language,
                        MAX(FID.endServiceDate) ,
                        MAX(FID2.endServiceDate),
                        TIMESTAMPDIFF(MONTH,MAX(FID.endServiceDate),CURDATE()),
                        TIMESTAMPDIFF(MONTH,MAX(FID2.endServiceDate),CURDATE())
                     FROM
                        '.$Base.'.Annonceurs AS A
                     inner join VEBillingData.FAC_Customer FC
                        on FC.companyId = A.RefFiche and FC.siteId = 1
                     inner join common.SignatureVE S
                        on S.ID = A.AssoComFr
                     left join VEBillingData.FAC_InvoiceItem II on II.customerId = FC.id
                     left join VEBillingData.FAC_InvoicePack IP on IP.customerId = FC.id
                     inner join VEBillingData.FAC_InvoiceUsedDate FID on FID.invoiceId = II.invoiceId
                     inner join VEBillingData.FAC_InvoiceUsedDate FID2 on FID2.invoiceId = IP.invoiceId

                     WHERE
                            S.Profil LIKE \'%fidelisateur%\'
                        AND
                            A.StatuCom = "Dégradé"
                        AND
                            A.NoBascule <> -1
                        AND
                            (A.NoTransfertDate is null OR ADDDATE(A.NoTransfertDate,INTERVAL 2 MONTH)<CURDATE())
                        AND
                            (II.invoiceId <> \'NULL\' OR IP.invoiceId <> \'NULL\')

                     GROUP BY A.RefFiche
                     HAVING TIMESTAMPDIFF(MONTH,MAX(FID.endServiceDate),CURDATE()) >= 7
                            and TIMESTAMPDIFF(MONTH,MAX(FID2.endServiceDate),CURDATE()) >= 7';

	$sql['lastCom'] ='SELECT
                        S.id AssoCom, FC.companyId
                    FROM
                        VEBillingData.FAC_Customer FC
                        LEFT JOIN VEBillingData.FAC_InvoicePack FIP ON FC.id = FIP.customerId
                        LEFT JOIN VEBillingData.FAC_InvoiceItem FII ON FC.id = FII.customerId
                        LEFT JOIN FAC_Invoice F ON FIP.invoiceId = F.id OR FII.invoiceId = F.id
                        LEFT JOIN common.SignatureVE S ON F.invoiceBuilderId = S.authUserId

                    WHERE
                        FC.companyId=\'' . $ref . '\'
                        AND FC.siteId=\'1\'
                        AND S.Profil= \'commercial\'
                        AND S.IsAnActiveUser = 1
                        AND S.Charge' . mb_strtoupper($ID, PROJECT_CHARSET) . ' > 1
                        AND S.' . $lang . ' = 1
                    LIMIT 1;
                    ';
	$sql['randCom'] ='
					  CREATE TEMPORARY TABLE ' . $Base . '.Ran
					  SELECT
                      SignatureVE.ID,
                      COUNT(Annonceurs.RefFiche) as Nb
                      FROM
                      ' . $Base . '.Annonceurs,
                      common.SignatureVE
                      WHERE
                      Annonceurs.AssoComFr = SignatureVE.ID
                      AND
                      Annonceurs.PublicationWeb = -1
                      AND
                      SignatureVE.Profil = "commercial"
                      AND
                      SignatureVE.IsAnActiveUser = 1
                      AND
                      SignatureVE.Charge' . mb_strtoupper($ID, PROJECT_CHARSET) . ' > 1
                      AND
                      SignatureVE.' . $lang . ' = 1
                      AND
                      Annonceurs.StatuCom IN("Essai","EssaiPayant","Dégradé")
                      GROUP BY SignatureVE.ID
                      ORDER BY Nb';
	$sqls = $sql[$arg];
	return $sqls;
}
?>

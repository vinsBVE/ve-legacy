<html>
<head>

</head>
<body>

<center><b>Traitement en cours...</b></center>
<?php

include "/home/dirind/www/".$SITE_NAME."/scripts/load_balancer.php";
require_once VE_COMMONS_PATH . 'configs/enums/VeApplicationEnum.class.php';

$updateVisitor = Application::getIocComponent('VisitorService');

$updateVisitor->createOrUpdateVisitor($Email, $phoneNumber, $ID, VeApplicationEnum::PHP_ADMIN);

$updateMailingSubscriptionQuery = "UPDATE MailingSubscription
                             SET
                                 `subscribed` = '" . $MailingAllow . "'
                             WHERE
                                 `visitorId` = '" . $ID . "';";

$sql_link3 = mysql_load_balanced_query($updateMailingSubscriptionQuery, "www");

$updateRegisteredVisitorMailingStatusQuery = "UPDATE RegisteredVisitorMailingStatus
                             SET
                                 `acceptMailing` = '" . $MailingAllow . "'
                             WHERE
                                 `visitorId` = '" . $ID . "';";

$sql_link4 = mysql_load_balanced_query($updateRegisteredVisitorMailingStatusQuery, "www");

if (!$sql_link3 || !$sql_link4) {
    echo "<script language=\"Javascript\">alert('problème dans la mise à jour')</script>";
}
?>

<script language="Javascript">
window.close();
</script>


</body>
</html>

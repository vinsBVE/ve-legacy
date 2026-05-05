<?php

define('STATUT_ASC', " StatuTech = 'A mettre en ligne' DESC, StatuTech = 'En attente' DESC, StatuTech = 'A outsourcer' DESC, StatuCom='Abonné' DESC, StatuCom='AbonneBranding' DESC,  StatuCom='Essai' DESC, StatuCom='EssaiPayant' DESC, StatuCom='EssaiDefinitif' DESC, StatuCom='Dégradé' DESC, StatuCom='DégradéDéfinitif' DESC ");

define('STATUT_DESC', " StatuCom='DégradéDéfinitif' DESC, StatuCom='Dégradé' DESC, StatuCom='EssaiDefinitif' DESC, StatuCom='EssaiPayant' DESC, StatuCom='Essai' DESC, StatuCom='AbonneBranding' DESC, StatuCom='Abonné' DESC ");

define('NB_PAR_PAGE', 50);

define('SELECT_VIDE', '- Aucun -');

define('NB_PAGES_AVANT_APRES_PAGINATEUR',30);

$ordreStatuTech = array('A mettre en ligne', 'En attente', 'A outsourcer','------');

?>

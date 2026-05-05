<?php

/**
 * Défini les globals SITE_ID, SITE_NAME et SITE_LABEL selon le param
 * @todo absolument résoudre se problème de variable globale qui sont plus affectées
 * @param string(2) $site: di, ne, ae, me,  ag,  ar, ag ou ar.
 */
function selection_site($site, $sName = 'www'){
        global $SITE_ID, $SITE_NAME, $SITE_LABEL, $__GLOB__;

         $SITE_ID = $site;
         Application::setSiteId($site);
         $SITE_NAME = $sName;
         Application::setSiteName($sName);
         $__GLOB__->SetVar('SITE_NAME',$SITE_NAME);
         $__GLOB__->SetVar('SITE_ID',$SITE_ID);

         if ($site=='ae') {
             $SITE_LABEL = 'ArchiExpo';
         }
         elseif ($site=='di') {
             $SITE_LABEL = "DirectIndustry";
         }
         elseif ($site=='ne') {
             $SITE_LABEL = 'NauticExpo';
         }
         elseif ($site=='me') {
             $SITE_LABEL = 'MedicalExpo';
         }
         elseif ($site=='ag') {
             $SITE_LABEL = 'AgriExpo';
         }
         elseif ($site=='ar') {
             $SITE_LABEL = 'AeroExpo';
         }
		 Application::setSiteLabel($SITE_LABEL);
         $__GLOB__->SetVar('SITE_LABEL',$SITE_LABEL);
}
?>

<?php
/**
 * @addtotheme 	detection_derives
 * @section definition_derives définition des dérives
 *
 * définition des tableaux info_deriv[id], script_deriv[id], param_deriv[id] , exclu_auto[]
 *
 * @todo  remplacer les dérives retiré : ID=6, ID=40  (et mettre à jour cette liste)
 */

/////////////////////////////////////////////
// script des dérives par ID  (Vous pouvez et devez précisez des params mais dans le tableau param_deriv

$script_deriv = array();
$script_deriv[0]   = "";
$script_deriv[1]   = "derive_contact_vide.php";
$script_deriv[2]   = ""; // derive_mail_vide.php
$script_deriv[3]   = "derive_contactsec_vide.php";
$script_deriv[4]   = "derive_zonegeo_vide.php";
$script_deriv[5]   = "derive_fiche_coef.php";
$script_deriv[6]   = "";
$script_deriv[7]   = "derive_dico.php";
switch ($SITE_ID) {
    case"di": $pattern = "nautice,archie,medicalex"; break;
    case"ne": $pattern = "directind,archie,mdeicalex"; break;
    case"ae": $pattern = "directind,nautice,medicalex"; break;
    case"me": $pattern = "directind,nautice,archie"; break;
} // switch
$param_deriv[7]="?pattern=".$pattern;
$script_deriv[8]   = "";
$script_deriv[9]   = "";
$script_deriv[10]  = "";
$script_deriv[13]  = "";
$script_deriv[16]  = "";
$script_deriv[17]  = ""; // Script derive_meme_pluriel.php supprimé des dérives.
$script_deriv[19]  = ""; //derive_doublon_produit.php
$script_deriv[20]  = "derive_lien_catsouscat.php";
$script_deriv[21]  = "";
$script_deriv[24]  = "derive_kw_seul.php";
$script_deriv[25]  = "";
$script_deriv[26]  = "derive_zonegeo.php";
$script_deriv[27]  = "derive_web_vide.php";
$script_deriv[28]  = "";
$script_deriv[29]  = "";
$script_deriv[30]  = "derive_tech_vide.php";
$script_deriv[31]  = "derive_idgroup_vide.php";
$script_deriv[32]  = "derive_erreurs_demande_15j.php";
$script_deriv[33]  = "derive_kwref_problem.php";
$script_deriv[37]  = ""; //
$script_deriv[38]  = "derive_kwref_seul.php";
$script_deriv[39]  = "derive_cat_synchro.php";
$script_deriv[40]  = "";
$script_deriv[44]  = ""; // derive_doublon_texte_CP.php
$param_deriv[44]="?date=0&body=noaff";
$script_deriv[46]  = "";
$script_deriv[47]  = "derive_abandon_liste.php";
$script_deriv[48]  = ""; // Script derive_meme_pluriel_langue.php supprimé des dérives.
// ANCIENNES DERIVES ACCESS
$script_deriv[49]  = "derive_aucun_commercial_fiche.php";
$script_deriv[50]  = "derive_commercial_fiche_ferme.php";
$script_deriv[51]  = "derive_abo_pas_en_ligne.php";
$script_deriv[52]  = "derive_statut_a_revoir.php";
$script_deriv[53]  = "derive_no_contact_actif.php";
$script_deriv[54]  = "derive_fiche_sans_zone_geo.php";
$script_deriv[55]  = "derive_cr_mail.php";
$script_deriv[57]  = "derive_asso_famille_vide.php";
$script_deriv[58]  = "derive_maison_mere.php";
$script_deriv[59]  = "derive_prod_a_supprimer.php";
// NOUVELLES DERIVES
//$script_deriv[60]  = "derive_societe_sans_correspondance.php";
$script_deriv[61]  = "derive_pb_mise_en_ligne_societe.php";
$script_deriv[62]  = "derive_point_virgule_contact.php";

$script_deriv[63]  = "derive_point_virgule_contact.php";
$param_deriv[63]="?type=Press";

$script_deriv[64]  = "derive_cat_sscat_vide.php";

$script_deriv[65]  = "derive_cat_sscat_vide.php";
$param_deriv[65]="?type=Sub&base=Sous";

$script_deriv[66]  = "derive_statut_fiche_offline.php";

$script_deriv[67]  = "derive_statut_fiche_offline.php";
$param_deriv[67]="?online=1";

$script_deriv[68]  = "derive_stat_access_a_jour.php";
$script_deriv[69]  = "derive_societe_a_abonne.php";
$script_deriv[70]  = "derive_produit_aucun_en_ligne.php";
$script_deriv[71]  = "derive_societe_champs_manquants.php";
$script_deriv[72]  = "";
$script_deriv[73]  = ""; //derive_mot_cle_non_traduit.php
$script_deriv[74]  = "derive_societe_nom_vide.php";
$script_deriv[75]  = "derive_pb_mise_en_ligne_assotech.php";
//$script_deriv[77]  = "derive_kwref_avec_souscatgenerique_disparue.php";
$script_deriv[78]  = "derive_cat_souscat_sans_correspondance.php";
$script_deriv[80]  = "derive_souscat_liensouscat_sans_correspondance.php";
//$script_deriv[81]  = "derive_kwref_generique_valide.php";
$script_deriv[82]  = "derive_societe_depassement_abonnement.php";
$script_deriv[83]  = ""; // Script "derive_societeOffLine_banniereOnLine.php" obsolète. Fichier supprimé des dérives.
$script_deriv[84]  = "";
$script_deriv[85]  = "derive_societe_boutonsDecoches.php";
$script_deriv[86]  = "derive_pdf_sansTitre.php";
$script_deriv[87]  = "";
$script_deriv[88]  = "derive_visiteur_existenceTestNewsLetter.php";
$script_deriv[89]  = ""; // derive_facture_abonne_pas_cochee.php
$script_deriv[90]  = "derive_pas_bouton_mise_en_ligne.php";
$script_deriv[91]  = ""; // Script "derive_banniere_online.php" obsolète. Fichier supprimé des dérives.
$script_deriv[92]  = ""; // Script "derive_vignette_online.php" obsolète. Fichier supprimé des dérives.
$script_deriv[93]  = "";
$script_deriv[94]  = "derive_contact_defaut_incomplet.php";
$script_deriv[95]  = "";
$script_deriv[96]  = "derive_fiche_online.php";
//$script_deriv[97]  = "derive_verif_access_on.php";
$script_deriv[98]  = "derive_maj_champ_com_vide_actionco.php";
$script_deriv[100] = "derive_date_actionco_vide.php";
$script_deriv[101] = ""; // derive_prod_kw_sans_corresp.php
$script_deriv[102] = "";
$script_deriv[103] = "derive_actionco_annonceurs_sans_corresp.php";
$script_deriv[104] = "derive_pdf_titre_vide.php";
//$script_deriv[105] = "derive_assocontactpays.php";
$script_deriv[106] = "derive_verif_statutcom.php";
$script_deriv[107] = "derive_pollution_fiche_a_faire.php";
$script_deriv[108] = "derive_produit_off_fiche_on.php";
$script_deriv[110] = "";
$script_deriv[111] = "derive_socprio_diff_assofamille.php";
//$script_deriv[112] = "derive_doublon_contact_pays.php";
//$script_deriv[114] = "derive_kwref_gen_cat_ss_corresp.php";
$script_deriv[116] = "derive_verif_tel.php";
$script_deriv[117] = "derive_mailcontactprincipal_mailpresse.php";
$script_deriv[120] = "derive_date_action_co_vide.php";
//$script_deriv[122] = "derive_statut_IVPN_absent.php";
$script_deriv[123] = "derive_syno_manque_langue.php";
$script_deriv[124] = "";
$script_deriv[125] = "derive_menage_abbreviation_societe.php";
$script_deriv[126] = "derive_doublon_de_pays_par_fiche.php";
$script_deriv[127] = ""; // derive_vignettes_et_annonceurs_sans_correspondance.php
$script_deriv[128] = ""; // derive_vignettes_anormales.php
$script_deriv[129] = "";
$script_deriv[130] = "";
$script_deriv[131] = "";
$script_deriv[132] = "";
$script_deriv[133] = "";
$script_deriv[134] = "derive_verif_images.php";
$script_deriv[135] = "";
$script_deriv[136] = "";
$script_deriv[137] = "";
$script_deriv[138] = "";
$script_deriv[139] = "";
//$script_deriv[140] = "derive_maj_PR.php";
$script_deriv[141] = "derive_categories_differentes.php";
//$script_deriv[142] = "derive_annonceurs_sans_societe_en_ligne.php";
$script_deriv[143] = "derive_actionco_6mois_2ans.php";
$script_deriv[144] = ""; // derive_lien_http_seul.php
$script_deriv[145] = "";
$script_deriv[146] = ""; // derive_facture_sup_14mois.php
$script_deriv[147] = "derive_doublons_sous_cat.php";
$script_deriv[149] = ""; // derive_facture_en_cours_et_plus_abonne.php
$script_deriv[150] = "";
$script_deriv[151] = "";
$script_deriv[154] = "derive_fiche_sans_assotech.php";
$script_deriv[155] = "derive_fiche_creaclient_online.php";
$script_deriv[156] = "";// derive_commercial_entierement_fermee.php
//$script_deriv[157] = "derive_pb_mise_en_ligne.php";
$script_deriv[159] = "derive_decalage_longueur_kwref_singulier_pluriel_Fr.php";
$script_deriv[160] = "derive_decalage_longueur_kwref_singulier_pluriel_En.php";
$script_deriv[161] = "derive_decalage_longueur_kwref_singulier_pluriel_De.php";
$script_deriv[162] = "derive_decalage_longueur_kwref_singulier_pluriel_Es.php";
$script_deriv[163] = "derive_decalage_longueur_kwref_singulier_pluriel_It.php";
$script_deriv[164] = "derive_PDF_pas_impossible.php";
$script_deriv[165] = "derive_video_pas_impossible.php";
$script_deriv[166] = ""; // derive_ouAcheter_pas_impossible.php
$script_deriv[167] = ""; // derive_contactUs_pas_impossible.php
$script_deriv[168] = "derive_lack_IVPN_status.php";
$script_deriv[169] = "derive_set_customer_StatuCom.php";

$script_deriv[170] = "";
$script_deriv[171] = "derive_must_have_statutTech.php";
$script_deriv[172] = "derive_announcersHavingSameName.php";
$script_deriv[176] = "derive_phone_numbers.php";
$script_deriv[177] = ""; // derive_societeRequestButtonChecker.php
$script_deriv[187] = ""; // derive_reqStatusForNewExhibitor.php
$script_deriv[188] = ""; // derive_nobuttonForOnlineSociete.php
$script_deriv[189] = ""; // derive_moreThanOneCatPerSponsor.php
$script_deriv[191] = "derive_abnormalBanners.php";
$script_deriv[192] = ""; // derive_abnormalThumbnails.php
//$script_deriv[193] = "derive_reallocation_of_actionCo.php";
$script_deriv[195] = "derive_labelSocieteRef.php";

$script_deriv[197] = "deriveFicheStatuTechObsolete.php";
$script_deriv[198] = "deriveCatDefSite.php";
$script_deriv[199] = "deriveAssoFamille.php";
$script_deriv[200] = "deriveFillialeSansFamille.php";
$script_deriv[201] = "deriveDoublonPDF.php";
$script_deriv[202] = "deriveFamilleSansMaisonMere.php";
$script_deriv[203] = "deriveRevendeurAgenceADefinirEnLigne.php";
$script_deriv[204] = "deriveManqueDateDerniereMAJ.php";

$script_deriv[210] = "derive_old_crea.php";

//////////////////////////////////////////////////////
//  les dérives qui n'ont pas le droit d'être auto
//////////////////////////////////////////////////////
$exclu_auto = array();
$exclu_auto[] = 8;

/////////////////////////////////////////////////////
// le tableau des domaines
/////////////////////////////////////////////////////

$domains["di"] = array(
"www.directindustry.com",
"di5.directindustry.com",
"di6.directindustry.com",
"di8.directindustry.com",
"directindustry.com",
"www.direct-industry.com",
"directindustry.net",
"direct-industry.net",
"www.directindustry.net",
"www.direct-industry.net",
"www.industryplatform.com",
"industryplatform.com",
"www.industryserver.com",
"industryserver.com",
"www.agriexpo.online",
"agriexpo.online",
"www.industryzoom.com",
"industryzoom.com",
"www.directindustry.biz",
"directindustry.biz",
"www.directindustry.info",
"directindustry.info",
"forumindustry.com",
"www.forumindustry.com",
"2ai.com",
"www.2ai.com",
"www.directindustry.de",
"directindustry.de",
"www.directindustry.fr",
"directindustry.fr",
"www.directindustry.co.uk",
"directindustry.co.uk",
"www.directindustry.it",
"directindustry.it",
"www.directindustry.com.mx",
"directindustry.com.mx",
"www.directindustry.es",
"directindustry.es",
"www.directindustry.us",
"directindustry.us");

$domains["ne"] = array(
"www.nauticexpo.com",
"ne5.nauticexpo.com",
"ne6.nauticexpo.com",
"ne8.nauticexpo.com",
"nauticexpo.cn",
"www.nauticexpo.cn",
"nauticexpo.com",
"www.nautic-expo.com",
"e-nautic.com",
"www.e-nautic.com",
"enautic.com",
"www.enautic.com",
"www.expo-nautic.com",
"expo-nautic.com",
"exponautic.com",
"www.exponautic.com",
"nautic-expo.biz",
"www.nautic-expo.biz",
"nautic-expo.net",
"www.nautic-expo.net",
"nauticexpo.biz",
"www.nauticexpo.biz",
"nauticexpo.net",
"www.nauticexpo.net",
"nautical-expo.com",
"www.nautical-expo.com",
"nauticalexpo.com",
"www.nauticalexpo.com",
"www.nauticexpo.co.uk",
"nauticexpo.co.uk",
"www.nauticexpo.de",
"nauticexpo.de",
"www.nauticexpo.it",
"nauticexpo.it",
"www.nauticexpo.fr",
"nauticexpo.fr",
"nautic-expo.fr",
"www.nautic-expo.fr",
"www.nauticexpo.com.mx",
"nauticexpo.com.mx",
"www.nauticexpo.es",
"nauticexpo.es",
"www.nauticexpo.us",
"nauticexpo.us");

$domains["ae"] = array(
"www.archiexpo.com",
"www.archiexpo.it",
"www.archiexpo.de",
"www.archiexpo.fr",
"www.archiexpo.es");

$domains["me"] = array(
"www.medicalexpo.com",
"www.medicalexpo.it",
"www.medicalexpo.de",
"www.medicalexpo.fr",
"www.medicalexpo.es",
"www.medical-expo.com",
"www.medical-expo.it",
"www.medical-expo.de",
"www.medical-expo.fr",
"www.medical-expo.es");

?>

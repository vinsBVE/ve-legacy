<?php
/**
 * Auteur : Hervé BERAUD
 * Date   : 11/05/2012
 *
 * Description ;
 *    Lister les repertoire de relances et
 *    refactorer le nom des fichiers eml mals généré.
 *    Certaines relances mail ont vu leurs noms mal ce formater,
 *    il leur manque le numéro de facture.
 *    Tous les fichiers déjà existant avec un nom correct mais également
 *    en version erroné seront écrasé, seul un avertissement sera loggé.
 *    Actuellement le nom est sous ce format là :
 *       di-82505-.eml
 *    Il devrait être sous ce format là :
 *       di-82505-21045.eml
 *
 * Usage :
 *    php -f relanceFactureRename.php
 **/

/**
 * Extraire les information de generation du nom du mail.
 **/
function extractFileNameFromBody($file) {
  // Tester l'existance du fichier
  if(!file_exists($file)) {
    echo "Fichier introuvable : " . $file;
    return false;
  }
  // Ouvrir le fichier
  if(!$fp = fopen($file, 'r')) {
    echo "Ouverture impossible : " . $file;
    return false;
  }
  // Extraire le contenu du fichier
  while(($ligne = fgets($fp)) !== FALSE) {
    // Extraire l'entete qui va déterminer le nom du fichier
    if(preg_match("/<!--{([a-z]*)-([0-9]*)-([0-9]*)}-->/iU",$ligne,$matches)) {
      if(!empty($matches)) {
        $emailSiteId = $matches[1];
        $emailNumPF = $matches[2];
        $emailNumFacture = $matches[3];
        fclose($fp);
        return($emailSiteId.'-'.$emailNumPF.'-'.$emailNumFacture.'.eml');
      }
    }
  }
  return(false);
}

// Débuter le traitement.
$portails = array('di', 'ae', 'ne', 'me');
// Pour chaques site
foreach($portails as $site) {
  // Pour chaque niveaux
  for($niveau=1; $niveau<5; $niveau++) {
    $repertoire = '/home/dirind/www/www/data_' . $site . '/facture-pdf/relances_' . $site . '/niveau' . $niveau;
    echo "============================================================================================\n\n";
    echo "traitement sur : " . $repertoire . "\n\n";
    echo "============================================================================================\n\n";
    // Quitter en cas d'echec d'ouverture du repertoire
    if(!$pointeurRepo = opendir(
      $repertoire
    )) {
      echo "Error Directory";
      exit(1);
    }

    // Lister le repertoire correspondant au niveau
    $compteur = 0;
    while(FALSE !== ($entree = readdir($pointeurRepo))) {
      if('.' != $entree && '..' != $entree) {
        if(preg_match('/^.*-\.eml$/', $entree)) {
          $ancienNom  = $repertoire . '/' . $entree;
          $nouveauNom = $repertoire . '/' . extractFileNameFromBody($repertoire . "/" . $entree);
          echo "Avant : " . $ancienNom . "\n";
          echo "Après : " . $nouveauNom . "\n";
          // Verifier si le fichier cible existe déjà et lancer un avertissement
          if(file_exists($nouveauNom)) {
            echo "!!! Attention fichier déjà existant, il va être écrasé !!!\n";
          }
          // Renommer
          if(!rename($ancienNom, $nouveauNom)) {
            echo "!!! Erreur durant le renommage !!!\n";
            continue;
          }
          echo "Renommage ok...\n";
          $compteur++; 
        }
      }
    }

    closedir($pointeurRepo);
    echo "\n\nNombre de fichiers déplacés : " . $compteur . "\n\n";
  }
}
?>

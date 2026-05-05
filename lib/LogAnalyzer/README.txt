Il suffit d'inclure le fichier logAnalyzer.inc.php pour pouvoir utiliser le module. 

Ce fichier se charge de calculer le bon chemin d'include pour tout le module qu'on soit en traitementGlobal ou pas 
et inclue les fichiers de classe correctement pour utilisation. Attention toutefois: hors du traitementGlobal, la
sauvegarde des résultat d'analyse en base de donnée ne pourra pas fonctionner (car il manquera la fonction
mysql_load_balanced_query).

Le répertoire config contient des exemples de config xml.

<?php
if (!class_exists('CssGenerator',false)) {
    if (!class_exists('VirtualExpoEnvironnement',false)) {
        include(dirname(__FILE__) . '/VirtualExpoEnvironnement.class.php');
    }

    /**
     * Classe pour la gestion "light" de la génération des CSS
     * (sans passer par traitement global).
     * 
     * Cette classe est prévu pour être instanciée depuis un script qui ne
     * passe pas par traitementGlobal afin de rendre moins lourd la génération
     * des css.
     */
    class CssGenerator {

        /**
         * Contenu du css généré
         *
         * @ var string
         * @protected
         */
        var $cssContent;

        /**
         * Tableau des variables d'environnement virtual expo.
         *
         * @ var array
         * @private
         */
        var $virtualExpoEnvironmentVars = array();

        /**
         * Initialisation des variables utiles et construction du contenu du css.
         * 
         * Constructeur compatible php5 (appellé par le constructeur php4)
         * On fait une vérification basique du nom du fichier qu'on recoit.
         * - Si il n'a pas pour extension .css.php on sort (ca ne doit normalement
         * pas arriver si on redirige correctement dans apache)
         * - Si le fichier résultant n'existe pas on sort.
         * 
         * On rend ensuite disponible toutes les variables d'environnement de VirtualExpo
         * ainsi que les paramètre GET dans le contexte de la fonction avant d'inclure le fichier
         * css à générer et de récupérer son contenu par le buffer de sortie.
         * 
         * Pour les tests et pour être sur que le css est bien généré par cette classe, on peut
         * rajouter une marqueur "Généré par..." en tête du css avec le paramètre $addGeneratedByMarker
         *
         * @param string $cssScriptUri Le chemin http vers le fichier
         * @param boolean $addGeneratedByMarker Ajouter un marqueur "Généré par..."
         * @public          
         */
        function __construct($cssScriptUri, $addGeneratedByMarker=false) {
            global $SITE_ID, $SITE_NAME,$SITE_LABEL;
            
            // On vérifie que le script demandé à la bonne extension.
            // @todo: supprimer l'extension mytest en production.
            if (!preg_match('/\.css\.php$/', $cssScriptUri)) {
                $this->dieGracefully();
            }

            // Récupération des variable d'environnement VirtualExpo
            $this->getVirtualExpoEnvironmentVars();

            // On fait un seul array avec les variables d'environnement VirtualExpo et $_GET
            $allCssVars = array_merge($_GET, $this->virtualExpoEnvironmentVars);

            // On génère le chemin vers le script qui contient le css à générer
            $cssScriptFilename = '/home/dirind/www/';
            $cssScriptFilename .= $this->virtualExpoEnvironmentVars['SITE_NAME'] . $cssScriptUri;

            // On vérifie que le fichier existe
            if (!file_exists($cssScriptFilename)) {
                $this->dieGracefully();
            }

            
            // Toute les variables doivent être connues dans le contexte
            // de la fonction avant l'inclusion du fichier css
            foreach ($allCssVars as $varName => $varValue) {
                $$varName = $varValue;
            }

            /**
             * obligé de rajouter ca pour pouvoir utiliser make_url_site dans les 
             * .css.php
             */
            
            //$SITE_NAME = $this->virtualExpoEnvironmentVars['SITE_NAME'];
            //$SITE_ID = $this->virtualExpoEnvironmentVars['SITE_ID'];
            //$SITE_LABEL = $this->virtualExpoEnvironmentVars['SITE_LABEL'];
            
            // On récupère le contenu du css généré en output buffering
            ob_start();
            include($cssScriptFilename);
            $this->cssContent = ob_get_clean();

            // On rajoute le marqueur "Généré par..." si demandé
            if ($addGeneratedByMarker) {
                $generatedByMarker = "/* Généré par " . get_class($this) . " */\n";
                $this->cssContent = $generatedByMarker . $this->cssContent;
            }
        }

        /**
         * Stocke dans le table CssGenerator::virtualExpoEnvironmentVars les
         * variables d'environnement virtualExpo.
         * 
         * @private
         */
        function getVirtualExpoEnvironmentVars() {
            // On récupère les variables d'environnement dont on a besoin
            $virtualExpoEnvironnement = new VirtualExpoEnvironnement($_SERVER["HTTP_HOST"]);
            $this->virtualExpoEnvironmentVars = $virtualExpoEnvironnement->GetEnvironnement();
        }

        /**
         * Output des headers http et du contenu du css.
         * 
         * - Le type doit être text/css
         * - Pas de cache navigateur
         * - Date d'expiration dans le passé pour être certain
         * du point précédent.
         * .
         * On force le remplacement des headers au cas ou il y ait
         * un appel header contradictoire dans le script de génération du css.
         *
         * @public
         */
        function render() {
            // On envoit le bon header (on le remplace au cas ou la ligne
            // ait déjà été rencontrée dans le fichier inclus) 
            header('Content-type: text/css', true);
            header('Cache-control: no-cache, must-revalidate');
            header('Expires: Mon, 14 Aug 1971 00:00:00 GMT');
            print $this->cssContent;
        }

        /**
         * Fonction pour faire mourrir le script de façon propre
         * 
         * Envoi une commentaire css iniquant qu'il n'y a pas de css
         * correspondant et fini le script.
         * 
         * @protected
         */
        function dieGracefully() {
            $this->cssContent = '/* Css Inexistant */';
            $this->render();
            die();
        }
    }
}
?>

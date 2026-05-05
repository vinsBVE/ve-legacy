<?php
/**
 * Classe statique de gestion des permissions selon le StatutCom des société.
 *
 * @see http://www.directindustry.com/private/PermissionsManager.php
 */
class Permissions
{

    /**
     * Définit si les permissions ont été initialisés.
     *
     * @var bool
     */

    public static $initialized = false;
    /**
     * Tableau d'association entre les anciens et les prochain statutCom.
     *
     * @var array
     */
    public static $AssoStatutOld2New = false;

    /**
     * Tableau de permissions.
     *
     * @var array
     */
    public static $PermissionsArray = false;

    /**
     * Tableau de libellés de statutCom.
     *
     * @var array
     */
    public static $StatutComLabelsArray = false;

    /**
     * Tableau de couleurs de statutCom.
     *
     * @var array
     */
    public static $StatutComColorsArray = false;

    /**
     * Tableau descriptif des Permissions.
     *
     * @var array
     */
    public static $PermissionsDescriptionArray = false;

    /**
     * String décrivant l'expression réguliere.
     *
     * @var string
     */
    public static $regexpHideText = false;

    /**
     * Initialisation des arguments de la classe.
     *
     * @param mixed $incFilePath Chemin vers le fichier des droits à inclure, si FALSE on charge celui par defaut (Permissions.inc.php).
     *
     * @return void
     */
    private static function _init($incFilePath = false)
    {
        //Si on a pas initialisé les attributs
        if(!self::$initialized) {
            $Permissions = array();
            $AssoOld2New = array();
            $Labels = array();
            $Colors = array();
            $PermissionsDescription = array();
            if(!$incFilePath) {
                include(self::getIncFilePath());
            } else {
                include($incFilePath);
            }
            self::$PermissionsArray = $Permissions;
            self::$AssoStatutOld2New = $AssoOld2New;
            self::$StatutComLabelsArray = $Labels;
            self::$StatutComColorsArray = $Colors;
            self::$PermissionsDescriptionArray = $PermissionsDescription;
            self::$regexpHideText = $regexpHideText;
            self::$initialized = true;
        }
    }

    /**
     * Force la récupération des tableaux dans le fichier .inc au prochain appel de self::_init().
     *
     * @return void
     */
    public static function raz()
    {
        self::$initialized = false;
    }

    /**
     * Retourne le path du fichier des permissions à inclure.
     *
     * @return string
     */
    public static function getIncFilePath()
    {
        return Application::getPathBeginning().'/scripts/Permissions/Permissions.inc.php';
    }

    /**
     * Retourne la liste de tous les statutcoms gérés dans la classe (new + old).
     *
     * @return array
     */
    public static function getAllStatutCom()
    {
        $all = array();
        $new = array_keys(self::$PermissionsArray);
        foreach ($new as $newStatutCom) {
               $all[$newStatutCom] = $newStatutCom;
               if ($old = self::getOldAssociatedStatutComs($newStatutCom)) {
                   foreach ($old as $oldStatutCom) {
                       $all[$oldStatutCom] = $oldStatutCom;
                   }
               }
        }
        return $all;
    }

    /**
     * Retourne le nouveau StatutCom associé à l'ancien StatutCom donné en paramètre.
     *
     * @param int $OldStatutCom Ancien StatutCom.
     *
     * @return int
     */
    public static function getNewAssociatedStatutCom($OldStatutCom)
    {
        if (isset(self::$AssoStatutOld2New[$OldStatutCom])) {
            return self::$AssoStatutOld2New[$OldStatutCom];
        }

        return $OldStatutCom;
    }

    /**
     * Fonction qui fait le contraire de getNewAssociatedStatutCom
     * et qui retourne un array de vieux statutcom, false si pas de résultats
     *
     * @param int $NewStatutCom
     *
     * @return array
     */
    public static function getOldAssociatedStatutComs($NewStatutCom)
    {
        $oldStatutCom = array();

        foreach (self::$AssoStatutOld2New as $old=>$new) {
            if ($new==$NewStatutCom){
                $oldStatutCom[$old] = $old;
            }
        }

        if (count($oldStatutCom)) {
            return array_values($oldStatutCom);
        }

        return FALSE;
    }

    /**
     * Retourne le texte passé en parametre en le transformant ou non.
     *
     * Si le statut l'autorise on affiche le texte tel quel, sinon on remplace chaque caractere par un 'X'.
     *
     * @param string $txt     Ex: totopipobingo
     * @param int    $statuCom Ex: 3 (Abonné)
     * @param string $cssClass [optional]
     * @param bool   $forceClaire [optional]
     *
     * @return string
     */
    public static function hideText($txt, $statuCom, $cssClass=true, $forceClaire=false)
    {
        //si le statut implique que l'on doit cacher le texte
        if (!$forceClaire && !self::getPermission('SHOW_REQUEST_INFOS', $statuCom)) {
            //on remplace les saut de ligne html par un \n
            $txt = preg_replace("/<br ?\/?>/", "\n", $txt);
            //on remplace les caractères à cacher par des X
            $xxx = preg_replace(self::$regexpHideText, 'X', $txt);
            //et finalement on retourne le texte en y rajoutant les balise html correspondant à des sauts de ligne (pour l'instant juste les <br />)
            $xxx = str_replace("\n", '<br />', $xxx);

            //si on a précisé un class css ou qu'on veut celle par défaut
            if ($cssClass) {
                return '<span class="'.($cssClass===true ? 'hidenText' : $cssClass).'">'.$xxx.'</span>';
            } else {
                return $xxx;
            }
        }
        return $txt;
    }

    /**
     * Retourne le numéro de téléphone passé en parametre en le transformant ou non.
     *
     * Si le statut l'autorise on affiche le texte tel quel, sinon on remplace chaque caractere par un 'X'.
     *
     * @param string $txt     Ex: +12 (0) 34 567 890
     * @param int    $statuCom Ex: 3 (Abonné)
     * @param string $cssClass [optional]
     * @param bool   $forceClaire [optional]
     *
     * @return string
     */
    public static function hidePhone($txt, $statuCom, $cssClass=true, $forceClaire=false)
    {
        //si on a pas le droit d'afficher ces infos
        if(!$forceClaire && !self::getPermission('SHOW_REQUEST_INFOS', $statuCom)) {
            //on essaie de récupérer l'indic
            if(preg_match("/^(\+[0-9]+ (\(0\) )?)([0-9 ]+)$/", $txt, $out)) {
                if($out[1] && $out[3]) {
                    //si on y arrive
                    $indic = $out[1];
                    $txt = $out[3];
                } else {
                    //sinon pas grave, on cache tout
                    $indic = '';
                }
            }
            //retour du numéro
            if($cssClass) {
                return '<span class="'.($cssClass===true ? 'hidenText' : $cssClass).'">'.$indic.preg_replace("/[^ ,;.:@]/", 'X', $txt).'</span>';
            } else {
                return preg_replace("/[^ ,;.:@]/", 'X', $txt);
            }
        }
        return $txt;
    }

    /**
     * Retourne la permission pour une Action donné en fonction d'un StatutCom.
     *
     * @param string $Action               Ex: SHOW_PDF
     * @param int    $StatutCom    [optional] Ex: 3 (Abonné) => Si le statutCom n'est pas spécifié on retourne un tableau contenant tous les statutcom de la condition
     * @param bool   $Values [optional] => Si le statutCom n'est pas spécifié on retourne un tableau contenant tous les statutcom de la condition et leur valeur si $Values=true
     *
     * @return array
     */
    public static function getPermission($Action, $StatutCom=false, $Values=false)
    {
        self::_init();
        $inverse = false;
        if (mb_substr($Action, 0, 1, PROJECT_CHARSET) == '!') {
            $inverse = true;
            $Action = mb_substr($Action, 1, NULL, PROJECT_CHARSET);
        }
        if($StatutCom !== false) {
            $StatutCom = self::getNewAssociatedStatutCom($StatutCom);
            $permission = false;

            if(isset(self::$PermissionsArray[abs($StatutCom)][$Action])) {
                $permission = self::$PermissionsArray[abs($StatutCom)][$Action];
            }
            return $permission;
        } else {
            //Tableau des StatutCom a inclure dans le IN () de la requete
            $StatutCom_A_Inclure = array();
            foreach(self::$PermissionsArray as $StatutCom=>$Permissions) {
                if((!$inverse and $Permissions[$Action]) or ($inverse and !$Permissions[$Action]) or $Values){
                    //Le nouveau statutCom est a inclure dans la requete
                    if($Values) {
                        $StatutCom_A_Inclure[$StatutCom] = $Permissions[$Action];
                    } else {
                        $StatutCom_A_Inclure[$StatutCom] = $StatutCom;
                    }

                    //On récupere maintenant tous les vieux statutcom correspondant
                    if($oldStatutComs = self::getOldAssociatedStatutComs($StatutCom)) {
                        foreach($oldStatutComs as $oldStatutCom) {
                            if($Values) {
                                $StatutCom_A_Inclure[$oldStatutCom] = $StatutCom_A_Inclure[$StatutCom];
                            } else {
                                $StatutCom_A_Inclure[$oldStatutCom] = $oldStatutCom;
                            }
                        }
                    }
                }
            }
            return $StatutCom_A_Inclure;
        }
    }

    /**
     * Fonction quasi-identique a getPermission avec la condition d'un statutcom positif.
     *
     * @param string $Action    Permission à récupérer.
     * @param int    $StatutCom StatutCom de la société.
     *
     * @return array
     */
    public static function getPermissionOnLine($Action, $StatutCom)
    {
        //Si le statut com est onLine, on calcul la permission, sinon c'est meme pas la peine
        if(self::isOnLine($StatutCom)){
            return self::getPermission($Action, $StatutCom);
        }

        return FALSE;
    }

    /**
     * Retourne true si un StatutCom est visible, false sinon.
     *
     * @param int $StatutCom StatutCom de la société Ex: 3 (Abonné).
     *
     * @return bool
     */
    public static function isOnLine($StatutCom)
    {
        // Le StatutCom est considéré en ligne s'il est supérieur à 0.
        return ($StatutCom > 0);
    }

    /**
     * Copie de restricted/Degrade.func.php -> getIndiceProd()
     * réécrite de maniere plus générique, et dans le but de ne plus inclure restricted/Degrade.func.php nul part
     *
     * fonction retournant un tableau  d'indices calculé pour avoir le meme pas par rapport un total d'element du tableau:
     * ex:
     *     - filterArrayIndices(10, 2) = array(0, 5);
     *     - filterArrayIndices(10, 3) = array(0, 3, 6);
     *     - filterArrayIndices(10, 5) = array(0, 2, 4, 6, 8);
     *
     * @param int $nbTotal : taille du tableau a filtrer
     * @param int $nbMax [optional] : nombre d'elements souhaités
     *
     * @return array : liste des indices des produits a sélectionner
     */
    public static function filterArrayIndices($nbTotal, $nbMax=false)
    {
        if(!$nbMax or is_array($nbMax)){
            $nbMax = 5;
        }
        $intervalle = round(($nbTotal / $nbMax), 1);
        //si intervalle < 1 c'est qu'on n'a pas les 5 produits => je force a 1 pour prendre tous les produits de la societe
        if($intervalle < 1){
            $intervalle = 1;
        }
        for($i=0; $i<$nbMax; $i++){
            $indice = round(($intervalle*$i) + 1, 0) - 1;
            if($indice < $nbTotal){
                $listeIndice[] = $indice;
            }
        }
        return $listeIndice;
    }

    /**
     * Retourne le Libellé d'un StatutCom.
     *
     * @param int $StatutCom Le Statutcom Ex: 3 (Abonné).
     *
     * @return string
     */
    public static function getLabel($StatutCom)
    {
        self::_init();
         $label = self::$StatutComLabelsArray[$StatutCom];
         return $label;
    }

    /**
     * Retourne la couleur associé a un StatutCom.
     *
     * @param int $StatutCom Le StatutCom.
     *
     * @return string
     */
    public static function getColor($StatutCom)
    {
        self::_init();
        $color = self::$StatutComColorsArray[$StatutCom];
        return $color;
    }

    /**
     * @return array
     */
    public static function getColorArray()
    {
        self::_init();
        return self::$StatutComColorsArray;
    }

    /**
     * Récupère la description de la permission.
     *
     * @param int $Permission
     *
     * @return string
     */
    public static function getDescription($Permission)
    {
        self::_init();

        if (isset(self::$PermissionsDescriptionArray[$Permission])) {
            return self::$PermissionsDescriptionArray[$Permission];
        }

        return '';
    }

    /**
     * Retourne une clause ORDERBY sur une Action (ex: sur COEFF_RESULT_TAB).
     *
     * @param string $Action    Définit la permission à ordonner.
     * @param string $Sens      [optional]       'ASC' ou 'DESC' (default: DESC)
     * @param string $FieldName [optional] le nom de champ utilisé (en cas d'alias dans la requete)
     *
     * @return string
     */
    public static function getSQLOrderBy($Action, $Sens='DESC', $FieldName = 'Societe.StatutCom')
    {
        self::_init();
        $StatutCom_A_Inclure = self::getPermission($Action, false, true);

        //On regroupe par valeur
        $revert = array();
        foreach($StatutCom_A_Inclure as $StatutCom=>$value){
            if(!isset($revert[$value]))        $revert[$value]=array();
            $revert[$value][] = $StatutCom;
        }

        //On fait le tri
        if($Sens=='ASC'){
            ksort($revert);
        }
        elseif($Sens=='DESC'){
            krsort($revert);
        }

        $orderBy = array();
        foreach($revert as $value=>$statutComs){
            $orderBy[] = $FieldName.' IN ('.implode(', ', $statutComs).') '.$Sens;
        }
        return implode(",\n", $orderBy);
    }

    /**
     * Retourne une clause sql de filtrage sur les StatutCom.
     *
     * @param string $Action Définit la permission à filtrer, Ex: SHOW_PDF (si false, pas de filtre).
     *
     * Si on spécifie en premier caractère de la fonction un !, alors on prendra le contraire. (? je ne comprends pas ce commentaire de pop).
     *
     * @param bool   $OnlyOnline [optional] Définit si la société doit être en ligne.
     * @param string $FieldName [optional] le nom de champ utilisé (en cas d'alias dans la requete).
     *
     * @return string
     */
    public static function getSQLFilter($Action, $OnlyOnline = false, $FieldName = 'Societe.StatutCom')
    {
        self::_init();
        if($Action) {
            $StatutCom_A_Inclure = self::getPermission($Action);
            if(!$OnlyOnline) {
                $StatutCom_A_InclureTMP = $StatutCom_A_Inclure;
                $StatutCom_A_Inclure = array();
                foreach($StatutCom_A_InclureTMP as $StatutCom){
                    $StatutCom_A_Inclure[$StatutCom] = $StatutCom;
                    $StatutCom_A_Inclure[-$StatutCom] = -$StatutCom;
                }
            }

            if(count($StatutCom_A_Inclure)) {
                $return = ' '.$FieldName.' IN ('.implode(', ', $StatutCom_A_Inclure).') ';
            } else {
                $return = ' 1=1 ';
            }
        } elseif($OnlyOnline) {
            $return = ' ' . $FieldName . ' > 0 ';
        } else {
            $return = ' ';
        }
        return $return;
    }

    /**
     * Raccourci a getSQLFilter avec $OnlyOnline.
     *
     * @return string
     */
    public static function getSQLFilterOnLine($Action = false, $FieldName = 'Societe.StatutCom')
    {
        return self::getSQLFilter($Action, true, $FieldName);
    }

    /**
     * Retourne l'export du tableau de permissions (plus lisible).
     *
     * @return string
     */
    public static function exportPermissions2HTMLTable()
    {
        self::_init();
        $HTML.= '
            <table>
                <thead>
                    <tr>
                        <th>Label</th>'."\n";

        foreach(array_keys(self::$PermissionsArray) as $StatutCom){
            $HTML.= '    <th>'.Permissions :: getLabel($StatutCom).' ('.$StatutCom.')</th>'."\n";
        }

        $HTML.= '    </tr>
                    <tr>
                        <th>Vieux StatutComs<br/>Associés</th>'."\n";
        foreach(array_keys(self::$PermissionsArray) as $StatutCom){
            $HTML.= '    <th>'.implode(',<br/>', self::getOldStatutComLabelForNewOne($StatutCom)).'</th>'."\n";
        }

        $HTML.= '    </tr>
                </thead>
                <tbody>'."\n";

        foreach(array_keys(reset(self::$PermissionsArray)) as $Droit){
            $description = str_replace('"', '&quot;', Permissions::getDescription($Droit));

            $HTML.= '<tr>'."\n";
            $HTML.= '    <td class="permission" title="' . $description . '">'.$Droit.'</td>'."\n";

            foreach(array_keys(self::$PermissionsArray) as $StatutCom){
                $Permission = self::getPermission($Droit, $StatutCom);
                if(is_bool($Permission)){
                    $result = ($Permission?'<span style="color:green">Oui</span>':'<span style="color:red">Non</span>');
                }else{
                    $result = '<span style="color:blue">'.$Permission.'</span>';
                }
                $HTML.= '    <td>'.$result.'</td>'."\n";
            }
            $HTML.= '</tr>'."\n";
        }
        $HTML.= '</tbody>'."\n";
        $HTML.= '    </table>'."\n";

        return $HTML;
    }

    /**
     * Retourne un tableau de vieux libéllés en correspondance avec le nouveau StatutCom passé en paramètre.
     *
     * @param int $newStatutCom Nouveau StatutCom.
     *
     * @return array
     */
    public static function getOldStatutComLabelForNewOne($newStatutCom)
    {
        $oldArray = array();

        foreach (self::$AssoStatutOld2New as $old => $new) {
            if ($newStatutCom == $new) {
                $oldArray[$old] = self::getLabel($old) .' (' . $old . ')';
            }
        }
        return $oldArray;
    }
}
?>

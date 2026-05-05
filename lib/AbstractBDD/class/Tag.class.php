<?php
/** 
*Classe gérant les balises contenues dans le fichier XML
* @param $tag_array Tableau contenant les balises filles de la balise actuelle
* @param $name Nom de la balise actuelle
* @param $data Texte éventuel dans la balise
* @param $parentTag Balise parente de la balise actuelle
* @param $attr_array Attributs éventuels de la balise actuelle
*/

class Tag
{
    var $tag_array;
    var $name;
    var $data;
    var $parentTag;
    var $attr_array;

    /** 
	* Constructeur de la classe tag 
	*/
    function Tag()
    {
        $this->tag_array = array();
        $this->data = "";
        $this->name = "";
        $this->parentTag = NULL;
    }

    /** 
	* Recherche la liste des balises (objets tag) contenus dans la balise désignée par le paramètre $name
    * @param $name Nom de la balise recherchée
    * @return Un tableau d'objets de type tag contenant la liste des balises parentes à la balise $name
    */
    function getElementsByTagName($name)
    {
        $tag_list = new Tag();
        foreach ($this->tag_array as $tag)
        {
            if($tag->name == $name)
            {
                array_push($tag_list->tag_array, $tag);
            }
        }
        return $tag_list;
    }
    
    /** 
	* Récupère le texte contenu entre les balises en désignant la balises concernée par son index dans
	* un tableau d'objets tag renvoyé par getElementsByTagName
    * @index $index index de l'élément du tableau
    * @return Un tableau d'objets de type tag contenant la liste des balises parentes à la balise $name
    */
    function getDataItem($index)
    {
        return $this->tag_array[$index]->data;
    }
    
    /** 
	* Retourne le nombre de balises filles de la balise actuelle
    * @return le nombre de balises filles de la balise actuelle
    */
    function getSize()
    {
        return count($this->tag_array);
    }
}
?>

<?php

/** 
* Classe gérant le parseur XML
* @param $xml_parser Tableau contenant les balises filles de la balise actuelle
* @param $xml_file Fichier XML à parser
* @param $root Racine du document XML
* @param $parentTag Balise parente de la balise actuelle
* @param $currentTag Balise actuellement parsée
*/
class AbstractBddXMLParser
{
    var $xml_parser;
    var $xml_file;
    var $root;
    var $parentTag;
    var $currentTag;

    /**
	* retourne un objet tag correspondant à la racine du document XML
    * @return un objet tag correspondant à la racine du document XML
    */
    function documentElement()
    {
        return $this->root->tag_array[0];
    }
    
    /**
	* constructeur de la classe XML_Parser 
	*/
    function AbstractBddXMLParser()
    {
        $this->xml_parser = xml_parser_create();
        xml_set_object($this->xml_parser, $this);
        xml_set_element_handler($this->xml_parser, "startTag", "endTag");
        xml_set_character_data_handler($this->xml_parser, "characterData");            

        $this->xml_file = "";
        $this->root = new tag();
        $this->parentTag = &$this->root;
        $this->currentTag = NULL;
        }

    /** 
	* Destructeur de la classe XML_Parser (à appeler explicitement car PHP 4 ne gère par les destructeurs de classe) 
	*/
    function destroy()
    {
        xml_parser_free($this->xml_parser);
    }

    /** 
	* Fonction Callback appelée par le parseur XML EXPAT lors de l'ouverture d'une balise dans le fichier XML
    * @param $parser Parseur XML
    * @param $name Nom de la balise parsée
    * @param $attrs Attributs éventuels de la balise parsée
    */
    function startTag($parser, $name, $attrs)
    {
        array_push($this->parentTag->tag_array, new tag());
        $indice = count($this->parentTag->tag_array)-1;
        $this->parentTag->tag_array[$indice]->name = $name;
        $this->parentTag->tag_array[$indice]->parentTag = &$this->parentTag;
        $attrs?$this->parentTag->tag_array[$indice]->attr_array = $attrs:0;
        $this->parentTag = &$this->parentTag->tag_array[$indice];
        $this->currentTag = &$this->parentTag;
            
    }

    /** 
	* Fonction Callback appelée par le parseur XML lors de la fermeture d'une balise dans le fichier XML
    * @param $parser Parseur XML
    * @param $name Nom de la balise parsée
    */
    function endTag($parser, $name)
    {
        $this->parentTag = &$this->parentTag->parentTag;
    }

    /** 
	* Fonction Callback appelée par le parseur XML lors de la rencontre de texte ne correspondant par à une balise
    * @param $parser Parseur XML
    * @param $data Texte lu
    */
    function characterData($parser, $data)
    {
        $this->currentTag->data .= $data;
    }

    /** 
	* Charge le fichier XML $xml_file et complète $root 
	*/
    function load()
    {
            if (!($fp = fopen($this->xml_file, "r")))
        {
                    //die("Impossible d'ouvrir le fichier de configuration XML!: ".$this->xml_file);
                    $fp_log = fopen("/home/dirind/www/logs/XWMLparseError.log","a+");
                    fwrite($fp_log."Impossible d'ouvrir le fichier de configuration XML!: ".$this->xml_file);
                    fclose($fp_log);
            }

        while ($data = fread($fp, 4096))
        {
            if (!xml_parse($this->xml_parser, $data, feof($fp)))
            {
                die(sprintf("Il y a erreur XML: %s dans la ligne %d",
                    xml_error_string(xml_get_error_code($this->xml_parser)),
                    xml_get_current_line_number($this->xml_parser)));
            }
        }
    }
}
?>

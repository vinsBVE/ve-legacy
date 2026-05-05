<? 
/**
 * Cet objet permet de parser facilement un flux xml, il prend en entrée un xml,
 * il renvoie en sortie un tableau composé de noms et valeurs des différentes balises inclues
 * 
 * English Translation: This object lets you easily parse an xml flow. The parse() method takes
 * an xml string as parameter and returns an array of name/values of the different tags found.
 * The parseFile() method lets you parse a file directly.
 * 
 */
class XMLParser {
    
    /**
     * Reference to the parser created by xml_parser_create
     *
     * @var resource
     */
	var $parser;
	
	/**
	 * Nodes of the pased xml file
	 *
	 * @var array
	 */
	var $node_stack = array();
	
	
	/**
	 * Lets you parse a file instead of a string. Gets the content of the file
	 * and passed it to XMLParser::parse()
	 *
	 * @param string $filePath Path of the file to parse
	 * @return array The name/values of found tags
	 */
	function parseFile ($filePath) {
	    $content = file_get_contents($filePath);
	    return $this->parse($content);
	}
	
	/**
	 * Parses an xml string and returns an array of found tags and their values
	 *
	 * @param string $xmlstring The xml string to parse
	 * @return array The name/values of found tags
	 */
	function parse($xmlstring){
		$this->parser = xml_parser_create();
		xml_set_object($this->parser, $this);
		xml_parser_set_option($this->parser, XML_OPTION_CASE_FOLDING, false);
		xml_set_element_handler($this->parser, "tag_open", "tag_close");
		xml_set_character_data_handler($this->parser, "cdata");

		// Initialisation
		$this->node_stack = array();
		$this->tag_open(null, "root", array());
		xml_parse($this->parser, $xmlstring);
		xml_parser_free($this->parser);
		$rnode = array_pop($this->node_stack);
		return($rnode);
	}

	/**
	 * Callback function called when XMLParser::parser finds an opening tag
	 *
	 * @param resource $parser The parser
	 * @param string $tag The name of the tag
	 * @param array $attributes The attributes of the tag
	 */
	function tag_open($parser, $tag, $attributes){
	    // creation d'un nouveau node...
	    $node = array();
		$node["_NAME"]      = $tag;
		foreach ($attributes as $key => $value) {
			$node[$key] = $value;
		}
		$node["_DATA"]      = "";
		$node["_ELEMENTS"]  = array();
		// ajouter le nouveau node à la fin de la pile de node
		array_push($this->node_stack, $node);  
	}

	/**
	 * Callback function called when XMLParser::parser finds a data node
	 *
	 * @param resource $parser The parser
	 * @param string $cdata The data
	 */
	function cdata($parser, $cdata){
		// ajouter les données au dernier node de la pile
	    $lastnode = count($this->node_stack);
	    $this->node_stack[$lastnode-1]["_DATA"] .= $cdata;
	}

	function tag_close($parser, $tag){
		// suppression de la pile 
	    $node = array_pop($this->node_stack);
	    $node["_DATA"] = trim($node["_DATA"]);

	    // and ajout comme élément à la fin de la pile...
	    $lastnode = count($this->node_stack);
	    array_push($this->node_stack[$lastnode-1]["_ELEMENTS"], $node);
	}
}
?>

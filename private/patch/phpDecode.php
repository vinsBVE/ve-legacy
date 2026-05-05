<?php
/*********************************************************
 * phpDecode.php
 * 
 * Auteur : Hervé BERAUD
 * Description :
 * 	Décoder une chaine de caractère precedement encodée
 *  avec la focntion "encode()" javascript
 * 
 * Utilisation :
 * 	php -f phpDecode.php machaine%20%20encodee%20%20
 *********************************************************/

class DecodeHandler
{
	private $Argv;
	/**
	 * @var string String
	 */
	private $String;

	/**
	 * Constructeur de la classe
	 * @param string stringParam
	 * 	Argument à décoder passé au script en paramêtre
	 * 	lors de son execution
	 */
	public function __construct($stringParam)
	{
		echo "________________________________________________\n";
		echo "Décoder un chaine encodée avec la fonction\n";
		echo "'encode()' de javascript\n\n";
		$this->Argv = $stringParam;
		if(!$this->checkValidEntry()) {
			echo "!!! Attention !!!\n";
			echo "Ce script attend au moins un paramêtre\n\n";
			echo "Fin d'execution...\n";
			echo "________________________________________________\n";
			return 1; 
		}
		$this->String = $this->Argv[1];
		echo "- Chaine à décoder : " . $this->String . "\n\n";
		
		echo urldecode($this->String) . "\n\n";
		echo "Fin d'execution...\n";
		echo "________________________________________________\n";
	}

	private function checkValidEntry()
	{ 
		if(count($this->Argv) < 2 || empty($this->Argv[1])) {
			return false;
		}
		return true;
	} 
}

$decodage = new DecodeHandler($argv);
?>

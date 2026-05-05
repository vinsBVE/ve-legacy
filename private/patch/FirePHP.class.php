<?php
/**************************************************************************************************
 * VLR 03/10/08
 * 								FIRE PHP
 *
 * Requirements:
 * 	-FireFox
 * 	-FireBug	(Onglets Console et Réseau activés)
 * 	-FirePHP	(Plugin + Classe PHP)
 *
 *
 * FirePHP est un plugin firefox qui se greffe sur firebug, et qui permet de faire du debug en AJAX.
 * Le principe est simple, en php on demande a firePHP de logger un message, et firePHP rajoute des
 * headers propriétaire (X-FirePHP-Data-100000000001 par exemple) contenant notre message et ces
 * informations de mise en forme, cette mise en forme est faite par firebug (avec des fonction dispo
 * dans son api que l'on peut utiliser en js, ex console.log("toto");')
 *
 * Type de message:
  		'LOG' = 	Pas d'icone (texte noir)
		'INFO' = 	Icone (I) bleue
		'WARN' = 	Icone (!) jaune sur fond bleu ciel
	 	'ERROR' = 	Icone (X) texte rouge
 *
 * Transformation pour DI:
 *
 * FirePHP doit théoriquement faire ses logs avant l'envoie des headers, hors sur di, il n'est
 * pas rare d'avoir un petit echo ou une interruption de php pour afficher du html, c'est pourquoi
 * dans le cas ou le headers_sent() renverais TRUE, on ne génère pas d'exception, mais un
 * registerEndEval(console.log / console.warn / ...). L'appel devra donc se faire avant le renderEndEvals()
 * (ou il faudra le rappeler).
 *
 * FirePHP propose beaucoup de méthode de log, mais communément, la plus utilisé sera info (rajoutée par mes soins)
 *
 * Utilisation:
 		$Ma_Variable_a_dumper = 'Hello World!';
		FirePHP::getInstance(true)->info('Mon Label', $Ma_Variable_a_dumper);

	Cette fonction a été modifiée pour afficher dans firebug le fichier d'appel, ainsi que le numéro de ligne,
	(via la génération d'une exeption) pour l'exemple ci dessus dans la console firebug:


		(I)	Mon Label 											> RecupInfos.php #18
		Hello World!

 *
 *
 * Pour une utilisation plus poussée, se référer à l'API
 *
 * FireBug API:		http://getfirebug.com/console.html
 * FirePHP API:		http://www.firephp.org/Wiki/Reference/Fb
 *
 *
 *
 * Template PHPEclipse (Window->Preference->PHPEclipse->PHP->Templates):

		####################FIREPHP#
		FirePHP::getInstance(true)->info("${message}", ${variable});
		############################

 *************************************************************************************************/

class FirePHP {

	const LOG = 'LOG';
	const INFO = 'INFO';
	const WARN = 'WARN';
	const ERROR = 'ERROR';
	const DUMP = 'DUMP';
	const TRACE = 'TRACE';
	const EXCEPTION = 'EXCEPTION';
	const TABLE = 'TABLE';

	protected static $instance = null;

	public static function getInstance($AutoCreate = false) {
		if ($AutoCreate === true && !self :: $instance) {
			self :: init();
		}
		return self :: $instance;
	}

	public static function init() {
		return self :: $instance = new self();
	}

	public function setProcessorUrl($URL) {
		$this->setHeader('X-FirePHP-ProcessorURL', $URL);
	}

	public function setRendererUrl($URL) {
		$this->setHeader('X-FirePHP-RendererURL', $URL);
	}

	public function log() {
		$args = func_get_args();
		call_user_func_array(array (
			$this,
			'fb'
		), array (
			$args,
			FirePHP :: LOG
		));
	}

	/**
	 * Un log firephp avec le fichier d'appel
	 */
	public function info() {
		$exp = new Exception();
		$trace = $exp->getTrace();
		$file = end(explode('/', $trace[0]['file']));
		$line = '#'.$trace[0]['line'];

		if(func_num_args()>0){
			$args = func_get_args();
		}else{
			$args = array($file);
		}

		$msg = str_pad($args[0], 120, ' ').' > '.$file.' '.$line;
		unset ($args[0]);
		$this->fb($msg, FirePHP :: INFO);
		if(count($args)>0){
			call_user_func_array(array (
				$this,
				'fb'
			), $args);
		}
	}

	/**
	 * La meme mais le trace de l'exeption un niveau + haut'
	 */
	public function info2() {
		$exp = new Exception();
		$trace = $exp->getTrace();
		$file = end(explode('/', $trace[1]['file']));
		$line = '#'.$trace[1]['line'];

		if(func_num_args()>0){
			$args = func_get_args();
		}else{
			$args = array($file);
		}

		$msg = str_pad($args[0], 120, ' ').' > '.$file.' '.$line;
		unset ($args[0]);
		$this->fb($msg, FirePHP :: INFO);
		if(count($args)>0){
			call_user_func_array(array (
				$this,
				'fb'
			), $args);
		}
	}

	public function dump($Key, $Variable) {
		$args = func_get_args();
		call_user_func_array(array (
			$this,
			'fb'
		), array (
			$Variable,
			$Key,
			FirePHP :: DUMP
		));
	}

	public function detectClientExtension() {
		/* Check if FirePHP is installed on client */
		if (!@ preg_match_all('/\sFirePHP\/([\.|\d]*)\s?/si', $this->getUserAgent(), $m) || !version_compare($m[1][0], '0.0.6', '>=')) {
			return false;
		}
		return true;
	}

	public function fb($Object) {
		if(Application::getContext() == 'DEV'){
			if (!headers_sent($filename, $linenum)) {
				//throw $this->newException('Headers already sent in ' . $filename . ' on line ' . $linenum . '. Cannot send log data to FirePHP. You must have Output Buffering enabled via ob_start() or output_buffering ini directive.');

				if (is_string($Object)) {
					$ObjectArray = explode("\n", $Object);
					if (count($ObjectArray) == 1) {
						$Object = $ObjectArray[0];
					} else {
						$Object = $ObjectArray;
					}
				}
				$Type = null;

				if (func_num_args() == 1) {
				} else {
					if (func_num_args() == 2) {
						switch (func_get_arg(1)) {
							case self :: LOG :
							case self :: INFO :
							case self :: WARN :
							case self :: ERROR :
							case self :: DUMP :
							case self :: TRACE :
							case self :: EXCEPTION :
							case self :: TABLE :
								$Type = func_get_arg(1);
								break;
							default :
								$Object = array (
									func_get_arg(1),
									$Object
								);
								break;
						}
					} else {
						if (func_num_args() == 3) {
							$Type = func_get_arg(2);
							$Object = array (
								func_get_arg(1),
								$Object
							);
						} else {
							throw $this->newException('Wrong number of arguments to fb() function!');
						}
					}
				}

				if (!$this->detectClientExtension()) {
					return false;
				}

				if ($Object instanceof Exception) {

					$Object = array (
						'Class' => get_class($Object),
						'Message' => $Object->getMessage(),
						'File' => $this->_escapeTraceFile($Object->getFile()),
						'Line' => $Object->getLine(),
						'Type' => 'throw',
						'Trace' => $this->_escapeTrace($Object->getTrace())
					);
					$Type = self :: EXCEPTION;

				} else
					if ($Type == self :: TRACE) {

						$trace = debug_backtrace();
						if (!$trace)
							return false;
						for ($i = 0; $i < sizeof($trace); $i++) {

							if ($trace[$i]['class'] == 'FirePHP' && substr($this->_standardizePath($trace[$i +1]['file']), -18, 18) == 'FirePHPCore/fb.php') {
								/* Skip */
							} else
								if ($trace[$i]['function'] == 'fb') {
									$Object = array (
										'Class' => $trace[$i]['class'],
										'Type' => $trace[$i]['type'],
										'Function' => $trace[$i]['function'],
										'Message' => $trace[$i]['args'][0],
										'File' => $this->_escapeTraceFile($trace[$i]['file']),
										'Line' => $trace[$i]['line'],
										'Args' => $trace[$i]['args'],
										'Trace' => $this->_escapeTrace(array_splice($trace, $i +1))
									);
									break;
								}
						}

					} else {
						if ($Type === null) {
							$Type = self :: LOG;
						}
					}

				$this->setHeader('X-FirePHP-Data-100000000001', '{');
				if ($Type == self :: DUMP) {
					$this->setHeader('X-FirePHP-Data-200000000001', '"FirePHP.Dump":{');
					$this->setHeader('X-FirePHP-Data-299999999999', '"__SKIP__":"__SKIP__"},');
				} else {
					$this->setHeader('X-FirePHP-Data-300000000001', '"FirePHP.Firebug.Console":[');
					$this->setHeader('X-FirePHP-Data-399999999999', '["__SKIP__"]],');
				}
				$this->setHeader('X-FirePHP-Data-999999999999', '"__SKIP__":"__SKIP__"}');

				if ($Type == self :: DUMP) {
					$msg = '"' . $Object[0] . '":' . $this->json_encode($Object[1]) . ',';
				} else {
					$msg = '["' . $Type . '",' . $this->json_encode($Object) . '],';
				}

				foreach (explode("\n", chunk_split($msg, 5000, "\n")) as $part) {

					if ($part) {

						usleep(1); /* Ensure microtime() increments with each loop. Not very elegant but it works */

						$mt = explode(' ', microtime());
						$mt = substr($mt[1], 7) . substr($mt[0], 2);

						$this->setHeader('X-FirePHP-Data-' . (($Type == self :: DUMP) ? '2' : '3') . $mt, $part);
					}
				}

			}else{
				//PAS EN AJAX => LOG FIREBUG

				switch (func_get_arg(1)) {
					case self :: INFO :
						$Type = 'info';
					break;
					case self :: WARN :
						$Type = 'warn';
					break;
					case self :: ERROR :
						$Type = 'error';
					break;
					default :
						$Type = 'log';
					break;
				}
				Application::getPage()->getCSM()->registerEndEval(rand(0,100000000), 'if(window["console"]){console.'.$Type.'('.Application::getPage()->getCSM()->json_encodeNonUtf8($Object).');}');
			}
		}
		return true;
	}

	protected function _standardizePath($Path) {
		return preg_replace('/\\\\+/', '/', $Path);
	}

	protected function _escapeTrace($Trace) {
		if (!$Trace)
			return $Trace;
		for ($i = 0; $i < sizeof($Trace); $i++) {
			$Trace[$i]['file'] = $this->_escapeTraceFile($Trace[$i]['file']);
		}
		return $Trace;
	}

	protected function _escapeTraceFile($File) {
		/* Check if we have a windows filepath */
		if (mb_strpos($File, '\\', 0, PROJECT_CHARSET)) {
			/* First strip down to single \ */

			$file = preg_replace('/\\\\+/', '\\', $File);

			return $file;
		}
		return $File;
	}

	protected function setHeader($Name, $Value) {
		return header($Name . ': ' . $Value);
	}

	protected function getUserAgent() {
		if (!isset ($_SERVER['HTTP_USER_AGENT']))
			return false;
		return $_SERVER['HTTP_USER_AGENT'];
	}

	protected function newException($Message) {
		return new Exception($Message);
	}

	/**
	 * Converts to and from JSON format.
	 *
	 * JSON (JavaScript Object Notation) is a lightweight data-interchange
	 * format. It is easy for humans to read and write. It is easy for machines
	 * to parse and generate. It is based on a subset of the JavaScript
	 * Programming Language, Standard ECMA-262 3rd Edition - December 1999.
	 * This feature can also be found in  Python. JSON is a text format that is
	 * completely language independent but uses conventions that are familiar
	 * to programmers of the C-family of languages, including C, C++, C#, Java,
	 * JavaScript, Perl, TCL, and many others. These properties make JSON an
	 * ideal data-interchange language.
	 *
	 * This package provides a simple encoder and decoder for JSON notation. It
	 * is intended for use with client-side Javascript applications that make
	 * use of HTTPRequest to perform server communication functions - data can
	 * be encoded into JSON notation for use in a client-side javascript, or
	 * decoded from incoming Javascript requests. JSON format is native to
	 * Javascript, and can be directly eval()'ed with no further parsing
	 * overhead
	 *
	 * All strings should be in ASCII or UTF-8 format!
	 *
	 * LICENSE: Redistribution and use in source and binary forms, with or
	 * without modification, are permitted provided that the following
	 * conditions are met: Redistributions of source code must retain the
	 * above copyright notice, this list of conditions and the following
	 * disclaimer. Redistributions in binary form must reproduce the above
	 * copyright notice, this list of conditions and the following disclaimer
	 * in the documentation and/or other materials provided with the
	 * distribution.
	 *
	 * THIS SOFTWARE IS PROVIDED ``AS IS'' AND ANY EXPRESS OR IMPLIED
	 * WARRANTIES, INCLUDING, BUT NOT LIMITED TO, THE IMPLIED WARRANTIES OF
	 * MERCHANTABILITY AND FITNESS FOR A PARTICULAR PURPOSE ARE DISCLAIMED. IN
	 * NO EVENT SHALL CONTRIBUTORS BE LIABLE FOR ANY DIRECT, INDIRECT,
	 * INCIDENTAL, SPECIAL, EXEMPLARY, OR CONSEQUENTIAL DAMAGES (INCLUDING,
	 * BUT NOT LIMITED TO, PROCUREMENT OF SUBSTITUTE GOODS OR SERVICES; LOSS
	 * OF USE, DATA, OR PROFITS; OR BUSINESS INTERRUPTION) HOWEVER CAUSED AND
	 * ON ANY THEORY OF LIABILITY, WHETHER IN CONTRACT, STRICT LIABILITY, OR
	 * TORT (INCLUDING NEGLIGENCE OR OTHERWISE) ARISING IN ANY WAY OUT OF THE
	 * USE OF THIS SOFTWARE, EVEN IF ADVISED OF THE POSSIBILITY OF SUCH
	 * DAMAGE.
	 *
	 * @category
	 * @package     Services_JSON
	 * @author      Michal Migurski <mike-json@teczno.com>
	 * @author      Matt Knapp <mdknapp[at]gmail[dot]com>
	 * @author      Brett Stimmerman <brettstimmerman[at]gmail[dot]com>
	 * @author      Christoph Dorn <christoph@christophdorn.com>
	 * @copyright   2005 Michal Migurski
	 * @version     CVS: $Id: JSON.php,v 1.31 2006/06/28 05:54:17 migurski Exp $
	 * @license     http://www.opensource.org/licenses/bsd-license.php
	 * @link        http://pear.php.net/pepr/pepr-proposal-show.php?id=198
	 */

	/**
	 * Keep a list of objects as we descend into the array so we can detect recursion.
	 */
	private $json_objectStack = array ();

	/**
	 * convert a string from one UTF-8 char to one UTF-16 char
	 *
	 * Normally should be handled by mb_convert_encoding, but
	 * provides a slower PHP-only method for installations
	 * that lack the multibye string extension.
	 *
	 * @param    string  $utf8   UTF-8 character
	 * @return   string  UTF-16 character
	 * @access   private
	 */
	private function json_utf82utf16($utf8) {
		// oh please oh please oh please oh please oh please
		if (function_exists('mb_convert_encoding')) {
			return mb_convert_encoding($utf8, 'UTF-16', 'UTF-8');
		}

		switch (strlen($utf8)) {
			case 1 :
				// this case should never be reached, because we are in ASCII range
				// see: http://www.cl.cam.ac.uk/~mgk25/unicode.html#utf-8
				return $utf8;

			case 2 :
				// return a UTF-16 character from a 2-byte UTF-8 char
				// see: http://www.cl.cam.ac.uk/~mgk25/unicode.html#utf-8
				return chr(0x07 & (ord($utf8 {
					0 }) >> 2)) . chr((0xC0 & (ord($utf8 {
					0 }) << 6)) | (0x3F & ord($utf8 {
					1 })));

			case 3 :
				// return a UTF-16 character from a 3-byte UTF-8 char
				// see: http://www.cl.cam.ac.uk/~mgk25/unicode.html#utf-8
				return chr((0xF0 & (ord($utf8 {
					0 }) << 4)) | (0x0F & (ord($utf8 {
					1 }) >> 2))) . chr((0xC0 & (ord($utf8 {
					1 }) << 6)) | (0x7F & ord($utf8 {
					2 })));
		}

		// ignoring UTF-32 for now, sorry
		return '';
	}

	/**
	 * encodes an arbitrary variable into JSON format
	 *
	 * @param    mixed   $var    any number, boolean, string, array, or object to be encoded.
	 *                           see argument 1 to Services_JSON() above for array-parsing behavior.
	 *                           if var is a strng, note that encode() always expects it
	 *                           to be in ASCII or UTF-8 format!
	 *
	 * @return   mixed   JSON string representation of input var or an error if a problem occurs
	 * @access   public
	 */
	private function json_encode($var) {

		if (is_object($var)) {
			if (in_array($var, $this->json_objectStack)) {
				return '"** Recursion **"';
			}
		}

		switch (gettype($var)) {
			case 'boolean' :
				return $var ? 'true' : 'false';

			case 'NULL' :
				return 'null';

			case 'integer' :
				return (int) $var;

			case 'double' :
			case 'float' :
				return (float) $var;

			case 'string' :
				// STRINGS ARE EXPECTED TO BE IN ASCII OR UTF-8 FORMAT
				$ascii = '';
				$strlen_var = strlen($var);

				/*
				 * Iterate over every character in the string,
				 * escaping with a slash or encoding to UTF-8 where necessary
				 */
				for ($c = 0; $c < $strlen_var; ++ $c) {

					$ord_var_c = ord($var {
						$c });

					switch (true) {
						case $ord_var_c == 0x08 :
							$ascii .= '\b';
							break;
						case $ord_var_c == 0x09 :
							$ascii .= '\t';
							break;
						case $ord_var_c == 0x0A :
							$ascii .= '\n';
							break;
						case $ord_var_c == 0x0C :
							$ascii .= '\f';
							break;
						case $ord_var_c == 0x0D :
							$ascii .= '\r';
							break;

						case $ord_var_c == 0x22 :
						case $ord_var_c == 0x2F :
						case $ord_var_c == 0x5C :
							// double quote, slash, slosh
							$ascii .= '\\' . $var {
								$c };
							break;

						case (($ord_var_c >= 0x20) && ($ord_var_c <= 0x7F)) :
							// characters U-00000000 - U-0000007F (same as ASCII)
							$ascii .= $var {
								$c };
							break;

						case (($ord_var_c & 0xE0) == 0xC0) :
							// characters U-00000080 - U-000007FF, mask 110XXXXX
							// see http://www.cl.cam.ac.uk/~mgk25/unicode.html#utf-8
							$char = pack('C*', $ord_var_c, ord($var {
								$c +1 }));
							$c += 1;
							$utf16 = $this->json_utf82utf16($char);
							$ascii .= sprintf('\u%04s', bin2hex($utf16));
							break;

						case (($ord_var_c & 0xF0) == 0xE0) :
							// characters U-00000800 - U-0000FFFF, mask 1110XXXX
							// see http://www.cl.cam.ac.uk/~mgk25/unicode.html#utf-8
							$char = pack('C*', $ord_var_c, ord($var {
								$c +1 }), ord($var {
								$c +2 }));
							$c += 2;
							$utf16 = $this->json_utf82utf16($char);
							$ascii .= sprintf('\u%04s', bin2hex($utf16));
							break;

						case (($ord_var_c & 0xF8) == 0xF0) :
							// characters U-00010000 - U-001FFFFF, mask 11110XXX
							// see http://www.cl.cam.ac.uk/~mgk25/unicode.html#utf-8
							$char = pack('C*', $ord_var_c, ord($var {
								$c +1 }), ord($var {
								$c +2 }), ord($var {
								$c +3 }));
							$c += 3;
							$utf16 = $this->json_utf82utf16($char);
							$ascii .= sprintf('\u%04s', bin2hex($utf16));
							break;

						case (($ord_var_c & 0xFC) == 0xF8) :
							// characters U-00200000 - U-03FFFFFF, mask 111110XX
							// see http://www.cl.cam.ac.uk/~mgk25/unicode.html#utf-8
							$char = pack('C*', $ord_var_c, ord($var {
								$c +1 }), ord($var {
								$c +2 }), ord($var {
								$c +3 }), ord($var {
								$c +4 }));
							$c += 4;
							$utf16 = $this->json_utf82utf16($char);
							$ascii .= sprintf('\u%04s', bin2hex($utf16));
							break;

						case (($ord_var_c & 0xFE) == 0xFC) :
							// characters U-04000000 - U-7FFFFFFF, mask 1111110X
							// see http://www.cl.cam.ac.uk/~mgk25/unicode.html#utf-8
							$char = pack('C*', $ord_var_c, ord($var {
								$c +1 }), ord($var {
								$c +2 }), ord($var {
								$c +3 }), ord($var {
								$c +4 }), ord($var {
								$c +5 }));
							$c += 5;
							$utf16 = $this->json_utf82utf16($char);
							$ascii .= sprintf('\u%04s', bin2hex($utf16));
							break;
					}
				}

				return '"' . $ascii . '"';

			case 'array' :
				/*
				 * As per JSON spec if any array key is not an integer
				 * we must treat the the whole array as an object. We
				 * also try to catch a sparsely populated associative
				 * array with numeric keys here because some JS engines
				 * will create an array with empty indexes up to
				 * max_index which can cause memory issues and because
				 * the keys, which may be relevant, will be remapped
				 * otherwise.
				 *
				 * As per the ECMA and JSON specification an object may
				 * have any string as a property. Unfortunately due to
				 * a hole in the ECMA specification if the key is a
				 * ECMA reserved word or starts with a digit the
				 * parameter is only accessible using ECMAScript's
				 * bracket notation.
				 */

				// treat as a JSON object
				if (is_array($var) && count($var) && (array_keys($var) !== range(0, sizeof($var) - 1))) {

					$this->json_objectStack[] = $var;

					$properties = array_map(array (
						$this,
						'json_name_value'
					), array_keys($var), array_values($var));

					array_pop($this->json_objectStack);

					foreach ($properties as $property) {
						if ($property instanceof Exception) {
							return $property;
						}
					}

					return '{' . join(',', $properties) . '}';
				}

				$this->json_objectStack[] = $var;

				// treat it like a regular array
				$elements = array_map(array (
					$this,
					'json_encode'
				), $var);

				array_pop($this->json_objectStack);

				foreach ($elements as $element) {
					if ($element instanceof Exception) {
						return $element;
					}
				}

				return '[' . join(',', $elements) . ']';

			case 'object' :
				$vars = get_object_vars($var);

				$this->json_objectStack[] = $var;

				$properties = array_map(array (
					$this,
					'json_name_value'
				), array_keys($vars), array_values($vars));

				array_pop($this->json_objectStack);

				foreach ($properties as $property) {
					if ($property instanceof Exception) {
						return $property;
					}
				}

				return '{' . $this->json_encode('__className') . ':' . $this->json_encode(get_class($var)) .
				 (($properties) ? ',' : '') .
				join(',', $properties) . '}';

			default :
				return null;
		}
	}

	/**
	 * array-walking function for use in generating JSON-formatted name-value pairs
	 *
	 * @param    string  $name   name of key to use
	 * @param    mixed   $value  reference to an array element to be encoded
	 *
	 * @return   string  JSON-formatted name-value pair, like '"name":value'
	 * @access   private
	 */
	private function json_name_value($name, $value) {
		$encoded_value = $this->json_encode($value);

		if ($encoded_value instanceof Exception) {
			return $encoded_value;
		}

		return $this->json_encode(strval($name)) . ':' . $encoded_value;
	}

}
?>

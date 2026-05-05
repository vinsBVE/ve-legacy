<?php
/**
 * Generate ADD, SELECT, UPDATE SQL CLAUSE
 * SqlUtility.class.php
 *
 *
 * @author      BySoft developer team
 * @package
 * @copyright   Bysoft 2007
 */
class SqlUtility
{

    /**
     * GENERATE ADD SQL
     *
     * @param array     $data           HOLDING FIELDS DATA
     * @param string    $table          TABLE NAME
     * @param boolean   $is_addslashes  APPLY ADDSLASHES FUNCTION
     * @return string
     */
	function GenerateAddSql($table, $data, $is_addslashes=true){

	    if ( (trim($table) != '') && !empty($data) )
	    {
	        //ajout du ignore
	        //pb repere dans l'enregistrement des robots d'indexation a cause de la cle unique créée
	        //si ca pose probleme passer par un parametre configurable dans le fichier XML
	        $query = 'insert ignore into ' . $table . ' (';
    		while (list($columns, ) = each($data)) {
    			$query .= $columns . ', ';
    		}
    		$query = mb_substr($query, 0, -2, PROJECT_CHARSET) . ') values (';
    		reset($data);
    		while (list(, $value) = each($data))
    		{

    			switch ((string)$value)
    			{
    				case 'now()':
    				$query .= 'now(), ';
    				break;
    				case 'NOW()':
    				$query .= 'NOW(), ';
    				break;
    				case 'null':
    				$query .= 'NULL, ';
    				break;

    				case 'NULL':
    				$query .= 'NULL, ';
    				break;

    				default:
    				if($is_addslashes){
    					if (get_magic_quotes_gpc()) $value = stripslashes($value);
    					$query .= '\'' . addslashes($value) . '\', ';
    				}
    				else{
    					$query .= '\'' . $value . '\', ';
    				}
    				break;
    			}
    		}
    		$query = mb_substr($query, 0, -2, PROJECT_CHARSET) . ')';
    		return $query;

	    }else{

	        return '';

	    }

	}
}
?>

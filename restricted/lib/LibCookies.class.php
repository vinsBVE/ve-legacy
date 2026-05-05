<?php
class LibCookies{
	/**
	 * Calcule le domaine sur lequel on est pour poser le cookie
	 * si on est surr www.directindustry.com => cookie posé sur .directindustry.com
	 * si on est sur preprod.directindustry.fr => cookie posé sur .directindustry.fr
	 * @return : le domaine ou poser le cookie
     * @deprecated Utiliser Application::getDomain();
	 */
	public static function cherche_domaine(){
        return Application::getDomain();
    }
	/**
	 * @param string $nom
	 * @param mixed $val
	 * @param int $expire
	 * @param string $pathname [optional]
	 */
	public static function _SetCookie($nom, $val, $expire, $pathname = '/'){
            if(True === headers_sent()) {
                return;
            }
            $domaine = self::cherche_domaine();

            $result = setcookie($nom, $val, $expire, $pathname, $domaine);
            $_COOKIE[$nom] = $val;
	}
}
?>

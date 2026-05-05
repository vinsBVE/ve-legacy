<?php
/**
 * UrlTgPageError.class.php.
 */

require_once Application::getPathBeginning() . '/scripts/UrlTg.class.php';

/**
 * UrlTgPageError.
 *
 * @addtotheme Url
 * Class to manage specific treatments to a URL like
 * partner page whose url is key "pagepart"
 */
class UrlTgPageError extends UrlTg
{

    /**
     * Get.
     *
     * @param string $key  Key.
     * @param array  $args Args.
     * @param string $l    L.
     *
     * @return string
     */
    public function get($key, $args = array(), $l = '')
    {
        $url = FALSE;
        if (!Validator::isValidLanguage($l)) {
            $l = Application::getLanguage();
        }

        if (!empty($args['PagePart'])) {
            $url = $this->_transform('/theme/' . $args['PagePart'] . '.html', $args);
        }

        return $url;
    }

    /**
     * Returns the path of the script dealing with the url, for ex: '/scripts/Page/Other/PagePart.php'.
     *
     * @return string
     */
    function getFilePathEnd()
    {
        return 'PageError.class.php';
    }

    /**
     * Retourne, en fonction de la clé, un tableau de nom de paramètre indexés de la même façon que dans $argv.
     *
     * @return array
     */
    function getArgs()
    {
        return array('1' => 'PagePart');
    }

    /**
     * Returns the path of the script dealing with the url, for ex: '/scripts/Page/Other/PagePart.php'.
     *
     * @return string
     */
    public function getScript()
    {
        return $this->getFilePathEnd();
    }

}

?>

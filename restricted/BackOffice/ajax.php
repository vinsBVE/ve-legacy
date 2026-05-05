<?php
/**
 * This file is called by /restricted/BackOffice/BPage/BPage.js, It is meant to received all the ajax request and redistribute it to a BAjax class and one of its function.
 *
 * @var string $ajax
 *
 * 	you must specify the ajax parameter which is in 2 parts separated by a -
 * 	the first part is the name of the BAjax class
 * 	the second part is the name of the function inside the class you want to call
 * @example "Product-addProduct" will call BAjaxProduct::addProduct()
 */
$ajax = BackOffice::parameter('ajax');
try {
    list($class, $action) = explode('-', $ajax);
    $class = 'BAjax' . $class;
    BackOffice::includeBFile('BAjax/' . $class . '.class.php');
    $response = new $class();
    $response->sendResponse($action);
} catch (Exception $e) {
    Application::getLogManagerInstance()->logStackTrace('BAjax', $e);
    $error = 'Parameter' . $ajax . '<br />Exception ' . $e->getMessage();
    header('ERROR: ' . $error);
    die($error);
}
?>
<?php
/*
 * FCKeditor - The text editor for Internet - http://www.fckeditor.net
 * Copyright (C) 2003-2008 Frederico Caldeira Knabben
 *
 * == BEGIN LICENSE ==
 *
 * Licensed under the terms of any of the following licenses at your
 * choice:
 *
 *  - GNU General Public License Version 2 or later (the "GPL")
 *    http://www.gnu.org/licenses/gpl.html
 *
 *  - GNU Lesser General Public License Version 2.1 or later (the "LGPL")
 *    http://www.gnu.org/licenses/lgpl.html
 *
 *  - Mozilla Public License Version 1.1 or later (the "MPL")
 *    http://www.mozilla.org/MPL/MPL-1.1.html
 *
 * == END LICENSE ==
 *
 * This is the "File Uploader" for PHP.
 */
require('config.php') ;
require('util.php') ;
require('io.php') ;
require('commands.php') ;
require('phpcompat.php') ;

function SendError( $number, $text )
{
	SendUploadResults( $number, '', '', $text ) ;
}

//Chemin pour l'upload des images de reponseDemande
/*if(isset($_GET['reponseDemande']) && $_GET['reponseDemande'] == true){
    var_dump($_GET['reponseDemande']);
    global $Config;
    $Config['UserFilesPath'] = "https://".make_url_site($l,"img")."/images_".$SITE_ID."/reponseDemande/".$_GET['idSoc']."/";
    $Config['UserFilesAbsolutePath'] = "/home/dirind/www/".$SITE_NAME."/images_".$SITE_ID."/reponseDemande/".$_GET['idSoc']."/";
    if(!file_exists($Config['UserFilesAbsolutePath'])){
        mkdir($Config['UserFilesAbsolutePath'],0777);
        chmod($Config['UserFilesAbsolutePath'],0777);
    }
    var_dump($Config['UserFilesAbsolutePath']);
}*/

// Check if this uploader has been enabled.
if ( !$Config['Enabled'] )
	SendUploadResults( '1', '', '', 'This file uploader is disabled. Please check the "editor/filemanager/connectors/php/config.php" file' ) ;

$sCommand = 'QuickUpload' ;

// The file type (from the QueryString, by default 'File').
$sType = isset( $_GET['Type'] ) ? $_GET['Type'] : 'File' ;

$sCurrentFolder	= GetCurrentFolder() ;

// Is enabled the upload?
if ( ! IsAllowedCommand( $sCommand ) )
	SendUploadResults( '1', '', '', 'The ""' . $sCommand . '"" command isn\'t allowed' ) ;

// Check if it is an allowed type.
if ( !IsAllowedType( $sType ) )
    SendUploadResults( 1, '', '', 'Invalid type specified' ) ;

FileUpload( $sType, $sCurrentFolder, $sCommand );

?>

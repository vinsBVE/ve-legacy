/*
Copyright (c) 2003-2010, CKSource - Frederico Knabben. All rights reserved.
For licensing, see LICENSE.html or http://ckeditor.com/license
*/

CKEDITOR.editorConfig = function( config )
{
	// Define changes to default configuration here. For example:
	// config.language = 'fr';
	// config.uiColor = '#AADC6E';
	
	config.skin = 'kama,' + CKEDITOR.basePath + 'skins/kama/';

	
	config.toolbar_Default = [
		['Source','-','Save','NewPage','Preview','-','Templates'],
		['Cut','Copy','Paste','PasteText','PasteFromWord','-','Print', 'SpellChecker', 'Scayt'],
		['Undo','Redo','-','Find','Replace','-','SelectAll','RemoveFormat'],
		['Form', 'Checkbox', 'Radio', 'TextField', 'Textarea', 'Select', 'Button', 'ImageButton', 'HiddenField'],
		'/',
		['Bold','Italic','Underline','Strike','-','Subscript','Superscript'],
		['NumberedList','BulletedList','-','Outdent','Indent','Blockquote','CreateDiv'],
		['JustifyLeft','JustifyCenter','JustifyRight','JustifyBlock'],
		['BidiLtr', 'BidiRtl' ],
		['Link','Unlink','Anchor'],
		['Image','Flash','Table','HorizontalRule','Smiley','SpecialChar','PageBreak'],
		'/',
		['Styles','Format','Font','FontSize'],
		['TextColor','BGColor'],
		['Maximize', 'ShowBlocks','-','About']
	] ;

	// toolbar spéciale DI
	config.toolbar_ToolbarDI = [
			['Source','-','CKFinder'],
			['Cut','Copy','Paste','PasteText','PasteWord'],
			['Undo','Redo','-','SelectAll','RemoveFormat'],
			['Bold','Italic','Underline','Strike'],
			['NumberedList','BulletedList','-','Outdent','Indent'],
			['JustifyLeft','JustifyCenter','JustifyRight','JustifyBlock'],
			['Link','Unlink'],
			['Image','SpecialChar','Maximize','Table'],
			'/',
			['Format','Font','FontSize'],
			['TextColor','BGColor']
	] ;
	// toolbar spéciale Annonceurs
	config.toolbar_ToolbarAnnonceurs = [
		['Cut','Copy','Paste'],
			['Undo','Redo'],
			['Bold','Italic','Underline'],
			['JustifyLeft','JustifyCenter','JustifyRight','JustifyBlock'],
			['Link','Unlink'],
			['Image','SpecialChar']
	] ;

	config.toolbar_Basic = [
		['Bold','Italic','-','NumberedList','BulletedList','-','Link','Unlink','-','About']
	] ;
	
	config.toolbar_Cat = [
		['Source','-','Save','NewPage','Preview','-','Templates'],
		['Cut','Copy','Paste','PasteText','PasteFromWord','-','Print', 'SpellChecker', 'Scayt'],
		['Undo','Redo','-','Find','Replace','-','SelectAll','RemoveFormat'],
		'/',
		['Bold','Italic','Underline','Strike','-','Subscript','Superscript'],
		['NumberedList','BulletedList','-','Outdent','Indent','Blockquote','CreateDiv'],
		['JustifyLeft','JustifyCenter','JustifyRight','JustifyBlock'],
		['BidiLtr', 'BidiRtl' ],
		['Link','Unlink','Anchor'],
		['Image','Flash','Table','HorizontalRule','SpecialChar','PageBreak'],
		'/',
		['Styles','Font','FontSize'],
		['TextColor','BGColor'],
		['Maximize', 'ShowBlocks','-','About']
	];
	
	config.enterMode = CKEDITOR.ENTER_P ;
	config.shiftEnterMode = CKEDITOR.ENTER_BR ;
	
	config.keystrokes =
	[
		[ CKEDITOR.CTRL + 65 /*A*/, true ],
		[ CKEDITOR.CTRL + 67 /*C*/, true ],
		[ CKEDITOR.CTRL + 70 /*F*/, true ],
		[ CKEDITOR.CTRL + 83 /*S*/, true ],
		[ CKEDITOR.CTRL + 84 /*T*/, true ],
		[ CKEDITOR.CTRL + 88 /*X*/, true ],
		[ CKEDITOR.CTRL + 86 /*V*/, 'Paste' ],
		[ CKEDITOR.CTRL + 45 /*INS*/, true ],
		[ CKEDITOR.SHIFT + 45 /*INS*/, 'Paste' ],
		[ CKEDITOR.CTRL + 88 /*X*/, 'Cut' ],
		[ CKEDITOR.SHIFT + 46 /*DEL*/, 'Cut' ],
		[ CKEDITOR.CTRL + 90 /*Z*/, 'Undo' ],
		[ CKEDITOR.CTRL + 89 /*Y*/, 'Redo' ],
		[ CKEDITOR.CTRL + CKEDITOR.SHIFT + 90 /*Z*/, 'Redo' ],
		[ CKEDITOR.CTRL + 76 /*L*/, 'Link' ],
		[ CKEDITOR.CTRL + 66 /*B*/, 'Bold' ],
		[ CKEDITOR.CTRL + 73 /*I*/, 'Italic' ],
		[ CKEDITOR.CTRL + 85 /*U*/, 'Underline' ],
		[ CKEDITOR.CTRL + CKEDITOR.SHIFT + 83 /*S*/, 'Save' ],
		[ CKEDITOR.CTRL + CKEDITOR.ALT + 13 /*ENTER*/, 'FitWindow' ]
	];
	
	config.browserContextMenuOnCtrl = false;
	
	config.colorButton_enableMore = true;
	config.colorButton_colors = '000000,993300,333300,003300,003366,000080,333399,333333,800000,FF6600,808000,808080,008080,0000FF,666699,808080,FF0000,FF9900,99CC00,339966,33CCCC,3366FF,800080,999999,FF00FF,FFCC00,FFFF00,00FF00,00FFFF,00CCFF,993366,C0C0C0,FF99CC,FFCC99,FFFF99,CCFFCC,CCFFFF,99CCFF,CC99FF,FFFFFF' ;
	
	config.format_tags = 'p;h1;h2;h3;h4;h5;h6;pre;address;div' ;
	config.font_names = 'Arial;Comic Sans MS;Courier New;Tahoma;Times New Roman;Verdana' ;
	config.fontSize_sizes = 'smaller;larger;xx-small;x-small;small;medium;large;x-large;xx-large' ;
	
	config.undoStackSize = 15;
	
	config.disableObjectResizing = false;
	config.disableNativeTableHandles = true;
	
	config.filebrowserImageBrowseLinkUrl = '/restricted/ckfinder/ckfinder.html' ;
	config.filebrowserImageBrowseUrl = '/restricted/ckfinder/ckfinder.html?type=Images' ;
	config.filebrowserFlashBrowseUrl = '/restricted/ckfinder/ckfinder.html?type=Flash' ;

	config.filebrowserUploadUrl = '/restricted/ckfinder/core/connector/php/connector.php?command=QuickUpload&type=Files' ;
	config.filebrowserImageUploadUrl = '/restricted/ckfinder/core/connector/php/connector.php?command=QuickUpload&type=Images' ;
	config.filebrowserFlashUploadUrl = '/restricted/ckfinder/core/connector/php/connector.php?command=QuickUpload&type=Flash' ;

	config.smiley_images = [
	                        'regular_smile.gif',
	                        'sad_smile.gif',
	                        'wink_smile.gif',
	                        'teeth_smile.gif',
	                        'confused_smile.gif',
	                        'tounge_smile.gif',
	                        'embaressed_smile.gif',
	                        'omg_smile.gif',
	                        'whatchutalkingabout_smile.gif',
	                        'angry_smile.gif',
	                        'angel_smile.gif',
	                        'shades_smile.gif',
	                        'devil_smile.gif',
	                        'cry_smile.gif',
	                        'lightbulb.gif',
	                        'thumbs_down.gif',
	                        'thumbs_up.gif',
	                        'heart.gif',
	                        'broken_heart.gif',
	                        'kiss.gif',
	                        'envelope.gif'
	] ;
	
	config.smiley_path = CKEDITOR.basePath + 'images/smiley/msn/' ;
};

function initCKeditor(){
	var widthfck=document.getElementById('descr_tech').offsetWidth;
    var heightfck=document.getElementById('descr_tech').offsetHeight;
    CKEDITOR.addTemplates( 'subCat',
	{
		// The name of sub folder which hold the shortcut preview images of the templates.
		imagesPath : CKEDITOR.getUrl( CKEDITOR.plugins.getPath( 'templates' ) + 'templates/images/' ),

		// The templates definitions.
		templates :
    	[
     		{
         		title: 'Sub Category Edit',
         		image: 'templateSubCat.jpg',
         		description: 'Kindly use this template if you want to edit sub-category',
         		html:
         				'<div style="text-align: center;font-family: Verdana;">' + // big wrapper [BEGIN]
         				'<div style="text-align: center;"><p>' +
         				'<table cellspacing="1" cellpadding="1" style="width: 200px;border: 1px double #000000;margin: 0 auto;">' +
         				'<tr><td style="border: 1px double #000000;"><span style="font-size: xx-small;"><b>ZZZPrenomZZZ</b></span></td>' +
         				'<td style="border: 1px double #000000;"><span style="font-size: xx-small;">12 oct 2010</span>' +
         				'</td></tr></table></p></div>' + // 1st sub-div [END]
         				'<div style="text-align: center;">' + // 2nd sub-div [BEGIN]
         				'<br /><img src="'+ HeadGlobalJsVar_squareImg +'" alt="" />' +
         				'<a href="#a0" style="text-decoration: none;"><span style="font-size: x-small;font-weight: bold;">&nbsp;Description sous-cat&nbsp;</span></a>' +
         				'<img src="'+ HeadGlobalJsVar_squareImg +'" alt="" />' +
         				'<a href="#a1" style="text-decoration: none;"><span style="font-size: x-small;font-weight: bold;">&nbsp;Remarques Générales&nbsp;</span></a>' +
         				'<img src="'+ HeadGlobalJsVar_squareImg +'" alt="" />' +
         				'<a href="#a2" style="text-decoration: none;"><span style="font-size: x-small;font-weight: bold;">&nbsp;Construction de définitions&nbsp;</span></a>' +
         				'<img src="'+ HeadGlobalJsVar_squareImg +'" alt="" />' +
         				'<a href="#a3" style="text-decoration: none;"><span style="font-size: x-small;font-weight: bold;">&nbsp;Champ spec / marque&nbsp;</span></a>' +
         				'<img src="'+ HeadGlobalJsVar_squareImg +'" alt="" />' +
         				'<a href="#a4" style="text-decoration: none;"><span style="font-size: x-small;font-weight: bold;">&nbsp;Dossier de fond&nbsp;</span></a>' +
         				'<img src="'+ HeadGlobalJsVar_squareImg +'" alt="" /><br /><br /><br /></div>' + // 2nd sub-div [END]
         				'<div><p><a id="a0" name="a0"></a></p><hr><p><img src="'+ HeadGlobalJsVar_squareImg +'" alt="" />' + // 3rd sub-div [BEGIN]
         				'<span style="font-size: x-small;font-weight: bold;">&nbsp;Description sous-cat&nbsp;</span>' +
         				'<img src="'+ HeadGlobalJsVar_squareImg +'" alt="" /></p><br />' +
         				'<table style="width: 860px;height: 100px;border: 1px double black;text-align: left;font-size: x-small;margin: 0 auto;">' +
         				'<tr><td style="width: 150px;border: 1px double black;text-align: center;" rowspan="2">' +
         				'<span>Photo<br/><br/>(max 150 x 100)</span></td>' +
         				'<td style="width: 330px;height: 50px;border: 1px double black;"><span style="color: #0000FF;">Kw FR</span>' +
         				'</td><td style="width: 380px;border: 1px double black;" rowspan="2"><span><font size="2">Description</font></span>' +
         				'</td></tr><tr><td style="width: 330px;height: 50px;border: 1px double black;">' +
         				'<span style="color: #FF0000;">Kw EN</span></td></tr></table><p>&nbsp;<br /></p>' +
         				'<table style="width: 860px;height: 100px;border: 1px double black;text-align: left;font-size: x-small;margin: 0 auto;">' +
         				'<tr><td style="width: 150px;border: 1px double black;text-align: center;" rowspan="2">' +
         				'<span>Photo<br/><br/>(max 150 x 100)</span></td>' +
         				'<td style="width: 330px;height: 50px;border: 1px double black;"><span style="color: #0000FF;">Kw FR</span>' +
         				'</td><td style="width: 380px;border: 1px double black;" rowspan="2"><span><font size="2">Description</font></span>' +
         				'</td></tr><tr><td style="width: 330px;height: 50px;border: 1px double black;">' +
         				'<span style="color: #FF0000;">Kw EN</span></td></tr></table><p>&nbsp;<br /><br /><br /></p></div>' + // 3rd sub-div [END]
         				'<div><p><a id="a1" name="a1"></a></p><hr><p><img src="'+ HeadGlobalJsVar_squareImg +'" alt="" />' + // 4th sub-div [BEGIN]
         				'<span style="font-size: x-small;font-weight: bold;">&nbsp;Remarques générales&nbsp;</span>' +
         				'<img src="'+ HeadGlobalJsVar_squareImg +'" alt="" /></p><p>&nbsp;</p>' +
         				'<div><span><br /></span></div></div>' + // 4th sub-div [END]
         				'<div><p><a id="a2" name="a2"></a></p><hr><p><img src="'+ HeadGlobalJsVar_squareImg +'" alt="" />' + // 5th sub-div [BEGIN]
         				'<span style="font-size: x-small;font-weight: bold;">&nbsp;Construction des définitions&nbsp;</span>' +
         				'<img src="'+ HeadGlobalJsVar_squareImg +'" alt="" />' +
         				'</p><div><span>&nbsp;</span></div><div><span>&nbsp;</span></div></div>' + // 5th sub-div [END]
         				'<div><p><a id="a3" name="a3"></a></p><hr><p><img src="'+ HeadGlobalJsVar_squareImg +'" alt="" />' + // 6th sub-div [BEGIN]
         				'<span style="font-size: x-small;font-weight: bold;">&nbsp;Champ Spec/marque&nbsp;</span>' +
         				'<img src="'+ HeadGlobalJsVar_squareImg +'" alt="" />' +
         				'</p><div>&nbsp;</div><div><span>&nbsp;</span></div><p><span><br /></span></p></div>' + // 6th sub-div [END]
         				'<div><hr><div>&nbsp;</div><p><span>&nbsp;</span></p><p><span>&nbsp;</span></p><p>&nbsp;</p><p>&nbsp;</p>' + // 7th sub-div [BEGIN]
         				'<p><span>&nbsp;</span></p><p><span>&nbsp;</span></p><p><span>&nbsp;</span></p><p><span>&nbsp;</span></p>' +
        				'<p><span>&nbsp;</span></p><p><span>&nbsp;</span></p><p><span>&nbsp;</span></p><p><span>&nbsp;</span></p>' +
         				'<p><span>&nbsp;</span></p></div>' + // 7th sub-div [END]
         				'<div><p><a id="a4" name="a4"></a></p><hr><p><img src="'+ HeadGlobalJsVar_squareImg +'" alt="" />' + // 8th sub-div [BEGIN]
         				'<span style="font-size: x-small;font-weight: bold;">&nbsp;Dossier&nbsp;</span>' +
         				'<img src="'+ HeadGlobalJsVar_squareImg +'" alt="" /></p></div>' + // 8th sub-div [END]
         				'<div><img src="'+ HeadGlobalJsVar_squareImg +'" alt="" />' + // 9th sub-div [BEGIN]
         				'<a href="#a5" style="text-decoration: none;">' +
         				'<span style="font-size: x-small;font-weight: bold;">&nbsp;Principe de fonctionnement&nbsp;</span></a>' +
         				'<img src="'+ HeadGlobalJsVar_squareImg +'" alt="" /><a href="#a6" style="text-decoration: none;">' +
         				'<span style="font-size: x-small;font-weight: bold;">&nbsp;Caractéristiques&nbsp;</span></a>' +
         				'<img src="'+ HeadGlobalJsVar_squareImg +'" alt="" /><a href="#a7" style="text-decoration: none;">' +
         				'<span style="font-size: x-small;font-weight: bold;">&nbsp;Applications&nbsp;</span></a>' +
         				'<img src="'+ HeadGlobalJsVar_squareImg +'" alt="" /><a href="#a8" style="text-decoration: none;">' +
         				'<span style="font-size: x-small;font-weight: bold;">&nbsp;Liens et Animation&nbsp;</span></a>' +
         				'<img src="'+ HeadGlobalJsVar_squareImg +'" alt="" /><div><br /></div></div>' + // 9th sub-div [END]
         				'<div><p><a name="a5"></a></p><hr><p><img src="'+ HeadGlobalJsVar_squareImg +'" alt="" />' + // 10th sub-div [BEGIN]
         				'<span style="font-size: x-small;font-weight: bold;">&nbsp;Principe de fonctionnement&nbsp;</span>' +
         				'<img src="'+ HeadGlobalJsVar_squareImg +'" alt="" /><br />' +
         				'<a href="#a4" style="font-size: x-small;text-decoration: none;">[Début]</a></p>' +
         				'<div><span>&nbsp;</span></div><div><span>&nbsp;</span></div><div><span>&nbsp;</span></div><div><span>&nbsp;</span></div>' +
         				'<div><span>&nbsp;</span></div><div><span>&nbsp;</span></div></div>' + // 10th sub-div [END]
         				'<div><p><a name="a6"></a></p><hr><p><img src="'+ HeadGlobalJsVar_squareImg +'" alt="" />' + // 11th sub-div [BEGIN]
         				'<span style="font-size: x-small;font-weight: bold;">&nbsp;Caractéristique&nbsp;</span>' +
         				'<img src="'+ HeadGlobalJsVar_squareImg +'" alt="" /><br />' +
         				'<a href="#a4" style="font-size: x-small;text-decoration: none;">[Début]</a></p>' +
         				'<div><span>&nbsp;</span></div><div><span>&nbsp;</span></div><div><span>&nbsp;</span></div>' +
         				'<div><span>&nbsp;</span></div><div><span>&nbsp;</span></div><div><span>&nbsp;</span></div></div>' + // 11th sub-div [END]
         				'<div><p><a name="a7"></a></p><hr><p><img src="'+ HeadGlobalJsVar_squareImg +'" alt="" />' + // 12th sub-div [BEGIN]
         				'<span style="font-size: x-small;font-weight: bold;">&nbsp;Applications&nbsp;</span>' +
         				'<img src="'+ HeadGlobalJsVar_squareImg +'" alt="" /><br />' +
         				'<a href="#a4" style="font-size: x-small;text-decoration: none;">[Début]</a></p>' +
         				'<div><span>&nbsp;</span></div><div><span>&nbsp;</span></div><div><span>&nbsp;</span></div>' +
         				'<div><span>&nbsp;</span></div><div><span>&nbsp;</span></div><div><span>&nbsp;</span></div>' +
         				'<div><span>&nbsp;</span></div><div><span>&nbsp;</span></div></div>' + // 12th sub-div [END]
         				'<div><p><a name="a8"></a></p><hr><p><img src="'+ HeadGlobalJsVar_squareImg +'" alt="" />' + // 13th sub-div [BEGIN]
         				'<span style="font-size: x-small;font-weight: bold;">&nbsp;Liens et Animation&nbsp;</span>' +
         				'<img src="'+ HeadGlobalJsVar_squareImg +'" alt="" /><br />' +
         				'<a href="#a4" style="font-size: x-small;text-decoration: none;">[Début]</a></p>' +
         				'<div><span>&nbsp;</span></div><div><span>&nbsp;</span></div><div><span>&nbsp;</span></div>' +
         				'<div><span>&nbsp;</span></div><div><span>&nbsp;</span></div><div><span>&nbsp;</span></div>' +
         				'<div><span>&nbsp;</span></div><div><span>&nbsp;</span></div><div><span>&nbsp;</span></div>' +
         				'<div><span>&nbsp;</span></div><br /><a href="#a4" style="font-size: x-small;text-decoration: none;">[Début]</a>' +
         				'<div><span>&nbsp;</span></div><div><span>&nbsp;</span></div><div><span>&nbsp;</span></div>' +
         				'<div><span>&nbsp;</span></div><div><span>&nbsp;</span></div><div><span>&nbsp;</span></div>' +
         				'<div><span>&nbsp;</span></div><div><span>&nbsp;</span></div><div><span>&nbsp;</span></div>' +
         				'<div><span>&nbsp;</span></div></div>' + // 13th sub-div [END]
         				'</div>'  // big wrapper [END]
    	    }
		]
	});
	CKEDITOR.replace( 'descr_tech',
	{
		width : widthfck,
		height : heightfck,
		basePath : '/restricted/ckeditor/',
		font_names : 'Verdana',
		font_defaultLabel : 'Verdana',
		toolbar : 'Cat',
		stylesSet :
		[
			{ name : 'Normal', element : 'span', styles : { 'font-style' : 'Verdana', 'font-size' : 'x-small' } },
			{ name : 'Small Text', element : 'span', styles : { 'font-style' : 'Verdana', 'font-size' : 'xx-small' } },
			{ name : 'Title', element : 'span', styles : { 'font-style' : 'Verdana', 'font-size' : 'small' } }
		],
		fontSize_sizes : 'x-small;xx-small;small',
		templates : 'subCat',
		//Configuration pour les uploads
		filebrowserImageBrowseLinkUrl : '/restricted/ckfinder_2.0.1/ckfinder.html' ,
	    filebrowserImageBrowseUrl     : '/restricted/ckfinder_2.0.1/ckfinder.html?type=Images' ,
	    filebrowserFlashBrowseUrl     : '/restricted/ckfinder_2.0.1/ckfinder.html?type=Flash' ,
	    filebrowserUploadUrl          : '/restricted/ckfinder_2.0.1/core/connector/php/connector.php?command=QuickUpload&type=Documents' ,
	    filebrowserImageUploadUrl     : '/restricted/ckfinder_2.0.1/core/connector/php/connector.php?command=QuickUpload&type=Images' ,
	    filebrowserFlashUploadUrl     : '/restricted/ckfinder_2.0.1/core/connector/php/connector.php?command=QuickUpload&type=Flash' 	
	});
}

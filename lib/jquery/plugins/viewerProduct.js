/**
 * Initialise de lecteur vidéo.
 *
 * @return void
 */
function initVideoPlayer() {
    // récupération du player vidéo.
    if ('undefined' != typeof(productVideoJwplayerParams)) {
        // Si la titre du tracking GA est définit, on l'ajoute aux paramètres.
        if ('undefined' !== typeof(HeadGlobalJsVar_productVideoTrackingTitle)) {
            productVideoJwplayerParams.ga = { idstring: HeadGlobalJsVar_productVideoTrackingTitle };
        }

        jwplayer('viewer-product-video').setup(productVideoJwplayerParams);
    }
}

$(document).ready(function() {
    // Initialisation des variables globales.
    var initViewer = false;
    var heightMax = ($(window).height()/100)*90;
    var widthMax =  ($(window).width()/100)*90;
    var caroussel = false;
    var itemMaxCarousel = 5;
    var itemCarouselWith = 62;
    var analyticsLastIdVideoPushInViewer = "";
    var analyticsLastIdVideoPush = "";
    var analyticsLastVisioOpenPush = "";
    var activeCarousel = 0;
    var activeViewer = true;
    var mousePosX = 0;
    var mousePosY = 0;
    var imageAlreadyLoad = new Array();

    $('.imgBox').live('hover',function(){
        activeViewer = true;
        var arrClassImgBox = $(this).attr('class').split(' ');
        for(i=0;i<arrClassImgBox.length;i++){
            if(-1 != arrClassImgBox[i].toString().indexOf('no-viewer')){
                $('.icon-zoom-stand').removeClass('icon-zoom-stand');
                $('a.image-product-link').css('cursor','default');
                activeViewer = false;
            }
        }
    });

    /**
     * Template du lecteur video.
     */
    var productVideoTpl = '<div id="viewer-product-video"></div>';

    // Gestion de l'affichage vidéo direct depuis le stand.
    $('#media_video').live('click',function(e) {
        if ($('#viewer-product-video')) {
            // initialisation du lecteur video.
            initVideoPlayer();
        }

        if( analyticsLastIdVideoPush != $('div.product-description p.more-spec-link a').attr('id')){
        	viewerPushAnalytics('ClickVideo');
        	analyticsLastIdVideoPush = $('div.product-description p.more-spec-link a').attr('id');
        }

        $('.overlay').css({
            display:'block',
            height: $(document).actual('height'),
            width: $(document).actual('width')
        });

        $('.viewer-video-container').show();
        replaceVideoViewer();


        // Listeners des différentes actions.
    	$('.overlay').click(function(){
    		closeOnlyVideoViewer();
            return false;
        });

    	$(window).scroll(function() {
    		replaceVideoViewer();
            return false;
        });

        $(window).resize(function(){
        	replaceVideoViewer();
            return false;
        });

    	$('.viewer-content-close').click(function(){
    		closeOnlyVideoViewer();
            return false;
    	});
    	$(window).keydown(function(event) {
    		// Pression sur la touche "Esc".
            if (event.keyCode == 27) {
            	closeOnlyVideoViewer();
            }
            return false;
        });

    });

    // Méthode fermant le lecteur vidéo si seul lui à été ouvert.
    function closeOnlyVideoViewer(){
    	$('.viewer-video-container').hide();
        $('.viewer-video-content').html(productVideoTpl);
        $('.overlay').unbind('click');
        $('.viewer-content-close').unbind('click');
        $(window).unbind('keydown');
        $(window).unbind('resize');
        $(window).unbind('scroll');
        $('.overlay').css('display','none');
    }

    // Listener gérant le click sur l'une des images de la liste des thumbnails.
    $('a.thumbnail-image').live('click',function(e){
        var imgSource = $(this).attr('href');
        var arrClass = $(this).attr('class').split(' ');
        for(i=0;i<arrClass.length;i++){
            if(-1 != arrClass[i].toString().indexOf('image-thumbnail')){
                var imageNumber = arrClass[i].toString().replace('image-thumbnail','');
                initViewerTest(imageNumber,imgSource);
                return false;
            }
        }
        return false;
    });

    $('.imgBox').live('click',function(e){
        if(false == activeViewer){
            return false;
        }
        if($('li.photo-media a.image-product-link').attr('href').length > 0){
    		var imgSource = $('li.photo-media a.image-product-link').attr('href');
    		var imageNumber = 1;
    		initViewerTest(imageNumber,imgSource);
    	}
        return false;
    });

    // Méthode qui initialise la visionneuse et tous ses listeners.
    function initViewerTest(imageNumber,imgSource){
    	var saveContent = $('#viewerBox').html();
        var inVideo = false;
        // Gestion des log d'actions analytics. (n'envoyer qu'ne fois le log par produit chargé.
        if( analyticsLastVisioOpenPush != $('div.product-description p.more-spec-link a').attr('id')){
        	viewerPushAnalytics('ZoomPhoto');
        	analyticsLastVisioOpenPush = $('div.product-description p.more-spec-link a').attr('id');
        }
        // Remplissage de la visionneuse
        $('.viewer-infos-descritpion').html($('#additionnalProductLabel').html().toString());

        var htmlContentForCarrousel = '<li class="img-viewer js-li-carousel1"><img class="js-image1" src="'+$('li.photo-media a.image-product-link').attr('href').toString().replace('photo-g','photo-pc')+'"></li>';
        $('#viewer-carousel').html(htmlContentForCarrousel);

        var imgCpt = 1;
        // On parcourt les thumbnail pour remplir le carousel.
        $('.thumbnail-image').each(function(){
                imgCpt = imgCpt + 1;
                htmlContentForCarrousel = '<li class="img-viewer js-li-carousel' + imgCpt + '"><img class="js-image' + imgCpt + '" src="'+$(this).attr('href').toString().replace('photo-g','photo-pc')+'"></li>';
                $('#viewer-carousel').append(htmlContentForCarrousel);
        });
        $('.viewer-content').html($('.js-image'+imageNumber).parent().html().toString().replace('photo-pc','photo-g'));

        if(imgCpt > 1){
            activeCarousel = 1;
        }else{
            activeCarousel = 0;
        }

        $('li img.js-image'+imageNumber).addClass('active');

        // Positionnement par défaut de la visionneuse.
        $('#viewer-content').height(300);
        $('#viewer-content').width(400);
        $('#viewer-box').css('display','block');
        $('#viewer-box').css('z-index','100001');

        $('.viewer-content').fadeIn(500,function(){
            replaceViewer();
        });

        var divwidth = $('#viewer-content').width();
        var divheight = $('#viewer-content').height();

        // On fait apparaitre la visionneuse et l'overlay.
        $('#viewer-content').addClass('zoom');
        $('#viewer-content-zoom').addClass('zoom');
        $('.overlay').css({
            display:'block',
            height: $(document).actual('height'),
            width: $(document).actual('width')
        });

        // Listeners.
        $('.overlay').click(function(){
            inVideo = closeViewer(inVideo,saveContent);
            return false;
        });

        $('.viewer-content-close').click(function(){
            inVideo = closeViewer(inVideo,saveContent);
            return false;
        });

        $(window).keydown(function(event) {
        	// Pression sur la touche "Esc".
            if (event.keyCode == 27) {
            	inVideo = closeViewer(inVideo,saveContent);
                return false;
            }
        });

        var divwidth = $('#viewer-content').width();
        var divheight = $('#viewer-content').height();
        var display_timeout = 0;

        var inViever = false;
        $('body').mousemove(function(e){
            if(0==mousePosX && 0==mousePosY){
                mousePosX = e.pageX;
                mousePosY = e.pageY;
                return false;
            }

            if( mousePosY == e.pageY && mousePosX == e.pageX){
                return false;
            }
            mousePosX = 0;
            mousePosY = 0;

            $('body').unbind('mousemove');
            $('#viewer').hover(function(){
                inViever = true;
                $('.viewer-header').fadeIn(200);
                $('.viewer-footer').fadeIn(200);
                if( 1 < $('#viewer-carousel > *').length){
                    $('.viewer-content-next').fadeIn(200);
                    $('.viewer-content-prev').fadeIn(200);
                }else{
                    $('.viewer-content-next').css('display','none');
                    $('.viewer-content-prev').css('display','none');
                }
            },function () {
                inViever = false;
                if(display_timeout != 0) {
                    clearTimeout(display_timeout);
                }
                // On laise un délai de 500ms sur le mouseOut afin de ne pas avoir d'effet de scintillement si la souris est au bord du viewer.
                display_timeout = setTimeout(function() {
                                display_timeout = 0;
                                if(!inViever){
                                    $('.viewer-header').fadeOut(200);
                                    $('.viewer-footer').fadeOut(200);
                                    if( 1 < $('#viewer-carousel > *').length){
                                        $('.viewer-content-next').fadeOut(200);
                                        $('.viewer-content-prev').fadeOut(200);
                                    }else{
                                        $('.viewer-content-next').css('display','none');
                                        $('.viewer-content-prev').css('display','none');
                                    }
                                }
                }, 500);
            });

            var cursorPosX = e.pageX;
            var cursorPosY = e.pageY;
            var viewerPosition = $('#viewer-box').position()
            var viewerTop = viewerPosition.top;
            var viewerLeft = viewerPosition.left;
            var viewerHeight = $('#viewer-box').actual('height');
            var viewerWidth = $('#viewer-box').actual('width');

            if( cursorPosY > viewerTop && cursorPosY < (viewerTop + viewerHeight) && cursorPosX > viewerLeft && cursorPosX < (viewerLeft + viewerWidth)){
                $('#viewer').trigger('mouseenter');
            }
        });

        // Si une vidéo est présente dans le contenu de la page on la rajoute au viewer.
    	if($('#metaContentVideoSrc').length > 0){
            $('.viewer-video').html('<img src="http://img.' + HeadGlobalJsVar_myDomain + '/lib/jquery/themes/viewer/player-video.png" />');
            $('.viewer-video').click(function(){
                if( analyticsLastIdVideoPushInViewer != $('div.product-description p.more-spec-link a').attr('id')){
                    viewerPushAnalytics('WatchVideo');
                    analyticsLastIdVideoPushInViewer = $('div.product-description p.more-spec-link a').attr('id');
                }
                $('#viewer-box').hide();

                // initialisation du lecteur video.
                initVideoPlayer();

                $('.viewer-video-container').show();
                $('.viewer-video-container').css({
                    top : ( ( $(window).height() -  $('.viewer-video-container').actual('height') )/2) + $(window).scrollTop(),
                    left :( ( $(window).width() -  $('.viewer-video-container').actual('width') )/2) + $(window).scrollLeft()
                });
                inVideo = true;
            });
        }else{
            $('.viewer-video').html('');
        }

        // Listener de clic sur les éléments du carousel.
        $('#viewer-carousel li').click(function(){
            var classe = $(this).find('img').attr('class');
            var currentClass = $('#viewer-content img').attr('class');

            if( classe.toString() != currentClass.toString()){
                $('.viewer-content').css('z-index','-1');
                $('li img.'+currentClass.toString()).removeClass('active');
                $('#viewer-content').html($(this).html().toString().replace('photo-pc','photo-g'));
                currentClass = $('#viewer-content img').attr('class');
                $('li img.'+currentClass.toString()).addClass('active');
                $('#viewer-content img').imagesLoaded(function($images, $proper, $broken){
                    responsiveViewer();
                    replaceCarousel();
                    $('.viewer-content').css('z-index','100001');
                });
            }

            preloadImage();
            return false;
        });

        // Listener de clic sur "Précédent"
        $('.viewer-content-prev').click(function(){
            var imgCurrentClass = $('#viewer-content img').attr('class');
            imgCurrentClass = imgCurrentClass.toString();
            $('li img.'+imgCurrentClass.toString()).removeClass('active');
            if( -1 != imgCurrentClass.indexOf('js-image')){

                var imgNumber = imgCurrentClass.replace('js-image', '');
                imgNumber = parseInt(imgNumber);
                if( imgNumber > 1 && imgNumber <= $('.img-viewer').length){
                    $('.viewer-content').css('z-index','-1');
                    $('.viewer-content').html($('.js-image'+(imgNumber-1)).parent().html().toString().replace('photo-pc','photo-g'));
                    $('li img.js-image'+(imgNumber-1)).addClass('active');
                }else if(imgNumber == 1 ){
                    $('.viewer-content').css('z-index','-1');
                    $('.viewer-content').html($('.js-image'+($('.img-viewer').length)).parent() .html().toString().replace('photo-pc','photo-g'));
                    $('li img.js-image'+($('.img-viewer').length)).addClass('active');
                }

                replaceCarousel();
                $('#viewer-content img').imagesLoaded(function($images, $proper, $broken){
                    responsiveViewer();
                    $('.viewer-content').css('z-index','100001');
                });
            }

            preloadImage();
            return false;
        });

     // Listener de clic sur "Suivant"
        $('.viewer-content-next').click(function(){
            var imgCurrentClass = $('#viewer-content img').attr('class');
            imgCurrentClass = imgCurrentClass.toString();
            $('li img.'+imgCurrentClass.toString()).removeClass('active');
            if( -1 != imgCurrentClass.indexOf('js-image')){
                var imgNumber = imgCurrentClass.replace('js-image', '');
                imgNumber = parseInt(imgNumber);

                if( imgNumber >= 1 && imgNumber < $('.img-viewer').length){
                    $('.viewer-content').css('z-index','-1');
                    $('.viewer-content').html($('.js-image'+(imgNumber+1)).parent() .html().toString().replace('photo-pc','photo-g'));
                    $('li img.js-image'+(imgNumber+1)).addClass('active');
                }else if(imgNumber == $('.img-viewer').length ){
                    $('.viewer-content').css('z-index','-1');
                    $('.viewer-content').html($('.js-image1').parent() .html().toString().replace('photo-pc','photo-g'));
                    $('li img.js-image1').addClass('active');
                }

                replaceCarousel();
                $('#viewer-content img').imagesLoaded(function($images, $proper, $broken){
                    responsiveViewer();
                    $('.viewer-content').css('z-index','100001');
                });
            }

            preloadImage();
            return false;
        });

        // Détection du scroll sur la page.
    	$(window).scroll(function() {
            if( true == inVideo){
                replaceVideoViewer();
            }else{
                responsiveViewer();
            }
            return false;
        });

    	// Détection du redimensionnement de la page.
        $(window).resize(function(){
            if( true == inVideo){
                replaceVideoViewer();
            }else{
                responsiveViewer();
            }
            return false;
        });

        // On fait apparaitre le footer et le header.
        $('.viewer-header').css('z-index','-1');
        $('.viewer-footer').css('z-index','-1');
        $('.viewer-content-next').css('z-index','-1');
        $('.viewer-content-prev').css('z-index','-1');
        $('.viewer-header').fadeIn(1);
        $('.viewer-footer').fadeIn(1);
        if( 1 < $('#viewer-carousel > *').length){
            $('.viewer-content-next').fadeIn(1);
            $('.viewer-content-prev').fadeIn(1);
        }else{
            $('.viewer-content-next').css('display','none');
            $('.viewer-content-prev').css('display','none');
        }
        if(1 == activeCarousel){
            // Activation du carousel.
            $('#viewer-carousel').carouFredSel({
                prev: '#prev',
                next: '#next',
                auto: false,
                items: itemMaxCarousel,
                circular: false,
                infinite: false,
                easing: 'easeOutBounce',
                scroll: {
                    wipe:true,
                    mousewheel: true
                }
            });
        }else{
            $('#viewer-carousel').css('display','none');
        }

        // Une fois l'image chargée on positionne correctement la visionneuse et on place le carousel sur la photo selectionnée.
        $('.viewer-content img').imagesLoaded(function($images, $proper, $broken){
        	responsiveViewer();
                if(1 == activeCarousel){
                    replaceCarousel();
                }

                $('.viewer-header').css('z-index','100002');
                $('.viewer-footer').css('z-index','100001');
                $('.viewer-content-next').css('z-index','100001');
                $('.viewer-content-prev').css('z-index','100001');
        });
        $('.viewer-header').fadeOut(1);
        $('.viewer-footer').fadeOut(1);
        $('.viewer-content-next').fadeOut(1);
        $('.viewer-content-prev').fadeOut(1);

        preloadImage();

        return false;
    }

    // Méthode permettant de positionner le carousel sur l'image sélectionnée.
    function replaceCarousel(){
    	var imgCurrentClass = $('#viewer-content img').attr('class');
    	var imgNumber = imgCurrentClass.toString().replace('js-image', '');
        var totalImageCarousel = $('#viewer-carousel > *').length;
        if(imgNumber<=3){
        	imgNumber = 1;
        }else if( imgNumber >= (totalImageCarousel-2) ){
        	imgNumber = totalImageCarousel -4 ;
        }else{
        	imgNumber = imgNumber-2;
        }
        $('#viewer-carousel').trigger('slideTo', "#viewer-carousel li.js-li-carousel"+imgNumber);
    }

    // Méthode gérant l'action de fermeture dans le viewer.
    function closeViewer(inVideo,saveContent){
    	if(true==inVideo){
            $('#viewer-box').show();
            $('.viewer-content').show();
            $('.viewer-video-container').hide();
            $('.viewer-video-content').html(productVideoTpl);
            inVideo = false;
        }else{
            $('.overlay').css('display','none');
            $('#viewer-box').css('display','none');
            $('#viewerBox').html(saveContent);
            properClose();
        }
    	return inVideo;
    }

    function resizeCarousel(){
    	var totalImageCarousel = $('#viewer-carousel > *').length;
        var newCarouselWidth = 0;
        if( 1 == totalImageCarousel){
            $('div.viewer-carousel').width(0);
            $('div.viewer-video').css('right', 16);
        }else if( itemMaxCarousel > totalImageCarousel){
            // 32 est la taille de base sans image afin de pouvoir afficher les flèches suivant et précédent du carousel.
            newCarouselWidth = ( totalImageCarousel * itemCarouselWith ) + 16;
            $('div.viewer-carousel').width(newCarouselWidth);
            // 50 est le décalage en pixel de base du picto vidéo par rapprot au carousel.
            $('div.viewer-video').css('right',(newCarouselWidth + 50));
    	}else{
            // 32 est la taille de base sans image afin de pouvoir afficher les flèches suivant et précédent du carousel.
            newCarouselWidth = ( itemMaxCarousel * itemCarouselWith ) + 32;
            $('div.viewer-carousel').width(newCarouselWidth);
            // 50 est le décalage en pixel de base du picto vidéo par rapprot au carousel.
            $('div.viewer-video').css('right',(newCarouselWidth + 50));
        }
    }

    // Méthode permettant de repositionner le lecteur video.
    function replaceVideoViewer(){
    	$('.viewer-video-container').css({
            top : ( ( $(window).height() -  $('.viewer-video-container').actual('height') )/2) + $(window).scrollTop(),
            left :( ( $(window).width() -  $('.viewer-video-container').actual('width') )/2) + $(window).scrollLeft()
        });
        $('.overlay').css({
            height: $(document).actual('height'),
            width: $(document).actual('width')
        });
    }

    function preloadImage() {
        var imgCurrentClass = $('#viewer-content img').attr('class');
        imgCurrentClass = imgCurrentClass.toString();
        if (-1 != imgCurrentClass.indexOf('js-image')) {
            for (var i = 0; i < 2; i++) {
                var imgNumber = imgCurrentClass.replace('js-image', '');
                imgNumber = parseInt(imgNumber) + i;
                if (imgNumber >= 1 && imgNumber < $('.img-viewer').length) {
                    var imgSrc = $('.js-image' + (imgNumber + 1)).attr('src').toString();
                    if (-1 === $.inArray(imgSrc, imageAlreadyLoad)) {
                        imageAlreadyLoad.push(imgSrc);
                        $('#viewer-content-preload').append(
                                '<img src="' + imgSrc.replace('photo-pc', 'photo-g') + '" />'
                                );
                    }
                }
            }
        }
        return false;
    }

    // Methode permettant le repositionnement et le redimensionnement du viewer.
    function responsiveViewer(){
    	resizeViewer();
    	// Purge des listener gzoom
    	$('#viewer-content-zoom').unbind('mousemove');
    	$('#viewer-content-zoom').unbind('click');
    	$('#viewer-content').unbind('click');

    	// si une des dimension (largeur/hauteur) de l'image est supérieure à la taille actuelle de la visionneuse on active le zoom.
        if($('#viewer-content').actual('width') < $('#viewer-content img').actual('width') || $('#viewer-content').actual('height') < $('#viewer-content img').actual('height')){
        	$('#viewer-content').gzoom({
                sW: $('#viewer-content').width(),
                sH: $('#viewer-content').height(),
                movediv: 'viewer-content-zoom'
            });
            $('#viewer-content-zoom').removeClass('hand');
            $('#viewer-content').addClass('zoom');
            $('#viewer-content-zoom').addClass('zoom');
        }else{
            // Dans le cas où le zoom ne doit pas s'activer on supprime toutes les classes associées au zoom.
            $('#viewer-content-zoom').removeClass('hand');
            $('#viewer-content').removeClass('zoom');
            $('#viewer-content-zoom').removeClass('zoom');
        }
        replaceViewer();
        resizeCarousel();
    }

    // Méthode de gestion des logs Google Analytics.
    function viewerPushAnalytics(action){
        if(action == "WatchVideo" || action == "ZoomPhoto"){
                trackEvent("Produit", action, action);
        }else if( action == "ClickVideo"){
                trackEvent("Produit", action, "WatchVideo");
        }
        return false;
    }

    // Fermeture du viewer et de tous les listeners associés.
    function properClose(){
        $('.viewer-content-next').unbind('click');
        $('.viewer-content-prev').unbind('click');
        $('#viewer-carousel li').unbind('click');
        $('#viewer').unbind('mouseenter mouseleave');
        $('.overlay').unbind('click');
        $(window).unbind('resize');
        $(window).unbind('scroll');
        if(1 == activeCarousel){
            $('#viewer-carousel').triggerHandler('destroy', false);
        }else{
            $('#viewer-carousel').css('display','block');
        }

        $('#viewer-carousel').html('');
        $('.viewer-content').html('');
        $('.viewer-video-content').html(productVideoTpl);
    }

    // Repositionnement du viewer dans le navigateur.
    function replaceViewer(){
        $('#viewer-box').css({
                                left: '0',
                                top: '0'
                            });
        var viewerWidth = $('#viewer-box').width();
        var viewerHeight = $('#viewer-box').height();
        var windowHeight = $(window).height();
        var windowWidth =  $(window).width();
        var left = (windowWidth-viewerWidth)/2;
        var top = (windowHeight-viewerHeight)/2;

        $('#viewer-box').css({
            left: ( left + $(window).scrollLeft()),
            top: ( top + $(window).scrollTop())
        });
        return false;
    }

    // Redimensionnement du viewer.
    function resizeViewer(){
        var heightMax = ($(window).height()/100)*90;
        var widthMax =  ($(window).width()/100)*90;
        var widthMin = 400;
        var heightMin = 300;
        $('.overlay').css({
            height: $(document).actual('height'),
            width: $(document).actual('width')
        });

        $('.viewer-content img').css({
            width: 'auto',
            height: 'auto'
        });

        var imgWidth = $('.viewer-content img').actual('width');
        var imgheight = $('.viewer-content img').actual('height');
        var divwidth = $('#viewer-content').actual('width');
        var divheight = $('#viewer-content').actual('height');

        // Calcul permettant de dimensionner la visionneuse en fonction des contrantes de tailles max et de la taille de l'image courante.(sans déformation de l'image.)
        if(imgWidth>divwidth || imgheight>divheight ){
            if( imgWidth <=  widthMax && imgheight <= heightMax){
                divwidth = imgWidth;
                divheight = imgheight;
            }else if( imgWidth >  widthMax && imgheight > heightMax ){
                var ratioWidth = widthMax/imgWidth;
                var ratioHeight = heightMax/imgheight;

                if( ratioWidth >= ratioHeight){
                    divheight = heightMax;
                    divwidth = imgWidth*(divheight/imgheight);
                }else{
                    divwidth = widthMax;
                    divheight = imgheight*(divwidth/imgWidth);
                }

            }else if(imgWidth >  widthMax){
                divheight = imgheight*(widthMax/imgWidth);
                divwidth = widthMax;
            }else if(imgheight > heightMax){
                divwidth = imgWidth*(heightMax/imgheight);
                divheight = heightMax;
            }
        }

        // Une fois les valeurs calculés on les appliques en fonction du cas dans lequel on se trouve.
        if($('#viewer-content').actual('width') < widthMin){
            $('#viewer-content').width(widthMin)
        }else if( $('#viewer-content').actual('width') < divwidth){
            $('#viewer-content').width(divwidth);
        }else if($('#viewer-content').actual('width') > widthMax){
            $('#viewer-content').width(widthMax);
        }

        if($('#viewer-content').actual('height') < heightMin){
            $('#viewer-content').height(heightMin)
        }else if( $('#viewer-content').actual('height') < divheight){
            $('#viewer-content').height(divheight);
        }else if($('#viewer-content').actual('height') > heightMax){
            $('#viewer-content').height(heightMax);
        }

        // Dans le cas où l'image est plus petite que la visionneuse on positionne celle-ci au centre de la visionneuse.
        if($('#viewer-content img').actual('width')<=$('#viewer-content').actual('width') && $('#viewer-content img').actual('height')<=$('#viewer-content').actual('height') ){
        	if(1 < $('#viewer-carousel > *').length){
                    // 35 px header
                    // 76 px footer
                    if(111 < (heightMax - $('#viewer-content').height()) && ($('#viewer-content').actual('height') - $('.viewer-content img').actual('height') < 108)){

                        $('#viewer-content').height($('.viewer-content img').actual('height')+111);
                    }
                }
                var imgMarginLeft = 0;
        	var imgMarginTop = 0;
        	if($('.viewer-content img').actual('width') < $('#viewer-content').actual('width')){
        		imgMarginLeft = ($('#viewer-content').actual('width') - $('.viewer-content img').actual('width'))/2;
        	}

        	if($('.viewer-content img').actual('height') < $('#viewer-content').actual('height')){
        		imgMarginTop = ((($('#viewer-content').actual('height') - 111 ) - $('.viewer-content img').actual('height'))/2) + 35;
        	}

        	$('.viewer-content img').css({
                margin: imgMarginTop + 'px 0px 0px ' + imgMarginLeft + 'px'
            });
        }

        //Resize de la zone du zoom
        var zoomZoneHeight = $('#viewer-content').actual('height') - 100;
        var zoomZoneWidth = $('#viewer-content').actual('width') - 300;

        // Positionnement de la zone de capture des mouvement de la souris pour le zoom
        $('#viewer-content-zoom').css({
            width : zoomZoneWidth,
            height : zoomZoneHeight,
            top : 27,
            left : 150
        });

        //Positionnement des liens suivant précédents (70 est la marge top et bottom qu'on laisse par défaut.'
        var heightLinkPrevNext = $('#viewer-content').actual('height') - (70 * 2);
        $('a.viewer-content-prev').height(heightLinkPrevNext);
        $('a.viewer-content-next').height(heightLinkPrevNext);
        return false;
    }

});

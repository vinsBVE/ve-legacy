<?php
    $sharedLanguageFB      = $_GET['sharedLanguageFB'];
    $sharedLanguageTweet   = $_GET['sharedLanguageTweet'];
    $sharedLanguageGoogle  = $_GET['sharedLanguageGoogle'];
    $shareButtonUri        = rawurldecode($_GET['shareButtonUri']);
    $twitterButton         = rawurldecode($_GET['twitterButton']);
    $shareButtonUri        = $shareButtonUri;
?>
<html xmlns:twitter="http://api.twitter.com/"xmlns:fb="http://www.facebook.com/2008/fbml" xmlns:g="http://base.google.com/ns/1.0" >

<head>
    <style type="text/css">
    .fb_iframe_widget iframe {
        vertical-align:baseline !important;
    }
    .shareButtonLink{
    	float:left;
    	display:inline-block;
    	padding-right:2px;
    }
    .fb_edge_widget_with_comment span.fb_edge_comment_widget iframe.fb_ltr {
		display: none !important;
	}
    </style>
    <?php 
    require_once '../../scripts/traitement_global/Application.class.php';
    include_once '../../scripts/cookies.fun.php';
    echo '<script type="text/javascript" src="http://' . make_url_site('', 'static') . '/lib/jquery/jquery.min.js"></script>';
    ?>
</head>
<body>
	<span class="shareButtonLink">
		<script src="http://connect.facebook.net/<?=$sharedLanguageFB?>/all.js#xfbml=1"></script>		
		<fb:like 	layout="button_count" 
					href="<?=$shareButtonUri?>" 
					show_faces="false" 
					width="90" 
					height="21"
		></fb:like>
    </span>
    <a class="shareButtonLink" >
        <iframe allowtransparency="true" frameborder="0" scrolling="no"
            src="http://platform.twitter.com/widgets/tweet_button.html?url=<?=$shareButtonUri?>&text=<?=rawurlencode(utf8_encode($twitterButton))?>&lang=<?=$sharedLanguageTweet?>"            
            style="width:110px; height:20px;" 
            
            >
        </iframe>
    </a>
    <span class="shareButtonLink">
        <script type="text/javascript" src="https://apis.google.com/js/plusone.js">
        {"lang": "<?=$sharedLanguageGoogle?>"}
        </script>
        <div class="g-plusone" data-size="medium" data-callback="plusone_vote" data-count="true" data-href="<?=$shareButtonUri?>"></div>
	</span>
	
    <script type="text/javascript">
        $(document).ready(function() {
            $.getScript("http://platform.twitter.com/widgets.js", function(){
                function handleTweetEvent(event){
                	if (event) {
                        parent._gaq.push(['_trackSocial','twitter','tweet','<?=$shareButtonUri?>']);
                	}
                }
                twttr.events.bind('tweet', handleTweetEvent);        
            });
        	 
        }); 
        FB.Event.subscribe('edge.create', function(targetUrl) {
          	parent._gaq.push(['_trackSocial', 'facebook', 'like', targetUrl]);
          	return false;
        });
        FB.Event.subscribe('edge.remove', function(targetUrl) {
        	parent._gaq.push(['_trackSocial', 'facebook', 'unlike', targetUrl]);
        	return false;
        });
      	function plusone_vote( obj ) {
          	parent._gaq.push(['_trackSocial','plusone',obj.state,obj.href]); 
          	return false;
  		}		
    </script>

</body>

</html>

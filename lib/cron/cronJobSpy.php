<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01//EN" "http://www.w3.org/TR/html4/strict.dtd">
 <html>
    <head>
        <meta http-equiv="Content-Type" content="text/html;charset=UTF-8" />
        
	<HEAD>
		<style type="text/css">
			.footnotes {background: #eee;padding: 0.25em;}
			.controls {margin: 1em 0;padding: 0.5em;}
			.special_event {font-variant: small-caps; font-weight: bold;}

		</style>
        
        
        <script type="text/javascript">
        	var Timeline_urlPrefix = 'timeline_2.3.0/timeline_js/';
        </script>

        <script src="http://static.simile.mit.edu/timeline/api-2.3.0/timeline-api.js?bundle=true" type="text/javascript"></script>

        
        <script>
        var tl;
        function onLoad() {
        var eventSource = new Timeline.DefaultEventSource(0);
        var theme = Timeline.ClassicTheme.create();
        theme.event.bubble.width = 320;
        theme.event.bubble.height = 220;
        theme.ether.backgroundColors[1] = theme.ether.backgroundColors[0];

        var d = Timeline.DateTime.parseGregorianDateTime("2009")

        
        var bandInfos = [
			Timeline.createBandInfo({
			overview:       true,
			eventSource:    eventSource,
			date:           "<?php echo date("M d Y H:i:s"); ?>  GMT",
			width:          "120px", 
			intervalUnit:   Timeline.DateTime.DAY, 
			intervalPixels: 300
		}),
		Timeline.createBandInfo({
            eventSource:    eventSource,
            date:           "<?php echo date("M d Y H:i:s"); ?>  GMT",
            width:          "1380px", 
            intervalUnit:   Timeline.DateTime.HOUR, 
            intervalPixels: 200
        }),                         
        ];

        
        bandInfos[0].syncWith = 1;
        bandInfos[0].highlight = true;
        tl = Timeline.create(document.getElementById("tl"), bandInfos, Timeline.HORIZONTAL);
        tl.loadXML("CronJobSpy.interface.php", function(xml, url) { eventSource.loadXML(xml, url); });
        }

        var resizeTimerID = null;
        
        function onResize() {
            if (resizeTimerID == null) {
                resizeTimerID = window.setTimeout(function() {
                    resizeTimerID = null;
                    tl.layout();
                }, 500);
            }
        }
        </script>       
    </head>

    <body onload="onLoad();" onresize="onResize();">
        <div id="tl" class="timeline-default" style="height: 1500px; border: 1px solid #aaa"></div>
    </body>

 </html>	

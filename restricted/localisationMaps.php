<?php

/**
 * localisation via google maps de la zone recherchée
 * avec param $q pour l'adresse et $z pour le niveau de zoom (si pas spécifié => 8) 
 */


if(!$z){
    $z = 8;
}

$tabCles["di"]["Fr"] = "ABQIAAAA8KN6Dha8PeiLypSEB6QwoxTDUTNmQwBKmMMhv6Z8s4Wx898A6hRPKTsBDpLiyc9I21YCk-FdCnfrVw";
$tabCles["di"]["En"] = "ABQIAAAA8KN6Dha8PeiLypSEB6QwoxTMbS1J74WHwQHicejOtRQVUkRc8RTflzJpqmrgGFMTV0yur9A0juINmw";
$tabCles["di"]["De"] = "ABQIAAAA8KN6Dha8PeiLypSEB6QwoxRaKvUFBRNWuKeXxZLBJWIbGUJXPhTQiILjsQ_7aiJCsFL0BPp18DgOxw";
$tabCles["di"]["Es"] = "ABQIAAAA8KN6Dha8PeiLypSEB6QwoxRkBMMHerDxwgy4BhkcWzYLLQlFXxQE4qyYrKqUSqY7G3GbKf0X4tAtoQ";
$tabCles["di"]["It"] = "ABQIAAAA8KN6Dha8PeiLypSEB6QwoxQZVE-sdKcQmaL-A3Uem6TGa1erEBRbtBf6JphHoBPD0m2GpcZoyGzhLQ";

$tabCles["ne"]["Fr"] = "ABQIAAAA8KN6Dha8PeiLypSEB6QwoxTDTpzKaQqsoSa6cXC9Wwm3RuaHdRQi_o1fAIvbY9AithwVo8DeFvH7qA";
$tabCles["ne"]["En"] = "ABQIAAAA8KN6Dha8PeiLypSEB6QwoxQ1usu-dVhGXjpJb2J7aHH9WCM7PxR5pa4M9swKI59xe0NhduVO-nhPPQ";
$tabCles["ne"]["De"] = "ABQIAAAA8KN6Dha8PeiLypSEB6QwoxRsc1CT4CEv6QVccG8e40ETz5gjWBTjKT8WcMtYLhLV4Pcmu-Rb3lde5A";
$tabCles["ne"]["Es"] = "ABQIAAAA8KN6Dha8PeiLypSEB6QwoxQdlMbNOz0pU9eW8Icu2VmvRhkIuBT5YgBgo6BQFLr5Tiv06RbaWJ0ngA";
$tabCles["ne"]["It"] = "ABQIAAAA8KN6Dha8PeiLypSEB6QwoxRo4cXjR_i1iCpYht3s-OAU0-ugghQxtSvN9xJNr6kXxxa6SAI5Eo5TBA";

$tabCles["ae"]["Fr"] = "ABQIAAAA8KN6Dha8PeiLypSEB6QwoxTbFEQui5XCvj-l1mclLLjGsWgzNRQJyg9XmvmWq7_hECzp13YL8RfBoA";
$tabCles["ae"]["En"] = "ABQIAAAA8KN6Dha8PeiLypSEB6QwoxTShNuThnnQveoxvf-SIp22bDmubRSoqUao2IqgNJPey9V1NP74cQHFYg";
$tabCles["ae"]["De"] = "ABQIAAAA8KN6Dha8PeiLypSEB6QwoxTSVfb6JeaASklsT3lMR8VwXV9JbBQqatcKUwFFlKMVQYTWuBd9LZLyzQ";
$tabCles["ae"]["Es"] = "ABQIAAAA8KN6Dha8PeiLypSEB6QwoxQwO7iLepUvmq3dBRUsGdJgrM5zTxQZK6qWSsdLvcNYEMnhQEDtULq1vg";
$tabCles["ae"]["It"] = "ABQIAAAA8KN6Dha8PeiLypSEB6QwoxRaDCZO4R--Bc4IUg8APvxqxQacIhT4iRH8GYWCz1LFbnWTA1ansT2OpA";

$tabCles["me"]["Fr"] = "AIzaSyBVvXFlIGLwt893cx6VkQ3OOPGbL21hda8";
$tabCles["me"]["En"] = "AIzaSyBVvXFlIGLwt893cx6VkQ3OOPGbL21hda8";
$tabCles["me"]["De"] = "AIzaSyBVvXFlIGLwt893cx6VkQ3OOPGbL21hda8";
$tabCles["me"]["Es"] = "AIzaSyBVvXFlIGLwt893cx6VkQ3OOPGbL21hda8";
$tabCles["me"]["It"] = "AIzaSyBVvXFlIGLwt893cx6VkQ3OOPGbL21hda8";


?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Strict//EN"
  "http://www.w3.org/TR/xhtml1/DTD/xhtml1-strict.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
  <head>
    <meta http-equiv="content-type" content="text/html; charset=utf-8"/>
    <title>Google Maps</title>
    <script src="http://maps.google.com/maps?file=api&amp;v=2.x&amp;key=<?php echo $tabCles[$SITE_ID][$l]?>"
      type="text/javascript"></script>
    <script type="text/javascript">

    var map = null;
    var geocoder = null;
    var pret=0;

    function initialize() {
      if (GBrowserIsCompatible()) {
        map = new GMap2(document.getElementById("map_canvas"));
        map.setCenter(new GLatLng(37.4419, -122.1419), <?php echo $z?>);
        geocoder = new GClientGeocoder();
        showAddress("<?php echo preg_replace("/\+/","",rawurldecode($q))?>");
        var mapControl = new GMapTypeControl();
		map.addControl(mapControl);
		map.addControl(new GLargeMapControl());
      }
    }

    function showAddress(address) {
      if (geocoder) {
        geocoder.getLatLng(
          address,
          function(point) {
            if (!point) {
              alert(address + " not found");
            } else {
              map.setCenter(point, <?php echo $z?>);
              var marker = new GMarker(point);
              map.addOverlay(marker);
              marker.openInfoWindowHtml(address);
            }
          }
        );
      }
    }
    </script>
  </head>
    <body onload="initialize()" onunload="GUnload()">
    	<style>
    		body{margin:0;padding:0px}
    	</style>
    	<div id="map_canvas" style="width: 640px; height: 480px;margin:0px;padding:0px"></div>
  </body>
</html>

<?php
include_once(Application::getPathBeginning().'/restricted/lib/LibPath.class.php');
if ($handle = opendir(Application::getPathBeginning().'/scripts/Element/ElementUnit/')) {
    while (false !== ($file = readdir($handle))) {
        if ($file != "." && $file != "..") {
           $classes[] = $file;
        }
    }
    closedir($handle);
	sort($classes);
}
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Strict//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-strict.dtd">
<html xmlns="http://www.w3.org/1999/xhtml" lang="en" xml:lang="en">
	<head>
		<title>Cache Manager</title>
		<?php
			Application::getPage()->getCSM()->registerScriptFile('/lib/jquery/jquery.js');
			Application::getPage()->getCSM()->registerScriptFile('/lib/jquery/plugins/jquery.ajaxer.js');
		?>
		<script type="text/javascript">
			$(document).ready(function() {
				$('.rebuildCacheButton').click( function() {
					var elementId = "";
					var params = {};
					var error = 0;

					elementId = $(this).attr('id');
					$.each($('#'+elementId+'_form').serializeArray(), function(i, field) {
						params[field.name] = field.value;
						str = field.name;
						if(field.value=='') {
							error++;
							$('#'+elementId+'_form div.'+str.replace("[", "_").replace("]", "")).css('color', 'red');
							$('#'+elementId+'_form input.'+str.replace("[", "_").replace("]", "")).css('border', '2px solid red');
						}
						else {
							$('#'+elementId+'_form div.'+str.replace("[", "_").replace("]", "")).css('color', 'black');
							$('#'+elementId+'_form input.'+str.replace("[", "_").replace("]", "")).css('border', '');
						}
					});
					
					if(error>0) {
						$('#'+elementId+'_result').html("<div style='color:red'>Please don't leave any fields blank.</div>");
					}
					else {
						$('#'+elementId+'_result').html("<div style='color:red'>rebuilding "+elementId+" cache....</div>");
						jQuery.ajaxer(
							"/private/CacheManager.ajax.php", 
							params, 
							function(data){
								if(data){
									$('#'+elementId+'_result').html(data);
								}
							}
						);
					}
				});
			});
		</script>
		<style type="text/css">
			body{
				font-family:Verdana;
				font-size:10px;
			}
			table{
				border:1px solid grey;
				border-collapse:collapse;
				width:100%;
				text-align:center;
			}
			table td,table th {
				width:10%;
				border:1px solid #848484;
				padding:2px;
			}
			.classname{
				text-align:left;
				cursor:pointer;
			}
		</style>
	</head>	
	<body>
		<table>
			<thead>
				<tr>
					<th>Class Name</th>
					<th>Parameters</th>
					<th>Action</th>
					<th>Response</th>
				</tr>
			</thead>
			<tbody>
			<? foreach($classes as $class) :?>
				<? if(strstr($class,".class.php") and substr_compare($class, "Abstract", 0, 8)) :
						$elementName = str_replace(".class.php", "", $class);
				?>
				<tr class="classname" id="<?=$elementName?>_tr">
					<td><?=$class?></td>
					<td style="padding: 10px 0;">
						<?php
						$elementDetail = LibPath::getElementClassPathAndConstructor($elementName);
						?>
						<form action="" method="post" id="<?=$elementName?>_form">
							<input type="hidden" name="rebuildCache" value="1" />
							<input type="hidden" name="elementName" value="<?=$elementName?>" />
						<? foreach($elementDetail['constructor'] as $contructor => $value) :
								if($value == 'mainParam') : ?>
							<div style="white-space:nowrap;width:350px;" class="Parameters_<?=$contructor?>">
								<div style="float: left; width: 100px;; text-align: right; padding: 5px 5px 0 0"><?=$contructor?></div>
								<div style="float: left"><input type="text" class="Parameters_<?=$contructor?>" name="Parameters[<?=$contructor?>]" style="width:200px"/></div>
								<div style="clear: both; height:0">&nbsp;</div>
							</div>
						<?
								endif;
							endforeach; ?>
						</form>
					</td>
					<td style="text-align:center">
						<input type="button" value="Rebuild Cache" name="rebuildCacheButton" class="rebuildCacheButton" id="<?=$elementName?>" />
					</td>
					<td>
						<div id="<?=$elementName?>_result"></div>
					</td>
				</tr>
				<? endif; ?>
			<? endforeach; ?>
			</tbody>
		</table>
	</body>
	<script type="text/javascript">
		$(function() {
			$('tbody tr').mouseover(function(){
				$(this).css("background-color", "#DEEEFF");
			}).mouseout(function(){
				$(this).css("background-color", "white");
			});
		});
	</script>
</html>
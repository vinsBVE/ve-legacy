<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Strict//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-strict.dtd">
<html xmlns="http://www.w3.org/1999/xhtml" lang="en" xml:lang="en">
	<head>
		<title>Permissions</title>
		<script language="javascript" type="text/javascript" src="/lib/jquery/jquery.js" ></script>
  
		<style type="text/css">
			body{
				font-family:Verdana;
				font-size:10px;
			}
			table{
				border:1px solid grey;
				border-collapse:collapse;
				whidth:100%;
				text-align:center;
			}
			table td,table th {
				width:10%;
				border:1px solid #848484;
				padding:2px;
			}
			.permission{
				text-align:left;
				cursor:pointer;
			}
		</style>
  
	</head>	
	<body>
		<?= Permissions::exportPermissions2HTMLTable(); ?>
	</body>
	<script type="text/javascript">
		$(function() {
			$('tr').mouseover(function(){
				$(this).css("background-color", "#DEEEFF");
			}).mouseout(function(){
				$(this).css("background-color", "white");
			});	
		});
	</script>
</html>
<?php
session_start();
/*
 This is the main page of SalonRDV, two classes is needed for the view and data, SalonRDV.class and SalonRDVview.class
 */
include_once '/home/dirind/www/'.$SITE_NAME.'/private/salon/SalonRDVview.class.php';
include_once '/home/dirind/www/'.$SITE_NAME.'/private/salon/SalonRDV.class.php';
$args = ${'_'.$_SERVER['REQUEST_METHOD']};//Get values of the parameters for searching or modification purposes
if(!isset($_SESSION['new'])){
	$_SESSION['new'] = 1;
}
$rdvObj = new SalonRDV();//Initialise the sql request class
$viewRDV = new SalonRDVview($rdvObj);//Initialise of view class
$searchParams = $viewRDV->setParams($args);//We treat parameters into 3 categories Search, Sort and Modif
$type = $args['aType'];
if(isset($searchParams['sortOrder'])){
	$sortOrder = $searchParams['sortOrder']['sortOrder'];
}
?>
<html>
	<head>
		<title>SalonRDV</title>
		<link rel="stylesheet" type="text/css" href="SalonRDVsearch.css" />
                <link rel="stylesheet" type="text/css" href="/lib/chosen_v1.4.2/chosen.css" />
		<link rel="stylesheet" type="text/css" href="/lib/jquery/plugins/jquery.autocomplete.hack/jquery.autocomplete.css" />
		<script type="text/javascript" src="/lib/jquery/jquery.js"></script>
		<script type="text/javascript" src="/lib/jquery/plugins/jquery.autocomplete.hack/jquery.autocomplete.js"></script>
		<script type="text/javascript" src="/lib/jquery/plugins/jquery.tablesorter.js"></script>
                <script type="text/javascript" src="/lib/chosen_v1.4.2/chosen.jquery.min.js"></script>
                <script type="text/javascript" src="SalonRDV.js"></script>
		<script type="text/javascript">
		 $(document).ready(function(){
		 	var htmlobj=$.ajax({url:"SalonRDVajax.php",data:"type=autoloadSociete",async:false});
		 	$("#nomSociete").autocomplete(htmlobj.responseText.split("~:~"));
			 $("#salon").focus(function(){
				 var arg = $("#paysSalon").val();
				 var arg1 = $("#dateDebut").val();
				 var htmlobj=$.ajax({url:"SalonRDVajax.php",data:"type=autoloadSalon&arg="+arg+"&arg1="+arg1,async:false});
				 $("#salon").autocomplete(htmlobj.responseText.split("~:~"));
			});
			 <?php
					if(!empty($searchParams['search'])){
	  					if(isset($searchParams['sort'])){
	  						$sortlist = array();
	  						echo '$("#resultsInterfaceTbl").tablesorter({';
	  						echo 'sortList: [';
	  						foreach($searchParams['sort'] as $col => $order){
	  							$colum = explode("-",$col);
	  							$sortlist[] = '['.(int)$colum[1].','.(int)$order.']';
	  						}
	  					echo implode(",",$sortlist);
	  					echo'],';
	  					echo'headers: { 9:{ sorter:false}}';
	  					echo'});';
	  			}else{
	      			 echo'$("#resultsInterfaceTbl").tablesorter({
	  							headers: { 9: { sorter:false }}
	  					});';
	  			}
			  };
			 echo '$("#resultsInterfaceTbl-hidden:has(tbody tr)").tablesorter();';
			 $headers = array("Salon","Société","RefFiche", "StatuCom", "StatuTech","SocPrioritaire", "AssoCom","Contact","Hall","Stand","Date RDV","Heure RDV");
			 $count = 0;
			 foreach($headers as $key){
			 	echo '$("#'.$key.'-tbl").click(function(e){
			 				if(!e.shiftKey) {
			 					var values = $("#'.$key.'-'.$count.'").val();
			 					var sorting = [['.$count.',values]];
			 					 $("#resultsInterfaceTbl-hidden").trigger("sorton",[sorting]);
			 					}
			 			});';
			 	$count++;
			 }
?>

		});
		</script>
	</head>
	<body bgcolor="#EEEEFF">
	    <div id="searchInterFaceContainer">
	 	  <form id="searchInterfaceForm" method = "GET" action ="SalonRDV.php" onsubmit="return checkParams();">
	 	  		<input type="hidden" name="sortOrder" id="sortOrder" value="<?php echo $sortOrder;?>">
	 		<?php echo $viewRDV->searchInterfaceHTML($searchParams['search']);
	 			$sortValues = array("Salon-0","Société-1", "RefFiche-2","StatuCom-4","StatuTech-5","SocPrioritaire-6", "AssoCom-7","Contact-8","Hall-9",
                                    "Stand-10","Date RDV-13","Heure RDV-14");
	 			$num = 0;
	 			foreach($sortValues as $title){
	 			  	if(isset($searchParams['sort'][$title])){
						echo '<input type="hidden" name="'.$title.'" id="'.$title.'" value="'.$searchParams['sort'][$title].'">';
	 			  	}else{
	 			  		if($title=="Salon-0"){
	 			  			echo '<input type="hidden" name="'.$title.'" id="'.$title.'" value="0">';
	 			  		}else{
	 			  			echo '<input type="hidden" name="'.$title.'" id="'.$title.'" value="">';
	 			  		}
	 			  	}
				}
	 		?>
	 	  </form>
		</div>
		<div id="resultsInterfaceContainer">
			<?php echo $viewRDV->resultInterfaceHTML($searchParams); ?>
		</div>
		<div id="modifTable">
		</div>
	</body>
</html>

<?php
include 'route.php';
 function jsOnResponse($obj)
 {
 echo '
 <script type="text/javascript">
 window.parent.onResponse("'.$obj.'");
 </script>
 ';
 }

// $dir = './xml/public/';
 //$name = basename($_FILES['loadfile']['name']);
$name= 'map_skfo.gif';
 $file =$dir_public . $name;

 $success = move_uploaded_file($_FILES['loadfile']['tmp_name'], $file);
 jsOnResponse("{'filename':'" . $name . "', 'success':'" . $success . "'}");

 
 
	$xml_mapLegend = simplexml_load_file('xml/MapLegend.xml');
	//$xml_mapLegend="";
 	$xml_mapLegend->legend=$_POST['mapLegend'];
	
	$xml_mapLegend->asXML('xml/MapLegend.xml');
	$xmldb=$xml->asXML();
?>

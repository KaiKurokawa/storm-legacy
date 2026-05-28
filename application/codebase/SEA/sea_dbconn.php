<?php
$link_sea = mysql_connect("localhost","admin","ro345@in")
        or die("NE UDALOS PODKLUCHITSYA K HOSTU: " . mysql_error());
  //  print ("Connected successfully");
$connection_sea=mysql_select_db('synop') or die("NET PODLUCHENIYA K BD" . mysql_error());
//    mysql_query('SET NAMES cp1251');
//     mysql_query('SET NAMES utf8');
?>

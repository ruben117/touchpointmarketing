<?php
require_once "../include/Mobile_Detect.php";
$detect = new Mobile_Detect;
 
// Any mobile device (phones or tablets).
if ( $detect->isMobile() ) {
  include_once('index-m.php');
}
else{
  include_once('index-d.php');
}
?>
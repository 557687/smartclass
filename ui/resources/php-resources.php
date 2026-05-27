<?php 
include './../../api/config.php';
include './../../api/cors.php';
$requestAuthority0->validateSession(true); // gui login forward true;
$FIRST_CHAR=substr($requestAuthority0->getUserEmail(),0,1);
$__SESSION_PREFIX__=$requestAuthority0->getSessionPrefix();
$__EMAIL__=$requestAuthority0->getUserEmail();
$__ROLE__=$requestAuthority0->getUserRole();
$__DEPARTMENT__=$requestAuthority0->getDepartment();
?>
<?php include './../resources/html-body-start.php';?>
<?php include './../resources/top-bar.php';?>    
<?php include './../resources/side-bar.php';?> 
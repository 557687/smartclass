<?php include './../../api/cors.php';
include './../../api/config.php';
$requestAuthority0->validateSession();
$FIRST_CHAR=substr($requestAuthority0->getUserEmail(),0,1);
$__SESSION_PREFIX__=$requestAuthority0->getSessionPrefix();
$__EMAIL__=$requestAuthority0->getUserEmail();
$__ROLE__=$requestAuthority0->getUserRole();
?>

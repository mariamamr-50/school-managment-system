<?php
session_start();

//الغاء  التسجيل
session_unset();
session_destroy();


header('location:\school_managment\home.php');
exit;
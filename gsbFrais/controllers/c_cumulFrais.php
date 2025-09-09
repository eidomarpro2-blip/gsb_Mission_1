<?php
if (!isset($_REQUEST['action'])) {
    $_REQUEST['action'] = 'cumul';
}
$action = $_REQUEST['action'];
switch ($action) {
    case 'cumul':
    {
        include'views/v_cumul.php';
        break;
    }

    case 'views/sommaire.php':
    {
        include 'views/v_sommaire.php';
        break;
    }
    
}
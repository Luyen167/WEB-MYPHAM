<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

ob_start();
include_once __DIR__ . "/mvc/models/function.php";
$output = ob_get_clean();

if (!empty($output)) {
    echo "CAPTURED OUTPUT:\n";
    echo $output;
} else {
    echo "NO OUTPUT CAPTURED";
}

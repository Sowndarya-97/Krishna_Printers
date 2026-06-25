<?php

$pageCss = "css/vinyl.css";
//$pageJs  = "js/script.js";

include 'layouts/header.php';

// Breadcrumb values

$currentPage = "Vinyl Printing";
$parentPage  = "Services";

// Show breadcrumb
include 'layouts/breadcrumbs.php';
      
require 'Vinyl/hero.php';
require 'Vinyl/services.php';
require 'Vinyl/works.php';
require 'Binding/other_services.php';
require 'Binding/clients.php';


include 'layouts/footer.php';

?>



























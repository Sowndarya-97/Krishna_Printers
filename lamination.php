<?php

$pageCss = "css/lamination.css";
//$pageJs  = "js/script.js";

include 'layouts/header.php';

// Breadcrumb values

$currentPage = "Lamination Services";
$parentPage  = "Services";

// Show breadcrumb
include 'layouts/breadcrumbs.php';
      
require 'Lamination/hero.php';
require 'Lamination/services.php';
require 'Lamination/works.php';
require 'Binding/other_services.php';
require 'Binding/clients.php';


include 'layouts/footer.php';

?>



























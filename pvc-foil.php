<?php

$pageCss = "css/pvc-foil.css";
//$pageJs  = "js/script.js";

include 'layouts/header.php';

// Breadcrumb values

$currentPage = "Pvc Card & Foil Printing Services";
$parentPage  = "Services";

// Show breadcrumb
include 'layouts/breadcrumbs.php';
      
require 'PvcFoil/hero.php';
require 'PvcFoil/services.php';
require 'PvcFoil/works.php';
require 'Binding/other_services.php';
require 'Binding/clients.php';


include 'layouts/footer.php';

?>



























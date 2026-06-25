<?php

$pageCss = "css/binding.css";
//$pageJs  = "js/script.js";

include 'layouts/header.php';

// Breadcrumb values

$currentPage = "Binding Services";
$parentPage  = "Services";

// Show breadcrumb
include 'layouts/breadcrumbs.php';
      
require 'Binding/hero.php';
require 'Binding/services.php';
require 'Binding/works.php';
require 'Binding/other_services.php';
require 'Binding/clients.php';


include 'layouts/footer.php';

?>



























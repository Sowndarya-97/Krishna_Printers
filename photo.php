<?php

$pageCss = "css/photo.css";
//$pageJs  = "js/script.js";

include 'layouts/header.php';

// Breadcrumb values

$currentPage = "Photo Printing";
$parentPage  = "Services";

// Show breadcrumb
include 'layouts/breadcrumbs.php';
      
require 'Photo/hero.php';
require 'Photo/services.php';
require 'Photo/works.php';
require 'Binding/other_services.php';
require 'Binding/clients.php';


include 'layouts/footer.php';

?>
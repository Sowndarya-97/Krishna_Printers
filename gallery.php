<?php

$pageCss = "css/gallery.css";
//$pageJs  = "js/script.js";

include 'layouts/header.php';

// Breadcrumb values

$currentPage = "Gallery";
//$parentPage  = "Services";

// Show breadcrumb
include 'layouts/breadcrumbs.php';
      
require 'Gallery/hero.php';
require 'Gallery/shop.php';
require 'Gallery/works.php';



include 'layouts/footer.php';

?>



























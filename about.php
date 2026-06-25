<?php

$pageCss = "css/about.css";
//$pageJs  = "js/script.js";

include 'layouts/header.php';

// Breadcrumb values

$currentPage = "About Us";
//$parentPage  = "Services";

// Show breadcrumb
include 'layouts/breadcrumbs.php';
      
require 'About/hero.php';
require 'About/about.php';
require 'About/why_choose.php';
require 'About/customer.php';
require 'About/service.php';


include 'layouts/footer.php';

?>



























<?php

$pageCss = "css/acrylic-works.css";
//$pageJs = "js/script.js";

include 'layouts/header.php';

// Breadcrumb values

$currentPage = "Acrylic Works";
$parentPage  = "Services";

// Show breadcrumb
include 'layouts/breadcrumbs.php';

require 'AcrylicWorks/hero.php';
require 'AcrylicWorks/services.php';
require 'AcrylicWorks/works.php';
require 'Binding/other_services.php';
require 'Binding/clients.php';

include 'layouts/footer.php';

?>
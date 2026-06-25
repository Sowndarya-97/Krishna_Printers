<?php

$pageCss = "css/enquiry.css";
//$pageJs  = "js/script.js";

include 'layouts/header.php';

// Breadcrumb values

$currentPage = "Enquiry Now";
//$parentPage  = "Services";

// Show breadcrumb
include 'layouts/breadcrumbs.php';
      
require 'Enquiry/form.php';



include 'layouts/footer.php';

?>


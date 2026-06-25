<?php

$pageCss = "css/contact.css";
//$pageJs  = "js/script.js";

include 'layouts/header.php';

// Breadcrumb values

$currentPage = "Contact Us";
//$parentPage  = "Services";

// Show breadcrumb
include 'layouts/breadcrumbs.php';
      
require 'Contact/form.php';
require 'Contact/map.php';


include 'layouts/footer.php';

?>


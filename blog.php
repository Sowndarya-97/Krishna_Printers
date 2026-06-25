<?php

// =====================================
// GET BLOG PARAMETER
// =====================================
$blog = $_GET['blog'] ?? '';


// =====================================
// LOAD CSS & JS
// =====================================
if ($blog) {

    $pageCss = "css/blog{$blog}.css";
    $pageJs  = "js/blog{$blog}.js";

} else {

    $pageCss = "css/blog.css";
    $pageJs  = "js/blog.js";

}


// =====================================
// HEADER
// =====================================
include 'layouts/header.php';

// Breadcrumb values

$currentPage = "Blogs";
//$parentPage  = "Services";

// Show breadcrumb
include 'layouts/breadcrumbs.php';


// =====================================
// LOAD BLOG OR BLOG LIST
// =====================================
if ($blog) {

    $file = "Blog/blog{$blog}.php";

    if (file_exists($file)) {

        require $file;

    } else {

        echo '
        <section style="padding:80px 20px;text-align:center;">
            <h2>Blog Not Found</h2>
            <p>The requested blog does not exist.</p>
        </section>';

    }

} else {

    require 'Blog/blog-list.php';

}


// =====================================
// FOOTER
// =====================================
include 'layouts/footer.php';

?>
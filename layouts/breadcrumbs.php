<?php

$currentPage = $currentPage ?? "Page";

$parentPage = $parentPage ?? "";

?>

<div class="skx-breadcrumb-wrap">

    <div class="container">

        <div class="skx-breadcrumb">

            <a href="index.php">
                Home
            </a>

            <?php if(!empty($parentPage)) : ?>

                <span>/</span>

                <span>
                    <?php echo $parentPage; ?>
                </span>

            <?php endif; ?>

            <span>/</span>

            <span class="active">
                <?php echo $currentPage; ?>
            </span>

        </div>

    </div>

</div>

<footer class="skx-footer">

    <div class="container">

        <div class="footer-grid">

            <!-- ABOUT -->

            <div class="footer-column footer-about">

                <img src="assets/images/SKX LOGO.png"
                     alt="Sri Krishna Xerox"
                     class="footer-logo">

                <p>
                    Sri Krishna Xerox provides professional
                    printing, photocopy, lamination, binding,
                    design and digital solutions with quality
                    service, modern equipment and affordable pricing.
                </p>

                <div class="footer-social">

                    <a href="#"><i class="fab fa-facebook-f"></i></a>

                    <a href="#"><i class="fab fa-instagram"></i></a>

                    <a href="#"><i class="fab fa-whatsapp"></i></a>

                    <a href="#"><i class="fab fa-youtube"></i></a>

                </div>

            </div>


            <!-- SERVICES -->

            <div class="footer-column">

                <h3>Our Services</h3>

                <ul>

                    <li><a href="printing.php">Printing Services</a></li>
                    <li><a href="binding.php">Binding Services</a></li>
                    <li><a href="lamination.php">Lamination Services</a></li>
                    <li><a href="pvc-foil.php">PVC & Foil Printing</a></li>
                    <li><a href="acrylic-works.php">Acrylic Works</a></li>
                    <li><a href="flex.php">Flex Printing</a></li>
                    <li><a href="vinyl.php">Vinyl Printing</a></li>
                    <li><a href="photo.php">Photo Printing</a></li>
                    <li><a href="frame.php">Photo Frames</a></li>
                </ul>

            </div>


            <!-- QUICK LINKS -->

            <div class="footer-column">

                <h3>Quick Links</h3>

                <ul>

                    <li><a href="index.php">Home</a></li>

                    <li><a href="about.php">About Us</a></li>

                    <li><a href="services.php">Services</a></li>

                    <li><a href="blog.php">Blog</a></li>

                    <li><a href="gallery.php">Gallery</a></li>

                    <li><a href="contact.php">Contact Us</a></li>

                </ul>

            </div>


            <!-- CONTACT -->

            <div class="footer-column">

                <h3>Address</h3>

                <p>
                    Sri Krishna Xerox,<br>
                    37 D, Thudiyalur Road,<br>
                    Saravanampatti,<br>
                    Coimbatore - 641035
                </p>
                <h3>Call Us</h3>



                <p>
                    📞 +91 93458 58940<br>
                    📞 +91 93454 22266
                </p>

                <h3>Email Us</h3>

                <p>
                    ✉️ srikrishnacopiersolutions@gmail.com
                    ✉️ design.srikrishnacopiers@gmail.com
                </p>

            </div>

        </div>

    </div>


    <!-- COPYRIGHT -->

    <div class="footer-bottom">

    <div class="container">

        <div class="footer-bottom-links">

            <a href="terms-and-conditions.php">
                Terms & Conditions
            </a>

            <span>|</span>

            <a href="privacy-policy.php">
                Privacy 
            </a>

            <span>|</span>

            <a href="cookie-policy.php">
                Cookies
            </a>

        </div>

    </div>

</div>

</footer>






    <!-- Bootstrap -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>


    <?php
$baseUrl = "/SriKrishnaXerox/";
?>

<!-- PAGE JS -->
<?php if(isset($pageJs)) : ?>

    <?php if(is_array($pageJs)) : ?>

        <?php foreach($pageJs as $js) : ?>

            <script src="<?= $baseUrl ?>assets/<?= $js; ?>"></script>

        <?php endforeach; ?>

    <?php else : ?>

        <script src="<?= $baseUrl ?>assets/<?= $pageJs; ?>"></script>

    <?php endif; ?>

<?php endif; ?>
</body>
</html>


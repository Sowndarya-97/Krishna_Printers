<div class="contact-center-wrapper">

    <!-- LEFT PEEKING IMAGE -->
    <div class="left-peek-image">

        <img src="assets/images/enquiry.png"
            alt="Sri Krishna Xerox">

    </div>


    <!-- FORM -->
    <div class="contact-form-box">

        <h3>Send Message</h3>

        <form action="enquiry.php" method="POST">

            <div class="row">

                <div class="col-md-6">
                    <input type="text"
                        name="name"
                        placeholder="Your Name"
                        required>
                </div>

                <div class="col-md-6">
                    <input type="email"
                        name="email"
                        placeholder="Email Address"
                        required>
                </div>

                <div class="col-md-6">
                    <input type="text"
                        name="phone"
                        placeholder="Phone Number"
                        required>
                </div>

                <!-- SERVICES -->
                <div class="col-md-6">

                    <select name="service" required>

                        <option value="">
                            Select Service
                        </option>

                        <option value="Binding Services">
                            Binding Services
                        </option>

                        <option value="Printing Services">
                            Printing Services
                        </option>

                        <option value="Lamination Services">
                            Lamination Services
                        </option>

                        <option value="PVC Card & Foil Printing">
                            PVC Card & Foil Printing
                        </option>

                        <option value="Acrylic Works">
                            Acrylic Works
                        </option>

                        <option value="Flex & Signage Printing">
                            Flex & Signage Printing
                        </option>

                        <option value="Vinyl Printing">
                            Vinyl Printing
                        </option>

                        <option value="Photo Printing">
                            Photo Printing
                        </option>

                        <option value="Photo Frames">
                            Photo Frames
                        </option>

                    </select>

                </div>

                <div class="col-md-6">

                    <input type="text"
                        name="subject"
                        placeholder="Subject">

                </div>

                <div class="col-12">

                    <textarea name="message"
                        rows="5"
                        placeholder="Message"
                        required></textarea>

                </div>

            </div>

            <button type="submit"
                class="contact-btn">

                Send Message

            </button>

        </form>

    </div>

</div>

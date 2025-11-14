{{-- <form id="contactForm" method="POST" class="contact-form contact-cnt">
                                @csrf
                                <div class="contact-form-title mb-30">
                                    <h2 class="heading-1">Send us a message</h2>
                                </div>

                                <div class="row">
                                    <!-- Left Column -->
                                    <div class="col-xl-6">
                                        <div class="form-group mb-3">
                                            <input type="text" class="form-control input-style-2" id="name"
                                                name="name" placeholder="Your Full Name*" required>
                                            <small class="text-danger" id="nameError"></small>
                                        </div>

                                        <div class="form-group mb-3">
                                            <input type="email" class="form-control input-style-2" id="email"
                                                name="email" placeholder="Your Email Address*" required>
                                            <small class="text-danger" id="emailError"></small>
                                        </div>
                                    </div>

                                    <!-- Right Column -->
                                    <div class="col-xl-6">
                                        <div class="form-group mb-3">
                                            <select name="service" id="service" class="form-control input-style-2"
                                                required>
                                                <option value="">Select a Service*</option>
                                                <option value="Web Design">Web Design</option>
                                                <option value="Web Development">Web Development</option>
                                                <option value="Digital Marketing">Digital Marketing</option>
                                                <option value="SEO Optimization">SEO Optimization</option>
                                                <option value="Graphic Design">Graphic Design</option>
                                                <option value="App Development">App Development</option>
                                            </select>
                                            <small class="text-danger" id="serviceError"></small>
                                        </div>

                                        <div class="form-group mb-3">
                                            <input type="text" class="form-control input-style-2" id="phone"
                                                name="phone" placeholder="Phone Number" required>
                                            <small class="text-danger" id="phoneError"></small>
                                        </div>
                                    </div>
                                </div>
                                <div class="sub-btn d-flex align-items-center justify-content-end mt-3">
                                    <div class="contact-sub-btn">
                                        <button type="submit" id="submitBtn" class="btn-submit">
                                            <span class="btn-text">Send Message <i class="fas fa-chevron-right"></i></span>
                                            <span class="btn-loader d-none">
                                                <i class="fas fa-spinner fa-spin"></i> Sending...
                                            </span>
                                        </button>
                                    </div>
                                </div>

                                <div id="successMessage" class="text-success mt-3" style="display:none;">
                                    ✅ Thank you! Your message has been sent successfully.
                                </div>
                            </form> --}}


<form id="contactForm" method="POST" class="contact-form contact-cnt">
    @csrf
    <div class="contact-form-title mb-30">
        <h2 class="heading-1">Send us a message</h2>
    </div>

    <div class="row">
        <div class="col-xl-6">
            <div class="form-group mb-3">
                <input type="text" class="form-control input-style-2" id="name" name="name"
                    placeholder="Your Full Name*" required>
                <small class="text-danger" id="nameError"></small>
            </div>

            <div class="form-group mb-3">
                <input type="email" class="form-control input-style-2" id="email" name="email"
                    placeholder="Your Email Address*" required>
                <small class="text-danger" id="emailError"></small>
            </div>

            <!-- OTP Field (hidden initially) -->
            <div class="form-group mb-3 d-none" id="otpSection">
                <input type="text" class="form-control input-style-2" id="otp" placeholder="Enter OTP">
                <small class="text-danger" id="otpError"></small>
                <small class="text-success" id="otpSuccess"></small>
            </div>
        </div>

        <div class="col-xl-6">
            <div class="form-group mb-3">
                <select name="service" id="service" class="form-control input-style-2" required>
                    <option value="">Select a Service*</option>
                    <option value="Web Design">Web Design</option>
                    <option value="Web Development">Web Development</option>
                    <option value="Digital Marketing">Digital Marketing</option>
                    <option value="SEO Optimization">SEO Optimization</option>
                    <option value="Graphic Design">Graphic Design</option>
                    <option value="App Development">App Development</option>
                </select>
                <small class="text-danger" id="serviceError"></small>
            </div>

            <div class="form-group mb-3">
                <input type="text" class="form-control input-style-2" id="phone" name="phone"
                    placeholder="Phone Number" required>
                <small class="text-danger" id="phoneError"></small>
            </div>
        </div>
    </div>

    <div class="sub-btn d-flex align-items-center justify-content-end mt-3">
        <div class="contact-sub-btn">
            <button type="submit" id="submitBtn" class="btn-submit" disabled>
                <span class="btn-text">Send Message <i class="fas fa-chevron-right"></i></span>
                <span class="btn-loader d-none"><i class="fas fa-spinner fa-spin"></i> Sending...</span>
            </button>
        </div>
    </div>

    <div id="successMessage" class="text-success mt-3" style="display:none;">
        ✅ Thank you! Your message has been sent successfully.
    </div>
</form>



<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<script>
    $(document).ready(function() {
        let emailVerified = false;

        // When user leaves email field
        $('#email').on('blur', function() {
            const email = $(this).val();
            if (email && !emailVerified) {
                $.ajax({
                    url: "{{ route('contact.sendOtp') }}",
                    type: "POST",
                    data: {
                        _token: "{{ csrf_token() }}",
                        email: email
                    },
                    success: function(res) {
                        if (res.success) {
                            $('#otpSection').removeClass('d-none');
                            $('#otpSuccess').text("OTP sent to your email.");
                        }
                    },
                    error: function() {
                        $('#emailError').text("Error sending OTP. Try again.");
                    }
                });
            }
        });

        // Verify OTP
        $('#otp').on('blur', function() {
            const otp = $(this).val();
            const email = $('#email').val();

            if (otp.length === 6) {
                $.ajax({
                    url: "{{ route('contact.verifyOtp') }}",
                    type: "POST",
                    data: {
                        _token: "{{ csrf_token() }}",
                        email: email,
                        otp: otp
                    },
                    success: function(res) {
                        if (res.success) {
                            emailVerified = true;
                            $('#otpError').text('');
                            $('#otpSuccess').text("✅ Email verified successfully.");
                            checkAllFields();
                        } else {
                            $('#otpError').text(res.message);
                        }
                    }
                });
            }
        });

        // Check all fields before enabling submit
        $('input, select').on('input change', function() {
            checkAllFields();
        });

        function checkAllFields() {
            const allFilled =
                $('#name').val() &&
                $('#email').val() &&
                $('#phone').val() &&
                $('#service').val();

            if (allFilled && emailVerified) {
                $('#submitBtn').prop('disabled', false);
            } else {
                $('#submitBtn').prop('disabled', true);
            }
        }

        // Submit form
        $('#contactForm').on('submit', function(e) {
            e.preventDefault();

            const $btn = $('#submitBtn');
            $btn.prop('disabled', true);
            $btn.find('.btn-text').addClass('d-none');
            $btn.find('.btn-loader').removeClass('d-none');

            $.ajax({
                url: "{{ route('contact.submit') }}",
                type: "POST",
                data: $(this).serialize(),
                success: function(response) {
                    if (response.success) {
                        $('#contactForm')[0].reset();
                        $('#successMessage').fadeIn();
                        setTimeout(() => $('#successMessage').fadeOut(), 5000);
                    }
                },
                complete: function() {
                    $btn.prop('disabled', false);
                    $btn.find('.btn-text').removeClass('d-none');
                    $btn.find('.btn-loader').addClass('d-none');
                }
            });
        });
    });
</script>


{{-- <script>
    $(document).ready(function() {
        $('#contactForm').on('submit', function(e) {
            e.preventDefault();

            // Clear old errors
            $('small.text-danger').text('');
            $('#successMessage').hide();

            // Disable button and show loader
            const $btn = $('#submitBtn');
            $btn.prop('disabled', true);
            $btn.find('.btn-text').addClass('d-none');
            $btn.find('.btn-loader').removeClass('d-none');

            $.ajax({
                url: "{{ route('contact.submit') }}",
                type: "POST",
                data: $(this).serialize(),
                success: function(response) {
                    if (response.success) {
                        $('#contactForm')[0].reset();
                        $('#successMessage').fadeIn();

                        setTimeout(() => {
                            $('#successMessage').fadeOut();
                        }, 5000);
                    }
                },
                error: function(xhr) {
                    if (xhr.status === 422) {
                        let errors = xhr.responseJSON.errors;
                        if (errors.name) $('#nameError').text(errors.name[0]);
                        if (errors.email) $('#emailError').text(errors.email[0]);
                        if (errors.phone) $('#phoneError').text(errors.phone[0]);
                        if (errors.service) $('#serviceError').text(errors.service[0]);
                    }
                },
                complete: function() {
                    // Enable button and hide loader
                    $btn.prop('disabled', false);
                    $btn.find('.btn-text').removeClass('d-none');
                    $btn.find('.btn-loader').addClass('d-none');
                }
            });
        });
    });
</script> --}}

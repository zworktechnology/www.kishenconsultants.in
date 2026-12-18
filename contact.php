<?php include('header.php') ?>
<style>
    /* Contact cards (Call / Email / Reach Us): stretch each white card to
       the full height of its column so all three in a row are equal. */
    .contact .info .row > [class*="col-"] {
        display: flex;
        flex-direction: column;
    }

    .contact .info .item {
        flex: 1 1 auto;
    }

    /* Map + form row. Kept on this page (not in css/style.css) so a browser
       holding an old cached style.css still gets this layout. */
    .contact .map-box {
        padding: 0;
        min-height: 560px;
    }

    .contact .map-box .map {
        height: 100%;
    }

    .contact .map-box .map iframe {
        display: block;
        width: 100%;
        height: 100%;
        min-height: 560px;
        border: 0;
    }

    .contact .form {
        display: flex;
        align-items: center;
        padding: 90px 6%;
        background: #f8f4f3;
    }

    .contact .form .form-wrap {
        width: 100%;
        max-width: 620px;
    }

    .contact .form .form-title {
        font-size: 34px;
        font-weight: 600;
        line-height: 1.3;
        margin-bottom: 10px;
    }

    .contact .form .form-text {
        color: #777;
        margin-bottom: 35px;
    }

    .contact .form .form-group {
        margin-bottom: 20px;
    }

    .contact .form input,
    .contact .form textarea {
        width: 100%;
        padding: 15px 18px;
        background: #fff;
        border: 1px solid #ebe4dc;
        transition: border-color 0.3s, box-shadow 0.3s;
    }

    .contact .form input:focus,
    .contact .form textarea:focus {
        outline: none;
        border-color: #b19777;
        box-shadow: 0 0 0 3px rgba(177, 151, 119, 0.15);
    }

    .contact .form textarea {
        height: 160px;
        resize: vertical;
    }

    .contact .form .btn-curve {
        margin-top: 5px;
    }

    @media screen and (max-width: 991px) {
        .contact .map-box {
            height: 400px;
            min-height: 0;
        }

        .contact .map-box .map iframe {
            min-height: 0;
        }

        .contact .form {
            padding: 70px 30px;
        }

        .contact .form .form-title {
            font-size: 28px;
        }
    }
</style>

<!-- ==================== Start Header ==================== -->

<header class="pages-header bg-img valign parallaxie" data-background="img/bg/bg4.jpg" data-overlay-dark="5">
    <div class="container">
        <div class="row">
            <div class="col-lg-12">
                <div class="cont text-center">
                    <h1>Contact Us</h1>
                    <div class="path">
                        <a href="index.php">Home</a><span>/</span><a href="#0" class="active">Contact Us</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</header>

<!-- ==================== End Header ==================== -->



<!-- ==================== Start about ==================== -->

<section class="contact">
    <div class="info bg-gray pt-80 pb-80">
        <div class="container">
            <div class="row">
                <div class="col-lg-4">
                    <div class="item">
                        <span class="icon pe-7s-phone"></span>
                        <div class="cont">
                            <h6 class="custom-font">Call Us</h6>
                             <p><a href="tel:+919843880757" style="margin-top: 10px;">+91 9843880757</a></p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4">
                    <div class="item">
                        <span class="icon pe-7s-mail-open"></span>
                        <div class="cont">
                            <h6 class="custom-font">Email Us</h6>
                            <p><a href="mailto:k.kishenpatrick@gmail.com" style="margin-top: 10px;">kkishenpatrick@gmail.com</a></p>
                            <p><a href="mailto:info@kishenconsultants.in" style="margin-top: 10px;">info@kishenconsultants.in</a></p>

                        </div>
                    </div>
                </div>
                <div class="col-lg-4">
                    <div class="item">
                        <span class="icon pe-7s-map"></span>
                        <div class="cont">
                            <h6 class="custom-font">Reach Us</h6>
                            <p>D-356, UkkiraKaaliAmman Kovil Street, Hidayath Nagar, Anna Nagar, Tennur, Tiruchirappalli, Tamil Nadu</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="container-fluid">
        <div class="row">
            <div class="col-lg-6 map-box">
                <div class="map" id="ieatmaps">
                    <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3918.952893212039!2d78.68876999999999!3d10.814917!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3baaf5fbfffd5caf%3A0x92fe36dd5407ac3!2sKishen%20Structural%20Consultants!5e0!3m2!1sen!2sin!4v1706678845587!5m2!1sen!2sin" width="100%" height="100%" title="Kishen Structural Consultants location" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
                </div>
            </div>
            <div class="col-lg-6 form">
                <div class="form-wrap">
                    <h6 class="sub-title">Get In Touch</h6>
                    <h3 class="form-title">Let's talk about your project</h3>
                    <p class="form-text">Share a few details and our team will get back to you shortly.</p>

                    <form id="contactForm" action="whatsapp.php" class="contact-page-form" method="POST" autocomplete="off">
                        <div class="controls">
                            <div class="form-group">
                                <input id="form_name" type="text" name="name" placeholder="Name *" maxlength="100" required="required">
                            </div>

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <input id="form_email" type="email" name="email" placeholder="Email *" required="required">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <input id="form_mobile" type="tel" name="mobile" placeholder="Mobile Number *" required="required">
                                    </div>
                                </div>
                            </div>

                            <div class="form-group">
                                <textarea id="form_message" name="message" placeholder="Message *" rows="4" maxlength="1000" required="required"></textarea>
                            </div>
                            <button type="submit" class="btn-curve btn-color"><span>Send Message</span></button>
                            <div id="contactFormStatus" class="alert mt-20" role="status" aria-live="polite" hidden></div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ==================== End about ==================== -->

<script>
    // Send the contact form to whatsapp.php in the background and show its JSON reply.
    // Without fetch support the form falls back to a normal post, which whatsapp.php also handles.
    (function () {
        var form = document.getElementById('contactForm');

        if (!form || !window.fetch || !window.FormData) {
            return;
        }

        var status = document.getElementById('contactFormStatus');
        var button = form.querySelector('button[type="submit"]');
        var buttonLabel = button.querySelector('span');
        var defaultLabel = buttonLabel.textContent;

        function showStatus(type, text) {
            status.className = 'alert alert-' + type + ' mt-20';
            status.textContent = text;
            status.hidden = false;
        }

        function setBusy(busy) {
            button.disabled = busy;
            buttonLabel.textContent = busy ? 'Sending...' : defaultLabel;
        }

        form.addEventListener('submit', function (event) {
            event.preventDefault();
            status.hidden = true;
            setBusy(true);

            fetch(form.action, {
                method: 'POST',
                body: new FormData(form),
                credentials: 'same-origin',
                headers: {
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest'
                }
            })
                .then(function (response) {
                    return response.json().catch(function () {
                        throw new Error('Unexpected server response (HTTP ' + response.status + '). Please try again.');
                    });
                })
                .then(function (data) {
                    if (!data.success) {
                        throw new Error(data.message || 'Unable to send your message. Please try again.');
                    }

                    showStatus('success', data.message);
                    form.reset();

                    var next = data.whatsapp_url || data.redirect;

                    if (next) {
                        setTimeout(function () {
                            window.location.href = next;
                        }, data.whatsapp_url ? 1500 : 800);
                    } else {
                        setBusy(false);
                    }
                })
                .catch(function (error) {
                    var text = error instanceof TypeError
                        ? 'Network error. Please check your connection and try again.'
                        : error.message;

                    showStatus('danger', text);
                    setBusy(false);
                });
        });
    })();
</script>


<?php include('footer.php') ?>
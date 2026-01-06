<?php
// Ensure plans_config.php is included

require_once __DIR__ . '/../plans_config.php';
?>

    <section class="pp-pricing-section section-padding fix section-bg-2">
        <div class="top-shape">
            <img src="assets/img/home-1/feature/bg-shape.png" alt="img">
        </div>
        <div class="container">
            <div class="pp-section-title text-center">
                <span class="pp-sub-title wow fadeInUp">
                    PRICING
                    <span class="pp-style-2"></span>
                </span>
                <h2 class="text-white wow fadeInUp" data-wow-delay=".3s">
                    Pricing That Fits Your Needs
                </h2>
            </div>
            <div class="pricing-two__tab">
                <nav>
                    <div class="nav nav-tabs" id="nav-tab" role="tablist">
                        <button class="nav-link active custom-tab-link" id="pt-1-tab" type="button" role="tab">Monthly</button>
                        <button class="nav-link custom-tab-link" id="pt-2-tab" type="button" role="tab">Yearly</button>
                    </div>
                </nav>
            </div>
            <script>
                document.addEventListener('DOMContentLoaded', function() {
                    console.log('Pricing script loaded');
                    
                    var monthlyBtn = document.getElementById('pt-1-tab');
                    var yearlyBtn = document.getElementById('pt-2-tab');
                    var monthlyContent = document.getElementById('pt-1');
                    var yearlyContent = document.getElementById('pt-2');

                    function activateMonthly(e) {
                        if(e) { e.preventDefault(); e.stopImmediatePropagation(); }
                        console.log('Switching to Monthly');
                        
                        monthlyBtn.classList.add('active');
                        yearlyBtn.classList.remove('active');
                        monthlyContent.classList.add('show', 'active');
                        yearlyContent.classList.remove('show', 'active');
                    }

                    function activateYearly(e) {
                        if(e) { e.preventDefault(); e.stopImmediatePropagation(); }
                        console.log('Switching to Yearly');

                        yearlyBtn.classList.add('active');
                        monthlyBtn.classList.remove('active');
                        yearlyContent.classList.add('show', 'active');
                        monthlyContent.classList.remove('show', 'active');
                        
                        // Popup Logic
                        if (!sessionStorage.getItem('discountShown') && typeof $ !== 'undefined' && $.magnificPopup) {
                            $.magnificPopup.open({
                                items: { src: '#discountPopup', type: 'inline' },
                                closeBtnInside: true
                            });
                            sessionStorage.setItem('discountShown', 'true');
                        }
                    }

                    if(monthlyBtn) monthlyBtn.addEventListener('click', activateMonthly);
                    if(yearlyBtn) yearlyBtn.addEventListener('click', activateYearly);
                });
            </script>
            <div class="pricing__tab-content">
                <div class="tab-content" id="nav-tabContent">
                    <div class="tab-pane fade show active" id="pt-1" role="tabpanel" aria-labelledby="pt-1-tab">
                        <div class="row">
                            <?php foreach ($plans['monthly'] as $plan): ?>
                            <div class="col-xl-4 col-lg-6 col-md-6">
                                <div class="pp-pricing-main-item">
                                    <div class="pp-pricing-card-item">
                                        <div class="pp-pricing-header">
                                            <h5><?php echo $plan['name']; ?></h5>
                                            <h2><?php echo $plan['label']; ?><span>/ <?php echo $plan['period']; ?></span></h2>
                                        </div>
                                        <ul class="pp-pricing-list">
                                            <?php foreach ($plan['features'] as $feature): ?>
                                            <li class="<?php echo isset($feature['class']) ? $feature['class'] : ''; ?>">
                                                <img src="<?php echo $feature['icon']; ?>" alt="img"> <?php echo $feature['text']; ?>
                                            </li>
                                            <?php endforeach; ?>
                                        </ul>
                                    </div>
                                    <div class="pricing-button">
                                        <form method="POST" action="pricing.php">
                                            <input type="hidden" name="plan" value="<?php echo $plan['cart_name']; ?>">
                                            <input type="hidden" name="price" value="<?php echo $plan['price']; ?>">
                                            <button type="submit" name="add_to_cart" class="pp-theme-btn border-0 w-100">Get Your Plan</button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                    <div class="tab-pane fade" id="pt-2" role="tabpanel" aria-labelledby="pt-2-tab">
                        <div class="row">
                            <?php foreach ($plans['yearly'] as $plan): ?>
                            <div class="col-xl-4 col-lg-6 col-md-6">
                                <div class="pp-pricing-main-item">
                                    <div class="pp-pricing-card-item">
                                        <div class="pp-pricing-header">
                                            <h5><?php echo $plan['name']; ?></h5>
                                            <h2><?php echo $plan['label']; ?><span>/ <?php echo $plan['period']; ?></span></h2>
                                        </div>
                                        <ul class="pp-pricing-list">
                                            <?php foreach ($plan['features'] as $feature): ?>
                                            <li class="<?php echo isset($feature['class']) ? $feature['class'] : ''; ?>">
                                                <img src="<?php echo $feature['icon']; ?>" alt="img"> <?php echo $feature['text']; ?>
                                            </li>
                                            <?php endforeach; ?>
                                        </ul>
                                    </div>
                                    <div class="pricing-button">
                                        <form method="POST" action="pricing.php">
                                            <input type="hidden" name="plan" value="<?php echo $plan['cart_name']; ?>">
                                            <input type="hidden" name="price" value="<?php echo $plan['price']; ?>">
                                            <button type="submit" name="add_to_cart" class="pp-theme-btn border-0 w-100">Get Your Plan</button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Discount Popup -->
    <div id="discountPopup" class="popup-modal mfp-hide" style="background: white; padding: 40px; max-width: 500px; margin: 0 auto; text-align: center; border-radius: 10px; position: relative;">
        <h3 style="color: #CD178E; margin-bottom: 15px;">Special Offer!</h3>
        <p style="font-size: 18px; margin-bottom: 20px;">Get an extra <strong>10% OFF</strong> on all Yearly Plans!</p>
        <div class="discount-code" style="background: #f4f4f4; padding: 10px; font-weight: bold; font-size: 20px; margin-bottom: 20px; border: 2px dashed #CD178E;">
            CODE: YEARLY10
        </div>
        <button class="pp-theme-btn border-0 close-popup">Got it!</button>
    </div>
   

    <!--<< All JS Plugins >>-->
    <script src="assets/js/jquery-3.7.1.min.js"></script>
    <!--<< Viewport Js >>-->
    <script src="assets/js/viewport.jquery.js"></script>
    <!--<< Bootstrap Js >>-->
    <script src="assets/js/bootstrap.bundle.min.js"></script>
    <!--<< Nice Select Js >>-->
    <script src="assets/js/jquery.nice-select.min.js"></script>
    <!--<< Waypoints Js >>-->
    <script src="assets/js/jquery.waypoints.js"></script>
    <!--<< Counterup Js >>-->
    <script src="assets/js/jquery.counterup.min.js"></script>
    <!--<< Swiper Slider Js >>-->
    <script src="assets/js/swiper-bundle.min.js"></script>
    <!--<< MeanMenu Js >>-->
    <script src="assets/js/jquery.meanmenu.min.js"></script>
    <!--<< Magnific Popup Js >>-->
    <script src="assets/js/jquery.magnific-popup.min.js"></script>
    <!--<< Wow Animation Js >>-->
    <script src="assets/js/wow.min.js"></script>
    <!--<< Main.js >>-->
    <script src="assets/js/main.js"></script>

    <script>
        $(document).ready(function() {
            // Explicit Bootstrap Tab Initialization - REMOVED (Using Inline JS in pricing_section.php)
            // var triggerTabList = [].slice.call(document.querySelectorAll('#nav-tab button'))
            // triggerTabList.forEach(function (triggerEl) {
            //     var tabTrigger = new bootstrap.Tab(triggerEl)
            //     triggerEl.addEventListener('click', function (event) {
            //         event.preventDefault()
            //         tabTrigger.show()
            //     })
            // })

            // Trigger popup when Yearly tab is clicked
            $('#pt-2-tab').on('click', function() {
                // Check if popup has already been shown in this session
                if (!sessionStorage.getItem('discountShown')) {
                    $.magnificPopup.open({
                        items: {
                            src: '#discountPopup',
                            type: 'inline'
                        },
                        closeBtnInside: true
                    });
                    sessionStorage.setItem('discountShown', 'true');
                }
            });

            // Close popup button
            $('.close-popup').on('click', function() {
                $.magnificPopup.close();
            });
        });
    </script>
</body>
</html>

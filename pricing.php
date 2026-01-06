<?php
session_start(); // Start session to access the cart data
require_once 'plans_config.php';

// When the form is submitted, add the selected plan to the session cart
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['add_to_cart'])) {
    $plan = $_POST['plan'];
    $price = $_POST['price'];

    // Add selected plan to the session cart
    $_SESSION['cart'][] = ['plan' => $plan, 'price' => $price];

    // Redirect to the cart page after adding the item to the cart
    header("Location: cart.php");
    exit();
}
?>
<?php include 'components/header.php'; ?>

  <div class="pp-breadcrumb-wrapper fix bg-cover  mt-5" style="background-image: url(assets/img/inner-page/breadcrumb2.png);">
        <div class="container">
            <div class="pp-page-heading">
                <div class="pp-breadcrumb-sub-title">
                    <h1 class="wow fadeInUp" data-wow-delay=".3s"> Our Pricing</h1>
                </div>
                <!-- ... breadcrumb items ... -->
            </div>
        </div>
    </div>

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

<?php include 'components/footer.php'; ?>

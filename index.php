<?php include "header.php"; ?>
        <!-- ***** Welcome Area Start ***** -->
        <section id="home" class="section welcome-area bg-overlay overflow-hidden d-flex align-items-center">
            <div class="container">
                <div class="row align-items-center">
                    <!-- Welcome Intro Start -->
                    <div class="col-12 col-md-7">
                    <?php
    $rr=mysqli_query($con,"SELECT * FROM static");
$r = mysqli_fetch_row($rr);
$stitle = $r[1];
$stext=$r[2];
?>

                        <div class="welcome-intro">
                            <h1 class="text-white"><?php print $stitle?></h1>
                            <p class="text-white my-4"><?php print $stext?></p>
                            <!-- Buttons -->
                            <div class="button-group">
                                <a href="#contact" class="btn btn-bordered-white" data-scroll>Iniciar un proyecto</a>
                                <a href="#contact" class="btn btn-bordered-white d-none d-sm-inline-block" data-scroll>Contacta con nosotros</a>
                            </div>
                        </div>
                    </div>
                    <div class="col-12 col-md-5">
                        <!-- Welcome Thumb -->
                        <div class="welcome-thumb-wrapper mt-5 mt-md-0">
                            <span class="welcome-thumb-1">
                                <img class="welcome-animation d-block ml-auto" src="assets/img/welcome/hero.png" alt="">
                            </span>

                        </div>
                    </div>
                </div>
            </div>
            <!-- Shape Bottom -->
            <div class="shape shape-bottom">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1000 100" preserveAspectRatio="none" fill="#FFFFFF">
                    <path class="shape-fill" d="M421.9,6.5c22.6-2.5,51.5,0.4,75.5,5.3c23.6,4.9,70.9,23.5,100.5,35.7c75.8,32.2,133.7,44.5,192.6,49.7
        c23.6,2.1,48.7,3.5,103.4-2.5c54.7-6,106.2-25.6,106.2-25.6V0H0v30.3c0,0,72,32.6,158.4,30.5c39.2-0.7,92.8-6.7,134-22.4
        c21.2-8.1,52.2-18.2,79.7-24.2C399.3,7.9,411.6,7.5,421.9,6.5z"></path>
                </svg>
            </div>
        </section>
        <!-- ***** Welcome Area End ***** -->

        <!-- ***** Promo Area Start ***** -->
        <section class="section promo-area ptb_100">
            <div class="container">
                <div class="row">


                <?php
                $q = "SELECT * FROM why_us ORDER BY id DESC LIMIT 3";
                $r123 = mysqli_query($con, $q);
                $colors = ['#4e73df', '#1cc88a', '#36b9cc']; // Colores para cada tarjeta
                $icons = ['fa-chart-line', 'fa-lightbulb', 'fa-handshake'];
                $i = 0;

                while ($ro = mysqli_fetch_array($r123)) {
                    $title = htmlspecialchars($ro['title']);
                    $detail = htmlspecialchars($ro['detail']);
                    $color = $colors[$i % count($colors)];
                    $icon = $icons[$i % count($icons)];
                    $i++;
                ?>
                    <div class='col-12 col-md-6 col-lg-4 mb-4'>
                        <div class='feature-card p-4 h-100 position-relative overflow-hidden'
                             style='border-radius: 10px;
                                    box-shadow: 0 5px 20px rgba(0,0,0,0.08);
                                    transition: all 0.5s cubic-bezier(0.175, 0.885, 0.32, 1.275);
                                    border-left: 4px solid <?= $color ?>;
                                    background: #fff;
                                    transform: translateY(0);'
                             onmouseover="this.style.transform='translateY(-10px)'; this.style.boxShadow='0 15px 35px rgba(0,0,0,0.12), 0 5px 15px rgba(0,0,0,0.08)';"
                             onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 5px 20px rgba(0,0,0,0.08)';">
                            
                            <div class='feature-icon-hover' 
                                 style='position: absolute;
                                        top: 0;
                                        left: 0;
                                        right: 0;
                                        bottom: 0;
                                        background: linear-gradient(135deg, <?= $color ?>10 0%, <?= $color ?>05 100%);
                                        opacity: 0;
                                        transition: opacity 0.3s ease;
                                        z-index: 0;'></div>
                            
                            <div class='feature-icon mb-3 position-relative z-1' 
                                 style='width: 70px;
                                        height: 70px;
                                        background: <?= $color ?>15;
                                        border-radius: 20px;
                                        display: flex;
                                        align-items: center;
                                        justify-content: center;
                                        margin: 0 auto 25px;
                                        transition: all 0.4s ease;'>
                                <i class='fas <?= $icon ?>' 
                                   style='font-size: 28px; 
                                          color: <?= $color ?>;
                                          transition: all 0.4s ease;'></i>
                            </div>
                            
                            <div class='position-relative z-1'>
                                <h3 style='color: #2c3e50; 
                                          margin-bottom: 15px; 
                                          font-weight: 700;
                                          font-size: 1.4rem;
                                          transition: all 0.3s ease;'><?= $title ?></h3>
                                <p style='color: #6c757d; 
                                         line-height: 1.7;
                                         margin-bottom: 0;
                                         transition: all 0.3s ease;'><?= $detail ?></p>
                            </div>
                            
                            <style>
                                .feature-card:hover .feature-icon {
                                    transform: scale(1.1) rotate(5deg);
                                    background: <?= $color ?> !important;
                                }
                                .feature-card:hover .feature-icon i {
                                    color: #fff !important;
                                    transform: scale(1.1);
                                }
                                .feature-card:hover .feature-icon-hover {
                                    opacity: 1;
                                }
                                .feature-card:hover h3 {
                                    color: <?= $color ?> !important;
                                }
                                .feature-card:hover p {
                                    transform: translateY(5px);
                                }
                            </style>
                        </div>
                    </div>
                <?php } ?>


                </div>
            </div>
        </section>
        <!-- ***** Promo Area End ***** -->

        <!-- ***** Content Area Start ***** -->

        <!-- ***** Content Area End ***** -->

        <!-- ***** Content Area Start ***** -->

        <!-- ***** Content Area End ***** -->

        <!-- ***** Service Area End ***** -->
        <section id="service" class="section service-area bg-grey ptb_150">
            <!-- Shape Top -->
            <div class="shape shape-top">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1000 100" preserveAspectRatio="none" fill="#FFFFFF">
                    <path class="shape-fill" d="M421.9,6.5c22.6-2.5,51.5,0.4,75.5,5.3c23.6,4.9,70.9,23.5,100.5,35.7c75.8,32.2,133.7,44.5,192.6,49.7
                c23.6,2.1,48.7,3.5,103.4-2.5c54.7-6,106.2-25.6,106.2-25.6V0H0v30.3c0,0,72,32.6,158.4,30.5c39.2-0.7,92.8-6.7,134-22.4
                c21.2-8.1,52.2-18.2,79.7-24.2C399.3,7.9,411.6,7.5,421.9,6.5z"></path>
                </svg>
            </div>
            <div class="container">
                <div class="row justify-content-center">
                    <div class="col-12 col-md-10 col-lg-7">
                        <!-- Section Heading -->
                        <div class="section-heading text-center">
                            <h2><?php print $service_title?></h2>
                            <p class="d-none d-sm-block mt-4"><?php print $service_text?></p>
                        </div>
                    </div>
                </div>
                <div class="row">

                <?php
                $qs = "SELECT * FROM service ORDER BY id DESC LIMIT 6";
                $r1 = mysqli_query($con, $qs);
                $colors = ['#4e73df', '#1cc88a', '#36b9cc', '#f6c23e', '#e74a3b', '#6f42c1'];
                $icons = ['fa-paint-brush', 'fa-code', 'fa-mobile-alt', 'fa-search', 'fa-chart-line', 'fa-shopping-cart'];
                $i = 0;

                while($rod = mysqli_fetch_array($r1)) {
                    $id = $rod['id'];
                    $serviceg = htmlspecialchars($rod['service_title']);
                    $service_desc = htmlspecialchars($rod['service_desc']);
                    $color = $colors[$i % count($colors)];
                    $icon = $icons[$i % count($icons)];
                    $i++;
                ?>
                <div class='col-12 col-md-6 col-lg-4 mb-4'>
                    <div class='service-card h-100 p-4 position-relative overflow-hidden' 
                         style='border-radius: 10px;
                                background: #fff;
                                box-shadow: 0 5px 30px rgba(0,0,0,0.05);
                                transition: all 0.5s cubic-bezier(0.175, 0.885, 0.32, 1.275);
                                border-left: 4px solid <?= $color ?>;'
                         onmouseover="this.style.transform='translateY(-10px)'; this.style.boxShadow='0 15px 35px rgba(0,0,0,0.12), 0 5px 15px rgba(0,0,0,0.08)';
                                    this.querySelector('.service-icon').style.transform='translateY(-5px) scale(1.1)';"
                         onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 5px 30px rgba(0,0,0,0.05)';
                                    this.querySelector('.service-icon').style.transform='translateY(0) scale(1)';">
                        
                        <div class='service-icon mb-4 text-center'
                             style='width: 70px;
                                    height: 70px;
                                    background: <?= $color ?>15;
                                    border-radius: 20px;
                                    display: flex;
                                    align-items: center;
                                    justify-content: center;
                                    margin: 0 auto 25px;
                                    transition: all 0.4s ease;'>
                            <i class='fas <?= $icon ?>' 
                               style='font-size: 30px; 
                                      color: <?= $color ?>; 
                                      transition: all 0.3s ease;'></i>
                        </div>
                        
                        <h3 class='text-center mb-3' style='color: #2c3e50; font-weight: 600;'><?= $serviceg ?></h3>
                        <p class='text-muted text-center mb-4' style='line-height: 1.6;'><?= $service_desc ?></p>
                        
                        <div class='text-center mt-auto pt-2'>
                            <a href='servicedetail.php?id=<?= $id ?>' 
                               class='btn btn-sm service-btn'
                               style='background: <?= $color ?>;
                                      color: white;
                                      border: none;
                                      padding: 8px 24px;
                                      border-radius: 50px;
                                      font-weight: 500;
                                      text-transform: uppercase;
                                      font-size: 12px;
                                      letter-spacing: 1px;
                                      transition: all 0.3s ease;
                                      text-decoration: none;
                                      box-shadow: 0 4px 15px <?= $color ?>40;'
                               onmouseover="this.style.transform='translateY(-2px)';
                                          this.style.boxShadow='0 7px 20px <?= $color ?>60';"
                               onmouseout="this.style.transform='translateY(0)';
                                          this.style.boxShadow='0 4px 15px <?= $color ?>40';">
                                Leer más
                            </a>
                        </div>
                    </div>
                </div>
                <?php } ?>
                   </div>
            </div>
            <!-- Shape Bottom -->
            <div class="shape shape-bottom">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1000 100" preserveAspectRatio="none" fill="#FFFFFF">
                    <path class="shape-fill" d="M421.9,6.5c22.6-2.5,51.5,0.4,75.5,5.3c23.6,4.9,70.9,23.5,100.5,35.7c75.8,32.2,133.7,44.5,192.6,49.7
        c23.6,2.1,48.7,3.5,103.4-2.5c54.7-6,106.2-25.6,106.2-25.6V0H0v30.3c0,0,72,32.6,158.4,30.5c39.2-0.7,92.8-6.7,134-22.4
        c21.2-8.1,52.2-18.2,79.7-24.2C399.3,7.9,411.6,7.5,421.9,6.5z"></path>
                </svg>
            </div>
        </section>
        <!-- ***** Service Area End ***** -->

        <!-- ***** Portfolio Area Start ***** -->
        <section id="portfolio" class="portfolio-area overflow-hidden ptb_100">
            <div class="container">
                <div class="row justify-content-center">
                    <div class="col-12 col-md-10 col-lg-7">
                        <!-- Section Heading -->
                        <div class="section-heading text-center">
                            <h2><?php print $port_title?></h2>
                            <p class="d-none d-sm-block mt-4"><?php print $port_text?></p>
                        </div>
                    </div>
                </div>
 <!-- Portfolio Items -->
                <div class="row items portfolio-items">

                <?php
				   $q="SELECT * FROM  portfolio ORDER BY id DESC LIMIT 6";


 $r123 = mysqli_query($con,$q);

while($ro = mysqli_fetch_array($r123))
{

	$id="$ro[id]";
	$port_title="$ro[port_title]";
    $port_desc="$ro[port_desc]";
    $ufile="$ro[ufile]";

print "
<div class='col-12 col-sm-6 col-lg-4 portfolio-item' data-groups='['marketing','development']'>
<!-- Single Case Studies -->
<div class='single-case-studies'>
    <!-- Case Studies Thumb -->
    <a href='portdetail.php?id=$id'>
        <img src='dashboard/uploads/portfolio/$ufile' alt=''>
    </a>
    <!-- Case Studies Overlay -->
    <a href='portdetail.php?id=$id' class='case-studies-overlay'>
        <!-- Overlay Text -->
        <span class='overlay-text text-center p-3'>
            <h3 class='text-white mb-3'>$port_title</h3>
            <p class='text-white'>$port_desc.</p>
        </span>
    </a>
</div>
</div>
";
}
?>

                </div>
                <div class="row justify-content-center">
                    <a href="portfolio" class="btn btn-bordered mt-4">Ver más</a>
                </div>
            </div>
        </section>
        <!-- ***** Portfolio Area End ***** -->

        <!-- ***** Price Plan Area Start ***** -->

        <!-- ***** Price Plan Area End ***** -->

        <!-- ***** Review Area Start ***** -->
        <section id="review" class="section review-area bg-overlay ptb_100">
            <div class="container">
                <div class="row justify-content-center">
                    <div class="col-12 col-md-10 col-lg-7">
                        <!-- Section Heading -->


                        <div class="section-heading text-center">
                            <h2 class="text-white"><?php print $test_title; ?></h2>
                            <p class="text-white d-none d-sm-block mt-4"><?php print $test_text;?></p>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <!-- Client Reviews -->
                    <div class="client-reviews owl-carousel">
                        <!-- Single Review -->



                        <?php
				   $q="SELECT * FROM  testimony ORDER BY id DESC LIMIT 6";


 $r123 = mysqli_query($con,$q);

while($ro = mysqli_fetch_array($r123))
{

	$name="$ro[name]";
	$position="$ro[position]";
    $message="$ro[message]";
    $ufile="$ro[ufile]";

print "

<div class='single-review p-5'>
<!-- Review Content -->
<div class='review-content'>
    <!-- Review Text -->
    <div class='review-text'>
        <p>$message</p>
    </div>
    <!-- Quotation Icon -->

</div>
<!-- Reviewer -->
<div class='reviewer media mt-3'>
    <!-- Reviewer Thumb -->
    <div class='reviewer-thumb'>
        <img class='avatar-lg radius-100' src='dashboard/uploads/testimony/$ufile' alt='img'>
    </div>
    <!-- Reviewer Media -->
    <div class='reviewer-meta media-body align-self-center ml-4'>
        <h5 class='reviewer-name color-primary mb-2'>$name</h5>
        <h6 class='text-secondary fw-6'>$position</h6>
    </div>
</div>
</div>


";
}
?>
                    </div>
                </div>
            </div>
        </section>
        <!-- ***** Review Area End ***** -->

        <!--====== Contact Area Start ======-->
        <section id="contact" class="contact-area ptb_100">
            <div class="container">
                <div class="row justify-content-between align-items-center">
                    <div class="col-12 col-lg-5">
                        <!-- Section Heading -->
                        <div class="section-heading text-center mb-3">
                            <h2><?php print $contact_title ?></h2>
                            <p class="d-none d-sm-block mt-4"><?php print $contact_text ?></p>
                        </div>
                        <!-- Contact Us -->
                        <div class="contact-us">
                            <ul>
                                <!-- Contact Info -->
                                <li class="contact-info contact-card" 
                                    style='background: #fff;
                                           border-radius: 15px;
                                           padding: 2.5rem;
                                           margin: 1rem;
                                           box-shadow: 0 10px 30px rgba(0,0,0,0.05);
                                           transition: all 0.5s cubic-bezier(0.175, 0.885, 0.32, 1.275);
                                           position: relative;
                                           overflow: hidden;
                                           border-left: 4px solid #4e73df;'
                                    onmouseover="this.style.transform='translateY(-8px)'; this.style.boxShadow='0 15px 40px rgba(78, 115, 223, 0.15)';
                                                this.querySelector('.contact-icon').style.transform='translateY(-5px) scale(1.1)';"
                                    onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 10px 30px rgba(0,0,0,0.05)';
                                                 this.querySelector('.contact-icon').style.transform='translateY(0) scale(1)';">
                                    <div class='contact-icon' 
                                         style='width: 80px;
                                                height: 80px;
                                                background: linear-gradient(135deg, #4e73df20 0%, #224abe20 100%);
                                                border-radius: 20px;
                                                display: flex;
                                                align-items: center;
                                                justify-content: center;
                                                margin: 0 auto 1.5rem;
                                                transition: all 0.5s ease;'>
                                        <i class="fas fa-mobile-alt" style='font-size: 2rem; color: #4e73df;'></i>
                                    </div>
                                    <a class="d-block my-2" href="tel:<?php print $phone1 ?>" 
                                       style='text-decoration: none; color: #2c3e50; font-size: 1.2rem;'>
                                        <div style='flex-grow: 1; display: flex; flex-direction: column; width: 100%; justify-content: center; font-size: 0.95rem; line-height: 1.4;'><?php print $phone1 ?></div>
                                    </a>
                                    <div class='contact-hover-bg' 
                                         style='position: absolute;
                                                top: 0;
                                                left: 0;
                                                right: 0;
                                                bottom: 0;
                                                background: linear-gradient(135deg, #4e73df05 0%, #224abe05 100%);
                                                opacity: 0;
                                                transition: opacity 0.3s ease;
                                                z-index: -1;'></div>
                                </li>
                                <!-- Contact Info -->
                                <li class="contact-info contact-card" 
                                    style='background: #fff;
                                           border-radius: 15px;
                                           padding: 2.5rem;
                                           margin: 1rem;
                                           box-shadow: 0 10px 30px rgba(0,0,0,0.05);
                                           transition: all 0.5s cubic-bezier(0.175, 0.885, 0.32, 1.275);
                                           position: relative;
                                           overflow: hidden;
                                           border-left: 4px solid #1cc88a;'
                                    onmouseover="this.style.transform='translateY(-8px)'; this.style.boxShadow='0 15px 40px rgba(28, 200, 138, 0.15)';
                                                this.querySelector('.contact-icon').style.transform='translateY(-5px) scale(1.1)';"
                                    onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 10px 30px rgba(0,0,0,0.05)';
                                                 this.querySelector('.contact-icon').style.transform='translateY(0) scale(1)';">
                                    <div class='contact-icon' 
                                         style='width: 80px;
                                                height: 80px;
                                                background: linear-gradient(135deg, #1cc88a20 0%, #13855c20 100%);
                                                border-radius: 20px;
                                                display: flex;
                                                align-items: center;
                                                justify-content: center;
                                                margin: 0 auto 1.5rem;
                                                transition: all 0.5s ease;'>
                                        <i class="fas fa-envelope" style='font-size: 2rem; color: #1cc88a;'></i>
                                    </div>
                                    <a class="d-none d-sm-block my-2" href="mailto:<?php print $email1 ?>" 
                                       style='text-decoration: none; color: #2c3e50; font-size: 1.2rem;'>
                                        <div style='flex-grow: 1; display: flex; flex-direction: column; width: 100%; justify-content: center; font-size: 0.95rem; line-height: 1.4;'><?php print $email1 ?></div>
                                    </a>
                                    <a class="d-block d-sm-none my-2" href="mailto:<?php print $email1 ?>" 
                                       style='text-decoration: none; color: #2c3e50; font-size: 1.2rem;'>
                                        <div style='flex-grow: 1; display: flex; flex-direction: column; width: 100%; justify-content: center; font-size: 0.95rem; line-height: 1.4;'><?php print $email1 ?></div>
                                    </a>
                                    <div class='contact-hover-bg' 
                                         style='position: absolute;
                                                top: 0;
                                                left: 0;
                                                right: 0;
                                                bottom: 0;
                                                background: linear-gradient(135deg, #1cc88a05 0%, #13855c05 100%);
                                                opacity: 0;
                                                transition: opacity 0.3s ease;
                                                z-index: -1;'></div>
                                </li>
                            </ul>
                        </div>
                    </div>
                    <div class="col-12 col-lg-6 pt-4 pt-lg-0">
                        <!-- Contact Box -->
                        <div class="contact-box text-center">
                            <style>
                                .contact-card:hover .contact-hover-bg {
                                    opacity: 1;
                                }
                                .contact-card:hover h3 {
                                    color: #4e73df !important;
                                }
                                .contact-card:nth-child(2):hover h3 {
                                    color: #1cc88a !important;
                                }
                                .contact-form {
                                    background: #fff;
                                    padding: 2.5rem;
                                    border-radius: 15px;
                                    box-shadow: 0 10px 30px rgba(0,0,0,0.05);
                                    transition: all 0.3s ease;
                                }
                                .contact-form:hover {
                                    transform: translateY(-5px);
                                    box-shadow: 0 15px 40px rgba(0,0,0,0.1);
                                }
                            </style>
                            <!-- Contact Form -->
                            <?php
                            // Incluir la clase MailSender
                            require_once 'mail_config.php';
                            
                            $status = "OK"; // Estado inicial
                            $msg = "";
                            
                            if(isset($_POST['save'])) {
                                $name = mysqli_real_escape_string($con, $_POST['name']);
                                $email = mysqli_real_escape_string($con, $_POST['email']);
                                $phone = mysqli_real_escape_string($con, $_POST['phone']);
                                $message = mysqli_real_escape_string($con, $_POST['message']);
                            
                                // Validaciones
                                if (strlen($name) < 5) {
                                    $msg .= "El nombre debe tener más de 5 caracteres.<br>";
                                    $status = "NOTOK";
                                }
                                
                                if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                                    $msg .= "Por favor, introduce un correo electrónico válido.<br>";
                                    $status = "NOTOK";
                                }
                                
                                if (strlen($message) < 10) {
                                    $msg .= "El mensaje debe tener más de 10 caracteres.<br>";
                                    $status = "NOTOK";
                                }
                            
                                if (strlen($phone) < 8) {
                                    $msg .= "El teléfono debe tener más de 8 caracteres.<br>";
                                    $status = "NOTOK";
                                }
                            
                                if($status == "OK") {
                                    try {
                                        // Instanciar el manejador de correos
                                        $mailSender = new MailSender();
                                        $result = $mailSender->sendContactForm($name, $email, $phone, $message);
                                        
                                        if ($result['status'] === 'success') {
                                            $errormsg = "
                                                <div class='alert alert-success alert-dismissible fade show' role='alert'>
                                                    {$result['message']}
                                                    <button type='button' class='btn-close' data-bs-dismiss='alert' aria-label='Close'></button>
                                                </div>";
                                            
                                            // Limpiar el formulario
                                            $_POST = array();
                                        } else {
                                            // Mostrar información de depuración
                                            $debugInfo = '';
                                            if (isset($result['debug'])) {
                                                $debugInfo = '<div class="mt-3 p-3 bg-light border rounded"><h6>Información de depuración:</h6><pre>' . 
                                                             htmlspecialchars(print_r($result['debug'], true)) . 
                                                             '</pre></div>';
                                            }
                                            
                                            $errorDetails = '';
                                            if (isset($result['error'])) {
                                                $errorDetails .= '<div class="mt-2"><strong>Error:</strong> ' . htmlspecialchars($result['error']) . '</div>';
                                            }
                                            if (isset($result['mailer_error'])) {
                                                $errorDetails .= '<div class="mt-1"><strong>Error SMTP:</strong> ' . htmlspecialchars($result['mailer_error']) . '</div>';
                                            }
                                            
                                            $errormsg = "
                                                <div class='alert alert-danger alert-dismissible fade show' role='alert'>
                                                    <h5>Error al enviar el mensaje</h5>
                                                    <p>Por favor, inténtalo de nuevo más tarde o contacta al administrador.</p>
                                                    {$errorDetails}
                                                    <button type='button' class='btn-close' data-bs-dismiss='alert' aria-label='Close'></button>
                                                    {$debugInfo}
                                                </div>";
                                        }
                                    } catch (Exception $e) {
                                        $errormsg = "
                                            <div class='alert alert-danger alert-dismissible fade show' role='alert'>
                                                <strong>Error:</strong> " . htmlspecialchars($e->getMessage()) . "
                                                <button type='button' class='btn-close' data-bs-dismiss='alert' aria-label='Close'></button>
                                            </div>";
                                    }
                                } else {
                                    $errormsg = "
                                        <div class='alert alert-danger alert-dismissible fade show' role='alert'>
                                            <strong>Por favor, corrige los siguientes errores:</strong><br>" . $msg . "
                                            <button type='button' class='btn-close' data-bs-dismiss='alert' aria-label='Close'></button>
                                        </div>";
                                }
                            }
                            
                            // Mostrar mensaje de error si existe
                            if (isset($errormsg)) {
                                echo $errormsg;
                            }
                            ?>

<form action="" method="post" class="contact-form">
                                <div class="row">
                                    <div class="col-12">
                                        <div class="mb-3">
                                            <input type="text" class="form-control form-control-lg" name="name" 
                                                   placeholder="Nombre" required value="<?php echo isset($_POST['name']) ? htmlspecialchars($_POST['name']) : ''; ?>">
                                        </div>

                                        <div class="mb-3">
                                            <input type="email" class="form-control form-control-lg" name="email" 
                                                   placeholder="Correo electrónico" required value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>">
                                        </div>
                                        
                                        <div class="mb-3">
                                            <input type="text" class="form-control form-control-lg" name="phone" 
                                                   placeholder="Teléfono" required value="<?php echo isset($_POST['phone']) ? htmlspecialchars($_POST['phone']) : ''; ?>">
                                        </div>
                                    </div>
                                    <div class="col-12">
                                        <div class="mb-3">
                                            <textarea class="form-control form-control-lg" name="message" 
                                                      placeholder="Mensaje" required rows="5"><?php echo isset($_POST['message']) ? htmlspecialchars($_POST['message']) : ''; ?></textarea>
                                        </div>
                                    </div>
                                    <div class="col-12">
                                        <button type="submit" class="btn btn-primary btn-lg w-100 mt-3" name="save">
                                            <i class="fas fa-paper-plane me-2"></i>Enviar mensaje
                                        </button>
                                    </div>
                                </div>
                            </form>
                            <p class="form-message"></p>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!--====== Contact Area End ======-->

        <!--====== Call To Action Area Start ======-->
        <section class="section cta-area bg-overlay ptb_100">
            <div class="container">
                <div class="row justify-content-center">
                    <div class="col-12 col-lg-10">
                        <!-- Section Heading -->
                        <div class="section-heading text-center m-0">
                            <h2 class="text-white"><?php print $enquiry_title; ?></h2>
                            <p class="text-white d-none d-sm-block mt-4"><?php print $enquiry_text; ?></p>
                            <a href="contact" class="btn btn-bordered-white mt-4">Contacta con nosotros</a>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!--====== Call To Action Area End ======-->

        <!-- ***** Blog Area Start ***** -->
        <section id="blog" class="section blog-area ptb_100">
            <div class="container">
                <div class="row justify-content-center">
                    <div class="col-12 col-md-10 col-lg-7">
                        <!-- Section Heading -->
                        <div class="section-heading text-center">
                            <h2>Últimas Noticias</h2>
                            <p class="d-none d-sm-block mt-4">Mantente actualizado con nuestras últimas publicaciones y noticias</p>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <?php
                    // Consulta para obtener las últimas 3 entradas del blog
                    $query = "SELECT * FROM blog ORDER BY id DESC LIMIT 3";
                    $result = mysqli_query($con, $query);
                    
                    if(mysqli_num_rows($result) > 0) {
                        while($row = mysqli_fetch_assoc($result)) {
                            // Obtener la fecha actual si no hay fecha de creación
                            $fecha = date('d M, Y');
                            // Limitar el resumen a 100 caracteres
                            $resumen = strlen($row['blog_desc']) > 100 ? substr($row['blog_desc'], 0, 100) . '...' : $row['blog_desc'];
                            ?>
                            <div class="col-12 col-md-6 col-lg-4 mb-4">
                                <div class="card h-100">
                                    <?php if(!empty($row['ufile'])) { ?>
                                    <img src="dashboard/uploads/blog/<?php echo htmlspecialchars($row['ufile']); ?>" class="card-img-top" alt="<?php echo htmlspecialchars($row['blog_title']); ?>">
                                    <?php } ?>
                                    <div class="card-body">
                                        <h5 class="card-title"><?php echo htmlspecialchars($row['blog_title']); ?></h5>
                                        <p class="text-muted"><small><i class="far fa-calendar-alt me-2"></i><?php echo $fecha; ?></small></p>
                                        <p class="card-text"><?php echo htmlspecialchars($resumen); ?></p>
                                        <a href="javascript:void(0);" class="btn btn-primary">Leer más</a>
                                    </div>
                                </div>
                            </div>
                            <?php
                        }
                    } else {
                        echo '<div class="col-12 text-center"><p>No hay entradas de blog disponibles en este momento.</p></div>';
                    }
                    ?>
                </div>
                <div class="row mt-4">
                    <div class="col-12 text-center">
                        <a href="/vogue/blog" class="btn btn-primary">Ver todas las publicaciones</a>
                    </div>
                </div>
            </div>
        </section>
        <!-- ***** Blog Area End ***** -->

      <?php include "footer.php"; ?>

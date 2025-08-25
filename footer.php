<?php include "z_db.php";?>

  <!--====== Footer Area Start ======-->
  <footer class="section footer-area">
            <!-- Footer Top -->
            <div class="footer-top ptb_100">
                <div class="container">
                    <div class="row">
                        <div class="col-12 col-sm-6 col-lg-4">
                            <!-- Footer Items -->
                            <div class="footer-items">
                                <!-- Footer Title -->
                            <div class="about-widget">
                                <div class="about-header mb-3 d-flex align-items-center">
                                    <?php
                                    $rt = mysqli_query($con, "SELECT ufile FROM logo WHERE id=1");
                                    $logo = mysqli_fetch_array($rt);
                                    if (!empty($logo['ufile'])) {
                                        echo "<img src='dashboard/uploads/logo/{$logo['ufile']}' alt='Logo' class='about-logo me-3' style='width: 50px; height: auto;'>";
                                    }
                                    ?>
                                    <h3 class="footer-title text-uppercase mb-0">Sobre nosotros</h3>
                                </div>
                                <div class="about-content">
                                    <p class="mb-3 about-text"><?php echo nl2br(htmlspecialchars($site_about)) ?></p>
                                    <div class="contact-info">
                                        <?php
                                        $contact = mysqli_query($con, "SELECT * FROM sitecontact WHERE id=1");
                                        $contact_info = mysqli_fetch_array($contact);
                                        if (!empty($contact_info['phone1'])) {
                                            echo "<div class='contact-item mb-2'><i class='fas fa-phone-alt me-2 text-primary'></i> <a href='tel:{$contact_info['phone1']}' class='text-decoration-none'>{$contact_info['phone1']}</a></div>";
                                        }
                                        if (!empty($contact_info['email1'])) {
                                            echo "<div class='contact-item'><i class='fas fa-envelope me-2 text-primary'></i> <a href='mailto:{$contact_info['email1']}' class='text-decoration-none'>{$contact_info['email1']}</a></div>";
                                        }
                                        ?>
                                    </div>
                                </div>
                            </div>
                            <style>
                            .about-widget {
                                background: #fff;
                                border-radius: 12px;
                                padding: 20px;
                                box-shadow: 0 2px 15px rgba(0,0,0,0.05);
                                transition: all 0.3s ease;
                                height: 100%;
                                border-left: 4px solid #4e73df;
                            }
                            .about-widget:hover {
                                transform: translateY(-3px);
                                box-shadow: 0 5px 20px rgba(0,0,0,0.08);
                            }
                            .about-header {
                                padding-bottom: 15px;
                                border-bottom: 1px solid #eee;
                            }
                            .about-content {
                                padding-top: 15px;
                            }
                            .about-text {
                                color: #4a5568;
                                line-height: 1.7;
                                margin-bottom: 15px;
                                font-size: 14px;
                            }
                            .contact-item {
                                display: flex;
                                align-items: center;
                                margin-bottom: 8px;
                                font-size: 14px;
                            }
                            .contact-item i {
                                width: 24px;
                                text-align: center;
                            }
                            .contact-item a {
                                color: #4a5568;
                                transition: color 0.3s ease;
                            }
                            .contact-item a:hover {
                                color: #4e73df;
                                text-decoration: none;
                            }
                            @media (max-width: 768px) {
                                .about-widget {
                                    padding: 15px;
                                }
                                .about-text, .contact-item {
                                    font-size: 13px;
                                }
                            }
                            </style>
                            </div>
                        </div>
                        <div class="col-12 col-sm-6 col-lg-4">
                            <!-- Footer Items -->
                            <div class="footer-items">
                                <!-- Footer Title -->
                                <h3 class="footer-title text-uppercase mb-2">Servicios</h3>
                                <div class="services-grid">
                                    <?php
                                    $q = "SELECT * FROM service ORDER BY id DESC LIMIT 5";
                                    $r123 = mysqli_query($con, $q);
                                    $colors = ['#4e73df', '#1cc88a', '#36b9cc', '#f6c23e', '#e74a3b'];
                                    $i = 0;

                                    while($ro = mysqli_fetch_array($r123)) {
                                        $id = $ro['id'];
                                        $service_title = $ro['service_title'];
                                        $color = $colors[$i % count($colors)];
                                        $i++;
                                    ?>
                                    <a href="servicedetail.php?id=<?php echo $id; ?>" class="service-item" 
                                       style="--service-color: <?php echo $color; ?>"
                                       onmouseover="this.style.backgroundColor='<?php echo $color; ?>15'"
                                       onmouseout="this.style.backgroundColor='#fff'">
                                        <div class="service-icon" style="background-color: <?php echo $color; ?>20; color: <?php echo $color; ?>">
                                            <i class="fas fa-check"></i>
                                        </div>
                                        <span class="service-title"><?php echo htmlspecialchars($service_title); ?></span>
                                        <div class="service-arrow">
                                            <i class="fas fa-arrow-right"></i>
                                        </div>
                                    </a>
                                    <?php } ?>
                                </div>
                                <style>
                                .services-grid {
                                    display: grid;
                                    gap: 10px;
                                }
                                .service-item {
                                    display: flex;
                                    align-items: center;
                                    padding: 12px 15px;
                                    background: #fff;
                                    border-radius: 8px;
                                    text-decoration: none;
                                    color: #333;
                                    transition: all 0.3s ease;
                                    box-shadow: 0 2px 10px rgba(0,0,0,0.05);
                                    border-left: 3px solid var(--service-color);
                                }
                                .service-item:hover {
                                    transform: translateX(5px);
                                    box-shadow: 0 5px 15px rgba(0,0,0,0.1);
                                }
                                .service-icon {
                                    width: 36px;
                                    height: 36px;
                                    border-radius: 8px;
                                    display: flex;
                                    align-items: center;
                                    justify-content: center;
                                    margin-right: 12px;
                                    font-size: 14px;
                                    transition: all 0.3s ease;
                                }
                                .service-item:hover .service-icon {
                                    transform: scale(1.1);
                                }
                                .service-title {
                                    flex: 1;
                                    font-size: 15px;
                                    font-weight: 500;
                                    color: #2d3748;
                                }
                                .service-arrow {
                                    color: #a0aec0;
                                    transition: all 0.3s ease;
                                }
                                .service-item:hover .service-arrow {
                                    color: var(--service-color);
                                    transform: translateX(3px);
                                }
                                @media (max-width: 768px) {
                                    .service-item {
                                        padding: 10px 12px;
                                    }
                                    .service-title {
                                        font-size: 14px;
                                    }
                                }
                                </style>
                            </div>
                        </div>

                        <div class="col-12 col-sm-6 col-lg-4">
                            <!-- Footer Items -->
                            <div class="footer-items">
                                <!-- Footer Title -->
                                <div class="social-widget">
                                    <h3 class="footer-title text-uppercase mb-3">Síguenos</h3>
                                    <p class="mb-3 follow-text"><?php print $follow_text ?></p>
                                    <div class="social-grid">
                                    <?php
                                    // Agregar WhatsApp manualmente
                                    $whatsapp_message = rawurlencode("👋 Hola, somos TechSolutions. 🚀 Estamos listos para ayudarte con soluciones tecnológicas innovadoras y personalizadas. ¿Quieres que hablemos sobre tu proyecto?");
                                    echo "
                                    <a href='https://api.whatsapp.com/send?phone=573137356420&text=" . $whatsapp_message . "' 
                                       class='social-icon' 
                                       target='_blank'
                                       style='--social-color: #25D366'
                                       onmouseover=\"this.style.backgroundColor='#25D366'\"
                                       onmouseout=\"this.style.backgroundColor='#fff'\"
                                       title='Enviar mensaje por WhatsApp'>
                                        <i class='fab fa-whatsapp'></i>
                                    </a>
                                    ";
                                    
                                    // Obtener redes sociales de la base de datos (excluyendo WhatsApp que ya está incluido manualmente)
                                    $q = "SELECT * FROM social WHERE fa NOT LIKE '%whatsapp%' AND social_link NOT LIKE '%whatsapp%' ORDER BY id DESC LIMIT 5";
                                    $r123 = mysqli_query($con, $q);
                                    $colors = ['#4267B2', '#1DA1F2', '#E1306C', '#FF0000', '#0077B5'];
                                    $i = 0;

                                    while($ro = mysqli_fetch_array($r123)) {
                                        $fa = $ro['fa'];
                                        $social_link = $ro['social_link'];
                                        $color = $colors[$i % count($colors)];
                                        $i++;
                                    ?>
                                        <a href="<?php echo htmlspecialchars($social_link); ?>" 
                                           class="social-icon" 
                                           target="_blank"
                                           style="--social-color: <?php echo $color; ?>"
                                           onmouseover="this.style.backgroundColor='<?php echo $color; ?>'"
                                           onmouseout="this.style.backgroundColor='#fff'">
                                            <i class="fab <?php echo htmlspecialchars($fa); ?>"></i>
                                        </a>
                                    <?php } ?>
                                    </div>
                                </div>
                                <style>
                                .social-widget {
                                    background: #fff;
                                    border-radius: 12px;
                                    padding: 20px;
                                    box-shadow: 0 2px 15px rgba(0,0,0,0.05);
                                    transition: all 0.3s ease;
                                    height: 100%;
                                    border-left: 4px solid #4e73df;
                                }
                                .social-widget:hover {
                                    transform: translateY(-3px);
                                    box-shadow: 0 5px 20px rgba(0,0,0,0.08);
                                }
                                .follow-text {
                                    color: #4a5568;
                                    line-height: 1.6;
                                    margin-bottom: 15px;
                                }
                                .social-grid {
                                    display: grid;
                                    grid-template-columns: repeat(3, 1fr);
                                    gap: 10px;
                                }
                                .social-icon {
                                    width: 100%;
                                    aspect-ratio: 1;
                                    display: flex;
                                    align-items: center;
                                    justify-content: center;
                                    background: #fff;
                                    border: 2px solid var(--social-color);
                                    color: var(--social-color);
                                    border-radius: 8px;
                                    font-size: 20px;
                                    transition: all 0.3s ease;
                                    text-decoration: none;
                                }
                                .social-icon i {
                                    transition: transform 0.3s ease;
                                }
                                .social-icon:hover {
                                    color: #fff;
                                    transform: translateY(-3px);
                                }
                                .social-icon:hover i {
                                    transform: scale(1.2);
                                }
                                @media (max-width: 768px) {
                                    .social-grid {
                                        grid-template-columns: repeat(3, 1fr);
                                    }
                                    .social-widget {
                                        padding: 15px;
                                    }
                                }
                                @media (max-width: 480px) {
                                    .social-grid {
                                        grid-template-columns: repeat(3, 1fr);
                                    }
                                }
                                </style>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- Footer Bottom -->
            <div class="footer-bottom bg-grey">
                <div class="container">
                    <div class="row">
                        <div class="col-12">
                            <!-- Copyright Area -->
                            <div class="copyright-area d-flex flex-wrap justify-content-center justify-content-sm-between text-center py-4">
                                <!-- Copyright Left -->

                                <div class="copyright-left"><?php print $site_footer ?></div>
                                <!-- Copyright Right -->
                                <div class="copyright-right">Desarrollado <i class="fas fa-heart text-danger"></i> por <a href="https://portafolio-cms-carlos.infinityfreeapp.com/">TechSolutions</a></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </footer>
        <!--====== Footer Area End ======-->

        <!--====== Modal Search Area Start ======-->

        <!--====== Modal Search Area End ======-->

        <!--====== Modal Responsive Menu Area Start ======-->
        <div id="menu" class="modal fade p-0">
            <div class="modal-dialog dialog-animated">
                <div class="modal-content h-100">
                    <div class="modal-header" data-dismiss="modal">
                        Menu <i class="far fa-times-circle icon-close"></i>
                    </div>
                    <div class="menu modal-body">
                        <div class="row w-100">
                            <div class="items p-0 col-12 text-center"></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!--====== Modal Responsive Menu Area End ======-->

    </div>


    <!-- ***** All jQuery Plugins ***** -->

    <!-- jQuery(necessary for all JavaScript plugins) -->
    <script src="assets/js/jquery/jquery-3.5.1.min.js"></script>

    <!-- Bootstrap js -->
    <script src="assets/js/bootstrap/popper.min.js"></script>
    <script src="assets/js/bootstrap/bootstrap.min.js"></script>

    <!-- Plugins js -->
    <script src="assets/js/plugins/plugins.min.js"></script>

    <!-- Active js -->
    <script src="assets/js/active.js"></script>
</body>


<!-- Mirrored from theme-land.com/digimx/demo/index.html by HTTrack Website Copier/3.x [XR&CO'2014], Mon, 11 Jul 2022 15:13:02 GMT -->
</html>

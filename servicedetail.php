<?php
include "header.php";
$todo= mysqli_real_escape_string($con,$_GET["id"]);
?>
        <!-- ***** Breadcrumb Area Start ***** -->
        <section class="section breadcrumb-area overlay-dark d-flex align-items-center">
            <div class="container">
                <div class="row">
                    <div class="col-12">
                        <!-- Breamcrumb Content -->
                        <div class="breadcrumb-content d-flex flex-column align-items-center text-center">
                            <h2 class="text-white text-uppercase mb-3">Detalles del servicio</h2>
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a class="text-uppercase text-white" href="/vogue/">Inicio</a></li>

                                <li class="breadcrumb-item text-white active">Servicio</li>
                            </ol>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- ***** Breadcrumb Area End ***** -->


        <?php
    $rt=mysqli_query($con,"SELECT * FROM service where id='$todo'");
    $tr = mysqli_fetch_array($rt);
    $service_title = "$tr[service_title]";
    $service_detail = "$tr[service_detail]";
    $upadated_at = "$tr[upadated_at]";
    $ufile = "$tr[ufile]";
?>


        <!-- ***** About Area Start ***** -->
        <section class="section about-area ptb_100">
            <div class="container">
                <div class="row justify-content-between align-items-center">
                    <div class="col-12 col-lg-6">
                        <!-- About Thumb -->
                        <div class="about-thumb text-center">
                            <img src="dashboard/uploads/services/<?php print $ufile;?>" alt="img">
                        </div>
                    </div>
                    <div class="col-12 col-lg-6">
                        <!-- About Content -->
                        <div class="about-content section-heading text-center text-lg-left pl-md-4 mt-5 mt-lg-0 mb-0">
                            <h2 class="mb-3"><?php print $service_title?></h2>
                            <p><?php print $service_detail;?></p>
                            <!-- Counter Area -->

                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- ***** About Area End ***** -->


        <!-- ***** Our Goal Area End ***** -->

        <!-- ***** Team Area Start ***** -->

        <!-- ***** Team Area End ***** -->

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
<?php include "footer.php"; ?>

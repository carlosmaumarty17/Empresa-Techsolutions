<?php include "header.php";?>
        <!-- ***** Breadcrumb Area Start ***** -->
        <section class="section breadcrumb-area overlay-dark d-flex align-items-center">
            <div class="container">
                <div class="row">
                    <div class="col-12">
                        <!-- Breamcrumb Content -->
                        <div class="breadcrumb-content text-center">
                            <h2 class="text-white text-uppercase mb-3">Contacta con nosotros</h2>
                            <ol class="breadcrumb d-flex justify-content-center">
                                <li class="breadcrumb-item"><a class="text-uppercase text-white" href="/vogue/">Inicio</a></li>
                                <li class="breadcrumb-item"><a class="text-uppercase text-white" href="#">Páginas</a></li>
                                <li class="breadcrumb-item text-white active">Contacto</li>
                            </ol>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- ***** Breadcrumb Area End ***** -->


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
           require 'vendor/autoload.php';
           require 'mail_config.php';
           
           $status = "OK"; // Estado inicial
           $msg = "";
           $errormsg = "";
           
           if(ISSET($_POST['save'])){
               // Limpiar y validar datos
               $name = trim(filter_var($_POST['name'], FILTER_SANITIZE_STRING));
               $email = trim(filter_var($_POST['email'], FILTER_SANITIZE_EMAIL));
               $phone = trim(filter_var($_POST['phone'], FILTER_SANITIZE_STRING));
               $message = trim(filter_var($_POST['message'], FILTER_SANITIZE_STRING));

               // Validaciones
               if (strlen($name) < 3) {
                   $msg .= "El nombre debe tener más de 3 caracteres.<br>";
                   $status = "NOTOK";
               }

               if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                   $msg .= "Por favor, ingresa un correo electrónico válido.<br>";
                   $status = "NOTOK";
               }

               if (strlen($phone) < 8) {
                   $msg .= "El teléfono debe tener al menos 8 caracteres.<br>";
                   $status = "NOTOK";
               }

               if (strlen($message) < 10) {
                   $msg .= "El mensaje es demasiado corto.<br>";
                   $status = "NOTOK";
               }

               if ($status == "OK") {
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
               } else {
                   $errormsg = "
                       <div class='alert alert-danger alert-dismissible fade show' role='alert'>
                           {$msg}
                           <button type='button' class='btn-close' data-bs-dismiss='alert' aria-label='Close'></button>
                       </div>";
               }
           }
             ?>
<?php
if($_SERVER['REQUEST_METHOD'] == 'POST')
						{
						print $errormsg;
						}
   ?>

<form action="" method="post" enctype="multipart/form-data">
                                <div class="row">
                                    <div class="col-12">
                                        <div class="form-group">
                                            <input type="text" class="form-control" name="name" placeholder="Name" required="required">
                                        </div>

                                        <div class="form-group">
                                            <input type="email" class="form-control" name="email" placeholder="Email" required="required">
                                        </div>
                                        <div class="form-group">
                                            <input type="text" class="form-control" name="phone" placeholder="Phone" required="required">
                                        </div>
                                    </div>
                                    <div class="col-12">
                                        <div class="form-group">
                                            <textarea class="form-control" name="message" placeholder="Message" required="required"></textarea>
                                        </div>
                                    </div>
                                    <div class="col-12">
                                        <button type="submit" class="btn btn-bordered active btn-block mt-3" name="save"><span class="text-white pr-3"><i class="fas fa-paper-plane"></i></span>Enviar mensaje</button>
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


        <!--====== Map Area Start ======-->
        <section class="section map-area">
            <?php
            // Establecer coordenadas predeterminadas de Medellín si no están definidas
            $default_latitude = isset($latitude) && !empty($latitude) ? $latitude : '6.25184';
            $default_longitude = isset($longitude) && !empty($longitude) ? $longitude : '-75.56359';
            ?>
            <iframe 
                src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d63456.73963837236!2d<?php echo $default_longitude; ?>!3d<?php echo $default_latitude; ?>!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x8e4428dfb80fad05%3A0x42137cfcc7b53b56!2sMedell%C3%ADn%2C%20Antioquia!5e0!3m2!1ses!2sco!4v1620000000000!5m2!1ses!2sco" 
                width="100%" 
                height="450" 
                style="border:0;" 
                allowfullscreen="" 
                loading="lazy" 
                referrerpolicy="no-referrer-when-downgrade">
            </iframe>
        </section>
        <!--====== Map Area End ======-->
        <?php include "footer.php";?>

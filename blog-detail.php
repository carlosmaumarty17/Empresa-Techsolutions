<?php 
include "header.php";
include "z_db.php";

// Verificar si se proporcionó un ID de entrada
if(!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header("Location: /vogue/blog");
    exit();
}

$id_entrada = (int)$_GET['id'];

// Obtener la entrada del blog
$query = "SELECT * FROM blog WHERE id = $id_entrada";
$result = mysqli_query($con, $query);

if(mysqli_num_rows($result) == 0) {
    // Si no se encuentra la entrada, redirigir al listado
    header("Location: /vogue/blog");
    exit();
}

$entrada = mysqli_fetch_assoc($result);

// Obtener entradas relacionadas (excluyendo la actual)
$query_relacionadas = "SELECT * FROM blog WHERE id != $id_entrada ORDER BY id DESC LIMIT 3";
$result_relacionadas = mysqli_query($con, $query_relacionadas);
?>

<!-- ***** Breadcrumb Area Start ***** -->
<section class="section breadcrumb-area overlay-dark d-flex align-items-center">
    <div class="container">
        <div class="row">
            <div class="col-12">
                <!-- Breamcrumb Content -->
                <div class="breadcrumb-content d-flex flex-column align-items-center text-center">
                    <h2 class="text-white text-uppercase mb-3">Detalles del artículo</h2>
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a class="text-uppercase text-white" href="/vogue/">Inicio</a></li>
                        <li class="breadcrumb-item"><a class="text-uppercase text-white" href="/vogue/blog">Blog</a></li>
                        <li class="breadcrumb-item text-white active"><?php echo htmlspecialchars(substr($entrada['blog_title'], 0, 30)) . (strlen($entrada['blog_title']) > 30 ? '...' : ''); ?></li>
                    </ol>
                </div>
            </div>
        </div>
    </div>
</section>
<!-- ***** Breadcrumb Area End ***** -->

<!-- ***** Blog Detail Area Start ***** -->
<section class="section ptb_100">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-12 col-lg-10">
                <!-- Imagen -->
                <?php if(!empty($entrada['ufile'])): ?>
                <div class="text-center mb-4">
                    <img src="dashboard/uploads/blog/<?php echo htmlspecialchars($entrada['ufile']); ?>" 
                         alt="<?php echo htmlspecialchars($entrada['blog_title']); ?>" 
                         class="img-fluid rounded">
                </div>
                <?php endif; ?>
                
                <!-- Título y Fecha -->
                <div class="text-center mb-5">
                    <span class="text-muted d-block mb-2">
                        <i class="far fa-calendar-alt me-2"></i>
                        <?php echo date('d M, Y', strtotime($entrada['updated_at'])); ?>
                    </span>
                    <h1 class="mb-4"><?php echo htmlspecialchars($entrada['blog_title']); ?></h1>
                </div>
                
                <!-- Contenido -->
                <div class="mb-5">
                    <div class="mb-4 p-3 bg-light rounded">
                        <p class="lead mb-0"><?php echo nl2br(htmlspecialchars($entrada['blog_desc'])); ?></p>
                    </div>
                    
                    <div class="mt-4">
                        <?php echo nl2br(htmlspecialchars($entrada['blog_detail'])); ?>
                    </div>
                </div>
                
                <!-- Botón de Regreso -->
                <div class="text-center mt-4">
                    <a href="/vogue/blog" class="btn btn-primary">
                        <i class="fas fa-arrow-left me-2"></i> Volver al blog
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>
<!-- ***** Blog Detail Area End ***** -->

<?php include "footer.php"; ?>

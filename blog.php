<?php include "header.php"; 
include "z_db.php";

// Configuración de paginación
$registros_por_pagina = 6; // Número de entradas por página
$pagina_actual = isset($_GET['pagina']) ? (int)$_GET['pagina'] : 1;
$inicio = ($pagina_actual > 1) ? ($pagina_actual - 1) * $registros_por_pagina : 0;

// Obtener el total de entradas
$total_query = mysqli_query($con, "SELECT COUNT(*) as total FROM blog");
$total_filas = mysqli_fetch_assoc($total_query)['total'];
$total_paginas = ceil($total_filas / $registros_por_pagina);

// Consulta para obtener las entradas paginadas
$query = "SELECT * FROM blog ORDER BY id DESC LIMIT $inicio, $registros_por_pagina";
$result = mysqli_query($con, $query);
?>

<!-- ***** Breadcrumb Area Start ***** -->
<section class="section breadcrumb-area overlay-dark d-flex align-items-center">
    <div class="container">
        <div class="row">
            <div class="col-12">
                <!-- Breamcrumb Content -->
                <div class="breadcrumb-content text-center">
                    <h2 class="text-white text-uppercase mb-3">Nuestro Blog</h2>
                    <ol class="breadcrumb d-flex justify-content-center">
                        <li class="breadcrumb-item"><a class="text-uppercase text-white" href="/vogue/home">Inicio</a></li>
                        <li class="breadcrumb-item text-white active">Blog</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>
</section>
<!-- ***** Breadcrumb Area End ***** -->

<!-- ***** Blog Area Start ***** -->
<section class="section blog-area ptb_100">
    <div class="container">
        <div class="row">
            <?php
            if(mysqli_num_rows($result) > 0) {
                while($row = mysqli_fetch_assoc($result)) {
                    // Formatear la fecha
                    $fecha = date('d M, Y', strtotime($row['updated_at']));
                    // Limitar el resumen a 150 caracteres
                    $resumen = strlen($row['blog_desc']) > 150 ? substr($row['blog_desc'], 0, 150) . '...' : $row['blog_desc'];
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
        
        <!-- Paginación -->
        <?php if($total_paginas > 1): ?>
        <div class="row mt-5">
            <div class="col-12">
                <nav aria-label="Page navigation">
                    <ul class="pagination justify-content-center">
                        <?php if($pagina_actual > 1): ?>
                        <li class="page-item">
                            <a class="page-link" href="?pagina=<?php echo ($pagina_actual - 1); ?>" aria-label="Anterior">
                                <span aria-hidden="true">&laquo;</span>
                            </a>
                        </li>
                        <?php endif; ?>
                        
                        <?php for($i = 1; $i <= $total_paginas; $i++): ?>
                            <li class="page-item <?php echo ($i == $pagina_actual) ? 'active' : ''; ?>">
                                <a class="page-link" href="?pagina=<?php echo $i; ?>"><?php echo $i; ?></a>
                            </li>
                        <?php endfor; ?>
                        
                        <?php if($pagina_actual < $total_paginas): ?>
                        <li class="page-item">
                            <a class="page-link" href="?pagina=<?php echo ($pagina_actual + 1); ?>" aria-label="Siguiente">
                                <span aria-hidden="true">&raquo;</span>
                            </a>
                        </li>
                        <?php endif; ?>
                    </ul>
                </nav>
            </div>
        </div>
        <?php endif; ?>
    </div>
</section>
<!-- ***** Blog Area End ***** -->

<style>
/* Estilos para la animación de las tarjetas */
.card {
    transition: all 0.3s ease;
    border: none;
    box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
    overflow: hidden;
}

.card:hover {
    transform: translateY(-5px);
    box-shadow: 0 10px 20px rgba(0, 0, 0, 0.15);
}

.card-img-top {
    transition: transform 0.5s ease;
}

.card:hover .card-img-top {
    transform: scale(1.05);
}

.card-body {
    transition: all 0.3s ease;
}

.card:hover .card-body {
    background-color: #f8f9fa;
}

.btn-primary {
    transition: all 0.3s ease;
}

.btn-primary:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
}
</style>

<?php include "footer.php"; ?>

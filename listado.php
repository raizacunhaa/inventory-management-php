<?php
require_once 'datos.php';
require_once 'funciones.php';

// Configuración de moneda 
$moneda = 'pesos';
$cotizacion = 1500;

// Variables
$productosWeb = 0; // cantidad productos web
$totalGeneral = 0; // total monetario general
?>


<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta content="width=device-width, initial-scale=1.0" name="viewport">

    <title>Inventory Management</title>
    <meta content="" name="description">
    <meta content="" name="keywords">

    <!-- Favicons -->
    <link href="assets/img/favicon.png" rel="icon">
    <link href="assets/img/apple-touch-icon.png" rel="apple-touch-icon">

    <!-- Google Fonts -->
    <link href="https://fonts.gstatic.com" rel="preconnect">
    <link
        href="https://fonts.googleapis.com/css?family=Open+Sans:300,300i,400,400i,600,600i,700,700i|Nunito:300,300i,400,400i,600,600i,700,700i|Poppins:300,300i,400,400i,500,500i,600,600i,700,700i"
        rel="stylesheet">

    <!-- Vendor CSS Files -->
    <link href="assets/vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
    <link href="assets/vendor/bootstrap-icons/bootstrap-icons.css" rel="stylesheet">
    <link href="assets/vendor/boxicons/css/boxicons.min.css" rel="stylesheet">

    <!-- Template Main CSS File -->
    <link href="assets/css/style.css" rel="stylesheet">

    <!-- =======================================================
  * Template Name: NiceAdmin - v2.2.2
  * Template URL: https://bootstrapmade.com/nice-admin-bootstrap-admin-html-template/
  * Author: BootstrapMade.com
  * License: https://bootstrapmade.com/license/
  * 2025
  ======================================================== -->
</head>

<body>
    <!-- ======= Header ======= -->
    <header id="header" class="header fixed-top d-flex align-items-center">
        <div class="d-flex align-items-center justify-content-between">
            <a href="https://bootstrapmade.com/nice-admin-bootstrap-admin-html-template/" target="_blank"
                class="logo d-flex align-items-center" title="puedes descargar la template original desde aqui">
                <img src="assets/img/logo.png" alt="2025">
                <span class="d-none d-lg-block">NiceAdmin</span>
            </a>
            <i class="bi bi-list toggle-sidebar-btn"></i>
        </div><!-- End Logo -->
        <nav class="header-nav ms-auto">
            <ul class="d-flex align-items-center">
                <li class="nav-item dropdown pe-3">

                <!--ESTRUCTURA CONDICIONAL DE SELECCIÓN DE BANDERA Y MONEDA(No se usó un menú de despliegue GET como solicitado en el parcial)-->
                <?php if($moneda == 'pesos'): ?> 
                <a class="nav-link nav-profile d-flex align-items-center pe-0" href="#" data-bs-toggle="dropdown">
                    <img src="assets/img/ar.png" alt="lang" class="rounded-circle">
                    <span class="d-none d-md-block dropdown-toggle ps-2">
                        PESOS
                    </span>
                </a>
                <?php else: ?>
                <a class="nav-link nav-profile d-flex align-items-center pe-0" href="#" data-bs-toggle="dropdown">
                    <img src="assets/img/usa.png" alt="lang" class="rounded-circle">
                    <span class="d-none d-md-block dropdown-toggle ps-2">
                        DÓLAR
                    </span>
                </a>
                <?php endif; ?>

                <ul class="dropdown-menu dropdown-menu-end dropdown-menu-arrow profile">
                    <li>
                        <a class="dropdown-item d-flex align-items-center" href="?moneda=dolar">

                            <i class="bi bi-currency-dollar"></i>

                            <span>Dólar Estadounidense</span>
                        </a>
                    </li>

                    <li>
                        <a class="dropdown-item d-flex align-items-center" href="?moneda=pesos">

                            <i class="bi bi-currency-dollar"></i>

                            <span>Peso Argentino</span>

                        </a>
                    </li>

                </ul>

                </li>
            </ul>
        </nav><!-- End Currency -->
    </header><!-- End Header -->  <!-- ======= Sidebar ======= -->
  <aside id="sidebar" class="sidebar">

      <ul class="sidebar-nav" id="sidebar-nav">

          <li class="nav-item">
              <a class="nav-link " href="index.html">
                  <i class="bi bi-grid"></i>
                  <span>Home</span>
              </a>
          </li><!-- End Dashboard Nav -->

          <li class="nav-item">
              <a class="nav-link collapsed" data-bs-target="#components-nav" data-bs-toggle="collapse" href="#">
                  <i class="bi bi-menu-button-wide"></i><span>Productos</span><i class="bi bi-chevron-down ms-auto"></i>
              </a>
              <ul id="components-nav" class="nav-content collapse " data-bs-parent="#sidebar-nav">
                  <li>
                      <a href="listado.php">
                          <i class="bi bi-circle"></i><span>Los mas vendidos</span>
                      </a>
                  </li>
              </ul>
          </li><!-- End Components Nav -->

      </ul>

  </aside><!-- End Sidebar-->
<main id="main" class="main">

    <div class="pagetitle">

        <h1>Listado de Productos</h1>

        <nav>
            <ol class="breadcrumb">

                <li class="breadcrumb-item">
                    <a href="index.html">Inicio</a>
                </li>

                <li class="breadcrumb-item">
                    <a href="#">Productos</a>
                </li>

                <li class="breadcrumb-item active">
                    Los mas vendidos
                </li>

            </ol>
        </nav>

    </div>
    <!-- End Page Title -->

    <section class="section dashboard">

        <div class="row">

            <!-- Left side columns -->
            <div class="col-lg-12">

                <div class="row">

                    <!-- Top Selling -->
                    <div class="col-12">

                        <div class="card top-selling overflow-auto">

                            <div class="card-body pb-0">

                                <h5 class="card-title">
                                    Los mas vendidos
                                </h5>

                                <table class="table table-borderless">

                                    <thead>

                                        <tr>

                                            <th scope="col">#</th>

                                            <th scope="col">
                                                Imagen
                                            </th>

                                            <th scope="col">
                                                Descripción
                                            </th>

                                            <th scope="col">
                                                Stock Min.
                                            </th>

                                            <th
                                                scope="col"
                                                title="Stock Actual - Stock Min."
                                            >
                                                Diferencia Stock
                                            </th>

                                            <th scope="col">
                                                Precio Unit.
                                            </th>

                                            <th scope="col">
                                                Venta Web
                                            </th>

                                            <th scope="col">
                                                Monetario en stock
                                            </th>

                                        </tr>

                                    </thead>
                                    <tbody>
                                <!--ESTRUCTURA REPETITIVA PARA RECORRER LA TABLA DINAMICAMENTE-->
                                    <?php foreach ($productos as $indice => $producto): ?>

                                    <?php


                                    // DIFERENCIA STOCK
                                    $diferencia = diferenciaStock(
                                        $producto['stock_actual'],
                                        $producto['stock_minimo']
                                    );

                                    // COLOR BARRA 
                                    $clase = claseColor($diferencia);


                                    // PRECIO CONVERTIDO
                                    $precioConvertido = convertirMoneda(
                                        $producto['precio'],
                                        $moneda,
                                        $cotizacion
                                    );

                                    // TOTAL MONETARIO PRODUCTO
                                    $totalProducto = totalMonetario(
                                        $producto['stock_actual'],
                                        $precioConvertido
                                    );

                                    // CONTADOR PRODUCTOS WEB
                                    if (disponibleWeb($diferencia)) {
                                        $productosWeb++;
                                    }

                                    // ACUMULADOR TOTAL GENERAL DE TODOS LOS PRODUCTOS
                                    $totalGeneral += $totalProducto;

                                    ?>

                                    <tr>

                                        <!-- NUMERO FILA -->
                                        <th scope="row">
                                            <?= $indice + 1 ?> 
                                        </th>


                                        <!-- IMAGEN -->
                                        <th scope="row">

                                            <a href="#">

                                                <img
                                                    src="<?= $producto['imagen'] ?>"
                                                    title="#<?= $producto['codigo'] ?>"
                                                >

                                            </a>

                                        </th>


                                        <!-- DESCRIPCION -->
                                        <td>

                                            <a href="#" class="text-primary fw-bold">
                                                <?= $producto['descripcion'] ?>
                                            </a>


                                            <!-- BARRA STOCK -->
                                            <div class="progress mt-3">

                                                <div
                                                    class="progress-bar progress-bar-striped bg-<?= $clase ?> progress-bar-animated"
                                                    role="progressbar"

                                                    style="width: <?= $producto['stock_actual'] ?>%"

                                                    title="Stock actual <?= $producto['stock_actual'] ?>"
                                                >
                                                </div>

                                            </div>

                                        </td>


                                        <!-- STOCK MINIMO -->
                                        <td>

                                            <h4>

                                                <span class="badge border-info border-1 text-info">

                                                    <?= $producto['stock_minimo'] ?>

                                                </span>

                                            </h4>

                                        </td>


                                        <!-- DIFERENCIA STOCK -->
                                        <td>

                                            <h4>

                                                <span
                                                    class="badge border-<?= $clase ?> border-1 text-<?= $clase ?>"
                                                >

                                                    <?= $diferencia ?>

                                                </span>

                                            </h4>

                                        </td>


                                        <!-- PRECIO -->
                                        <td>

                                            <h4>

                                                <span
                                                    class="badge border-info border-1 text-info"
                                                >

                                                    <?= simboloMoneda($moneda) ?>

                                                    <?= number_format($precioConvertido, 2) ?>

                                                </span>

                                            </h4>

                                        </td>


                                        <!-- VENTA WEB -->
                                        <td>

                                            <h3>

                                                <span
                                                    class="badge border-<?= $clase ?> border-1 text-<?= $clase ?>"
                                                    title="<?= textoWeb($diferencia) ?>"
                                                >

                                                    <i class="<?= iconoWeb($diferencia) ?>"></i>

                                                </span>

                                            </h3>

                                        </td>


                                        <!-- TOTAL MONETARIO -->
                                        <td>

                                            <h4>

                                                <span
                                                    class="badge border-info border-1 text-info"
                                                >

                                                    <?= simboloMoneda($moneda) ?>

                                                    <?= number_format($totalProducto, 2) ?>

                                                </span>

                                            </h4>

                                        </td>

                                    </tr>

                                    <?php endforeach; ?>

                                    </tbody>
                                </table>

                            </div>

                        </div>

                    </div>
                    <!-- End Top Selling -->

                    <div class="col-xxl-4 col-md-6">

                        <div class="card info-card revenue-card">

                            <div class="card-body">

                                <h5 class="card-title">
                                    PRODUCTOS
                                    <span>
                                        | Cantidad para la venta web
                                    </span>
                                </h5>

                                <div class="d-flex align-items-center">

                                    <div class="card-icon rounded-circle d-flex align-items-center justify-content-center">
                                        <i class="bi bi-patch-check-fill"></i>
                                    </div>

                                    <div class="ps-3">
                                      <h6><?= $productosWeb ?></h6>
                                    </div>

                                </div>

                            </div>

                        </div>

                    </div>

                </div>
<div class="col-xxl-4 col-md-6">
    <div class="card info-card revenue-card">
        <div class="card-body"><!--  Stock Actual * Precio -->
            <h5 class="card-title">Total <span>| Monetario en Stock</span></h5>
            <div class="d-flex align-items-center">
                <div class="card-icon rounded-circle d-flex align-items-center justify-content-center">
                    <i class="bi bi-currency-dollar"></i>
                </div>
                <div class="ps-3">
                    <h6>
                        <?= simboloMoneda($moneda) ?>
                        <?= number_format($totalGeneral, 2) ?>
                    </h6>
                </div>
            </div>
        </div>
    </div>
</div>        </div>
      </div><!-- End Left side columns -->
    </div>
  </section>
</main>


    <!-- ======= Footer ======= -->
    <footer id="footer" class="footer">
        <div class="copyright">
            &copy; Copyright <strong><span>NiceAdmin</span></strong>. All Rights Reserved
        </div>
        <div class="credits">
            <!-- All the links in the footer should remain intact. -->
            <!-- You can delete the links only if you purchased the pro version. -->
            <!-- Licensing information: https://bootstrapmade.com/license/ -->
            <!-- Purchase the pro version with working html/AJAX contact form: https://bootstrapmade.com/nice-admin-bootstrap-admin-html-template/ -->
            Designed by <a href="https://bootstrapmade.com/">BootstrapMade</a>
        </div>
    </footer><!-- End Footer -->

    <a href="#" class="back-to-top d-flex align-items-center justify-content-center"><i
            class="bi bi-arrow-up-short"></i></a>

    <!-- Vendor JS Files 2023-->
    <script src="assets/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>

    <!-- Template Main JS File 2023-->
    <script src="assets/js/main.js"></script>

    </body>

    </html>
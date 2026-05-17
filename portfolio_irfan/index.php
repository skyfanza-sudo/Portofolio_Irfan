<?php 
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
include 'koneksi.php'; 

$page = $_GET['page'] ?? 'home';
$is_fokus_mode = ($page == 'produk_detail' || $page == 'produk_form');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Irfan Premium Portfolio</title>

    <!-- Bootstrap + FontAwesome -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <!-- CSS -->
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<div class="d-flex flex-column min-vh-100">

    <!-- HEADER (12) -->
    <?php if (!$is_fokus_mode): ?>
    <div class="container-fluid px-0">
        <div class="row g-0">
            <div class="col-12">
                <?php include 'header.php'; ?>
            </div>
        </div>
    </div>
    <?php endif; ?>

    <!-- NAVBAR (12) -->
    <div class="container-fluid px-0 menu-sticky-wrapper">
        <div class="row g-0">
            <div class="col-12">
                <?php include 'menu.php'; ?>
            </div>
        </div>
    </div>

    <!-- MAIN CONTENT (3 : 9) -->
    <div class="container my-4 flex-grow-1">
        <div class="row g-4">

            <?php if (!$is_fokus_mode): ?>
                
                <!-- SIDEBAR (3) -->
                <div class="col-lg-3 col-md-4">
                    <div class="sidebar-wrapper h-100">
                        <?php include 'sidebar.php'; ?>
                    </div>
                </div>

                <!-- CONTENT (9) -->
                <div class="col-lg-9 col-md-8">

            <?php else: ?>

                <!-- FULL WIDTH MODE -->
                <div class="col-12 col-lg-10 mx-auto">

            <?php endif; ?>

                    <div class="main-content-wrapper h-100">

                        <?php
                        switch ($page) {
                            case 'home':          include 'home.php'; break;
                            case 'about':         include 'about.php'; break;
                            case 'jenis':         include 'jenis_list.php'; break;
                            case 'produk':        include 'produk_list.php'; break;
                            case 'produk_detail': include 'produk_detail.php'; break;
                            case 'produk_form':   include 'produk_form.php'; break;
                            case 'produk_hapus':  include 'produk_hapus.php'; break;
                            case 'contact':       include 'contact.php'; break;
                            default:              include 'home.php'; break;
                        }
                        ?>

                    </div> <!-- END main-content -->

                </div> <!-- END col -->

        </div>
    </div>

    <!-- FOOTER (12) -->
    <div class="container-fluid px-0 mt-auto">
        <div class="row g-0">
            <div class="col-12">
                <?php include 'footer.php'; ?>
            </div>
        </div>
    </div>

</div>

<!-- LOGOUT MODAL -->
<div class="modal fade" id="logoutModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content rounded-4 border-0 shadow bg-dark text-white">
            <div class="modal-body text-center p-4">
                <i class="fa fa-sign-out-alt fa-2x text-danger mb-3"></i>
                <h5 class="mb-2">Yakin ingin keluar?</h5>
                <p class="text-secondary small mb-4">Kamu akan logout dari akun</p>
                <div class="d-flex justify-content-center gap-2">
                    <a href="logout.php" class="btn btn-danger rounded-pill px-4">Ya, Logout</a>
                    <button class="btn btn-outline-secondary rounded-pill px-4" data-bs-dismiss="modal">Batal</button>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- BOOTSTRAP JS (WAJIB) -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
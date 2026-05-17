<nav class="navbar navbar-expand-lg navbar-dark bg-dark shadow-sm px-lg-5 py-3 sticky-top">
    <div class="container-fluid">
        <a class="navbar-brand fw-bold fs-4" href="index.php">
            <i class="fa fa-laptop-code me-2 text-primary"></i>IrfanPortfolio
        </a>

        <button class="navbar-toggler" data-bs-toggle="collapse" data-bs-target="#menuNav">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="menuNav">
            <ul class="navbar-nav ms-auto align-items-center">
                <li class="nav-item"><a class="nav-link px-3" href="index.php?page=home">Home</a></li>
                <li class="nav-item"><a class="nav-link px-3" href="index.php?page=about">About Me</a></li>
                <li class="nav-item"><a class="nav-link px-3" href="index.php?page=contact">Contact Me</a></li>

                
               <li class="nav-item dropdown">

    <a class="nav-link dropdown-toggle px-3" href="#" id="myStudiesDrop" role="button" data-bs-toggle="dropdown" aria-expanded="false">
        My Studies
    </a>
   
    <ul class="dropdown-menu dropdown-menu-dark shadow border-secondary" aria-labelledby="myStudiesDrop">
        <li><a class="dropdown-item py-2" href="index.php?page=jenis"><i class="fa fa-layer-group me-2 text-primary"></i> Level</a></li>
        <li><a class="dropdown-item py-2" href="index.php?page=produk"><i class="fa fa-book me-2 text-primary"></i> Studies</a></li>
    </ul>
</li>


                <?php if(isset($_SESSION['role'])){ ?>
                 
                    <li class="nav-item d-flex align-items-center ms-lg-4 mt-3 mt-lg-0">
                        <?php 
                            $isAdmin = ($_SESSION['role'] == 'admin');
                            $glowColor = $isAdmin ? 'rgba(59, 130, 246, 0.5)' : 'rgba(148, 163, 184, 0.5)';
                        ?>
                        <div class="profile-badge-wrapper" style="border-color: <?= $glowColor ?>; box-shadow: 0 0 15px <?= $glowColor ?>;">
                            <div class="avatar-circle" style="border-color: <?= $isAdmin ? '#3b82f6' : '#94a3b8' ?>;">
                                <img src="img/<?= $_SESSION['foto']; ?>" class="img-profile-fit" alt="Profile">
                            </div>
                            <div class="profile-name-box ms-3 text-start">
                                <small style="color: <?= $isAdmin ? '#00d2ff' : '#94a3b8' ?> !important;">
                                    <?= $isAdmin ? 'ADMIN PANEL' : 'VISITOR MODE' ?>
                                </small>
                                <span class="text-white fw-bold" style="font-size: 13px;"><?= $_SESSION['admin']; ?></span>
                            </div>
                        </div>
                        <a href="logout.php" class="btn btn-danger rounded-pill px-4 fw-bold ms-3 btn-sm" onclick="return confirm('Yakin ingin keluar?')">Logout</a>
                    </li>
                <?php } else { ?>
                    <li class="nav-item mt-3 mt-lg-0">
                        <a class="btn btn-primary rounded-pill px-4 ms-lg-3 shadow-sm" href="login.php">Login</a>
                    </li>
                <?php } ?>
            </ul>
        </div>
    </div>
</nav>

<style>
   
    .dropdown-menu-dark { background-color: #1e293b !important; border-radius: 12px; margin-top: 10px; }
    .dropdown-item { font-size: 14px; transition: 0.3s; }
    .dropdown-item:hover { background-color: #3b82f6 !important; color: white !important; }

    
    .profile-badge-wrapper {
        background: linear-gradient(135deg, rgba(30, 41, 59, 0.9), rgba(15, 23, 42, 0.9));
        backdrop-filter: blur(12px); padding: 5px 15px 5px 5px; border-radius: 50px; border: 1px solid; display: flex; align-items: center;
    }
    .avatar-circle { width: 35px; height: 35px; border-radius: 50%; overflow: hidden; border: 2px solid; }
    .img-profile-fit { width: 100%; height: 100%; object-fit: cover; }
    .profile-name-box { display: flex; flex-direction: column; }
    .profile-name-box small { text-transform: uppercase; font-weight: 900; letter-spacing: 1px; font-size: 8px; line-height: 1; }
</style>

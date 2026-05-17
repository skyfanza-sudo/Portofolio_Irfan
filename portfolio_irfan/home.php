<div class="card border-0 shadow-lg rounded-4 overflow-hidden mb-4"
     style="
        background: rgba(30, 41, 59, 0.7);
        backdrop-filter: blur(10px);
        border: 1px solid rgba(255, 255, 255, 0.1);
     ">

    <div class="row g-0 align-items-center">

        <div class="col-md-4">

            <div class="profile-wrapper position-relative h-100">

                <div class="profile-glow"></div>

                <div class="profile-frame">

                    <img src="img/fanfanfan.jpg"
                         class="img-fluid profile-img"
                         alt="Irfan Profile">

                </div>

                <div class="profile-badge">
                    <i class="fa fa-code me-1"></i>
                    Web Developer
                </div>

            </div>

        </div>

        <div class="col-md-8">

            <div class="card-body p-4 p-lg-5">

                <h6 class="text-info fw-bold mb-2"
                    style="letter-spacing: 3px;">
                    MY PROFILE
                </h6>

                <h1 class="fw-bold text-white mb-3">
                    Irfan Mardiansyah
                </h1>

                <p class="text-secondary mb-4"
                   style="font-size: 17px; line-height: 1.9;">

                    Saya mahasiswa Sistem Informasi STT Terpadu Nurul Fikri
                    lahir 18 Maret 2007. Fokus pada Web Development,
                    UI/UX, dan Inovasi Digital.

                    Selain ngoding, saya ahli dalam Analisis Data.
                    Hobi saya mengeksplorasi tren teknologi terbaru
                    dengan cita-cita menjadi Digital Solution Architect
                    yang membawa dampak nyata bagi kemajuan teknologi di Indonesia.

                </p>

                <div class="row g-3 text-center">

                    <div class="col-6 col-md-3">

                        <div class="p-3 rounded-4 stat-box">

                            <h2 class="fw-bold mb-1 text-primary">
                                5+
                            </h2>

                            <small class="text-secondary">
                                Education
                            </small>

                        </div>

                    </div>

                    <div class="col-6 col-md-3">

                        <div class="p-3 rounded-4 stat-box">

                            <h2 class="fw-bold mb-1 text-primary">
                                10+
                            </h2>

                            <small class="text-secondary">
                                Projects
                            </small>

                        </div>

                    </div>

                    <div class="col-6 col-md-3">

                        <div class="p-3 rounded-4 stat-box">

                            <h2 class="fw-bold mb-1 text-primary">
                                3
                            </h2>

                            <small class="text-secondary">
                                Awards
                            </small>

                        </div>

                    </div>

                    <div class="col-6 col-md-3">

                        <div class="p-3 rounded-4 stat-box">

                            <h2 class="fw-bold mb-1 text-primary">
                                100%
                            </h2>

                            <small class="text-secondary">
                                Passion
                            </small>

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </div>

</div>

<div class="row g-4 align-items-stretch">

    <div class="col-md-4 d-flex">
        <?php include 'jenis_list.php'; ?>
    </div>

    <div class="col-md-8">

        <div class="card border-0 shadow-lg rounded-4 p-4 h-100"
             style="
                background: rgba(30, 41, 59, 0.4);
                backdrop-filter: blur(15px);
                border: 1px solid rgba(255, 255, 255, 0.1);
             ">

            <div class="d-flex justify-content-between align-items-center mb-3">

                <h6 class="fw-bold text-white mb-0">
                    <i class="fa fa-graduation-cap me-2 text-primary"></i>
                    Studies Highlights
                </h6>

                <a href="index.php?page=produk"
                   class="btn btn-link text-info text-decoration-none fw-bold p-0"
                   style="font-size: 11px;">

                    View All

                </a>

            </div>

            <?php include 'produk_list.php'; ?>

        </div>

    </div>

</div>

<style>

    body{
        background: #020617;
    }

    .profile-wrapper{
        position: relative;
        height: 100%;
        min-height: 420px;
        display:flex;
        align-items:center;
        justify-content:center;
        padding:20px;
        overflow:hidden;
    }

    .profile-glow{
        position:absolute;
        width:260px;
        height:260px;
        background: rgba(59,130,246,0.25);
        filter: blur(70px);
        border-radius:50%;
        z-index:1;
    }

    .profile-frame{
        position:relative;
        z-index:2;
        width:100%;
        max-width:320px;
        border-radius:30px;
        padding:6px;

        background:
            linear-gradient(
                135deg,
                rgba(59,130,246,0.9),
                rgba(14,165,233,0.7),
                rgba(255,255,255,0.15)
            );

        box-shadow:
            0 0 25px rgba(59,130,246,0.35),
            0 0 60px rgba(14,165,233,0.15);

        transition:0.4s ease;
    }

    .profile-frame:hover{

        transform: translateY(-8px) scale(1.02);

        box-shadow:
            0 0 35px rgba(59,130,246,0.5),
            0 0 80px rgba(14,165,233,0.2);
    }

    .profile-img{
        width:100%;
        height:420px;
        object-fit:cover;
        border-radius:24px;
        display:block;

        filter:
            brightness(0.95)
            contrast(1.05)
            saturate(1.05);
    }

    .profile-badge{

        position:absolute;
        bottom:30px;
        right:30px;
        z-index:3;

        background: rgba(15,23,42,0.8);
        backdrop-filter: blur(10px);

        border:1px solid rgba(255,255,255,0.1);

        color:#fff;
        font-size:12px;
        font-weight:600;

        padding:10px 16px;
        border-radius:999px;

        box-shadow: 0 0 20px rgba(0,0,0,0.25);
    }

    .stat-box{
        background: rgba(59, 130, 246, 0.1);
        border: 1px solid rgba(59, 130, 246, 0.25);
        transition: 0.3s ease;
    }

    .stat-box:hover{
        transform: translateY(-5px);
        box-shadow: 0 0 20px rgba(59, 130, 246, 0.25);
    }

    .btn-primary{
        background-color: #3b82f6 !important;
        border: none !important;
    }

    .btn-primary:hover{
        background-color: #2563eb !important;
        box-shadow: 0 0 15px rgba(59, 130, 246, 0.4);
    }

    @media(max-width:768px){

        .card-body{
            text-align:center;
        }

        .card-body h1{
            font-size:32px;
        }

        .card-body p{
            font-size:14px !important;
        }

        .profile-wrapper{
            min-height:auto;
            padding:25px 20px 10px;
        }

        .profile-frame{
            max-width:260px;
        }

        .profile-img{
            height:320px;
        }

        .profile-badge{
            right:50%;
            transform:translateX(50%);
            bottom:15px;
        }

    }

</style>
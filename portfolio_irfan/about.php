<div class="card border-0 shadow-lg rounded-4 p-4 mb-4 position-relative overflow-hidden"
     style="
        background: rgba(30, 41, 59, 0.55);
        backdrop-filter: blur(15px);
        border: 1px solid rgba(255,255,255,0.08);
        color:white;
     ">

    <!-- BACKGROUND EFFECT -->
    <div class="position-absolute top-0 end-0 rounded-circle"
         style="
            width:220px;
            height:220px;
            background: rgba(59,130,246,0.12);
            filter: blur(70px);
         ">
    </div>

    <!-- HEADER -->
    <div class="text-center mb-4 position-relative">

        <div class="about-icon mx-auto mb-3">
            <i class="fa fa-user-astronaut"></i>
        </div>

        <h2 class="fw-bold mb-2">
            More About Me
        </h2>

        <p class="text-secondary small mb-0">
            Kenali saya lebih dekat melalui passion, impian, dan perjalanan saya
        </p>

    </div>

    <!-- QUICK INFO -->
    <div class="row g-3 mb-4 position-relative">

        <div class="col-md-4">
            <div class="info-box text-center p-3 rounded-4">

                <i class="fa fa-code text-info mb-2 fs-4"></i>

                <h6 class="fw-bold text-white mb-1">
                    Web Developer
                </h6>

                <small class="text-secondary">
                    Frontend & Backend Enthusiast
                </small>

            </div>
        </div>

        <div class="col-md-4">
            <div class="info-box text-center p-3 rounded-4">

                <i class="fa fa-lightbulb text-warning mb-2 fs-4"></i>

                <h6 class="fw-bold text-white mb-1">
                    Creative Thinker
                </h6>

                <small class="text-secondary">
                    Suka desain modern & inovatif
                </small>

            </div>
        </div>

        <div class="col-md-4">
            <div class="info-box text-center p-3 rounded-4">

                <i class="fa fa-bolt text-primary mb-2 fs-4"></i>

                <h6 class="fw-bold text-white mb-1">
                    Fast Learner
                </h6>

                <small class="text-secondary">
                    Cepat memahami teknologi baru
                </small>

            </div>
        </div>

    </div>

    <!-- ACCORDION -->
    <div class="accordion accordion-flush custom-about-acc position-relative"
         id="aboutAcc">

        <!-- HOBBY -->
        <div class="accordion-item bg-transparent border-bottom border-secondary border-opacity-25">

            <h2 class="accordion-header">

                <button class="accordion-button bg-transparent text-white fw-bold py-4"
                        type="button"
                        data-bs-toggle="collapse"
                        data-bs-target="#a1">

                    <i class="fa fa-rocket text-primary me-3"></i>
                    Hobby & Passion

                </button>

            </h2>

            <div id="a1"
                 class="accordion-collapse collapse show"
                 data-bs-parent="#aboutAcc">

                <div class="accordion-body text-secondary"
                     style="line-height:1.8;">

                    Saya sangat antusias dengan dunia teknologi dan kreativitas digital.
                    Saya percaya bahwa teknologi bukan hanya tentang coding,
                    tetapi juga tentang menciptakan pengalaman yang menarik dan bermanfaat.

                    <ul class="mt-3 list-unstyled">

                        <li class="mb-2">
                            <i class="fa fa-check-circle text-info me-2"></i>
                            <b>Coding:</b> Membangun website modern dan responsif.
                        </li>

                        <li class="mb-2">
                            <i class="fa fa-check-circle text-info me-2"></i>
                            <b>UI Design:</b> Mendesain tampilan yang elegan dan nyaman dilihat.
                        </li>

                        <li class="mb-2">
                            <i class="fa fa-check-circle text-info me-2"></i>
                            <b>Editing:</b> Membuat konten visual dan video kreatif.
                        </li>

                        <li>
                            <i class="fa fa-check-circle text-info me-2"></i>
                            <b>Badminton:</b> Menjaga fokus dan stamina melalui olahraga.
                        </li>

                    </ul>

                </div>

            </div>

        </div>

        <!-- CITA CITA -->
        <div class="accordion-item bg-transparent border-bottom border-secondary border-opacity-25">

            <h2 class="accordion-header">

                <button class="accordion-button collapsed bg-transparent text-white fw-bold py-4"
                        type="button"
                        data-bs-toggle="collapse"
                        data-bs-target="#a2">

                    <i class="fa fa-star text-warning me-3"></i>
                    Dreams & Goals

                </button>

            </h2>

            <div id="a2"
                 class="accordion-collapse collapse"
                 data-bs-parent="#aboutAcc">

                <div class="accordion-body text-secondary">

                    Saya memiliki cita-cita untuk menjadi seorang
                    <span class="text-info fw-bold">Full Stack Developer</span>
                    dan membangun startup teknologi yang dapat membantu banyak orang.

                    <div class="row g-3 mt-2">

                        <div class="col-md-6">
                            <div class="dream-box p-3 rounded-4">

                                <i class="fa fa-laptop-code text-info mb-2"></i>

                                <h6 class="text-white fw-bold">
                                    Software Engineer
                                </h6>

                                <small>
                                    Ingin bekerja di perusahaan teknologi besar.
                                </small>

                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="dream-box p-3 rounded-4">

                                <i class="fa fa-rocket text-primary mb-2"></i>

                                <h6 class="text-white fw-bold">
                                    Startup Founder
                                </h6>

                                <small>
                                    Membangun platform digital karya sendiri.
                                </small>

                            </div>
                        </div>

                    </div>

                </div>

            </div>

        </div>

        <!-- KEUNIKAN -->
        <div class="accordion-item bg-transparent border-bottom border-secondary border-opacity-25">

            <h2 class="accordion-header">

                <button class="accordion-button collapsed bg-transparent text-white fw-bold py-4"
                        type="button"
                        data-bs-toggle="collapse"
                        data-bs-target="#a3">

                    <i class="fa fa-fingerprint text-info me-3"></i>
                    My Uniqueness

                </button>

            </h2>

            <div id="a3"
                 class="accordion-collapse collapse"
                 data-bs-parent="#aboutAcc">

                <div class="accordion-body text-secondary">

                    Hal yang membuat saya unik adalah saya suka memadukan
                    logika programming dengan kreativitas desain.

                    <div class="mt-3">

                        <div class="unique-item mb-3">
                            <i class="fa fa-palette text-primary me-2"></i>
                            Suka membuat tampilan website aesthetic & modern.
                        </div>

                        <div class="unique-item mb-3">
                            <i class="fa fa-brain text-info me-2"></i>
                            Cepat belajar teknologi baru secara mandiri.
                        </div>

                        <div class="unique-item">
                            <i class="fa fa-fire text-warning me-2"></i>
                            Selalu penasaran dan senang eksplorasi ide baru.
                        </div>

                    </div>

                </div>

            </div>

        </div>

        <!-- FAVORITE MENU -->
        <div class="accordion-item bg-transparent border-bottom border-secondary border-opacity-25">

            <h2 class="accordion-header">

                <button class="accordion-button collapsed bg-transparent text-white fw-bold py-4"
                        type="button"
                        data-bs-toggle="collapse"
                        data-bs-target="#a4">

                    <i class="fa fa-utensils text-danger me-3"></i>
                    Favorite Menu

                </button>

            </h2>

            <div id="a4"
                 class="accordion-collapse collapse"
                 data-bs-parent="#aboutAcc">

                <div class="accordion-body text-secondary">

                    Makanan favorit saya untuk menemani ngoding:

                    <div class="d-flex flex-wrap gap-2 mt-3">

                        <span class="badge rounded-pill bg-dark border border-secondary px-3 py-2">
                            🍜 Mie Ayam
                        </span>

                        <span class="badge rounded-pill bg-dark border border-secondary px-3 py-2">
                            🍛 Nasi Goreng
                        </span>

                        <span class="badge rounded-pill bg-dark border border-secondary px-3 py-2">
                            🍗 Ayam Geprek
                        </span>

                        <span class="badge rounded-pill bg-dark border border-secondary px-3 py-2">
                            ☕ Americano
                        </span>

                    </div>

                </div>

            </div>

        </div>

        <!-- ORGANIZATION -->
        <div class="accordion-item bg-transparent border-0">

            <h2 class="accordion-header">

                <button class="accordion-button collapsed bg-transparent text-white fw-bold py-4"
                        type="button"
                        data-bs-toggle="collapse"
                        data-bs-target="#a5">

                    <i class="fa fa-users text-success me-3"></i>
                    Organization Experience

                </button>

            </h2>

            <div id="a5"
                 class="accordion-collapse collapse"
                 data-bs-parent="#aboutAcc">

                <div class="accordion-body text-secondary">

                    Saya aktif mengikuti kegiatan organisasi
                    untuk meningkatkan soft skill dan teamwork.

                    <div class="mt-3 p-3 rounded-4 org-box">

                        <h6 class="text-white fw-bold mb-1">
                            BizClub STT NF
                        </h6>

                        <small>
                            Fokus pada pengembangan kewirausahaan berbasis teknologi.
                        </small>

                    </div>

                    <div class="mt-3 p-3 rounded-4 org-box">

                        <h6 class="text-white fw-bold mb-1">
                            Panitia Event Kampus
                        </h6>

                        <small>
                            Terlibat dalam tim kreatif dan perlengkapan seminar kampus.
                        </small>

                    </div>

                </div>

            </div>

        </div>

    </div>

</div>

<style>

    .about-icon{
        width:70px;
        height:70px;
        border-radius:20px;
        background: rgba(59,130,246,0.15);
        border:1px solid rgba(59,130,246,0.2);
        display:flex;
        align-items:center;
        justify-content:center;
        font-size:28px;
        color:#60a5fa;
    }

    .info-box{
        background: rgba(255,255,255,0.03);
        border:1px solid rgba(255,255,255,0.06);
        transition:0.3s ease;
    }

    .info-box:hover{
        transform: translateY(-5px);
        background: rgba(59,130,246,0.08);
        box-shadow: 0 0 20px rgba(59,130,246,0.15);
    }

    .dream-box,
    .org-box{
        background: rgba(255,255,255,0.04);
        border:1px solid rgba(255,255,255,0.06);
    }

    .unique-item{
        background: rgba(255,255,255,0.03);
        border:1px solid rgba(255,255,255,0.05);
        padding:12px;
        border-radius:14px;
    }

    .accordion-button:not(.collapsed){
        background-color: transparent !important;
        color:#60a5fa !important;
        box-shadow:none !important;
    }

    .accordion-button::after{
        filter: invert(1);
    }

    .custom-about-acc .accordion-button:focus{
        box-shadow:none !important;
    }

</style>
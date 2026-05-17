<div id="headerCarousel" class="carousel slide shadow-lg" data-bs-ride="carousel">
    
    <!-- Indikator Slide (Titik di bawah) -->
    <div class="carousel-indicators">
        <button type="button" data-bs-target="#headerCarousel" data-bs-slide-to="0" class="active" aria-current="true" aria-label="Slide 1"></button>
        <button type="button" data-bs-target="#headerCarousel" data-bs-slide-to="1" aria-label="Slide 2"></button>
    </div>

    <div class="carousel-inner">
        
        <!-- SLIDE 1: Welcome / Greeting -->
        <div class="carousel-item active" data-bs-interval="5000">
            <div class="carousel-overlay"></div>
            <!-- Pastikan file img/kamu.png ada di folder img -->
            <img src="img/kamu.png" class="d-block w-100 carousel-img" alt="Irfan Portfolio Header">
            
            <div class="carousel-caption d-flex h-100 align-items-center justify-content-start">
                <div class="text-start" style="z-index: 10; max-width: 800px; padding-left: 5%;">
                    <h5 class="text-info fw-bold mb-3 animate__animated animate__fadeInDown" style="letter-spacing: 2px;">HELLO EVERYONE 👋</h5>
                    <h1 class="display-3 fw-bold text-white mb-3">I'm Irfan Mardiansyah</h1>
                    <p class="lead text-light mb-4 opacity-75">Mahasiswa Teknik Informatika yang memiliki passion di bidang Web Development, Design Interface, dan Digital Innovation.</p>
                    <a href="index.php?page=contact" class="btn btn-primary rounded-pill px-5 py-3 fw-bold shadow-sm">Hire / Contact Me</a>
                </div>
            </div>
        </div>

        <!-- SLIDE 2: Institusi / Campus -->
        <div class="carousel-item" data-bs-interval="5000">
            <div class="carousel-overlay"></div>
            <img src="img/kamu.png" class="d-block w-100 carousel-img" alt="Education Banner">
            
            <div class="carousel-caption d-flex h-100 align-items-center justify-content-center">
                <div class="text-center" style="z-index: 10;">
                    <i class="fa fa-university text-info fa-3x mb-3"></i>
                    <h1 class="display-3 fw-bold text-white">STT Terpadu Nurul Fikri</h1>
                    <p class="fs-5 text-info fw-semibold mt-2">Information Systems Student - Depok, Indonesia</p>
                    <div class="mt-4">
                        <span class="badge rounded-pill bg-primary px-3 py-2 me-2">Semester 2</span>
                        <span class="badge rounded-pill bg-info px-3 py-2 text-dark">Web Developer Student</span>
                    </div>
                </div>
            </div>
        </div>

    </div>

    <!-- Navigasi Panah Kiri & Kanan -->
    <button class="carousel-control-prev" type="button" data-bs-target="#headerCarousel" data-bs-slide="prev" style="z-index: 11;">
        <span class="carousel-control-prev-icon" aria-hidden="true"></span>
        <span class="visually-hidden">Previous</span>
    </button>
    <button class="carousel-control-next" type="button" data-bs-target="#headerCarousel" data-bs-slide="next" style="z-index: 11;">
        <span class="carousel-control-next-icon" aria-hidden="true"></span>
        <span class="visually-hidden">Next</span>
    </button>
</div>

<style>
.carousel-img {
    height: 550px;
    object-fit: cover;
}

#headerCarousel{
    position: relative;
    z-index: 1;
}

.carousel-overlay {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: linear-gradient(to right, rgba(2, 6, 23, 0.9), rgba(2, 6, 23, 0.4));
    z-index: 1;
    pointer-events: none;
}

.carousel-caption{
    z-index: 2;
    pointer-events: none;
}

.carousel-caption a,
.carousel-caption button{
    pointer-events: auto;
}

@media (max-width: 768px) {
    .carousel-img {
        height: 400px;
    }
    .carousel-caption h1 {
        font-size: 2rem;
    }
    .carousel-caption p {
        font-size: 0.9rem;
        width: 100% !important;
    }
}
</style>
 
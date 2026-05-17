<div class="card border-0 shadow-lg rounded-4 sidebar-wrapper" style="background: rgba(30, 41, 59, 0.78); backdrop-filter: blur(15px);">
    
    <!-- HEADER PROFILE -->
    <div class="text-center p-3">
        <img src="img/irfan.jpg" class="profile-pic shadow mb-3" style="border:3px solid #3b82f6; object-fit:cover;">
        <h4 class="fw-bold text-white mb-1">Irfan Mardiansyah</h4>
        <small class="text-info fw-bold d-block mb-3" style="letter-spacing:1px;">WEB DEVELOPER STUDENT</small>

        <div class="small text-secondary text-start px-3 mt-3">
            <p class="mb-2"><i class="fa fa-university text-primary me-2"></i> STT Nurul Fikri</p>
            <p class="mb-2"><i class="fa fa-code text-primary me-2"></i> Sistem Informasi</p>
            <p class="mb-2"><i class="fa fa-calendar text-primary me-2"></i> Semester 2</p>
            <p class="mb-0"><i class="fa fa-location-dot text-primary me-2"></i> Depok, Indonesia</p>
        </div>
    </div>

    <!-- LIST GROUP -->
    <div class="list-group list-group-flush p-3 flex-grow-1">
        
        <a href="index.php?page=home" class="list-group-item list-group-item-action bg-transparent text-white border-0 py-3 d-flex align-items-center mb-2 rounded-3 sidebar-link">
            <div class="icon-box-sidebar me-3"><i class="fas fa-home text-primary"></i></div>
            <span class="small fw-bold">Dashboard Home</span>
        </a>

        <a href="index.php?page=about" class="list-group-item list-group-item-action bg-transparent text-white border-0 py-3 d-flex align-items-center mb-2 rounded-3 sidebar-link">
            <div class="icon-box-sidebar me-3"><i class="fas fa-user text-primary"></i></div>
            <span class="small fw-bold">My Full Profile</span>
        </a>

        <a href="index.php?page=produk" class="list-group-item list-group-item-action bg-transparent text-white border-0 py-3 d-flex align-items-center mb-2 rounded-3 sidebar-link">
            <div class="icon-box-sidebar me-3"><i class="fas fa-graduation-cap text-primary"></i></div>
            <span class="small fw-bold">Studies Journey</span>
        </a>

        <a href="index.php?page=contact" class="list-group-item list-group-item-action bg-transparent text-white border-0 py-3 d-flex align-items-center mb-2 rounded-3 sidebar-link">
            <div class="icon-box-sidebar me-3"><i class="fas fa-paper-plane text-primary"></i></div>
            <span class="small fw-bold">Send Message</span>
        </a>
    </div>

    <!-- SOCIAL -->
       <div class="mt-auto p-4 border-top border-secondary border-opacity-25 text-center">
        <div class="d-flex justify-content-center gap-3">
            <a href="https://instagram.com/skyfanza" target="_blank" class="btn-side-glow">
    <i class="fab fa-instagram"></i>
</a>

<a href="https://wa.me/6288976239985?text=Halo%20Irfan,%20saya%20tertarik%20dengan%20portfolio%20Anda" target="_blank" class="btn-side-glow">
    <i class="fab fa-whatsapp"></i>
</a>

<a href="https://github.com/skyfanza-sudo" target="_blank" class="btn-side-glow">
    <i class="fab fa-github"></i>
</a>
        </div>
    </div>
</div>

<style>
.sidebar-wrapper{ position: sticky; top: 20px; align-self: flex-start; max-height: calc(100vh - 40px); overflow: auto; }
.sidebar-wrapper::-webkit-scrollbar{ width: 8px; }
.sidebar-wrapper::-webkit-scrollbar-thumb{ background: rgba(255,255,255,0.06); border-radius:8px; }
.sidebar-wrapper::-webkit-scrollbar-track{ background: transparent; }
.sidebar-link{
    transition:all .3s ease;
}
.sidebar-link:hover{
    background:rgba(59,130,246,.12)!important;
    color:#60a5fa!important;
    transform:translateX(8px);
}

.icon-box-sidebar{
    width:36px;
    height:36px;
    background:rgba(255,255,255,.04);
    border-radius:12px;
    display:flex;
    align-items:center;
    justify-content:center;
    border:1px solid rgba(255,255,255,.05);
}

.btn-side-glow{
    width:40px;
    height:40px;
    display:flex;
    align-items:center;
    justify-content:center;
    border-radius:12px;
    background:rgba(255,255,255,.04);
    color:#94a3b8;
    border:1px solid rgba(255,255,255,.08);
    text-decoration:none;
    transition:.3s;
}
.btn-side-glow:hover{
    background:#2563eb;
    color:white;
    box-shadow:0 0 15px rgba(37,99,235,.5);
    transform:translateY(-4px);
}
</style>
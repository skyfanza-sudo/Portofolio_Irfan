<style>
    /* Card utama dengan tema Dark Glassmorphism */
    .contact-card-modern {
        background: rgba(30, 41, 59, 0.6);
        backdrop-filter: blur(15px);
        border: 1px solid rgba(255, 255, 255, 0.1);
        border-radius: 30px;
        color: white;
        padding: 50px 30px;
        box-shadow: 0 25px 50px rgba(0,0,0,0.4);
    }

    /* Kotak per masing-masing platform */
    .contact-box {
        background: rgba(15, 23, 42, 0.5);
        border-radius: 20px;
        padding: 30px 20px;
        transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        border: 1px solid rgba(255, 255, 255, 0.05);
        height: 100%;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
    }

    .contact-box:hover {
        transform: translateY(-12px);
        background: rgba(59, 130, 246, 0.1);
        border-color: #3b82f6;
        box-shadow: 0 15px 35px rgba(59, 130, 246, 0.2);
    }

    .social-icon-big {
        font-size: 3.2rem;
        margin-bottom: 20px;
        transition: 0.4s;
    }

    .contact-box:hover .social-icon-big {
        transform: scale(1.1);
    }

    .btn-contact {
        font-weight: 700;
        border-radius: 50px;
        padding: 10px 15px;
        width: 100%;
        transition: 0.3s;
        text-transform: uppercase;
        font-size: 0.8rem;
    }
</style>

<div class="contact-card-modern shadow-lg">
    <div class="text-center mb-5">
        <h2 class="fw-bold mb-2">📬 Get In Touch</h2>
        <p class="text-secondary small">Hubungi saya melalui platform di bawah ini</p>
    </div>

    <div class="row g-3 justify-content-center">

        <!-- WHATSAPP -->
        <div class="col-lg-3 col-md-6">
            <div class="contact-box">
                <i class="fab fa-whatsapp social-icon-big text-success"></i>
                <h6 class="fw-bold">WhatsApp</h6>
                <p class="text-secondary mb-3" style="font-size: 11px;">0889-7623-9985</p>
                <a href="https://wa.me" target="_blank" class="btn btn-success btn-contact">Chat Now</a>
            </div>
        </div>

        <!-- INSTAGRAM -->
        <div class="col-lg-3 col-md-6">
            <div class="contact-box">
                <i class="fab fa-instagram social-icon-big" style="color: #E1306C;"></i>
                <h6 class="fw-bold">Instagram</h6>
                <p class="text-secondary mb-3" style="font-size: 11px;">@skyfanza</p>
                <a href="https://instagram.com" target="_blank" class="btn btn-contact" style="background: #E1306C; color: white;">Follow Me</a>
            </div>
        </div>

        <!-- GITHUB -->
        <div class="col-lg-3 col-md-6">
            <div class="contact-box">
                <i class="fab fa-github social-icon-big text-white"></i>
                <h6 class="fw-bold">GitHub</h6>
                <p class="text-secondary mb-3" style="font-size: 11px;">skyfanza-sudo</p>
                <a href="https://github.com" target="_blank" class="btn btn-contact" style="background: #333; color: white; border: 1px solid #555;">View Repo</a>
            </div>
        </div>

        <!-- EMAIL -->
        <div class="col-lg-3 col-md-6">
            <div class="contact-box">
                <i class="fa fa-envelope social-icon-big text-info"></i>
                <h6 class="fw-bold">Email</h6>
                <p class="text-secondary mb-3" style="font-size: 11px;">skyfanza@gmail.com</p>
                <a href="mailto:skyfanza@gmail.com" class="btn btn-info btn-contact text-white">Send Email</a>
            </div>
        </div>

    </div>

    <div class="text-center mt-5 opacity-50">
        <p class="small mb-0">© 2024 Irfan Portfolio - Let's Connect!</p>
    </div>
</div>

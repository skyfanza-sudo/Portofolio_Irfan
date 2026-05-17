
<div class="row g-0 mt-5">
    <div class="col-12">
        <div class="alert alert-dark text-center mb-0 py-3 border-0 rounded-0 shadow-lg" role="alert" 
             style="background: #0f172a; color: #cbd5e1; border-top: 1px solid rgba(59, 130, 246, 0.3);">
            
            <i class="fa fa-code me-2 text-primary"></i>
            <span class="opacity-75">Copyright © 2026</span> 
            <span class="text-primary fw-bold">Irfan Mardiansyah</span> 
            <span class="opacity-75">Portfolio Website</span>
            
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>

document.addEventListener('DOMContentLoaded', function(){
    if(typeof bootstrap === 'undefined'){
        console.warn('Bootstrap JS not found - dropdowns may not work');
        return;
    }
    var toggles = document.querySelectorAll('.nav-link.dropdown-toggle');
    toggles.forEach(function(el){
        try{
            new bootstrap.Dropdown(el);
        }catch(e){
            // ignore
        }
    });
});
</script>
<script>

(function(){
    document.addEventListener('click', function(e){
        var toggle = e.target.closest('.nav-link.dropdown-toggle');
        if(toggle){
            e.preventDefault();
            var menu = document.querySelector('#' + toggle.getAttribute('aria-controls')) || toggle.nextElementSibling;
            if(menu){
                menu.classList.toggle('show');
                toggle.classList.toggle('show');
            }
        } else {

            document.querySelectorAll('.dropdown-menu.show').forEach(function(m){ m.classList.remove('show'); });
            document.querySelectorAll('.nav-link.dropdown-toggle.show').forEach(function(t){ t.classList.remove('show'); });
        }
    });
})();
</script>


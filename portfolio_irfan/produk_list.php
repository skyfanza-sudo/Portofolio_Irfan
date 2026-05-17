<?php if(isset($_SESSION['role']) && $_SESSION['role']=='admin'){ ?>
    <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-3">
        <div>
            <h3 class="fw-bold text-info mb-1">
                <i class="fa fa-book-open me-2"></i>My Studies Journey
            </h3>
            <small class="text-secondary">Riwayat pendidikan dan perjalanan belajar saya</small>
        </div>

        <a href="index.php?page=produk_form" class="btn btn-info rounded-pill px-4 fw-bold shadow">
            <i class="fa fa-plus-circle me-2"></i>Tambah Studies
        </a>
    </div>
<?php } else { ?>
    <div class="mb-4">
        <h3 class="fw-bold text-info mb-1">
            <i class="fa fa-book-open me-2"></i>My Studies Journey
        </h3>
        <small class="text-secondary">Riwayat pendidikan dan perjalanan belajar saya</small>
    </div>
<?php } ?>


<div class="content-panel p-4 rounded-4 mb-4">
    <div class="row g-4">
        <div class="col-12">
            <!-- Compact 3-column grid for studies -->
            <div class="row g-3 compact-studies-grid">
                <?php
                $sql = "SELECT produk.*, jenis.nama_level FROM produk JOIN jenis ON produk.idlevel=jenis.id";
                $q = $conn->query($sql);

                // gather available sekolah images (robust to small typos)
                $imgDir = __DIR__ . '/img';
                $schoolImgs = [];
                if(is_dir($imgDir)){
                    foreach(scandir($imgDir) as $f){
                        if(is_file($imgDir . DIRECTORY_SEPARATOR . $f) && preg_match('/sekolah/i', $f)){
                            $schoolImgs[] = $f;
                        }
                    }
                    $schoolImgs = array_values(array_unique($schoolImgs));
                }

                foreach($q as $row){
                    $imgSrc = 'img/kamu.png';
                    // prefer foto field if file exists
                    if(!empty($row['foto']) && file_exists(__DIR__ . '/img/' . $row['foto'])){
                        $imgSrc = 'img/' . $row['foto'];
                    }

                    // explicit per-product override: STT Nurul Fikri -> sekollah4.jpg (force early so fallbacks don't overwrite)
                    $lowerAll = strtolower(trim(($row['nama'] ?? '') . ' ' . ($row['sekolah'] ?? '')));
                    if((strpos($lowerAll, 'stt nurul') !== false || strpos($lowerAll, 'stt nurul fikri') !== false) && file_exists(__DIR__ . '/img/sekollah4.jpg')){
                        $imgSrc = 'img/sekollah4.jpg';
                    } else {
                        // if no explicit foto and not the STT override, try school image matching
                        if($imgSrc === 'img/kamu.png'){
                            // explicit mapping overrides (user-specified) with aliases
                            $overrideMap = [
                                ['keys' => ['tk pertiwi','pertiwi','tk'], 'base' => 'sekolah0'],
                                ['keys' => ['sd mekarjaya','sdn mekarjaya','mekarjaya','sd'], 'base' => 'sekolah1'],
                                ['keys' => ['mts yasma','yasma','mts','mts al','al yasma'], 'base' => 'sekolah2'],
                                ['keys' => ['smk raflesia','raflesia','smk'], 'base' => 'sekolah3'],
                                ['keys' => ['stt','stt nurul','stt terpad','stt terpadu','nurul'], 'base' => 'sekollah4'],
                            ];
                            $foundOverride = '';
                            $lowerName = strtolower(trim($row['nama'] ?? '')) . ' ' . strtolower(trim($row['sekolah'] ?? ''));
                            foreach($overrideMap as $map){
                                foreach($map['keys'] as $key){
                                    if(strpos($lowerName, $key) !== false){
                                        // try to find a file in $schoolImgs that contains the base name
                                        // tolerant matching: normalize filenames (collapse repeated letters) before matching
                                        foreach($schoolImgs as $sf){
                                            $norm = preg_replace('/[^a-z0-9]/i','', strtolower($sf));
                                            $norm = preg_replace('/(.)\1+/', '$1', $norm);
                                            if(strpos($norm, strtolower($map['base'])) !== false){ $foundOverride = $sf; break; }
                                        }
                                        if($foundOverride) break 2;
                                    }
                                }
                            }
                            if($foundOverride){
                                $imgSrc = 'img/' . $foundOverride;
                            } else {
                                // try to find matching sekolah images by number or keyword
                                $matched = [];
                                if(!empty($row['sekolah']) && count($schoolImgs)>0){
                                    // numeric match
                                    if(preg_match_all('/\d+/', $row['sekolah'], $nums)){
                                        foreach($nums[0] as $num){
                                            foreach($schoolImgs as $f){
                                                if(strpos($f, (string)$num) !== false) $matched[] = $f;
                                            }
                                        }
                                    }
                                    // keyword match if no numeric
                                    if(empty($matched)){
                                        $parts = preg_split('/\s+/', strtolower($row['sekolah']));
                                        foreach($schoolImgs as $f){
                                            $lf = strtolower($f);
                                            foreach($parts as $p){
                                                if(strlen($p) > 2 && strpos($lf, $p) !== false){
                                                    $matched[] = $f; break;
                                                }
                                            }
                                        }
                                    }
                                }

                                if(!empty($matched)){
                                    $imgSrc = 'img/' . $matched[0];
                                } elseif(count($schoolImgs)>0){
                                    $total = count($schoolImgs);
                                    $idx = isset($row['id']) ? (intval($row['id']) % $total) : 0;
                                    $imgSrc = 'img/' . $schoolImgs[$idx];
                                }
                            }
                        }
                    }
                ?>
                <div class="col-12 col-md-6 col-lg-4">
                    <div class="card border-0 shadow-sm rounded-3 overflow-hidden study-card-dark theme-accent compact-card h-100">
                        <div class="position-relative">
                            <img src="<?= $imgSrc ?>" onerror="this.src='img/kamu.png'" class="card-img-top" style="height:180px; object-fit:cover; filter: brightness(0.95);">
                            <div class="position-absolute top-0 end-0 m-2">
                                <span class="badge rounded-pill px-2 py-1 shadow-sm" style="background: rgba(59,130,246,.85); font-size:10px;">
                                    <i class="fa fa-tag me-1"></i> <?= $row['nama_level'] ?>
                                </span>
                            </div>
                        </div>
                        <div class="card-body p-3 d-flex flex-column text-white">
                            <h6 class="fw-bold mb-1 text-info compact-title"><?= $row['nama'] ?></h6>
                            <div class="text-secondary small mb-2 compact-meta">
                                <i class="fa fa-school me-1 text-primary opacity-75"></i> <?= $row['sekolah'] ?> • <?= $row['tahun_lulus'] ?>
                            </div>
                            <p class="small opacity-75 mb-0 compact-desc">
                                <?= substr($row['keterangan'],0,90) ?>...
                            </p>
                            <?php $cardImgBase = basename($imgSrc); ?>
                            <div class="mt-3 d-flex align-items-center gap-2">
                                <a href="index.php?page=produk_detail&id=<?= $row['id'] ?>&img=<?= urlencode($cardImgBase) ?>" class="text-info text-decoration-none fw-bold small view-link-premium">
                                    View Detail <i class="fa fa-arrow-right ms-2 transition-icon"></i>
                                </a>

                                <?php if(isset($_SESSION['role']) && $_SESSION['role'] === 'admin'): ?>
                                    <a href="index.php?page=produk_form&id=<?= $row['id'] ?>" class="btn btn-sm btn-outline-light rounded-pill px-2 py-0 ms-2" title="Ubah">
                                        <i class="fa fa-edit"></i>
                                    </a>
                                    <a href="index.php?page=produk_hapus&id=<?= $row['id'] ?>" class="btn btn-sm btn-outline-danger rounded-pill px-2 py-0" title="Hapus" onclick="return confirm('Yakin ingin menghapus data ini?');">
                                        <i class="fa fa-trash"></i>
                                    </a>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>
                <?php } ?>
            </div>
        </div>
    </div>
</div>

<style>
/* Compact appearance: smaller images, reduced padding, and no double/background blur */
.study-card-dark{
    /* simplified compact panel - remove double translucent body to avoid dimming text */
    background: rgba(10,14,20,0.35) !important;
    border: 1px solid rgba(255,255,255,0.04) !important;
    transition: transform .18s ease, box-shadow .18s ease;
}
.study-card-dark .card-body{
    background: transparent; /* let the panel background show through */
    padding: .45rem .5rem; /* tighter padding */
}

/* theme blue border accent for cards */
.study-card-dark {
    box-shadow: none;
    border-left: 4px solid transparent; /* space for accent */
}
.study-card-dark .card-img-top{ border-bottom: 1px solid rgba(255,255,255,0.04); }
.study-card-dark.theme-accent{
    border-left-color: #0ea5e9; /* cyan/blue accent to match theme */
}
.study-card-dark:hover.theme-accent{
    transform: translateY(-6px);
    box-shadow: 0 16px 40px rgba(2,6,23,0.45);
    border-left-color: #60a5fa; /* lighter on hover */
}
.study-card-dark:hover{
    transform: translateY(-6px);
    border-color: rgba(59,130,246,0.18) !important;
    box-shadow: 0 12px 30px rgba(0,0,0,0.12) !important;
}
.compact-card .card-img-top { height: 90px; object-fit: cover; filter: brightness(0.98); }
.compact-card .card-body { padding: .4rem .45rem; }
.compact-title { font-size: 13px; margin-bottom: .15rem; color: #60a5fa; }
.compact-meta { font-size: 11px; color: #94a3b8; }
.compact-desc { font-size: 12px; color: #cbd5e1; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden; text-overflow: ellipsis; line-height:1.15 }
.view-link-premium{ font-size: 12px; margin-top: .4rem; color: #60a5fa; display:inline-flex; align-items:center; }
.transition-icon{ transition: transform .25s ease; }
.view-link-premium:hover .transition-icon{ transform: translateX(4px); }
.admin-btn{ width:28px; height:28px; padding:0; display:flex; align-items:center; justify-content:center; }
</style>
<?php
include 'koneksi.php';
if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $q = $conn->query("SELECT produk.*, jenis.nama_level FROM produk JOIN jenis ON produk.idlevel=jenis.id WHERE produk.id='$id'");
    $d = $q->fetch();
    if (!$d) { echo "<div class='alert alert-danger'>Data tidak ditemukan!</div>"; exit; }
}
?>

<style>
   
    .premium-detail-card {
        background: #1e293b;
        border-radius: 30px;
        display: flex;
        flex-wrap: wrap; /* Supaya responsif di HP */
        overflow: hidden;
        border: 1px solid rgba(255, 255, 255, 0.2);
        box-shadow: 0 0 30px rgba(255, 255, 255, 0.15), 0 20px 50px rgba(0,0,0,0.5);
        color: white;
    }

    .detail-photo-side {
        flex: 1;
        min-width: 300px;
        background: #0f172a;
    }

    .detail-photo-side img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        min-height: 450px;
    }

    .detail-content-side {
        flex: 1.3;
        padding: 40px;
        display: flex;
        flex-direction: column;
        justify-content: center;
        min-width: 300px;
    }

    .btn-back-glow {
        background: #3b82f6;
        color: white !important;
        padding: 10px 25px;
        border-radius: 50px;
        text-decoration: none;
        font-weight: bold;
        width: fit-content;
        margin-bottom: 30px;
        box-shadow: 0 5px 15px rgba(59, 130, 246, 0.4);
        transition: 0.3s;
    }

    .btn-back-glow:hover {
        transform: translateX(-5px);
        background: #2563eb;
    }

    .label-jenjang {
        color: #60a5fa;
        text-transform: uppercase;
        font-weight: 900;
        letter-spacing: 4px;
        font-size: 1.5rem;
        margin-bottom: 5px;
        text-shadow: 0 0 10px rgba(59, 130, 246, 0.5);
    }

    .judul-studi {
        font-size: 3rem;
        font-weight: 800;
        line-height: 1.1;
        margin-bottom: 30px;
    }

    .info-badge-row {
        display: flex;
        gap: 30px;
        background: rgba(255,255,255,0.05);
        padding: 15px 25px;
        border-radius: 20px;
        margin-bottom: 30px;
        border: 1px solid rgba(255,255,255,0.1);
    }

    .info-box small { color: #94a3b8; text-transform: uppercase; font-size: 10px; letter-spacing: 1px; }
    .info-box span { display: block; font-weight: 700; font-size: 1.1rem; }

    .deskripsi-teks {
        color: #cbd5e1;
        line-height: 1.7;
        font-size: 1.05rem;
    }
</style>

<div class="premium-detail-card">
  
    <div class="detail-photo-side">
        <?php
        $mainImg = 'img/kamu.png';
        if(!empty($_GET['img']) && preg_match('/^[a-z0-9_\.\-]+$/i', $_GET['img']) && file_exists(__DIR__ . '/img/' . $_GET['img'])){
            $mainImg = 'img/' . $_GET['img'];
        } elseif(!empty($d['foto']) && file_exists(__DIR__ . '/img/' . $d['foto'])){
            $mainImg = 'img/' . $d['foto'];
        } else {
            
            if(!empty($matchedImgs)){
                $mainImg = 'img/' . $matchedImgs[0];
            } elseif(!empty($selectedImgs)){
                $mainImg = 'img/' . $selectedImgs[0];
            } else {
                    
                    $bases = ['sekolah0','sekolah1','sekolah2','sekolah3','sekolah4'];
                    foreach($bases as $base){
                        foreach(scandir(__DIR__ . '/img') as $f){
                            if(!is_file(__DIR__ . '/img/' . $f)) continue;
                            $norm = preg_replace('/[^a-z0-9]/i','', strtolower($f));
                            $norm = preg_replace('/(.)\1+/', '$1', $norm);
                            if(strpos($norm, strtolower($base)) !== false){
                                $mainImg = 'img/' . $f;
                                break 2;
                            }
                        }
                    }
            }
        }
        ?>
        <img id="mainDetailImg" src="<?= $mainImg ?>" onerror="this.src='img/kamu.png'">

        <?php
        // show small gallery of any image with 'sekolah' in the filename (case-insensitive)
        // but pick a subset per product so each product detail shows different images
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

        // Try to match images specifically to this product's 'sekolah' field
        $selectedImgs = [];
        $matchedImgs = [];
        if(!empty($d['sekolah'])){
            // try numeric match first (e.g., 'Sekolah 2' matches files containing '2')
            if(preg_match_all('/\d+/', $d['sekolah'], $nums)){
                foreach($nums[0] as $num){
                    foreach($schoolImgs as $f){
                        if(strpos($f, (string)$num) !== false) $matchedImgs[] = $f;
                    }
                }
            }

            // if no numeric matches, try keyword matching (words from sekolah name)
            if(empty($matchedImgs)){
                $parts = preg_split('/\s+/', strtolower($d['sekolah']));
                foreach($schoolImgs as $f){
                    $lf = strtolower($f);
                    foreach($parts as $p){
                        if(strlen($p) > 2 && strpos($lf, $p) !== false){
                            $matchedImgs[] = $f;
                            break;
                        }
                    }
                }
            }
            $matchedImgs = array_values(array_unique($matchedImgs));
        }

        // If we found matched images for this sekolah, show all of them.
        if(count($matchedImgs) > 0){
            $selectedImgs = $matchedImgs;
        } else {
            // fallback: select a rotated slice of images per product (based on product id)
            $total = count($schoolImgs);
            if($total > 0){
                $start = 0;
                if(isset($d['id'])){
                    $start = intval($d['id']) % $total;
                }
                $take = min(4, $total); // show up to 4 thumbnails
                for($k=0; $k<$take; $k++){
                    $selectedImgs[] = $schoolImgs[($start + $k) % $total];
                }
            }
        }
        ?>

        <?php if(count($selectedImgs)>0){ ?>
            <div id="sekolahThumbs" style="display:flex; gap:8px; padding:12px; background: transparent; justify-content:center;">
                <?php foreach($selectedImgs as $si){ ?>
                    <img src="img/<?= $si ?>" data-src="img/<?= $si ?>" class="sekolah-thumb" style="width:80px; height:60px; object-fit:cover; border-radius:6px; border:1px solid rgba(255,255,255,0.06); cursor:pointer;" onerror="this.src='img/kamu.png'">
                <?php } ?>
            </div>
            <script>
                // thumbnail click swaps main image
                (function(){
                    document.addEventListener('click', function(e){
                        var t = e.target.closest('.sekolah-thumb');
                        if(!t) return;
                        var main = document.querySelector('.detail-photo-side > img');
                        if(main && t.dataset && t.dataset.src){
                            main.src = t.dataset.src;
                        }
                    });
                })();
            </script>
        <?php } ?>
    </div>

    <!-- BAGIAN TEKS (KANAN) -->
    <div class="detail-content-side">
        <a href="index.php?page=produk" class="btn-back-glow">
            <i class="fa fa-arrow-left me-2"></i> Back to List
        </a>

        <div class="label-jenjang"><?= $d['nama_level'] ?></div>
        <h1 class="judul-studi"><?= $d['nama'] ?></h1>

        <div class="info-badge-row">
            <div class="info-box">
                <small>Institution</small>
                <span><?= $d['sekolah'] ?></span>
            </div>
            <div class="info-box">
                <small>Graduated</small>
                <span><?= $d['tahun_lulus'] ?></span>
            </div>
        </div>

        <p class="deskripsi-teks">
            <?= nl2br($d['keterangan']) ?>
        </p>
    </div>
</div>

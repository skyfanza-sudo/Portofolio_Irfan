<?php
$q_jenis = $conn->query("SELECT * FROM jenis ORDER BY id ASC");
$total = $q_jenis->rowCount();

$details = [

    'TK' => [
        'year' => '2011',
        'icon' => 'fa-child',
        'desc' => 'Pendidikan Usia Dini',
        'color'=>'#38bdf8'
    ],

    'SD' => [
        'year' => '2017',
        'icon' => 'fa-pencil-alt',
        'desc' => 'Pendidikan Dasar',
        'color'=>'#3b82f6'
    ],

    'SMP' => [
        'year' => '2020',
        'icon' => 'fa-book',
        'desc' => 'Sekolah Menengah Pertama',
        'color'=>'#6366f1'
    ],

    'SMK' => [
        'year' => '2023',
        'icon' => 'fa-laptop-code',
        'desc' => 'SMK Jurusan Teknik Komputer & Jaringan',
        'color'=>'#06b6d4'
    ],

    'KULIAH' => [
        'year' => 'Present',
        'icon' => 'fa-university',
        'desc' => 'STT Terpadu Nurul Fikri',
        'color'=>'#00d2ff'
    ]

];
?>

<div class="card border-0 shadow-lg rounded-4 p-4 h-100 d-flex flex-column w-100 position-relative overflow-hidden"
     style="
        background: rgba(30, 41, 59, 0.55);
        backdrop-filter: blur(15px);
        border: 1px solid rgba(255, 255, 255, 0.08);
     ">

    <!-- BACKGROUND GLOW -->
    <div class="position-absolute top-0 end-0 rounded-circle"
         style="
            width:180px;
            height:180px;
            background: rgba(59,130,246,0.15);
            filter: blur(60px);
         ">
    </div>

    <!-- HEADER -->
    <div class="d-flex justify-content-between align-items-center mb-4 position-relative">

        <div>
            <h5 class="fw-bold text-white mb-1">
                <i class="fa fa-layer-group me-2 text-primary"></i>
                Levels Journey
            </h5>

            <small class="text-secondary">
                Riwayat perjalanan pendidikan
            </small>
        </div>

        <!-- TOTAL -->
        <div class="rounded-4 px-3 py-2 text-center"
             style="
                background: rgba(59,130,246,0.12);
                border:1px solid rgba(59,130,246,0.2);
                min-width:70px;
             ">

            <h6 class="text-info fw-bold mb-0">
                <?= $total ?>
            </h6>

            <small class="text-secondary" style="font-size:10px;">
                LEVELS
            </small>

        </div>

    </div>

    <!-- MINI STATS -->
    <div class="row g-2 mb-4 position-relative">

        <div class="col-4">
            <div class="mini-box text-center p-2 rounded-4">
                <i class="fa fa-school text-primary mb-2"></i>

                <h6 class="fw-bold text-white mb-0">
                    5+
                </h6>

                <small class="text-secondary">
                    Schools
                </small>
            </div>
        </div>

        <div class="col-4">
            <div class="mini-box text-center p-2 rounded-4">
                <i class="fa fa-code text-info mb-2"></i>

                <h6 class="fw-bold text-white mb-0">
                    IT
                </h6>

                <small class="text-secondary">
                    Focus
                </small>
            </div>
        </div>

        <div class="col-4">
            <div class="mini-box text-center p-2 rounded-4">
                <i class="fa fa-star text-warning mb-2"></i>

                <h6 class="fw-bold text-white mb-0">
                    100%
                </h6>

                <small class="text-secondary">
                    Spirit
                </small>
            </div>
        </div>

    </div>

    <!-- TIMELINE -->
    <div class="timeline-wrapper px-1 flex-grow-1 position-relative">

        <?php
        $no = 1;

        foreach($q_jenis as $j){

            $is_last = ($no == $total);

            $name = strtoupper($j['nama_level']);

            $info = $details[$name] ?? [
                'year' => '-',
                'icon' => 'fa-school',
                'desc' => 'Pendidikan Formal',
                'color' => '#3b82f6'
            ];
        ?>

        <!-- ITEM -->
        <div class="d-flex align-items-start position-relative timeline-item">

            <!-- ICON -->
            <div class="d-flex flex-column align-items-center" style="width:40px;">

                <div class="<?= $is_last ? 'active-pulse' : 'glow-blue' ?> d-flex align-items-center justify-content-center"
                     style="
                        width:32px;
                        height:32px;
                        background: <?= $info['color'] ?>20;
                        border:1px solid <?= $info['color'] ?>50;
                     ">

                    <i class="fa <?= $info['icon'] ?> text-white"
                       style="font-size:12px;">
                    </i>

                </div>

                <?php if(!$is_last){ ?>

                    <div class="line-path"></div>

                <?php } ?>

            </div>

            <!-- CONTENT -->
            <div class="ms-3 flex-grow-1">

                <div class="timeline-card">

                    <div class="d-flex justify-content-between align-items-center mb-1">

                        <h6 class="mb-0 fw-bold <?= $is_last ? 'text-info' : 'text-white' ?>">
                            <?= $j['nama_level'] ?>
                        </h6>

                        <span class="badge rounded-pill bg-primary bg-opacity-25 text-info px-3 py-2">
                            <?= $info['year'] ?>
                        </span>

                    </div>

                    <small class="text-secondary d-block mb-2">
                        <?= $info['desc'] ?>
                    </small>

                    <!-- PROGRESS -->
                    <div class="progress bg-dark bg-opacity-50"
                         style="height:6px;">

                        <div class="progress-bar"
                             style="
                                width: <?= rand(75,100) ?>%;
                                background: linear-gradient(
                                    90deg,
                                    <?= $info['color'] ?>,
                                    #3b82f6
                                );
                             ">
                        </div>

                    </div>

                </div>

            </div>

        </div>

        <?php $no++; } ?>

    </div>

    <!-- FOOTER -->
    <div class="mt-auto pt-4">

        <div class="status-card rounded-4 p-3 d-flex align-items-center">

            <div class="status-icon me-3">
                <i class="fa fa-award text-info"></i>
            </div>

            <div>

                <small class="text-secondary d-block mb-1"
                       style="
                            font-size:10px;
                            letter-spacing:1px;
                       ">
                    CURRENT STATUS
                </small>

                <span class="text-white fw-bold">
                    Semester 2 Student • Information Systems
                </span>

            </div>

        </div>

    </div>

</div>

<style>

    .mini-box{
        background: rgba(255,255,255,0.04);
        border: 1px solid rgba(255,255,255,0.06);
        transition: 0.3s ease;
    }

    .mini-box:hover{
        transform: translateY(-4px);
        background: rgba(59,130,246,0.08);
        box-shadow: 0 0 15px rgba(59,130,246,0.15);
    }

    .timeline-item{
        margin-bottom: 24px;
    }

    .timeline-card{
        background: rgba(255,255,255,0.03);
        border: 1px solid rgba(255,255,255,0.06);
        padding: 14px;
        border-radius: 18px;
        transition: 0.3s ease;
    }

    .timeline-card:hover{
        transform: translateX(5px);
        border-color: rgba(59,130,246,0.3);
        box-shadow: 0 0 20px rgba(59,130,246,0.15);
    }

    .line-path{
        width: 2px;
        min-height: 55px;
        background: linear-gradient(
            to bottom,
            rgba(59,130,246,0.5),
            rgba(255,255,255,0.05)
        );
        margin-top: 5px;
    }

    .glow-blue{
        border-radius: 50%;
        box-shadow: 0 0 15px rgba(59,130,246,0.4);
    }

    .active-pulse{
        border-radius: 50%;
        animation: pulse-ring 2s infinite;
        box-shadow: 0 0 18px #00d2ff;
    }

    .status-card{
        background: rgba(59,130,246,0.1);
        border: 1px solid rgba(59,130,246,0.18);
    }

    .status-icon{
        width:45px;
        height:45px;
        border-radius:14px;
        display:flex;
        align-items:center;
        justify-content:center;
        background: rgba(59,130,246,0.15);
    }

    @keyframes pulse-ring{

        0%{
            transform: scale(0.95);
            opacity:1;
        }

        50%{
            transform: scale(1.1);
            opacity:0.7;
        }

        100%{
            transform: scale(0.95);
            opacity:1;
        }

    }

</style>
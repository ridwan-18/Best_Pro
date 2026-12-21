
<?php

use yii\helpers\Html;
use yii\helpers\Url;
use app\widgets\Alert;

$this->title = 'Summary Produksi - ' . Yii::$app->name;

$request = Yii::$app->request;


$totalPengajuan = (int) ($summary['total_pengajuan'] ?? 0);
$disetujui = (int) ($summary['Inforce'] ?? 0);
$pending = (int) ($summary['pending'] ?? 0);
$ditolak = (int) ($summary['cancel'] ?? 0);

$totalGrossPremium = (float) ($summary['total_gross_premium'] ?? 0);
$totalNetPremium = (float) ($summary['total_net_premium'] ?? 0);
$extra_premium = (float) ($summary['extra_premium'] ?? 0);


$formatNumber = function ($value) {
    return number_format((float) $value, 0, ',', '.');
};

$formatRupiah = function ($value) {
    return 'Rp ' . number_format((float) $value, 0, ',', '.');
};



$filters = [
    'nama' => $request->get('nama', ''),
    'status' => $request->get('status', ''),
    'approve' => $request->get('approve', ''),
    'batch_no' => $request->get('batch_no', ''),
    'start_date' => $request->get('start_date', ''),
    'end_date' => $request->get('end_date', ''),
    'nama_kantor' => $request->get('nama_kantor', ''),
];

?>

<div class="summary-produksi-index">

    <div
        class="modal fade"
        id="search-modal"
        tabindex="-1"
        role="dialog"
        aria-labelledby="searchModalLabel"
        aria-hidden="true"
    >
        <div class="modal-dialog modal-lg" role="document">

            <div class="modal-content">

                <div class="modal-header">

                    <h4 class="modal-title" id="searchModalLabel">
                        <i class="fa fa-search"></i>
                        Filter Summary Produksi
                    </h4>

                    <button
                        type="button"
                        class="close"
                        data-dismiss="modal"
                        aria-label="Close"
                    >
                        <span aria-hidden="true">&times;</span>
                    </button>

                </div>

                <div class="modal-body">

                    <?= Html::beginForm(
                        ['index'],
                        'get',
                        ['id' => 'summary-search-form']
                    ) ?>

                    <div class="row">

                        <div class="col-md-6">
                            <div class="form-group">

                                <?= Html::label(
                                    'Nama Peserta',
                                    'nama'
                                ) ?>

                                <?= Html::textInput(
                                    'nama',
                                    $filters['nama'],
                                    [
                                        'class' => 'form-control',
                                        'id' => 'nama',
                                        'placeholder' => 'Masukkan nama peserta',
                                    ]
                                ) ?>

                            </div>
                        </div>
						
						
						<div class="col-md-6">
							<div class="form-group">

								<?= Html::label(
									'Status Kepesertaan',
									'status'
								) ?>

								<?= Html::checkboxList(
									'status',
									$filters['status'],
									[
										'Pending' => 'Pending',
										'Inforce' => 'Inforce',
										'Cancel' => 'Cancel',
									],
									[
										'separator' => '&nbsp;&nbsp;&nbsp;',
										'itemOptions' => [
											'class' => 'status-checkbox',
										],
									]
								) ?>

							</div>
						</div>

                        <div class="col-md-6">
                            <div class="form-group">

                                <?= Html::label(
                                    'Status Dokumen',
                                    'approve'
                                ) ?>

                                <?= Html::dropDownList(
                                    'approve',
                                    $filters['approve'],
                                    [
                                        '' => 'Semua Status Dokumen',
                                        'DISETUJUI' => 'DISETUJUI',
                                        'DITOLAK' => 'DITOLAK',
                                        'DIPROSES' => 'DIPROSES',
                                        'Menunggu' => 'Menunggu',
                                    ],
                                    [
                                        'class' => 'form-control',
                                        'id' => 'approve',
                                    ]
                                ) ?>

                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group">

                                <?= Html::label(
                                    'Batch Number',
                                    'batch_no'
                                ) ?>

                                <?= Html::textInput(
                                    'batch_no',
                                    $filters['batch_no'],
                                    [
                                        'class' => 'form-control',
                                        'id' => 'batch_no',
                                        'placeholder' => 'Masukkan batch number',
                                    ]
                                ) ?>

                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group">

                                <?= Html::label(
                                    'Tanggal Awal',
                                    'start_date'
                                ) ?>

                                <?= Html::textInput(
                                    'start_date',
                                    $filters['start_date'],
                                    [
                                        'class' => 'form-control dtpckr',
                                        'id' => 'start_date',
                                        'placeholder' => 'YYYY-MM-DD',
                                        'autocomplete' => 'off',
                                    ]
                                ) ?>

                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group">

                                <?= Html::label(
                                    'Tanggal Akhir',
                                    'end_date'
                                ) ?>

                                <?= Html::textInput(
                                    'end_date',
                                    $filters['end_date'],
                                    [
                                        'class' => 'form-control dtpckr',
                                        'id' => 'end_date',
                                        'placeholder' => 'YYYY-MM-DD',
                                        'autocomplete' => 'off',
                                    ]
                                ) ?>

                            </div>
                        </div>

                        <div class="col-md-12">
                            <div class="form-group">

                                <?= Html::label(
                                    'Cabang',
                                    'nama_kantor'
                                ) ?>

                                <?= Html::textInput(
                                    'nama_kantor',
                                    $filters['nama_kantor'],
                                    [
                                        'class' => 'form-control',
                                        'id' => 'nama_kantor',
                                        'placeholder' => 'Masukkan nama cabang',
                                    ]
                                ) ?>

                            </div>
                        </div>

                    </div>

                    <div class="row">

                        <div class="col-md-12 text-right">

                            <?= Html::submitButton(
                                '<i class="fa fa-search"></i> Terapkan Filter',
                                [
                                    'class' => 'btn btn-primary',
                                ]
                            ) ?>

                            <?= Html::a(
                                '<i class="fa fa-refresh"></i> Reset',
                                ['index'],
                                [
                                    'class' => 'btn btn-secondary',
                                ]
                            ) ?>

                        </div>

                    </div>

                    <?= Html::endForm() ?>

                </div>

            </div>

        </div>
    </div>


    <div class="row mb-4 no-print">

        <div class="col-md-6">

            <h2 class="summary-title">
                <i class="fa fa-bar-chart"></i>
                Summary Produksi
            </h2>

            <p class="summary-subtitle">
                Laporan ringkasan produksi dan premi asuransi.
            </p>

        </div>

        <div class="col-md-6 text-right">

            <?= Html::button(
                '<i class="fa fa-search"></i> Filter Data',
                [
                    'class' => 'btn btn-info',
                    'data-toggle' => 'modal',
                    'data-target' => '#search-modal',
                ]
            ) ?>

            <?= Html::button(
                '<i class="fa fa-print"></i> Cetak Laporan',
                [
                    'class' => 'btn btn-success',
                    'onclick' => 'window.print();',
                ]
            ) ?>

            <?= Html::a(
                '<i class="fa fa-refresh"></i> Reset',
                ['index'],
                [
                    'class' => 'btn',
					'style' => 'background-color: #FFF3CD; border-color: #FFE69C; color: #664D03;',
                ]
            ) ?>

        </div>

    </div>


    <?= Alert::widget() ?>

    <div class="report-print-header">

        <h2>SUMMARY PRODUKSI</h2>

        <h4>ASURANSI JIWA SYARIAH</h4>

        <p>
            Periode:
            <?= Html::encode(
                $filters['start_date'] !== ''
                    ? $filters['start_date']
                    : 'Semua Tanggal'
            ) ?>

            s/d

            <?= Html::encode(
                $filters['end_date'] !== ''
                    ? $filters['end_date']
                    : 'Sekarang'
            ) ?>
        </p>

        <?php if ($filters['nama_kantor'] !== ''): ?>
            <p>
                Cabang:
                <?= Html::encode($filters['nama_kantor']) ?>
            </p>
        <?php endif; ?>

        <p>
            Dicetak pada:
            <?= date('d-m-Y H:i:s') ?>
        </p>

        <hr>

    </div>
	
	<div class="row digital-summary-section">

    <!-- JAM DIGITAL -->
    <div class="col-lg-6 col-md-6 col-sm-12">
        <div class="digital-clock-card">
            <div class="clock-icon">
                <i class="fa fa-clock-o"></i>
            </div>

            <div class="clock-label">WAKTU SEKARANG</div>

            <div id="digital-clock" class="digital-clock">
                00:00:00
            </div>

            <div id="digital-date" class="digital-date">
                Memuat tanggal...
            </div>
        </div>
    </div>

    <!-- SUMMARY TOTAL PENGAJUAN -->
    <div class="col-lg-6 col-md-6 col-sm-12">
        <div class="total-application-card">

            <div class="application-icon">
                <i class="fa fa-file-text-o"></i>
            </div>

            <div class="application-label">
                TOTAL PENGAJUAN HARI INI
            </div>

            <div class="application-value">
                <?= number_format((int) $totalPengajuanHariIni, 0, ',', '.') ?>
            </div>

            <div class="application-description">
				Pengajuan tanggal <?= date('d-m-Y') ?>
			</div>

        </div>
    </div>

</div>

    <div class="row summary-cards">



        <div class="col-lg-3 col-md-6">

            <div class="card-box summary-card">

                <div class="row align-items-center">

                    <div class="col-8">

                        <p class="summary-label">
                            Total Pengajuan
                        </p>

                        <h3 class="summary-value">
                            <?= $formatNumber($totalPengajuan) ?>
                        </h3>

                    </div>

                    <div class="col-4 text-right">

                        <i class="fa fa-file-text-o summary-icon"></i>

                    </div>

                </div>

            </div>

        </div>


        <div class="col-lg-3 col-md-6">

            <div class="card-box summary-card">

                <div class="row align-items-center">

                    <div class="col-8">

                        <p class="summary-label">
                            Disetujui / Inforce
                        </p>

                        <h3 class="summary-value">
                            <?= $formatNumber($disetujui) ?>
                        </h3>

                    </div>

                    <div class="col-4 text-right">

                        <i class="fa fa-check-circle summary-icon"></i>

                    </div>

                </div>

            </div>

        </div>


        <div class="col-lg-3 col-md-6">

            <div class="card-box summary-card">

                <div class="row align-items-center">

                    <div class="col-8">

                        <p class="summary-label">
                            Pending
                        </p>

                        <h3 class="summary-value">
                            <?= $formatNumber($pending) ?>
                        </h3>

                    </div>

                    <div class="col-4 text-right">

                        <i class="fa fa-clock-o summary-icon"></i>

                    </div>

                </div>

            </div>

        </div>



        <div class="col-lg-3 col-md-6">

            <div class="card-box summary-card">

                <div class="row align-items-center">

                    <div class="col-8">

                        <p class="summary-label">
                            Cancel
                        </p>

                        <h3 class="summary-value">
                            <?= $formatNumber($ditolak) ?>
                        </h3>

                    </div>

                    <div class="col-4 text-right">

                        <i class="fa fa-times-circle summary-icon"></i>

                    </div>

                </div>

            </div>

        </div>

    </div>

    <?php
    $statusTotal = max(1, $totalPengajuan);
    $persenInforce = min(100, round(($disetujui / $statusTotal) * 100, 1));
    $persenPending = min(100, round(($pending / $statusTotal) * 100, 1));
    $persenCancel = min(100, round(($ditolak / $statusTotal) * 100, 1));

    $premiumMax = max(1, $totalGrossPremium, $extra_premium, $totalNetPremium);
    $grossWidth = min(100, round(($totalGrossPremium / $premiumMax) * 100, 1));
    $extraWidth = min(100, round(($extra_premium / $premiumMax) * 100, 1));
    $netWidth = min(100, round(($totalNetPremium / $premiumMax) * 100, 1));
    ?>

    <div class="row dashboard-charts">
        <div class="col-lg-6 col-md-12">
            <div class="card-box dashboard-panel">
                <div class="dashboard-panel-heading">
                    <div>
                        <h4 class="header-title"><i class="fa fa-pie-chart"></i> Komposisi Status Pengajuan</h4>
                        <p class="dashboard-muted">Ringkasan status berdasarkan data hasil filter.</p>
                    </div>
                </div>

                <div class="status-chart-layout">
                    <div class="status-donut"
                         style="--inforce: <?= $persenInforce ?>; --pending: <?= $persenPending ?>; --cancel: <?= $persenCancel ?>;">
                        <div class="status-donut-center">
                            <strong><?= $formatNumber($totalPengajuan) ?></strong>
                            <span>Total Pengajuan</span>
                        </div>
                    </div>

                    <div class="status-legend">
                        <div class="legend-item">
                            <span class="legend-dot dot-inforce"></span>
                            <span>Disetujui / Inforce</span>
                            <strong><?= $formatNumber($disetujui) ?></strong>
                            <small><?= $persenInforce ?>%</small>
                        </div>
                        <div class="legend-item">
                            <span class="legend-dot dot-pending"></span>
                            <span>Pending</span>
                            <strong><?= $formatNumber($pending) ?></strong>
                            <small><?= $persenPending ?>%</small>
                        </div>
                        <div class="legend-item">
                            <span class="legend-dot dot-cancel"></span>
                            <span>Cancel</span>
                            <strong><?= $formatNumber($ditolak) ?></strong>
                            <small><?= $persenCancel ?>%</small>
                        </div>
                    </div>
                </div>
                <p class="dashboard-chart-note">Persentase dihitung dari Total Pengajuan.</p>
            </div>
        </div>

        <div class="col-lg-6 col-md-12">
            <div class="card-box dashboard-panel">
                <div class="dashboard-panel-heading">
                    <div>
                        <h4 class="header-title"><i class="fa fa-bar-chart"></i> Perbandingan Premi</h4>
                        <p class="dashboard-muted">Perbandingan nilai premi dalam Rupiah.</p>
                    </div>
                </div>

                <div class="premium-chart">
                    <div class="premium-chart-item">
                        <div class="premium-chart-label">
                            <span><i class="premium-dot gross-dot"></i> Gross Premium</span>
                            <strong><?= $formatRupiah($totalGrossPremium) ?></strong>
                        </div>
                        <div class="premium-track">
                            <div class="premium-bar gross-bar" style="width: <?= $grossWidth ?>%;"></div>
                        </div>
                    </div>

                    <div class="premium-chart-item">
                        <div class="premium-chart-label">
                            <span><i class="premium-dot extra-dot"></i> Extra Premium</span>
                            <strong><?= $formatRupiah($extra_premium) ?></strong>
                        </div>
                        <div class="premium-track">
                            <div class="premium-bar extra-bar" style="width: <?= $extraWidth ?>%;"></div>
                        </div>
                    </div>

                    <div class="premium-chart-item">
                        <div class="premium-chart-label">
                            <span><i class="premium-dot net-dot"></i> Nett Premium </span>
                            <strong><?= $formatRupiah($totalNetPremium) ?></strong>
                        </div>
                        <div class="premium-track">
                            <div class="premium-bar net-bar" style="width: <?= $netWidth ?>%;"></div>
                        </div>
                    </div>
                </div>
                <p class="dashboard-chart-note">Panjang batang dibandingkan dengan nilai premi terbesar pada ringkasan ini.</p>
            </div>
        </div>
    </div>

    <div class="row dashboard-premium-cards">
        <div class="col-lg-4 col-md-4 col-sm-12">
            <div class="premium-summary-card gross-summary">
                <div class="premium-summary-icon"><i class="fa fa-money"></i></div>
                <div class="premium-summary-content">
                    <span>Total Gross Premium</span>
                    <strong><?= $formatRupiah($totalGrossPremium) ?></strong>
                    <small>Premi bruto</small>
                </div>
            </div>
        </div>
        <div class="col-lg-4 col-md-4 col-sm-12">
            <div class="premium-summary-card extra-summary">
                <div class="premium-summary-icon"><i class="fa fa-plus-circle"></i></div>
                <div class="premium-summary-content">
                    <span>Total Extra Premium</span>
                    <strong><?= $formatRupiah($extra_premium) ?></strong>
                    <small>Premi tambahan</small>
                </div>
            </div>
        </div>
        <div class="col-lg-4 col-md-4 col-sm-12">
            <div class="premium-summary-card net-summary">
                <div class="premium-summary-icon"><i class="fa fa-credit-card"></i></div>
                <div class="premium-summary-content">
                    <span>Total Nett Premium</span>
                    <strong><?= $formatRupiah($totalNetPremium) ?></strong>
                    <small>Premi gross + extra premi</small>
                </div>
            </div>
        </div>
    </div>



    <?php
    // Data ini harus dikirim dari actionIndex() controller sebagai $monthlySummary.
    // Format tiap baris: bulan, total_pengajuan, Inforce, pending, cancel,
    // total_gross_premium, extra_premium, total_net_premium.
    $monthlyRows = isset($monthlySummary) && is_array($monthlySummary)
        ? $monthlySummary
        : [];

    $namaBulan = [
        1 => 'Januari', 2 => 'Februari', 3 => 'Maret',
        4 => 'April', 5 => 'Mei', 6 => 'Juni',
        7 => 'Juli', 8 => 'Agustus', 9 => 'September',
        10 => 'Oktober', 11 => 'November', 12 => 'Desember',
    ];

    $monthlyByNumber = [];
    foreach ($monthlyRows as $row) {
        $bulan = (int) ($row['bulan'] ?? 0);
        if ($bulan >= 1 && $bulan <= 12) {
            $monthlyByNumber[$bulan] = $row;
        }
    }

    $monthlyMaxPengajuan = 1;
    $monthlyMaxPremium = 1;
    for ($i = 1; $i <= 12; $i++) {
        $r = $monthlyByNumber[$i] ?? [];
        $monthlyMaxPengajuan = max($monthlyMaxPengajuan, (int) ($r['total_pengajuan'] ?? 0));
        $monthlyMaxPremium = max(
            $monthlyMaxPremium,
            (float) ($r['total_gross_premium'] ?? 0),
            (float) ($r['extra_premium'] ?? 0),
            (float) ($r['total_net_premium'] ?? 0)
        );
    }
    $tahunDashboard = (int) $request->get('tahun', date('Y'));
    ?>

    <div class="monthly-dashboard card-box">
        <div class="monthly-dashboard-header">
            <div>
                <h4 class="header-title"><i class="fa fa-calendar"></i> Dashboard Produksi Per Bulan</h4>
                <p class="monthly-subtitle">Tren pengajuan dan premi selama satu tahun.</p>
            </div>
            <?= Html::beginForm(['index'], 'get', ['class' => 'monthly-year-filter no-print']) ?>
                <?php
                // Pertahankan filter yang sedang dipakai pada halaman.
                foreach ($filters as $key => $value) {
                    if ($value !== '') {
                        echo Html::hiddenInput($key, $value);
                    }
                }
                ?>
                <label for="tahun-dashboard">Tahun</label>
                <?= Html::dropDownList(
                    'tahun',
                    $tahunDashboard,
                    array_combine(
                        range((int) date('Y') - 5, (int) date('Y') + 1),
                        range((int) date('Y') - 5, (int) date('Y') + 1)
                    ),
                    ['class' => 'form-control', 'id' => 'tahun-dashboard', 'onchange' => 'this.form.submit()']
                ) ?>
            <?= Html::endForm() ?>
        </div>

        <div class="monthly-chart">
            <div class="monthly-chart-legend">
                <span><i class="monthly-legend-dot monthly-count-dot"></i> Jumlah Pengajuan</span>
                <span><i class="monthly-legend-dot monthly-gross-dot"></i> Gross Premium</span>
                <span><i class="monthly-legend-dot monthly-net-dot"></i> Nett Premium</span>
            </div>
            <div class="monthly-bars">
                <?php for ($i = 1; $i <= 12; $i++):
                    $r = $monthlyByNumber[$i] ?? [];
                    $jumlah = (int) ($r['total_pengajuan'] ?? 0);
                    $gross = (float) ($r['total_gross_premium'] ?? 0);
                    $net = (float) ($r['total_net_premium'] ?? 0);
                    $countHeight = min(100, round(($jumlah / $monthlyMaxPengajuan) * 100));
                    $grossHeight = min(100, round(($gross / $monthlyMaxPremium) * 100));
                    $netHeight = min(100, round(($net / $monthlyMaxPremium) * 100));
                ?>
                    <div class="monthly-bar-column" title="<?= Html::encode($namaBulan[$i]) ?>">
                        <div class="monthly-bar-values">
                            <span><?= $formatNumber($jumlah) ?></span>
                        </div>
                        <div class="monthly-bar-area">
                            <div class="monthly-bar monthly-count-bar" style="height: <?= $countHeight ?>%;" title="Pengajuan: <?= $formatNumber($jumlah) ?>"></div>
                            <div class="monthly-bar monthly-gross-bar" style="height: <?= $grossHeight ?>%;" title="Gross: <?= Html::encode($formatRupiah($gross)) ?>"></div>
                            <div class="monthly-bar monthly-net-bar" style="height: <?= $netHeight ?>%;" title="Nett: <?= Html::encode($formatRupiah($net)) ?>"></div>
                        </div>
                        <span class="monthly-month-label"><?= substr($namaBulan[$i], 0, 3) ?></span>
                    </div>
                <?php endfor; ?>
            </div>
            <p class="monthly-chart-footnote">Batang pengajuan memakai skala jumlah pengajuan; batang premi memakai skala nilai premi. Arahkan kursor ke batang untuk melihat nilai.</p>
        </div>

        <div class="table-responsive monthly-table-wrap">
            <table class="table table-bordered monthly-table">
                <thead>
                    <tr>
                        <th>Bulan</th>
                        <th class="text-right">Pengajuan</th>
                        <th class="text-right">Inforce</th>
                        <th class="text-right">Pending</th>
                        <th class="text-right">Cancel</th>
                        <th class="text-right">Gross Premium</th>
                        <th class="text-right">Extra Premium</th>
                        <th class="text-right">Nett Premium</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $monthlyTotals = [
                        'total_pengajuan' => 0, 'Inforce' => 0, 'pending' => 0,
                        'cancel' => 0, 'total_gross_premium' => 0,
                        'extra_premium' => 0, 'total_net_premium' => 0,
                    ];
                    for ($i = 1; $i <= 12; $i++):
                        $r = $monthlyByNumber[$i] ?? [];
                        foreach ($monthlyTotals as $key => $unused) {
                            $monthlyTotals[$key] += (float) ($r[$key] ?? 0);
                        }
                    ?>
                        <tr>
                            <td><?= Html::encode($namaBulan[$i]) ?></td>
                            <td class="text-right"><?= $formatNumber($r['total_pengajuan'] ?? 0) ?></td>
                            <td class="text-right"><?= $formatNumber($r['Inforce'] ?? 0) ?></td>
                            <td class="text-right"><?= $formatNumber($r['pending'] ?? 0) ?></td>
                            <td class="text-right"><?= $formatNumber($r['cancel'] ?? 0) ?></td>
                            <td class="text-right"><?= $formatRupiah($r['total_gross_premium'] ?? 0) ?></td>
                            <td class="text-right"><?= $formatRupiah($r['extra_premium'] ?? 0) ?></td>
                            <td class="text-right"><?= $formatRupiah($r['total_net_premium'] ?? 0) ?></td>
                        </tr>
                    <?php endfor; ?>
                </tbody>
                <tfoot>
                    <tr>
                        <th>TOTAL</th>
                        <th class="text-right"><?= $formatNumber($monthlyTotals['total_pengajuan']) ?></th>
                        <th class="text-right"><?= $formatNumber($monthlyTotals['Inforce']) ?></th>
                        <th class="text-right"><?= $formatNumber($monthlyTotals['pending']) ?></th>
                        <th class="text-right"><?= $formatNumber($monthlyTotals['cancel']) ?></th>
                        <th class="text-right"><?= $formatRupiah($monthlyTotals['total_gross_premium']) ?></th>
                        <th class="text-right"><?= $formatRupiah($monthlyTotals['extra_premium']) ?></th>
                        <th class="text-right"><?= $formatRupiah($monthlyTotals['total_net_premium']) ?></th>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>
	
	
	
	
	
	
<?php

use yii\helpers\Html;
use yii\helpers\Url;

// ==========================================
// DATA LAPORAN MINGGUAN
// ==========================================

$weeklyRows = isset($weeklySummary) && is_array($weeklySummary)
    ? $weeklySummary
    : [];

$namaBulan = [
    1 => 'Januari',
    2 => 'Februari',
    3 => 'Maret',
    4 => 'April',
    5 => 'Mei',
    6 => 'Juni',
    7 => 'Juli',
    8 => 'Agustus',
    9 => 'September',
    10 => 'Oktober',
    11 => 'November',
    12 => 'Desember',
];

// ==========================================
// TAHUN DAN BULAN TERPILIH
// ==========================================

$tahunWeekly = (int) (
    Yii::$app->request->get('tahun')
    ?: ($tahunWeekly ?? date('Y'))
);

$bulanWeekly = (int) (
    Yii::$app->request->get('bulan')
    ?: ($bulanWeekly ?? date('n'))
);

// ==========================================
// KELOMPOKKAN DATA PER MINGGU
// ==========================================

$weeklyByNumber = [];

foreach ($weeklyRows as $row) {

    $minggu = (int) ($row['minggu'] ?? 0);

    if ($minggu >= 1 && $minggu <= 5) {
        $weeklyByNumber[$minggu] = $row;
    }
}

// ==========================================
// NILAI MAKSIMUM GRAFIK
// ==========================================

$weeklyMaxPengajuan = 1;
$weeklyMaxPremium = 1;

for ($i = 1; $i <= 5; $i++) {

    $r = $weeklyByNumber[$i] ?? [];

    $weeklyMaxPengajuan = max(
        $weeklyMaxPengajuan,
        (int) ($r['total_pengajuan'] ?? 0)
    );

    $weeklyMaxPremium = max(
        $weeklyMaxPremium,
        (float) ($r['total_gross_premium'] ?? 0),
        (float) ($r['extra_premium'] ?? 0),
        (float) ($r['total_net_premium'] ?? 0)
    );
}

// ==========================================
// TOTAL DATA
// ==========================================

$weeklyTotals = [
    'total_pengajuan' => 0,
    'Inforce' => 0,
    'pending' => 0,
    'cancel' => 0,
    'total_gross_premium' => 0,
    'extra_premium' => 0,
    'total_net_premium' => 0,
];

foreach ($weeklyRows as $r) {

    foreach ($weeklyTotals as $key => $unused) {

        $weeklyTotals[$key] +=
            (float) ($r[$key] ?? 0);
    }
}

?>

<div class="weekly-dashboard card-box">

    <!-- ==================================
         HEADER DAN FILTER
    =================================== -->

    <div class="weekly-dashboard-header">

        <div>
            <h4 class="header-title">
                <i class="fa fa-calendar-check-o"></i>
                Dashboard Produksi Per Minggu
            </h4>

            <p class="weekly-subtitle">
                Tren pengajuan dan premi berdasarkan minggu dalam satu bulan.
            </p>

            <p class="weekly-selected-period">
                <i class="fa fa-calendar"></i>
                Periode:
                <strong>
                    <?= Html::encode($namaBulan[$bulanWeekly] ?? '-') ?>
                    <?= Html::encode($tahunWeekly) ?>
                </strong>
            </p>
        </div>

        <?= Html::beginForm(['index'], 'get', [
            'class' => 'weekly-filter no-print'
        ]) ?>

            <?php
            // Pertahankan filter lain
            if (isset($filters) && is_array($filters)) {

                foreach ($filters as $key => $value) {

                    // Jangan membuat parameter tahun/bulan ganda
                    if (in_array($key, ['tahun', 'bulan'], true)) {
                        continue;
                    }

                    if ($value !== null && $value !== '') {
                        echo Html::hiddenInput($key, $value);
                    }
                }
            }
            ?>

            <div class="weekly-filter-item">

                <label>Tahun</label>

                <?= Html::dropDownList(
                    'tahun',
                    $tahunWeekly,
                    array_combine(
                        range(date('Y') - 5, date('Y') + 1),
                        range(date('Y') - 5, date('Y') + 1)
                    ),
                    [
                        'class' => 'form-control',
                        'onchange' => 'this.form.submit()'
                    ]
                ) ?>

            </div>

            <div class="weekly-filter-item">

                <label>Bulan</label>

                <?= Html::dropDownList(
                    'bulan',
                    $bulanWeekly,
                    $namaBulan,
                    [
                        'class' => 'form-control',
                        'onchange' => 'this.form.submit()'
                    ]
                ) ?>

            </div>

        <?= Html::endForm() ?>

    </div>


    <!-- ==================================
         GRAFIK MINGGUAN
    =================================== -->

    <div class="weekly-chart">

        <div class="weekly-chart-legend">

            <span>
                <i class="weekly-dot weekly-count-dot"></i>
                Jumlah Pengajuan
            </span>

            <span>
                <i class="weekly-dot weekly-gross-dot"></i>
                Gross Premium
            </span>

            <span>
                <i class="weekly-dot weekly-net-dot"></i>
                Nett Premium
            </span>

        </div>

        <div class="weekly-bars">

            <?php for ($i = 1; $i <= 5; $i++): ?>

                <?php

                $r = $weeklyByNumber[$i] ?? [];

                $jumlah = (int) ($r['total_pengajuan'] ?? 0);

                $gross = (float) (
                    $r['total_gross_premium'] ?? 0
                );

                $net = (float) (
                    $r['total_net_premium'] ?? 0
                );

                $countHeight = min(
                    100,
                    round(($jumlah / $weeklyMaxPengajuan) * 100)
                );

                $grossHeight = min(
                    100,
                    round(($gross / $weeklyMaxPremium) * 100)
                );

                $netHeight = min(
                    100,
                    round(($net / $weeklyMaxPremium) * 100)
                );

                ?>

                <div class="weekly-bar-column">

                    <div class="weekly-bar-values">
                        <span>
                            <?= $formatNumber($jumlah) ?>
                        </span>
                    </div>

                    <div class="weekly-bar-area">

                        <div
                            class="weekly-bar weekly-count-bar"
                            style="height: <?= $countHeight ?>%;"
                            title="Pengajuan: <?= $formatNumber($jumlah) ?>">
                        </div>

                        <div
                            class="weekly-bar weekly-gross-bar"
                            style="height: <?= $grossHeight ?>%;"
                            title="Gross: <?= Html::encode($formatRupiah($gross)) ?>">
                        </div>

                        <div
                            class="weekly-bar weekly-net-bar"
                            style="height: <?= $netHeight ?>%;"
                            title="Nett: <?= Html::encode($formatRupiah($net)) ?>">
                        </div>

                    </div>

                    <span class="weekly-month-label">
                        Minggu <?= $i ?>
                    </span>

                </div>

            <?php endfor; ?>

        </div>

        <p class="weekly-chart-footnote">
            Grafik membandingkan jumlah pengajuan dan nilai premi setiap minggu.
            Arahkan kursor ke batang untuk melihat nilai.
        </p>

    </div>


    <!-- ==================================
         TABEL LAPORAN MINGGUAN
    =================================== -->

    <div class="table-responsive weekly-table-wrap">

        <table class="table table-bordered weekly-table">

            <thead>
                <tr>
                    <th>Minggu</th>
                    <th class="text-right">Pengajuan</th>
                    <th class="text-right">Inforce</th>
                    <th class="text-right">Pending</th>
                    <th class="text-right">Cancel</th>
                    <th class="text-right">Gross Premium</th>
                    <th class="text-right">Extra Premium</th>
                    <th class="text-right">Nett Premium</th>
                </tr>
            </thead>

            <tbody>

                <?php for ($i = 1; $i <= 5; $i++): ?>

                    <?php

                    $r = $weeklyByNumber[$i] ?? [];

                    ?>

                    <tr>

                        <td>
                            <strong>Minggu <?= $i ?></strong>
                        </td>

                        <td class="text-right">
                            <?= $formatNumber($r['total_pengajuan'] ?? 0) ?>
                        </td>

                        <td class="text-right">
                            <?= $formatNumber($r['Inforce'] ?? 0) ?>
                        </td>

                        <td class="text-right">
                            <?= $formatNumber($r['pending'] ?? 0) ?>
                        </td>

                        <td class="text-right">
                            <?= $formatNumber($r['cancel'] ?? 0) ?>
                        </td>

                        <td class="text-right">
                            <?= $formatRupiah($r['total_gross_premium'] ?? 0) ?>
                        </td>

                        <td class="text-right">
                            <?= $formatRupiah($r['extra_premium'] ?? 0) ?>
                        </td>

                        <td class="text-right">
                            <?= $formatRupiah($r['total_net_premium'] ?? 0) ?>
                        </td>

                    </tr>

                <?php endfor; ?>

            </tbody>

            <tfoot>

                <tr>

                    <th>TOTAL</th>

                    <th class="text-right">
                        <?= $formatNumber($weeklyTotals['total_pengajuan']) ?>
                    </th>

                    <th class="text-right">
                        <?= $formatNumber($weeklyTotals['Inforce']) ?>
                    </th>

                    <th class="text-right">
                        <?= $formatNumber($weeklyTotals['pending']) ?>
                    </th>

                    <th class="text-right">
                        <?= $formatNumber($weeklyTotals['cancel']) ?>
                    </th>

                    <th class="text-right">
                        <?= $formatRupiah($weeklyTotals['total_gross_premium']) ?>
                    </th>

                    <th class="text-right">
                        <?= $formatRupiah($weeklyTotals['extra_premium']) ?>
                    </th>

                    <th class="text-right">
                        <?= $formatRupiah($weeklyTotals['total_net_premium']) ?>
                    </th>

                </tr>

            </tfoot>

        </table>

    </div>

</div>


	
	
	
	

    <div class="row mt-3">

        <div class="col-12">

            <div class="card-box reporting-box">

                <div class="row mb-3">

                    <div class="col-md-8">

                        <h4 class="header-title">
                            Ringkasan Produksi dan Premi
                        </h4>

                        <p class="text-muted mb-0">
                            Data berdasarkan filter yang dipilih.
                        </p>

                    </div>

                    <div class="col-md-4 text-right no-print">

                        <span class="report-badge">
                            Laporan Produksi
                        </span>

                    </div>

                </div>


                <div class="table-responsive">

                    <table class="table table-hover table-bordered reporting-table">

                        <thead>
                            <tr>
                                <th class="text-center">No</th>
                                <th class="text-right">Total Pengajuan</th>
                                <th class="text-right">Disetujui</th>
                                <th class="text-right">Pending</th>
                                <th class="text-right">Cancel</th>
                                <th class="text-right">Total Gross Premium</th>
								<th class="text-right">Total Extra Premium</th>
                                <th class="text-right">Total Nett Premium</th>
                                <th class="text-center no-print">Action</th>
                            </tr>
                        </thead>

                        <tbody>

                            <tr>

                                <td class="text-center">
                                    1
                                </td>

                                <td class="text-right">
                                    <?= $formatNumber($totalPengajuan) ?>
                                </td>

                                <td class="text-right">
                                    <?= $formatNumber($disetujui) ?>
                                </td>

                                <td class="text-right">
                                    <?= $formatNumber($pending) ?>
                                </td>

                                <td class="text-right">
                                    <?= $formatNumber($ditolak) ?>
                                </td>

                                <td class="text-right">
                                    <?= $formatRupiah($totalGrossPremium) ?>
                                </td>

                                <td class="text-right">
                                    <?= $formatRupiah($extra_premium) ?>
                                </td>
								
								<td class="text-right">
                                    <?= $formatRupiah($totalNetPremium) ?>
                                </td>

                                <td class="text-center no-print">

                                    <?= Html::a(
                                        '<i class="fa fa-list"></i> Detail',
                                        array_merge(
                                            ['/data-produksi/index'],
                                            $filters
                                        ),
                                        [
                                            'class' => 'btn btn-info btn-sm',
                                            'title' => 'Lihat detail produksi',
                                        ]
                                    ) ?>

                                </td>

                            </tr>

                        </tbody>

                        <tfoot>

                            <tr>

                                <th colspan="5" class="text-right">
                                    TOTAL PREMI
                                </th>

                                <th class="text-right">
                                    <?= $formatRupiah($totalGrossPremium) ?>
                                </th>
								
								<th class="text-right">
                                    <?= $formatRupiah($extra_premium) ?>
                                </th>

                                <th class="text-right">
                                    <?= $formatRupiah($totalNetPremium) ?>
                                </th>

                                <th class="no-print"></th>

                            </tr>

                        </tfoot>

                    </table>

                </div>


                <div class="report-note">

                    <strong>Keterangan:</strong>

                    <ul>
                        <li>
                            Total Pengajuan merupakan jumlah pengajuan
                            berdasarkan hasil filter.
                        </li>
                        <li>
                            Disetujui / Inforce menunjukkan jumlah peserta
                            berstatus Inforce berdasarkan data summary.
                        </li>
                        <li>
                            Gross Premium dan Net Premium mengikuti
                            hasil filter.
                        </li>
                    </ul>

                </div>

            </div>

        </div>

    </div>

</div>


<style>


.summary-produksi-index {
    font-family: "Roboto", Arial, sans-serif;
}

.summary-produksi-index .summary-title {
    color: #ffffff !important;
    font-size: 26px;
    font-weight: 700;
    margin-bottom: 8px;
}

.summary-produksi-index .summary-subtitle {
    color: #ffffff !important;
    font-size: 14px;
    font-weight: 500;
}

.summary-produksi-index .card-box {
    border-radius: 8px;
    padding: 20px;
    margin-bottom: 20px;
    background-color: #292e33;
    border: 1px solid #555b61;
    box-shadow: 0 3px 8px rgba(0, 0, 0, 0.15);
}

.summary-produksi-index .summary-card {
    min-height: 120px;
}

.summary-produksi-index .summary-label {
    color: #ffffff !important;
    font-size: 14px;
    font-weight: 700;
    margin-bottom: 10px;
}

.summary-produksi-index .summary-value {
    color: #ffffff !important;
    font-size: 27px;
    font-weight: 700;
    margin: 0;
    overflow-wrap: anywhere;
}

.summary-produksi-index .summary-icon {
    color: #ffffff !important;
    font-size: 34px;
}

.summary-produksi-index .header-title {
    color: #ffffff !important;
    font-size: 18px;
    font-weight: 700;
}

.summary-produksi-index p,
.summary-produksi-index label,
.summary-produksi-index th,
.summary-produksi-index td,
.summary-produksi-index strong,
.summary-produksi-index .text-muted,
.summary-produksi-index span {
    color: #ffffff !important;
}


.summary-produksi-index .btn {
    font-weight: 700;
    margin-bottom: 4px;
}

.summary-produksi-index .btn-info,
.summary-produksi-index .btn-success,
.summary-produksi-index .btn-primary,
.summary-produksi-index .btn-secondary,
.summary-produksi-index .btn-light {
    color: #ffffff !important;
}



.summary-produksi-index .reporting-table {
    width: 100%;
    border-collapse: collapse !important;
    border: 2px solid #ffffff !important;
    margin-bottom: 0;
}

.summary-produksi-index .reporting-table thead th {
    background-color: #343a40 !important;
    color: #ffffff !important;
    font-weight: 700 !important;
    text-align: center;
    vertical-align: middle;
    padding: 12px 10px;
    border: 2px solid #ffffff !important;
    white-space: nowrap;
}

.summary-produksi-index .reporting-table tbody td {
    background-color: transparent !important;
    color: #ffffff !important;
    font-weight: 600 !important;
    vertical-align: middle;
    padding: 12px 10px;
    border: 2px solid #ffffff !important;
}

.summary-produksi-index .reporting-table tbody tr:hover td {
    background-color: #3b4249 !important;
    color: #ffffff !important;
    border-color: #ffffff !important;
}

.summary-produksi-index .reporting-table tfoot th {
    background-color: #343a40 !important;
    color: #ffffff !important;
    font-weight: 700 !important;
    padding: 12px 10px;
    border: 2px solid #ffffff !important;
}

.summary-produksi-index .report-badge {
    display: inline-block;
    padding: 7px 12px;
    background-color: #343a40;
    border: 1px solid #ffffff;
    border-radius: 5px;
    color: #ffffff !important;
    font-weight: 700;
}


#search-modal .modal-content {
    background-color: #292e33;
    border: 1px solid #777777;
}

#search-modal .modal-header,
#search-modal .modal-body {
    border-color: #666666;
}

#search-modal .modal-title,
#search-modal .modal-body label,
#search-modal .modal-header .close {
    color: #ffffff !important;
    font-weight: 700;
}

#search-modal .form-control {
    color: #ffffff !important;
    background-color: #343a40 !important;
    border: 1px solid #777777 !important;
    font-weight: 600;
}

#search-modal .form-control::placeholder {
    color: #cccccc !important;
    opacity: 1;
}

#search-modal select option {
    color: #ffffff;
    background-color: #343a40;
}

#search-modal .close {
    opacity: 1;
    text-shadow: none;
}


.summary-produksi-index .report-note {
    margin-top: 22px;
    padding: 15px;
    border: 1px solid #666666;
    border-radius: 5px;
}

.summary-produksi-index .report-note ul {
    margin-top: 10px;
    padding-left: 22px;
}

.summary-produksi-index .report-note li {
    color: #ffffff;
    margin-bottom: 5px;
}

.summary-produksi-index .signature-section {
    display: flex;
    justify-content: flex-end;
    margin-top: 30px;
}

.summary-produksi-index .signature-box {
    width: 260px;
    text-align: center;
}

.summary-produksi-index .signature-box p {
    color: #ffffff;
}



.report-print-header {
    display: none;
}


@media screen and (max-width: 767px) {

    .summary-produksi-index .summary-title {
        font-size: 22px;
    }

    .summary-produksi-index .summary-value {
        font-size: 23px;
    }

    .summary-produksi-index .reporting-table {
        min-width: 1000px;
    }

    .summary-produksi-index .signature-section {
        justify-content: center;
    }

}


@media print {

    @page {
        size: landscape;
        margin: 12mm;
    }

    body {
        background: #ffffff !important;
        color: #000000 !important;
        -webkit-print-color-adjust: exact;
        print-color-adjust: exact;
    }

    body * {
        visibility: hidden;
    }

    .summary-produksi-index,
    .summary-produksi-index * {
        visibility: visible;
    }

    .summary-produksi-index {
        position: absolute;
        left: 0;
        top: 0;
        width: 100%;
        font-family: Arial, sans-serif;
        color: #000000 !important;
    }

    .summary-produksi-index .no-print,
    .summary-produksi-index .btn,
    .summary-produksi-index #search-modal,
    .summary-produksi-index .alert,
    .modal-backdrop {
        display: none !important;
    }

    .report-print-header {
        display: block !important;
        text-align: center;
        margin-bottom: 20px;
    }

    .report-print-header h2,
    .report-print-header h4,
    .report-print-header p {
        color: #000000 !important;
        font-weight: 700;
    }

    .summary-produksi-index .card-box {
        background: #ffffff !important;
        border: 1px solid #000000 !important;
        border-radius: 0 !important;
        box-shadow: none !important;
        padding: 12px;
    }

    .summary-produksi-index .summary-title,
    .summary-produksi-index .summary-subtitle,
    .summary-produksi-index .summary-label,
    .summary-produksi-index .summary-value,
    .summary-produksi-index .summary-icon,
    .summary-produksi-index .header-title,
    .summary-produksi-index p,
    .summary-produksi-index strong,
    .summary-produksi-index li {
        color: #000000 !important;
    }

    .summary-produksi-index .reporting-table {
        width: 100% !important;
        border-collapse: collapse !important;
        border: 1px solid #000000 !important;
    }

    .summary-produksi-index .reporting-table th,
    .summary-produksi-index .reporting-table td {
        color: #000000 !important;
        background: #ffffff !important;
        border: 1px solid #000000 !important;
        padding: 8px 6px !important;
        font-size: 10px;
    }

    .summary-produksi-index .reporting-table thead th,
    .summary-produksi-index .reporting-table tfoot th {
        background: #eeeeee !important;
        font-weight: 700 !important;
    }

    .summary-produksi-index .table-responsive {
        overflow: visible !important;
    }

    .summary-produksi-index .report-note {
        border: 1px solid #000000 !important;
    }

    .summary-produksi-index .signature-box p {
        color: #000000 !important;
    }

    .summary-produksi-index .summary-cards {
        display: flex;
        flex-wrap: nowrap;
    }

    .summary-produksi-index .summary-cards > div {
        width: 25%;
        flex: 0 0 25%;
    }

    .summary-produksi-index .reporting-box {
        page-break-inside: avoid;
    }

}


.summary-produksi-index .dashboard-panel {
    background: #292e33;
    border: 1px solid #454d55;
    border-radius: 12px;
    min-height: 340px;
    padding: 22px;
}
.summary-produksi-index .dashboard-panel-heading {
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
    margin-bottom: 22px;
}
.summary-produksi-index .dashboard-panel .header-title {
    margin: 0 0 8px;
    font-size: 17px;
}
.summary-produksi-index .dashboard-muted,
.summary-produksi-index .dashboard-chart-note {
    color: #c2c8ce !important;
    font-size: 12px;
    margin: 0;
}
.summary-produksi-index .status-chart-layout {
    display: flex;
    align-items: center;
    justify-content: space-around;
    gap: 24px;
    flex-wrap: wrap;
}
.summary-produksi-index .status-donut {
    width: 190px;
    height: 190px;
    flex: 0 0 190px;
    border-radius: 50%;
    background: conic-gradient(
        #25b887 0 calc(var(--inforce) * 1%),
        #f2b84b calc(var(--inforce) * 1%) calc((var(--inforce) + var(--pending)) * 1%),
        #e35d6a calc((var(--inforce) + var(--pending)) * 1%) 100%
    );
    display: flex;
    align-items: center;
    justify-content: center;
    position: relative;
}
.summary-produksi-index .status-donut:before {
    content: "";
    position: absolute;
    width: 128px;
    height: 128px;
    border-radius: 50%;
    background: #292e33;
}
.summary-produksi-index .status-donut-center {
    z-index: 1;
    display: flex;
    flex-direction: column;
    align-items: center;
    text-align: center;
}
.summary-produksi-index .status-donut-center strong {
    font-size: 25px;
    line-height: 1.3;
}
.summary-produksi-index .status-donut-center span {
    color: #c2c8ce !important;
    font-size: 11px;
}
.summary-produksi-index .status-legend {
    flex: 1;
    min-width: 190px;
}
.summary-produksi-index .legend-item {
    display: grid;
    grid-template-columns: 12px minmax(100px, 1fr) auto auto;
    align-items: center;
    gap: 8px;
    padding: 12px 0;
    border-bottom: 1px solid #454d55;
    font-size: 12px;
}
.summary-produksi-index .legend-item:last-child { border-bottom: 0; }
.summary-produksi-index .legend-item strong { font-size: 13px; }
.summary-produksi-index .legend-item small {
    color: #c2c8ce !important;
    min-width: 38px;
    text-align: right;
}
.summary-produksi-index .legend-dot,
.summary-produksi-index .premium-dot {
    display: inline-block;
    width: 10px;
    height: 10px;
    border-radius: 50%;
}
.summary-produksi-index .dot-inforce { background: #25b887; }
.summary-produksi-index .dot-pending { background: #f2b84b; }
.summary-produksi-index .dot-cancel { background: #e35d6a; }
.summary-produksi-index .dashboard-chart-note { margin-top: 20px; }
.summary-produksi-index .premium-chart { padding-top: 5px; }
.summary-produksi-index .premium-chart-item { margin-bottom: 26px; }
.summary-produksi-index .premium-chart-label {
    display: flex;
    align-items: flex-start;
    justify-content: space-between;
    gap: 12px;
    margin-bottom: 10px;
    font-size: 12px;
}
.summary-produksi-index .premium-chart-label span { white-space: normal; }
.summary-produksi-index .premium-chart-label strong {
    text-align: right;
    font-size: 12px;
    overflow-wrap: anywhere;
}
.summary-produksi-index .premium-dot { margin-right: 7px; }
.summary-produksi-index .gross-dot { background: #4c9aff; }
.summary-produksi-index .extra-dot { background: #a78bfa; }
.summary-produksi-index .net-dot { background: #25b887; }
.summary-produksi-index .premium-track {
    height: 12px;
    border-radius: 20px;
    background: #41474e;
    overflow: hidden;
}
.summary-produksi-index .premium-bar {
    height: 100%;
    min-width: 0;
    border-radius: 20px;
}
.summary-produksi-index .gross-bar { background: #4c9aff; }
.summary-produksi-index .extra-bar { background: #a78bfa; }
.summary-produksi-index .net-bar { background: #25b887; }
.summary-produksi-index .dashboard-premium-cards { margin-top: 0; }
.summary-produksi-index .premium-summary-card {
    display: flex;
    align-items: center;
    gap: 16px;
    min-height: 115px;
    padding: 20px;
    margin-bottom: 20px;
    border-radius: 10px;
    border: 1px solid #454d55;
    background: #292e33;
}
.summary-produksi-index .premium-summary-icon {
    display: flex;
    align-items: center;
    justify-content: center;
    width: 48px;
    height: 48px;
    flex: 0 0 48px;
    border-radius: 12px;
    font-size: 22px;
    background: #343a40;
}
.summary-produksi-index .gross-summary .premium-summary-icon { color: #4c9aff; }
.summary-produksi-index .extra-summary .premium-summary-icon { color: #a78bfa; }
.summary-produksi-index .net-summary .premium-summary-icon { color: #25b887; }
.summary-produksi-index .premium-summary-content {
    display: flex;
    flex-direction: column;
    min-width: 0;
    gap: 5px;
}
.summary-produksi-index .premium-summary-content span {
    color: #c2c8ce !important;
    font-size: 12px;
}
.summary-produksi-index .premium-summary-content strong {
    font-size: 18px;
    overflow-wrap: anywhere;
}
.summary-produksi-index .premium-summary-content small {
    color: #aeb6be !important;
    font-size: 11px;
}
@media screen and (max-width: 767px) {
    .summary-produksi-index .dashboard-panel { padding: 16px; }
    .summary-produksi-index .status-donut {
        width: 160px; height: 160px; flex-basis: 160px;
    }
    .summary-produksi-index .status-donut:before {
        width: 108px; height: 108px;
    }
    .summary-produksi-index .premium-chart-label { flex-direction: column; gap: 5px; }
    .summary-produksi-index .premium-chart-label strong { text-align: left; }
}

.summary-produksi-index .card-box {
    box-shadow: 0 4px 12px rgba(0,0,0,0.3);
}

.summary-produksi-index .summary-card:hover {
    box-shadow: 0 6px 16px rgba(32, 201, 151, 0.4);
    transform: translateY(-3px);
    transition: all 0.3s ease;
}

.summary-produksi-index .btn-info:hover {
    background-color: #17a2b8;
    box-shadow: 0 4px 15px rgba(23, 162, 184, 0.5);
    transition: background-color 0.3s ease;
}

.status-donut {
    transition: background 1s ease;
}

.premium-bar {
    transition: width 1s ease;
}

@media screen and (max-width: 767px) {
    .summary-produksi-index .summary-cards > div {
        width: 100%;
        flex: unset;
        margin-bottom: 20px;
    }
}


</style>



<style>
/* Reporting Dashboard - clean, professional light theme */
.summary-produksi-index {
    font-family: "Roboto", "Segoe UI", Arial, sans-serif;
    color: #243247;
    background: #f4f7fb;
    padding: 18px;
    border-radius: 16px;
}
.summary-produksi-index > .row.mb-4.no-print {
    margin-left: 0;
    margin-right: 0;
    padding: 24px 26px;
    margin-bottom: 24px !important;
    border-radius: 16px;
    background: linear-gradient(120deg, #142b4a 0%, #214b75 68%, #2d668b 100%);
    box-shadow: 0 8px 22px rgba(22, 49, 79, .16);
    align-items: center;
}
.summary-produksi-index .summary-title {
    color: #fff !important;
    font-size: 27px;
    font-weight: 750;
    letter-spacing: -.4px;
    margin: 0 0 7px;
}
.summary-produksi-index .summary-subtitle {
    color: #dce8f5 !important;
    font-size: 13px;
    margin: 0;
}
.summary-produksi-index .card-box,
.summary-produksi-index .dashboard-panel,
.summary-produksi-index .premium-summary-card,
.summary-produksi-index .reporting-box {
    background: #fff !important;
    border: 1px solid #e3eaf2 !important;
    border-radius: 14px !important;
    box-shadow: 0 4px 16px rgba(30, 55, 90, .055) !important;
    color: #243247;
}
.summary-produksi-index .card-box {
    padding: 22px;
    margin-bottom: 20px;
}
.summary-produksi-index .summary-card {
    min-height: 132px;
    position: relative;
    overflow: hidden;
    transition: transform .2s ease, box-shadow .2s ease;
}
.summary-produksi-index .summary-card:after {
    content: "";
    position: absolute;
    right: -22px;
    top: -28px;
    width: 100px;
    height: 100px;
    border-radius: 50%;
    background: rgba(42, 102, 161, .07);
}
.summary-produksi-index .summary-card:hover {
    transform: translateY(-3px);
    box-shadow: 0 10px 24px rgba(30, 55, 90, .11) !important;
}
.summary-produksi-index .summary-label {
    color: #68788d !important;
    font-size: 12px;
    font-weight: 700;
    letter-spacing: .35px;
    text-transform: uppercase;
    margin-bottom: 12px;
}
.summary-produksi-index .summary-value {
    color: #172d49 !important;
    font-size: 30px;
    font-weight: 750;
}
.summary-produksi-index .summary-icon {
    color: #3977b9 !important;
    background: #edf5ff;
    padding: 13px;
    border-radius: 13px;
    font-size: 25px !important;
}
.summary-produksi-index .header-title {
    color: #1c3554 !important;
    font-size: 17px;
    font-weight: 750;
}
.summary-produksi-index p,
.summary-produksi-index label,
.summary-produksi-index th,
.summary-produksi-index td,
.summary-produksi-index strong,
.summary-produksi-index .text-muted,
.summary-produksi-index span {
    color: #33445b !important;
}
.summary-produksi-index .dashboard-panel {
    min-height: 340px;
    padding: 23px;
}
.summary-produksi-index .dashboard-muted,
.summary-produksi-index .dashboard-chart-note {
    color: #78879a !important;
}
.summary-produksi-index .status-donut:before {
    background: #fff;
}
.summary-produksi-index .status-donut-center strong {
    color: #1b3452 !important;
}
.summary-produksi-index .status-donut-center span,
.summary-produksi-index .legend-item small {
    color: #78879a !important;
}
.summary-produksi-index .legend-item {
    border-bottom-color: #edf1f6;
}
.summary-produksi-index .premium-track {
    background: #edf1f6;
}
.summary-produksi-index .premium-summary-card {
    min-height: 120px;
    padding: 22px;
}
.summary-produksi-index .premium-summary-icon {
    background: #f0f5fb;
}
.summary-produksi-index .premium-summary-content span,
.summary-produksi-index .premium-summary-content small {
    color: #77869a !important;
}
.summary-produksi-index .premium-summary-content strong {
    color: #1b3452 !important;
    font-size: 19px;
}
.summary-produksi-index .reporting-box {
    padding: 24px;
}
.summary-produksi-index .reporting-table {
    border: 1px solid #e0e7ef !important;
    border-collapse: separate !important;
    border-spacing: 0;
    border-radius: 10px;
    overflow: hidden;
}
.summary-produksi-index .reporting-table thead th {
    background: #f0f5fa !important;
    color: #344b66 !important;
    border: 1px solid #e0e7ef !important;
    font-size: 11px;
    letter-spacing: .25px;
    text-transform: uppercase;
}
.summary-produksi-index .reporting-table tbody td {
    background: #fff !important;
    color: #34445a !important;
    border: 1px solid #e8edf3 !important;
    font-size: 12px;
}
.summary-produksi-index .reporting-table tbody tr:hover td {
    background: #f7faff !important;
    color: #1b3452 !important;
}
.summary-produksi-index .reporting-table tfoot th {
    background: #f0f5fa !important;
    color: #1b3452 !important;
    border: 1px solid #e0e7ef !important;
}
.summary-produksi-index .report-badge {
    background: #edf5ff;
    border: 1px solid #d5e6fa;
    color: #245c91 !important;
    border-radius: 20px;
    font-size: 11px;
    letter-spacing: .3px;
}
.summary-produksi-index .report-note {
    background: #f8fafc;
    border: 1px solid #e3eaf2;
    border-radius: 10px;
}
.summary-produksi-index .report-note li {
    color: #586a80 !important;
}
.summary-produksi-index .btn {
    border-radius: 8px;
    padding: 9px 14px;
    font-size: 12px;
    font-weight: 700;
    box-shadow: none;
}
.summary-produksi-index .btn-info {
    background: #e8f2ff !important;
    border-color: #cfe2fa !important;
    color: #245b91 !important;
}
.summary-produksi-index .btn-success {
    background: #e6f7ef !important;
    border-color: #c5ead8 !important;
    color: #18794e !important;
}
.summary-produksi-index .btn-primary {
    background: #245b91 !important;
    border-color: #245b91 !important;
    color: #fff !important;
}
.summary-produksi-index .btn-secondary,
.summary-produksi-index .btn-light {
    background: #fff3cd !important;
    border-color: #ffe69c !important;
    color: #664d03 !important;
}
.summary-produksi-index .btn-info:hover,
.summary-produksi-index .btn-success:hover {
    filter: brightness(.97);
    box-shadow: 0 4px 12px rgba(30, 55, 90, .10);
}
#search-modal .modal-content {
    background: #fff !important;
    border: 1px solid #e0e7ef !important;
    border-radius: 14px;
    box-shadow: 0 18px 50px rgba(20, 43, 74, .18);
}
#search-modal .modal-header,
#search-modal .modal-body {
    border-color: #e5ebf2 !important;
}
#search-modal .modal-title,
#search-modal .modal-body label,
#search-modal .modal-header .close {
    color: #1c3554 !important;
}
#search-modal .form-control {
    background: #fff !important;
    color: #243247 !important;
    border: 1px solid #d7e0ea !important;
    border-radius: 8px;
}
#search-modal .form-control::placeholder {
    color: #94a1b2 !important;
}
#search-modal select option {
    color: #243247;
    background: #fff;
}
@media screen and (max-width: 767px) {
    .summary-produksi-index { padding: 10px; }
    .summary-produksi-index > .row.mb-4.no-print { padding: 20px 16px; }
    .summary-produksi-index .summary-title { font-size: 22px; }
    .summary-produksi-index .reporting-box { padding: 15px; }
}
@media print {
    .summary-produksi-index { background: #fff !important; padding: 0; }
    .summary-produksi-index > .row.mb-4.no-print { display: none !important; }
}

/* Dashboard produksi bulanan */
.summary-produksi-index .monthly-dashboard {
    padding: 24px;
    margin: 8px 0 24px;
    background: #fff !important;
    border: 1px solid #e3eaf2 !important;
    border-radius: 14px !important;
    box-shadow: 0 4px 16px rgba(30, 55, 90, .055) !important;
}
.summary-produksi-index .monthly-dashboard-header {
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
    gap: 16px;
    flex-wrap: wrap;
    margin-bottom: 22px;
}
.summary-produksi-index .monthly-dashboard-header .header-title {
    margin: 0 0 7px;
    color: #1c3554 !important;
}
.summary-produksi-index .monthly-subtitle,
.summary-produksi-index .monthly-chart-footnote {
    color: #78879a !important;
    font-size: 12px;
    margin: 0;
}
.summary-produksi-index .monthly-year-filter {
    display: flex;
    align-items: center;
    gap: 10px;
}
.summary-produksi-index .monthly-year-filter label {
    color: #344b66 !important;
    margin: 0;
}
.summary-produksi-index .monthly-year-filter .form-control {
    min-width: 105px;
    border: 1px solid #d7e0ea;
    border-radius: 8px;
    color: #243247;
    background: #fff;
}
.summary-produksi-index .monthly-chart {
    padding: 18px 18px 14px;
    border: 1px solid #e8edf3;
    border-radius: 12px;
    background: #fbfcfe;
    margin-bottom: 22px;
}
.summary-produksi-index .monthly-chart-legend {
    display: flex;
    flex-wrap: wrap;
    gap: 18px;
    margin-bottom: 20px;
    font-size: 12px;
}
.summary-produksi-index .monthly-chart-legend span {
    display: inline-flex;
    align-items: center;
    gap: 7px;
}
.summary-produksi-index .monthly-legend-dot {
    display: inline-block;
    width: 10px;
    height: 10px;
    border-radius: 3px;
}
.summary-produksi-index .monthly-count-dot { background: #3977b9; }
.summary-produksi-index .monthly-gross-dot { background: #a78bfa; }
.summary-produksi-index .monthly-net-dot { background: #25b887; }
.summary-produksi-index .monthly-bars {
    display: grid;
    grid-template-columns: repeat(12, minmax(30px, 1fr));
    gap: 10px;
    align-items: end;
    min-width: 540px;
}
.summary-produksi-index .monthly-bar-column {
    min-width: 0;
    display: flex;
    flex-direction: column;
    align-items: center;
}
.summary-produksi-index .monthly-bar-values {
    color: #344b66;
    font-size: 10px;
    margin-bottom: 5px;
    min-height: 14px;
}
.summary-produksi-index .monthly-bar-area {
    height: 170px;
    width: 100%;
    display: flex;
    align-items: end;
    justify-content: center;
    gap: 3px;
    border-bottom: 1px solid #dfe7f0;
    background: repeating-linear-gradient(to top, transparent 0, transparent 41px, #e9eef5 42px, transparent 43px);
}
.summary-produksi-index .monthly-bar {
    width: 23%;
    max-width: 15px;
    min-height: 2px;
    border-radius: 4px 4px 0 0;
    transition: height .35s ease;
}
.summary-produksi-index .monthly-count-bar { background: #3977b9; }
.summary-produksi-index .monthly-gross-bar { background: #a78bfa; }
.summary-produksi-index .monthly-net-bar { background: #25b887; }
.summary-produksi-index .monthly-month-label {
    color: #52647a !important;
    font-size: 11px;
    margin-top: 8px;
}
.summary-produksi-index .monthly-chart-footnote { margin-top: 14px; }
.summary-produksi-index .monthly-table {
    margin-bottom: 0;
    border: 1px solid #e0e7ef;
}
.summary-produksi-index .monthly-table th {
    background: #f0f5fa !important;
    color: #344b66 !important;
    font-size: 11px;
    white-space: nowrap;
}
.summary-produksi-index .monthly-table td {
    color: #34445a !important;
    font-size: 12px;
    white-space: nowrap;
}
.summary-produksi-index .monthly-table th,
.summary-produksi-index .monthly-table td {
    border: 1px solid #e0e7ef !important;
    padding: 10px 9px;
}
.summary-produksi-index .monthly-table tfoot th {
    font-weight: 750;
    background: #eaf1f8 !important;
}
@media print {
    .summary-produksi-index .monthly-year-filter { display: none !important; }
    .summary-produksi-index .monthly-chart,
    .summary-produksi-index .monthly-dashboard { break-inside: avoid; }
}
@media screen and (max-width: 767px) {
    .summary-produksi-index .monthly-dashboard { padding: 15px; }
    .summary-produksi-index .monthly-chart { overflow-x: auto; }
    .summary-produksi-index .monthly-dashboard-header { flex-direction: column; }
}

.digital-clock-card,
.total-application-card {
    min-height: 190px;
    border-radius: 14px;
    padding: 25px;
    margin-bottom: 20px;
    color: #fff;
    position: relative;
    overflow: hidden;
    box-shadow: 0 8px 25px rgba(0,0,0,.18);
}

.digital-clock-card {
    background: linear-gradient(135deg, #172554, #2563eb);
    text-align: center;
}

.total-application-card {
    background: linear-gradient(135deg, #064e3b, #059669);
    text-align: center;
}

.clock-icon,
.application-icon {
    font-size: 25px;
    margin-bottom: 8px;
}

.clock-label,
.application-label {
    font-size: 13px;
    font-weight: 700;
    letter-spacing: 2px;
    opacity: .9;
}

.digital-clock {
    font-family: 'Courier New', monospace;
    font-size: 48px;
    font-weight: bold;
    letter-spacing: 4px;
    margin: 8px 0;
    text-shadow: 0 0 15px rgba(255,255,255,.35);
}

.digital-date {
    font-size: 14px;
    font-weight: 500;
}

.application-value {
    font-size: 45px;
    font-weight: 800;
    margin: 8px 0;
}

.application-description {
    font-size: 13px;
    opacity: .85;
}

@media(max-width: 576px) {
    .digital-clock {
        font-size: 34px;
    }

    .application-value {
        font-size: 36px;
    }
}


/* WEEKLY DASHBOARD */

.weekly-dashboard {
    background: #fff;
    border-radius: 12px;
    padding: 24px;
    margin-bottom: 25px;
    border: 1px solid #e8edf3;
    box-shadow: 0 4px 18px rgba(30, 50, 80, 0.06);
}

.weekly-dashboard-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    gap: 20px;
    margin-bottom: 25px;
}

.weekly-subtitle {
    color: #8492a6;
    font-size: 13px;
    margin-top: 5px;
}

.weekly-filter {
    display: flex;
    align-items: end;
    gap: 12px;
}

.weekly-filter-item {
    min-width: 130px;
}

.weekly-filter-item label {
    display: block;
    font-size: 12px;
    font-weight: 700;
    color: #526174;
    margin-bottom: 6px;
}

.weekly-filter-item .form-control {
    height: 38px;
    border-radius: 7px;
    border: 1px solid #dce3ed;
}

.weekly-chart {
    padding: 20px;
    background: #f8fafc;
    border-radius: 10px;
    border: 1px solid #edf1f6;
    margin-bottom: 25px;
}

.weekly-chart-legend {
    display: flex;
    justify-content: center;
    flex-wrap: wrap;
    gap: 25px;
    margin-bottom: 25px;
    font-size: 12px;
    font-weight: 600;
    color: #596579;
}

.weekly-chart-legend span {
    display: flex;
    align-items: center;
    gap: 7px;
}

.weekly-dot {
    width: 10px;
    height: 10px;
    display: inline-block;
    border-radius: 3px;
}

.weekly-count-dot,
.weekly-count-bar {
    background: #4361ee;
}

.weekly-gross-dot,
.weekly-gross-bar {
    background: #19b89a;
}

.weekly-net-dot,
.weekly-net-bar {
    background: #f3a712;
}

.weekly-bars {
    display: flex;
    align-items: flex-end;
    justify-content: space-around;
    gap: 15px;
    min-height: 230px;
    padding: 10px 10px 0;
}

.weekly-bar-column {
    flex: 1;
    max-width: 150px;
    text-align: center;
}

.weekly-bar-values {
    font-size: 12px;
    font-weight: 700;
    color: #344054;
    margin-bottom: 8px;
}

.weekly-bar-area {
    height: 175px;
    display: flex;
    justify-content: center;
    align-items: flex-end;
    gap: 5px;
    border-bottom: 2px solid #dce3ed;
    background: repeating-linear-gradient(
        to bottom,
        transparent 0,
        transparent 42px,
        #e9eef5 43px
    );
}

.weekly-bar {
    width: 19%;
    min-height: 2px;
    border-radius: 5px 5px 0 0;
    transition: height .3s ease;
}

.weekly-bar:hover {
    opacity: .75;
}

.weekly-month-label {
    display: block;
    margin-top: 10px;
    font-size: 12px;
    font-weight: 700;
    color: #526174;
}

.weekly-chart-footnote {
    font-size: 11px;
    color: #8b96a8;
    margin: 18px 0 0;
}

.weekly-table {
    margin-bottom: 0;
    border: 1px solid #dce3ed;
}

.weekly-table th {
    background: #f1f5f9;
    color: #344054;
    font-weight: 700;
    font-size: 12px;
    white-space: nowrap;
    padding: 12px 10px !important;
}

.weekly-table td {
    padding: 12px 10px !important;
    font-size: 12px;
    color: #475467;
    font-weight: 600;
    border: 1px solid #e5eaf0 !important;
    white-space: nowrap;
}

.weekly-table tbody tr:hover {
    background: #f5f8ff;
}

.weekly-table tfoot th {
    background: #eaf0ff;
    color: #2949b5;
    font-size: 12px;
    font-weight: 800;
    border: 1px solid #d4def7 !important;
}

@media (max-width: 767px) {
    .weekly-dashboard {
        padding: 15px;
    }

    .weekly-dashboard-header {
        align-items: stretch;
    }

    .weekly-filter {
        width: 100%;
    }

    .weekly-filter-item {
        flex: 1;
        min-width: 0;
    }

    .weekly-chart {
        padding: 12px;
    }

    .weekly-bars {
        gap: 5px;
    }

    .weekly-bar {
        width: 25%;
    }

    .weekly-chart-legend {
        gap: 12px;
    }
}


</style>


<script>
(function () {
    function updateDigitalClock() {
        var now = new Date();

        var time = now.toLocaleTimeString('id-ID', {
            timeZone: 'Asia/Jakarta',
            hour: '2-digit',
            minute: '2-digit',
            second: '2-digit',
            hour12: false
        });

        var date = now.toLocaleDateString('id-ID', {
            timeZone: 'Asia/Jakarta',
            weekday: 'long',
            day: '2-digit',
            month: 'long',
            year: 'numeric'
        });

        document.getElementById('digital-clock').textContent = time;
        document.getElementById('digital-date').textContent = date;
    }

    updateDigitalClock();
    setInterval(updateDigitalClock, 1000);
	
	
})();
</script>


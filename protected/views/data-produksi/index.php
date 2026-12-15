<?php

use yii\helpers\Html;
use app\widgets\Alert;
use yii\widgets\LinkPager;
use app\models\BatchByPeserta;
use app\models\Member;
use app\models\Utils;





$this->title = 'Data Produksi - ' . Yii::$app->name;
?>

<style>
/* ===== DATA PRODUKSI INDEX ===== */
.member-index {
    padding: 15px;
    background: #f3f6fb;
    min-height: 100vh;
}

.member-index .page-header-custom {
    background: linear-gradient(120deg, #003B70, #0878bd);
    padding: 25px 30px;
    border-radius: 12px;
    color: #fff;
    margin-bottom: 25px;
    box-shadow: 0 5px 18px rgba(0, 59, 112, .15);
}

.member-index .page-header-custom h2 {
    margin: 0;
    font-size: 24px;
    font-weight: 700;
    color: #fff;
}

.member-index .page-header-custom p {
    margin: 8px 0 0;
    color: #dcecff;
    font-size: 13px;
}

.member-index .search-panel {
    background: #fff;
    padding: 22px;
    border-radius: 12px;
    border: 1px solid #e8edf5;
    box-shadow: 0 4px 15px rgba(0, 0, 0, .04);
}

.member-index .search-panel h4 {
    color: #003B70;
    font-weight: 700;
    margin: 0;
}

.member-index .search-panel .form-control {
    height: 42px;
    border: 1px solid #dce3ed;
    border-radius: 7px;
    box-shadow: none;
}

.member-index .search-panel .form-control:focus {
    border-color: #0878bd;
    box-shadow: 0 0 0 3px rgba(8, 120, 189, .10);
}

.member-index .search-panel label {
    color: #34445a;
    font-weight: 600;
    font-size: 13px;
}

.member-index .btn-search-custom {
    background: linear-gradient(120deg, #003B70, #0878bd);
    color: #fff;
    border: none;
    padding: 10px 22px;
    border-radius: 7px;
    font-weight: 600;
}

.member-index .btn-search-custom:hover {
    color: #fff;
    opacity: .9;
}

.member-index .btn-filter-custom {
    background: #fff;
    color: #003B70;
    border: 1px solid #003B70;
    border-radius: 7px;
    padding: 9px 17px;
    font-weight: 600;
}

.member-index .btn-filter-custom:hover {
    background: #003B70;
    color: #fff;
}

.member-index .modal-content {
    border: none;
    border-radius: 12px;
    overflow: hidden;
}

.member-index .modal-header {
    background: #003B70;
    color: #fff;
    padding: 18px 22px;
}

.member-index .modal-header .modal-title {
    color: #fff;
    font-weight: 700;
}

.member-index .modal-header .close {
    color: #fff;
    opacity: 1;
}

.member-index .modal-body {
    padding: 25px;
}

@media(max-width:767px) {
    .member-index {
        padding: 8px;
    }

    .member-index .page-header-custom {
        padding: 20px;
    }
}
</style>

<div class="member-index">

    <!-- HEADER -->
    <div class="page-header-custom">
        <h2>
            <i class="fa fa-database"></i> Data Produksi
        </h2>
        <p>Kelola dan pantau seluruh data produksi kepesertaan.</p>
    </div>

    <!-- SEARCH PANEL -->
    <div class="search-panel">

        <div class="row">
            <div class="col-md-8">
                <h4>
                    <i class="fa fa-filter"></i> Filter Data Produksi
                </h4>
                <p style="color:#8492a6;font-size:13px;margin-top:7px;">
                    Gunakan filter untuk menemukan data produksi.
                </p>
            </div>

            <div class="col-md-4 text-right">
                <button type="button"
                        class="btn btn-filter-custom"
                        data-toggle="modal"
                        data-target="#search-modal">
                    <i class="fa fa-search"></i> Pencarian Data
                </button>
            </div>
        </div>

    </div>

    <!-- SEARCH MODAL -->
    <div class="modal fade" id="search-modal" tabindex="-1"
         role="dialog" aria-labelledby="myLargeModalLabel"
         aria-hidden="true">

        <div class="modal-dialog modal-lg">
            <div class="modal-content">

                <div class="modal-header">
                    <button type="button" class="close"
                            data-dismiss="modal" aria-hidden="true">×</button>

                    <h4 class="modal-title" id="myLargeModalLabel">
                        <i class="fa fa-search"></i> Pencarian Data Produksi
                    </h4>
                </div>

                <div class="modal-body">

                    <?= Html::beginForm(
                        ['data-produksi/index'],
                        'get',
                        ['id' => 'member-search-form']
                    ) ?>

                    <div class="row">

                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="nama">Nama</label>
                                <?= Html::input('text', 'nama',
                                    Yii::$app->request->get('nama'), [
                                    'class' => 'form-control',
                                    'id' => 'nama',
                                    'placeholder' => 'Masukkan nama peserta'
                                ]) ?>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="status">Status Kepesertaan</label>
                                <?= Html::input('text', 'status',
                                    Yii::$app->request->get('status'), [
                                    'class' => 'form-control',
                                    'id' => 'status',
                                    'placeholder' => 'Status kepesertaan'
                                ]) ?>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="approve">Status Dokumen</label>
                                <?= Html::input('text', 'approve',
                                    Yii::$app->request->get('approve'), [
                                    'class' => 'form-control',
                                    'id' => 'approve',
                                    'placeholder' => 'Status dokumen'
                                ]) ?>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="batch_no">Batch No</label>
                                <?= Html::input('text', 'batch_no',
                                    Yii::$app->request->get('batch_no'), [
                                    'class' => 'form-control',
                                    'id' => 'batch_no',
                                    'placeholder' => 'Nomor batch'
                                ]) ?>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="start_date">Start Date</label>
                                <?= Html::input('text', 'start_date',
                                    Yii::$app->request->get('start_date'), [
                                    'class' => 'form-control dtpckr',
                                    'id' => 'start_date',
                                    'placeholder' => 'YYYY-MM-DD',
                                    'autocomplete' => 'off'
                                ]) ?>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="end_date">End Date</label>
                                <?= Html::input('text', 'end_date',
                                    Yii::$app->request->get('end_date'), [
                                    'class' => 'form-control dtpckr',
                                    'id' => 'end_date',
                                    'placeholder' => 'YYYY-MM-DD',
                                    'autocomplete' => 'off'
                                ]) ?>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="nama_kantor">Cabang</label>
                                <?= Html::input('text', 'nama_kantor',
                                    Yii::$app->request->get('nama_kantor'), [
                                    'class' => 'form-control',
                                    'id' => 'nama_kantor',
                                    'placeholder' => 'Nama cabang'
                                ]) ?>
                            </div>
                        </div>

                    </div>

                    <hr>

                    <div class="row">
                        <div class="col-md-12 text-right">

                            <button type="button"
                                    class="btn btn-default"
                                    data-dismiss="modal">
                                Tutup
                            </button>

                            <?= Html::submitButton(
                                '<i class="fa fa-search"></i> Cari Data',
                                ['class' => 'btn btn-search-custom']
                            ) ?>

                        </div>
                    </div>

                    <?= Html::endForm() ?>

                </div>
            </div>
        </div>
    </div>

</div>

	
	
	
<style>
/* ===== TOOLBAR ===== */
.member-index .production-toolbar {
    background: #fff;
    padding: 20px;
    border-radius: 12px;
    margin-bottom: 20px;
    border: 1px solid #e8edf5;
    box-shadow: 0 4px 15px rgba(0,0,0,.04);
}

.member-index .production-toolbar h2 {
    color: #003B70;
    font-size: 23px;
    font-weight: 700;
    margin: 0;
}

.member-index .production-toolbar .subtitle {
    color: #8492a6;
    font-size: 13px;
    margin-top: 6px;
}

.member-index .btn-production {
    border: none;
    border-radius: 7px;
    padding: 10px 15px;
    font-weight: 600;
    margin: 3px;
    transition: all .2s ease;
}

.member-index .btn-production:hover {
    opacity: .88;
    transform: translateY(-2px);
}

.member-index .btn-blue {
    background: #0878bd;
    color: #fff;
}

.member-index .btn-navy {
    background: #003B70;
    color: #fff;
}

.member-index .btn-gold {
    background: #d5a928;
    color: #fff;
}

/* ===== TABLE CARD ===== */
.member-index .production-table-card {
    background: #fff;
    border-radius: 12px;
    padding: 20px;
    border: 1px solid #e8edf5;
    box-shadow: 0 4px 18px rgba(0,0,0,.05);
}

.member-index .table-responsive {
    border-radius: 8px;
}

.member-index .production-table {
    width: 100%;
    margin-bottom: 0;
    border-collapse: separate;
    border-spacing: 0;
}

.member-index .production-table thead th {
    background: #003B70;
    color: #fff;
    padding: 14px 12px;
    font-size: 12px;
    font-weight: 700;
    text-transform: uppercase;
    white-space: nowrap;
    border: none;
}

.member-index .production-table thead th:first-child {
    border-radius: 7px 0 0 0;
}

.member-index .production-table thead th:last-child {
    border-radius: 0 7px 0 0;
}

.member-index .production-table tbody td {
    padding: 13px 12px;
    font-size: 13px;
    color: #455468;
    vertical-align: middle;
    border-bottom: 1px solid #edf0f5;
    white-space: nowrap;
}

.member-index .production-table tbody tr:hover {
    background: #f0f7fd;
}

.member-index .production-table tbody tr:last-child td {
    border-bottom: none;
}

.member-index .production-table .action-buttons {
    display: flex;
    gap: 5px;
}

.member-index .production-table .action-buttons .btn {
    border-radius: 6px;
    min-width: 32px;
}

.member-index .production-table .btn-view {
    background: #e5f2ff;
    color: #0878bd;
    border: none;
}

.member-index .production-table .btn-delete {
    background: #fff0f0;
    color: #dc3545;
    border: none;
}

.member-index .production-table .btn-view:hover {
    background: #0878bd;
    color: #fff;
}

.member-index .production-table .btn-delete:hover {
    background: #dc3545;
    color: #fff;
}

/* ===== PAGINATION ===== */
.member-index .pagination {
    justify-content: flex-end;
}

.member-index .pagination .page-link {
    border-radius: 6px;
    margin: 0 3px;
    border: 1px solid #e0e7ef;
    color: #003B70;
}

.member-index .pagination .active .page-link {
    background: #003B70;
    border-color: #003B70;
    color: #fff;
}

/* ===== MODAL ===== */
.member-index .modal-content {
    border-radius: 12px;
    border: none;
    overflow: hidden;
}

.member-index .modal-header {
    background: linear-gradient(120deg, #003B70, #0878bd);
    padding: 18px 22px;
    color: #fff;
}

.member-index .modal-header .modal-title {
    color: #fff;
    font-weight: 700;
}

.member-index .modal-header .close {
    color: #fff;
    opacity: 1;
}

.member-index .modal-body {
    padding: 25px;
}

@media(max-width:767px) {
    .member-index .production-toolbar {
        padding: 15px;
    }

    .member-index .production-toolbar .text-right {
        text-align: left;
        margin-top: 15px;
    }

    .member-index .production-table-card {
        padding: 12px;
    }
}
</style>

<!-- FILTER TANGGAL -->
<div class="modal fade" id="search-modal-filter"
     tabindex="-1" role="dialog"
     aria-labelledby="filterDateTitle" aria-hidden="true">

    <div class="modal-dialog modal-lg">
        <div class="modal-content">

            <div class="modal-header">
                <button type="button" class="close"
                        data-dismiss="modal" aria-hidden="true">×</button>

                <h4 class="modal-title" id="filterDateTitle">
                    <i class="fa fa-calendar"></i> Filter Tanggal
                </h4>
            </div>

            <div class="modal-body">

                <?= Html::beginForm(
                    ['data-produksi/index'],
                    'get',
                    ['id' => 'search-form']
                ) ?>

                <div class="row">

                    <div class="col-md-6">
                        <div class="form-group">
                            <label>Start Date</label>
                            <?= Html::input(
                                'text',
                                'start_date',
                                Yii::$app->request->get('start_date'),
                                [
                                    'class' => 'form-control dtpckr',
                                    'placeholder' => 'YYYY-MM-DD',
                                    'autocomplete' => 'off'
                                ]
                            ) ?>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="form-group">
                            <label>End Date</label>
                            <?= Html::input(
                                'text',
                                'end_date',
                                Yii::$app->request->get('end_date'),
                                [
                                    'class' => 'form-control dtpckr',
                                    'placeholder' => 'YYYY-MM-DD',
                                    'autocomplete' => 'off'
                                ]
                            ) ?>
                        </div>
                    </div>

                </div>

                <hr>

                <div class="text-right">
                    <button type="button" class="btn btn-default"
                            data-dismiss="modal">
                        Tutup
                    </button>

                    <?= Html::submitButton(
                        '<i class="fa fa-search"></i> Cari',
                        ['class' => 'btn btn-search-custom']
                    ) ?>
                </div>

                <?= Html::endForm() ?>

            </div>
        </div>
    </div>
</div>

<!-- TOOLBAR DATA PRODUKSI -->
<div class="production-toolbar">

    <div class="row">
        <div class="col-md-5">
            <h2>
                <i class="fa fa-database"></i> Data Produksi
            </h2>

            <div class="subtitle">
                Monitoring dan pengelolaan data produksi kepesertaan
            </div>
        </div>

        <div class="col-md-7 text-right">

            <?php
            $exportParams = ['export'];

            foreach ([
                'status',
                'batch_no',
                'start_date',
                'end_date',
                'id_loan',
                'nama_kantor',
                'approve',
                'nama'
            ] as $key) {

                $value = Yii::$app->request->get($key);

                if ($value !== null && $value !== '' && $value !== []) {
                    $exportParams[$key] = $value;
                }
            }
            ?>

            <?= Html::a(
                '<i class="fa fa-search"></i> Search',
                'javascript:void(0)',
                [
                    'class' => 'btn btn-production btn-blue',
                    'data-toggle' => 'modal',
                    'data-target' => '#search-modal',
                ]
            ) ?>

            <?= Html::a(
                '<i class="fa fa-calendar"></i> Filter Tanggal',
                'javascript:void(0)',
                [
                    'class' => 'btn btn-production btn-navy',
                    'data-toggle' => 'modal',
                    'data-target' => '#search-modal-filter',
                ]
            ) ?>

            <?= Html::a(
                '<i class="fa fa-download"></i> Export Excel',
                $exportParams,
                [
                    'class' => 'btn btn-production btn-gold',
                ]
            ) ?>

        </div>
    </div>

</div>

<!-- ALERT -->
<?= Alert::widget() ?>

<!-- TABLE DATA -->
<div class="production-table-card">

    <div class="row" style="margin-bottom:18px;">
        <div class="col-md-6">
            <h4 style="color:#003B70;font-weight:700;margin:5px 0;">
                <i class="fa fa-list-alt"></i> Daftar Produksi
            </h4>
            <small style="color:#8492a6;">
                Detail data kepesertaan
            </small>
        </div>
    </div>

    <div class="table-responsive">

        <table class="table table-hover nowrap production-table">

            <thead>
                <tr>
                    <th width="1">No</th>
                    <th>Produk</th>
                    <th>Batch No</th>
                    <th>Nama Peserta</th>
                    <th>Tanggal Lahir</th>
                    <th>Nomor Peserta</th>
                    <th>Start Date</th>
                    <th>End Date</th>
                    <th>Premi</th>
                    <th>Uang Pertanggungan</th>
                    <th>Status Peserta</th>
                    <th>Status Dokumen</th>
                    <th>Tanggal Pengajuan</th>
                    <th>User</th>
                    <th width="1">Action</th>
                </tr>
            </thead>

            <tbody>

                <?php
                $i = $pagination->offset + 1;

                if (!empty($models)) :
                    foreach ($models as $model) :
                ?>

                    <tr>
                        <td><?= $i; ?></td>

                        <td>
                            <strong><?= $model['produk']; ?></strong>
                        </td>

                        <td><?= $model['batch_no']; ?></td>

                        <td>
                            <strong><?= $model['nama']; ?></strong>
                        </td>

                        <td><?= $model['tgl_lahir']; ?></td>

                        <td><?= $model['member_no']; ?></td>

                        <td>
                            <?= Utils::convertDateTodMy($model['start_date']); ?>
                        </td>

                        <td>
                            <?= Utils::convertDateTodMy($model['end_date']); ?>
                        </td>

                        <td>
                            <strong>
                                <?= number_format($model['gross_premium']); ?>
                            </strong>
                        </td>

                        <td>
                            <?= number_format($model['sum_insured']); ?>
                        </td>

                        <td><?= $model['status']; ?></td>

                        <td><?= $model['approve']; ?></td>

                        <td><?= $model['created_at']; ?></td>

                        <td><?= $model['nama_kantor']; ?></td>

                        <td>
                            <div class="action-buttons">

                                <?= Html::a(
                                    '<i class="fa fa-search"></i>',
                                    [
                                        'data-produksi/view',
                                        'id' => $model['id'],
                                    ],
                                    [
                                        'class' => 'btn btn-sm btn-view',
                                        'title' => 'View',
                                    ]
                                ); ?>

                                <?= Html::a(
                                    '<i class="fa fa-trash"></i>',
                                    [
                                        'member/delete',
                                        'id' => $model['id'],
                                    ],
                                    [
                                        'class' => 'btn btn-sm btn-delete',
                                        'title' => 'Delete',
                                        'data-confirm' => 'Are you sure want to delete?',
                                        'data-method' => 'post',
                                    ]
                                ); ?>

                            </div>
                        </td>
                    </tr>

                <?php
                    $i++;
                    endforeach;
                else :
                ?>

                    <tr>
                        <td colspan="15" class="text-center"
                            style="padding:35px;color:#8492a6;">

                            <i class="fa fa-folder-open"
                               style="font-size:35px;display:block;margin-bottom:12px;">
                            </i>

                            Tidak ada data produksi ditemukan.

                        </td>
                    </tr>

                <?php endif; ?>

            </tbody>

        </table>

    </div>

    <!-- PAGINATION -->
    <div style="margin-top:20px;">

        <?= LinkPager::widget([
            'pagination' => $pagination,
            'disabledPageCssClass' => 'page-link',
            'options' => [
                'class' => 'pagination pagination-split mb-0 mt-4'
            ],
            'linkContainerOptions' => [
                'class' => 'page-item'
            ],
            'linkOptions' => [
                'class' => 'page-link'
            ],
        ]); ?>

    </div>

</div>

<?php
$script = <<< JS

$(document).on('focus', '.dtpckr', function () {

    if (!$(this).data('datepicker')) {

        $(this).datepicker({
            format: "yyyy-mm-dd",
            autoclose: true,
            todayHighlight: true
        });

    }

});

JS;

$this->registerJs($script, \yii\web\View::POS_END);
?>
</div>

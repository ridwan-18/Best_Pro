
<?php

use yii\helpers\Html;
use app\widgets\Alert;
use yii\widgets\LinkPager;
use app\models\Utils;

$this->title = 'Data Produksi - ' . Yii::$app->name;

$exportParams = ['export'];

foreach ([
    'status', 'batch_no', 'start_date', 'end_date',
    'id_loan', 'nama_kantor', 'approve', 'nama'
] as $key) {
    $value = Yii::$app->request->get($key);

    if ($value !== null && $value !== '' && $value !== []) {
        $exportParams[$key] = $value;
    }
}
?>

<div class="production-page">

    <!-- HEADER -->
    <div class="production-header">
        <div>
            <div class="production-breadcrumb">
                <i class="fa fa-home"></i> Dashboard
                <span>/</span> Data Produksi
            </div>

            <h2>Data Produksi</h2>
            <p>Kelola dan pantau data kepesertaan serta dokumen produksi.</p>
        </div>

        <div class="production-actions">

            <?= Html::a(
                '<i class="fa fa-search"></i> Search',
                'javascript:void(0)',
                [
                    'class' => 'btn btn-search',
                    'data-toggle' => 'modal',
                    'data-target' => '#search-modal',
                ]
            ) ?>

            <?= Html::a(
                '<i class="fa fa-calendar"></i> Filter Tanggal',
                'javascript:void(0)',
                [
                    'class' => 'btn btn-date',
                    'data-toggle' => 'modal',
                    'data-target' => '#search-modal-filter',
                ]
            ) ?>

            <?= Html::a(
                '<i class="fa fa-file-excel-o"></i> Export Excel',
                $exportParams,
                ['class' => 'btn btn-export']
            ) ?>

        </div>
    </div>

    <?= Alert::widget() ?>

    <!-- TABLE -->
    <div class="production-card">

        <div class="production-card-header">
            <div>
                <h4>Daftar Kepesertaan</h4>
                <span>Informasi seluruh data produksi</span>
            </div>

            <div class="table-info">
                <i class="fa fa-database"></i> Data Produksi
            </div>
        </div>

        <div class="table-responsive">
            <table class="table production-table">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Produk</th>
                        <th>Batch No</th>
                        <th>Nama Peserta</th>
                        <th>Tanggal Lahir</th>
                        <th>Nomor Peserta</th>
                        <th>Start Date</th>
                        <th>End Date</th>
                        <th class="text-right">Premi</th>
                        <th class="text-right">Uang Pertanggungan</th>
                        <th>Status Peserta</th>
                        <th>Status Dokumen</th>
                        <th>Tanggal Pengajuan</th>
                        <th>User</th>
                        <th class="text-center">Action</th>
                    </tr>
                </thead>

                <tbody>
                <?php
                $i = $pagination->offset + 1;

                if (!empty($models)):
                    foreach ($models as $model):

                        $status = strtolower(trim($model['status']));
                        $approve = strtolower(trim($model['approve']));

                        $statusClass = 'status-default';

                        if (strpos($status, 'active') !== false ||
                            strpos($status, 'aktif') !== false) {
                            $statusClass = 'status-success';
                        } elseif (strpos($status, 'pending') !== false) {
                            $statusClass = 'status-warning';
                        } elseif (strpos($status, 'reject') !== false ||
                                  strpos($status, 'cancel') !== false) {
                            $statusClass = 'status-danger';
                        }

                        $approveClass = 'status-default';

                        if (strpos($approve, 'approve') !== false ||
                            strpos($approve, 'approved') !== false ||
                            strpos($approve, 'setuju') !== false) {
                            $approveClass = 'status-success';
                        } elseif (strpos($approve, 'pending') !== false) {
                            $approveClass = 'status-warning';
                        } elseif (strpos($approve, 'reject') !== false) {
                            $approveClass = 'status-danger';
                        }
                ?>

                    <tr>
                        <td class="text-muted"><?= $i ?></td>

                        <td>
                            <span class="product-name">
                                <?= Html::encode($model['produk']) ?>
                            </span>
                        </td>

                        <td>
                            <span class="batch-number">
                                <?= Html::encode($model['batch_no']) ?>
                            </span>
                        </td>

                        <td>
                            <strong><?= Html::encode($model['nama']) ?></strong>
                        </td>

                        <td><?= Html::encode($model['tgl_lahir']) ?></td>

                        <td>
                            <span class="member-number">
                                <?= Html::encode($model['member_no']) ?>
                            </span>
                        </td>

                        <td><?= Utils::convertDateTodMy($model['start_date']) ?></td>

                        <td><?= Utils::convertDateTodMy($model['end_date']) ?></td>

                        <td class="text-right money">
                            <?= number_format((float)$model['gross_premium'], 0, ',', '.') ?>
                        </td>

                        <td class="text-right money">
                            <?= number_format((float)$model['sum_insured'], 0, ',', '.') ?>
                        </td>

                        <td>
                            <span class="status-badge <?= $statusClass ?>">
                                <?= Html::encode($model['status']) ?>
                            </span>
                        </td>

                        <td>
                            <span class="status-badge <?= $approveClass ?>">
                                <?= Html::encode($model['approve']) ?>
                            </span>
                        </td>

                        <td><?= Html::encode($model['created_at']) ?></td>

                        <td>
                            <span class="user-name">
                                <i class="fa fa-building-o"></i>
                                <?= Html::encode($model['nama_kantor']) ?>
                            </span>
                        </td>

                        <td class="text-center">
                            <div class="action-buttons">

                                <?= Html::a(
                                    '<i class="fa fa-eye"></i>',
                                    ['data-produksi/view', 'id' => $model['id']],
                                    [
                                        'class' => 'btn-action btn-view',
                                        'title' => 'View Detail',
                                    ]
                                ) ?>

                                <?= Html::a(
                                    '<i class="fa fa-trash"></i>',
                                    ['member/delete', 'id' => $model['id']],
                                    [
                                        'class' => 'btn-action btn-delete',
                                        'title' => 'Delete',
                                        'data-confirm' => 'Are you sure want to delete?',
                                        'data-method' => 'post',
                                    ]
                                ) ?>

                            </div>
                        </td>
                    </tr>

                <?php
                    $i++;
                    endforeach;
                else:
                ?>

                    <tr>
                        <td colspan="15" class="empty-data">
                            <i class="fa fa-folder-open-o"></i>
                            <h5>Tidak Ada Data</h5>
                            <p>Data produksi tidak ditemukan.</p>
                        </td>
                    </tr>

                <?php endif; ?>
                </tbody>
            </table>
        </div>

        <div class="production-footer">
            <span>Menampilkan data produksi</span>

            <?= LinkPager::widget([
                'pagination' => $pagination,
                'disabledPageCssClass' => 'page-link',
                'options' => [
                    'class' => 'pagination production-pagination'
                ],
                'linkContainerOptions' => [
                    'class' => 'page-item'
                ],
                'linkOptions' => [
                    'class' => 'page-link'
                ],
            ]) ?>
        </div>

    </div>
</div>

<style>

.production-page {
    padding: 5px 0 25px;
    color: #344054;
}

.production-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    gap: 20px;
    margin-bottom: 25px;
}

.production-header h2 {
    font-size: 25px;
    font-weight: 700;
    color: #253858;
    margin: 8px 0 5px;
}

.production-header p {
    color: #8492a6;
    margin: 0;
    font-size: 13px;
}

.production-breadcrumb {
    font-size: 12px;
    color: #98a2b3;
}

.production-breadcrumb span {
    margin: 0 8px;
}

.production-actions {
    display: flex;
    gap: 8px;
    flex-wrap: wrap;
}

.production-actions .btn {
    border-radius: 7px;
    padding: 10px 15px;
    font-size: 12px;
    font-weight: 600;
    border: none;
    box-shadow: 0 2px 5px rgba(0,0,0,.05);
    transition: .2s;
}

.production-actions .btn:hover {
    transform: translateY(-2px);
    opacity: .9;
}

.btn-search {
    background: #e9f2ff;
    color: #2874c8;
}

.btn-date {
    background: #f0edff;
    color: #7254c8;
}

.btn-export {
    background: #e5f7ed;
    color: #198754;
}

/* CARD */

.production-card {
    background: #fff;
    border-radius: 12px;
    border: 1px solid #edf0f5;
    box-shadow: 0 4px 20px rgba(30,50,90,.045);
    overflow: hidden;
}

.production-card-header {
    padding: 20px 22px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    border-bottom: 1px solid #edf0f5;
}

.production-card-header h4 {
    font-size: 16px;
    font-weight: 700;
    color: #253858;
    margin: 0 0 5px;
}

.production-card-header span {
    color: #98a2b3;
    font-size: 12px;
}

.production-card-header .table-info {
    background: #f4f7fb;
    padding: 7px 12px;
    border-radius: 6px;
    font-size: 11px;
    color: #667085;
}

/* TABLE */

.production-table {
    margin-bottom: 0;
    min-width: 1500px;
    font-size: 12px;
}

.production-table thead th {
    background: #f7f9fc;
    color: #667085;
    font-weight: 700;
    font-size: 11px;
    text-transform: uppercase;
    letter-spacing: .3px;
    padding: 15px 12px;
    border-top: none;
    border-bottom: 1px solid #e9edf3;
    white-space: nowrap;
}

.production-table tbody td {
    padding: 14px 12px;
    vertical-align: middle;
    border-top: 1px solid #f0f2f6;
    color: #475467;
    white-space: nowrap;
}

.production-table tbody tr {
    transition: background .2s;
}

.production-table tbody tr:hover {
    background: #f7faff;
}

.product-name {
    color: #2874c8;
    font-weight: 600;
}

.batch-number,
.member-number {
    font-family: monospace;
    font-size: 12px;
    color: #475467;
}

.money {
    font-weight: 600;
    color: #344054 !important;
    font-variant-numeric: tabular-nums;
}

.user-name {
    color: #667085;
}

/* STATUS */

.status-badge {
    display: inline-block;
    padding: 5px 9px;
    border-radius: 20px;
    font-size: 10px;
    font-weight: 700;
    white-space: nowrap;
}

.status-success {
    color: #16804a;
    background: #e6f7ed;
}

.status-warning {
    color: #a66b00;
    background: #fff4d9;
}

.status-danger {
    color: #c0392b;
    background: #fdebea;
}

.status-default {
    color: #667085;
    background: #f0f2f5;
}

/* ACTION */

.action-buttons {
    display: flex;
    justify-content: center;
    gap: 5px;
}

.btn-action {
    width: 30px;
    height: 30px;
    display: inline-flex;
    justify-content: center;
    align-items: center;
    border-radius: 6px;
    text-decoration: none !important;
    transition: .2s;
}

.btn-view {
    color: #2874c8;
    background: #e9f2ff;
}

.btn-delete {
    color: #dc3545;
    background: #fdebea;
}

.btn-action:hover {
    transform: translateY(-2px);
    opacity: .8;
}

/* EMPTY DATA */

.empty-data {
    text-align: center;
    padding: 55px 20px !important;
    color: #98a2b3 !important;
}

.empty-data i {
    font-size: 35px;
    margin-bottom: 12px;
}

.empty-data h5 {
    color: #475467;
    font-weight: 700;
}

.empty-data p {
    margin: 0;
}

/* FOOTER */

.production-footer {
    padding: 17px 22px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    gap: 15px;
    border-top: 1px solid #edf0f5;
}

.production-footer > span {
    color: #98a2b3;
    font-size: 12px;
}

.production-pagination {
    margin: 0;
    gap: 4px;
}

.production-pagination .page-link {
    border: none;
    border-radius: 6px !important;
    color: #667085;
    font-size: 12px;
    min-width: 32px;
    text-align: center;
}

.production-pagination .active .page-link {
    background: #2874c8;
    color: #fff;
}

/* RESPONSIVE */

@media (max-width: 768px) {
    .production-header {
        align-items: flex-start;
        flex-direction: column;
    }

    .production-actions {
        width: 100%;
    }

    .production-actions .btn {
        flex: 1;
    }

    .production-card-header {
        padding: 15px;
    }

    .production-footer {
        padding: 15px;
    }
}
</style>



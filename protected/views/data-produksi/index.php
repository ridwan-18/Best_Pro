```php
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
```
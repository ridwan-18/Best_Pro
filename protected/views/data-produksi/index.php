<?php

use yii\helpers\Html;
use app\widgets\Alert;
use yii\widgets\LinkPager;
use app\models\BatchByPeserta;
use app\models\Member;
use app\models\Utils;



$this->title = 'Data Produksi - ' . Yii::$app->name;
?>
<div class="member-index">
    <div class="modal fade" id="search-modal" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel" aria-hidden="true" style="display: none;">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button>
                    <h4 class="modal-title" id="myLargeModalLabel">Search</h4>
                </div>
                <div class="modal-body">
                    <?= Html::beginForm(['data-produksi/index'], 'get', ['id' => 'member-search-form']) ?>
                    <div class="row">
					
					
					<div class="col-md-6">
                            <div class="form-group">
                                <label for="nama">Nama</label>
                                <?= Html::input('text', 'nama', Yii::$app->request->get('nama'), [
                                    'class' => 'form-control',
                                    'id' => 'nama',
                                ]) ?>
                            </div>
                        </div>
					
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="status">Status Kepesertaan</label>
                                <?= Html::input('text', 'status', Yii::$app->request->get('status'), [
                                    'class' => 'form-control',
                                    'id' => 'status',
                                ]) ?>
                            </div>
                        </div>
						
						 <div class="col-md-6">
                            <div class="form-group">
                                <label for="approve">Status Dokument</label>
                                <?= Html::input('text', 'approve', Yii::$app->request->get('approve'), [
                                    'class' => 'form-control',
                                    'id' => 'approve',
                                ]) ?>
                            </div>
                        </div>
						
						
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="batch_no">Batch No</label>
                                <?= Html::input('text', 'batch_no', Yii::$app->request->get('batch_no'), [
                                    'class' => 'form-control',
                                    'id' => 'batch_no',
                                ]) ?>
                            </div>
                        </div>
						
						
						<div class="col-md-6">
                        <div class="form-group">
                            <label for="start_date">Start Date</label>
                            <?= Html::input('text', 'start_date', Yii::$app->request->get('updated_at'), [
                                'class' => 'form-control dtpckr',
                                'id' => 'start_date',
                            ]) ?>
                        </div>
                    </div>
					
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="end_date">End Date</label>
                            <?= Html::input('text', 'end_date', Yii::$app->request->get('updated_at'), [
                                'class' => 'form-control dtpckr',
                                'id' => 'end_date',
                            ]) ?>
                        </div>
                    </div>
						
						
					 <div class="col-md-6">
                            <div class="form-group">
                                <label for="nama_kantor">Cabang</label>
                                <?= Html::input('text', 'nama_kantor', Yii::$app->request->get('nama_kantor'), [
                                    'class' => 'form-control',
                                    'id' => 'nama_kantor',
                                ]) ?>
                            </div>
                        </div>	
						
					
                    </div>
                    <div class="row mt-4">
                        <div class="col-md-12">
                            <?= Html::submitButton('<i class="fa fa-search"></i> Search', ['class' => 'btn btn-primary waves-effect waves-light']) ?>
                        </div>
                    </div>
                    <?= Html::endForm() ?>
                </div>
            </div>
        </div>
    </div>
	
	
	<div class="modal fade" id="search-modal-filter" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel" aria-hidden="true" style="display: none;">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button>
                    <h4 class="modal-title" id="myLargeModalLabel">Filter Tanggal</h4>
                </div>
                <div class="modal-body">
                    <?= Html::beginForm(['data-produksi/index'], 'get', ['id' => 'search-form']) ?>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="created_at">Start Date</label>
                                <?= Html::input('text', 'created_at', Yii::$app->request->get('created_at'), [
                                    'class' => 'form-control dtpckr',
                                    'id' => 'start_date',
                                ]) ?>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="created_at">End Date</label>
                                <?= Html::input('text', 'created_at', Yii::$app->request->get('created_at'), [
                                    'class' => 'form-control dtpckr',
                                    'id' => 'end_date',
                                ]) ?>
                            </div>
                        </div>
                    </div>
                    <div class="row mt-4">
                        <div class="col-md-12">
                            <?= Html::submitButton('<i class="fa fa-search"></i> Cari', ['class' => 'btn btn-primary waves-effect waves-light']) ?>
                        </div>
                    </div>
                    <?= Html::endForm() ?>
                </div>
            </div>
        </div>
    </div>
	
	
  <div class="row mb-4">
        <div class="col-md-6">
            <h2 class="p-0 m-0">Data Produksi</h2>
        </div>
        <div class="col-md-6 text-right">
		
		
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
		

            <?= Html::a('<i class="fa fa-search"></i> Search', 'javascript:void(0)', [
                'class' => 'btn btn-info waves-effect waves-light',
                'data-toggle' => 'modal',
                'data-target' => '#search-modal',
            ]); ?>
			
			   <?= Html::a('<i class="fa fa-calendar"></i> Filter Tanggal', 'javascript:void(0)', [
                'class' => 'btn btn-info waves-effect waves-light',
                'data-toggle' => 'modal',
                'data-target' => '#search-modal-filter',
            ]); ?>
			
			
	<?= Html::a(
				'<i class="fa fa-download"></i> Export Excel',
				$exportParams,
				[
					'class' => 'btn btn-warning waves-effect waves-light mr-1',
				]
			) ?>
			
        </div>
    </div>
	
	
	
	
	
    <?= Alert::widget() ?>
	
	
   
<div class="row mt-4">
    <div class="col-12">
        <div class="card-box production-table-card">

            <div class="production-table-header">
                <div>
                    <h4>Data Produksi</h4>
                    <p>Daftar data peserta dan informasi produksi</p>
                </div>
                <div class="production-total">
                    Total: <?= $pagination->totalCount; ?> Data
                </div>
            </div>

            <div class="table-responsive">
                <table class="table production-table nowrap">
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

                        if (!empty($models)) :
                            foreach ($models as $model) :
                        ?>
                            <tr>
                                <td class="text-muted"><?= $i; ?></td>

                                <td>
                                    <span class="product-name">
                                        <?= Html::encode($model['produk']); ?>
                                    </span>
                                </td>

                                <td>
                                    <span class="batch-number">
                                        <?= Html::encode($model['batch_no']); ?>
                                    </span>
                                </td>

                                <td>
                                    <strong class="member-name">
                                        <?= Html::encode($model['nama']); ?>
                                    </strong>
                                </td>

                                <td><?= Html::encode($model['tgl_lahir']); ?></td>

                                <td>
                                    <?= Html::encode($model['member_no']); ?>
                                </td>

                                <td>
                                    <?= Utils::convertDateTodMy($model['start_date']); ?>
                                </td>

                                <td>
                                    <?= Utils::convertDateTodMy($model['end_date']); ?>
                                </td>

                                <td class="text-right amount">
                                    <?= number_format($model['gross_premium']); ?>
                                </td>

                                <td class="text-right amount">
                                    <?= number_format($model['sum_insured']); ?>
                                </td>

                                <td>
                                    <?php
                                    $status = strtolower(trim($model['status']));
                                    $statusClass = 'status-default';

                                    if (in_array($status, ['active', 'aktif', 'approved'])) {
                                        $statusClass = 'status-success';
                                    } elseif (in_array($status, ['pending', 'process', 'proses'])) {
                                        $statusClass = 'status-warning';
                                    } elseif (in_array($status, ['rejected', 'inactive', 'ditolak', 'tidak aktif'])) {
                                        $statusClass = 'status-danger';
                                    }
                                    ?>
                                    <span class="status-badge <?= $statusClass; ?>">
                                        <?= Html::encode($model['status']); ?>
                                    </span>
                                </td>

                                <td>
                                    <?php
                                    $approve = strtolower(trim($model['approve']));
                                    $approveClass = 'status-default';

                                    if (in_array($approve, ['approved', 'approve', 'disetujui', 'complete', 'completed'])) {
                                        $approveClass = 'status-success';
                                    } elseif (in_array($approve, ['pending', 'process', 'proses'])) {
                                        $approveClass = 'status-warning';
                                    } elseif (in_array($approve, ['rejected', 'reject', 'ditolak'])) {
                                        $approveClass = 'status-danger';
                                    }
                                    ?>
                                    <span class="status-badge <?= $approveClass; ?>">
                                        <?= Html::encode($model['approve']); ?>
                                    </span>
                                </td>

                                <td>
                                    <?= Html::encode($model['created_at']); ?>
                                </td>

                                <td>
                                    <?= Html::encode($model['nama_kantor']); ?>
                                </td>

                                <td class="text-center">
                                    <div class="action-buttons">

                                        <?= Html::a(
                                            '<i class="fa fa-eye"></i>',
                                            [
                                                'data-produksi/view',
                                                'id' => $model['id'],
                                            ],
                                            [
                                                'class' => 'btn-action btn-view',
                                                'title' => 'View Detail',
                                                'data-toggle' => 'tooltip',
                                            ]
                                        ); ?>

                                        <?= Html::a(
                                            '<i class="fa fa-trash"></i>',
                                            [
                                                'member/delete',
                                                'id' => $model['id'],
                                            ],
                                            [
                                                'class' => 'btn-action btn-delete',
                                                'title' => 'Delete',
                                                'data-toggle' => 'tooltip',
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
                                <td colspan="15" class="text-center empty-data">
                                    <i class="fa fa-folder-open-o"></i>
                                    <p>Tidak ada data produksi</p>
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>

            <div class="production-pagination">
                <?= LinkPager::widget([
                    'pagination' => $pagination,
                    'disabledPageCssClass' => 'page-link',
                    'options' => [
                        'class' => 'pagination pagination-split mb-0 mt-3'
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
    </div>
</div>

	
	
	
</div>

<?php
$script = <<< JS
$(document).on('click', '.dtpckr', function () {
    $(this).datepicker({
        format: "yyyy-mm-dd",
        autoclose: true,
        todayHighlight: true
    });
});
JS;
$this->registerJs($script, \yii\web\View::POS_END);


$css = <<< CSS


/* =====================================
   PRODUCTION TABLE - BESTPRO
===================================== */

.production-table-card {
    background: #ffffff;
    border: 1px solid #edf0f5;
    border-radius: 12px;
    padding: 22px;
    box-shadow: 0 4px 20px rgba(30, 45, 70, 0.05);
}

/* HEADER */

.production-table-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 22px;
    flex-wrap: wrap;
    gap: 12px;
}

.production-table-header h4 {
    font-size: 19px;
    font-weight: 700;
    color: #26364b;
    margin: 0 0 5px;
}

.production-table-header p {
    font-size: 13px;
    color: #8995a7;
    margin: 0;
}

.production-total {
    background: #edf3ff;
    color: #3458a5;
    padding: 8px 15px;
    border-radius: 7px;
    font-size: 12px;
    font-weight: 700;
}

/* TABLE */

.production-table {
    width: 100%;
    border-collapse: separate;
    border-spacing: 0;
    font-size: 12px;
    color: #536176;
    margin-bottom: 0;
}

.production-table thead th {
    background: #263b5a;
    color: #ffffff;
    font-size: 11px;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 0.35px;
    padding: 15px 12px;
    border: none !important;
    white-space: nowrap;
    vertical-align: middle;
}

.production-table thead th:first-child {
    border-radius: 7px 0 0 0;
}

.production-table thead th:last-child {
    border-radius: 0 7px 0 0;
}

.production-table tbody td {
    padding: 14px 12px;
    vertical-align: middle;
    border-top: 1px solid #f0f2f6 !important;
    border-bottom: none !important;
    white-space: nowrap;
    background: #ffffff;
}

.production-table tbody tr {
    transition: background 0.2s ease;
}

.production-table tbody tr:hover td {
    background: #f5f8fd;
}

/* TEXT */

.product-name {
    color: #405c85;
    font-weight: 600;
}

.batch-number {
    background: #f0f3f8;
    color: #52647c;
    padding: 5px 8px;
    border-radius: 5px;
    font-size: 11px;
    font-weight: 600;
}

.member-name {
    color: #293a52;
    font-size: 12px;
}

.amount {
    font-weight: 600;
    color: #354b68;
    font-variant-numeric: tabular-nums;
}

/* STATUS BADGES */

.status-badge {
    display: inline-block;
    padding: 5px 10px;
    border-radius: 20px;
    font-size: 10px;
    font-weight: 700;
    white-space: nowrap;
}

.status-success {
    background: #e5f7ed;
    color: #20965a;
}

.status-warning {
    background: #fff4dc;
    color: #c18a20;
}

.status-danger {
    background: #fdeaea;
    color: #d34c4c;
}

.status-default {
    background: #edf0f4;
    color: #68778c;
}

/* ACTION BUTTONS */

.action-buttons {
    display: flex;
    justify-content: center;
    align-items: center;
    gap: 6px;
}

.btn-action {
    width: 30px;
    height: 30px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    border-radius: 6px;
    text-decoration: none !important;
    font-size: 12px;
    transition: all 0.2s ease;
}

.btn-view {
    background: #eaf1ff;
    color: #4775ce;
}

.btn-view:hover {
    background: #4775ce;
    color: #ffffff;
}

.btn-delete {
    background: #fff0f0;
    color: #dc5c5c;
}

.btn-delete:hover {
    background: #dc5c5c;
    color: #ffffff;
}

/* EMPTY DATA */

.empty-data {
    padding: 45px 15px !important;
    color: #9ba6b5;
}

.empty-data i {
    font-size: 30px;
    margin-bottom: 10px;
}

.empty-data p {
    margin: 5px 0 0;
}

/* PAGINATION */

.production-pagination {
    display: flex;
    justify-content: flex-end;
    margin-top: 18px;
}

.production-pagination .pagination {
    gap: 5px;
}

.production-pagination .page-link {
    border: 1px solid #e8edf3;
    border-radius: 6px !important;
    color: #52647c;
    font-size: 12px;
    padding: 7px 12px;
}

.production-pagination .active .page-link {
    background: #263b5a;
    border-color: #263b5a;
    color: #ffffff;
}

.production-pagination .page-link:hover {
    background: #edf3ff;
    color: #3458a5;
}

/* RESPONSIVE */

@media (max-width: 768px) {
    .production-table-card {
        padding: 14px;
    }

    .production-table-header {
        align-items: flex-start;
    }

    .production-pagination {
        justify-content: center;
    }
}


CSS;

?>
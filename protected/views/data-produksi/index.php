<?php

use yii\helpers\Html;
use app\widgets\Alert;
use yii\widgets\LinkPager;
use app\models\BatchByPeserta;
use app\models\Member;
use app\models\Utils;



$this->title = 'Data Produksi - ' . Yii::$app->name;
?>
<div class="production-page">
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
            <div class="card-box">
                <div class="table-responsive">
                    <table class="table table-hover nowrap m-0">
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
								<th>Status Dokument</th>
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
										  <td><?= $model['produk']; ?></td>
                                        <td><?= $model['batch_no']; ?></td>
										<td><?= $model['nama']; ?></td>
										<td><?= $model['tgl_lahir']; ?></td>
										 <td><?= $model['member_no']; ?></td>
										 <td><?= Utils::convertDateTodMy($model['start_date']); ?></td>
										 <td><?= Utils::convertDateTodMy($model['end_date']); ?></td>
										 <td><?= number_format($model['gross_premium']); ?></td>
										 <td><?= number_format($model['sum_insured']); ?></td>
										<td><?= $model['status']; ?></td>
										<td><?= $model['approve']; ?></td>
										<td><?= $model['created_at']; ?></td>
										<td><?= $model['nama_kantor']; ?></td>
										 <td>
                                            <div class="btn-group mb-2">
                                                <?= Html::a(
                                                    '<i class="fa fa-search"></i>',
                                                    [
                                                        'data-produksi/view',
                                                        'id' => $model['id'],
                                                    ],
                                                    [
                                                        'class' => 'btn btn-light btn-sm waves-effect',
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
                                                        'class' => 'btn btn-light btn-sm waves-effect',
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
                                echo '<tr><td class="text-center" colspan="100">No data</td></tr>';
                            endif;
                            ?>
                        </tbody>
                    </table>
                </div>
                <?= LinkPager::widget([
                    'pagination' => $pagination,
                    'disabledPageCssClass' => 'page-link',
                    'options' => ['class' => 'pagination pagination-split mb-0 mt-4'],
                    'linkContainerOptions' => ['class' => 'page-item'],
                    'linkOptions' => ['class' => 'page-link'],
                ]); ?>
            </div>
        </div>
    </div>
</div>


		<?php

		/* DATEPICKER */
		$script = <<< JS
		$(function () {
			$('.dtpckr').datepicker({
				format: 'yyyy-mm-dd',
				autoclose: true,
				todayHighlight: true,
				orientation: 'bottom'
			});
		});
		JS;

		$this->registerJs($script, \yii\web\View::POS_END);


		/* CSS DATA PRODUKSI */
		$this->registerCss(<<<CSS

		/* =====================================
		   MAIN PAGE
		===================================== */

		.production-page {
			background: #f5f7fb !important;
			padding: 20px !important;
			width: 100%;
			min-height: 100vh;
			color: #344054;
			box-sizing: border-box;
		}

		.production-page * {
			box-sizing: border-box;
		}

		/* =====================================
		   HEADER
		===================================== */

		.production-header {
			display: flex;
			justify-content: space-between;
			align-items: center;
			flex-wrap: wrap;
			gap: 20px;
			margin-bottom: 25px;
			padding: 0;
			background: transparent !important;
		}

		.production-header h2 {
			font-size: 25px;
			font-weight: 700;
			color: #253858 !important;
			margin: 8px 0 5px;
		}

		.production-header p {
			color: #8492a6 !important;
			font-size: 13px;
			margin: 0;
		}

		.production-breadcrumb {
			font-size: 12px;
			color: #98a2b3;
		}

		.production-breadcrumb span {
			margin: 0 8px;
		}

		/* =====================================
		   BUTTONS
		===================================== */

		.production-actions {
			display: flex;
			align-items: center;
			justify-content: flex-end;
			flex-wrap: wrap;
			gap: 8px;
		}

		.production-actions .btn {
			padding: 10px 15px;
			border-radius: 7px;
			border: none;
			font-size: 12px;
			font-weight: 600;
			transition: all .2s ease;
		}

		.production-actions .btn:hover {
			transform: translateY(-2px);
			opacity: .85;
		}

		.btn-search {
			background: #e9f2ff !important;
			color: #2874c8 !important;
		}

		.btn-date {
			background: #f0edff !important;
			color: #7254c8 !important;
		}

		.btn-export {
			background: #e5f7ed !important;
			color: #198754 !important;
		}

		/* =====================================
		   CARD
		===================================== */

		.production-card {
			background: #ffffff !important;
			border-radius: 12px;
			border: 1px solid #edf0f5;
			box-shadow: 0 4px 20px rgba(30,50,90,.05);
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

		/* =====================================
		   TABLE
		===================================== */

		.production-table {
			width: 100%;
			min-width: 1500px;
			margin-bottom: 0;
			font-size: 12px;
			border-collapse: collapse;
		}

		.production-table thead th {
			background: #f0f4fa !important;
			color: #344054 !important;
			font-size: 11px;
			font-weight: 700;
			text-transform: uppercase;
			letter-spacing: .3px;
			padding: 15px 12px;
			border-top: none;
			border-bottom: 1px solid #e9edf3;
			white-space: nowrap;
		}

		.production-table tbody td {
			background: #ffffff;
			color: #475467 !important;
			padding: 14px 12px;
			vertical-align: middle;
			border-top: 1px solid #f0f2f6;
			white-space: nowrap;
		}

		.production-table tbody tr:hover td {
			background: #f5f9ff !important;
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

		/* =====================================
		   STATUS BADGE
		===================================== */

		.status-badge {
			display: inline-block;
			padding: 5px 9px;
			border-radius: 20px;
			font-size: 10px;
			font-weight: 700;
			white-space: nowrap;
		}

		.production-page .status-success {
			color: #16804a !important;
			background: #e6f7ed !important;
		}

		.production-page .status-warning {
			color: #a66b00 !important;
			background: #fff4d9 !important;
		}

		.production-page .status-danger {
			color: #c0392b !important;
			background: #fdebea !important;
		}

		.production-page .status-default {
			color: #667085 !important;
			background: #f0f2f5 !important;
		}

		/* =====================================
		   ACTION BUTTONS
		===================================== */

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
			color: #2874c8 !important;
			background: #e9f2ff !important;
		}

		.btn-delete {
			color: #dc3545 !important;
			background: #fdebea !important;
		}

		.btn-action:hover {
			transform: translateY(-2px);
			opacity: .8;
		}

		/* =====================================
		   EMPTY DATA
		===================================== */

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

		/* =====================================
		   PAGINATION
		===================================== */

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
			background: #2874c8 !important;
			color: #ffffff !important;
		}

		/* =====================================
		   MODAL SEARCH
		===================================== */

		#search-modal .modal-content,
		#search-modal-filter .modal-content {
			border: none;
			border-radius: 12px;
			overflow: hidden;
		}

		#search-modal .modal-header,
		#search-modal-filter .modal-header {
			background: #f5f7fb;
			padding: 18px 22px;
		}

		#search-modal .modal-title,
		#search-modal-filter .modal-title {
			color: #253858;
			font-weight: 700;
		}

		#search-modal .modal-body,
		#search-modal-filter .modal-body {
			padding: 22px;
		}

		#search-modal .form-control,
		#search-modal-filter .form-control {
			border-radius: 7px;
			height: 40px;
			border: 1px solid #dfe4ec;
		}

		/* =====================================
		   RESPONSIVE
		===================================== */

		@media (max-width: 768px) {

			.production-page {
				padding: 12px !important;
			}

			.production-header {
				flex-direction: column;
				align-items: flex-start;
			}

			.production-actions {
				width: 100%;
				justify-content: flex-start;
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

		CSS
		);

		?>

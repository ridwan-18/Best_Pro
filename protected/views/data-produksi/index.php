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

$this->registerCss(<<<CSS

/* DATA PRODUKSI */
.production-page {
    background: #f5f7fb !important;
    padding: 20px !important;
    width: 100%;
    color: #344054;
}

.production-header {
    background: transparent !important;
    padding: 0 !important;
    margin-bottom: 25px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
}

.production-header h2 {
    color: #253858 !important;
    font-size: 25px;
    font-weight: 700;
}

.production-header p {
    color: #8492a6 !important;
}

.production-card {
    background: #fff !important;
    border-radius: 12px;
    border: 1px solid #edf0f5;
    box-shadow: 0 4px 20px rgba(30,50,90,.05);
    overflow: hidden;
}

.production-table thead th {
    background: #f0f4fa !important;
    color: #344054 !important;
    padding: 15px 12px;
    font-size: 11px;
    font-weight: 700;
    white-space: nowrap;
}

.production-table tbody td {
    background: #fff;
    color: #475467 !important;
    padding: 14px 12px;
    vertical-align: middle;
}

.production-table tbody tr:hover td {
    background: #f5f9ff !important;
}

.production-actions {
    display: flex;
    align-items: center;
    justify-content: flex-end;
    gap: 8px;
    flex-wrap: wrap;
}

.production-actions .btn {
    display: inline-block;
    border-radius: 7px;
    padding: 10px 15px;
    font-weight: 600;
}

.production-page .status-success {
    background: #e6f7ed !important;
    color: #16804a !important;
}

.production-page .status-warning {
    background: #fff4d9 !important;
    color: #a66b00 !important;
}

.production-page .status-danger {
    background: #fdebea !important;
    color: #c0392b !important;
}

CSS
);


?>
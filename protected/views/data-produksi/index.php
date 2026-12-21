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
			
			
		<div class="selection-toolbar">
			<div>
				<strong><span id="selectedCount">0</span> data dipilih</strong>
			</div>

			<button type="button"
					id="btnApproveMassal"
					class="btn btn-success"
					disabled>
				<i class="fa fa-check-circle"></i>
				Approve Peserta Terpilih
			</button>
		</div>

            <div class="table-responsive">
                <table class="table production-table nowrap">
                    <thead>
                        <tr>
							<th class="text-center">
								<input type="checkbox" id="checkAll">
							</th>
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
							<td class="text-center">
								<input type="checkbox"
									   class="row-checkbox"
									   value="<?= Html::encode($model['id']); ?>">
							</td>
														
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
										$approve = trim((string)($model['approve'] ?? ''));

										if ($approve === '') {
											$approveClass = 'status-warning';
											$approveLabel = ' ';
										} else {
											$approveLower = strtolower($approve);
											$approveLabel = $approve;

											if (in_array($approveLower, [
												'approved', 'approve', 'disetujui', 'complete', 'completed'
											])) {
												$approveClass = 'status-success';
											} elseif (in_array($approveLower, [
												'pending', 'process', 'proses'
											])) {
												$approveClass = 'status-warning';
											} elseif (in_array($approveLower, [
												'rejected', 'reject', 'ditolak'
											])) {
												$approveClass = 'status-danger';
											} else {
												$approveClass = 'status-default';
											}
										}
										?>

										<span class="status-badge <?= $approveClass; ?>">
											<?= Html::encode($approveLabel); ?>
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
                                <td colspan="16" class="text-center empty-data">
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

// =====================================================
// 1. DATEPICKER
// =====================================================
$(document).off('focus.datepicker', '.dtpckr');

$(document).on('focus.datepicker', '.dtpckr', function () {
    if (!$(this).data('datepicker')) {
        $(this).datepicker({
            format: 'yyyy-mm-dd',
            autoclose: true,
            todayHighlight: true
        });
    }
});


// =====================================================
// 2. UPDATE JUMLAH DATA DIPILIH
// =====================================================
function updateSelectedCount() {

    var total = $('.production-table tbody .row-checkbox:checked').length;

    var totalCheckbox = $('.production-table tbody .row-checkbox').length;

    var checkedCheckbox = $('.production-table tbody .row-checkbox:checked').length;

    // Tampilkan jumlah data
    $('#selectedCount').text(total);

    // Aktifkan tombol approve jika ada data dipilih
    $('#btnApproveMassal').prop('disabled', total === 0);

    // Update checkbox pilih semua
    $('#checkAll').prop(
        'checked',
        totalCheckbox > 0 && checkedCheckbox === totalCheckbox
    );

    // Jika tidak semua dipilih, hilangkan centang
    if (checkedCheckbox < totalCheckbox) {
        $('#checkAll').prop('checked', false);
    }
}


// =====================================================
// 3. CHECKBOX PILIH SEMUA
// =====================================================
$(document).off('change.massal', '#checkAll');

$(document).on('change.massal', '#checkAll', function () {

    var checked = $(this).prop('checked');

    $('.production-table tbody .row-checkbox').prop('checked', checked);

    updateSelectedCount();

});


// =====================================================
// 4. CHECKBOX SETIAP BARIS
// =====================================================
$(document).off('change.massal', '.production-table .row-checkbox');

$(document).on('change.massal', '.production-table .row-checkbox', function () {

    updateSelectedCount();

});


// =====================================================
// 5. APPROVE MASSAL
// =====================================================
$(document).off('click.massal', '#btnApproveMassal');

$(document).on('click.massal', '#btnApproveMassal', function (e) {

    e.preventDefault();

    var ids = [];

    $('.production-table tbody .row-checkbox:checked').each(function () {
        ids.push($(this).val());
    });

    // Validasi pilihan
    if (ids.length === 0) {

        alert('Silakan pilih minimal satu peserta.');

        return;
    }

    // Konfirmasi
    var konfirmasi = confirm(
        'Apakah Anda yakin ingin approve ' +
        ids.length +
        ' peserta terpilih?\\n\\n' +
        'Peserta dalam batch dan policy yang sama juga akan diproses.'
    );

    if (!konfirmasi) {
        return;
    }

    var btn = $(this);

    var tombolAwal = '<i class="fa fa-check-circle"></i> Approve Peserta Terpilih';

    btn.prop('disabled', true);

    btn.html('<i class="fa fa-spinner fa-spin"></i> Processing...');


    // =================================================
    // AJAX REQUEST
    // =================================================
    $.ajax({

        url: 'index.php?r=data-produksi/approve-massal',

        type: 'POST',

        dataType: 'json',

        data: {
            ids: ids,
            _csrf: yii.getCsrfToken()
        },

        success: function (response) {

            if (response && response.success === true) {

                alert(response.message || 'Approve berhasil.');

                window.location.reload();

            } else {

                alert(
                    response.message ||
                    'Approve gagal diproses.'
                );

                btn.prop('disabled', false);

                btn.html(tombolAwal);

                updateSelectedCount();

            }

        },

        error: function (xhr, status, error) {

            console.log('HTTP STATUS:', xhr.status);

            console.log('AJAX STATUS:', status);

            console.log('ERROR:', error);

            console.log('RESPONSE:', xhr.responseText);

            alert(
                'Approve gagal diproses!\\n\\n' +
                'HTTP Status: ' + xhr.status +
                '\\nError: ' + error +
                '\\n\\nSilakan periksa Console browser dengan menekan F12.'
            );

            btn.prop('disabled', false);

            btn.html(tombolAwal);

            updateSelectedCount();

        }

    });

});


// =====================================================
// 6. INISIALISASI SAAT HALAMAN DIBUKA
// =====================================================
$(document).ready(function () {

    updateSelectedCount();

});

JS;

$this->registerJs($script, \yii\web\View::POS_END);







$css = <<< CSS

/* CARD TABLE */
body .production-table-card {
    background: #ffffff !important;
    border: 1px solid #e5eaf1 !important;
    border-radius: 12px !important;
    padding: 22px !important;
    box-shadow: 0 5px 20px rgba(0,0,0,0.06) !important;
}

/* HEADER */
body .production-table-header {
    background: #ffffff !important;
    color: #263b5a !important;
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 20px;
    padding: 0 0 15px;
}

body .production-table-header h4 {
    color: #263b5a !important;
    font-size: 19px;
    font-weight: 700;
}

body .production-table-header p {
    color: #8995a7 !important;
    font-size: 13px;
}

body .production-total {
    background: #edf3ff !important;
    color: #3458a5 !important;
    padding: 9px 15px;
    border-radius: 7px;
    font-weight: 600;
}

/* TABLE HEADER */
body .production-table thead th {
    background: #263b5a !important;
    color: #ffffff !important;
    border: none !important;
    padding: 15px 12px !important;
    font-size: 11px !important;
    font-weight: 600 !important;
    text-transform: uppercase;
    white-space: nowrap;
}

body .production-table thead th:first-child {
    border-radius: 7px 0 0 0;
}

body .production-table thead th:last-child {
    border-radius: 0 7px 0 0;
}

/* TABLE BODY */
body .production-table tbody tr td {
    background: #ffffff !important;
    color: #536176 !important;
    border-top: 1px solid #edf0f5 !important;
    padding: 14px 12px !important;
    font-size: 12px;
    vertical-align: middle;
}

body .production-table tbody tr:hover td {
    background: #f2f6fc !important;
}

body .production-table {
    background: #ffffff !important;
    border-collapse: separate !important;
    border-spacing: 0 !important;
    margin-bottom: 0;
}

/* TEXT */
body .production-table .member-name {
    color: #293a52 !important;
    font-weight: 700;
}

body .production-table .product-name {
    color: #405c85 !important;
    font-weight: 600;
}

body .production-table .batch-number {
    background: #edf1f7 !important;
    color: #52647c !important;
    padding: 5px 8px;
    border-radius: 5px;
}

/* STATUS */
body .production-table .status-badge {
    display: inline-block;
    padding: 5px 10px;
    border-radius: 20px;
    font-size: 10px;
    font-weight: 700;
}

body .production-table .status-success {
    background: #e5f7ed !important;
    color: #20965a !important;
}

body .production-table .status-warning {
    background: #fff4dc !important;
    color: #c18a20 !important;
}

body .production-table .status-danger {
    background: #fdeaea !important;
    color: #d34c4c !important;
}

body .production-table .status-default {
    background: #edf0f4 !important;
    color: #68778c !important;
}

/* ACTION */
body .production-table .action-buttons {
    display: flex;
    justify-content: center;
    gap: 6px;
}

body .production-table .btn-action {
    width: 30px;
    height: 30px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    border-radius: 6px;
    text-decoration: none !important;
}

body .production-table .btn-view {
    background: #eaf1ff !important;
    color: #4775ce !important;
}

body .production-table .btn-delete {
    background: #fff0f0 !important;
    color: #dc5c5c !important;
}

/* PAGINATION */
body .production-pagination {
    display: flex;
    justify-content: flex-end;
    margin-top: 20px;
}

body .production-pagination .page-link {
    background: #ffffff !important;
    color: #52647c !important;
    border: 1px solid #e8edf3 !important;
    border-radius: 6px !important;
}

body .production-pagination .active .page-link {
    background: #263b5a !important;
    color: #ffffff !important;
    border-color: #263b5a !important;
}

/* RESPONSIVE */
@media (max-width: 768px) {
    body .production-table-card {
        padding: 12px !important;
    }

    body .production-pagination {
        justify-content: center;
    }
}

body .production-table th,
body .production-table td {
    font-weight: 700 !important;
}

/* Memastikan teks header tetap tebal */
body .production-table thead th {
    font-weight: 700 !important;
}

/* Badge status */
body .production-table .status-badge {
    font-weight: 700 !important;
}

/* Pagination */
body .production-pagination {
    font-weight: 700 !important;
}


/* BORDER SETIAP KOTAK TABEL */

/* Header tabel */
body .production-table thead th {
    border: 1px solid #405572 !important;
    border-bottom: 2px solid #1d2f49 !important;
}

/* Semua kotak isi tabel */
body .production-table tbody td {
    border: 1px solid #dce3ec !important;
    padding: 14px 12px !important;
}

/* Efek hover */
body .production-table tbody tr:hover td {
    background: #f0f5fc !important;
    border-color: #b8c9df !important;
}

/* Border luar tabel */
body .production-table {
    border: 1px solid #dce3ec !important;
    border-collapse: collapse !important;
}

.production-table input[type="checkbox"] {
    width: 17px;
    height: 17px;
    cursor: pointer;
    accent-color: #2563eb;
    vertical-align: middle;
}

.selection-toolbar {
    display: flex;
    justify-content: flex-end;
    align-items: center;
    padding: 12px 18px;
    margin-bottom: 10px;
    background: #f8fafc;
    border: 1px solid #e2e8f0;
    border-radius: 8px;
    color: #475569;
    font-size: 13px;
    font-weight: 600;
}

#selectedCount {
    color: #2563eb;
    font-weight: 700;
}


CSS;

$this->registerCss($css);



?>
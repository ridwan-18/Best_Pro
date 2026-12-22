<?php

use yii\helpers\Html;
use app\widgets\Alert;
use yii\widgets\LinkPager;
use app\models\Utils;
use app\models\Batch;

$this->title = 'Create - ' . Yii::$app->name;
?>
<div class="create-index">
    <div class="modal fade" id="search-modal" tabindex="-10" role="dialog" aria-labelledby="myLargeModalLabel" aria-hidden="true" style="display: none;">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button>
                    <h4 class="modal-title" id="myLargeModalLabel">Search</h4>
                </div>
                <div class="modal-body">
                    <?= Html::beginForm(['create-member/index'], 'get', ['id' => 'create-search-form']) ?>
                    <div class="row">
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
                                <label for="id_loan">ID Loan</label>
                                <?= Html::input('text', 'id_loan', Yii::$app->request->get('id_loan'), [
                                    'class' => 'form-control',
                                    'id' => 'id_loan',
                                ]) ?>
                            </div>
                        </div>
						
					 <div class="col-md-6">
                            <div class="form-group">
                                <label for="username">User</label>
                                <?= Html::input('text', 'username', Yii::$app->request->get('username'), [
                                    'class' => 'form-control',
                                    'id' => 'username',
                                ]) ?>
                            </div>
                        </div>

					<div class="col-md-6">
                            <div class="form-group">
                                <label for="member_name">Participant Name</label>
                                <?= Html::input('text', 'member_name', Yii::$app->request->get('member_name'), [
                                    'class' => 'form-control',
                                    'id' => 'member_name',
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
    <div class="row mb-4">
        <div class="col-md-6">
            <h2 class="p-0 m-0">View Member</h2>
        </div>
        <div class="col-md-6 text-right">
            <?= Html::a('<i class="fa fa-plus"></i> Create', ['create'], ['class' => 'btn btn-warning waves-effect waves-light']); ?>
            <?= Html::a('<i class="fa fa-search"></i> Search', 'javascript:void(0)', [
                'class' => 'btn btn-info waves-effect waves-light',
                'data-toggle' => 'modal',
                'data-target' => '#search-modal',
            ]); ?>
        </div>
    </div>
    <?= Alert::widget() ?>
    <div class="row mt-4">
        <div class="col-12">
            <div class="card-box">
                <div class="table-responsive">
                    <table class="table table-hover nowrap m-0">
                        <thead>
                         <tr class="<?= strtoupper(trim($model['medical_code'] ?? '')) !== 'GOA' ? 'row-non-goa' : ''; ?>">
                                 <th width="1">No</th>
                                <th>Policy No</th>
								<th>Participant Name</th>
								<th>Birth Date</th>
                                <th>Participant No</th>
                                <th>Start Date</th>
                                <th>End Date</th>
								<th>Premi</th>
								<th>Sum Insured</th>
								<th>UW Limit</th>
								<th>Status</th>
								<th>Uw Notes Reliance</th>
								<th>Print Invoice</th>
								<th>User</th>
                                <th width="1">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $i = $pagination->offset + 1;
                            if (!empty($models)) :
                                foreach ($models as $model) :
                                    $isReqNewRate = ($model['is_req_new_rate'] == 1)
                                        ? '<i class="fa fa-check-square-o fa-lg"></i>'
                                        : '<i class="fa fa-square-o fa-lg"></i>';
                                    $isReqTc = ($model['is_req_tc'] == 1)
                                        ? '<i class="fa fa-check-square-o fa-lg"></i>'
                                        : '<i class="fa fa-square-o fa-lg"></i>';
                                    $isReqReas = ($model['is_req_reas'] == 1)
                                        ? '<i class="fa fa-check-square-o fa-lg"></i>'
                                        : '<i class="fa fa-square-o fa-lg"></i>';
                            ?>
                                    <tr>
                                        <td><?= $i; ?></td>
                                        <td><?= $model['policy_no']; ?></td>
										<td><?= $model['member_name']; ?></td>
										<td><?= Utils::convertDateTodMy($model['date_of_birth']); ?></td>
										 <td><?= $model['member_no']; ?></td>
										 <td><?= Utils::convertDateTodMy($model['start_date']); ?></td>
										 <td><?= Utils::convertDateTodMy($model['end_date']); ?></td>
										 <td><?= number_format($model['gross_premium']); ?></td>
										 <td><?= number_format($model['sum_insured']); ?></td>
										 <td><?= $model['medical_code']; ?></td>
										<td><?= $model['member_status']; ?></td>
										<td><?= $model['uw_notes']; ?></td>
										<td>
										
										<?php
												$key = $model['policy_no'] . '|' . $model['batch_no'];

												$file = isset($batchFiles[$key])
													? $batchFiles[$key]
													: null;
												?>
												<?php if (!empty($file)) : ?>

													<a href="<?= Html::encode($file); ?>"
													   target="_blank"
													   rel="noopener noreferrer"
													   class="btn btn-sm btn-primary">

														<i class="fa fa-file-pdf-o"></i> Open
													</a>

												<?php else : ?>
													-
												<?php endif; ?>
										</td>
										
										<td><?= $model['username']; ?></td>
                                        <td>
                                            <div class="btn-group mb-2">
                                                <?= Html::a(
                                                    '<i class="fa fa-pencil"></i>',
                                                    [
                                                        'create-member/update',
                                                        'id' => $model['id'],
                                                    ],
                                                    [
                                                        'class' => 'btn btn-light btn-sm waves-effect',
                                                        'title' => 'Update',
                                                    ]
                                                ); ?>
                                                <?= Html::a(
                                                    '<i class="fa fa-trash"></i>',
                                                    [
                                                        'create-member/delete',
                                                        'id' => $model->id,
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
$this->registerCss("
    .table tbody tr.row-non-goa > td {
        background-color: #fff3cd !important;
        color: #333 !important;
    }

    .table-hover tbody tr.row-non-goa:hover > td {
        background-color: #ffe08a !important;
    }
");
?>
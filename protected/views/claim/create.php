
<?php

use yii\helpers\ArrayHelper;
use yii\helpers\Html;

use app\models\Member;
use app\models\ClaimReason;
use app\models\Disease;
use app\models\PlaceOfDeath;

// MEMBER LIST
$membersData = Member::find()
    ->asArray()
    ->select([
        'member_no',
        'member_name'
    ])
    ->where([
        'status' => 'Inforce',
        'created_by' => Yii::$app->user->identity->id
    ])
    ->orderBy(['id' => SORT_ASC])
    ->all();

$members = [];
foreach ($membersData as $member) {
    $members[$member['member_no']] =
        $member['member_no'] . ' - ' . $member['member_name'];
}

$claimReasons = ArrayHelper::map(ClaimReason::getAll(), 'name', 'name');
$diseases = ArrayHelper::map(Disease::getAll(), 'name', 'name');
$placeOfDeaths = ArrayHelper::map(PlaceOfDeath::getAll(), 'name', 'name');

?>

<style>
.claim-page {
    padding-bottom: 30px;
}

.claim-header {
    background: linear-gradient(135deg, #1e3c72, #2a5298);
    color: #fff;
    padding: 25px 30px;
    border-radius: 10px;
    margin-bottom: 25px;
}

.claim-header h3 {
    margin: 0;
    font-weight: 600;
}

.claim-header p {
    margin: 5px 0 0;
    opacity: .85;
}

.claim-header .form-control {
    border: none;
    height: 42px;
}

.claim-card {
    background: #fff;
    border: 1px solid #e5e9f0;
    border-radius: 10px;
    margin-bottom: 25px;
    box-shadow: 0 2px 8px rgba(0,0,0,.04);
    overflow: hidden;
}

.claim-card-header {
    padding: 16px 22px;
    border-bottom: 1px solid #edf0f5;
    background: #fafbfd;
}

.claim-card-header h5 {
    margin: 0;
    font-size: 16px;
    font-weight: 600;
    color: #263445;
}

.claim-card-body {
    padding: 22px;
}

.claim-label {
    display: block;
    font-size: 13px;
    font-weight: 600;
    color: #596579;
    margin-bottom: 7px;
}

.claim-page .form-control {
    border-radius: 6px;
    border: 1px solid #dce2ea;
    min-height: 40px;
    box-shadow: none;
}

.claim-page .form-control:focus {
    border-color: #3678d8;
    box-shadow: 0 0 0 2px rgba(54,120,216,.1);
}

.info-item {
    padding: 12px 15px;
    background: #f8fafd;
    border: 1px solid #edf0f5;
    border-radius: 7px;
    margin-bottom: 12px;
}

.info-item small {
    display: block;
    color: #7b8798;
    font-size: 12px;
    margin-bottom: 4px;
}

.info-item strong {
    color: #263445;
    font-size: 14px;
    font-weight: 600;
    overflow-wrap: anywhere;
}

.info-title {
    font-size: 14px;
    font-weight: 600;
    color: #3678d8;
    margin-bottom: 15px;
}

.claim-table th {
    background: #f5f7fa;
    color: #526071;
    font-size: 13px;
    font-weight: 600;
    vertical-align: middle !important;
}

.claim-table td {
    vertical-align: middle !important;
}

.claim-table .form-control {
    height: auto;
}

.claim-submit {
    padding: 12px 35px;
    border-radius: 7px;
    font-weight: 600;
}

@media(max-width:767px) {
    .claim-header {
        padding: 20px;
    }

    .claim-header .col-md-6 + .col-md-6 {
        margin-top: 18px;
    }

    .claim-card-body {
        padding: 15px;
    }
}
</style>

<div class="claim-page">

    <?= Html::beginForm(['claim/create'], 'post', [
        'id' => 'main-form',
        'enctype' => 'multipart/form-data'
    ]) ?>

    <!-- HEADER -->
    <div class="claim-header">
        <div class="row align-items-center">
            <div class="col-md-6">
                <h3>Create Claim</h3>
                <p>Claim Registration Form</p>
            </div>

            <div class="col-md-6">
                <label class="claim-label" style="color:#fff;">
                    Select Member
                </label>

                <?= Html::dropDownList(
                    'member_no',
                    $selectedMemberNo,
                    $members,
                    [
                        'prompt' => '- Select Member -',
                        'class' => 'form-control',
                        'onchange' => 'this.form.submit()'
                    ]
                ) ?>
            </div>
        </div>
    </div>

    <?php if (!empty($selectedMemberNo)): ?>

        <?= Html::hiddenInput('submit_claim', 1) ?>

        <!-- MEMBER INFORMATION -->
        <div class="claim-card">

            <div class="claim-card-header">
                <h5>
                    <i class="fa fa-user-circle"></i>
                    Member & Policy Information
                </h5>
            </div>

            <div class="claim-card-body">

                <div class="row">

                    <div class="col-md-6">
                        <div class="info-title">POLICY INFORMATION</div>

                        <div class="info-item">
                            <small>Policy Number</small>
                            <strong><?= Html::encode($policy->policy_no) ?></strong>
                        </div>

                        <div class="info-item">
                            <small>Policy Holder</small>
                            <strong><?= Html::encode($partner->name) ?></strong>
                        </div>

                        <div class="info-item">
                            <small>Product</small>
                            <strong><?= Html::encode($product->name) ?></strong>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="info-title">MEMBER INFORMATION</div>

                        <div class="row">
                            <div class="col-sm-6">
                                <div class="info-item">
                                    <small>Member Number</small>
                                    <strong><?= Html::encode($get_member->member_no) ?></strong>
                                </div>
                            </div>

                            <div class="col-sm-6">
                                <div class="info-item">
                                    <small>Member Name</small>
                                    <strong><?= Html::encode($get_member->member_name) ?></strong>
                                </div>
                            </div>

                            <div class="col-sm-6">
                                <div class="info-item">
                                    <small>Date of Birth</small>
                                    <strong><?= Html::encode($get_member->date_of_birth) ?></strong>
                                </div>
                            </div>

                            <div class="col-sm-6">
                                <div class="info-item">
                                    <small>Age</small>
                                    <strong><?= Html::encode($get_member->age) ?> Years</strong>
                                </div>
                            </div>

                            <div class="col-sm-6">
                                <div class="info-item">
                                    <small>Sum Insured / Plafond</small>
                                    <strong><?= Html::encode($get_member->sum_insured) ?></strong>
                                </div>
                            </div>

                            <div class="col-sm-6">
                                <div class="info-item">
                                    <small>Start Date</small>
                                    <strong><?= Html::encode($get_member->start_date) ?></strong>
                                </div>
                            </div>

                            <div class="col-sm-6">
                                <div class="info-item">
                                    <small>End Date</small>
                                    <strong><?= Html::encode($get_member->end_date) ?></strong>
                                </div>
                            </div>
                        </div>

                    </div>

                </div>

            </div>
        </div>

        <!-- CLAIM INFORMATION -->
        <div class="claim-card">

            <div class="claim-card-header">
                <h5>
                    <i class="fa fa-file-text-o"></i>
                    Claim Information
                </h5>
            </div>

            <div class="claim-card-body">

                <div class="row">

                    <div class="col-md-6 mb-3">
                        <label class="claim-label">Incident Date <span class="text-danger">*</span></label>

                        <?= Html::textInput('incident_date', null, [
                            'class' => 'form-control',
                            'placeholder' => 'Select Incident Date',
                            'required' => true,
                            'autocomplete' => 'off'
                        ]) ?>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="claim-label">Claim Reason <span class="text-danger">*</span></label>

                        <?= Html::dropDownList(
                            'claim_reason',
                            null,
                            $claimReasons,
                            [
                                'class' => 'form-control',
                                'prompt' => '- Select Claim Reason -',
                                'required' => true
                            ]
                        ) ?>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="claim-label">Disease <span class="text-danger">*</span></label>

                        <?= Html::dropDownList(
                            'disease',
                            null,
                            $diseases,
                            [
                                'class' => 'form-control',
                                'prompt' => '- Select Disease -',
                                'required' => true
                            ]
                        ) ?>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="claim-label">Place of Death <span class="text-danger">*</span></label>

                        <?= Html::dropDownList(
                            'place_of_death',
                            null,
                            $placeOfDeaths,
                            [
                                'class' => 'form-control',
                                'prompt' => '- Select Place -',
                                'required' => true
                            ]
                        ) ?>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="claim-label">Estimated Amount</label>

                        <?= Html::textInput('estimated_amount', null, [
                            'class' => 'form-control',
                            'id' => 'estimated-amount',
                            'placeholder' => 'Enter Estimated Amount'
                        ]) ?>
                    </div>

                </div>

            </div>
        </div>

        <!-- DOCUMENT INFORMATION -->
        <div class="claim-card">

            <div class="claim-card-header">
                <h5>
                    <i class="fa fa-folder-open"></i>
                    Document Information
                </h5>
            </div>

            <div class="claim-card-body">

                <div class="row">

                    <div class="col-md-6 mb-3">
                        <label class="claim-label">Document Status</label>

                        <?= Html::dropDownList(
                            'doc_status',
                            null,
                            [
                                0 => 'Pending',
                                1 => 'Complete'
                            ],
                            [
                                'class' => 'form-control'
                            ]
                        ) ?>
                    </div>

                    <div class="col-md-12 mb-3">
                        <label class="claim-label">Notes</label>

                        <?= Html::textarea('doc_notes', null, [
                            'class' => 'form-control',
                            'rows' => 3,
                            'placeholder' => 'Enter document notes...'
                        ]) ?>
                    </div>

                </div>

                <hr>

                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h6 style="font-weight:600;margin:0;">
                        Required Documents
                    </h6>

                    <span class="badge badge-info">
                        <?= count($dokumen_detail ?? []) ?> Documents
                    </span>
                </div>

                <div class="table-responsive">
                    <table class="table table-bordered table-hover claim-table">

                        <thead>
                            <tr>
                                <th width="60" class="text-center">No</th>
                                <th>Document Name</th>
                                <th width="45%">Upload File</th>
                            </tr>
                        </thead>

                        <tbody>

                        <?php if (!empty($dokumen_detail)): ?>

                            <?php foreach ($dokumen_detail as $i => $dd): ?>

                                <tr>
                                    <td class="text-center">
                                        <?= $i + 1 ?>
                                    </td>

                                    <td>
                                        <strong>
                                            <?= Html::encode($dd['nama_dokument']) ?>
                                        </strong>
                                    </td>

                                    <td>
                                        <?= Html::hiddenInput(
                                            'doc_ids[]',
                                            $dd['id']
                                        ) ?>

                                        <?= Html::fileInput(
                                            'documents[]',
                                            null,
                                            [
                                                'class' => 'form-control',
                                                'accept' => '.pdf,.jpg,.jpeg,.png'
                                            ]
                                        ) ?>
                                    </td>
                                </tr>

                            <?php endforeach; ?>

                        <?php else: ?>

                            <tr>
                                <td colspan="3" class="text-center text-muted">
                                    No documents available.
                                </td>
                            </tr>

                        <?php endif; ?>

                        </tbody>

                    </table>
                </div>

                <small class="text-muted">
                    Supported formats: PDF, JPG, JPEG, PNG.
                </small>

            </div>
        </div>

        <!-- ACTION BUTTON -->
        <div class="row mb-4">
            <div class="col-md-12 text-right">

                <?= Html::submitButton(
                    '<i class="fa fa-save"></i> Save Claim',
                    [
                        'class' => 'btn btn-success btn-lg claim-submit',
                        'encode' => false
                    ]
                ) ?>

            </div>
        </div>

    <?php endif; ?>

    <?= Html::endForm() ?>

</div>

<?php

$this->registerJs("
    easyNumberSeparator({
        selector: '#estimated-amount',
        separator: ','
    });
");

?>

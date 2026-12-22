
<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;
use app\widgets\Alert;
use app\models\Member;
use app\models\Policy;
use app\models\User;
use yii\helpers\ArrayHelper;
use yii\helpers\Url;


$createdBy = Yii::$app->user->identity->id;
$user = User::findOne(['id' => $createdBy]);

$partnerIds = array_filter(
    explode(',', $user->partner_id)
);

$policies = Policy::find()
    ->asArray()
    ->select([
        'policy.id',
        'policy.partner_id',
        'policy.policy_no',
        'partner.name AS partner'
    ])
    ->innerJoin('partner', 'partner.id = policy.partner_id')
    ->where(['policy.partner_id' => $partnerIds])
    ->orderBy(['policy.id' => SORT_ASC])
    ->all();

$options = [];

foreach ($policies as $policy) {
    $options[] = [
        'value' => $policy['policy_no'],
        'label' => $policy['policy_no'] . ' - ' . $policy['partner']
    ];
}

$policyOptions = ArrayHelper::map(
    $options,
    'value',
    'label'
);

$this->title = 'Input Data Member - ' . Yii::$app->name;

$calculateUrl = Url::to([
    'create-member/calculate-premium'
]);


$css = <<< CSS

.member-create {
    background: #f3f6fb;
    width: 100%;
    max-width: none;
    padding: 20px 25px 40px;
    border-radius: 0;
    font-family: Arial, sans-serif;
    color: #263449;
    box-sizing: border-box;
}

.premium-wrapper {
    width: 100%;
    max-width: none;
    margin: 0;
    padding: 0;
}

/* HEADER */

.premium-header {
    background: linear-gradient(120deg, #102747, #24517e);
    padding: 32px 35px;
    border-radius: 14px;
    color: #fff;
    margin-bottom: 25px;
    position: relative;
    overflow: hidden;
    box-shadow: 0 8px 25px rgba(16,39,71,.15);
}

.premium-header:after {
    content: "";
    position: absolute;
    width: 230px;
    height: 230px;
    border: 35px solid rgba(255,255,255,.05);
    border-radius: 50%;
    right: -45px;
    top: -110px;
}

.header-label {
    display: inline-block;
    background: rgba(255,255,255,.13);
    color: #e8c778;
    padding: 7px 14px;
    border-radius: 20px;
    font-size: 11px;
    font-weight: 700;
    letter-spacing: 1px;
    margin-bottom: 14px;
}

.premium-header h2 {
    font-size: 26px;
    font-weight: 700;
    margin: 0 0 9px;
    color: #fff;
}

.premium-header p {
    color: #c5d3e5;
    margin: 0;
    font-size: 13px;
}

/* CARD */

.premium-card {
    background: #fff;
    border: 1px solid #e7edf5;
    border-radius: 13px;
    padding: 25px;
    margin-bottom: 22px;
    box-shadow: 0 3px 14px rgba(30,55,90,.045);
}

/* SECTION TITLE */

.premium-section-title {
    display: flex;
    align-items: center;
    gap: 13px;
    border-bottom: 1px solid #edf0f5;
    padding-bottom: 17px;
    margin-bottom: 22px;
}

.section-number {
    width: 39px;
    height: 39px;
    display: flex;
    align-items: center;
    justify-content: center;
    background: #edf3fb;
    color: #214d7e;
    border-radius: 10px;
    font-weight: 700;
    font-size: 15px;
    flex-shrink: 0;
}

.premium-section-title h4 {
    font-size: 16px;
    font-weight: 700;
    color: #193653;
    margin: 0;
}

.premium-section-title p {
    font-size: 12px;
    color: #8995a6;
    margin: 4px 0 0;
}

/* POLICY */

.policy-card {
    background: #f6f9fd;
    border: 1px solid #e5edf6;
    border-radius: 10px;
    padding: 22px;
    margin-bottom: 25px;
}

/* FORM */

.premium-form .form-group {
    margin-bottom: 19px;
}

.premium-form label {
    color: #475569;
    font-size: 12px;
    font-weight: 700;
    margin-bottom: 8px;
}

.premium-form .form-control {
    height: 43px;
    border: 1px solid #dce3ed;
    border-radius: 7px;
    box-shadow: none;
    background: #fff;
    color: #25364a;
    font-size: 13px;
    padding: 10px 13px;
    transition: all .2s ease;
}

.premium-form .form-control:focus {
    border-color: #356da5;
    box-shadow: 0 0 0 3px rgba(53,109,165,.10);
}

.premium-form textarea.form-control {
    height: auto;
    min-height: 85px;
}

.premium-form .has-error .form-control {
    border-color: #dc3545;
}

.premium-form .help-block {
    font-size: 11px;
}

/* SELECT2 */

.premium-form .select2-container--default
.select2-selection--single {
    height: 43px;
    border: 1px solid #dce3ed;
    border-radius: 7px;
}

.premium-form .select2-container--default
.select2-selection--single
.select2-selection__rendered {
    line-height: 41px;
    padding-left: 13px;
    font-size: 13px;
}

.premium-form .select2-container--default
.select2-selection--single
.select2-selection__arrow {
    height: 41px;
}

/* BMI */

.bmi-result {
    background: #edf4fb;
    border: 1px solid #dce8f5;
    border-radius: 7px;
    padding: 12px;
    min-height: 43px;
    color: #24527f;
    font-size: 13px;
    font-weight: 700;
}

/* PREMIUM CALCULATION */

.premium-calculation {
    background: #f6f9fd;
    border: 1px solid #e6edf5;
    border-radius: 12px;
    padding: 20px;
}

.premium-result {
    background: #fff;
    border: 1px solid #e5eaf1;
    border-radius: 10px;
    padding: 18px;
    height: 100%;
    min-height: 90px;
    transition: all .2s ease;
}

.premium-result:hover {
    border-color: #b7c9df;
    box-shadow: 0 4px 12px rgba(30,55,90,.06);
}

.result-label {
    color: #8290a3;
    font-size: 11px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: .5px;
    margin-bottom: 11px;
}

.result-value {
    font-size: 16px;
    color: #193653;
    font-weight: 700;
    word-break: break-word;
}

.premium-result.highlight {
    background: #193653;
    border-color: #193653;
}

.premium-result.highlight .result-label {
    color: #b9cce1;
}

.premium-result.highlight .result-value {
    color: #f3d48a;
    font-size: 19px;
}

/* HEALTH DECLARATION */

.survey-heading {
    background: #193653;
    color: #fff;
    padding: 21px 25px;
    border-radius: 10px 10px 0 0;
}

.survey-heading h4 {
    font-size: 16px;
    font-weight: 700;
    margin: 0 0 6px;
    color: #fff;
}

.survey-heading p {
    font-size: 12px;
    color: #c6d4e5;
    margin: 0;
}

.survey-content {
    border: 1px solid #e5eaf1;
    border-top: 0;
    border-radius: 0 0 10px 10px;
    padding: 10px 25px;
    background: #fff;
}

.survey-content ol {
    padding-left: 25px;
    margin: 0;
}

.survey-content ol li {
    padding: 19px 5px;
    border-bottom: 1px solid #edf0f5;
    color: #334155;
    font-size: 13px;
    line-height: 1.7;
}

.survey-content ol li:last-child {
    border-bottom: none;
}

.survey-content ol li > label {
    display: block;
    font-size: 13px;
    line-height: 1.7;
    color: #34465c;
    font-weight: 600;
    margin-bottom: 12px;
}

.survey-content .form-group {
    margin-bottom: 10px;
}

.survey-content .radio {
    display: inline-block;
    margin: 5px 20px 8px 0;
}

.survey-content .radio label {
    font-weight: 500;
    font-size: 13px;
    cursor: pointer;
}

.survey-content input[type="radio"] {
    margin-top: 3px;
}

.survey-content textarea {
    max-width: 100%;
}

.survey-content hr {
    display: none;
}

/* SUBMIT */

.submit-area {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding-top: 5px;
}

.premium-note {
    font-size: 11px;
    color: #8995a6;
}

.premium-submit {
    background: #193f67;
    color: #fff;
    border: none;
    border-radius: 8px;
    padding: 13px 35px;
    font-size: 13px;
    font-weight: 700;
    letter-spacing: .3px;
    transition: all .2s ease;
    box-shadow: 0 4px 12px rgba(25,63,103,.18);
}

.premium-submit:hover,
.premium-submit:focus {
    background: #102b49;
    color: #fff;
    transform: translateY(-1px);
}

/* RESPONSIVE */

@media(max-width:767px) {

    .member-create {
        padding: 12px 5px 25px;
    }

    .premium-header {
        padding: 23px 20px;
    }

    .premium-header h2 {
        font-size: 21px;
    }

    .premium-card {
        padding: 17px;
    }

    .premium-result {
        min-height: 80px;
    }

    .survey-content {
        padding: 8px 13px;
    }

    .survey-content ol {
        padding-left: 20px;
    }

    .submit-area {
        display: block;
    }

    .premium-note {
        display: block;
        margin-bottom: 15px;
    }

    .premium-submit {
        width: 100%;
    }
	
	/* FULL WIDTH FORM */

.member-create,
.premium-wrapper {
    width: 100% !important;
    max-width: 100% !important;
}

.premium-wrapper {
    margin: 0 !important;
}

.member-create .row {
    width: 100%;
}

/* Responsive */

@media (max-width: 767px) {
    .member-create {
        padding: 12px 10px 25px;
    }

    .premium-card {
        padding: 15px;
    }
}
	
	

}

CSS;

$this->registerCss($css);

?>

<div class="member-create">

<div class="premium-wrapper">

    <!-- HEADER -->

    <div class="premium-header">

        <span class="header-label">
            MEMBER REGISTRATION
        </span>

        <h2>
            Input Data Member
        </h2>

        <p>
            Member Registration & Premium Underwriting System
        </p>

    </div>

    <?= Alert::widget() ?>

    <?php $form = ActiveForm::begin([
        'id' => 'member-form',
        'options' => [
            'class' => 'premium-form row g-3'
        ],
    ]); ?>


    <!-- ============================================= -->
    <!-- 01 POLICY INFORMATION -->
    <!-- ============================================= -->

    <div class="col-12">

        <div class="policy-card">

            <div class="premium-section-title">

                <div class="section-number">
                    01
                </div>

                <div>
                    <h4>Policy Information</h4>
                    <p>Select the insurance policy</p>
                </div>

            </div>

            <?= $form->field($model, 'policy_no')->dropDownList(
                $policyOptions,
                [
                    'prompt' => '- Select Policy -',
                    'class' => 'form-control slct2',
                    'required' => true,
                    'onchange' => 'updatePremium()'
                ]
            ) ?>

        </div>

    </div>


    <!-- ============================================= -->
    <!-- 02 PERSONAL INFORMATION -->
    <!-- ============================================= -->

    <div class="col-12">

        <div class="premium-card">

            <div class="premium-section-title">

                <div class="section-number">
                    02
                </div>

                <div>
                    <h4>Personal & Loan Information</h4>
                    <p>Enter complete member information</p>
                </div>

            </div>

            <div class="row">

                <div class="col-md-4">
                    <?= $form->field($model, 'id_loan')->textInput() ?>
                </div>

                <div class="col-md-4">
                    <?= $form->field($personal, 'name')->textInput() ?>
                </div>

                <div class="col-md-4">
                    <?= $form->field($personal, 'birth_date')->input(
                        'date',
                        [
                            'value' => Member::dobDate(),
                            'id' => 'personal-birth_date',
                            'onchange' => 'updatePremium()'
                        ]
                    ) ?>
                </div>

                <div class="col-md-4">
                    <?= $form->field($model, 'start_date')->input(
                        'date',
                        [
                            'value' => Member::startDate(),
                            'id' => 'member-start_date',
                            'onchange' => 'updatePremium()'
                        ]
                    ) ?>
                </div>

                <div class="col-md-4">
                    <?= $form->field($model, 'end_date')->input(
                        'date',
                        [
                            'value' => Member::endDate(),
                            'id' => 'member-end_date',
                            'onchange' => 'updatePremium()'
                        ]
                    ) ?>
                </div>

                <div class="col-md-4">
                    <?= $form->field($model, 'sum_insured')->input(
                        'number',
                        [
                            'id' => 'member-sum_insured',
                            'onchange' => 'updatePremium()'
                        ]
                    ) ?>
                </div>

                <div class="col-md-4">
                    <?= $form->field($personal, 'id_card_no')->input('number') ?>
                </div>

                <div class="col-md-4">
                    <?= $form->field($personal, 'phone')->input('number') ?>
                </div>

                <div class="col-md-4">
                    <?= $form->field($personal, 'address')->textInput() ?>
                </div>

                <div class="col-md-4">
                    <?= $form->field($model, 'tinggi_badan')->input(
                        'number',
                        [
                            'id' => 'member-tinggi_badan',
                            'onchange' => 'updatePremium()',
                            'onkeyup' => 'updatePremium()',
                            'min' => 1
                        ]
                    ) ?>
                </div>

                <div class="col-md-4">
                    <?= $form->field($model, 'berat_badan')->input(
                        'number',
                        [
                            'id' => 'member-berat_badan',
                            'onchange' => 'updatePremium()',
                            'onkeyup' => 'updatePremium()',
                            'min' => 1
                        ]
                    ) ?>
                </div>

                <div class="col-md-4">

                    <label class="control-label">
                        BMI (Body Mass Index)
                    </label>

                    <div id="bmi-display" class="bmi-result">
                        -
                    </div>

                </div>

            </div>

        </div>

    </div>


    <div class="col-12">

        <div class="premium-card">

            <div class="premium-section-title">

                <div class="section-number">
                    03
                </div>

                <div>
                    <h4>Information Calculation</h4>
                    <p>
                        Automatic premium calculation based on member information
                    </p>
                </div>

            </div>

            <div class="premium-calculation">

                <div class="row">
				
				<div class="col-md-4 col-sm-6 mb-3">

                        <div class="age-result highlight">

                            <div class="result-label">
                                Age
                            </div>

                            <div id="age-display" class="result-value">
                                -
                            </div>

                        </div>

                    </div>
					
					<div class="col-md-4 col-sm-6 mb-3">

                        <div class="term-result highlight">

                            <div class="result-label">
                                Term
                            </div>

                            <div id="term-display" class="result-value">
                                -
                            </div>

                        </div>

                    </div>
					
					  <div class="col-md-4 col-sm-6 mb-3">

                        <div class="premium-result">

                            <div class="result-label">
                                Rate Premium
                            </div>

                            <div id="rate-display" class="result-value">
                                -
                            </div>

                        </div>

                    </div>

                    <div class="col-md-4 col-sm-6 mb-3">

                        <div class="premium-result ">

                            <div class="result-label">
                                Gross Premium
                            </div>

                            <div id="premium-display" class="result-value">
                                -
                            </div>

                        </div>

                    </div>

                  

                    <div class="col-md-4 col-sm-6 mb-3">

                        <div class="premium-result">

                            <div class="result-label">
                                UW Limit
                            </div>

                            <div id="uw-display" class="result-value">
                                -
                            </div>

                        </div>

                    </div>

                    <div class="col-md-4 col-sm-6 mb-2">

                        <div class="premium-result">

                            <div class="result-label">
                                Extra Premium
                            </div>

                            <div id="extra-display" class="result-value">
                                -
                            </div>

                        </div>

                    </div>
					
					
					 <div class="col-md-4 col-sm-6 mb-2">

                        <div class="premium-result highlight">

                            <div class="result-label">
                                Nett Premium
                            </div>

                            <div id="net-display" class="result-value">
                                -
                            </div>

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </div>


	<div class="col-12" id="health-declaration" style="display:none;">

    <div class="survey-heading">

            <h4>
                04. Health Declaration
            </h4>

            <p>
                Please answer all questions honestly and accurately.
            </p>

        </div>

        <div class="survey-content">

            <ol>

                <li>

                    <label>
                        Apakah Anda saat ini dalam keadaan sehat?
                    </label>

                    <?= $form->field($model, 'keadaan_sehat')->radioList([
                        'Ya' => 'Ya',
                        'Tidak' => 'Tidak',
                    ])->label(false) ?>

                </li>


                <li>

                    <label>
                        Apakah Anda Pernah mendapatkan perawatan di rumah sakit
                        dalam waktu 2 (dua) tahun terakhir? Jika "Ya", sakit apa?
                    </label>

                    <?= $form->field($model, 'pernah_dirawat')->radioList([
                        'Ya' => 'Ya',
                        'Tidak' => 'Tidak',
                    ])->label(false) ?>

                    <?= $form->field($model, 'ket_pernah_dirawat')->textarea([
                        'rows' => 3
                    ])->label(false) ?>

                </li>


                <li>

                    <label>
                        Apakah Anda pernah menderita sakit atau sedang dalam
                        perawatan atau mempunyai keluhan/gejala-gejala salah
                        satu atau lebih penyakit berikut ini:
                        Darah Tinggi, Darah Rendah, Jantung, Stroke, TBC,
                        Paru-paru, Gangguan Ginjal, Epilepsi, Diabetes,
                        Asma, Hati (Liver), Kelamin, Kanker, HIV/AIDS?
                        Jika "Ya", penyakit apa?
                    </label>

                    <?= $form->field($model, 'jenis_penyakit')->radioList([
                        'Ya' => 'Ya',
                        'Tidak' => 'Tidak',
                    ])->label(false) ?>

                    <?= $form->field($model, 'ket_nama_penyakit')->textarea([
                        'rows' => 3
                    ])->label(false) ?>

                </li>


                <li>

                    <label>
                        Apakah ada anggota keluarga (ayah/ibu/adik/kakak)
                        yang menderita penyakit jantung, kanker, stroke,
                        diabetes melitus sebelum mencapai usia 60 tahun?
                    </label>

                    <?= $form->field($model, 'riwayat_penyakit_keluarga')->radioList([
                        'Ya' => 'Ya',
                        'Tidak' => 'Tidak',
                    ])->label(false) ?>

                </li>


                <li>

                    <label>
                        Apakah Anda perokok? Bila "Ya", berapa batang sehari?
                    </label>

                    <?= $form->field($model, 'perokok')->radioList([
                        'Ya' => 'Ya',
                        'Tidak' => 'Tidak',
                    ])->label(false) ?>

                    <?= $form->field($model, 'ket_perbatang_rokok')->textarea([
                        'rows' => 3
                    ])->label(false) ?>

                </li>


                <li>

                    <label>
                        Apakah Anda melakukan/pernah melakukan olahraga yang
                        berisiko tinggi (mendaki gunung, layar gantung,
                        olahraga bermotor, menyelam, dll) atau melakukan
                        penerbangan selain sebagai penumpang komersial
                        yang berjadwal?
                    </label>

                    <?= $form->field($model, 'olahraga_resiko_tinggi')->radioList([
                        'Ya' => 'Ya',
                        'Tidak' => 'Tidak',
                    ])->label(false) ?>

                </li>


                <li>

                    <label>
                        Khusus wanita, apakah Anda dalam keadaan hamil?
                        Jika "Ya", berapa bulan?
                    </label>

                    <?= $form->field($model, 'keadaan_hamil')->radioList([
                        'Ya' => 'Ya',
                        'Tidak' => 'Tidak',
                    ])->label(false) ?>

                    <?= $form->field($model, 'ket_hamil')->textarea([
                        'rows' => 3
                    ])->label(false) ?>

                </li>
				
				 <!--
				
				 <li>
				 
				 <label>
                       Upload File SPK
                  </label>
				 
				<?= Html::beginForm(['create-member/upload-existing'], 'post', [$member['id'] => 'member-upload-form', 'enctype' => 'multipart/form-data']) ?>
				<?= Html::input('hidden', 'id', $member['id'], [
                                'id' => 'id',
                                'required' => 'required',
                ]) ?>
				<?= Html::input('hidden', 'batch_id', $batch->id) ?>
														
			    <?= Html::input('file', 'files_medis', null, ['class' => 'form-control', 'required' => true]) ?>
				<?= Html::submitButton('<i class="fa fa-upload"></i> Upload', ['class' => 'btn btn-primary waves-effect waves-light', 'id' => 'upload-btn']) ?>
												
				<?= Html::endForm() ?>
											
				</li>
				-->
				

            </ol>

        </div>

    </div>


    <!-- ============================================= -->
    <!-- SUBMIT BUTTON -->
    <!-- ============================================= -->

    <div class="col-12">

        <div class="premium-card">

            <div class="submit-area">

                <span class="premium-note">
                    Pastikan seluruh data member sudah benar sebelum submit.
                </span>

                <?= Html::submitButton(
                    'Submit Member &nbsp; →',
                    [
                        'class' => 'btn premium-submit'
                    ]
                ) ?>

            </div>

        </div>

    </div>


    <?php ActiveForm::end(); ?>

</div>
</div>


<?php

// ======================================================
// JAVASCRIPT PREMIUM CALCULATION
// LOGIC DIPERTAHANKAN
// ======================================================

$script = <<< JS

window.updatePremium = function() {
	
	$('#health-declaration').hide();

    var policyNo = $('#member-policy_no').val();
    var birthDate = $('#personal-birth_date').val();
    var startDate = $('#member-start_date').val();
    var endDate = $('#member-end_date').val();
    var sumInsured = $('#member-sum_insured').val();
    var beratbadan = $('#member-berat_badan').val();
    var tinggibadan = $('#member-tinggi_badan').val();

    if (
    !policyNo ||
    !birthDate ||
    !startDate ||
    !endDate ||
    !sumInsured ||
    !beratbadan ||
    !tinggibadan ||
    parseFloat(sumInsured) <= 0 ||
    parseFloat(beratbadan) <= 0 ||
    parseFloat(tinggibadan) <= 0
	) {
		$('#age-display').html('-');
		$('#term-display').html('-');
		$('#premium-display').html('-');
		$('#rate-display').html('-');
		$('#uw-display').html('-');
		$('#bmi-display').html('-');
		$('#extra-display').html('-');
		$('#net-display').html('-');

		$('#health-declaration').hide();

		return;
	}

    // BMI CALCULATION

    var tinggiMeter = parseFloat(tinggibadan) / 100;
    var berat = parseFloat(beratbadan);

    var bmi = berat / (tinggiMeter * tinggiMeter);

    var bmiKategori = '';

    if (bmi < 18.5) {

        bmiKategori = 'Berat badan kurang';

    } else if (bmi >= 18.5 && bmi <= 24.9) {

        bmiKategori = 'Ideal';

    } else if (bmi >= 25 && bmi <= 29.9) {

        bmiKategori = 'Overweight';

    } else if (bmi >= 30 && bmi <= 34.9) {

        bmiKategori = 'Obesitas kelas 1';

    } else if (bmi >= 35 && bmi <= 39.9) {

        bmiKategori = 'Obesitas kelas 2';

    } else if (bmi >= 40) {

        bmiKategori = 'Obesitas kelas 3';

    }

    $('#bmi-display').html(
        bmi.toFixed(2) + ' (' + bmiKategori + ')'
    );


    // PREMIUM CALCULATION
	
	$('#age-display').html('...');
	$('#term-display').html('...');
    $('#premium-display').html('Calculating...');
    $('#rate-display').html('...');
    $('#uw-display').html('...');
    $('#extra-display').html('Calculating...');
	$('#net-display').html('Calculating...');


    $.ajax({

        url: '{$calculateUrl}',

        type: 'POST',

        dataType: 'json',

        data: {

            policy_no: policyNo,
            birth_date: birthDate,
            start_date: startDate,
            end_date: endDate,
            sum_insured: sumInsured,
            berat_badan: beratbadan,
            tinggi_badan: tinggibadan

        },

        success: function(data) {

			if (data.success) {
				
				$('#age-display').html(
					data.age
				);
				
				$('#term-display').html(
					data.term
				);

				$('#premium-display').html(
					data.premium_formatted
				);

				$('#rate-display').html(
					data.rate
				);

				$('#uw-display').html(
					data.uw_limit || '-'
				);

				$('#extra-display').html(
					data.extra_premium_formatted +
					' (' + data.extra_percentage + '%)'
				);
				
				$('#net-display').html(
					data.net_formatted
				);

				// ==================================
				// KONDISI HEALTH DECLARATION
				// ==================================

				var uwLimit = String(data.uw_limit || '')
					.trim()
					.toUpperCase();

				if (uwLimit !== 'GOA') {

					$('#health-declaration').slideDown(300);

				} else {

					$('#health-declaration').slideUp(300);

				}

			} else {
				
				$('#age-display').html(data.message);
				$('#term-display').html(data.message);
				$('#premium-display').html(data.message);
				$('#rate-display').html('-');
				$('#uw-display').html('-');
				$('#extra-display').html('-');
				$('#net-display').html('-');

				$('#health-declaration').hide();

			}

		},

        error: function(xhr) {

            console.error(xhr.responseText);
			
			 $('#age-display').html('-');
			 
			  $('#term-display').html('-');

            $('#premium-display').html(
                'Error calculating premium'
            );

            $('#rate-display').html('-');

            $('#uw-display').html('-');

            $('#extra-display').html('-');
			 $('#net-display').html('-');

        }

    });

};

JS;

$this->registerJs(
    $script,
    \yii\web\View::POS_END
);

?>

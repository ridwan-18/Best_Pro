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
$policyOptions = ArrayHelper::map($options, 'value', 'label');
$this->title = 'Input Data Member - ' . Yii::$app->name;
$calculateUrl = Url::to(['create-member/calculate-premium']);
?>

<div class="member-create">
    <div class="card shadow-sm">
        <div class="card-body">
            <?= Alert::widget() ?>

            <?php $form = ActiveForm::begin([
                'id' => 'member-form',
                'options' => [
                    'class' => 'row g-3'
                ],
            ]); ?>

            <div class="col-12">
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

            <div class="col-12">
                <div class="card-header mt-3 mb-3">
                    <h4 class="m-0">Input Data Member</h4>
                </div>
            </div>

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
                <label class="form-label">BMI</label>
                <div id="bmi-display"
                     class="p-2 border rounded bg-light">
                    -
                </div>
            </div>

            <div class="col-12">
                <div class="card-header mt-3 mb-3">
                    <h5 class="m-0">Premium Calculation</h5>
                </div>
            </div>

            <div class="col-md-4">
                <label class="form-label">Gross Premium</label>
                <div id="premium-display"
                     class="p-2 border rounded bg-light">
                    -
                </div>
            </div>

            <div class="col-md-4">
                <label class="form-label">Rate Premium</label>
                <div id="rate-display"
                     class="p-2 border rounded bg-light">
                    -
                </div>
            </div>

            <div class="col-md-4">

                <label class="form-label">UW Limit</label>

                <div id="uw-display"
                     class="p-2 border rounded bg-light">
                    -
                </div>
            </div>

            <div class="col-md-4">
                <label class="form-label">
                    Extra Premi
                </label>
                <div id="extra-display"
                     class="p-2 border rounded bg-light">
                    -
                </div>
            </div>
			
			
			<div class="col-12 ul-survey">
			<ol>

        <li>
            <label>Apakah Anda saat ini dalam keadaan sehat?</label>
            <?= $form->field($model, 'keadaan_sehat')->radioList([
                1 => 'Ya',
                0 => 'Tidak',
            ])->label(false) ?>
            <hr>
        </li>

        <li>
            <label>Apakah Anda Pernah mendapatkan perawatan di rumah sakit dalam waktu 2 (dua) tahun terakhir? Jika "Ya", sakit apa?</label>

            <?= $form->field($model, 'pernah_dirawat')->radioList([
                1 => 'Ya',
                0 => 'Tidak',
            ])->label(false) ?>

            <?= $form->field($model, 'ket_pernah_dirawat')->textarea([
                'rows' => 3
            ])->label(false) ?>

            <hr>
        </li>

        <li>
            <label>
                Apakah Anda pernah menderita sakit atau sedang dalam perawatan atau mempunyai
                keluhan/gejala-gejala salah satu atau lebih penyakit berikut ini:
                Darah Tinggi, Darah Rendah, Jantung, Stroke, TBC, Paru-paru,
                Gangguan Ginjal, Epilepsi, Diabetes, Asma, Hati (Liver),
                Kelamin, Kanker, HIV/AIDS? Jika "Ya", penyakit apa?
            </label>

            <?= $form->field($model, 'jenis_penyakit')->radioList([
                1 => 'Ya',
                0 => 'Tidak',
            ])->label(false) ?>

            <?= $form->field($model, 'ket_nama_penyakit')->textarea([
                'rows' => 3
            ])->label(false) ?>

            <hr>
        </li>

        <li>
            <label>
                Apakah ada anggota keluarga (ayah/ibu/adik/kakak) yang menderita penyakit
                jantung, kanker, stroke, diabetes melitus sebelum mencapai usia 60 tahun?
            </label>

            <?= $form->field($model, 'riwayat_penyakit_keluarga')->radioList([
                1 => 'Ya',
                0 => 'Tidak',
            ])->label(false) ?>

            <hr>
        </li>

        <li>
            <label>Apakah Anda perokok? Bila "Ya", berapa batang sehari?</label>

            <?= $form->field($model, 'perokok')->radioList([
                1 => 'Ya',
                0 => 'Tidak',
            ])->label(false) ?>

            <?= $form->field($model, 'ket_perbatang_rokok')->textarea([
                'rows' => 3
            ])->label(false) ?>

            <hr>
        </li>

        <li>
            <label>
                Apakah Anda melakukan/pernah melakukan olahraga yang berisiko tinggi
                (mendaki gunung, layar gantung, olahraga bermotor, menyelam, dll)
                atau melakukan penerbangan selain sebagai penumpang komersial
                yang berjadwal?
            </label>

            <?= $form->field($model, 'olahraga_resiko_tinggi')->radioList([
                1 => 'Ya',
                0 => 'Tidak',
            ])->label(false) ?>

            <hr>
        </li>

        <li>
            <label>
                Khusus wanita, apakah Anda dalam keadaan hamil?
                Jika "Ya", berapa bulan?
            </label>

            <?= $form->field($model, 'keadaan_hamil')->radioList([
                1 => 'Ya',
                0 => 'Tidak',
            ])->label(false) ?>

            <?= $form->field($model, 'ket_hamil')->textarea([
                'rows' => 3
            ])->label(false) ?>

            <hr>
        </li>

    </ol>
</div>
			

            <div class="col-12 text-end mt-3">
                <?= Html::submitButton(
                    'Submit',
                    [
                        'class' => 'btn btn-primary'
                    ]
                ) ?>
            </div>
			

            <?php ActiveForm::end(); ?>
        </div>
    </div>

</div>

<?php

$script = <<< JS

window.updatePremium = function() {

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

        $('#premium-display').html('-');
        $('#rate-display').html('-');
        $('#uw-display').html('-');
        $('#bmi-display').html('-');
        $('#extra-display').html('-');
        return;
    }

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

    $('#premium-display').html('Calculating...');
    $('#rate-display').html('...');
    $('#uw-display').html('...');
    $('#extra-display').html('Calculating...');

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

            } else {
                $('#premium-display').html(
                    data.message
                );
                $('#rate-display').html('-');
                $('#uw-display').html('-');
                $('#extra-display').html('-');

            }

        },

        error: function(xhr) {
            console.error(xhr.responseText);
            $('#premium-display').html(
                'Error calculating premium'
            );
            $('#rate-display').html('-');
            $('#uw-display').html('-');
            $('#extra-display').html('-');
        }
    });
};
JS;
$this->registerJs($script, \yii\web\View::POS_END);
?>

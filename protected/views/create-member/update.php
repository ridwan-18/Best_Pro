
<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;
use app\widgets\Alert;
use app\models\Policy;
use app\models\Partner;
use yii\helpers\ArrayHelper;
use yii\helpers\Url;

$this->title = 'Update Data Member - ' . Yii::$app->name;


// =====================================
// AMBIL POLICY
// =====================================

$policies = Policy::find()
    ->select([
        Policy::tableName() . '.id',
        Policy::tableName() . '.policy_no'
    ])
    ->innerJoin(
        Partner::tableName(),
        Partner::tableName() . '.id = ' . Policy::tableName() . '.partner_id'
    )
    ->orderBy([
        Policy::tableName() . '.id' => SORT_ASC
    ])
    ->all();


// Gunakan policy_no sebagai value dropdown
$policyOptions = ArrayHelper::map(
    $policies,
    'policy_no',
    'policy_no'
);


// =====================================
// URL AJAX
// =====================================

$calculateUrl = Url::to(['create-member/calculate-premium']);

?>

<div class="member-update">

    <div class="card shadow-sm">

        <div class="card-body">

            <?= Alert::widget() ?>


            <?php $form = ActiveForm::begin([
                'id' => 'member-form',
                'options' => [
                    'class' => 'row g-3'
                ],
            ]); ?>


            <!-- ================================= -->
            <!-- POLICY -->
            <!-- ================================= -->

            <div class="col-12">

                <?= $form->field($model, 'policy_no')->dropDownList(
                    $policyOptions,
                    [
                        'prompt' => '- Select Policy -',
                        'class' => 'form-control slct2',
                        'id' => 'member-policy_no',
                        'onchange' => 'updatePremium()'
                    ]
                ) ?>

            </div>


            <!-- ================================= -->
            <!-- HEADER -->
            <!-- ================================= -->

            <div class="col-12">

                <div class="card-header mt-3 mb-3">

                    <h4 class="m-0">Update Data Member</h4>

                </div>

            </div>


            <!-- ================================= -->
            <!-- ROW 1
            <!-- ================================= -->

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
                        'id' => 'personal-birth_date',
                        'onchange' => 'updatePremium()'
                    ]
                ) ?>

            </div>


            <!-- ================================= -->
            <!-- ROW 2
            <!-- ================================= -->

            <div class="col-md-4">

                <?= $form->field($model, 'start_date')->input(
                    'date',
                    [
                        'id' => 'member-start_date',
                        'onchange' => 'updatePremium()'
                    ]
                ) ?>

            </div>


            <div class="col-md-4">

                <?= $form->field($model, 'end_date')->input(
                    'date',
                    [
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
                        'onchange' => 'updatePremium()',
                        'onkeyup' => 'updatePremium()'
                    ]
                ) ?>

            </div>


            <!-- ================================= -->
            <!-- ROW 3
            <!-- ================================= -->

            <div class="col-md-4">

                <?= $form->field($personal, 'id_card_no')->input('number') ?>

            </div>


            <div class="col-md-4">

                <?= $form->field($personal, 'phone')->input('number') ?>

            </div>


            <div class="col-md-4">

                <?= $form->field($personal, 'address')->textInput() ?>

            </div>


            <!-- ================================= -->
            <!-- ROW 4 : BMI
            <!-- ================================= -->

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


            <!-- ================================= -->
            <!-- PREMIUM CALCULATION HEADER
            <!-- ================================= -->

            <div class="col-12">

                <div class="card-header mt-3 mb-3">

                    <h5 class="m-0">Premium Calculation</h5>

                </div>

            </div>


            <!-- ================================= -->
            <!-- GROSS PREMIUM
            <!-- ================================= -->

            <div class="col-md-4 mt-3">

                <label class="form-label">Gross Premium</label>

                <div id="premium-display"
                     class="p-2 border rounded bg-light">

                    -

                </div>

            </div>


            <!-- ================================= -->
            <!-- RATE PREMIUM
            <!-- ================================= -->

            <div class="col-md-4 mt-3">

                <label class="form-label">Rate Premium</label>

                <div id="rate-display"
                     class="p-2 border rounded bg-light">

                    -

                </div>

            </div>


            <!-- ================================= -->
            <!-- UW LIMIT
            <!-- ================================= -->

            <div class="col-md-4 mt-3">

                <label class="form-label">UW Limit</label>

                <div id="uw-display"
                     class="p-2 border rounded bg-light">

                    -

                </div>

            </div>


            <!-- ================================= -->
            <!-- EXTRA PREMIUM
            <!-- ================================= -->

            <div class="col-md-4 mt-3">

                <label class="form-label">Extra Premi</label>

                <div id="extra-display"
                     class="p-2 border rounded bg-light">

                    -

                </div>

            </div>


            <!-- ================================= -->
            <!-- SUBMIT
            <!-- ================================= -->

            <div class="col-12 text-end mt-3">

                <?= Html::submitButton(
                    'Update',
                    [
                        'class' => 'btn btn-success'
                    ]
                ) ?>

            </div>


            <?php ActiveForm::end(); ?>

        </div>

    </div>

</div>


<?php

$js = <<<JS

// =====================================
// UPDATE PREMIUM
// =====================================

window.updatePremium = function() {

    var tinggi = parseFloat($('#member-tinggi_badan').val());

    var berat = parseFloat($('#member-berat_badan').val());

    var sumInsured = parseFloat($('#member-sum_insured').val());

    var birthDate = $('#personal-birth_date').val();

    var startDate = $('#member-start_date').val();

    var endDate = $('#member-end_date').val();

    var policyNo = $('#member-policy_no').val();


    // =====================================
    // HITUNG BMI
    // =====================================

    var bmi = 0;

    var kategori = '';

    if (
        !isNaN(tinggi) &&
        !isNaN(berat) &&
        tinggi > 0 &&
        berat > 0
    ) {

        bmi = berat / Math.pow(tinggi / 100, 2);

        if (bmi < 18.5) {

            kategori = 'Berat badan kurang';

        } else if (bmi <= 24.9) {

            kategori = 'Ideal';

        } else if (bmi <= 29.9) {

            kategori = 'Overweight';

        } else if (bmi <= 34.9) {

            kategori = 'Obesitas kelas 1';

        } else if (bmi <= 39.9) {

            kategori = 'Obesitas kelas 2';

        } else {

            kategori = 'Obesitas kelas 3';

        }

        $('#bmi-display').html(
            bmi.toFixed(2) + ' (' + kategori + ')'
        );

    } else {

        $('#bmi-display').html('-');

    }


    // =====================================
    // VALIDASI DATA
    // =====================================

    if (
        !policyNo ||
        !birthDate ||
        !startDate ||
        !endDate ||
        !sumInsured ||
        !tinggi ||
        !berat ||
        tinggi <= 0 ||
        berat <= 0 ||
        sumInsured <= 0
    ) {

        $('#premium-display').html('-');

        $('#rate-display').html('-');

        $('#uw-display').html('-');

        $('#extra-display').html('-');

        return;
    }


    // =====================================
    // RESET DISPLAY
    // =====================================

    $('#premium-display').html('Calculating...');

    $('#rate-display').html('Calculating...');

    $('#uw-display').html('Calculating...');

    $('#extra-display').html('Calculating...');


    // =====================================
    // AJAX CALCULATE PREMIUM
    // =====================================

    $.ajax({

        url: '$calculateUrl',

        type: 'POST',

        dataType: 'json',

        data: {

            policy_no: policyNo,

            birth_date: birthDate,

            start_date: startDate,

            end_date: endDate,

            sum_insured: sumInsured,

            tinggi_badan: tinggi,

            berat_badan: berat

        },

        success: function(data) {

            if (data.success) {

                // Gross Premium
                $('#premium-display').html(
                    data.premium_formatted || '-'
                );


                // Rate Premium
                $('#rate-display').html(
                    data.rate !== null && data.rate !== undefined
                        ? data.rate
                        : '-'
                );


                // UW Limit
                $('#uw-display').html(
                    data.uw_limit || '-'
                );


                // Extra Premi
                $('#extra-display').html(
                    (data.extra_premium_formatted || 'Rp 0') +
                    ' (' + (data.extra_percentage || 0) + '%)'
                );

            } else {

                $('#premium-display').html(
                    data.message || '-'
                );

                $('#rate-display').html('-');

                $('#uw-display').html('-');

                $('#extra-display').html('-');

            }

        },

        error: function(xhr) {

            console.log('AJAX ERROR:', xhr.responseText);

            $('#premium-display').html('Error calculating premium');

            $('#rate-display').html('-');

            $('#uw-display').html('-');

            $('#extra-display').html('-');

        }

    });

};


// =====================================
// JALANKAN SAAT HALAMAN DIBUKA
// =====================================

$(document).ready(function() {

    updatePremium();

});


// =====================================
// SELECT2 SUPPORT
// =====================================

$(document).on('select2:select', '#member-policy_no', function() {

    updatePremium();

});

JS;

$this->registerJs($js, \yii\web\View::POS_END);

?>

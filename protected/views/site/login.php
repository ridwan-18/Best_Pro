
<?php

use yii\bootstrap4\ActiveForm;
use yii\bootstrap4\Html;
use yii\helpers\Url;
use app\widgets\Alert;

$this->title = 'Login - ' . Yii::$app->name;

?>

<style>

/* ==========================================
   GLOBAL
========================================== */

html,
body {
    width: 100%;
    min-height: 100%;
    margin: 0;
    padding: 0;
}

body.account-pages {
    min-height: 100vh;
    background: linear-gradient(
        135deg,
        #071b33,
        #123d38,
        #071b33
    );
}

/* ==========================================
   LOGIN BACKGROUND - CENTER
========================================== */

.site-login {
    width: 100%;
    min-height: 100vh;

    display: flex;
    align-items: center;
    justify-content: center;

    padding: 30px 15px;
    box-sizing: border-box;

    background: linear-gradient(
        135deg,
        #071b33,
        #123d38,
        #071b33
    );
}

/* ==========================================
   LOGIN CARD
========================================== */

.site-login .card {
    width: 100%;
    max-width: 450px;

    margin: auto;

    border: none;
    border-radius: 12px;
    overflow: hidden;

    background: #fff;

    box-shadow: 0 10px 40px rgba(0,0,0,.3);
}

.site-login .card-block {
    padding: 0;
}

.site-login .card-box {
    background: #fff;
}

/* ==========================================
   CHRISTMAS BANNER
========================================== */

.christmas-animation {
    position: relative;
    overflow: hidden;

    background: linear-gradient(
        135deg,
        #071b33,
        #123d38,
        #071b33
    );

    padding: 30px 15px;
    text-align: center;
    color: #fff;

    min-height: 210px;

    display: flex;
    align-items: center;
    justify-content: center;
}

/* ==========================================
   CHRISTMAS MESSAGE
========================================== */

.christmas-message {
    position: relative;
    z-index: 5;

    animation: christmasFade 2s ease-in-out infinite alternate;
}

.christmas-icon {
    font-size: 45px;

    animation: treeBounce 2s ease-in-out infinite;
}

.christmas-message h2 {
    color: #ffd700;

    font-size: 28px;
    font-weight: bold;

    margin: 8px 0;

    text-shadow: 0 0 12px rgba(255,215,0,.6);
}

.christmas-message h3 {
    color: #fff;

    font-size: 19px;

    margin: 8px 0;
}

.christmas-message p {
    color: #d8e8e8;

    font-size: 12px;
    letter-spacing: 1px;

    margin-bottom: 0;
}

/* ==========================================
   SNOW ANIMATION
========================================== */

.snow {
    position: absolute;

    top: -100px;
    left: 0;

    width: 100%;
    height: calc(100% + 200px);

    pointer-events: none;
    z-index: 1;

    background-image:
        radial-gradient(3px 3px at 20px 30px, #fff 98%, transparent),
        radial-gradient(2px 2px at 100px 80px, #fff 98%, transparent),
        radial-gradient(3px 3px at 180px 150px, #fff 98%, transparent),
        radial-gradient(2px 2px at 250px 50px, #fff 98%, transparent),
        radial-gradient(3px 3px at 280px 120px, #fff 98%, transparent);

    background-size: 300px 200px;

    animation: snowfall 8s linear infinite;
}

.snow-2 {
    animation-duration: 12s;
    opacity: .6;
}

.snow-3 {
    animation-duration: 16s;
    opacity: .3;
}

/* ==========================================
   CHRISTMAS LIGHTS
========================================== */

.christmas-lights {
    position: absolute;

    top: 0;
    left: 0;

    width: 100%;

    display: flex;
    justify-content: space-around;

    z-index: 4;
}

.christmas-lights span {
    width: 10px;
    height: 15px;

    border-radius: 50%;

    background: #ff3333;

    box-shadow: 0 0 12px #ff3333;

    animation: lightBlink 1s infinite alternate;
}

.christmas-lights span:nth-child(2n) {
    background: #00ff88;

    box-shadow: 0 0 12px #00ff88;

    animation-delay: .5s;
}

.christmas-lights span:nth-child(3n) {
    background: #ffd700;

    box-shadow: 0 0 12px #ffd700;

    animation-delay: .8s;
}

/* ==========================================
   LOGIN FORM
========================================== */

.site-login .card-box {
    padding: 40px !important;
}

.site-login .form-group {
    margin-bottom: 20px;
}

.site-login .form-control {
    height: 45px;
    border-radius: 6px;
}

.site-login .btn-primary {
    height: 45px;

    border-radius: 6px;

    font-weight: bold;
    letter-spacing: .5px;
}

/* LOGO */

.site-login .card-box img {
    max-width: 100%;
    object-fit: contain;
}

/* ==========================================
   ANIMATIONS
========================================== */

@keyframes snowfall {

    from {
        background-position: 0 -200px;
    }

    to {
        background-position: 0 500px;
    }

}

@keyframes lightBlink {

    from {
        opacity: .4;
        transform: scale(.8);
    }

    to {
        opacity: 1;
        transform: scale(1.2);
    }

}

@keyframes treeBounce {

    0%, 100% {
        transform: translateY(0);
    }

    50% {
        transform: translateY(-8px);
    }

}

@keyframes christmasFade {

    from {
        opacity: .85;
    }

    to {
        opacity: 1;
    }

}

/* ==========================================
   MOBILE RESPONSIVE
========================================== */

@media (max-width: 576px) {

    .site-login {
        min-height: 100vh;
        padding: 20px 15px;
    }

    .site-login .card {
        max-width: 100%;
    }

    .christmas-animation {
        min-height: 190px;
        padding: 25px 10px;
    }

    .christmas-icon {
        font-size: 40px;
    }

    .christmas-message h2 {
        font-size: 24px;
    }

    .christmas-message h3 {
        font-size: 17px;
    }

    .site-login .card-box {
        padding: 25px !important;
    }

}

/* ==========================================
   SMALL SCREEN
========================================== */

@media (max-height: 650px) {

    .site-login {
        padding-top: 15px;
        padding-bottom: 15px;
    }

    .christmas-animation {
        min-height: 160px;
        padding: 15px;
    }

    .christmas-icon {
        font-size: 35px;
    }

    .site-login .card-box {
        padding: 25px !important;
    }

}

</style>


<!-- ==========================================
     LOGIN PAGE
========================================== -->

<div class="site-login">

    <div class="card">

        <!-- CHRISTMAS ANIMATION -->

        <div class="christmas-animation">

            <!-- SNOW -->

            <div class="snow snow-1"></div>

            <div class="snow snow-2"></div>

            <div class="snow snow-3"></div>


            <!-- CHRISTMAS LIGHTS -->

            <div class="christmas-lights">

                <span></span>
                <span></span>
                <span></span>
                <span></span>
                <span></span>
                <span></span>
                <span></span>

            </div>


            <!-- CHRISTMAS MESSAGE -->

            <div class="christmas-message">

                <div class="christmas-icon">
                    🎄
                </div>

                <h2>
                    Merry Christmas
                </h2>

                <h3>
                    &amp; Happy New Year 2027
                </h3>

                <p>
                    Wishing You Joy, Peace &amp; Prosperity
                </p>

            </div>

        </div>


        <!-- LOGIN CONTENT -->

        <div class="card-block">

            <div class="account-box">

                <div class="card-box">

                    <!-- LOGO -->

                    <h2 class="text-uppercase text-center pb-5">

                        <a href="#" class="text-success">

                            <span>

                                <img
                                    src="<?= Url::base() . '/theme/assets/images/logo.png'; ?>"
                                    alt="Reliance Life"
                                    height="64"
                                >

                            </span>

                        </a>

                    </h2>


                    <!-- ALERT -->

                    <?= Alert::widget() ?>


                    <!-- LOGIN FORM -->

                    <?php $form = ActiveForm::begin([
                        'id' => 'login-form'
                    ]); ?>


                    <!-- USERNAME -->

                    <?= $form->field($model, 'username')->textInput([
                        'autofocus' => true,
                        'placeholder' => 'Enter your username'
                    ]) ?>


                    <!-- PASSWORD -->

                    <?= $form->field($model, 'password')->passwordInput([
                        'placeholder' => 'Enter your password'
                    ]) ?>


                    <!-- LOGIN BUTTON -->

                    <div class="form-group row text-center m-t-10">

                        <div class="col-12">

                            <?= Html::submitButton('Login', [
                                'class' => 'btn btn-block btn-primary waves-effect waves-light',
                                'name' => 'login-button',
                            ]) ?>

                        </div>

                    </div>


                    <?php ActiveForm::end(); ?>


                </div>

            </div>

        </div>

    </div>

</div>

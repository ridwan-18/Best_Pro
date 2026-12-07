
<?php

use yii\bootstrap4\ActiveForm;
use yii\bootstrap4\Html;
use yii\helpers\Url;
use app\widgets\Alert;

$this->title = 'Login - ' . Yii::$app->name;

?>

<style>

/* =========================================
   LOGIN PAGE BACKGROUND
========================================= */

html,
body {
    min-height: 100%;
}

body {
    margin: 0;
    background: linear-gradient(
        135deg,
        #061526,
        #102d38,
        #071525
    );
}

.site-login {
    min-height: 100vh;
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 30px 15px;
    background:
        radial-gradient(
            circle at top,
            rgba(218, 165, 32, .12),
            transparent 50%
        ),
        linear-gradient(
            135deg,
            #061526,
            #102d38,
            #071525
        );
}

/* =========================================
   LOGIN CARD
========================================= */

.site-login .card {
    width: 100%;
    max-width: 450px;
    border: none;
    border-radius: 14px;
    overflow: hidden;
    background: #fff;
    box-shadow:
        0 15px 45px rgba(0, 0, 0, .35),
        0 0 20px rgba(255, 215, 0, .12);
}

.site-login .card-block {
    padding: 0;
}

.site-login .account-box {
    width: 100%;
}

.site-login .card-box {
    background: #fff;
}

/* =========================================
   CHRISTMAS BANNER
========================================= */

.christmas-animation {
    position: relative;
    overflow: hidden;
    min-height: 270px;
    padding: 35px 15px;
    text-align: center;
    color: #fff;

    background:
        radial-gradient(
            circle at 50% 40%,
            #244d52 0%,
            transparent 55%
        ),
        linear-gradient(
            135deg,
            #061526,
            #102d38,
            #071525
        );
}

/* GOLD LIGHT EFFECT */

.christmas-animation::before {
    content: "";
    position: absolute;
    width: 300px;
    height: 300px;

    background: radial-gradient(
        circle,
        rgba(255, 215, 0, .18),
        transparent 70%
    );

    top: -100px;
    left: calc(50% - 150px);

    animation: goldGlow 4s infinite alternate;
}

/* =========================================
   CHRISTMAS CONTENT
========================================= */

.holiday-content {
    position: relative;
    z-index: 5;
    animation: fadeIn 2s ease;
}

.gold-star {
    color: #ffe08a;
    font-size: 24px;
    animation: starRotate 5s linear infinite;
}

.christmas-tree {
    font-size: 55px;

    filter: drop-shadow(
        0 0 15px rgba(255, 215, 0, .5)
    );

    animation: treeFloat 3s ease-in-out infinite;
}

.holiday-content h2 {
    color: #f8d477;
    font-size: 30px;
    font-weight: 700;
    margin: 8px 0;

    text-shadow:
        0 0 10px rgba(255, 215, 0, .5),
        0 0 20px rgba(255, 215, 0, .2);

    letter-spacing: 1px;
}

.holiday-content h3 {
    color: #fff;
    font-size: 19px;
    font-weight: 400;
    margin: 8px 0;
}

.holiday-content h3 span {
    color: #ffd76a;
    font-weight: bold;
}

.gold-line {
    width: 100px;
    height: 2px;
    margin: 14px auto;

    background: linear-gradient(
        to right,
        transparent,
        #ffd700,
        transparent
    );
}

.holiday-content p {
    font-size: 12px;
    line-height: 1.7;
    letter-spacing: 1px;
    color: #e5e5e5;
}

.gift-icon {
    font-size: 23px;
    animation: giftBounce 2s infinite;
}

/* =========================================
   GOLD SNOW ANIMATION
========================================= */

.gold-snow {
    position: absolute;
    inset: -100px 0 0;
    pointer-events: none;

    background-image:
        radial-gradient(
            3px 3px at 30px 40px,
            #fff 98%,
            transparent
        ),
        radial-gradient(
            2px 2px at 120px 100px,
            #ffd700 98%,
            transparent
        ),
        radial-gradient(
            3px 3px at 200px 160px,
            #fff 98%,
            transparent
        ),
        radial-gradient(
            2px 2px at 280px 70px,
            #ffd700 98%,
            transparent
        );

    background-size: 320px 220px;

    animation: snowFall 9s linear infinite;
}

.snow-two {
    opacity: .5;
    transform: scale(1.5);
    animation-duration: 13s;
}

.snow-three {
    opacity: .3;
    transform: scale(2);
    animation-duration: 17s;
}

/* =========================================
   CHRISTMAS LIGHTS
========================================= */

.gold-lights {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;

    display: flex;
    justify-content: space-around;

    z-index: 4;
}

.gold-lights span {
    width: 9px;
    height: 14px;

    border-radius: 50%;

    background: #ffd700;

    box-shadow:
        0 0 10px #ffd700,
        0 0 20px #ffd700;

    animation: lightGlow 1.2s infinite alternate;
}

.gold-lights span:nth-child(even) {
    animation-delay: .6s;

    background: #fff;

    box-shadow:
        0 0 10px #fff,
        0 0 20px #fff;
}

/* =========================================
   FIREWORKS ANIMATION
========================================= */

.firework {
    position: absolute;

    width: 5px;
    height: 5px;

    border-radius: 50%;

    background: #ffd700;

    box-shadow:
        0 -35px #ffd700,
        0 35px #ffd700,
        35px 0 #ffd700,
        -35px 0 #ffd700,
        25px 25px #fff,
        -25px -25px #fff,
        25px -25px #ffd700,
        -25px 25px #ffd700;

    animation: fireworks 2.5s ease-out infinite;
}

.firework-one {
    top: 55px;
    left: 15%;
}

.firework-two {
    top: 85px;
    right: 15%;
    animation-delay: 1s;
    transform: scale(.7);
}

.firework-three {
    top: 150px;
    left: 80%;
    animation-delay: 1.5s;
    transform: scale(.5);
}

/* =========================================
   ANIMATION KEYFRAMES
========================================= */

@keyframes snowFall {

    from {
        background-position: 0 0;
    }

    to {
        background-position: 0 600px;
    }

}

@keyframes lightGlow {

    from {
        opacity: .4;
        transform: scale(.8);
    }

    to {
        opacity: 1;
        transform: scale(1.3);
    }

}

@keyframes treeFloat {

    0%, 100% {
        transform: translateY(0);
    }

    50% {
        transform: translateY(-8px);
    }

}

@keyframes goldGlow {

    from {
        opacity: .4;
    }

    to {
        opacity: 1;
    }

}

@keyframes starRotate {

    from {
        transform: rotate(0deg);
    }

    to {
        transform: rotate(360deg);
    }

}

@keyframes giftBounce {

    0%, 100% {
        transform: translateY(0);
    }

    50% {
        transform: translateY(-5px);
    }

}

@keyframes fireworks {

    0% {
        opacity: 0;
        transform: scale(.2);
    }

    50% {
        opacity: 1;
        transform: scale(1);
    }

    100% {
        opacity: 0;
        transform: scale(.2);
    }

}

@keyframes fadeIn {

    from {
        opacity: 0;
        transform: translateY(15px);
    }

    to {
        opacity: 1;
        transform: translateY(0);
    }

}

/* =========================================
   LOGIN FORM STYLING
========================================= */

#login-form .form-control {
    border-radius: 6px;
    min-height: 42px;
}

#login-form .form-control:focus {
    border-color: #c9a43b;

    box-shadow:
        0 0 0 .2rem rgba(201, 164, 59, .15);
}

#login-form .btn-primary {
    background: linear-gradient(
        135deg,
        #173e4a,
        #0b2534
    );

    border: none;
    border-radius: 6px;

    min-height: 43px;

    font-weight: 600;

    transition: all .3s ease;
}

#login-form .btn-primary:hover {
    background: linear-gradient(
        135deg,
        #c49a36,
        #96701d
    );

    box-shadow:
        0 5px 15px rgba(196, 154, 54, .3);

    transform: translateY(-2px);
}

/* =========================================
   RESPONSIVE MOBILE
========================================= */

@media (max-width: 576px) {

    .site-login {
        padding: 15px;
    }

    .site-login .card {
        max-width: 100%;
    }

    .christmas-animation {
        min-height: 245px;
        padding: 30px 10px;
    }

    .holiday-content h2 {
        font-size: 25px;
    }

    .holiday-content h3 {
        font-size: 17px;
    }

    .christmas-tree {
        font-size: 48px;
    }

    .firework-one {
        left: 8%;
    }

    .firework-two {
        right: 8%;
    }

    .site-login .card-box {
        padding: 25px !important;
    }

}

/* =========================================
   REDUCE MOTION
========================================= */

@media (prefers-reduced-motion: reduce) {

    .christmas-animation *,
    .christmas-animation::before {
        animation: none !important;
    }

}

</style>


<!-- =========================================
     LOGIN PAGE
========================================= -->

<div class="site-login">

    <div class="card">

        <!-- CHRISTMAS ANIMATION BANNER -->

        <div class="christmas-animation">

            <!-- SNOW -->

            <div class="gold-snow snow-one"></div>
            <div class="gold-snow snow-two"></div>
            <div class="gold-snow snow-three"></div>


            <!-- CHRISTMAS LIGHTS -->

            <div class="gold-lights">

                <span></span>
                <span></span>
                <span></span>
                <span></span>
                <span></span>
                <span></span>
                <span></span>
                <span></span>

            </div>


            <!-- FIREWORKS -->

            <div class="firework firework-one"></div>
            <div class="firework firework-two"></div>
            <div class="firework firework-three"></div>


            <!-- HOLIDAY MESSAGE -->

            <div class="holiday-content">

                <div class="gold-star">✦</div>

                <div class="christmas-tree">
                    🎄
                </div>

                <h2>
                    Merry Christmas
                </h2>

                <h3>
                    Happy New Year <span>2027</span>
                </h3>

                <div class="gold-line"></div>

                <p>
                    May Your Days Be Filled With Joy,<br>
                    Peace &amp; Prosperity
                </p>

                <div class="gift-icon">
                    🎁 ✨ 🎁
                </div>

            </div>

        </div>


        <!-- LOGIN FORM CONTAINER -->

        <div class="card-block">

            <div class="account-box">

                <div class="card-box p-5">

                    <!-- LOGO -->

                    <h2 class="text-uppercase text-center pb-5">

                        <a href="#" class="text-success">

                            <span>

                                <img
                                    src="<?= Url::base() . '/theme/assets/images/logo.png'; ?>"
                                    alt="BestPro Logo"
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

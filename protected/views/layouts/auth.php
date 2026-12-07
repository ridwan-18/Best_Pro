
<?php

use app\assets\AppAsset;
use yii\helpers\Html;
use yii\helpers\Url;

AppAsset::register($this);

?>

<?php $this->beginPage() ?>

<!DOCTYPE html>
<html lang="<?= Yii::$app->language ?>">

<head>

    <meta charset="<?= Yii::$app->charset ?>">

    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

    <?php $this->registerCsrfMetaTags() ?>

    <title><?= Html::encode($this->title) ?></title>

    <link rel="shortcut icon" href="<?= Url::base() . '/theme/assets/images/favicon.png'; ?>">

    <!-- CHRISTMAS BACKGROUND CSS -->

    <style>

/* ==========================================
   GLOBAL BACKGROUND
========================================== */

html,
body {
    min-height: 100%;
    margin: 0;
}

body.account-pages {
    background: #061526 !important;
    overflow-x: hidden;
}

/* ==========================================
   CHRISTMAS ANIMATED BACKGROUND
========================================== */

.accountbg.christmas-background {
    position: fixed;
    inset: 0;
    width: 100%;
    height: 100%;
    z-index: 0;
    overflow: hidden;

    background:
        radial-gradient(
            ellipse at 50% 35%,
            rgba(37, 91, 87, .65),
            transparent 60%
        ),
        linear-gradient(
            135deg,
            #061526 0%,
            #102d38 50%,
            #071525 100%
        );
}

/* ==========================================
   GOLDEN GLOW
========================================== */

.background-glow {
    position: absolute;

    width: 600px;
    height: 600px;

    top: -250px;
    left: calc(50% - 300px);

    background: radial-gradient(
        circle,
        rgba(255, 215, 0, .18),
        transparent 70%
    );

    animation: backgroundGlow 5s ease-in-out infinite alternate;
}

/* ==========================================
   FALLING SNOW
========================================== */

.background-snow {
    position: absolute;
    inset: -100% 0 0;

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
            #fff 98%,
            transparent
        ),
        radial-gradient(
            3px 3px at 350px 190px,
            #ffd700 98%,
            transparent
        );

    background-size: 400px 250px;

    animation: backgroundSnow 12s linear infinite;
}

.snow-layer-2 {
    opacity: .5;
    transform: scale(1.5);
    animation-duration: 18s;
}

.snow-layer-3 {
    opacity: .3;
    transform: scale(2);
    animation-duration: 25s;
}

/* ==========================================
   CHRISTMAS LIGHTS
========================================== */

.background-lights {
    position: absolute;

    top: 0;
    left: 0;

    width: 100%;

    display: flex;
    justify-content: space-around;

    padding: 0 20px;

    z-index: 2;
    box-sizing: border-box;
}

.background-lights span {
    width: 10px;
    height: 15px;

    border-radius: 50%;

    background: #ffd700;

    box-shadow:
        0 0 10px #ffd700,
        0 0 25px #ffd700;

    animation: backgroundLight 1.2s infinite alternate;
}

.background-lights span:nth-child(even) {

    background: #fff;

    box-shadow:
        0 0 10px #fff,
        0 0 25px #fff;

    animation-delay: .6s;
}

.background-lights span:nth-child(3n) {

    background: #00ff88;

    box-shadow:
        0 0 10px #00ff88,
        0 0 25px #00ff88;

    animation-delay: .9s;
}

/* ==========================================
   FIREWORKS
========================================== */

.background-firework {
    position: absolute;

    width: 5px;
    height: 5px;

    border-radius: 50%;

    background: #ffd700;

    box-shadow:
        0 -45px #ffd700,
        0 45px #ffd700,
        45px 0 #ffd700,
        -45px 0 #ffd700,
        32px 32px #fff,
        -32px -32px #fff,
        32px -32px #ffd700,
        -32px 32px #ffd700;

    animation: backgroundFirework 3s ease-out infinite;
}

.firework-left {
    top: 25%;
    left: 15%;
}

.firework-right {
    top: 35%;
    right: 15%;
    animation-delay: 1s;
}

.firework-center {
    top: 65%;
    left: 75%;
    animation-delay: 2s;
}

/* ==========================================
   DECORATIVE STARS
========================================== */

.background-stars {
    position: absolute;
    inset: 0;

    color: #ffd700;
    font-size: 25px;

    pointer-events: none;
}

.background-stars span {
    position: absolute;

    animation: starTwinkle 3s infinite alternate;
}

.background-stars span:nth-child(1) {
    top: 20%;
    left: 25%;
}

.background-stars span:nth-child(2) {
    top: 35%;
    right: 25%;
    animation-delay: 1s;
}

.background-stars span:nth-child(3) {
    top: 75%;
    left: 15%;
    animation-delay: 1.5s;
}

.background-stars span:nth-child(4) {
    top: 80%;
    right: 20%;
    animation-delay: 2s;
}

/* ==========================================
   LOGIN CONTENT
========================================== */

.wrapper-page.account-page-full {
    position: relative;
    z-index: 5;
}

/* ==========================================
   COPYRIGHT
========================================== */

.account-copyright {
    color: #fff !important;

    text-shadow:
        0 1px 5px rgba(0, 0, 0, .5);
}

/* ==========================================
   ANIMATION KEYFRAMES
========================================== */

@keyframes backgroundSnow {

    from {
        background-position: 0 0;
    }

    to {
        background-position: 0 1000px;
    }

}

@keyframes backgroundLight {

    from {
        opacity: .3;
        transform: scale(.8);
    }

    to {
        opacity: 1;
        transform: scale(1.3);
    }

}

@keyframes backgroundGlow {

    from {
        opacity: .4;
        transform: scale(.9);
    }

    to {
        opacity: 1;
        transform: scale(1.2);
    }

}

@keyframes backgroundFirework {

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

@keyframes starTwinkle {

    from {
        opacity: .2;
        transform: scale(.7) rotate(0deg);
    }

    to {
        opacity: 1;
        transform: scale(1.3) rotate(45deg);
    }

}

/* ==========================================
   RESPONSIVE MOBILE
========================================== */

@media (max-width: 576px) {

    .background-glow {
        width: 350px;
        height: 350px;

        left: calc(50% - 175px);
    }

    .background-firework {
        transform: scale(.6);
    }

}

/* ==========================================
   ACCESSIBILITY
========================================== */

@media (prefers-reduced-motion: reduce) {

    .christmas-background *,
    .christmas-background::before {
        animation: none !important;
    }

}

    </style>

    <?php $this->head() ?>

</head>


<body class="account-pages">

    <?php $this->beginBody() ?>


    <!-- ======================================
         CHRISTMAS ANIMATED BACKGROUND
    ======================================= -->

    <div class="accountbg christmas-background">

        <!-- GOLDEN GLOW -->

        <div class="background-glow"></div>


        <!-- FALLING SNOW -->

        <div class="background-snow snow-layer-1"></div>

        <div class="background-snow snow-layer-2"></div>

        <div class="background-snow snow-layer-3"></div>


        <!-- CHRISTMAS LIGHTS -->

        <div class="background-lights">

            <span></span>
            <span></span>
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

        <div class="background-firework firework-left"></div>

        <div class="background-firework firework-right"></div>

        <div class="background-firework firework-center"></div>


        <!-- STARS -->

        <div class="background-stars">

            ✦

            <span>✧</span>

            <span>✦</span>

            <span>✧</span>

            <span>✦</span>

        </div>

    </div>


    <!-- ======================================
         LOGIN CONTENT
    ======================================= -->

    <div class="wrapper-page account-page-full">

        <?= $content ?>


        <!-- COPYRIGHT -->

        <div class="m-t-40 text-center">

            <p class="account-copyright">
                2022 © Reliance Life.
            </p>

        </div>

    </div>


    <?php $this->endBody() ?>

</body>

</html>

<?php $this->endPage() ?>

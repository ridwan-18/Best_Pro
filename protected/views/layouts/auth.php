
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
   CHRISTMAS BACKGROUND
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
    top: -100%;
    left: 0;
    width: 100%;
    height: 200%;

    pointer-events: none;
    z-index: 1;

    background-image:
        radial-gradient(3px 3px at 10% 10%, #fff 99%, transparent),
        radial-gradient(4px 4px at 20% 40%, #fff 99%, transparent),
        radial-gradient(2px 2px at 30% 70%, #fff 99%, transparent),
        radial-gradient(3px 3px at 40% 20%, #fff 99%, transparent),
        radial-gradient(4px 4px at 50% 60%, #fff 99%, transparent),
        radial-gradient(2px 2px at 60% 30%, #ffd700 99%, transparent),
        radial-gradient(3px 3px at 70% 80%, #fff 99%, transparent),
        radial-gradient(4px 4px at 80% 15%, #fff 99%, transparent),
        radial-gradient(2px 2px at 90% 50%, #ffd700 99%, transparent);

    background-size: 350px 350px;

    animation: snowFall 10s linear infinite;
}

.snow-layer-2 {
    opacity: .7;
    background-size: 250px 250px;
    animation-duration: 7s;
    animation-delay: -3s;
}

.snow-layer-3 {
    opacity: .4;
    background-size: 180px 180px;
    animation-duration: 14s;
    animation-delay: -6s;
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

    z-index: 3;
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
   GOLDEN FIREWORKS
========================================== */

.background-firework {
    position: absolute;

    width: 6px;
    height: 6px;

    border-radius: 50%;

    background: #fff5bd;

    z-index: 3;
    pointer-events: none;

    box-shadow:
        0 -55px 2px #ffd700,
        0 55px 2px #ffd700,
        55px 0 2px #ffd700,
        -55px 0 2px #ffd700,
        39px 39px 2px #fff,
        -39px -39px 2px #fff,
        39px -39px 2px #ffd700,
        -39px 39px 2px #ffd700,
        0 -35px 5px #fff,
        0 35px 5px #fff,
        35px 0 5px #fff,
        -35px 0 5px #fff;

    animation: fireworkExplosion 2.5s ease-out infinite;
}

.firework-left {
    top: 25%;
    left: 15%;
}

.firework-right {
    top: 35%;
    right: 15%;
    animation-delay: .8s;
}

.firework-center {
    top: 65%;
    left: 75%;
    animation-delay: 1.6s;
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
    z-index: 2;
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

/* COPYRIGHT */

.account-copyright {
    color: #fff !important;

    text-shadow:
        0 1px 5px rgba(0, 0, 0, .5);
}

/* ==========================================
   ANIMATIONS
========================================== */

@keyframes snowFall {

    from {
        transform: translateY(0);
    }

    to {
        transform: translateY(50%);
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

@keyframes fireworkExplosion {

    0% {
        opacity: 0;
        transform: scale(.05) rotate(0deg);
    }

    20% {
        opacity: 1;
    }

    60% {
        opacity: 1;
        transform: scale(1) rotate(45deg);
    }

    100% {
        opacity: 0;
        transform: scale(.15) rotate(90deg);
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

    .firework-left {
        left: 8%;
    }

    .firework-right {
        right: 8%;
    }

}

/* ==========================================
   REDUCE MOTION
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

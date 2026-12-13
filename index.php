<?php

require_once __DIR__ . '/config/database.php';

/*
|--------------------------------------------------------------------------
| FETCH SITE SETTINGS
|--------------------------------------------------------------------------
*/

$settings = [];

try {

    $settingsStmt = $pdo->query("
        SELECT
            id,
            site_name,
            logo,
            email,
            phone,
            address
        FROM settings
        ORDER BY id ASC
        LIMIT 1
    ");

    $settings = $settingsStmt->fetch(PDO::FETCH_ASSOC) ?: [];

} catch (PDOException $e) {

    $settings = [];

}


/*
|--------------------------------------------------------------------------
| DEFAULT SETTINGS
|--------------------------------------------------------------------------
*/

$siteName = !empty($settings['site_name'])
    ? $settings['site_name']
    : 'Premier Science Foundation Programme';

$logo = !empty($settings['logo'])
    ? $settings['logo']
    : 'assets/images/uploads/psfp_logo.png';

$email = !empty($settings['email'])
    ? $settings['email']
    : 'mujaheedmustapha7@gmail.com';

$phone = !empty($settings['phone'])
    ? $settings['phone']
    : '08146685906';

$address = !empty($settings['address'])
    ? $settings['address']
    : 'Gangara, Giwa LGA, Kaduna State, Nigeria';


$logo = str_replace('\\', '/', $logo);

$phoneLink = preg_replace('/[^0-9+]/', '', $phone);


/*
|--------------------------------------------------------------------------
| WHATSAPP
|--------------------------------------------------------------------------
*/

$whatsappNumber = '2349014415927';

$whatsappDisplay = '0901 441 5927';


/*
|--------------------------------------------------------------------------
| FETCH ANNOUNCEMENTS
|--------------------------------------------------------------------------
*/

$announcements = [];

try {

    $announcementStmt = $pdo->prepare("
        SELECT
            id,
            title,
            message,
            created_at
        FROM announcements
        ORDER BY created_at DESC
        LIMIT 3
    ");

    $announcementStmt->execute();

    $announcements = $announcementStmt->fetchAll(PDO::FETCH_ASSOC);

} catch (PDOException $e) {

    $announcements = [];

}

?>

<!DOCTYPE html>

<html lang="en">

<head>

<meta charset="UTF-8">

<meta
    name="viewport"
    content="width=device-width, initial-scale=1.0">

<meta
    name="description"
    content="<?= htmlspecialchars(
        $siteName . ' - Building Future Scientists',
        ENT_QUOTES,
        'UTF-8'
    ) ?>">

<meta
    name="theme-color"
    content="#087443">

<title>

    <?= htmlspecialchars(
        $siteName,
        ENT_QUOTES,
        'UTF-8'
    ) ?>

</title>


<style>

/* =========================================================
   ROOT
========================================================= */

:root {

    --green: #087443;

    --dark-green: #075b37;

    --deep-green: #043c25;

    --light-green: #eef8f2;

    --soft-green: #f5faf7;

    --text: #15271f;

    --muted: #68756f;

    --border: #e2ebe5;

    --white: #ffffff;

    --shadow:
        0 20px 55px rgba(8,116,67,.10);

}


/* =========================================================
   RESET
========================================================= */

* {

    margin: 0;

    padding: 0;

    box-sizing: border-box;

}


html {

    scroll-behavior: smooth;

    scroll-padding-top: 80px;

}


body {

    font-family:
        Arial,
        Helvetica,
        sans-serif;

    color: var(--text);

    background: #ffffff;

    line-height: 1.6;

    overflow-x: hidden;

}


a {

    text-decoration: none;

    color: inherit;

}


button {

    font-family: inherit;

}


.container {

    width: min(1180px, 92%);

    margin: auto;

}


/* =========================================================
   BACKGROUND WATERMARK
========================================================= */

body::before {

    content: "";

    position: fixed;

    width: 550px;

    height: 550px;

    left: 50%;

    top: 50%;

    transform:
        translate(-50%, -50%);

    background-image:
        url("<?= htmlspecialchars(
            $logo,
            ENT_QUOTES,
            'UTF-8'
        ) ?>");

    background-repeat: no-repeat;

    background-position: center;

    background-size: contain;

    opacity: .025;

    pointer-events: none;

    z-index: -1;

}


/* =========================================================
   WELCOME BAR
========================================================= */

.welcome-bar {

    height: 34px;

    background:
        linear-gradient(
            90deg,
            var(--deep-green),
            var(--green),
            var(--dark-green)
        );

    color: #ffffff;

    overflow: hidden;

    display: flex;

    align-items: center;

}


.welcome-track {

    white-space: nowrap;

    animation:
        welcomeMove
        18s
        linear
        infinite;

}


.welcome-message {

    display: inline-block;

    padding-left: 100%;

    font-size: 12px;

    font-weight: 700;

    letter-spacing: .5px;

}


.welcome-message span {

    margin: 0 30px;

    color: #d8eee2;

}


@keyframes welcomeMove {

    0% {

        transform: translateX(0);

    }

    100% {

        transform: translateX(-100%);

    }

}


/* =========================================================
   NAVBAR
========================================================= */

.navbar {

    position: sticky;

    top: 0;

    z-index: 1000;

    background:
        rgba(255,255,255,.96);

    backdrop-filter:
        blur(14px);

    border-bottom:
        1px solid var(--border);

}


.nav-container {

    min-height: 76px;

    display: flex;

    align-items: center;

    justify-content: space-between;

    gap: 20px;

}


/* =========================================================
   LOGO
========================================================= */

.logo {

    display: flex;

    align-items: center;

    gap: 11px;

}


.logo-mark {

    width: 48px;

    height: 48px;

    border-radius: 12px;

    overflow: hidden;

    background: #ffffff;

    box-shadow:
        0 5px 18px
        rgba(8,116,67,.13);

}


.logo-mark img {

    width: 100%;

    height: 100%;

    object-fit: contain;

}


.logo-text {

    display: flex;

    flex-direction: column;

}


.logo-text strong {

    color: var(--green);

    font-size: 18px;

    line-height: 1;

}


.logo-text span {

    color: #7a8580;

    font-size: 9px;

    margin-top: 4px;

}


/* =========================================================
   DESKTOP NAV
========================================================= */

.nav-menu {

    display: flex;

    align-items: center;

    justify-content: flex-end;

    gap: 19px;

}


.nav-menu a {

    color: #34433c;

    font-size: 13px;

    font-weight: 700;

    transition: .25s;

}


.nav-menu a:hover {

    color: var(--green);

}


/* STUDENT LOGIN */

.login-btn {

    padding:
        9px 14px;

    border:
        1px solid var(--green);

    border-radius: 7px;

    color: var(--green) !important;

}


.login-btn:hover {

    background: var(--light-green);

}


/* ADMIN LOGIN */

.admin-btn {

    padding:
        9px 14px;

    border:
        1px solid #b88920;

    border-radius: 7px;

    color: #9a7015 !important;

    background: #fffaf0;

}


.admin-btn:hover {

    background: #fff4d8;

    color: #7b580d !important;

}


/* APPLY BUTTON */

.apply-btn {

    padding:
        10px 17px;

    border-radius: 7px;

    background: var(--green);

    color: #ffffff !important;

    box-shadow:
        0 7px 18px
        rgba(8,116,67,.18);

}


.apply-btn:hover {

    background: var(--dark-green);

}


/* =========================================================
   HAMBURGER
========================================================= */

.menu-toggle {

    width: 46px;

    height: 46px;

    border:
        1px solid var(--border);

    border-radius: 10px;

    background: var(--light-green);

    color: var(--green);

    cursor: pointer;

    display: none;

    align-items: center;

    justify-content: center;

    flex-direction: column;

    gap: 5px;

    padding: 0;

    transition: .25s;

    flex-shrink: 0;

}


.menu-toggle:hover {

    background: var(--green);

}


.menu-toggle:hover span {

    background: #ffffff;

}


.menu-toggle span {

    width: 22px;

    height: 2.5px;

    background: var(--green);

    border-radius: 10px;

    display: block;

    transition: .3s;

}


/* =========================================================
   SIDEBAR OVERLAY
========================================================= */

.sidebar-overlay {

    position: fixed;

    inset: 0;

    background:
        rgba(0,0,0,.45);

    z-index: 2000;

    opacity: 0;

    visibility: hidden;

    transition: .3s;

}


.sidebar-overlay.active {

    opacity: 1;

    visibility: visible;

}


/* =========================================================
   SIDEBAR
========================================================= */

.sidebar {

    position: fixed;

    top: 0;

    right: -360px;

    width: 340px;

    max-width: 88%;

    height: 100vh;

    background: #ffffff;

    z-index: 2100;

    box-shadow:
        -15px 0 45px
        rgba(0,0,0,.14);

    transition:
        right .35s ease;

    display: flex;

    flex-direction: column;

}


.sidebar.active {

    right: 0;

}


.sidebar-header {

    padding: 24px;

    display: flex;

    align-items: center;

    justify-content: space-between;

    border-bottom:
        1px solid var(--border);

}


.sidebar-brand {

    display: flex;

    align-items: center;

    gap: 10px;

}


.sidebar-brand img {

    width: 48px;

    height: 48px;

    object-fit: contain;

}


.sidebar-brand strong {

    color: var(--green);

}


.sidebar-close {

    width: 40px;

    height: 40px;

    border: none;

    border-radius: 9px;

    background: var(--light-green);

    color: var(--green);

    font-size: 22px;

    cursor: pointer;

}


.sidebar-content {

    padding: 25px;

    overflow-y: auto;

}


.sidebar-content > a {

    display: flex;

    align-items: center;

    gap: 13px;

    padding: 15px 14px;

    margin-bottom: 7px;

    border-radius: 10px;

    color: #34433c;

    font-weight: 700;

    font-size: 14px;

    transition: .25s;

}


.sidebar-content > a:hover {

    background: var(--light-green);

    color: var(--green);

    transform:
        translateX(-4px);

}


.sidebar-icon {

    width: 34px;

    height: 34px;

    display: grid;

    place-items: center;

    border-radius: 9px;

    background: var(--light-green);

    font-size: 17px;

}


/* SIDEBAR ADMIN */

.sidebar-admin {

    color: #9a7015 !important;

    background: #fffaf0;

}


.sidebar-admin:hover {

    color: #7b580d !important;

    background: #fff4d8 !important;

}


/* SIDEBAR APPLY */

.sidebar-apply {

    margin-top: 15px;

    background: var(--green) !important;

    color: #ffffff !important;

    justify-content: center;

}


.sidebar-footer {

    margin-top: auto;

    padding: 22px;

    background: var(--soft-green);

    border-top:
        1px solid var(--border);

    text-align: center;

}


.sidebar-footer p {

    color: var(--muted);

    font-size: 11px;

}


/* =========================================================
   HERO
========================================================= */

.hero {

    position: relative;

    overflow: hidden;

    padding:
        90px 0
        95px;

    background:

        radial-gradient(
            circle at 80% 20%,
            rgba(8,116,67,.12),
            transparent 30%
        ),

        linear-gradient(
            135deg,
            #f0faf4,
            #ffffff 55%,
            #f6fbf8
        );

}


.hero::before {

    content: "";

    position: absolute;

    width: 420px;

    height: 420px;

    border:
        1px solid
        rgba(8,116,67,.10);

    border-radius: 50%;

    right: -160px;

    top: -150px;

}


.hero-container {

    display: grid;

    grid-template-columns:
        1.05fr
        .95fr;

    align-items: center;

    gap: 70px;

}


.hero-label {

    display: inline-block;

    color: var(--green);

    font-size: 11px;

    font-weight: 900;

    letter-spacing: 1.8px;

    margin-bottom: 17px;

}


.hero h1 {

    font-size:
        clamp(43px, 6vw, 72px);

    line-height: 1.02;

    letter-spacing: -2.5px;

    margin-bottom: 24px;

}


.hero h1 span {

    display: block;

    color: var(--green);

}


.hero p {

    max-width: 620px;

    color: var(--muted);

    font-size: 16px;

    line-height: 1.85;

    margin-bottom: 30px;

}


/* BUTTONS */

.hero-buttons {

    display: flex;

    gap: 12px;

    flex-wrap: wrap;

}


.primary-btn,
.secondary-btn {

    display: inline-flex;

    align-items: center;

    justify-content: center;

    padding:
        13px 22px;

    border-radius: 8px;

    font-size: 13px;

    font-weight: 800;

    transition: .25s;

}


.primary-btn {

    background: var(--green);

    color: #ffffff;

    box-shadow:
        0 10px 25px
        rgba(8,116,67,.20);

}


.primary-btn:hover {

    transform:
        translateY(-3px);

}


.secondary-btn {

    background: #ffffff;

    color: var(--green);

    border:
        1px solid var(--green);

}


.secondary-btn:hover {

    background: var(--light-green);

}


/* HERO STATS */

.hero-info {

    display: flex;

    gap: 38px;

    margin-top: 40px;

}


.hero-info div {

    display: flex;

    flex-direction: column;

}


.hero-info strong {

    color: var(--green);

    font-size: 27px;

}


.hero-info span {

    color: #7a8580;

    font-size: 11px;

}


/* =========================================================
   HERO IMAGE
========================================================= */

.hero-visual {

    position: relative;

}


.hero-image-card {

    position: relative;

    min-height: 500px;

    border-radius: 30px;

    overflow: hidden;

    box-shadow:
        0 30px 70px
        rgba(8,116,67,.20);

    background:
        linear-gradient(
            145deg,
            var(--green),
            var(--dark-green)
        );

}


.hero-image {

    position: absolute;

    inset: 0;

    width: 100%;

    height: 100%;

    object-fit: cover;

    opacity: .78;

}


.hero-image-card::after {

    content: "";

    position: absolute;

    inset: 0;

    background:
        linear-gradient(
            to top,
            rgba(3,50,30,.92),
            rgba(3,50,30,.08) 65%
        );

}


.hero-image-content {

    position: absolute;

    z-index: 2;

    left: 30px;

    right: 30px;

    bottom: 30px;

    color: #ffffff;

}


.hero-image-logo {

    width: 75px;

    height: 75px;

    object-fit: contain;

    background: #ffffff;

    border-radius: 15px;

    padding: 5px;

    margin-bottom: 15px;

}


.hero-image-content h3 {

    font-size: 28px;

    line-height: 1.2;

    margin-bottom: 8px;

}


.hero-image-content p {

    color: #dceee4;

    font-size: 13px;

    margin: 0;

}


.science-badge {

    position: absolute;

    z-index: 5;

    top: 25px;

    right: 25px;

    padding:
        10px 15px;

    background:
        rgba(255,255,255,.95);

    color: var(--green);

    border-radius: 30px;

    font-size: 11px;

    font-weight: 900;

    box-shadow:
        0 10px 25px
        rgba(0,0,0,.12);

}


/* =========================================================
   SECTIONS
========================================================= */

.section {

    padding: 95px 0;

}


.section-heading {

    max-width: 760px;

    margin:
        0 auto
        55px;

    text-align: center;

}


.section-heading span {

    color: var(--green);

    font-size: 11px;

    font-weight: 900;

    letter-spacing: 1.8px;

}


.section-heading h2 {

    font-size:
        clamp(30px,4vw,46px);

    line-height: 1.15;

    margin:
        12px 0
        16px;

}


.section-heading p {

    color: var(--muted);

    font-size: 14px;

    line-height: 1.8;

}


/* =========================================================
   ABOUT
========================================================= */

.about {

    background: #ffffff;

}


.about-grid {

    display: grid;

    grid-template-columns:
        repeat(3,1fr);

    gap: 22px;

}


.about-card {

    padding: 30px;

    border:
        1px solid var(--border);

    border-radius: 18px;

    transition: .3s;

    background: #ffffff;

}


.about-card:hover {

    transform:
        translateY(-7px);

    box-shadow: var(--shadow);

}


.card-icon {

    width: 58px;

    height: 58px;

    display: grid;

    place-items: center;

    border-radius: 14px;

    background: var(--light-green);

    font-size: 27px;

    margin-bottom: 18px;

}


.about-card h3 {

    font-size: 19px;

    margin-bottom: 9px;

}


.about-card p {

    color: var(--muted);

    font-size: 13px;

    line-height: 1.8;

}


/* =========================================================
   PROGRAMME
========================================================= */

.programme {

    background: var(--soft-green);

}


.programme-grid {

    display: grid;

    grid-template-columns:
        1fr 1fr;

    gap: 24px;

}


.programme-info {

    padding: 32px;

    background: #ffffff;

    border:
        1px solid var(--border);

    border-radius: 18px;

    box-shadow:
        0 10px 30px
        rgba(8,116,67,.04);

}


.programme-info h3 {

    color: var(--green);

    font-size: 20px;

    margin-bottom: 20px;

}


.info-item {

    display: flex;

    justify-content: space-between;

    gap: 20px;

    padding: 14px 0;

    border-bottom:
        1px solid #edf1ee;

}


.info-item:last-child {

    border-bottom: none;

}


.info-item strong {

    font-size: 13px;

}


.info-item span {

    color: var(--muted);

    font-size: 13px;

    text-align: right;

}


.eligibility-list {

    list-style: none;

}


.eligibility-list li {

    padding: 13px 0;

    border-bottom:
        1px solid #edf1ee;

    color: #4d5b54;

    font-size: 13px;

}


.eligibility-list li::before {

    content: "✓";

    color: var(--green);

    font-weight: 900;

    margin-right: 10px;

}


/* =========================================================
   CURRICULUM
========================================================= */

.curriculum {

    background: #ffffff;

}


.curriculum-grid {

    display: grid;

    grid-template-columns:
        repeat(5,1fr);

    gap: 15px;

}


.week-card {

    padding: 25px 20px;

    border:
        1px solid var(--border);

    border-radius: 16px;

    background: #ffffff;

    transition: .3s;

}


.week-card:hover {

    transform:
        translateY(-6px);

    box-shadow: var(--shadow);

}


.week-card span {

    color: var(--green);

    font-size: 10px;

    font-weight: 900;

    letter-spacing: 1px;

}


.week-card h3 {

    font-size: 17px;

    line-height: 1.35;

    margin:
        12px 0;

}


.week-card p {

    color: var(--muted);

    font-size: 12px;

    line-height: 1.7;

}


/* =========================================================
   ANNOUNCEMENTS
========================================================= */

.announcements {

    background: var(--soft-green);

}


.announcements-grid {

    display: grid;

    grid-template-columns:
        repeat(3,1fr);

    gap: 22px;

}


.announcement-card {

    padding: 28px;

    background: #ffffff;

    border:
        1px solid var(--border);

    border-radius: 17px;

    transition: .3s;

}


.announcement-card:hover {

    transform:
        translateY(-6px);

    box-shadow: var(--shadow);

}


.announcement-date {

    display: inline-block;

    padding:
        6px 10px;

    border-radius: 6px;

    background: var(--light-green);

    color: var(--green);

    font-size: 10px;

    font-weight: 900;

    margin-bottom: 15px;

}


.announcement-card h3 {

    font-size: 18px;

    margin-bottom: 10px;

}


.announcement-card p {

    color: var(--muted);

    font-size: 13px;

    line-height: 1.8;

}


.announcement-footer {

    margin-top: 20px;

    padding-top: 13px;

    border-top:
        1px solid #edf1ee;

}


.announcement-footer span {

    color: var(--green);

    font-size: 10px;

    font-weight: 900;

}


.no-announcements {

    padding: 45px;

    text-align: center;

    background: #ffffff;

    border:
        1px dashed #cbd9d0;

    border-radius: 16px;

}


.no-announcements-icon {

    font-size: 38px;

    margin-bottom: 10px;

}


.no-announcements p {

    color: var(--muted);

    font-size: 13px;

}


/* =========================================================
   CTA
========================================================= */

.admission {

    padding: 80px 0;

    background:
        linear-gradient(
            135deg,
            var(--green),
            var(--dark-green)
        );

    color: #ffffff;

}


.admission-container {

    display: flex;

    align-items: center;

    justify-content: space-between;

    gap: 35px;

}


.admission span {

    color: #d8eee2;

    font-size: 10px;

    font-weight: 900;

    letter-spacing: 1.7px;

}


.admission h2 {

    max-width: 750px;

    font-size:
        clamp(30px,4vw,46px);

    line-height: 1.15;

    margin:
        10px 0;

}


.admission p {

    color: #dceee4;

    font-size: 14px;

}


.light-btn {

    background: #ffffff;

    color: var(--green);

}


.light-btn:hover {

    background: #eef8f2;

}


/* =========================================================
   CONTACT
========================================================= */

.contact {

    background: #ffffff;

}


.contact-grid {

    display: grid;

    grid-template-columns:
        repeat(4,1fr);

    gap: 18px;

}


.contact-card {

    padding: 28px 20px;

    text-align: center;

    border:
        1px solid var(--border);

    border-radius: 16px;

    transition: .3s;

}


.contact-card:hover {

    transform:
        translateY(-5px);

    box-shadow: var(--shadow);

}


.contact-card > div {

    width: 55px;

    height: 55px;

    display: grid;

    place-items: center;

    margin:
        0 auto
        14px;

    border-radius: 14px;

    background: var(--light-green);

    font-size: 25px;

}


.contact-card h3 {

    font-size: 17px;

    margin-bottom: 6px;

}


.contact-card p {

    color: var(--muted);

    font-size: 12px;

    word-break: break-word;

}


.contact-card a {

    color: var(--green);

    font-weight: 700;

}


.contact-card a:hover {

    text-decoration: underline;

}


/* =========================================================
   FOOTER
========================================================= */

.footer {

    padding: 45px 0;

    background: #10251b;

    color: #ffffff;

}


.footer-container {

    display: flex;

    align-items: center;

    justify-content: space-between;

    gap: 30px;

}


.footer-brand {

    display: flex;

    align-items: center;

    gap: 12px;

}


.footer-logo {

    width: 48px;

    height: 48px;

    background: #ffffff;

    border-radius: 10px;

    overflow: hidden;

}


.footer-logo img {

    width: 100%;

    height: 100%;

    object-fit: contain;

}


.footer strong {

    font-size: 12px;

}


.footer p {

    color: #b8c9c0;

    font-size: 11px;

}


.footer-links {

    display: flex;

    gap: 18px;

    flex-wrap: wrap;

}


.footer-links a {

    color: #c8d6cf;

    font-size: 12px;

}


.footer-links a:hover {

    color: #ffffff;

}


.footer-copy {

    text-align: right;

}


/* =========================================================
   RESPONSIVE
========================================================= */

@media (max-width: 1100px) {

    .nav-menu {

        display: none;

    }


    .menu-toggle {

        display: flex;

    }


    .hero-container {

        grid-template-columns: 1fr;

        text-align: center;

    }


    .hero p {

        margin-left: auto;

        margin-right: auto;

    }


    .hero-buttons,
    .hero-info {

        justify-content: center;

    }


    .hero-image-card {

        max-width: 650px;

        margin: auto;

    }


    .curriculum-grid {

        grid-template-columns:
            repeat(3, 1fr);

    }

}


@media (max-width: 760px) {

    .welcome-bar {

        height: 31px;

    }


    .welcome-message {

        font-size: 10px;

    }


    .logo-text span {

        display: none;

    }


    .hero {

        padding:
            65px 0;

    }


    .hero h1 {

        font-size: 45px;

    }


    .hero-image-card {

        min-height: 390px;

        border-radius: 22px;

    }


    .about-grid,
    .programme-grid,
    .announcements-grid {

        grid-template-columns: 1fr;

    }


    .curriculum-grid {

        grid-template-columns:
            repeat(2,1fr);

    }


    .contact-grid {

        grid-template-columns:
            repeat(2,1fr);

    }


    .admission-container {

        flex-direction: column;

        text-align: center;

    }


    .footer-container {

        flex-direction: column;

        text-align: center;

    }


    .footer-brand {

        flex-direction: column;

    }


    .footer-copy {

        text-align: center;

    }

}


@media (max-width: 480px) {

    .container {

        width: 90%;

    }


    .hero h1 {

        font-size: 39px;

    }


    .hero-info {

        gap: 22px;

    }


    .hero-info strong {

        font-size: 23px;

    }


    .hero-buttons {

        flex-direction: column;

    }


    .hero-buttons a {

        width: 100%;

    }


    .curriculum-grid {

        grid-template-columns: 1fr;

    }


    .contact-grid {

        grid-template-columns: 1fr;

    }


    .sidebar {

        width: 310px;

    }

}

</style>

</head>


<body>


<!-- =========================================================
     WELCOME BAR
========================================================= -->

<div class="welcome-bar">

    <div class="welcome-track">

        <div class="welcome-message">

            ✨ Welcome to

            <?= htmlspecialchars(
                $siteName,
                ENT_QUOTES,
                'UTF-8'
            ) ?>

            <span>•</span>

            Building Future Scientists

            <span>•</span>

            Admissions & Registration Now Open

            <span>•</span>

            Learn • Discover • Explore

            <span>•</span>

        </div>

    </div>

</div>


<!-- =========================================================
     NAVBAR
========================================================= -->

<header class="navbar">

    <div class="container nav-container">


        <!-- LOGO -->

        <a
            href="index.php"
            class="logo">

            <div class="logo-mark">

                <img
                    src="<?= htmlspecialchars(
                        $logo,
                        ENT_QUOTES,
                        'UTF-8'
                    ) ?>"
                    alt="PSFP Logo">

            </div>


            <div class="logo-text">

                <strong>
                    PSFP
                </strong>

                <span>
                    Building Future Scientists
                </span>

            </div>

        </a>


        <!-- MOBILE MENU -->

        <button
            class="menu-toggle"
            id="menuToggle"
            aria-label="Open Menu"
            aria-expanded="false"
            type="button">

            <span></span>

            <span></span>

            <span></span>

        </button>


        <!-- DESKTOP NAV -->

        <nav class="nav-menu">

            <a href="#home">
                Home
            </a>

            <a href="#about">
                About
            </a>

            <a href="#programme">
                Programme
            </a>

            <a href="#curriculum">
                Curriculum
            </a>

            <a href="#announcements">
                News
            </a>

            <a href="#contact">
                Contact
            </a>


            <!-- STUDENT LOGIN -->

            <a
                href="student/login.php"
                class="login-btn">

                Student Login

            </a>


            <!-- ADMIN LOGIN
                 login.php is in ROOT folder
            -->

            <a
                href="login.php"
                class="admin-btn">

                🔐 Admin Login

            </a>


            <!-- APPLY -->

            <a
                href="apply.php"
                class="apply-btn">

                Apply Now

            </a>

        </nav>

    </div>

</header>


<!-- =========================================================
     SIDEBAR OVERLAY
========================================================= -->

<div
    class="sidebar-overlay"
    id="sidebarOverlay">
</div>


<!-- =========================================================
     MOBILE SIDEBAR
========================================================= -->

<aside
    class="sidebar"
    id="sidebar">


    <div class="sidebar-header">

        <div class="sidebar-brand">

            <img
                src="<?= htmlspecialchars(
                    $logo,
                    ENT_QUOTES,
                    'UTF-8'
                ) ?>"
                alt="PSFP Logo">

            <strong>
                PSFP
            </strong>

        </div>


        <button
            class="sidebar-close"
            id="sidebarClose"
            type="button"
            aria-label="Close Menu">

            ×

        </button>

    </div>


    <div class="sidebar-content">


        <a href="#home">

            <span class="sidebar-icon">
                🏠
            </span>

            Home

        </a>


        <a href="#about">

            <span class="sidebar-icon">
                ℹ️
            </span>

            About PSFP

        </a>


        <a href="#programme">

            <span class="sidebar-icon">
                🎓
            </span>

            Programme

        </a>


        <a href="#curriculum">

            <span class="sidebar-icon">
                🔬
            </span>

            Curriculum

        </a>


        <a href="#announcements">

            <span class="sidebar-icon">
                📢
            </span>

            Announcements

        </a>


        <a href="#contact">

            <span class="sidebar-icon">
                📞
            </span>

            Contact

        </a>


        <!-- STUDENT LOGIN -->

        <a href="student/login.php">

            <span class="sidebar-icon">
                👨‍🎓
            </span>

            Student Login

        </a>


        <!-- ADMIN LOGIN
             login.php is in ROOT folder
        -->

        <a
            href="login.php"
            class="sidebar-admin">

            <span class="sidebar-icon">
                🔐
            </span>

            Admin Login

        </a>


        <!-- APPLY -->

        <a
            href="apply.php"
            class="sidebar-apply">

            🚀 Apply Now

        </a>

    </div>


    <div class="sidebar-footer">

        <p>
            Building Future Scientists
        </p>

    </div>

</aside>


<!-- =========================================================
     HERO
========================================================= -->

<section
    class="hero"
    id="home">

    <div class="container hero-container">


        <div>

            <span class="hero-label">

                PREMIER SCIENCE FOUNDATION PROGRAMME

            </span>


            <h1>

                Building

                <span>
                    Future Scientists
                </span>

            </h1>


            <p>

                A structured science foundation programme
                designed to introduce students to fundamental
                concepts of science and prepare them for
                future scientific studies.

            </p>


            <div class="hero-buttons">

                <a
                    href="apply.php"
                    class="primary-btn">

                    🚀 Apply Now

                </a>


                <a
                    href="#programme"
                    class="secondary-btn">

                    Explore Programme →

                </a>

            </div>


            <div class="hero-info">


                <div>

                    <strong>
                        5
                    </strong>

                    <span>
                        Weeks
                    </span>

                </div>


                <div>

                    <strong>
                        4
                    </strong>

                    <span>
                        Days / Week
                    </span>

                </div>


                <div>

                    <strong>
                        2
                    </strong>

                    <span>
                        Hours / Day
                    </span>

                </div>


            </div>

        </div>


        <!-- HERO IMAGE -->

        <div class="hero-visual">

            <div class="hero-image-card">


                <img
                    src="assets/images/science_hero.png"
                    class="hero-image"
                    alt="Science Students">


                <div class="science-badge">

                    🔬 SCIENCE EDUCATION

                </div>


                <div class="hero-image-content">


                    <img
                        src="<?= htmlspecialchars(
                            $logo,
                            ENT_QUOTES,
                            'UTF-8'
                        ) ?>"
                        class="hero-image-logo"
                        alt="PSFP Logo">


                    <h3>
                        Science Starts Here
                    </h3>


                    <p>

                        Learn. Discover. Explore.
                        Build your future.

                    </p>


                </div>

            </div>

        </div>


    </div>

</section>


<!-- =========================================================
     ABOUT
========================================================= -->

<section
    class="section about"
    id="about">

    <div class="container">


        <div class="section-heading">

            <span>
                ABOUT PSFP
            </span>

            <h2>
                Building a Strong Foundation
                for Future Scientists
            </h2>

            <p>

                Premier Science Foundation Programme (PSFP)
                is an educational programme designed to give
                students a strong foundation in science and
                prepare them for higher-level scientific studies.

            </p>

        </div>


        <div class="about-grid">


            <div class="about-card">

                <div class="card-icon">
                    🔬
                </div>

                <h3>
                    Science Foundation
                </h3>

                <p>

                    Students develop a clear understanding
                    of fundamental scientific principles.

                </p>

            </div>


            <div class="about-card">

                <div class="card-icon">
                    🧪
                </div>

                <h3>
                    Practical Learning
                </h3>

                <p>

                    Lessons connect scientific concepts
                    with real-life situations and applications.

                </p>

            </div>


            <div class="about-card">

                <div class="card-icon">
                    💡
                </div>

                <h3>
                    Critical Thinking
                </h3>

                <p>

                    Students are encouraged to ask questions,
                    investigate problems and develop curiosity.

                </p>

            </div>


        </div>

    </div>

</section>


<!-- =========================================================
     PROGRAMME
========================================================= -->

<section
    class="section programme"
    id="programme">

    <div class="container">


        <div class="section-heading">

            <span>
                OUR PROGRAMME
            </span>

            <h2>
                Designed to Prepare Students for Science
            </h2>

            <p>

                A focused five-week programme covering
                fundamental areas of science and mathematics.

            </p>

        </div>


        <div class="programme-grid">


            <div class="programme-info">

                <h3>
                    Programme Information
                </h3>


                <div class="info-item">

                    <strong>
                        Duration
                    </strong>

                    <span>
                        5 Weeks
                    </span>

                </div>


                <div class="info-item">

                    <strong>
                        Days
                    </strong>

                    <span>
                        Monday – Thursday
                    </span>

                </div>


                <div class="info-item">

                    <strong>
                        Time
                    </strong>

                    <span>
                        9:00 AM – 11:00 AM
                    </span>

                </div>


                <div class="info-item">

                    <strong>
                        Level
                    </strong>

                    <span>
                        JSS3 – SS3
                    </span>

                </div>


                <div class="info-item">

                    <strong>
                        Registration Fee
                    </strong>

                    <span>
                        ₦1,000
                    </span>

                </div>

            </div>


            <div class="programme-info">

                <h3>
                    Who Can Apply?
                </h3>


                <ul class="eligibility-list">

                    <li>
                        JSS3 Students
                    </li>

                    <li>
                        SS1 Students
                    </li>

                    <li>
                        SS2 Students
                    </li>

                    <li>
                        SS3 Students
                    </li>

                    <li>
                        Students interested in Science
                    </li>

                </ul>

            </div>


        </div>

    </div>

</section>


<!-- =========================================================
     CURRICULUM
========================================================= -->

<section
    class="section curriculum"
    id="curriculum">

    <div class="container">


        <div class="section-heading">

            <span>
                5-WEEK CURRICULUM
            </span>

            <h2>
                What You Will Learn
            </h2>

            <p>

                Our curriculum introduces students to the
                fundamental knowledge required for scientific studies.

            </p>

        </div>


        <div class="curriculum-grid">


            <div class="week-card">

                <span>
                    WEEK 01
                </span>

                <h3>
                    Introduction to Science
                </h3>

                <p>

                    Meaning of science, branches,
                    importance, scope, careers and
                    scientific thinking.

                </p>

            </div>


            <div class="week-card">

                <span>
                    WEEK 02
                </span>

                <h3>
                    Basics of Chemistry
                </h3>

                <p>

                    Matter, states of matter, elements,
                    compounds, mixtures and basic chemistry.

                </p>

            </div>


            <div class="week-card">

                <span>
                    WEEK 03
                </span>

                <h3>
                    Basics of Physics
                </h3>

                <p>

                    Physical quantities, SI units,
                    measurement, force, motion and energy.

                </p>

            </div>


            <div class="week-card">

                <span>
                    WEEK 04
                </span>

                <h3>
                    Basics of Biology
                </h3>

                <p>

                    Living things, cells, life processes,
                    classification and basic biology.

                </p>

            </div>


            <div class="week-card">

                <span>
                    WEEK 05
                </span>

                <h3>
                    Basics of Mathematics
                </h3>

                <p>

                    Fundamental mathematical concepts
                    required for science-related studies.

                </p>

            </div>


        </div>

    </div>

</section>


<!-- =========================================================
     ANNOUNCEMENTS
========================================================= -->

<section
    class="section announcements"
    id="announcements">

    <div class="container">


        <div class="section-heading">

            <span>
                LATEST UPDATES
            </span>

            <h2>
                PSFP Announcements
            </h2>

            <p>

                Stay updated with the latest information,
                notices and important announcements.

            </p>

        </div>


        <?php if (!empty($announcements)): ?>


            <div class="announcements-grid">


                <?php foreach ($announcements as $announcement): ?>


                    <article class="announcement-card">


                        <div class="announcement-date">

                            <?= htmlspecialchars(
                                date(
                                    'd M Y',
                                    strtotime(
                                        $announcement['created_at']
                                    )
                                ),
                                ENT_QUOTES,
                                'UTF-8'
                            ) ?>

                        </div>


                        <h3>

                            <?= htmlspecialchars(
                                $announcement['title'] ?? '',
                                ENT_QUOTES,
                                'UTF-8'
                            ) ?>

                        </h3>


                        <p>

                            <?php

                            $message =
                                $announcement['message'] ?? '';

                            if (
                                strlen($message) > 180
                            ) {

                                $message =
                                    substr(
                                        $message,
                                        0,
                                        180
                                    ) . '...';

                            }

                            echo nl2br(
                                htmlspecialchars(
                                    $message,
                                    ENT_QUOTES,
                                    'UTF-8'
                                )
                            );

                            ?>

                        </p>


                        <div class="announcement-footer">

                            <span>
                                PSFP Administration
                            </span>

                        </div>


                    </article>


                <?php endforeach; ?>


            </div>


        <?php else: ?>


            <div class="no-announcements">

                <div class="no-announcements-icon">
                    📢
                </div>

                <h3>
                    No Announcements Yet
                </h3>

                <p>

                    There are currently no new announcements.
                    Please check back later.

                </p>

            </div>


        <?php endif; ?>


    </div>

</section>


<!-- =========================================================
     CTA
========================================================= -->

<section class="admission">

    <div class="container admission-container">


        <div>

            <span>
                READY TO BEGIN?
            </span>


            <h2>
                Start Building Your Future in Science
            </h2>


            <p>

                Join PSFP and develop the knowledge and
                skills needed for your future scientific journey.

            </p>

        </div>


        <a
            href="apply.php"
            class="primary-btn light-btn">

            Apply Now →

        </a>


    </div>

</section>


<!-- =========================================================
     CONTACT
========================================================= -->

<section
    class="section contact"
    id="contact">

    <div class="container">


        <div class="section-heading">

            <span>
                CONTACT US
            </span>

            <h2>
                Get in Touch
            </h2>

            <p>

                Have questions about PSFP?
                Contact the programme administration
                for more information.

            </p>

        </div>


        <div class="contact-grid">


            <!-- LOCATION -->

            <div class="contact-card">

                <div>
                    📍
                </div>

                <h3>
                    Location
                </h3>

                <p>

                    <?= nl2br(
                        htmlspecialchars(
                            $address,
                            ENT_QUOTES,
                            'UTF-8'
                        )
                    ) ?>

                </p>

            </div>


            <!-- PHONE -->

            <div class="contact-card">

                <div>
                    📞
                </div>

                <h3>
                    Phone
                </h3>

                <p>

                    <a
                        href="tel:<?= htmlspecialchars(
                            $phoneLink,
                            ENT_QUOTES,
                            'UTF-8'
                        ) ?>">

                        <?= htmlspecialchars(
                            $phone,
                            ENT_QUOTES,
                            'UTF-8'
                        ) ?>

                    </a>

                </p>

            </div>


            <!-- WHATSAPP -->

            <div class="contact-card">

                <div>
                    💬
                </div>

                <h3>
                    WhatsApp
                </h3>

                <p>

                    <a
                        href="https://wa.me/<?= htmlspecialchars(
                            $whatsappNumber,
                            ENT_QUOTES,
                            'UTF-8'
                        ) ?>"
                        target="_blank"
                        rel="noopener noreferrer">

                        <?= htmlspecialchars(
                            $whatsappDisplay,
                            ENT_QUOTES,
                            'UTF-8'
                        ) ?>

                    </a>

                </p>

            </div>


            <!-- EMAIL -->

            <div class="contact-card">

                <div>
                    ✉️
                </div>

                <h3>
                    Email
                </h3>

                <p>

                    <a
                        href="mailto:<?= htmlspecialchars(
                            $email,
                            ENT_QUOTES,
                            'UTF-8'
                        ) ?>">

                        <?= htmlspecialchars(
                            $email,
                            ENT_QUOTES,
                            'UTF-8'
                        ) ?>

                    </a>

                </p>

            </div>


        </div>

    </div>

</section>


<!-- =========================================================
     FOOTER
========================================================= -->

<footer class="footer">

    <div class="container footer-container">


        <div class="footer-brand">

            <div class="footer-logo">

                <img
                    src="<?= htmlspecialchars(
                        $logo,
                        ENT_QUOTES,
                        'UTF-8'
                    ) ?>"
                    alt="PSFP Logo">

            </div>


            <div>

                <strong>

                    <?= htmlspecialchars(
                        $siteName,
                        ENT_QUOTES,
                        'UTF-8'
                    ) ?>

                </strong>

                <p>
                    Building Future Scientists.
                </p>

            </div>

        </div>


        <div class="footer-links">

            <a href="#about">
                About
            </a>

            <a href="#programme">
                Programme
            </a>

            <a href="#curriculum">
                Curriculum
            </a>

            <a href="#contact">
                Contact
            </a>


            <!-- ROOT ADMIN LOGIN -->

            <a href="login.php">
                Admin
            </a>

        </div>


        <div class="footer-copy">

            <p>

                © <?= date('Y') ?>

                <?= htmlspecialchars(
                    $siteName,
                    ENT_QUOTES,
                    'UTF-8'
                ) ?>.

                All Rights Reserved.

            </p>

        </div>


    </div>

</footer>


<!-- =========================================================
     JAVASCRIPT
========================================================= -->

<script>

const menuToggle =
    document.getElementById("menuToggle");

const sidebar =
    document.getElementById("sidebar");

const sidebarClose =
    document.getElementById("sidebarClose");

const sidebarOverlay =
    document.getElementById("sidebarOverlay");


/*
|--------------------------------------------------------------------------
| OPEN SIDEBAR
|--------------------------------------------------------------------------
*/

function openSidebar() {

    if (!sidebar || !sidebarOverlay) {

        return;

    }

    sidebar.classList.add("active");

    sidebarOverlay.classList.add("active");

    document.body.style.overflow = "hidden";


    if (menuToggle) {

        menuToggle.setAttribute(
            "aria-expanded",
            "true"
        );

    }

}


/*
|--------------------------------------------------------------------------
| CLOSE SIDEBAR
|--------------------------------------------------------------------------
*/

function closeSidebar() {

    if (!sidebar || !sidebarOverlay) {

        return;

    }

    sidebar.classList.remove("active");

    sidebarOverlay.classList.remove("active");

    document.body.style.overflow = "";


    if (menuToggle) {

        menuToggle.setAttribute(
            "aria-expanded",
            "false"
        );

    }

}


/*
|--------------------------------------------------------------------------
| MENU BUTTON
|--------------------------------------------------------------------------
*/

if (menuToggle) {

    menuToggle.addEventListener(
        "click",
        openSidebar
    );

}


/*
|--------------------------------------------------------------------------
| CLOSE BUTTON
|--------------------------------------------------------------------------
*/

if (sidebarClose) {

    sidebarClose.addEventListener(
        "click",
        closeSidebar
    );

}


/*
|--------------------------------------------------------------------------
| OVERLAY
|--------------------------------------------------------------------------
*/

if (sidebarOverlay) {

    sidebarOverlay.addEventListener(
        "click",
        closeSidebar
    );

}


/*
|--------------------------------------------------------------------------
| CLOSE SIDEBAR AFTER LINK CLICK
|--------------------------------------------------------------------------
*/

document
    .querySelectorAll(".sidebar a")
    .forEach(function(link) {

        link.addEventListener(
            "click",
            function() {

                closeSidebar();

            }
        );

    });


/*
|--------------------------------------------------------------------------
| ESC KEY
|--------------------------------------------------------------------------
*/

document.addEventListener(
    "keydown",
    function(event) {

        if (event.key === "Escape") {

            closeSidebar();

        }

    }
);


/*
|--------------------------------------------------------------------------
| CLOSE SIDEBAR ON DESKTOP
|--------------------------------------------------------------------------
*/

window.addEventListener(
    "resize",
    function() {

        if (window.innerWidth > 1100) {

            closeSidebar();

        }

    }
);

</script>


</body>

</html>
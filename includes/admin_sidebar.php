```php
<?php
/*
|--------------------------------------------------------------------------
| PSFP ADMIN SIDEBAR
|--------------------------------------------------------------------------
*/
?>

<aside class="sidebar">

    <!-- BRAND -->
    <div class="sidebar-brand">

        <div class="brand-logo">
            <img
                src="<?= BASE_URL ?>assets/images/logo.png"
                alt="PSFP Logo"
            >
        </div>

        <div class="brand-text">
            <h3>PSFP</h3>
            <span>Admin Panel</span>
        </div>

    </div>


    <!-- NAVIGATION -->
    <nav class="sidebar-nav">

        <!-- MAIN -->
        <div class="nav-section-title">
            MAIN
        </div>

        <a
            href="<?= BASE_URL ?>admin/dashboard.php"
            class="nav-item"
        >
            <i class="fas fa-chart-pie"></i>
            <span>Dashboard</span>
        </a>


        <!-- ADMISSION -->
        <div class="nav-section-title">
            ADMISSION
        </div>

        <a
            href="<?= BASE_URL ?>admin/applications/"
            class="nav-item"
        >
            <i class="fas fa-file-signature"></i>
            <span>Applications</span>
        </a>

        <a
            href="<?= BASE_URL ?>admin/admission/"
            class="nav-item"
        >
            <i class="fas fa-user-check"></i>
            <span>Admission</span>
        </a>


        <!-- PEOPLE -->
        <div class="nav-section-title">
            PEOPLE
        </div>

        <a
            href="<?= BASE_URL ?>admin/students/"
            class="nav-item"
        >
            <i class="fas fa-user-graduate"></i>
            <span>Students</span>
        </a>

        <a
            href="<?= BASE_URL ?>admin/teachers/"
            class="nav-item"
        >
            <i class="fas fa-chalkboard-teacher"></i>
            <span>Teachers</span>
        </a>


        <!-- ACADEMIC -->
        <div class="nav-section-title">
            ACADEMIC
        </div>

        <a
            href="<?= BASE_URL ?>admin/batches/"
            class="nav-item"
        >
            <i class="fas fa-layer-group"></i>
            <span>Batches</span>
        </a>

        <a
            href="<?= BASE_URL ?>admin/attendence/"
            class="nav-item"
        >
            <i class="fas fa-calendar-check"></i>
            <span>Attendance</span>
        </a>

        <a
            href="<?= BASE_URL ?>admin/exams/"
            class="nav-item"
        >
            <i class="fas fa-desktop"></i>
            <span>CBT Exams</span>
        </a>


        <!-- RESULTS & RECORDS -->
        <div class="nav-section-title">
            RECORDS
        </div>

        <a
            href="<?= BASE_URL ?>admin/certificates/"
            class="nav-item"
        >
            <i class="fas fa-award"></i>
            <span>Certificates</span>
        </a>

        <a
            href="<?= BASE_URL ?>admin/reports/"
            class="nav-item"
        >
            <i class="fas fa-chart-line"></i>
            <span>Reports</span>
        </a>


        <!-- SYSTEM -->
        <div class="nav-section-title">
            SYSTEM
        </div>

        <a
            href="<?= BASE_URL ?>admin/settings/"
            class="nav-item"
        >
            <i class="fas fa-sliders-h"></i>
            <span>Settings</span>
        </a>

        <a
            href="<?= BASE_URL ?>logout.php"
            class="nav-item logout-item"
        >
            <i class="fas fa-sign-out-alt"></i>
            <span>Logout</span>
        </a>

    </nav>

</aside>


<style>

/* =========================================================
   PSFP ADMIN SIDEBAR
========================================================= */

.sidebar {

    width: 250px;

    min-height: 100vh;

    position: fixed;

    top: 0;
    left: 0;

    z-index: 1000;

    background:
        linear-gradient(
            180deg,
            #064e3b 0%,
            #053c2f 55%,
            #032c23 100%
        );

    color: #ffffff;

    box-shadow:
        5px 0 25px rgba(0,0,0,.10);

    overflow-y: auto;

}


/* BRAND */

.sidebar-brand {

    height: 105px;

    padding: 18px 20px;

    display: flex;

    align-items: center;

    gap: 13px;

    border-bottom:
        1px solid rgba(255,255,255,.10);

}


.brand-logo {

    width: 58px;
    height: 58px;

    background: #ffffff;

    border-radius: 14px;

    padding: 5px;

    display: flex;

    align-items: center;

    justify-content: center;

    box-shadow:
        0 5px 15px rgba(0,0,0,.15);

}


.brand-logo img {

    width: 100%;
    height: 100%;

    object-fit: contain;

}


.brand-text h3 {

    margin: 0;

    font-size: 23px;

    font-weight: 800;

    letter-spacing: .5px;

}


.brand-text span {

    display: block;

    margin-top: 2px;

    color: #a7f3d0;

    font-size: 12px;

}


/* NAVIGATION */

.sidebar-nav {

    padding: 18px 12px 25px;

}


.nav-section-title {

    font-size: 10px;

    font-weight: 800;

    letter-spacing: 1.5px;

    color: #6ee7b7;

    padding:

        16px 13px 7px;

}


/* NAV ITEM */

.nav-item {

    display: flex;

    align-items: center;

    gap: 13px;

    padding: 12px 13px;

    margin: 3px 0;

    border-radius: 10px;

    color: #d1fae5;

    text-decoration: none;

    font-size: 14px;

    font-weight: 500;

    transition: all .2s ease;

}


.nav-item i {

    width: 21px;

    text-align: center;

    font-size: 16px;

}


.nav-item:hover {

    background:
        rgba(255,255,255,.10);

    color: #ffffff;

    transform:
        translateX(3px);

}


/* ACTIVE */

.nav-item.active {

    background:
        linear-gradient(
            90deg,
            #10b981,
            #059669
        );

    color: #ffffff;

    font-weight: 700;

    box-shadow:
        0 5px 15px rgba(16,185,129,.20);

}


.nav-item.active i {

    color: #ffffff;

}


/* LOGOUT */

.logout-item {

    margin-top: 12px;

    color: #fecaca;

    border-top:
        1px solid rgba(255,255,255,.08);

    border-radius: 10px;

    padding-top: 14px;

}


.logout-item:hover {

    background:
        rgba(220,53,69,.15);

    color: #ffffff;

}


/* SCROLLBAR */

.sidebar::-webkit-scrollbar {

    width: 5px;

}

.sidebar::-webkit-scrollbar-thumb {

    background:
        rgba(255,255,255,.20);

    border-radius: 10px;

}


/* MOBILE */

@media (max-width: 768px) {

    .sidebar {

        width: 220px;

    }

}

</style>


<script>

/*
|--------------------------------------------------------------------------
| ACTIVE SIDEBAR LINK
|--------------------------------------------------------------------------
*/

document.addEventListener(
    "DOMContentLoaded",
    function () {

        const currentPath =
            window.location.pathname;

        const links =
            document.querySelectorAll(
                ".sidebar-nav .nav-item"
            );

        links.forEach(function (link) {

            const href =
                link.getAttribute("href");

            if (!href) return;

            const linkPath =
                new URL(
                    href,
                    window.location.origin
                ).pathname;

            if (
                currentPath === linkPath ||
                (
                    linkPath !== "/" &&
                    currentPath.startsWith(
                        linkPath
                    )
                )
            ) {

                link.classList.add("active");

            }

        });

    }
);

</script>
```

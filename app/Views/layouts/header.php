<!DOCTYPE html>
<html lang="en">

<style>
/* Keep the sidebar blue and stationary */
html, body {
    height: 100%;
    margin: 0;
}

/* Main SB Admin 2 wrapper */
#wrapper {
    height: 100vh;
    overflow: hidden;
}

/* Fixed-height sidebar */
#wrapper .sidebar {
    height: 100vh;
    min-height: 100vh;
    overflow-y: auto;
    overflow-x: hidden;
    flex-shrink: 0;
}

/* Keep the blue gradient covering the sidebar */
#wrapper .sidebar.bg-gradient-primary {
    background: linear-gradient(
        180deg,
        #4e73df 0%,
        #224abe 100%
    ) !important;
    background-attachment: fixed;
}

/* Main content scrolls independently */
#content-wrapper {
    height: 100vh;
    overflow-y: auto;
    overflow-x: hidden;
}

/* Optional: cleaner sidebar scrollbar */
#wrapper .sidebar::-webkit-scrollbar {
    width: 5px;
}

#wrapper .sidebar::-webkit-scrollbar-thumb {
    background: rgba(255, 255, 255, 0.3);
    border-radius: 10px;
}
</style>

<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, initial-scale=1">

    <title><?= esc($title ?? 'Retail POS System') ?></title>

    <!-- SB Admin 2 CSS -->
    <link href="<?= base_url('assets/sb-admin-2/vendor/fontawesome-free/css/all.min.css') ?>"
          rel="stylesheet">

    <link href="<?= base_url('assets/sb-admin-2/css/sb-admin-2.min.css') ?>"
          rel="stylesheet">
    <?php $posMinimal = in_array(service('uri')->getSegment(1), ['products', 'customers', 'users', 'sales', 'about'], true); ?>
    <?php if ($posMinimal): ?>
    <link href="<?= base_url('assets/css/pos-minimal.css') ?>" rel="stylesheet">
    <?php endif; ?>
</head>

<body id="page-top" class="<?= $posMinimal ? 'pos-minimal' : '' ?>">

<div id="wrapper">

    <?= view('layouts/sidebar') ?>

    <div id="content-wrapper" class="d-flex flex-column">
        <div id="content">

            <!-- Top Navigation -->
             <?php
                $currentUser = null;

                $userId = (int) session()->get('user_id');

                if ($userId > 0) {
                    $currentUser = (new \App\Models\UserModel())->find($userId);
                }
                ?>
            <nav class="navbar navbar-expand navbar-light bg-white topbar mb-4 static-top shadow">

                <span class="font-weight-bold text-gray-800">
                    Retail POS System
                </span>

                <ul class="navbar-nav ml-auto">
                    <li class="nav-item d-flex align-items-center mr-3">

                        <div class="text-right">

                            <div class="font-weight-bold text-gray-800 small">
                                <?= esc($currentUser['full_name'] ?? session()->get('username') ?? '') ?>
                            </div>

                            <div class="text-gray-600 small">
                                <?= esc(session()->get('username') ?? '') ?>
                                &middot;
                                <?= esc(session()->get('role') ?? '') ?>
                            </div>

                        </div>

                    </li>

                    <li class="nav-item d-flex align-items-center">
                        <form action="<?= site_url('logout') ?>"
                              method="post">
                            <?= csrf_field() ?>

                            <button type="submit"
                                    class="btn btn-danger btn-sm">
                                Logout
                            </button>
                        </form>
                    </li>
                </ul>

            </nav>

            <!-- Main Page Content -->
            <div class="container-fluid">

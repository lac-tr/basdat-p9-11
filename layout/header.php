<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$pageTitle = $pageTitle ?? "Dashboard";

$flashMessage = $_SESSION['flash_message'] ?? null;
$flashType = $_SESSION['flash_type'] ?? 'success';

unset($_SESSION['flash_message'], $_SESSION['flash_type']);
?>


<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($pageTitle) ?> | Lost & Found IPB</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css"
          rel="stylesheet">
          

    <style>
        body {
            background-color: #f5f7fb;
            font-family: 'Segoe UI', sans-serif;
            color: #26334d;
        }

        .sidebar {
            width: 250px;
            height: 100vh;
            background: #ffffff;
            border-right: 1px solid #e9edf4;
            position: fixed;
            top: 0;
            left: 0;
            padding: 25px 18px;

            display: flex;
            flex-direction: column;
        }

        .brand {
            font-size: 20px;
            font-weight: 700;
            color: #2563eb;
            margin-bottom: 35px;
        }

        .nav-link {
            color: #64748b;
            padding: 12px 15px;
            border-radius: 10px;
            margin-bottom: 7px;
            font-weight: 500;
        }

        .nav-link:hover,
        .nav-link.active {
            background-color: #eff6ff;
            color: #2563eb;
        }

        .nav-link i {
            margin-right: 10px;
        }

        .main-content {
            margin-left: 250px;
            padding: 30px;
        }

        .topbar {
            background: white;
            padding: 16px 22px;
            border-radius: 14px;
            margin-bottom: 30px;
            border: 1px solid #e9edf4;
        }

        .stat-card {
            background: white;
            border: 1px solid #e9edf4;
            border-radius: 14px;
            padding: 22px;
            height: 100%;
        }

        .stat-icon {
            width: 45px;
            height: 45px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 12px;
            font-size: 21px;
        }

        .content-card {
            background: white;
            border: 1px solid #e9edf4;
            border-radius: 14px;
            padding: 22px;
        }

        .table th {
            color: #64748b;
            font-weight: 600;
            font-size: 13px;
            background: #f8fafc;
        }

        .table td {
            vertical-align: middle;
            font-size: 14px;
            padding: 14px 12px;
        }

        @media (max-width: 768px) {
            .sidebar {
                position: relative;
                width: 100%;
                min-height: auto;
            }

            .main-content {
                margin-left: 0;
                padding: 18px;
            }
        }
    </style>
</head>

<body>

<div class="sidebar">
    <div class="brand">
        <i class="bi bi-search"></i>
        Lost & Found
        <small class="d-block text-secondary fw-normal" style="font-size: 12px;">
            IPB University
        </small>
    </div>

    <small class="text-secondary fw-semibold px-3">
        MENU UTAMA
    </small>


    <nav class="nav flex-column mt-3">
        <a href="/lost_and_found/index.php" class="nav-link <?= ($activePage == 'dashboard') ? 'active' : '' ?>">
            <i class="bi bi-grid"></i> Dashboard
        </a>

        <a href="/lost_and_found/item/index.php" class="nav-link <?= ($activePage == 'item') ? 'active' : '' ?>">
            <i class="bi bi-box-seam"></i> Barang Temuan
        </a>

        <a href="/lost_and_found/report/index.php" class="nav-link <?= ($activePage == 'report') ? 'active' : '' ?>">
            <i class="bi bi-clipboard-check"></i> Laporan Penemuan
        </a>

        <a href="/lost_and_found/claim/index.php" class="nav-link <?= ($activePage == 'claim') ? 'active' : '' ?>">
            <i class="bi bi-clipboard2-check"></i> Claims
        </a>
    </nav>

    <div class="mt-auto px-3 text-secondary" style="font-size: 12px;">
        Lost & Found IPB © 2026
    </div>
</div>

<div class="main-content">

    <?php if ($flashMessage): ?>
        <div class="alert alert-<?= htmlspecialchars($flashType) ?> alert-dismissible fade show"
             role="alert">
            <?= htmlspecialchars($flashMessage) ?>

            <button type="button" class="btn-close"
                    data-bs-dismiss="alert"
                    aria-label="Close"></button>
        </div>
    <?php endif; ?>

    <div class="topbar d-flex justify-content-between align-items-center">
        <div>
            <h5 class="mb-1 fw-bold">
                <?= htmlspecialchars($pageTitle) ?>
            </h5>
            <small class="text-secondary">
                Sistem Informasi Barang Temuan IPB
            </small>
        </div>

        <div class="text-end">
            <i class="bi bi-person-circle fs-4 text-primary"></i>
            <span class="ms-2 fw-semibold">Admin</span>
        </div>
    </div>

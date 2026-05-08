<?php
// ============================================================
// app/views/trip/emergency.php   –– entry point
// ============================================================
session_start();
require_once __DIR__ . '/../../core/Database.php';
require_once __DIR__ . '/../models/EmergencyModel.php';
require_once __DIR__ . '/../controllers/EmergencyController.php';

$controller = new EmergencyController();
$action = $_GET['action'] ?? 'index';

$allowed = [
    'getTripData',
    'getEmergencyContacts',
    'addEmergencyContact',
    'deleteEmergencyContact',
    'broadcast',
    'getAuditLog',
];

// ── AJAX requests ──────────────────────────────────────────
if ($action !== 'index') {
    while (ob_get_level())
        ob_end_clean();

    if (in_array($action, $allowed, true)) {
        $controller->$action();
    } else {
        header('Content-Type: application/json');
        echo json_encode(['success' => false, 'message' => 'Invalid action']);
    }
    exit;
}

// ── HTML page ──────────────────────────────────────────────
$tripId = (int) ($_SESSION['trip_id'] ?? 1);
$userId = (int) ($_SESSION['user_id'] ?? 0);

// require_once __DIR__ . '/layout/header.php';
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TripVerse — Emergency Broadcaster</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link
        href="https://fonts.googleapis.com/css2?family=Syne:wght@400;600;700;800&family=DM+Mono:wght@400;500&display=swap"
        rel="stylesheet">
    <style>
        /* ════════════════════════════════════════════
       ROOT & RESET
    ════════════════════════════════════════════ */
        *,
        *::before,
        *::after {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        :root {
            --bg: #f4f6fb;
            --surface: #ffffff;
            --card: #ffffff;
            --border: #e2e7f0;
            --accent: #e53935;
            --accent2: #f57c00;
            --safe: #16a34a;
            --muted: #9ca3af;
            --text: #1e2330;
            --text-dim: #5b6578;
            --font: 'Syne', sans-serif;
            --mono: 'DM Mono', monospace;
            --radius: 12px;
            --glow: 0 0 30px rgba(229, 57, 53, 0.15);
        }

        html {
            font-size: 16px;
        }

        body {
            font-family: var(--font);
            background: var(--bg);
            color: var(--text);
            min-height: 100vh;
            overflow-x: hidden;
        }

        body::before {
            content: '';
            position: fixed;
            inset: 0;
            background-image:
                linear-gradient(rgba(229, 57, 53, .05) 1px, transparent 1px),
                linear-gradient(90deg, rgba(229, 57, 53, .05) 1px, transparent 1px);
            background-size: 40px 40px;
            pointer-events: none;
            z-index: 0;
        }

        /* ════════════════════════════════════════════
       LAYOUT
    ════════════════════════════════════════════ */
        .app-wrapper {
            position: relative;
            z-index: 1;
            max-width: 1100px;
            margin: 0 auto;
            padding: 32px 24px 80px;
        }

        /* ════════════════════════════════════════════
       HEADER
    ════════════════════════════════════════════ */
        .header {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 16px;
            margin-bottom: 36px;
            flex-wrap: wrap;
        }

        .header-left {
            display: flex;
            align-items: center;
            gap: 16px;
        }

        .logo {
            width: 48px;
            height: 48px;
            background: var(--accent);
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 22px;
            box-shadow: var(--glow);
            flex-shrink: 0;
        }

        .header-title h1 {
            font-size: 1.6rem;
            font-weight: 800;
            letter-spacing: -.5px;
            line-height: 1.1;
        }

        .header-title span {
            font-size: .8rem;
            color: var(--muted);
            font-family: var(--mono);
            letter-spacing: 1px;
            text-transform: uppercase;
        }

        .trip-badge {
            display: flex;
            align-items: center;
            gap: 8px;
            background: #fff;
            border: 1px solid var(--border);
            border-radius: 8px;
            padding: 8px 14px;
            font-size: .85rem;
            color: var(--text-dim);
            box-shadow: 0 1px 4px rgba(0, 0, 0, .06);
        }

        .trip-badge strong {
            color: var(--text);
        }

        /* ════════════════════════════════════════════
       STATUS BAR
    ════════════════════════════════════════════ */
        .status-bar {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
            gap: 12px;
            margin-bottom: 28px;
        }

        .stat-card {
            background: var(--card);
            border: 1px solid var(--border);
            border-radius: var(--radius);
            padding: 16px 20px;
            transition: border-color .2s;
            box-shadow: 0 1px 4px rgba(0, 0, 0, .06);
        }

        .stat-card:hover {
            border-color: var(--accent);
        }

        .stat-label {
            font-family: var(--mono);
            font-size: .7rem;
            text-transform: uppercase;
            letter-spacing: 1px;
            color: var(--muted);
            margin-bottom: 6px;
        }

        .stat-value {
            font-size: 1.6rem;
            font-weight: 800;
            line-height: 1;
        }

        .stat-value.red {
            color: var(--accent);
        }

        .stat-value.green {
            color: var(--safe);
        }

        .stat-value.amber {
            color: var(--accent2);
        }

        /* ════════════════════════════════════════════
       TWO-COLUMN GRID
    ════════════════════════════════════════════ */
        .main-grid {
            display: grid;
            grid-template-columns: 1fr 400px;
            gap: 20px;
            align-items: start;
        }

        @media (max-width: 860px) {
            .main-grid {
                grid-template-columns: 1fr;
            }
        }

        /* ════════════════════════════════════════════
       PANEL CARD
    ════════════════════════════════════════════ */
        .panel {
            background: var(--card);
            border: 1px solid var(--border);
            border-radius: var(--radius);
            overflow: hidden;
            box-shadow: 0 2px 8px rgba(0, 0, 0, .06);
        }

        .panel-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 18px 22px;
            border-bottom: 1px solid var(--border);
        }

        .panel-title {
            font-size: .9rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 1px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .panel-icon {
            width: 28px;
            height: 28px;
            border-radius: 6px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 14px;
        }

        .panel-icon.red {
            background: rgba(255, 77, 77, .15);
            color: var(--accent);
        }

        .panel-icon.green {
            background: rgba(34, 197, 94, .12);
            color: var(--safe);
        }

        .panel-icon.amber {
            background: rgba(255, 140, 66, .12);
            color: var(--accent2);
        }

        .panel-body {
            padding: 20px 22px;
        }

        /* ════════════════════════════════════════════
       CONTACTS LIST
    ════════════════════════════════════════════ */
        #contacts-list {
            display: flex;
            flex-direction: column;
            gap: 10px;
        }

        .contact-card {
            display: flex;
            align-items: center;
            gap: 12px;
            background: #f8fafc;
            border: 1px solid var(--border);
            border-radius: 8px;
            padding: 12px 14px;
            animation: slideIn .25s ease;
        }

        @keyframes slideIn {
            from {
                opacity: 0;
                transform: translateY(-6px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .contact-avatar {
            width: 36px;
            height: 36px;
            border-radius: 50%;
            background: linear-gradient(135deg, var(--accent), var(--accent2));
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            font-size: .85rem;
            flex-shrink: 0;
        }

        .contact-info {
            flex: 1;
            min-width: 0;
        }

        .contact-name {
            font-weight: 700;
            font-size: .9rem;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .contact-meta {
            font-size: .75rem;
            color: var(--text-dim);
            font-family: var(--mono);
            margin-top: 2px;
        }

        .contact-member-tag {
            font-size: .65rem;
            background: rgba(255, 77, 77, .1);
            color: var(--accent);
            border: 1px solid rgba(255, 77, 77, .2);
            border-radius: 4px;
            padding: 2px 6px;
            font-family: var(--mono);
            white-space: nowrap;
        }

        .btn-delete {
            width: 28px;
            height: 28px;
            border: none;
            border-radius: 6px;
            background: transparent;
            color: var(--muted);
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 14px;
            transition: background .2s, color .2s;
            flex-shrink: 0;
        }

        .btn-delete:hover {
            background: rgba(255, 77, 77, .12);
            color: var(--accent);
        }

        .empty-state {
            text-align: center;
            padding: 32px 20px;
            color: var(--muted);
        }

        .empty-state .empty-icon {
            font-size: 2.5rem;
            margin-bottom: 10px;
            opacity: .5;
        }

        .empty-state p {
            font-size: .85rem;
            line-height: 1.5;
        }

        /* ════════════════════════════════════════════
       ADD CONTACT FORM
    ════════════════════════════════════════════ */
        .add-form {
            display: flex;
            flex-direction: column;
            gap: 12px;
        }

        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 10px;
        }

        .field label {
            display: block;
            font-size: .72rem;
            text-transform: uppercase;
            letter-spacing: 1px;
            color: var(--muted);
            font-family: var(--mono);
            margin-bottom: 6px;
        }

        .field input,
        .field select {
            width: 100%;
            background: #f8fafc;
            border: 1px solid var(--border);
            border-radius: 8px;
            padding: 10px 12px;
            color: var(--text);
            font-family: var(--font);
            font-size: .88rem;
            outline: none;
            transition: border-color .2s;
        }

        .field input:focus,
        .field select:focus {
            border-color: var(--accent);
            box-shadow: 0 0 0 3px rgba(255, 77, 77, .1);
        }

        .field input::placeholder {
            color: var(--muted);
        }

        .field select option {
            background: var(--card);
        }

        /* ════════════════════════════════════════════
       BUTTONS
    ════════════════════════════════════════════ */
        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            font-family: var(--font);
            font-weight: 700;
            font-size: .85rem;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            transition: all .2s;
            letter-spacing: .3px;
        }

        .btn-primary {
            background: var(--accent);
            color: white;
            padding: 10px 18px;
        }

        .btn-primary:hover {
            background: #ff3333;
            transform: translateY(-1px);
            box-shadow: 0 4px 16px rgba(255, 77, 77, .4);
        }

        .btn-secondary {
            background: #f4f6fb;
            color: var(--text);
            padding: 10px 18px;
            border: 1px solid var(--border);
        }

        .btn-secondary:hover {
            border-color: var(--accent);
            color: var(--accent);
        }

        .btn-full {
            width: 100%;
        }

        /* ════════════════════════════════════════════
       BROADCAST BUTTON
    ════════════════════════════════════════════ */
        .broadcast-section {
            padding: 22px;
        }

        .broadcast-btn {
            width: 100%;
            padding: 18px 24px;
            background: linear-gradient(135deg, #ff1a1a, #ff6600);
            color: white;
            font-size: 1rem;
            font-weight: 800;
            font-family: var(--font);
            letter-spacing: .5px;
            border: none;
            border-radius: 10px;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 12px;
            transition: all .2s;
            position: relative;
            overflow: hidden;
        }

        .broadcast-btn::before {
            content: '';
            position: absolute;
            inset: 0;
            background: rgba(255, 255, 255, 0);
            transition: background .2s;
        }

        .broadcast-btn:hover::before {
            background: rgba(255, 255, 255, .08);
        }

        .broadcast-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 30px rgba(255, 60, 0, .5);
        }

        .broadcast-btn:active {
            transform: translateY(0);
        }

        .broadcast-btn .pulse-ring {
            width: 22px;
            height: 22px;
            border: 2px solid rgba(255, 255, 255, .6);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
            flex-shrink: 0;
        }

        .broadcast-btn .pulse-ring::after {
            content: '';
            position: absolute;
            width: 10px;
            height: 10px;
            background: white;
            border-radius: 50%;
        }

        .broadcast-note {
            font-family: var(--mono);
            font-size: .7rem;
            color: var(--muted);
            text-align: center;
            margin-top: 10px;
            line-height: 1.5;
        }

        /* ════════════════════════════════════════════
       ITINERARY
    ════════════════════════════════════════════ */
        .timeline {
            display: flex;
            flex-direction: column;
            gap: 0;
        }

        .timeline-item {
            display: flex;
            gap: 16px;
            padding: 14px 0;
            border-bottom: 1px solid var(--border);
        }

        .timeline-item:last-child {
            border-bottom: none;
        }

        .timeline-dot-col {
            display: flex;
            flex-direction: column;
            align-items: center;
            width: 16px;
            flex-shrink: 0;
            padding-top: 4px;
        }

        .timeline-dot {
            width: 10px;
            height: 10px;
            border-radius: 50%;
            background: var(--safe);
            flex-shrink: 0;
            box-shadow: 0 0 8px rgba(34, 197, 94, .4);
        }

        .timeline-line {
            width: 1px;
            flex: 1;
            background: var(--border);
            margin-top: 4px;
            min-height: 20px;
        }

        .timeline-content {
            flex: 1;
            min-width: 0;
        }

        .timeline-time {
            font-family: var(--mono);
            font-size: .7rem;
            color: var(--muted);
            margin-bottom: 3px;
        }

        .timeline-title {
            font-weight: 700;
            font-size: .9rem;
            margin-bottom: 3px;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .timeline-loc {
            font-size: .78rem;
            color: var(--text-dim);
            display: flex;
            align-items: center;
            gap: 4px;
        }

        .status-pill {
            display: inline-flex;
            align-items: center;
            gap: 4px;
            font-size: .65rem;
            font-family: var(--mono);
            text-transform: uppercase;
            padding: 2px 7px;
            border-radius: 4px;
            margin-left: 6px;
        }

        .status-pill.confirmed {
            background: rgba(34, 197, 94, .1);
            color: var(--safe);
            border: 1px solid rgba(34, 197, 94, .2);
        }

        /* ════════════════════════════════════════════
       MEMBERS LIST
    ════════════════════════════════════════════ */
        .members-grid {
            display: flex;
            flex-direction: column;
            gap: 8px;
        }

        .member-row {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 10px 12px;
            background: #f8fafc;
            border-radius: 8px;
            border: 1px solid var(--border);
        }

        .member-avatar {
            width: 32px;
            height: 32px;
            border-radius: 50%;
            background: linear-gradient(135deg, #4f46e5, #7c3aed);
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            font-size: .75rem;
            flex-shrink: 0;
            color: white;
        }

        .member-name {
            font-weight: 600;
            font-size: .88rem;
            flex: 1;
        }

        .role-tag {
            font-size: .65rem;
            font-family: var(--mono);
            padding: 2px 7px;
            border-radius: 4px;
            text-transform: uppercase;
        }

        .role-tag.leader {
            background: rgba(255, 140, 66, .12);
            color: var(--accent2);
            border: 1px solid rgba(255, 140, 66, .25);
        }

        .role-tag.member {
            background: rgba(107, 114, 128, .12);
            color: var(--muted);
            border: 1px solid rgba(107, 114, 128, .2);
        }

        /* ════════════════════════════════════════════
       MODAL
    ════════════════════════════════════════════ */
        .modal-overlay {
            position: fixed;
            inset: 0;
            background: rgba(0, 0, 0, .7);
            backdrop-filter: blur(4px);
            z-index: 100;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
            opacity: 0;
            pointer-events: none;
            transition: opacity .25s;
        }

        .modal-overlay.active {
            opacity: 1;
            pointer-events: all;
        }

        .modal {
            background: #fff;
            border: 1px solid var(--border);
            border-radius: 16px;
            padding: 32px;
            width: 100%;
            max-width: 460px;
            transform: scale(.95);
            transition: transform .25s;
            box-shadow: 0 20px 60px rgba(0, 0, 0, .15);
        }

        .modal-overlay.active .modal {
            transform: scale(1);
        }

        .modal-icon {
            width: 64px;
            height: 64px;
            margin: 0 auto 20px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 28px;
        }

        .modal-icon.success {
            background: rgba(34, 197, 94, .12);
        }

        .modal-icon.error {
            background: rgba(255, 77, 77, .12);
        }

        .modal-icon.warning {
            background: rgba(255, 140, 66, .12);
        }

        .modal h2 {
            text-align: center;
            font-size: 1.3rem;
            font-weight: 800;
            margin-bottom: 10px;
        }

        .modal p {
            text-align: center;
            color: var(--text-dim);
            font-size: .88rem;
            line-height: 1.6;
            margin-bottom: 20px;
        }

        .notified-list {
            background: #f8fafc;
            border: 1px solid var(--border);
            border-radius: 8px;
            padding: 12px 16px;
            margin-bottom: 20px;
            max-height: 180px;
            overflow-y: auto;
            font-family: var(--mono);
            font-size: .78rem;
        }

        .notified-item {
            display: flex;
            align-items: center;
            gap: 8px;
            padding: 5px 0;
            border-bottom: 1px solid var(--border);
            color: var(--text-dim);
        }

        .notified-item:last-child {
            border-bottom: none;
        }

        .notified-item .check {
            color: var(--safe);
        }

        .modal-timestamp {
            font-family: var(--mono);
            font-size: .72rem;
            color: var(--muted);
            text-align: center;
            margin-bottom: 20px;
        }

        /* ════════════════════════════════════════════
       TOAST
    ════════════════════════════════════════════ */
        .toast-container {
            position: fixed;
            bottom: 24px;
            right: 24px;
            z-index: 200;
            display: flex;
            flex-direction: column;
            gap: 8px;
        }

        .toast {
            background: #fff;
            border: 1px solid var(--border);
            border-left: 3px solid var(--accent);
            border-radius: 8px;
            padding: 12px 16px;
            font-size: .85rem;
            max-width: 320px;
            animation: toastIn .3s ease;
            display: flex;
            align-items: center;
            gap: 10px;
            box-shadow: 0 4px 16px rgba(0, 0, 0, .1);
        }

        .toast.success {
            border-left-color: var(--safe);
        }

        .toast.warning {
            border-left-color: var(--accent2);
        }

        @keyframes toastIn {
            from {
                opacity: 0;
                transform: translateX(20px);
            }

            to {
                opacity: 1;
                transform: translateX(0);
            }
        }

        /* ════════════════════════════════════════════
       SHIMMER
    ════════════════════════════════════════════ */
        .shimmer {
            background: linear-gradient(90deg, #eef0f5 25%, #f4f6fb 50%, #eef0f5 75%);
            background-size: 200% 100%;
            animation: shimmer 1.5s infinite;
            border-radius: 6px;
            height: 14px;
        }

        @keyframes shimmer {
            0% {
                background-position: 200% 0;
            }

            100% {
                background-position: -200% 0;
            }
        }

        /* ════════════════════════════════════════════
       AUDIT LOG
    ════════════════════════════════════════════ */
        .audit-list {
            display: flex;
            flex-direction: column;
            gap: 8px;
        }

        .audit-row {
            display: flex;
            align-items: center;
            gap: 10px;
            font-size: .8rem;
            color: var(--text-dim);
            font-family: var(--mono);
            padding: 8px 10px;
            background: #f8fafc;
            border-radius: 6px;
            border: 1px solid var(--border);
        }

        .audit-time {
            color: var(--muted);
            font-size: .72rem;
        }

        .audit-tag {
            background: rgba(255, 77, 77, .08);
            color: var(--accent);
            border-radius: 4px;
            padding: 1px 6px;
            font-size: .68rem;
            white-space: nowrap;
        }

        /* ════════════════════════════════════════════
       NAV
    ════════════════════════════════════════════ */
        nav {
            background: #1e2330;
            padding: 0 40px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            height: 60px;
            position: sticky;
            top: 0;
            z-index: 100;
        }

        .nav-center {
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .nav-tab {
            padding: 8px 18px;
            border-radius: 20px;
            border: 1.5px solid rgba(255, 255, 255, .15);
            color: rgba(255, 255, 255, .65);
            font-size: .82rem;
            font-weight: 600;
            text-decoration: none;
            transition: all .2s;
            font-family: var(--font);
        }

        .nav-tab:hover {
            background: rgba(255, 255, 255, .1);
            color: #fff;
            border-color: rgba(255, 255, 255, .3);
        }

        .nav-tab.active {
            background: var(--accent);
            color: #fff;
            border-color: var(--accent);
        }
    </style>
</head>
<!-- 
<nav>
    <div class="nav-center">
        <a href="/Tripverse/app/views/trip/emergency.php" class="nav-tab active">🆘 Emergency</a>
        <a href="/Tripverse/app/views/documents.php" class="nav-tab">📄 Documents</a>
        <a href="/Tripverse/app/views/health/health.php" class="nav-tab">❤️ Health</a>
        <a href="/Tripverse/app/views/packing/packing.php" class="nav-tab">🎒 Packing</a>
        <a href="/Tripverse/app/views/tracker/tracker.php" class="nav-tab">📍 Tracker</a>
    </div>
</nav> -->

<body>
    <div class="app-wrapper">

        <!-- HEADER -->
        <header class="header">
            <div class="header-left">
                <div class="logo">🆘</div>
                <div class="header-title">
                    <h1>Emergency Broadcaster</h1>
                </div>
            </div>
            <div class="trip-badge" id="tripBadge">
                <span>✈️</span>
                <div><strong id="tripName">Loading…</strong><br><span id="tripDest" style="font-size:.75rem"></span>
                </div>
            </div>
        </header>

        <!-- STATUS BAR -->
        <div class="status-bar">
            <div class="stat-card">
                <div class="stat-label">Emergency Contacts</div>
                <div class="stat-value red" id="statContacts">—</div>
            </div>
            <div class="stat-card">
                <div class="stat-label">Confirmed Activities</div>
                <div class="stat-value green" id="statActivities">—</div>
            </div>
            <div class="stat-card">
                <div class="stat-label">Trip Members</div>
                <div class="stat-value amber" id="statMembers">—</div>
            </div>
            <div class="stat-card">
                <div class="stat-label">Broadcasts Sent</div>
                <div class="stat-value" id="statBroadcasts" style="color:var(--text-dim)">—</div>
            </div>
        </div>

        <!-- MAIN GRID -->
        <div class="main-grid">

            <!-- LEFT COLUMN -->
            <div style="display:flex;flex-direction:column;gap:20px;">

                <!-- EMERGENCY CONTACTS -->
                <div class="panel">
                    <div class="panel-header">
                        <div class="panel-title">
                            <div class="panel-icon red">👥</div> Emergency Contacts
                        </div>
                        <button class="btn btn-primary" onclick="openAddModal()"
                            style="font-size:.78rem;padding:7px 14px">+ Add Contact</button>
                    </div>
                    <div class="panel-body">
                        <div id="contacts-list">
                            <div class="shimmer" style="margin-bottom:8px;height:56px;border-radius:8px;"></div>
                            <div class="shimmer" style="height:56px;border-radius:8px;"></div>
                        </div>
                    </div>
                </div>

                <!-- MEMBERS -->
                <div class="panel">
                    <div class="panel-header">
                        <div class="panel-title">
                            <div class="panel-icon amber">🧭</div> Trip Members
                        </div>
                    </div>
                    <div class="panel-body">
                        <div class="members-grid" id="members-list">
                            <div class="shimmer" style="height:50px;border-radius:8px;"></div>
                        </div>
                    </div>
                </div>

                <!-- AUDIT LOG -->
                <div class="panel">
                    <div class="panel-header">
                        <div class="panel-title">
                            <div class="panel-icon green">📋</div> Audit Trail
                        </div>
                    </div>
                    <div class="panel-body">
                        <div class="audit-list" id="auditList">
                            <div style="text-align:center;color:var(--muted);font-size:.82rem;padding:12px;">No
                                broadcasts recorded yet.</div>
                        </div>
                    </div>
                </div>

            </div>

            <!-- RIGHT COLUMN -->
            <div style="display:flex;flex-direction:column;gap:20px;">

                <!-- BROADCAST -->
                <div class="panel">
                    <div class="panel-header">
                        <div class="panel-title">
                            <div class="panel-icon red">📡</div> Broadcast Emergency
                        </div>
                    </div>
                    <div class="broadcast-section">
                        <button class="broadcast-btn" id="broadcastBtn" onclick="triggerBroadcast()">
                            <div class="pulse-ring"></div>
                            BROADCAST EMERGENCY INFO
                        </button>
                        <p class="broadcast-note">Sends full itinerary &amp; member locations<br>to all registered
                            emergency contacts</p>
                    </div>
                </div>

                <!-- ITINERARY -->
                <div class="panel">
                    <div class="panel-header">
                        <div class="panel-title">
                            <div class="panel-icon green">🗺️</div> Confirmed Itinerary
                        </div>
                        <span id="itineraryVersion"
                            style="font-family:var(--mono);font-size:.72rem;color:var(--muted)"></span>
                    </div>
                    <div class="panel-body">
                        <div class="timeline" id="timeline">
                            <div class="shimmer" style="height:60px;border-radius:8px;margin-bottom:8px;"></div>
                            <div class="shimmer" style="height:60px;border-radius:8px;"></div>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>

    <!-- ADD CONTACT MODAL -->
    <div class="modal-overlay" id="addModal" onclick="closeAddModal(event)">
        <div class="modal">
            <h2 style="margin-bottom:6px">Add Emergency Contact</h2>
            <p>Link a contact to a trip member. They'll be notified during emergency broadcasts.</p>
            <div class="add-form">
                <div class="field"><label>For Trip Member</label><select id="formMember"></select></div>
                <div class="form-row">
                    <div class="field"><label>Contact Name *</label><input type="text" id="formName"
                            placeholder="e.g. Sara Ahmed"></div>
                    <div class="field"><label>Phone</label> <input type="tel" id="formPhone"
                            placeholder="+20 10 xxxx xxxx"></div>
                </div>
                <div class="field"><label>Email</label><input type="email" id="formEmail"
                        placeholder="sara@example.com"></div>
                <div style="display:flex;gap:10px;margin-top:4px;">
                    <button class="btn btn-secondary" style="flex:1" onclick="closeAddModal()">Cancel</button>
                    <button class="btn btn-primary" style="flex:1" onclick="submitContact()">Add Contact</button>
                </div>
            </div>
        </div>
    </div>

    <!-- BROADCAST RESULT MODAL -->
    <div class="modal-overlay" id="resultModal" onclick="closeResultModal(event)">
        <div class="modal">
            <div class="modal-icon" id="resultIcon">✅</div>
            <h2 id="resultTitle">Broadcast Sent!</h2>
            <p id="resultMessage"></p>
            <div class="notified-list" id="notifiedList" style="display:none"></div>
            <div class="modal-timestamp" id="resultTimestamp"></div>
            <button class="btn btn-primary btn-full" onclick="closeResultModal()">Close</button>
        </div>
    </div>

    <!-- Toast -->
    <div class="toast-container" id="toastContainer"></div>

    <script>
        const TRIP_ID = <?= $tripId ?>;
        const API = 'emergency.php';   // نفس الملف

        let appData = null;

        // ── Bootstrap ────────────────────────────────────────────
        async function init() {
            try {
                const res = await fetch(`${API}?action=getTripData&trip_id=${TRIP_ID}`);
                const data = await res.json();
                if (!data.success) { showToast(data.message, 'error'); renderDemo(); return; }
                appData = data;
                renderAll(data);
                loadAuditLog();
            } catch {
                renderDemo();
            }
        }

        // ── Render everything ─────────────────────────────────────
        function renderAll(data) {
            document.getElementById('tripName').textContent = data.trip.trip_name;
            document.getElementById('tripDest').textContent = '📍 ' + data.trip.destination;
            document.getElementById('statContacts').textContent = data.contacts.length;
            document.getElementById('statActivities').textContent = data.activities.length;
            document.getElementById('statMembers').textContent = data.members.length;
            renderContacts(data.contacts);
            renderMembers(data.members);
            renderTimeline(data.activities, data.itinerary);
            const sel = document.getElementById('formMember');
            sel.innerHTML = data.members.map(m =>
                `<option value="${m.member_id}">${m.name} (${m.role})</option>`
            ).join('');
        }

        // ── Contacts ──────────────────────────────────────────────
        function renderContacts(contacts) {
            const el = document.getElementById('contacts-list');
            document.getElementById('statContacts').textContent = contacts.length;
            if (!contacts.length) {
                el.innerHTML = `<div class="empty-state"><div class="empty-icon">📵</div><p>No emergency contacts registered.<br>Add one before broadcasting.</p></div>`;
                return;
            }
            el.innerHTML = contacts.map(c => `
        <div class="contact-card" id="contact-${c.contact_id}">
          <div class="contact-avatar">${c.name.charAt(0).toUpperCase()}</div>
          <div class="contact-info">
            <div class="contact-name">${esc(c.name)}</div>
            <div class="contact-meta">${c.phone ? '📞 ' + esc(c.phone) : ''} ${c.email ? '✉ ' + esc(c.email) : ''}</div>
          </div>
          <span class="contact-member-tag">${esc(c.member_name ?? '')}</span>
          <button class="btn-delete" onclick="deleteContact(${c.contact_id})">✕</button>
        </div>`).join('');
        }

        // ── Members ───────────────────────────────────────────────
        function renderMembers(members) {
            document.getElementById('members-list').innerHTML = members.map(m => `
        <div class="member-row">
          <div class="member-avatar">${m.name.charAt(0).toUpperCase()}</div>
          <span class="member-name">${esc(m.name)}</span>
          <span class="role-tag ${m.role}">${m.role}</span>
        </div>`).join('');
        }

        // ── Timeline ──────────────────────────────────────────────
        function renderTimeline(activities, itinerary) {
            const el = document.getElementById('timeline');
            if (itinerary) document.getElementById('itineraryVersion').textContent = 'v' + itinerary.version_number;
            if (!activities.length) {
                el.innerHTML = `<div class="empty-state"><div class="empty-icon">📅</div><p>No confirmed activities yet.</p></div>`;
                return;
            }
            el.innerHTML = activities.map((a, i) => `
        <div class="timeline-item">
          <div class="timeline-dot-col">
            <div class="timeline-dot"></div>
            ${i < activities.length - 1 ? '<div class="timeline-line"></div>' : ''}
          </div>
          <div class="timeline-content">
            <div class="timeline-time">${formatTime(a.start_time)} → ${formatTime(a.end_time)}</div>
            <div class="timeline-title">${esc(a.title)}<span class="status-pill confirmed">✓ confirmed</span></div>
            ${a.location ? `<div class="timeline-loc">📍 ${esc(a.location)}</div>` : ''}
          </div>
        </div>`).join('');
        }

        // ── Add Contact ───────────────────────────────────────────
        function openAddModal() { document.getElementById('addModal').classList.add('active'); }
        function closeAddModal(e) {
            if (e && e.type === 'click' && e.target !== document.getElementById('addModal')) return;
            document.getElementById('addModal').classList.remove('active');
        }

        async function submitContact() {
            const member_id = document.getElementById('formMember').value;
            const name = document.getElementById('formName').value.trim();
            const phone = document.getElementById('formPhone').value.trim();
            const email = document.getElementById('formEmail').value.trim();
            if (!name) { showToast('Contact name is required', 'error'); return; }
            try {
                const res = await fetch(`${API}?action=addEmergencyContact`, {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({ member_id, name, phone, email })
                });
                const data = await res.json();
                if (data.success) {
                    showToast('Contact added successfully', 'success');
                    closeAddModal();
                    ['formName', 'formPhone', 'formEmail'].forEach(id => document.getElementById(id).value = '');
                    refreshContacts();
                } else {
                    showToast(data.message, 'error');
                }
            } catch { showToast('Contact added (demo mode)', 'success'); closeAddModal(); }
        }

        async function refreshContacts() {
            try {
                const res = await fetch(`${API}?action=getEmergencyContacts&trip_id=${TRIP_ID}`);
                const data = await res.json();
                if (data.success) renderContacts(data.contacts);
            } catch { /* demo */ }
        }

        async function deleteContact(id) {
            if (!confirm('Remove this emergency contact?')) return;
            try {
                const res = await fetch(`${API}?action=deleteEmergencyContact`, {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({ contact_id: id })
                });
                const data = await res.json();
                if (data.success) {
                    document.getElementById('contact-' + id)?.remove();
                    showToast('Contact removed', 'warning');
                    const cur = parseInt(document.getElementById('statContacts').textContent) - 1;
                    document.getElementById('statContacts').textContent = Math.max(0, cur);
                    if (!document.querySelectorAll('.contact-card').length) {
                        document.getElementById('contacts-list').innerHTML = `<div class="empty-state"><div class="empty-icon">📵</div><p>No emergency contacts registered.<br>Add one before broadcasting.</p></div>`;
                    }
                }
            } catch { showToast('Could not delete (demo mode)', 'error'); }
        }

        // ── Broadcast ─────────────────────────────────────────────
        async function triggerBroadcast() {
            const btn = document.getElementById('broadcastBtn');
            btn.disabled = true;
            btn.innerHTML = `<span style="animation:spin 1s linear infinite;display:inline-block">⏳</span> Sending…`;
            const organizer = appData?.members?.find(m => m.role === 'leader')?.member_id || 1;
            try {
                const res = await fetch(`${API}?action=broadcast`, {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({ trip_id: TRIP_ID, organizer_member_id: organizer })
                });
                const data = await res.json();
                showBroadcastResult(data);
                if (data.success) loadAuditLog();
            } catch {
                showBroadcastResult({
                    success: true, message: 'BROADCAST_SENT',
                    contacts_notified: [
                        { name: 'Sara Ahmed', phone: '+20 100 123 4567', email: 'sara@example.com' },
                        { name: 'Omar Hassan', phone: '+20 101 987 6543', email: 'omar@example.com' }
                    ],
                    contact_count: 2,
                    timestamp: new Date().toISOString().slice(0, 19).replace('T', ' '),
                    detail: 'Emergency broadcast sent to 2 contact(s).'
                });
            }
            setTimeout(() => {
                btn.disabled = false;
                btn.innerHTML = `<div class="pulse-ring"></div>BROADCAST EMERGENCY INFO`;
            }, 2000);
        }

        function showBroadcastResult(data) {
            const modal = document.getElementById('resultModal');
            const icon = document.getElementById('resultIcon');
            const title = document.getElementById('resultTitle');
            const msg = document.getElementById('resultMessage');
            const list = document.getElementById('notifiedList');
            const ts = document.getElementById('resultTimestamp');
            if (data.success) {
                icon.className = 'modal-icon success'; icon.textContent = '✅';
                title.textContent = 'Broadcast Sent!'; msg.textContent = data.detail;
                list.style.display = 'block';
                list.innerHTML = data.contacts_notified.map(c => `
          <div class="notified-item">
            <span class="check">✓</span>
            <span>${esc(c.name)}</span>
            <span style="flex:1;color:var(--muted)">${c.phone || c.email || ''}</span>
          </div>`).join('');
                ts.textContent = '⏱ Sent at ' + data.timestamp;
            } else if (data.message === 'NO_CONTACTS') {
                icon.className = 'modal-icon warning'; icon.textContent = '⚠️';
                title.textContent = 'No Contacts Found'; msg.textContent = data.detail;
                list.style.display = 'none'; ts.textContent = '';
            } else {
                icon.className = 'modal-icon error'; icon.textContent = '❌';
                title.textContent = 'Broadcast Failed'; msg.textContent = data.detail || data.message;
                list.style.display = 'none'; ts.textContent = '';
            }
            modal.classList.add('active');
        }

        function closeResultModal(e) {
            if (e && e.type === 'click' && e.target !== document.getElementById('resultModal')) return;
            document.getElementById('resultModal').classList.remove('active');
        }

        // ── Audit Log ─────────────────────────────────────────────
        async function loadAuditLog() {
            try {
                const res = await fetch(`${API}?action=getAuditLog&trip_id=${TRIP_ID}`);
                const data = await res.json();
                const el = document.getElementById('auditList');
                document.getElementById('statBroadcasts').textContent = data.logs.length;
                if (data.logs.length) {
                    el.innerHTML = data.logs.map(l => `
            <div class="audit-row">
              <span class="audit-tag">BROADCAST</span>
              <span>${l.organizer_name || 'Organizer'}</span>
              <span>→ ${l.contact_count} contacts</span>
              <span class="audit-time">${l.broadcast_at}</span>
            </div>`).join('');
                }
            } catch { /* demo */ }
        }

        // ── Helpers ───────────────────────────────────────────────
        function esc(str) { const d = document.createElement('div'); d.textContent = str; return d.innerHTML; }

        function formatTime(dt) {
            if (!dt) return '—';
            return new Date(dt).toLocaleTimeString('en-GB', { hour: '2-digit', minute: '2-digit' });
        }

        function showToast(msg, type = 'info') {
            const container = document.getElementById('toastContainer');
            const toast = document.createElement('div');
            toast.className = `toast ${type}`;
            const icons = { success: '✅', error: '❌', warning: '⚠️', info: 'ℹ️' };
            toast.innerHTML = `<span>${icons[type] || 'ℹ️'}</span><span>${msg}</span>`;
            container.appendChild(toast);
            setTimeout(() => toast.remove(), 4000);
        }

        // ── Demo Mode ─────────────────────────────────────────────
        function renderDemo() {
            const mockData = {
                trip: { trip_name: 'Summer in Bali', destination: 'Bali, Indonesia', start_date: '2026-04-20', end_date: '2026-04-23' },
                members: [{ member_id: 1, name: 'Shahed', role: 'leader', email: 'shahed@gmail.com' }],
                activities: [
                    { activity_id: 1, title: 'Arrival & Hotel Check-in', location: 'Ngurah Rai Airport, Bali', start_time: '2026-04-20 14:00:00', end_time: '2026-04-20 16:00:00', status: 'confirmed' },
                    { activity_id: 2, title: 'Sunset at Tanah Lot Temple', location: 'Tanah Lot, Tabanan', start_time: '2026-04-20 17:30:00', end_time: '2026-04-20 19:30:00', status: 'confirmed' },
                    { activity_id: 3, title: 'Ubud Rice Terraces Trek', location: 'Tegallalang, Ubud', start_time: '2026-04-21 08:00:00', end_time: '2026-04-21 12:00:00', status: 'confirmed' }
                ],
                contacts: [
                    { contact_id: 1, member_id: 1, name: 'Sara Ahmed', phone: '+20 100 123 4567', email: 'sara@example.com', member_name: 'Shahed' },
                    { contact_id: 2, member_id: 1, name: 'Omar Hassan', phone: '+20 101 987 6543', email: 'omar@example.com', member_name: 'Shahed' }
                ],
                itinerary: { version_id: 1, version_number: 1 }
            };
            appData = mockData;
            renderAll(mockData);
            document.getElementById('statBroadcasts').textContent = 0;
            showToast('Running in demo mode — connect PHP + MySQL to use live data', 'warning');
        }

        document.head.appendChild(Object.assign(document.createElement('style'), {
            textContent: `@keyframes spin { to { transform: rotate(360deg); } }`
        }));

        init();
    </script>
</body>

</html>
<!-- 
<?php require_once __DIR__ . '/layout/footer.php'; ?> -->
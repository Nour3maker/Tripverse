<?php
session_start();
require_once __DIR__ . '/../../core/Database.php';
require_once __DIR__ . '/../models/DocumentModel.php';
require_once __DIR__ . '/../controllers/DocumentController.php';

$controller = new DocumentController();
$action = $_GET['action'] ?? 'index';
$allowed = ['getDocuments', 'upload', 'delete'];

// ── FIX 1: امسح أي output عالق قبل الـ JSON ──
if ($action !== 'index') {
  while (ob_get_level())
    ob_end_clean();

  if (in_array($action, $allowed, true))
    $controller->$action();
  exit;
}

$userId = (int) ($_SESSION['user_id'] ?? 0);
$tripId = (int) ($_SESSION['trip_id'] ?? 1);
$memberData = $userId ? (new DocumentModel())->getMember($tripId, $userId) : null;
$isLeader = $memberData && $memberData['role'] === 'leader';
$currentRole = $memberData['role'] ?? 'member';
$user_name = $_SESSION['user_name'] ?? 'User';

require_once __DIR__ . '/layout/header.php';
?>
<style>
  :root {
    --tv-dark: #0d1117;
    --tv-card: #161b22;
    --tv-border: rgba(255, 255, 255, .08);
    --tv-amber: #e8a04a;
    --tv-amber2: #c8853a;
    --tv-teal: #2dd4bf;
    --tv-muted: rgba(255, 255, 255, .45);
    --tv-text: rgba(255, 255, 255, .88);
    --tv-red: #f87171;
    --tv-green: #4ade80;
    --tv-gold: #fbbf24;
  }

  .docs-nav {
    background: var(--tv-card);
    border-bottom: 1px solid var(--tv-border);
    position: sticky;
    top: 68px;
    z-index: 99;
  }

  .docs-nav-inner {
    max-width: 1200px;
    margin: 0 auto;
    padding: 0 32px;
    display: flex;
    gap: 4px;
  }

  .nav-tab {
    padding: 14px 20px;
    font-size: .85rem;
    font-weight: 600;
    color: var(--tv-muted);
    text-decoration: none;
    border-bottom: 2px solid transparent;
    transition: all .2s;
    display: flex;
    align-items: center;
    gap: 6px;
  }

  .nav-tab:hover {
    color: var(--tv-text);
    border-bottom-color: rgba(232, 160, 74, .4);
  }

  .nav-tab.active {
    color: var(--tv-amber);
    border-bottom-color: var(--tv-amber);
  }

  .doc-hero {
    background: linear-gradient(135deg, #0d1117 0%, #161b22 60%, #1a2332 100%);
    padding: 64px 0 48px;
    border-bottom: 1px solid var(--tv-border);
    position: relative;
    overflow: hidden;
  }

  .doc-hero::before {
    content: '';
    position: absolute;
    top: -80px;
    right: -80px;
    width: 400px;
    height: 400px;
    background: radial-gradient(circle, rgba(232, 160, 74, .12) 0%, transparent 70%);
    pointer-events: none;
  }

  .doc-hero::after {
    content: '';
    position: absolute;
    bottom: -60px;
    left: -60px;
    width: 300px;
    height: 300px;
    background: radial-gradient(circle, rgba(45, 212, 191, .08) 0%, transparent 70%);
    pointer-events: none;
  }

  .hero-inner {
    max-width: 1200px;
    margin: 0 auto;
    padding: 0 32px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 24px;
    flex-wrap: wrap;
  }

  .hero-text h1 {
    font-family: 'Playfair Display', serif;
    font-size: 2.6rem;
    font-weight: 900;
    color: #fff;
    margin: 0 0 10px;
    line-height: 1.15;
  }

  .hero-text h1 span {
    color: var(--tv-amber);
  }

  .hero-text p {
    color: var(--tv-muted);
    font-size: .95rem;
    line-height: 1.7;
    margin: 0;
  }

  .hero-badge {
    display: flex;
    align-items: center;
    gap: 10px;
    background: rgba(255, 255, 255, .04);
    border: 1px solid var(--tv-border);
    border-radius: 40px;
    padding: 8px 20px 8px 8px;
  }

  .hb-avatar {
    width: 38px;
    height: 38px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-weight: 700;
    font-size: .9rem;
    color: #111;
    background: linear-gradient(135deg, var(--tv-amber), var(--tv-amber2));
  }

  .hb-name {
    font-size: .88rem;
    font-weight: 600;
    color: #fff;
  }

  .hb-role {
    font-size: .72rem;
    color: var(--tv-muted);
    text-transform: uppercase;
    letter-spacing: .5px;
  }

  .role-pill {
    padding: 4px 14px;
    border-radius: 20px;
    font-size: .75rem;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: .5px;
  }

  .role-pill.leader {
    background: rgba(251, 191, 36, .15);
    color: var(--tv-gold);
    border: 1px solid rgba(251, 191, 36, .3);
  }

  .role-pill.member {
    background: rgba(45, 212, 191, .12);
    color: var(--tv-teal);
    border: 1px solid rgba(45, 212, 191, .25);
  }

  .doc-main {
    max-width: 1200px;
    margin: 36px auto 80px;
    padding: 0 32px;
    display: grid;
    grid-template-columns: 320px 1fr;
    gap: 28px;
    align-items: start;
  }

  .upload-card {
    background: var(--tv-card);
    border: 1px solid var(--tv-border);
    border-radius: 18px;
    overflow: hidden;
    position: sticky;
    top: 120px;
  }

  .uc-head {
    padding: 22px 24px 18px;
    border-bottom: 1px solid var(--tv-border);
    background: rgba(232, 160, 74, .05);
  }

  .uc-head h3 {
    font-family: 'Playfair Display', serif;
    font-size: 1.15rem;
    font-weight: 700;
    color: #fff;
    margin: 0 0 4px;
  }

  .uc-head p {
    font-size: .78rem;
    color: var(--tv-muted);
    margin: 0;
  }

  .uc-body {
    padding: 20px 24px 24px;
  }

  .drop-zone {
    border: 2px dashed rgba(232, 160, 74, .3);
    border-radius: 12px;
    padding: 28px 16px;
    text-align: center;
    cursor: pointer;
    transition: all .2s;
    background: rgba(232, 160, 74, .03);
    margin-bottom: 18px;
  }

  .drop-zone:hover,
  .drop-zone.over {
    border-color: var(--tv-amber);
    background: rgba(232, 160, 74, .07);
  }

  .dz-icon {
    font-size: 2rem;
    margin-bottom: 8px;
  }

  .dz-text {
    font-size: .82rem;
    color: var(--tv-muted);
  }

  .dz-text strong {
    color: var(--tv-amber);
  }

  .dz-sub {
    font-size: .72rem;
    color: rgba(255, 255, 255, .25);
    margin-top: 4px;
  }

  .field-label {
    display: block;
    font-size: .75rem;
    font-weight: 600;
    color: var(--tv-muted);
    text-transform: uppercase;
    letter-spacing: .5px;
    margin-bottom: 8px;
  }

  .tv-select {
    width: 100%;
    padding: 10px 14px;
    background: rgba(255, 255, 255, .05);
    border: 1px solid var(--tv-border);
    border-radius: 10px;
    color: #fff;
    font-family: 'DM Sans', sans-serif;
    font-size: .85rem;
    outline: none;
    cursor: pointer;
    margin-bottom: 16px;
    appearance: none;
    background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' viewBox='0 0 24 24' fill='none' stroke='rgba(255,255,255,.4)' stroke-width='2'%3E%3Cpolyline points='6 9 12 15 18 9'/%3E%3C/svg%3E");
    background-repeat: no-repeat;
    background-position: right 14px center;
    padding-right: 36px;
  }

  .tv-select:focus {
    border-color: var(--tv-amber);
  }

  .tv-select option {
    background: #1a2332;
  }

  .vis-row {
    display: flex;
    gap: 8px;
    margin-bottom: 18px;
  }

  .vis-opt {
    flex: 1;
  }

  .vis-opt input {
    display: none;
  }

  .vis-opt label {
    display: block;
    text-align: center;
    padding: 9px 4px;
    border-radius: 10px;
    border: 1px solid var(--tv-border);
    font-size: .74rem;
    font-weight: 600;
    cursor: pointer;
    transition: all .2s;
    color: var(--tv-muted);
    background: rgba(255, 255, 255, .03);
  }

  .vis-opt input:checked+label {
    border-color: var(--tv-amber);
    background: rgba(232, 160, 74, .12);
    color: var(--tv-amber);
  }

  .fp-preview {
    display: none;
    align-items: center;
    gap: 12px;
    background: rgba(45, 212, 191, .06);
    border: 1px solid rgba(45, 212, 191, .15);
    border-radius: 10px;
    padding: 12px 14px;
    margin-bottom: 16px;
  }

  .fp-preview.show {
    display: flex;
  }

  .fp-icon {
    font-size: 1.6rem;
  }

  .fp-name {
    font-size: .82rem;
    font-weight: 600;
    color: #fff;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
  }

  .fp-size {
    font-size: .72rem;
    color: var(--tv-muted);
  }

  .prog-bar {
    display: none;
    height: 3px;
    background: rgba(255, 255, 255, .08);
    border-radius: 3px;
    margin-bottom: 16px;
    overflow: hidden;
  }

  .prog-bar.show {
    display: block;
  }

  .prog-fill {
    height: 100%;
    background: linear-gradient(90deg, var(--tv-amber), var(--tv-teal));
    border-radius: 3px;
    transition: width .15s;
  }

  .upload-btn {
    width: 100%;
    padding: 13px;
    background: linear-gradient(135deg, var(--tv-amber), var(--tv-amber2));
    border: none;
    border-radius: 12px;
    color: #111;
    font-family: 'DM Sans', sans-serif;
    font-size: .9rem;
    font-weight: 700;
    cursor: pointer;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    transition: all .2s;
    box-shadow: 0 4px 20px rgba(232, 160, 74, .25);
  }

  .upload-btn:hover:not(:disabled) {
    transform: translateY(-1px);
    box-shadow: 0 6px 28px rgba(232, 160, 74, .35);
  }

  .upload-btn:disabled {
    opacity: .4;
    cursor: not-allowed;
  }

  .up-alert {
    display: none;
    padding: 10px 14px;
    border-radius: 10px;
    font-size: .82rem;
    font-weight: 500;
    margin-top: 12px;
  }

  .up-alert.show {
    display: block;
  }

  .up-alert.ok {
    background: rgba(74, 222, 128, .1);
    border: 1px solid rgba(74, 222, 128, .2);
    color: var(--tv-green);
  }

  .up-alert.err {
    background: rgba(248, 113, 113, .1);
    border: 1px solid rgba(248, 113, 113, .2);
    color: var(--tv-red);
  }

  .docs-panel h2 {
    font-family: 'Playfair Display', serif;
    font-size: 1.6rem;
    font-weight: 900;
    color: #fff;
    margin: 0;
  }

  .panel-top {
    display: flex;
    align-items: center;
    justify-content: space-between;
    margin-bottom: 20px;
    flex-wrap: wrap;
    gap: 12px;
  }

  .count-pill {
    background: rgba(232, 160, 74, .15);
    border: 1px solid rgba(232, 160, 74, .3);
    color: var(--tv-amber);
    border-radius: 20px;
    padding: 4px 14px;
    font-size: .78rem;
    font-weight: 700;
  }

  .filter-row {
    display: flex;
    gap: 8px;
    margin-bottom: 22px;
    flex-wrap: wrap;
  }

  .ftab {
    padding: 7px 18px;
    border-radius: 20px;
    border: 1px solid var(--tv-border);
    background: rgba(255, 255, 255, .03);
    font-size: .8rem;
    font-weight: 600;
    cursor: pointer;
    transition: all .2s;
    color: var(--tv-muted);
    font-family: 'DM Sans', sans-serif;
  }

  .ftab.active {
    background: var(--tv-amber);
    color: #111;
    border-color: var(--tv-amber);
  }

  .ftab:hover:not(.active) {
    border-color: rgba(255, 255, 255, .2);
    color: var(--tv-text);
  }

  .docs-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
    gap: 16px;
  }

  .doc-card {
    background: var(--tv-card);
    border: 1px solid var(--tv-border);
    border-radius: 16px;
    overflow: hidden;
    transition: transform .2s, border-color .2s, box-shadow .2s;
  }

  .doc-card:hover {
    transform: translateY(-3px);
    border-color: rgba(232, 160, 74, .3);
    box-shadow: 0 8px 32px rgba(0, 0, 0, .4);
  }

  .doc-thumb {
    height: 96px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 2.4rem;
    position: relative;
  }

  .doc-thumb.passport {
    background: linear-gradient(135deg, #1a2a4a, #2d5a9e);
  }

  .doc-thumb.ticket {
    background: linear-gradient(135deg, #2d1a4a, #6b3fa0);
  }

  .doc-thumb.other {
    background: linear-gradient(135deg, #1a2d1a, #2e7d4f);
  }

  .mine-tag {
    position: absolute;
    top: 8px;
    left: 8px;
    background: var(--tv-gold);
    color: #111;
    font-size: .62rem;
    font-weight: 800;
    padding: 2px 8px;
    border-radius: 20px;
    text-transform: uppercase;
    letter-spacing: .4px;
  }

  .vis-tag {
    position: absolute;
    top: 8px;
    right: 8px;
    font-size: .62rem;
    font-weight: 700;
    padding: 2px 8px;
    border-radius: 20px;
    text-transform: uppercase;
    letter-spacing: .4px;
  }

  .vis-tag.private {
    background: rgba(248, 113, 113, .15);
    color: var(--tv-red);
    border: 1px solid rgba(248, 113, 113, .2);
  }

  .vis-tag.leader {
    background: rgba(251, 191, 36, .15);
    color: var(--tv-gold);
    border: 1px solid rgba(251, 191, 36, .2);
  }

  .vis-tag.group {
    background: rgba(74, 222, 128, .12);
    color: var(--tv-green);
    border: 1px solid rgba(74, 222, 128, .2);
  }

  .doc-body {
    padding: 14px;
  }

  .doc-type {
    font-size: .68rem;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: .6px;
    color: var(--tv-amber);
    margin-bottom: 5px;
  }

  .doc-fname {
    font-size: .84rem;
    font-weight: 600;
    color: #fff;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
    margin-bottom: 4px;
  }

  .doc-owner,
  .doc-date {
    font-size: .71rem;
    color: var(--tv-muted);
  }

  .doc-date {
    margin-bottom: 12px;
  }

  .doc-actions {
    display: flex;
    gap: 6px;
  }

  .doc-btn {
    flex: 1;
    padding: 7px 4px;
    border-radius: 8px;
    border: 1px solid var(--tv-border);
    background: rgba(255, 255, 255, .03);
    font-size: .72rem;
    font-weight: 600;
    cursor: pointer;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 4px;
    transition: all .2s;
    color: var(--tv-muted);
    font-family: 'DM Sans', sans-serif;
  }

  .doc-btn.view:hover {
    background: rgba(45, 212, 191, .1);
    color: var(--tv-teal);
    border-color: rgba(45, 212, 191, .3);
  }

  .doc-btn.del:hover {
    background: rgba(248, 113, 113, .1);
    color: var(--tv-red);
    border-color: rgba(248, 113, 113, .3);
  }

  .empty-state {
    grid-column: 1/-1;
    text-align: center;
    padding: 64px 20px;
  }

  .empty-icon {
    font-size: 3rem;
    margin-bottom: 14px;
    opacity: .5;
  }

  .empty-state h3 {
    font-size: 1.1rem;
    font-weight: 600;
    color: var(--tv-text);
    margin-bottom: 6px;
  }

  .empty-state p {
    font-size: .85rem;
    color: var(--tv-muted);
  }

  .modal-overlay {
    display: none;
    position: fixed;
    inset: 0;
    background: rgba(0, 0, 0, .6);
    z-index: 1000;
    align-items: center;
    justify-content: center;
    backdrop-filter: blur(6px);
  }

  .modal-overlay.open {
    display: flex;
  }

  .modal-box {
    background: var(--tv-card);
    border: 1px solid var(--tv-border);
    border-radius: 20px;
    padding: 36px 32px;
    max-width: 360px;
    width: 90%;
    text-align: center;
  }

  .modal-icon {
    font-size: 2.8rem;
    margin-bottom: 14px;
  }

  .modal-box h3 {
    font-size: 1.2rem;
    font-weight: 700;
    color: #fff;
    margin-bottom: 8px;
  }

  .modal-box p {
    font-size: .85rem;
    color: var(--tv-muted);
    margin-bottom: 24px;
  }

  .modal-btns {
    display: flex;
    gap: 10px;
  }

  .mbtn {
    flex: 1;
    padding: 12px;
    border-radius: 12px;
    border: none;
    font-size: .9rem;
    font-weight: 700;
    cursor: pointer;
    font-family: 'DM Sans', sans-serif;
  }

  .mbtn.cancel {
    background: rgba(255, 255, 255, .07);
    color: var(--tv-text);
  }

  .mbtn.confirm {
    background: linear-gradient(135deg, #ef4444, #dc2626);
    color: #fff;
  }

  .tv-toast {
    position: fixed;
    bottom: 28px;
    right: 28px;
    background: var(--tv-card);
    border: 1px solid var(--tv-border);
    border-radius: 14px;
    padding: 14px 20px;
    display: flex;
    align-items: center;
    gap: 10px;
    font-size: .85rem;
    font-weight: 600;
    color: var(--tv-text);
    z-index: 2000;
    box-shadow: 0 8px 32px rgba(0, 0, 0, .5);
    transform: translateY(80px);
    opacity: 0;
    transition: all .3s cubic-bezier(.34, 1.56, .64, 1);
  }

  .tv-toast.show {
    transform: translateY(0);
    opacity: 1;
  }

  .toast-dot {
    width: 8px;
    height: 8px;
    border-radius: 50%;
    flex-shrink: 0;
  }

  .tv-toast.ok .toast-dot {
    background: var(--tv-green);
  }

  .tv-toast.err .toast-dot {
    background: var(--tv-red);
  }

  @keyframes spin {
    to {
      transform: rotate(360deg);
    }
  }

  @media (max-width: 768px) {
    .doc-main {
      grid-template-columns: 1fr;
      padding: 0 16px;
    }

    .upload-card {
      position: static;
    }

    .hero-inner {
      flex-direction: column;
      align-items: flex-start;
    }
  }
</style>

<nav class="docs-nav">
  <div class="docs-nav-inner">
    <a href="/Tripverse/app/views/documents.php" class="nav-tab active">📄 Documents</a>
    <a href="/Tripverse/app/views/health/health.php" class="nav-tab">❤️ Health</a>
    <a href="/Tripverse/app/views/packing/packing.php" class="nav-tab">🎒 Packing</a>
    <a href="/Tripverse/app/views/packing/tracker.php" class="nav-tab">📍 Tracker</a>
  </div>
</nav>

<section class="doc-hero">
  <div class="hero-inner">
    <div class="hero-text">
      <h1>Document <span>Vault</span></h1>
      <p>Upload and manage your trip documents securely.<br>Control who sees what — private, leader-only, or group.</p>
    </div>
    <div style="display:flex;align-items:center;gap:12px;flex-wrap:wrap">
      <div class="hero-badge">
        <div class="hb-avatar"><?= strtoupper(substr($user_name, 0, 1)) ?></div>
        <div>
          <div class="hb-name"><?= htmlspecialchars($user_name) ?></div>
          <div class="hb-role"><?= htmlspecialchars($currentRole) ?></div>
        </div>
      </div>
      <span class="role-pill <?= $currentRole ?>"><?= $currentRole === 'leader' ? '👑 Leader' : '👤 Member' ?></span>
    </div>
  </div>
</section>

<div class="doc-main">
  <div class="upload-card">
    <div class="uc-head">
      <h3>Upload Document</h3>
      <p>Images & PDFs &middot; Max 5MB</p>
    </div>
    <div class="uc-body">
      <div class="drop-zone" id="dropZone" onclick="document.getElementById('fileIn').click()">
        <div class="dz-icon">📁</div>
        <div class="dz-text"><strong>Click to browse</strong> or drag & drop</div>
        <div class="dz-sub">JPG · PNG · GIF · PDF</div>
        <input type="file" id="fileIn" accept=".jpg,.jpeg,.png,.gif,.pdf" style="display:none">
      </div>
      <div class="fp-preview" id="fpPrev">
        <div class="fp-icon" id="fpIco">📄</div>
        <div style="flex:1;min-width:0">
          <div class="fp-name" id="fpName"></div>
          <div class="fp-size" id="fpSize"></div>
        </div>
      </div>
      <div class="prog-bar" id="progBar">
        <div class="prog-fill" id="progFill" style="width:0%"></div>
      </div>
      <label class="field-label">Document Type</label>
      <select class="tv-select" id="docType">
        <option value="passport">🛂 Passport</option>
        <option value="ticket">🎫 Ticket</option>
        <option value="other">📎 Other</option>
      </select>
      <label class="field-label">Visibility</label>
      <div class="vis-row">
        <div class="vis-opt"><input type="radio" name="vis" value="private" id="v1" checked><label for="v1">🔒
            Private</label></div>
        <div class="vis-opt"><input type="radio" name="vis" value="leader" id="v2"><label for="v2">👑 Leader</label>
        </div>
        <div class="vis-opt"><input type="radio" name="vis" value="group" id="v3"><label for="v3">👥 Group</label></div>
      </div>
      <button class="upload-btn" id="upBtn" disabled>
        <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
          <path d="M21 15v4a2 2 0 01-2 2H5a2 2 0 01-2-2v-4" />
          <polyline points="17 8 12 3 7 8" />
          <line x1="12" y1="3" x2="12" y2="15" />
        </svg>
        Upload Document
      </button>
      <div class="up-alert" id="upAlert"></div>
    </div>
  </div>

  <div class="docs-panel">
    <div class="panel-top">
      <h2>Your Documents</h2>
      <span class="count-pill" id="countPill">0 files</span>
    </div>
    <div class="filter-row">
      <button class="ftab active" data-f="all">All</button>
      <button class="ftab" data-f="passport">🛂 Passports</button>
      <button class="ftab" data-f="ticket">🎫 Tickets</button>
      <button class="ftab" data-f="other">📎 Other</button>
    </div>
    <div class="docs-grid" id="docsGrid">
      <div class="empty-state">
        <div class="empty-icon">📂</div>
        <h3>Loading…</h3>
      </div>
    </div>
  </div>
</div>

<div class="modal-overlay" id="modal">
  <div class="modal-box">
    <div class="modal-icon">🗑️</div>
    <h3>Delete Document?</h3>
    <p>This action is permanent and cannot be undone.</p>
    <div class="modal-btns">
      <button class="mbtn cancel" onclick="closeModal()">Cancel</button>
      <button class="mbtn confirm" id="confirmBtn">Delete</button>
    </div>
  </div>
</div>

<div class="tv-toast" id="toast">
  <div class="toast-dot"></div><span id="toastMsg"></span>
</div>

<script>
  const BASE = '/Tripverse/app/views/documents.php';

  let selectedFile = null, pendingId = null, currentFilter = 'all';
  let isLeader = <?= $isLeader ? 'true' : 'false' ?>;
  let memberId = <?= $memberData ? (int) $memberData['id'] : 0 ?>;

  const fileIn = document.getElementById('fileIn');
  const dropZone = document.getElementById('dropZone');
  const upBtn = document.getElementById('upBtn');

  fileIn.addEventListener('change', e => pickFile(e.target.files[0]));
  dropZone.addEventListener('dragover', e => { e.preventDefault(); dropZone.classList.add('over'); });
  dropZone.addEventListener('dragleave', () => dropZone.classList.remove('over'));
  dropZone.addEventListener('drop', e => { e.preventDefault(); dropZone.classList.remove('over'); pickFile(e.dataTransfer.files[0]); });

  function pickFile(f) {
    if (!f) return;
    if (!['image/jpeg', 'image/png', 'image/gif', 'application/pdf'].includes(f.type)) { showToast('Invalid file type', 'err'); return; }
    if (f.size > 5 * 1024 * 1024) { showToast('Max 5MB', 'err'); return; }
    selectedFile = f;
    document.getElementById('fpIco').textContent = f.type === 'application/pdf' ? '📑' : '🖼️';
    document.getElementById('fpName').textContent = f.name;
    document.getElementById('fpSize').textContent = fmtSize(f.size);
    document.getElementById('fpPrev').classList.add('show');
    upBtn.disabled = false;
  }

  function fmtSize(b) {
    return b < 1024 ? b + 'B' : b < 1048576 ? (b / 1024).toFixed(1) + 'KB' : (b / 1048576).toFixed(1) + 'MB';
  }

  upBtn.addEventListener('click', async () => {
    if (!selectedFile) return;
    const fd = new FormData();
    fd.append('document', selectedFile);
    fd.append('type', document.getElementById('docType').value);
    fd.append('visibility', document.querySelector('input[name="vis"]:checked').value);

    upBtn.disabled = true;
    upBtn.innerHTML = '<div style="width:16px;height:16px;border:2px solid rgba(0,0,0,.3);border-top-color:#111;border-radius:50%;animation:spin .7s linear infinite"></div> Uploading…';

    const prog = document.getElementById('progBar');
    const fill = document.getElementById('progFill');
    prog.classList.add('show');
    let pct = 0;
    const iv = setInterval(() => { pct = Math.min(pct + Math.random() * 15, 85); fill.style.width = pct + '%'; }, 150);

    try {
      const res = await fetch(BASE + '?action=upload', { method: 'POST', body: fd });
      const data = await res.json();
      clearInterval(iv); fill.style.width = '100%';
      if (data.success) {
        showAlert('ok', '✅ ' + data.message);
        showToast(data.message, 'ok');
        selectedFile = null; fileIn.value = '';
        document.getElementById('fpPrev').classList.remove('show');
        loadDocs();
      } else {
        showAlert('err', '❌ ' + data.message);
      }
    } catch (e) { clearInterval(iv); showAlert('err', '❌ Network error'); }

    setTimeout(() => {
      prog.classList.remove('show'); fill.style.width = '0%';
      upBtn.disabled = false;
      upBtn.innerHTML = '<svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path d="M21 15v4a2 2 0 01-2 2H5a2 2 0 01-2-2v-4"/><polyline points="17 8 12 3 7 8"/><line x1="12" y1="3" x2="12" y2="15"/></svg> Upload Document';
    }, 900);
  });

  function showAlert(type, msg) {
    const el = document.getElementById('upAlert');
    el.className = 'up-alert show ' + type; el.innerHTML = msg;
    setTimeout(() => el.classList.remove('show'), 4000);
  }

  async function loadDocs() {
    try {
      const res = await fetch(BASE + '?action=getDocuments');
      const data = await res.json();
      if (!data.success) return;
      isLeader = data.is_leader; memberId = data.member_id;
      renderDocs(data.documents);
    } catch (e) {
      document.getElementById('docsGrid').innerHTML = '<div class="empty-state"><div class="empty-icon">⚠️</div><h3>Error loading documents</h3></div>';
    }
  }

  function renderDocs(docs) {
    const list = currentFilter === 'all' ? docs : docs.filter(d => d.type === currentFilter);
    const n = list.length;
    document.getElementById('countPill').textContent = n + ' file' + (n !== 1 ? 's' : '');
    const grid = document.getElementById('docsGrid');
    if (!n) { grid.innerHTML = '<div class="empty-state"><div class="empty-icon">📂</div><h3>No documents yet</h3><p>Upload your first document above.</p></div>'; return; }
    const emoji = { passport: '🛂', ticket: '🎫', other: '📎' };
    const visTxt = { private: 'Private', leader: 'Leader Only', group: 'Group' };
    grid.innerHTML = list.map((d, i) => {
      const fname = d.file_path.split('/').pop();
      const date = new Date(d.created_at).toLocaleDateString('en-US', { month: 'short', day: 'numeric', year: 'numeric' });
      const canDel = d.is_mine || isLeader;
      return `<div class="doc-card" style="animation-delay:${i * .04}s">
        <div class="doc-thumb ${d.type}">
          ${d.is_mine ? '<span class="mine-tag">Mine</span>' : ''}
          <span class="vis-tag ${d.visibility}">${visTxt[d.visibility]}</span>
          <span>${emoji[d.type] || '📄'}</span>
        </div>
        <div class="doc-body">
          <div class="doc-type">${d.type}</div>
          <div class="doc-fname" title="${fname}">${fname}</div>
          <div class="doc-owner">By ${d.owner_name}${d.is_mine ? ' (you)' : ''}</div>
          <div class="doc-date">${date}</div>
          <div class="doc-actions">
            <button class="doc-btn view" onclick="window.open('${d.file_path}','_blank')">👁 View</button>
            ${canDel ? `<button class="doc-btn del" onclick="confirmDel(${d.document_id})">🗑 Delete</button>` : ''}
          </div>
        </div>
      </div>`;
    }).join('');
  }

  document.querySelectorAll('.ftab').forEach(t => {
    t.addEventListener('click', () => {
      document.querySelectorAll('.ftab').forEach(x => x.classList.remove('active'));
      t.classList.add('active'); currentFilter = t.dataset.f; loadDocs();
    });
  });

  function confirmDel(id) { pendingId = id; document.getElementById('modal').classList.add('open'); }
  function closeModal() { document.getElementById('modal').classList.remove('open'); pendingId = null; }

  document.getElementById('confirmBtn').addEventListener('click', async () => {
    if (!pendingId) return;
    // ── FIX 2: احفظ الـ id قبل closeModal يمسح pendingId ──
    const idToDelete = pendingId;
    closeModal();
    try {
      const fd = new FormData();
      fd.append('document_id', idToDelete);
      const res = await fetch(BASE + '?action=delete', {
        method: 'POST',
        body: fd
      });
      const data = await res.json();
      showToast(data.message, data.success ? 'ok' : 'err');
      if (data.success) loadDocs();
    } catch (e) { showToast('Network error', 'err'); }
  });

  document.getElementById('modal').addEventListener('click', e => { if (e.target === e.currentTarget) closeModal(); });

  function showToast(msg, type = 'ok') {
    const t = document.getElementById('toast');
    t.className = 'tv-toast show ' + type;
    document.getElementById('toastMsg').textContent = msg;
    setTimeout(() => t.classList.remove('show'), 3500);
  }

  loadDocs();
</script>
<!--  -->
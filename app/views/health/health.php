<?php
if (session_status() === PHP_SESSION_NONE)
  session_start();
?>

<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link
  href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;500;600;700;800&family=Lora:ital,wght@0,500;1,400&display=swap"
  rel="stylesheet">

<style>
  *,
  *::before,
  *::after {
    box-sizing: border-box;
    margin: 0;
    padding: 0
  }

  :root {
    --white: #FFFFFF;
    --bg: #F5F7FA;
    --bg2: #EBEEf5;
    --border: #DDE3EE;
    --border2: #C5CEDE;
    --text: #1E2A3A;
    --text2: #4A5568;
    --muted: #8A97AE;
    --primary: #3B82F6;
    --primary-lt: #EBF3FF;
    --primary-bd: #BFDBFE;
    --red: #EF4444;
    --red-lt: #FEF2F2;
    --red-bd: #FECACA;
    --green: #16A34A;
    --green-lt: #F0FDF4;
    --green-bd: #BBF7D0;
    --amber: #D97706;
    --amber-lt: #FFFBEB;
    --amber-bd: #FDE68A;
    --teal: #0D9488;
    --teal-lt: #F0FDFA;
    --teal-bd: #99F6E4;
    --radius: 12px;
    --sh: 0 2px 12px rgba(30, 42, 58, .09);
    --sh2: 0 6px 28px rgba(30, 42, 58, .13);
  }

  body {
    font-family: 'Nunito', sans-serif;
    background: var(--bg);
    color: var(--text);
    font-size: 15px;
    line-height: 1.6;
    padding-top: 68px;
  }

  .docs-nav {
    position: sticky;
    top: 68px;
    z-index: 300;
    background: rgba(255, 255, 255, .97);
    backdrop-filter: blur(14px);
    border-bottom: 1px solid var(--border);
    box-shadow: 0 4px 18px rgba(30, 42, 58, .06);
    padding: 10px 24px;
  }

  .docs-nav-inner {
    max-width: 1100px;
    margin: 0 auto;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    flex-wrap: wrap;
  }

  .nav-tab {
    text-decoration: none;
    color: #64748B;
    font-family: 'Nunito', sans-serif;
    font-size: .9rem;
    font-weight: 700;
    padding: 9px 18px;
    border-radius: 999px;
    transition: all .25s;
    border: 1px solid transparent;
    background: transparent;
  }

  .nav-tab:hover {
    color: #2563EB;
    background: #EFF6FF;
    border-color: #BFDBFE;
    transform: translateY(-1px)
  }

  .nav-tab.active {
    background: linear-gradient(135deg, #3B82F6, #2563EB);
    color: white;
    border-color: transparent;
    box-shadow: 0 6px 18px rgba(37, 99, 235, .25)
  }

  .nav-tab.active:hover {
    color: white
  }

  .trip-bar {
    background: var(--white);
    border-bottom: 1px solid var(--border);
    padding: 11px 28px;
    display: flex;
    align-items: center;
    gap: 14px;
    flex-wrap: wrap;

  }

  .trip-bar label {
    font-size: .78rem;
    font-weight: 700;
    color: var(--muted);
    text-transform: uppercase;
    letter-spacing: .6px;
    white-space: nowrap
  }

  .trip-bar select {
    background: var(--bg);
    border: 1.5px solid var(--border2);
    color: var(--text);
    padding: 7px 13px;
    border-radius: 8px;
    font-family: inherit;
    font-size: .88rem;
    font-weight: 600;
    cursor: pointer;
    outline: none;
    transition: border-color .2s, box-shadow .2s;
    min-width: 230px;
  }

  .trip-bar select:focus {
    border-color: var(--primary);
    box-shadow: 0 0 0 3px rgba(59, 130, 246, .1)
  }

  .status-pill {
    display: flex;
    align-items: center;
    gap: 6px;
    font-size: .74rem;
    font-weight: 700;
    letter-spacing: .6px;
    text-transform: uppercase;
    padding: 5px 13px;
    border-radius: 100px;
    border: 1.5px solid var(--border);
    background: var(--bg);
    color: var(--muted);
    transition: all .3s;
  }

  .status-pill.active {
    background: var(--green-lt);
    border-color: var(--green-bd);
    color: var(--green)
  }

  .status-pill .dot {
    width: 7px;
    height: 7px;
    border-radius: 50%;
    background: var(--muted);
    transition: background .3s
  }

  .status-pill.active .dot {
    background: var(--green);
    animation: blink 1.8s infinite
  }

  @keyframes blink {

    0%,
    100% {
      transform: scale(1);
      opacity: 1
    }

    50% {
      transform: scale(1.4);
      opacity: .5
    }
  }

  .toggle-group {
    margin-left: auto;
    display: flex;
    align-items: center;
    gap: 10px
  }

  .toggle-group span {
    font-size: .83rem;
    font-weight: 600;
    color: var(--text2)
  }

  .switch {
    position: relative;
    display: inline-block;
    width: 46px;
    height: 25px
  }

  .switch input {
    opacity: 0;
    width: 0;
    height: 0
  }

  .slider {
    position: absolute;
    inset: 0;
    background: var(--border2);
    border-radius: 25px;
    cursor: pointer;
    transition: background .3s
  }

  .slider::before {
    content: '';
    position: absolute;
    left: 3px;
    bottom: 3px;
    width: 19px;
    height: 19px;
    background: var(--white);
    border-radius: 50%;
    box-shadow: 0 1px 4px rgba(0, 0, 0, .18);
    transition: transform .3s
  }

  .switch input:checked+.slider {
    background: var(--green)
  }

  .switch input:checked+.slider::before {
    transform: translateX(21px)
  }

  #activityBanner {
    display: none;
    margin: 20px 28px 0;
    background: linear-gradient(135deg, #EFF6FF, #F0FDFA);
    border: 1.5px solid var(--primary-bd);
    border-radius: var(--radius);
    padding: 16px 20px;
  }

  #activityBanner.show {
    display: flex;
    align-items: center;
    gap: 16px;
    animation: slideDown .3s ease
  }

  @keyframes slideDown {
    from {
      opacity: 0;
      transform: translateY(-8px)
    }

    to {
      opacity: 1;
      transform: translateY(0)
    }
  }

  .banner-icon {
    font-size: 1.8rem;
    width: 50px;
    height: 50px;
    background: var(--primary-lt);
    border: 1.5px solid var(--primary-bd);
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0
  }

  .banner-info h3 {
    font-size: .97rem;
    font-weight: 700;
    color: var(--primary)
  }

  .banner-meta {
    display: flex;
    gap: 8px;
    margin-top: 5px;
    flex-wrap: wrap
  }

  .banner-meta span {
    font-size: .72rem;
    font-weight: 600;
    background: var(--primary-lt);
    border: 1px solid var(--primary-bd);
    color: var(--primary);
    padding: 2px 9px;
    border-radius: 100px
  }

  .container {
    max-width: 940px;
    margin: 26px auto;
    padding: 0 28px
  }

  .page-head {
    margin-bottom: 22px
  }

  .page-head h1 {
    font-family: 'Lora', serif;
    font-size: 1.65rem;
    font-weight: 500;
    color: var(--text)
  }

  .page-head p {
    font-size: .84rem;
    color: var(--muted);
    margin-top: 4px
  }

  .info-note {
    display: flex;
    align-items: flex-start;
    gap: 10px;
    background: var(--amber-lt);
    border: 1.5px solid var(--amber-bd);
    border-radius: 10px;
    padding: 11px 15px;
    font-size: .82rem;
    color: #92400E;
    margin-bottom: 24px;
    line-height: 1.55
  }

  .info-note svg {
    flex-shrink: 0;
    margin-top: 2px
  }

  #lockedView {
    display: none;
    text-align: center;
    padding: 52px 20px;
    background: var(--white);
    border: 1.5px dashed var(--border2);
    border-radius: var(--radius)
  }

  #lockedView.show {
    display: block
  }

  #lockedView .lock-icon {
    font-size: 2.8rem;
    display: block;
    margin-bottom: 12px
  }

  #lockedView h3 {
    font-size: 1.05rem;
    font-weight: 700;
    color: var(--text2);
    margin-bottom: 5px
  }

  #lockedView p {
    font-size: .84rem;
    color: var(--muted);
    max-width: 340px;
    margin: 0 auto
  }

  #membersGrid {
    display: flex;
    flex-direction: column;
    gap: 10px
  }

  .member-card {
    background: var(--white);
    border: 1.5px solid var(--border);
    border-radius: var(--radius);
    overflow: hidden;
    transition: border-color .2s, box-shadow .2s, transform .15s;
    animation: fadeUp .3s ease both
  }

  @keyframes fadeUp {
    from {
      opacity: 0;
      transform: translateY(8px)
    }

    to {
      opacity: 1;
      transform: translateY(0)
    }
  }

  .member-card:hover {
    border-color: var(--border2);
    transform: translateY(-1px);
    box-shadow: var(--sh2)
  }

  .member-card.expanded {
    border-color: var(--primary);
    box-shadow: 0 0 0 3px rgba(59, 130, 246, .07)
  }

  .card-top {
    padding: 15px 20px;
    display: flex;
    align-items: center;
    gap: 14px;
    cursor: pointer;
    user-select: none
  }

  .avatar {
    width: 44px;
    height: 44px;
    border-radius: 50%;
    font-weight: 800;
    font-size: .88rem;
    color: #fff;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0
  }

  .avatar.empty {
    background: var(--bg2) !important;
    color: var(--muted);
    border: 1.5px dashed var(--border2)
  }

  .member-info {
    flex: 1;
    min-width: 0
  }

  .member-name {
    font-size: .96rem;
    font-weight: 700;
    color: var(--text)
  }

  .member-role {
    font-size: .7rem;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: .7px;
    color: var(--primary);
    margin-top: 1px
  }

  .member-role.is-member {
    color: var(--muted)
  }

  .chips-prev {
    display: flex;
    flex-wrap: wrap;
    gap: 5px;
    align-items: center
  }

  .tag {
    font-size: .7rem;
    font-weight: 700;
    padding: 3px 9px;
    border-radius: 100px;
    white-space: nowrap
  }

  .tag.allergy {
    background: var(--red-lt);
    border: 1px solid var(--red-bd);
    color: var(--red)
  }

  .tag.info {
    background: var(--teal-lt);
    border: 1px solid var(--teal-bd);
    color: var(--teal)
  }

  .tag.safe {
    background: var(--green-lt);
    border: 1px solid var(--green-bd);
    color: var(--green)
  }

  .tag.none {
    background: var(--bg2);
    border: 1px solid var(--border2);
    color: var(--muted)
  }

  .card-arrow {
    width: 30px;
    height: 30px;
    border-radius: 8px;
    background: var(--bg);
    border: 1px solid var(--border);
    display: flex;
    align-items: center;
    justify-content: center;
    color: var(--muted);
    flex-shrink: 0;
    transition: all .25s
  }

  .member-card.expanded .card-arrow {
    background: var(--primary-lt);
    border-color: var(--primary-bd);
    color: var(--primary);
    transform: rotate(180deg)
  }

  .card-body {
    border-top: 1.5px solid var(--border);
    padding: 18px 22px 20px;
    background: var(--bg);
    display: none
  }

  .member-card.expanded .card-body {
    display: block;
    animation: fadeIn .2s ease
  }

  @keyframes fadeIn {
    from {
      opacity: 0
    }

    to {
      opacity: 1
    }
  }

  .detail-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 16px;
    margin-bottom: 13px
  }

  @media(max-width:540px) {
    .detail-grid {
      grid-template-columns: 1fr
    }
  }

  .detail-block>label {
    display: block;
    font-size: .68rem;
    font-weight: 800;
    text-transform: uppercase;
    letter-spacing: .9px;
    color: var(--muted);
    margin-bottom: 7px
  }

  .tag-group {
    display: flex;
    flex-wrap: wrap;
    gap: 5px
  }

  .text-box {
    font-size: .86rem;
    color: var(--text2);
    background: var(--white);
    border: 1.5px solid var(--border);
    border-radius: 8px;
    padding: 9px 12px;
    line-height: 1.6;
    min-height: 38px
  }

  .warn-strip {
    display: flex;
    align-items: flex-start;
    gap: 10px;
    background: var(--red-lt);
    border: 1.5px solid var(--red-bd);
    border-radius: 8px;
    padding: 10px 14px;
    margin-top: 13px
  }

  .warn-strip svg {
    flex-shrink: 0;
    margin-top: 2px
  }

  .warn-strip p {
    font-size: .82rem;
    color: #B91C1C;
    font-weight: 600;
    line-height: 1.5
  }

  .action-row {
    display: flex;
    gap: 8px;
    margin-top: 15px;
    padding-top: 13px;
    border-top: 1px solid var(--border)
  }

  .btn {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    font-family: inherit;
    font-size: .81rem;
    font-weight: 700;
    padding: 7px 15px;
    border-radius: 8px;
    border: 1.5px solid transparent;
    cursor: pointer;
    transition: all .2s
  }

  .btn-edit {
    background: var(--primary-lt);
    border-color: var(--primary-bd);
    color: var(--primary)
  }

  .btn-edit:hover {
    background: #DBEAFE
  }

  .btn-del {
    background: var(--red-lt);
    border-color: var(--red-bd);
    color: var(--red)
  }

  .btn-del:hover {
    background: #FEE2E2
  }

  .section-sep {
    display: flex;
    align-items: center;
    gap: 10px;
    font-size: .7rem;
    font-weight: 800;
    text-transform: uppercase;
    letter-spacing: 1px;
    color: var(--muted);
    margin: 26px 0 12px
  }

  .section-sep::after {
    content: '';
    flex: 1;
    height: 1px;
    background: var(--border)
  }

  .incomplete-card {
    display: flex;
    align-items: center;
    gap: 14px;
    background: var(--white);
    border: 1.5px dashed var(--amber-bd);
    border-radius: var(--radius);
    padding: 14px 20px;
    margin-bottom: 10px;
    animation: fadeUp .3s ease both
  }

  .incomplete-card .inf {
    flex: 1
  }

  .incomplete-card .inf strong {
    display: block;
    font-size: .94rem;
    font-weight: 700;
    color: var(--text)
  }

  .incomplete-card .inf span {
    font-size: .79rem;
    color: var(--muted)
  }

  .btn-add {
    background: var(--amber-lt);
    border: 1.5px solid var(--amber-bd);
    color: #92400E;
    padding: 7px 15px;
    border-radius: 8px;
    font-family: inherit;
    font-size: .81rem;
    font-weight: 700;
    cursor: pointer;
    white-space: nowrap;
    transition: all .2s
  }

  .btn-add:hover {
    background: #FEF3C7
  }

  .modal-ov {
    display: none;
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    z-index: 99999;
    background: rgba(15, 23, 42, .5);
    padding: 20px;
  }

  .modal-ov.open {
    display: flex;
    align-items: center;
    justify-content: center;
  }

  .modal {
    background: var(--white) !important;
    border: 1.5px solid var(--border) !important;
    border-radius: 16px !important;
    padding: 26px !important;
    width: 100% !important;
    max-width: 470px !important;
    box-shadow: 0 16px 50px rgba(30, 42, 58, .18) !important;
    position: relative !important;
    z-index: 100000 !important
  }

  .modal-header {
    margin-bottom: 18px
  }

  .modal-header h2 {
    font-family: 'Lora', serif;
    font-size: 1.25rem;
    font-weight: 500;
    color: var(--text)
  }

  .modal-header p {
    font-size: .81rem;
    color: var(--muted);
    margin-top: 3px
  }

  .form-group {
    margin-bottom: 15px
  }

  .form-group label {
    display: block;
    font-size: .72rem;
    font-weight: 800;
    text-transform: uppercase;
    letter-spacing: .8px;
    color: var(--text2);
    margin-bottom: 6px
  }

  .form-group textarea {
    width: 100%;
    background: var(--bg);
    border: 1.5px solid var(--border2);
    color: var(--text);
    font-family: inherit;
    font-size: .9rem;
    padding: 9px 12px;
    border-radius: 8px;
    outline: none;
    resize: vertical;
    min-height: 84px;
    transition: border-color .2s, box-shadow .2s
  }

  .form-group textarea:focus {
    border-color: var(--primary);
    box-shadow: 0 0 0 3px rgba(59, 130, 246, .1)
  }

  .hint {
    font-size: .72rem;
    color: var(--muted);
    margin-top: 4px
  }

  .modal-foot {
    display: flex;
    gap: 8px;
    justify-content: flex-end;
    margin-top: 20px
  }

  .btn-cancel {
    background: var(--bg);
    border: 1.5px solid var(--border2);
    color: var(--text2);
    padding: 8px 18px;
    border-radius: 8px;
    font-family: inherit;
    font-size: .84rem;
    font-weight: 700;
    cursor: pointer;
    transition: all .2s
  }

  .btn-cancel:hover {
    background: var(--bg2)
  }

  .btn-save {
    background: var(--primary);
    border: none;
    color: #fff;
    padding: 8px 20px;
    border-radius: 8px;
    font-family: inherit;
    font-size: .84rem;
    font-weight: 700;
    cursor: pointer;
    transition: background .2s, transform .15s
  }

  .btn-save:hover {
    background: #2563EB;
    transform: translateY(-1px)
  }

  .btn-save:disabled {
    opacity: .5;
    cursor: not-allowed;
    transform: none
  }

  #toast {
    position: fixed;
    bottom: 22px;
    right: 22px;
    z-index: 999;
    background: var(--white);
    border: 1.5px solid var(--border);
    border-radius: 10px;
    padding: 10px 16px;
    font-size: .84rem;
    font-weight: 600;
    color: var(--text);
    box-shadow: var(--sh2);
    display: none;
    align-items: center;
    gap: 8px;
    max-width: 300px
  }

  #toast.show {
    display: flex
  }

  #toast.success {
    border-color: var(--green-bd)
  }

  #toast.error {
    border-color: var(--red-bd)
  }

  .loading {
    text-align: center;
    padding: 44px 20px;
    color: var(--muted);
    font-size: .88rem
  }

  .spinner {
    display: inline-block;
    width: 24px;
    height: 24px;
    border: 2.5px solid var(--border2);
    border-top-color: var(--primary);
    border-radius: 50%;
    animation: spin .7s linear infinite;
    margin-bottom: 10px
  }

  @keyframes spin {
    to {
      transform: rotate(360deg)
    }
  }
</style>

<!-- DOCS NAV -->
<nav class="docs-nav">
  <div class="docs-nav-inner">
    <a href="/Tripverse/app/views/documents.php" class="nav-tab">Documents</a>
    <a href="/Tripverse/app/views/health/health.php" class="nav-tab active">Health</a>
    <a href="/Tripverse/app/views/packing/packing.php" class="nav-tab">Packing</a>
    <a href="/Tripverse/app/views/packing/tracker.php" class="nav-tab">Tracker</a>
  </div>
</nav>

<!-- TRIP BAR -->
<div class="trip-bar">
  <label for="tripSelect">Trip :</label>
  <select id="tripSelect">
    <option value="">— Select a trip —</option>
  </select>
  <div class="status-pill" id="statusPill">
    <span class="dot"></span>
    <span id="statusText">No Active Meal</span>
  </div>
  <div class="toggle-group">
    <span>Meal Activity</span>
    <label class="switch"><input type="checkbox" id="mealToggle"><span class="slider"></span></label>
  </div>
</div>

<!-- ACTIVITY BANNER -->
<div id="activityBanner">
  <div class="banner-icon">🍽️</div>
  <div class="banner-info">
    <h3 id="bannerTitle"></h3>
    <div class="banner-meta">
      <span id="bannerTime"></span>
      <span id="bannerLoc"></span>
    </div>
  </div>
</div>

<div class="container">
  <div class="page-head">
    <h1>Health &amp; Allergy Repository</h1>
    <p>Member health and allergy information — visible to the group only during active meal activities.</p>
  </div>

  <div class="info-note">
    <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
      <circle cx="12" cy="12" r="10" />
      <line x1="12" y1="8" x2="12" y2="12" />
      <line x1="12" y1="16" x2="12.01" y2="16" />
    </svg>
    This information is kept private and only becomes visible to all group members when a confirmed meal activity is
    currently running.
  </div>

  <div id="lockedView">
    <span class="lock-icon">🔒</span>
    <h3>Health data is currently hidden</h3>
    <p>Health info will appear automatically when a meal activity is active.</p>
  </div>

  <div id="membersGrid"></div>

  <div id="incompleteSection" style="display:none">
    <div class="section-sep">Profiles Not Yet Added</div>
    <div id="incompleteGrid"></div>
  </div>
</div>

<!-- MODAL -->
<div class="modal-ov" id="modalOv">
  <div class="modal">
    <div class="modal-header">
      <h2 id="modalTitle">Add Health Profile</h2>
      <p id="modalSub"></p>
    </div>
    <input type="hidden" id="modalMId">
    <div class="form-group">
      <label>Allergies</label>
      <textarea id="fAllergies" placeholder="e.g. Peanuts, Shellfish, Gluten, Dairy …"></textarea>
      <div class="hint">Separate multiple items with a comma.</div>
    </div>
    <div class="form-group">
      <label>Medical Notes</label>
      <textarea id="fNotes" placeholder="Medications, conditions, dietary needs, emergency instructions …"></textarea>
    </div>
    <div class="modal-foot">
      <button class="btn-cancel" id="btnCancel">Cancel</button>
      <button class="btn-save" id="btnSave">Save</button>
    </div>
  </div>
</div>

<div id="toast"><span id="toastIcon"></span><span id="toastMsg"></span></div>

<script>
  const API = '/Tripverse/app/controllers/HealthController.php';
  let st = { tripId: null, mealActive: false, mealActivity: null, members: [] };

  const tripSel = document.getElementById('tripSelect');
  const mealTog = document.getElementById('mealToggle');
  const statusPill = document.getElementById('statusPill');
  const statusText = document.getElementById('statusText');
  const banner = document.getElementById('activityBanner');
  const membersGrid = document.getElementById('membersGrid');
  const incSec = document.getElementById('incompleteSection');
  const incGrid = document.getElementById('incompleteGrid');
  const lockedView = document.getElementById('lockedView');
  const modalOv = document.getElementById('modalOv');
  const modalTitle = document.getElementById('modalTitle');
  const modalSub = document.getElementById('modalSub');
  const modalMId = document.getElementById('modalMId');
  const fAllergies = document.getElementById('fAllergies');
  const fNotes = document.getElementById('fNotes');
  const btnCancel = document.getElementById('btnCancel');
  const btnSave = document.getElementById('btnSave');
  const toast = document.getElementById('toast');
  const toastMsg = document.getElementById('toastMsg');
  const toastIcon = document.getElementById('toastIcon');

  async function api(action, method = 'GET', body = null, qp = {}) {
    const url = new URL(API, location.href);
    url.searchParams.set('action', action);
    Object.entries(qp).forEach(([k, v]) => url.searchParams.set(k, v));
    const opts = { method, headers: { 'Content-Type': 'application/json' } };
    if (body) opts.body = JSON.stringify(body);
    try { const res = await fetch(url, opts); return await res.json(); }
    catch (e) { return { error: 'Network error' }; }
  }

  let toastT;
  function showToast(msg, type = 'success') {
    toast.className = 'show ' + type;
    toastIcon.textContent = type === 'success' ? '✅' : '❌';
    toastMsg.textContent = msg;
    clearTimeout(toastT);
    toastT = setTimeout(() => { toast.className = '' }, 3000);
  }

  function initials(name) { return name.split(' ').map(w => w[0]).slice(0, 2).join('').toUpperCase() }
  function parseA(raw) { return raw ? raw.split(',').map(s => s.trim()).filter(Boolean) : [] }
  function esc(s) { return String(s || '').replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;').replace(/"/g, '&quot;') }

  const COLORS = [
    'linear-gradient(135deg,#60A5FA,#3B82F6)', 'linear-gradient(135deg,#6EE7B7,#059669)',
    'linear-gradient(135deg,#FCA5A5,#DC2626)', 'linear-gradient(135deg,#FCD34D,#D97706)',
    'linear-gradient(135deg,#C4B5FD,#7C3AED)', 'linear-gradient(135deg,#67E8F9,#0891B2)',
  ];
  function aColor(id) { return COLORS[id % COLORS.length] }

  async function loadTrips() {
    const d = await api('get_trips');
    if (!d.success) { membersGrid.innerHTML = '<div class="loading" style="color:var(--red)">Failed to load trips.</div>'; return; }
    tripSel.innerHTML = '<option value="">— Select a trip —</option>';
    d.trips.forEach(t => {
      const o = document.createElement('option');
      o.value = t.id; o.textContent = t.trip_name + ' · ' + t.destination;
      tripSel.appendChild(o);
    });
    if (d.trips.length > 0) { tripSel.value = d.trips[0].id; st.tripId = parseInt(d.trips[0].id); loadData(); }
  }

  async function loadData() {
    if (!st.tripId) return;
    membersGrid.innerHTML = '<div class="loading"><div class="spinner"></div><br>Loading members…</div>';
    const d = await api('get_health_data', 'GET', null, { trip_id: st.tripId });
    if (!d.success) { showToast(d.error || 'Failed to load', 'error'); membersGrid.innerHTML = ''; return; }
    st.mealActive = d.meal_active; st.mealActivity = d.meal_activity; st.members = d.members;
    mealTog.checked = st.mealActive;
    renderAll();
  }

  function renderAll() {
    if (st.mealActive) { statusPill.classList.add('active'); statusText.textContent = 'Meal Active'; }
    else { statusPill.classList.remove('active'); statusText.textContent = 'No Active Meal'; }

    if (st.mealActive && st.mealActivity) {
      banner.classList.add('show');
      document.getElementById('bannerTitle').textContent = st.mealActivity.title;
      const s = new Date(st.mealActivity.start_time), e = new Date(st.mealActivity.end_time);
      document.getElementById('bannerTime').textContent = '🕐 ' + s.toLocaleTimeString([], { hour: '2-digit', minute: '2-digit' }) + ' – ' + e.toLocaleTimeString([], { hour: '2-digit', minute: '2-digit' });
      document.getElementById('bannerLoc').textContent = st.mealActivity.location ? '📍 ' + st.mealActivity.location : '';
    } else { banner.classList.remove('show'); }

    lockedView.className = st.mealActive ? '' : 'show';
    membersGrid.innerHTML = '';

    const filled = st.members.filter(m => m.profile_id !== null);
    const missing = st.members.filter(m => m.profile_id === null);

    if (st.mealActive) {
      if (filled.length === 0) { membersGrid.innerHTML = '<div class="loading" style="color:var(--muted)">No health profiles added yet.</div>'; }
      else { filled.forEach((m, i) => { const c = buildCard(m); c.style.animationDelay = i * .05 + 's'; membersGrid.appendChild(c); }); }
    }

    if (missing.length > 0) {
      incSec.style.display = 'block'; incGrid.innerHTML = '';
      missing.forEach((m, i) => { const c = buildIncomplete(m); c.style.animationDelay = i * .05 + 's'; incGrid.appendChild(c); });
    } else { incSec.style.display = 'none'; }
  }

  function buildCard(m) {
    const allergies = parseA(m.allergies);
    const hasA = allergies.length > 0;
    const hasN = m.notes && m.notes.trim();
    let preview = '';
    if (hasA) { allergies.slice(0, 3).forEach(a => { preview += `<span class="tag allergy">⚠ ${esc(a)}</span>`; }); if (allergies.length > 3) preview += `<span class="tag none">+${allergies.length - 3}</span>`; }
    else if (hasN) { preview = '<span class="tag info">📋 Has notes</span>'; }
    else { preview = '<span class="tag safe">✓ No allergies</span>'; }
    const aChips = allergies.length ? allergies.map(a => `<span class="tag allergy">⚠ ${esc(a)}</span>`).join('') : '<span class="tag safe">None reported</span>';
    const warn = hasA ? `<div class="warn-strip"><svg width="16" height="16" fill="none" stroke="#B91C1C" stroke-width="2" viewBox="0 0 24 24"><path d="M10.29 3.86L1.82 18a2 2 0 001.71 3h16.94a2 2 0 001.71-3L13.71 3.86a2 2 0 00-3.42 0z"/><line x1="12" y1="9" x2="12" y2="13"/><line x1="12" y1="17" x2="12.01" y2="17"/></svg><p>Please inform the restaurant staff about this member's allergy before ordering.</p></div>` : '';
    const card = document.createElement('div');
    card.className = 'member-card';
    card.innerHTML = `
      <div class="card-top">
        <div class="avatar" style="background:${aColor(m.member_id)}">${initials(m.name)}</div>
        <div class="member-info">
          <div class="member-name">${esc(m.name)}</div>
          <div class="member-role ${m.role === 'member' ? 'is-member' : ''}">${m.role}</div>
        </div>
        <div class="chips-prev">${preview}</div>
        <div class="card-arrow"><svg width="13" height="13" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><polyline points="6 9 12 15 18 9"/></svg></div>
      </div>
      <div class="card-body">
        <div class="detail-grid">
          <div class="detail-block"><label>Allergies</label><div class="tag-group">${aChips}</div></div>
          <div class="detail-block"><label>Medical Notes</label><div class="text-box">${esc(m.notes) || '<span style="color:var(--muted)">—</span>'}</div></div>
        </div>
        ${warn}
        <div class="action-row">
          <button class="btn btn-edit" data-mid="${m.member_id}" data-name="${esc(m.name)}" data-allg="${esc(m.allergies || '')}" data-notes="${esc(m.notes || '')}">
            <svg width="13" height="13" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M11 4H4a2 2 0 00-2 2v14a2 2 0 002 2h14a2 2 0 002-2v-7"/><path d="M18.5 2.5a2.121 2.121 0 013 3L12 15l-4 1 1-4 9.5-9.5z"/></svg>
            Edit
          </button>
          <button class="btn btn-del" data-mid="${m.member_id}" data-name="${esc(m.name)}">
            <svg width="13" height="13" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><polyline points="3 6 5 6 21 6"/><path d="M19 6l-1 14a2 2 0 01-2 2H8a2 2 0 01-2-2L5 6"/><path d="M10 11v6M14 11v6M9 6V4h6v2"/></svg>
            Delete
          </button>
        </div>
      </div>`;
    card.querySelector('.card-top').addEventListener('click', () => card.classList.toggle('expanded'));
    card.querySelector('.btn-edit').addEventListener('click', e => { e.stopPropagation(); const b = e.currentTarget; openModal(b.dataset.mid, b.dataset.name, b.dataset.allg, b.dataset.notes, true); });
    card.querySelector('.btn-del').addEventListener('click', async e => {
      e.stopPropagation(); const b = e.currentTarget;
      if (!confirm('Delete health profile for ' + b.dataset.name + '?')) return;
      const r = await api('delete_profile', 'DELETE', { member_id: parseInt(b.dataset.mid) });
      if (r.success) { showToast('Profile deleted.'); loadData(); }
      else showToast(r.error || 'Delete failed.', 'error');
    });
    return card;
  }

  function buildIncomplete(m) {
    const div = document.createElement('div');
    div.className = 'incomplete-card';
    div.innerHTML = `
      <div class="avatar empty">${initials(m.name)}</div>
      <div class="inf"><strong>${esc(m.name)}</strong><span>Health profile not added yet · ${m.role}</span></div>
      <button class="btn-add" data-mid="${m.member_id}" data-name="${esc(m.name)}">+ Add Profile</button>`;
    div.querySelector('.btn-add').addEventListener('click', e => { const b = e.currentTarget; openModal(b.dataset.mid, b.dataset.name, '', '', false); });
    return div;
  }

  function openModal(mid, name, allergies, notes, isEdit) {
    modalTitle.textContent = isEdit ? 'Edit Health Profile' : 'Add Health Profile';
    modalSub.textContent = 'for ' + name;
    modalMId.value = mid; fAllergies.value = allergies; fNotes.value = notes;
    btnSave.textContent = isEdit ? 'Save Changes' : 'Save';
    btnSave.disabled = false;
    modalOv.classList.add('open');   /* ← بدل style.display */
    setTimeout(() => fAllergies.focus(), 100);
  }

  function closeModal() {
    modalOv.classList.remove('open');
  }
  btnCancel.addEventListener('click', closeModal);
  modalOv.addEventListener('click', e => { if (e.target === modalOv) closeModal(); });

  btnSave.addEventListener('click', async () => {
    const mid = parseInt(modalMId.value); if (!mid) return;
    btnSave.disabled = true; btnSave.textContent = 'Saving…';
    const r = await api('save_profile', 'POST', { member_id: mid, allergies: fAllergies.value.trim(), notes: fNotes.value.trim() });
    if (r.success) { showToast('Profile saved!'); closeModal(); loadData(); }
    else { showToast(r.error || 'Save failed.', 'error'); btnSave.disabled = false; btnSave.textContent = 'Save'; }
  });

  tripSel.addEventListener('change', () => { st.tripId = parseInt(tripSel.value) || null; loadData(); });
  mealTog.addEventListener('change', async () => {
    if (!st.tripId) { mealTog.checked = false; return; }
    showToast('Meal toggle is for demo — add a confirmed meal activity in the itinerary.', 'error');
    mealTog.checked = st.mealActive;
  });

  loadTrips();
</script>
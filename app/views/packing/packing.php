<?php
if (!isset($trip, $currentMember, $packingItems, $tripId)) {
  header('Location: /Tripverse/app/controllers/PackingController.php' . (isset($_GET['trip_id']) ? '?trip_id=' . (int) $_GET['trip_id'] : ''));
  exit;
}
// require_once __DIR__ . '/../layout/header.php';
?>

<style>
  body {
    padding-top: 68px !important;
  }

  .sub-nav {
    position: sticky;
    top: 68px;
    z-index: 90;
    background: rgba(15, 23, 42, .95);
    backdrop-filter: blur(20px);
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 0 32px;
    height: 48px;
  }


  :root {
    --bg: #f5f9ff;
    --surface: #fff;
    --border: rgba(0, 0, 0, .08);
    --blue: #2563eb;
    --blue-dk: #1e40af;
    --blue-lt: #eaf2ff;
    --teal: #3b82f6;
    --text: #0f172a;
    --muted: #64748b;
  }

  * {
    box-sizing: border-box;
    margin: 0;
    padding: 0
  }

  html,
  body {
    margin: 0 !important;
    padding: 0 !important;
  }

  body {
    font-family: 'DM Sans', sans-serif;
    background: linear-gradient(180deg, #f5f9ff, #fff);
    color: var(--text);
    overflow-x: hidden;
    padding-top: 0 !important;
  }

  .sub-nav {
    position: sticky;
    top: 0;
    z-index: 90;
    background: rgba(15, 23, 42, .95);
    backdrop-filter: blur(20px);
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 0 32px;
    height: 48px;
  }

  .nav-tab {
    color: rgba(255, 255, 255, .6);
    padding: 6px 12px;
    border-radius: 8px;
    text-decoration: none;
    font-size: .78rem;
  }

  .nav-tab:hover {
    color: #fff;
    background: rgba(255, 255, 255, .1)
  }

  .nav-tab.active {
    background: var(--blue);
    color: #fff
  }

  .avatar-pill {
    display: flex;
    align-items: center;
    gap: 8px;
    background: rgba(255, 255, 255, .1);
    padding: 4px 10px;
    border-radius: 20px;
  }

  .av-circle {
    width: 26px;
    height: 26px;
    border-radius: 50%;
    background: var(--blue);
    color: #fff;
    display: flex;
    align-items: center;
    justify-content: center;
    font-weight: 700;
    font-size: .75rem;
  }

  .hero {
    max-width: 1000px;
    margin: 16px auto 0;
    padding: 0 20px;
    display: flex;
    flex-direction: column;
  }

  .hero h1 {
    font-family: 'Playfair Display', serif;
    font-size: 2.4rem;
    line-height: 1.1;
  }

  .hero h1 .g {
    color: var(--blue)
  }

  .hero h1 .t {
    color: var(--teal)
  }

  .hero-sub {
    margin-top: 6px;
    color: var(--muted);
    font-size: .9rem;
  }

  .trip-badge {
    margin-top: 10px;
    background: #fff;
    border: 1px solid var(--border);
    padding: 10px 12px;
    border-radius: 10px;
    display: inline-block;
  }

  .main {
    max-width: 1000px;
    margin: 12px auto;
    padding: 0 20px 40px;
  }

  .gen-btn {
    background: linear-gradient(135deg, var(--blue), var(--blue-dk));
    color: #fff;
    border: none;
    padding: 10px 18px;
    border-radius: 10px;
    font-weight: 700;
    cursor: pointer;
    margin-bottom: 16px;
    transition: opacity .2s;
  }

  .gen-btn:disabled {
    opacity: .6;
    cursor: not-allowed
  }

  .stats-row {
    display: flex;
    gap: 10px;
    margin: 18px 0;
    flex-wrap: wrap;
  }

  .stat-chip {
    background: #fff;
    border: 1px solid var(--border);
    padding: 10px 14px;
    border-radius: 10px;
    min-width: 120px;
  }

  .stat-chip.gold {
    background: var(--blue-lt);
    border-color: rgba(37, 99, 235, .2);
  }

  .snum {
    font-size: 1.3rem;
    font-weight: 700;
    line-height: 1
  }

  .slbl {
    font-size: .7rem;
    color: var(--muted);
    margin-top: 2px
  }

  .progress-wrap {
    margin: 18px 0
  }

  .progress-label {
    display: flex;
    justify-content: space-between;
    font-size: .75rem;
    color: var(--muted);
    margin-bottom: 6px;
  }

  .progress-bar {
    height: 6px;
    background: #e5e7eb;
    border-radius: 10px;
    overflow: hidden;
  }

  .progress-fill {
    height: 100%;
    background: linear-gradient(90deg, var(--blue), var(--teal));
    transition: width .4s ease;
  }

  .items-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(160px, 1fr));
    gap: 10px;
    margin-top: 16px;
  }

  .item-card {
    background: #fff;
    border: 1px solid var(--border);
    border-radius: 12px;
    padding: 12px;
    cursor: pointer;
    position: relative;
    transition: .2s;
  }

  .item-card:hover {
    transform: translateY(-2px);
    box-shadow: 0 6px 18px rgba(0, 0, 0, .08);
  }

  .item-card.packed {
    background: var(--blue-lt);
    border-color: rgba(37, 99, 235, .25);
  }

  .item-check {
    width: 18px;
    height: 18px;
    border-radius: 4px;
    border: 1px solid var(--border);
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: .7rem;
  }

  .item-card.packed .item-check {
    background: var(--blue);
    border-color: var(--blue);
    color: #fff;
  }

  .item-name {
    margin-top: 6px;
    font-size: .85rem
  }

  .item-delete {
    position: absolute;
    top: 6px;
    right: 8px;
    background: none;
    border: none;
    color: var(--muted);
    font-size: .75rem;
    cursor: pointer;
    opacity: 0;
    transition: opacity .2s;
  }

  .item-card:hover .item-delete {
    opacity: 1
  }

  .item-delete:hover {
    color: #ef4444
  }

  .add-row {
    display: flex;
    gap: 8px;
    margin-top: 14px
  }

  .add-input {
    flex: 1;
    padding: 10px;
    border: 1px solid var(--border);
    border-radius: 10px;
    outline: none;
    font-family: inherit;
  }

  .add-input:focus {
    border-color: var(--blue)
  }

  .add-btn {
    background: var(--blue);
    color: #fff;
    border: none;
    padding: 10px 14px;
    border-radius: 10px;
    cursor: pointer;
    font-weight: 600;
    transition: background .2s;
  }

  .add-btn:hover {
    background: var(--blue-dk)
  }

  .empty-state {
    text-align: center;
    padding: 40px 20px;
    color: var(--muted);
    font-size: .9rem;
  }

  .toast {
    position: fixed;
    bottom: 20px;
    right: 20px;
    background: #0f172a;
    color: #fff;
    padding: 10px 14px;
    border-radius: 10px;
    font-size: .8rem;
    opacity: 0;
    transform: translateY(20px);
    transition: .3s;
    z-index: 999;
  }

  .toast.show {
    opacity: 1;
    transform: translateY(0)
  }

  @keyframes spin {
    to {
      transform: rotate(360deg)
    }
  }

  .spin {
    animation: spin .8s linear infinite;
    display: inline-block
  }
</style>

<!-- Sub Nav -->
<nav class="sub-nav">
  <div style="display:flex;gap:4px">
    <a href="/Tripverse/app/views/documents.php" class="nav-tab">Document</a>
    <a href="/Tripverse/app/views/packing/packing.php" class="nav-tab active">Packing</a>
    <a href="/Tripverse/app/views/health/health.php" class="nav-tab">Health</a>
    <a href="/Tripverse/app/views/packing/tracker.php" class="nav-tab">Tracker</a>
  </div>
  <div class="avatar-pill">
    <div class="av-circle"><?= htmlspecialchars(mb_substr($currentMember['name'], 0, 1)) ?></div>
    <span style="color:#fff;font-size:.8rem"><?= htmlspecialchars($currentMember['name']) ?></span>
    <?php if ($currentMember['role'] === 'leader'): ?>
      <span style="background:var(--blue);color:#fff;font-size:.65rem;padding:2px 6px;border-radius:6px">Leader</span>
    <?php endif ?>
  </div>
</nav>

<!-- Hero -->
<div class="hero">
  <h1><span class="g">Pack</span><span class="t">ing</span> List</h1>
  <p class="hero-sub">Track what you're bringing for the trip</p>
  <div class="trip-badge">
    <strong><?= htmlspecialchars($trip['trip_name']) ?></strong>
    &nbsp;·&nbsp;
    <?= htmlspecialchars($trip['destination']) ?>
    &nbsp;·&nbsp;
    <?= date('M d', strtotime($trip['start_date'])) ?> – <?= date('M d', strtotime($trip['end_date'])) ?>
  </div>
</div>

<!-- Main -->
<div class="main">

  <button class="gen-btn" id="genBtn" onclick="generateItems()">
    ✨ Suggest Items
  </button>

  <div class="stats-row">
    <div class="stat-chip gold">
      <div class="snum" id="statPacked"><?= $packedItems ?></div>
      <div class="slbl">Packed</div>
    </div>
    <div class="stat-chip">
      <div class="snum" id="statTotal"><?= $totalItems ?></div>
      <div class="slbl">Total Items</div>
    </div>
    <div class="stat-chip">
      <div class="snum" id="statPct"><?= $pct ?>%</div>
      <div class="slbl">Progress</div>
    </div>
  </div>

  <div class="progress-wrap">
    <div class="progress-label">
      <span>Overall Progress</span>
      <span id="pctLabel"><?= $pct ?>%</span>
    </div>
    <div class="progress-bar">
      <div class="progress-fill" id="progressFill" style="width:<?= $pct ?>%"></div>
    </div>
  </div>

  <div class="items-grid" id="itemsGrid">
    <?php if (empty($packingItems)): ?>
      <div class="empty-state" id="emptyState" style="grid-column:1/-1">
        No items yet. Add some below or click <strong>Suggest Items</strong>.
      </div>
    <?php else: ?>
      <?php foreach ($packingItems as $item): ?>
        <div class="item-card <?= $item['is_packed'] ? 'packed' : '' ?>" id="card-<?= $item['item_id'] ?>"
          onclick="togglePack(<?= $item['item_id'] ?>)">
          <div class="item-check"><?= $item['is_packed'] ? '✓' : '' ?></div>
          <div class="item-name"><?= htmlspecialchars($item['name']) ?></div>
          <button class="item-delete" onclick="event.stopPropagation(); deleteItem(<?= $item['item_id'] ?>)"
            title="Remove">✕</button>
        </div>
      <?php endforeach ?>
    <?php endif ?>
  </div>

  <div class="add-row">
    <input type="text" class="add-input" id="newItem" placeholder="Add item (e.g. Sunscreen)…"
      onkeydown="if(event.key==='Enter') addItem()">
    <button class="add-btn" onclick="addItem()">+ Add</button>
  </div>

</div>

<div class="toast" id="toast"></div>

<script>
  const TRIP_ID = <?= $tripId ?>;
  let totalItems = <?= $totalItems ?>;
  let packedItems = <?= $packedItems ?>;

  function toast(msg) {
    const t = document.getElementById('toast');
    t.textContent = msg;
    t.classList.add('show');
    setTimeout(() => t.classList.remove('show'), 2200);
  }

  function updateStats() {
    const pct = totalItems > 0 ? Math.round((packedItems / totalItems) * 100) : 0;
    document.getElementById('statPacked').textContent = packedItems;
    document.getElementById('statTotal').textContent = totalItems;
    document.getElementById('statPct').textContent = pct + '%';
    document.getElementById('pctLabel').textContent = pct + '%';
    document.getElementById('progressFill').style.width = pct + '%';
  }

  function removeEmptyState() {
    const el = document.getElementById('emptyState');
    if (el) el.remove();
  }

  async function togglePack(itemId) {
    const card = document.getElementById('card-' + itemId);
    const fd = new FormData();
    fd.append('action', 'toggle_pack');
    fd.append('item_id', itemId);
    const res = await fetch('', { method: 'POST', body: fd });
    const data = await res.json();
    if (data.success) {
      const check = card.querySelector('.item-check');
      if (data.packed) {
        card.classList.add('packed');
        check.textContent = '✓';
        packedItems++;
        toast('✓ Marked as packed');
      } else {
        card.classList.remove('packed');
        check.textContent = '';
        packedItems--;
        toast('Unmarked');
      }
      updateStats();
    }
  }

  async function addItem() {
    const input = document.getElementById('newItem');
    const name = input.value.trim();
    if (!name) return;
    const fd = new FormData();
    fd.append('action', 'add_item');
    fd.append('name', name);
    const res = await fetch('', { method: 'POST', body: fd });
    const data = await res.json();
    if (data.success) {
      removeEmptyState();
      const grid = document.getElementById('itemsGrid');
      const card = document.createElement('div');
      card.className = 'item-card';
      card.id = 'card-' + data.item_id;
      card.setAttribute('onclick', `togglePack(${data.item_id})`);
      card.innerHTML = `
        <div class="item-check"></div>
        <div class="item-name">${escHtml(data.name)}</div>
        <button class="item-delete"
                onclick="event.stopPropagation(); deleteItem(${data.item_id})"
                title="Remove">✕</button>`;
      grid.appendChild(card);
      totalItems++;
      updateStats();
      input.value = '';
      toast('Item added');
    }
  }

  async function deleteItem(itemId) {
    if (!confirm('Remove this item?')) return;
    const fd = new FormData();
    fd.append('action', 'delete_item');
    fd.append('item_id', itemId);
    const res = await fetch('', { method: 'POST', body: fd });
    const data = await res.json();
    if (data.success) {
      const card = document.getElementById('card-' + itemId);
      if (card.classList.contains('packed')) packedItems--;
      card.remove();
      totalItems--;
      updateStats();
      toast('Item removed');
    }
  }

  async function generateItems() {
    const btn = document.getElementById('genBtn');
    btn.disabled = true;
    btn.innerHTML = '<span class="spin">⟳</span> Generating…';
    const fd = new FormData();
    fd.append('action', 'generate');
    const res = await fetch('', { method: 'POST', body: fd });
    const data = await res.json();
    btn.disabled = false;
    btn.innerHTML = '✨ Suggest Items';
    if (data.success) {
      if (data.inserted > 0) {
        toast(`Added ${data.inserted} suggested items — refreshing…`);
        setTimeout(() => location.reload(), 1000);
      } else {
        toast('All suggested items already exist');
      }
    }
  }

  function escHtml(str) {
    const d = document.createElement('div');
    d.textContent = str;
    return d.innerHTML;
  }
</script>

<?php // require_once __DIR__ . '/../layout/footer.php'; ?>
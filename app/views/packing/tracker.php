<?php require_once __DIR__ . '/../layout/header.php'; ?>
<div class="feature-nav">
    <a href="/Tripverse/app/views/documents.php" class="feature-link">
        Documents
    </a>
    <a href="/Tripverse/app/views/health/health.php" class="feature-link">
        Health
    </a>
    <a href="/Tripverse/app/views/packing/packing.php" class="feature-link">
        Packing
    </a>
    <a href="/Tripverse/app/views/packing/tracker.php" class="feature-link active">
        Tracker
    </a>
</div>




<div class="container">

    <div class="topbar">

        <div class="title">
            <h1>Trip Tracker</h1>
            <p>Track all your important trip tasks.</p>
        </div>

        <button class="btn" id="openModal">
            + Add Task
        </button>

    </div>

    <div class="trip-select">
        <select id="tripSelect">
            <option value="">Select Trip</option>
        </select>
    </div>

    <div class="cards" id="cards">
        <div class="empty">No tasks yet.</div>
    </div>

</div>

<!-- Modal -->
<div class="modal" id="modal">

    <div class="modal-box">

        <h2>Add Task</h2>

        <input type="text" id="taskInput" placeholder="Enter task name">

        <div class="modal-actions">
            <button class="cancel-btn" id="closeModal">Cancel</button>
            <button class="btn" id="saveTask">Save</button>
        </div>

    </div>

</div>

<style>
    * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
    }

    :root {
        --primary: #2563EB;
        --bg: #F8FBFF;
        --card: #fff;
        --text: #183153;
        --muted: #6B7280;
        --border: #C7D7FE;
        --danger: #EF4444;
        --radius: 16px;
    }

    body {
        background: var(--bg);
        font-family: Arial;
        color: var(--text);
    }

    /* 
    .feature-nav {
        display: flex !important;
        background: red !important;
        padding: 20px !important;
        border: 3px solid black !important;
        position: relative !important;
        z-index: 9999 !important;
    } */
    .feature-nav {
        display: flex;
        gap: 15px;
        padding: 15px;
        background: #fff;
        border-bottom: 1px solid #C7D7FE;

        position: relative;
        z-index: 10;

        margin-top: 70px;
        /* 👈 أهم سطر */
    }

    .feature-nav {
        display: flex;
        gap: 15px;
        padding: 15px;
        background: #fff;
        border-bottom: 1px solid var(--border);
    }

    .feature-link {
        text-decoration: none;
        color: var(--text);
        padding: 8px 12px;
        border-radius: 10px;
    }

    .feature-link.active {
        background: var(--primary);
        color: white;
    }

    .container {
        width: 90%;
        max-width: 820px;
        margin: 40px auto;
    }

    .topbar {
        display: flex;
        justify-content: space-between;
        margin-bottom: 20px;
    }

    .btn {
        background: var(--primary);
        color: white;
        border: none;
        padding: 10px 14px;
        border-radius: 12px;
        cursor: pointer;
    }

    .trip-select select {
        width: 100%;
        padding: 12px;
        border: 1px solid var(--border);
        border-radius: 10px;
        margin-bottom: 20px;
    }

    .card {
        background: var(--card);
        padding: 15px;
        border: 1px solid var(--border);
        border-radius: var(--radius);
        display: flex;
        justify-content: space-between;
        margin-bottom: 10px;
    }

    .delete-btn {
        background: #fee2e2;
        color: var(--danger);
        border: none;
        padding: 8px 10px;
        border-radius: 8px;
        cursor: pointer;
    }

    .empty {
        text-align: center;
        padding: 40px;
        color: var(--muted);
        border: 1px dashed var(--border);
        border-radius: var(--radius);
        background: #fff;
    }

    .modal {
        position: fixed;
        inset: 0;
        background: rgba(0, 0, 0, 0.4);
        display: none;
        justify-content: center;
        align-items: center;
    }

    .modal.active {
        display: flex;
    }

    .modal-box {
        background: #fff;
        padding: 20px;
        border-radius: 15px;
        width: 90%;
        max-width: 400px;
    }

    .modal-box input {
        width: 100%;
        padding: 10px;
        margin-bottom: 15px;
    }

    .modal-actions {
        display: flex;
        justify-content: flex-end;
        gap: 10px;
    }

    .cancel-btn {
        background: #eee;
        border: none;
        padding: 10px;
        border-radius: 10px;
        cursor: pointer;
    }
</style>

<script>
    const API = '/Tripverse/app/controllers/TrackerController.php';

    const tripSelect = document.getElementById('tripSelect');
    const cards = document.getElementById('cards');

    const modal = document.getElementById('modal');
    const openModal = document.getElementById('openModal');
    const closeModal = document.getElementById('closeModal');
    const saveTask = document.getElementById('saveTask');
    const taskInput = document.getElementById('taskInput');

    let tripId = null;

    async function api(action, method = 'GET', body = null, qp = {}) {

        const url = new URL(API, location.href);
        url.searchParams.set('action', action);

        Object.entries(qp).forEach(([k, v]) => {
            url.searchParams.set(k, v);
        });

        const options = {
            method,
            headers: { 'Content-Type': 'application/json' }
        };

        if (body) options.body = JSON.stringify(body);

        const res = await fetch(url, options);
        return res.json();
    }

    async function loadTrips() {
        const data = await api('get_trips');
        if (!data.success) return;

        tripSelect.innerHTML = '<option value="">Select Trip</option>';

        data.trips.forEach(trip => {
            const option = document.createElement('option');
            option.value = trip.id;
            option.textContent = trip.trip_name + ' - ' + trip.destination;
            tripSelect.appendChild(option);
        });
    }

    async function loadTasks() {
        if (!tripId) return;

        const data = await api('get_items', 'GET', null, { trip_id: tripId });
        if (!data.success) return;

        cards.innerHTML = '';

        if (data.items.length === 0) {
            cards.innerHTML = `<div class="empty">No tasks yet.</div>`;
            return;
        }

        data.items.forEach(item => {
            const card = document.createElement('div');
            card.className = 'card';

            card.innerHTML = `
                <div>${item.title}</div>
                <button class="delete-btn" onclick="deleteTask(${item.id})">Delete</button>
            `;

            cards.appendChild(card);
        });
    }

    async function deleteTask(id) {
        await api('delete_item', 'DELETE', { id });
        loadTasks();
    }

    saveTask.addEventListener('click', async () => {
        const title = taskInput.value.trim();
        if (!title || !tripId) return;

        await api('add_item', 'POST', {
            trip_id: tripId,
            title
        });

        taskInput.value = '';
        modal.classList.remove('active');
        loadTasks();
    });

    tripSelect.addEventListener('change', () => {
        tripId = tripSelect.value;
        loadTasks();
    });

    openModal.onclick = () => modal.classList.add('active');
    closeModal.onclick = () => modal.classList.remove('active');

    loadTrips();
</script>

<!-- <?php require_once __DIR__ . '/../layout/footer.php'; ?> -->
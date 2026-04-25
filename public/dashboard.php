<div class="container">
    <header class="header">
        <h1>👋 Welcome, <span id="userName"></span></h1>
        <a href="?page=logout" class="btn btn-secondary">Logout</a>
    </header>

    <div class="status-card">
        <div class="status-indicator" id="statusIndicator">🔴 Not Clocked In</div>
        <div class="time-display" id="currentTime">00:00:00</div>
        
        <div class="action-buttons">
            <button id="clockBtn" class="btn btn-primary btn-large">⏰ Clock In</button>
            <button id="breakBtn" class="btn btn-secondary btn-large" disabled>☕ Start Break</button>
        </div>
    </div>

    <div class="today-stats">
        <div class="stat">
            <div class="stat-value" id="todayHours">0h 0m</div>
            <div class="stat-label">Today Worked</div>
        </div>
        <div class="stat">
            <div class="stat-value" id="breakHours">0h 0m</div>
            <div class="stat-label">Break Time</div>
        </div>
    </div>
</div>

<script>
let status = { working: false, onBreak: false, clockInTime: null };
let timerInterval = null;

async function loadStatus() {
    const res = await fetch('api/time.php?action=status');
    const data = await res.json();
    status = data;
    updateUI();
}

function updateUI() {
    const indicator = document.getElementById('statusIndicator');
    const clockBtn = document.getElementById('clockBtn');
    const breakBtn = document.getElementById('breakBtn');

    if(status.working) {
        if(status.onBreak) {
            indicator.textContent = '🟡 On Break';
            indicator.className = 'status-indicator status-break';
            breakBtn.textContent = '✅ End Break';
        } else {
            indicator.textContent = '🟢 Working';
            indicator.className = 'status-indicator status-working';
            breakBtn.textContent = '☕ Start Break';
        }
        clockBtn.textContent = '🏠 Clock Out';
        breakBtn.disabled = false;
        startTimer();
    } else {
        indicator.textContent = '🔴 Not Clocked In';
        indicator.className = 'status-indicator status-off';
        clockBtn.textContent = '⏰ Clock In';
        breakBtn.disabled = true;
        stopTimer();
    }

    document.getElementById('todayHours').textContent = formatTime(status.todayWorked || 0);
    document.getElementById('breakHours').textContent = formatTime(status.todayBreak || 0);
}

function formatTime(seconds) {
    const h = Math.floor(seconds / 3600);
    const m = Math.floor((seconds % 3600) / 60);
    return `${h}h ${m}m`;
}

function startTimer() {
    stopTimer();
    timerInterval = setInterval(() => {
        const elapsed = Math.floor(Date.now() / 1000) - status.clockInTime;
        document.getElementById('currentTime').textContent = new Date(elapsed * 1000).toISOString().substr(11, 8);
    }, 1000);
}

function stopTimer() {
    if(timerInterval) clearInterval(timerInterval);
}

document.getElementById('clockBtn').addEventListener('click', async () => {
    await fetch('api/time.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ action: status.working ? 'clockout' : 'clockin' })
    });
    loadStatus();
});

document.getElementById('breakBtn').addEventListener('click', async () => {
    await fetch('api/time.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ action: status.onBreak ? 'endbreak' : 'startbreak' })
    });
    loadStatus();
});

// Load initial status
loadStatus();
setInterval(loadStatus, 30000);
</script>
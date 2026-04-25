<div class="container">
    <h2>📋 Project Time Tracking</h2>

    <div class="status-card">
        <div class="form-group">
            <label>Select Project</label>
            <select id="projectSelect" class="form-control">
                <?php
                $db = Database::getInstance();
                $stmt = $db->query("SELECT p.id, p.name FROM projects p 
                    JOIN project_assignments pa ON p.id = pa.project_id 
                    WHERE pa.user_id = ?", [$_SESSION['user_id']]);
                $projects = $stmt->fetchAll(PDO::FETCH_ASSOC);
                
                foreach($projects as $p) {
                    echo "<option value=\"{$p['id']}\">{$p['name']}</option>";
                }
                ?>
            </select>
        </div>
        
        <button id="projectBtn" class="btn btn-primary btn-full">▶ Start Tracking</button>
    </div>

    <h3>Today's Logs</h3>
    <table class="table">
        <thead>
            <tr>
                <th>Project</th>
                <th>Start</th>
                <th>End</th>
                <th>Duration</th>
            </tr>
        </thead>
        <tbody id="projectLogs">
        </tbody>
    </table>
</div>

<script>
let tracking = false;

async function loadLogs() {
    const res = await fetch('api/projects.php?action=today');
    const logs = await res.json();
    
    const tbody = document.getElementById('projectLogs');
    tbody.innerHTML = '';
    
    logs.forEach(log => {
        const start = new Date(log.start_time).toLocaleTimeString().substr(0,5);
        const end = log.end_time ? new Date(log.end_time).toLocaleTimeString().substr(0,5) : '⏳ Active';
        const dur = log.total_seconds > 0 ? Math.round(log.total_seconds/60) + ' min' : '-';
        
        tbody.innerHTML += `<tr>
            <td>${log.name}</td>
            <td>${start}</td>
            <td>${end}</td>
            <td>${dur}</td>
        </tr>`;
    });
}

document.getElementById('projectBtn').addEventListener('click', async () => {
    const projectId = document.getElementById('projectSelect').value;
    
    await fetch('api/projects.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ action: tracking ? 'stop' : 'start', project_id: projectId })
    });
    
    tracking = !tracking;
    document.getElementById('projectBtn').textContent = tracking ? '⏹ Stop Tracking' : '▶ Start Tracking';
    loadLogs();
});

loadLogs();
</script>
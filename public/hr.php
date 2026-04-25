<div class="container" style="max-width:900px;">
    <h2>🏢 HR Dashboard</h2>

    <h3>📅 This Week's Hours</h3>
    <div style="overflow-x:auto;">
        <table class="table" id="hrTable">
            <thead>
                <tr>
                    <th>Employee</th><th>Department</th>
                    <th>Mon</th><th>Tue</th><th>Wed</th><th>Thu</th><th>Fri</th>
                    <th>Total</th>
                </tr>
            </thead>
            <tbody id="hrBody"></tbody>
        </table>
    </div>

    <h3 style="margin-top:30px;">🔧 Correction Requests</h3>
    <table class="table">
        <thead><tr><th>Date</th><th>Employee</th><th>Description</th><th>Status</th><th>Actions</th></tr></thead>
        <tbody id="incidentsList"></tbody>
    </table>

    <h3 style="margin-top:30px;">🏖 Absence Requests</h3>
    <table class="table">
        <thead><tr><th>Date</th><th>Employee</th><th>Reason</th><th>Status</th><th>Actions</th></tr></thead>
        <tbody id="absencesList"></tbody>
    </table>
</div>

<script>
function fmtHrs(sec) {
    if (!sec || sec == 0) return '-';
    const h = Math.floor(sec / 3600), m = Math.floor((sec % 3600) / 60);
    return h + 'h ' + m + 'm';
}

function statusBadge(s) {
    const c = {pending:'#d97706', approved:'#16a34a', rejected:'#dc2626'};
    return `<span style="color:${c[s]||'#333'};font-weight:500;">${s}</span>`;
}

async function loadHrReport() {
    const res  = await fetch('api/admin.php?action=hr_report');
    const rows = await res.json();

    const users = {};
    rows.forEach(r => {
        if (!users[r.id]) {
            users[r.id] = {
                name: r.name, dept: r.department,
                schedStart: r.schedule_start || '09:00',
                schedEnd:   r.schedule_end   || '17:00',
                days: {}
            };
        }
        if (r.day) users[r.id].days[r.day] = parseInt(r.day_total) || 0;
    });

    const today = new Date();
    const mon   = new Date(today);
    mon.setDate(today.getDate() - ((today.getDay() + 6) % 7));
    const weekDays = [];
    for (let i = 0; i < 5; i++) {
        const d = new Date(mon);
        d.setDate(mon.getDate() + i);
        weekDays.push(d.toISOString().split('T')[0]);
    }

    const tbody   = document.getElementById('hrBody');
    tbody.innerHTML = '';
    const todayStr = today.toISOString().split('T')[0];

    Object.values(users).forEach(u => {
        const [sh, sm] = u.schedStart.split(':').map(Number);
        const [eh, em] = u.schedEnd.split(':').map(Number);
        const expected = ((eh * 60 + em) - (sh * 60 + sm)) * 60;

        let totalSec = 0;
        let cells = '';
        weekDays.forEach(day => {
            const sec    = u.days[day] || 0;
            totalSec    += sec;
            const future = day > todayStr;
            let style = '';
            if (!future && sec === 0)       style = 'color:#dc2626;font-weight:500;';
            else if (!future && sec < expected) style = 'color:#d97706;font-weight:500;';
            cells += `<td style="${style}">${future ? '–' : fmtHrs(sec)}</td>`;
        });

        tbody.innerHTML += `<tr>
            <td>${u.name}</td>
            <td>${u.dept || 'General'}</td>
            ${cells}
            <td><strong>${fmtHrs(totalSec)}</strong></td>
        </tr>`;
    });
}

async function loadIncidents() {
    const res   = await fetch('api/admin.php?action=list_incidents');
    const items = await res.json();
    const tbody = document.getElementById('incidentsList');
    if (!items.length) {
        tbody.innerHTML = '<tr><td colspan="5" style="color:#64748b;">No incidents found.</td></tr>';
        return;
    }
    tbody.innerHTML = '';
    items.forEach(i => {
        const actions = i.status === 'pending'
            ? `<button class="btn" style="padding:4px 8px;font-size:12px;background:#16a34a;color:white;" onclick="updateIncident(${i.id},'approved')">✅ Approve</button>
               <button class="btn" style="padding:4px 8px;font-size:12px;background:#dc2626;color:white;margin-left:4px;" onclick="updateIncident(${i.id},'rejected')">❌ Reject</button>`
            : '-';
        tbody.innerHTML += `<tr>
            <td>${i.date}</td><td>${i.user_name}</td>
            <td>${i.description}</td><td>${statusBadge(i.status)}</td>
            <td>${actions}</td>
        </tr>`;
    });
}

async function updateIncident(id, status) {
    await fetch('api/admin.php', {
        method: 'POST', headers: {'Content-Type':'application/json'},
        body: JSON.stringify({action:'update_incident', id, status})
    });
    loadIncidents();
}

async function loadAbsences() {
    const res   = await fetch('api/admin.php?action=list_absences');
    const items = await res.json();
    const tbody = document.getElementById('absencesList');
    if (!items.length) {
        tbody.innerHTML = '<tr><td colspan="5" style="color:#64748b;">No absence requests found.</td></tr>';
        return;
    }
    tbody.innerHTML = '';
    items.forEach(a => {
        const actions = a.status === 'pending'
            ? `<button class="btn" style="padding:4px 8px;font-size:12px;background:#16a34a;color:white;" onclick="updateAbsence(${a.id},'approved')">✅ Approve</button>
               <button class="btn" style="padding:4px 8px;font-size:12px;background:#dc2626;color:white;margin-left:4px;" onclick="updateAbsence(${a.id},'rejected')">❌ Reject</button>`
            : '-';
        tbody.innerHTML += `<tr>
            <td>${a.date}</td><td>${a.user_name}</td>
            <td>${a.reason || '-'}</td><td>${statusBadge(a.status)}</td>
            <td>${actions}</td>
        </tr>`;
    });
}

async function updateAbsence(id, status) {
    await fetch('api/admin.php', {
        method: 'POST', headers: {'Content-Type':'application/json'},
        body: JSON.stringify({action:'update_absence', id, status})
    });
    loadAbsences();
}

loadHrReport();
loadIncidents();
loadAbsences();
</script>
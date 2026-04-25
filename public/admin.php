<div class="container" style="max-width:900px;">
    <h2>👑 Admin Dashboard</h2>

    <h3>📋 Employee Status</h3>
    <table class="table" id="statusTable">
        <thead><tr>
            <th>Employee</th><th>Department</th><th>Status</th>
            <th>Clock In</th><th>Hours Today</th><th>Project</th>
        </tr></thead>
        <tbody id="employeeStatus"></tbody>
    </table>

    <h3>⚠️ Compliance Alerts</h3>
    <div id="alerts" style="margin-bottom:20px;"></div>

    <h3>📊 Project Summary</h3>
    <table class="table">
        <thead><tr><th>Project</th><th>Total Hours</th><th>Members</th></tr></thead>
        <tbody id="projectSummary"></tbody>
    </table>

    <!-- Manage Users (collapsible) -->
    <div style="margin-top:30px;">
        <button class="btn btn-secondary" onclick="toggleSection('usersSection', this)">
            👥 Manage Users ▼
        </button>
        <div id="usersSection" style="display:none; margin-top:15px;">
            <table class="table">
                <thead><tr>
                    <th>Name</th><th>Email</th><th>Role</th><th>Department</th>
                    <th>Schedule</th><th>Actions</th>
                </tr></thead>
                <tbody id="usersList"></tbody>
            </table>
            <div id="editUserForm" style="display:none; background:white; padding:20px; border-radius:8px; margin-top:10px;">
                <h4>✏️ Edit User</h4>
                <input type="hidden" id="editUserId">
                <div class="form-group"><label>Name</label><input type="text" id="editName" class="form-control"></div>
                <div class="form-group"><label>Email</label><input type="email" id="editEmail" class="form-control"></div>
                <div class="form-group"><label>Department</label><input type="text" id="editDepartment" class="form-control"></div>
                <div class="form-group"><label>Schedule Start</label><input type="time" id="editScheduleStart" class="form-control"></div>
                <div class="form-group"><label>Schedule End</label><input type="time" id="editScheduleEnd" class="form-control"></div>
                <div class="form-group"><label>New Password <small>(leave blank to keep current)</small></label><input type="password" id="editPassword" class="form-control"></div>
                <div style="display:flex; gap:10px; margin-top:10px;">
                    <button class="btn btn-primary" onclick="saveUser()">💾 Save</button>
                    <button class="btn btn-secondary" onclick="document.getElementById('editUserForm').style.display='none'">Cancel</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Manage Projects (collapsible) -->
    <div style="margin-top:20px; margin-bottom:40px;">
        <button class="btn btn-secondary" onclick="toggleSection('projectsSection', this)">
            🗂 Manage Projects ▼
        </button>
        <div id="projectsSection" style="display:none; margin-top:15px;">
            <div style="background:white; padding:20px; border-radius:8px; margin-bottom:15px;">
                <h4>➕ New Project</h4>
                <div class="form-group"><label>Name</label><input type="text" id="newProjectName" class="form-control"></div>
                <div class="form-group"><label>Description</label><input type="text" id="newProjectDesc" class="form-control"></div>
                <div class="form-group">
                    <label>Members (hold Ctrl/Cmd to select multiple)</label>
                    <select id="newProjectMembers" multiple class="form-control" style="height:120px;"></select>
                </div>
                <button class="btn btn-primary" onclick="createProject()" style="margin-top:10px;">Create Project</button>
            </div>
            <table class="table">
                <thead><tr><th>Name</th><th>Description</th><th>Members</th><th>Actions</th></tr></thead>
                <tbody id="projectsList"></tbody>
            </table>
            <div id="editProjectForm" style="display:none; background:white; padding:20px; border-radius:8px; margin-top:10px;">
                <h4>✏️ Edit Project</h4>
                <input type="hidden" id="editProjectId">
                <div class="form-group"><label>Name</label><input type="text" id="editProjectName" class="form-control"></div>
                <div class="form-group"><label>Description</label><input type="text" id="editProjectDesc" class="form-control"></div>
                <div class="form-group">
                    <label>Members</label>
                    <select id="editProjectMembers" multiple class="form-control" style="height:120px;"></select>
                </div>
                <div style="display:flex; gap:10px; margin-top:10px;">
                    <button class="btn btn-primary" onclick="saveProject()">💾 Save</button>
                    <button class="btn btn-secondary" onclick="document.getElementById('editProjectForm').style.display='none'">Cancel</button>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function toggleSection(id, btn) {
    const el   = document.getElementById(id);
    const open = el.style.display === 'none';
    el.style.display = open ? 'block' : 'none';
    btn.textContent  = btn.textContent.replace(open ? '▼' : '▲', open ? '▲' : '▼');
    if (open) {
        if (id === 'usersSection')    loadUsers();
        if (id === 'projectsSection') { loadProjectsAdmin(); loadUsersForSelect(); }
    }
}

function fmt(sec) {
    const h = Math.floor(sec / 3600), m = Math.floor((sec % 3600) / 60);
    return h + 'h ' + m + 'm';
}

async function loadAdminData() {
    const [empRes, projRes] = await Promise.all([
        fetch('api/admin.php?action=all_status'),
        fetch('api/admin.php?action=project_summary'),
    ]);
    const employees = await empRes.json();
    const projects  = await projRes.json();

    const tbody = document.getElementById('employeeStatus');
    tbody.innerHTML = '';
    const alerts = [];

    employees.forEach(emp => {
        const badge = emp.working
            ? (emp.on_break
                ? '<span class="badge-break">🟡 On Break</span>'
                : '<span class="badge-working">🟢 Working</span>')
            : '<span class="badge-off">🔴 Not clocked</span>';
        const ci = emp.clock_in
            ? new Date(emp.clock_in + 'Z').toLocaleTimeString([], {hour:'2-digit', minute:'2-digit'})
            : '-';
        tbody.innerHTML += `<tr>
            <td>${emp.name}</td>
            <td>${emp.department || 'General'}</td>
            <td>${badge}</td>
            <td>${ci}</td>
            <td>${emp.today_hours > 0 ? fmt(emp.today_hours) : '-'}</td>
            <td>${emp.project || '-'}</td>
        </tr>`;
        const dow = new Date().getDay();
        if (!emp.working && emp.today_hours === 0 && dow !== 0 && dow !== 6) {
            alerts.push(`❌ <strong>${emp.name}</strong> — No clock-in today`);
        }
    });

    document.getElementById('alerts').innerHTML = alerts.length
        ? alerts.map(a => `<p class="alert-red">${a}</p>`).join('')
        : '<p style="color:#16a34a;">✅ All employees compliant today.</p>';

    const ptbody = document.getElementById('projectSummary');
    ptbody.innerHTML = '';
    projects.forEach(p => {
        ptbody.innerHTML += `<tr>
            <td>${p.name}</td>
            <td>${p.total > 0 ? fmt(p.total) : '0h 0m'}</td>
            <td>${p.employees}</td>
        </tr>`;
    });
}

// ── User management ──────────────────────────────────────────────────────────
let allUsers = [];

async function loadUsers() {
    const res = await fetch('api/admin.php?action=list_users');
    allUsers  = await res.json();
    const tbody = document.getElementById('usersList');
    tbody.innerHTML = '';
    allUsers.forEach(u => {
        tbody.innerHTML += `<tr>
            <td>${u.name}</td>
            <td>${u.email}</td>
            <td style="text-transform:capitalize;">${u.role}</td>
            <td>${u.department || 'General'}</td>
            <td>${u.schedule_start || '09:00'} – ${u.schedule_end || '17:00'}</td>
            <td style="white-space:nowrap;">
                <button class="btn btn-secondary" style="padding:6px 10px;font-size:13px;" onclick="editUser(${u.id})">✏️ Edit</button>
                <button class="btn" style="padding:6px 10px;font-size:13px;background:#dc2626;color:white;margin-left:4px;" onclick="deleteUser(${u.id},'${u.name.replace(/'/g,"\\'")}')">🗑 Delete</button>
            </td>
        </tr>`;
    });
}

function editUser(id) {
    const u = allUsers.find(x => x.id == id);
    if (!u) return;
    document.getElementById('editUserId').value        = u.id;
    document.getElementById('editName').value          = u.name;
    document.getElementById('editEmail').value         = u.email;
    document.getElementById('editDepartment').value    = u.department || 'General';
    document.getElementById('editScheduleStart').value = u.schedule_start || '09:00';
    document.getElementById('editScheduleEnd').value   = u.schedule_end   || '17:00';
    document.getElementById('editPassword').value      = '';
    document.getElementById('editUserForm').style.display = 'block';
    document.getElementById('editUserForm').scrollIntoView({behavior:'smooth'});
}

async function saveUser() {
    const res = await fetch('api/admin.php', {
        method: 'POST',
        headers: {'Content-Type':'application/json'},
        body: JSON.stringify({
            action:         'update_user',
            id:             document.getElementById('editUserId').value,
            name:           document.getElementById('editName').value,
            email:          document.getElementById('editEmail').value,
            department:     document.getElementById('editDepartment').value,
            schedule_start: document.getElementById('editScheduleStart').value,
            schedule_end:   document.getElementById('editScheduleEnd').value,
            password:       document.getElementById('editPassword').value,
        })
    });
    const data = await res.json();
    if (data.success) {
        document.getElementById('editUserForm').style.display = 'none';
        loadUsers();
    } else alert('Error: ' + (data.error || 'Unknown'));
}

async function deleteUser(id, name) {
    if (!confirm('Delete user "' + name + '"? This cannot be undone.')) return;
    const res = await fetch('api/admin.php', {
        method: 'POST',
        headers: {'Content-Type':'application/json'},
        body: JSON.stringify({action:'delete_user', id})
    });
    const data = await res.json();
    if (data.success) loadUsers();
    else alert('Error: ' + (data.error || 'Cannot delete this user'));
}

// ── Project management ───────────────────────────────────────────────────────
let allProjects = [];

async function loadUsersForSelect() {
    if (allUsers.length === 0) {
        const res = await fetch('api/admin.php?action=list_users');
        allUsers  = await res.json();
    }
    const employees = allUsers.filter(u => u.role !== 'admin');
    ['newProjectMembers','editProjectMembers'].forEach(selId => {
        const sel = document.getElementById(selId);
        sel.innerHTML = '';
        employees.forEach(u => {
            const opt = document.createElement('option');
            opt.value       = u.id;
            opt.textContent = u.name + ' (' + (u.department || 'General') + ')';
            sel.appendChild(opt);
        });
    });
}

async function loadProjectsAdmin() {
    const res   = await fetch('api/admin.php?action=list_projects');
    allProjects = await res.json();
    const tbody = document.getElementById('projectsList');
    tbody.innerHTML = '';
    allProjects.forEach(p => {
        tbody.innerHTML += `<tr>
            <td>${p.name}</td>
            <td>${p.description || '-'}</td>
            <td>${p.members || 'None'}</td>
            <td style="white-space:nowrap;">
                <button class="btn btn-secondary" style="padding:6px 10px;font-size:13px;" onclick="editProject(${p.id})">✏️ Edit</button>
                <button class="btn" style="padding:6px 10px;font-size:13px;background:#dc2626;color:white;margin-left:4px;" onclick="deleteProject(${p.id},'${p.name.replace(/'/g,"\\'")}')">🗑 Delete</button>
            </td>
        </tr>`;
    });
}

async function createProject() {
    const name = document.getElementById('newProjectName').value.trim();
    if (!name) { alert('Project name is required'); return; }
    const sel        = document.getElementById('newProjectMembers');
    const member_ids = Array.from(sel.selectedOptions).map(o => parseInt(o.value));
    const res = await fetch('api/admin.php', {
        method: 'POST',
        headers: {'Content-Type':'application/json'},
        body: JSON.stringify({
            action: 'create_project', name,
            description: document.getElementById('newProjectDesc').value,
            member_ids
        })
    });
    const data = await res.json();
    if (data.success) {
        document.getElementById('newProjectName').value = '';
        document.getElementById('newProjectDesc').value = '';
        sel.selectedIndex = -1;
        loadProjectsAdmin();
        loadAdminData();
    } else alert('Error: ' + (data.error || 'Unknown'));
}

function editProject(id) {
    const p = allProjects.find(x => x.id == id);
    if (!p) return;
    document.getElementById('editProjectId').value   = p.id;
    document.getElementById('editProjectName').value = p.name;
    document.getElementById('editProjectDesc').value = p.description || '';
    const sel = document.getElementById('editProjectMembers');
    Array.from(sel.options).forEach(opt => {
        opt.selected = p.member_ids.includes(parseInt(opt.value));
    });
    document.getElementById('editProjectForm').style.display = 'block';
    document.getElementById('editProjectForm').scrollIntoView({behavior:'smooth'});
}

async function saveProject() {
    const sel        = document.getElementById('editProjectMembers');
    const member_ids = Array.from(sel.selectedOptions).map(o => parseInt(o.value));
    const res = await fetch('api/admin.php', {
        method: 'POST',
        headers: {'Content-Type':'application/json'},
        body: JSON.stringify({
            action:      'update_project',
            id:          document.getElementById('editProjectId').value,
            name:        document.getElementById('editProjectName').value,
            description: document.getElementById('editProjectDesc').value,
            member_ids
        })
    });
    const data = await res.json();
    if (data.success) {
        document.getElementById('editProjectForm').style.display = 'none';
        loadProjectsAdmin();
        loadAdminData();
    } else alert('Error: ' + (data.error || 'Unknown'));
}

async function deleteProject(id, name) {
    if (!confirm('Delete project "' + name + '" and all its logs? This cannot be undone.')) return;
    const res = await fetch('api/admin.php', {
        method: 'POST',
        headers: {'Content-Type':'application/json'},
        body: JSON.stringify({action:'delete_project', id})
    });
    const data = await res.json();
    if (data.success) { loadProjectsAdmin(); loadAdminData(); }
    else alert('Error: ' + (data.error || 'Unknown'));
}

loadAdminData();
setInterval(loadAdminData, 30000);
</script>
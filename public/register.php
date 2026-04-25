<div class="container">
    <h2>➕ Add New User</h2>
    <div id="successMsg" style="display:none; background:#dcfce7; color:#166534; padding:12px; border-radius:8px; margin-bottom:16px;">
        ✅ User created successfully!
    </div>
    <div id="errorMsg" style="display:none; background:#fee2e2; color:#991b1b; padding:12px; border-radius:8px; margin-bottom:16px;"></div>

    <div class="status-card">
        <form id="registerForm">
            <div class="form-group">
                <label>Full Name</label>
                <input type="text" id="reg_name" class="form-control" required>
            </div>
            <div class="form-group">
                <label>Email</label>
                <input type="email" id="reg_email" class="form-control" required>
            </div>
            <div class="form-group">
                <label>Password</label>
                <input type="password" id="reg_password" class="form-control" required minlength="6">
            </div>
            <div class="form-group">
                <label>Department</label>
                <input type="text" id="reg_department" class="form-control" value="General">
            </div>
            <div class="form-group">
                <label>Role</label>
                <select id="reg_role" class="form-control">
                    <option value="employee">Employee</option>
                    <option value="hr">HR Manager</option>
                </select>
            </div>
            <div class="form-group">
                <label>Schedule Start</label>
                <input type="time" id="reg_schedule_start" class="form-control" value="09:00">
            </div>
            <div class="form-group">
                <label>Schedule End</label>
                <input type="time" id="reg_schedule_end" class="form-control" value="17:00">
            </div>
            <button type="submit" class="btn btn-primary btn-full">Create User</button>
        </form>
    </div>
</div>

<script>
document.getElementById('registerForm').addEventListener('submit', async function(e) {
    e.preventDefault();
    document.getElementById('successMsg').style.display = 'none';
    document.getElementById('errorMsg').style.display   = 'none';

    const res = await fetch('api/admin.php', {
        method: 'POST',
        headers: {'Content-Type':'application/json'},
        body: JSON.stringify({
            action:         'create_user',
            name:           document.getElementById('reg_name').value,
            email:          document.getElementById('reg_email').value,
            password:       document.getElementById('reg_password').value,
            department:     document.getElementById('reg_department').value,
            role:           document.getElementById('reg_role').value,
            schedule_start: document.getElementById('reg_schedule_start').value,
            schedule_end:   document.getElementById('reg_schedule_end').value,
        })
    });

    const data = await res.json();
    if (data.success) {
        document.getElementById('successMsg').style.display = 'block';
        this.reset();
        document.getElementById('reg_schedule_start').value = '09:00';
        document.getElementById('reg_schedule_end').value   = '17:00';
        document.getElementById('reg_department').value     = 'General';
    } else {
        const errEl = document.getElementById('errorMsg');
        errEl.textContent = '❌ Error: ' + (data.error || 'Could not create user');
        errEl.style.display = 'block';
    }
});
</script>
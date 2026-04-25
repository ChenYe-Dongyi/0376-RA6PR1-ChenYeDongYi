<div class="login-container">
    <h1>⏱️ TimeFlow</h1>
    <form id="loginForm">
        <div class="form-group">
            <label>Email</label>
            <input type="email" id="email" required>
        </div>
        <div class="form-group">
            <label>Password</label>
            <input type="password" id="password" required>
        </div>
        <button type="submit" class="btn btn-primary btn-full">Login</button>
        <p class="demo-note">Demo accounts: employee@example.com (test123) / admin@example.com (admin123)</p>
    </form>
</div>

<script>
document.getElementById('loginForm').addEventListener('submit', async function(e) {
    e.preventDefault();
    
    const res = await fetch('api/auth.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({
            action: 'login',
            email: document.getElementById('email').value,
            password: document.getElementById('password').value
        })
    });
    
    const data = await res.json();
    if(data.success) {
        window.location.href = '?page=' + data.redirect;
    } else {
        alert(data.message);
    }
});
</script>
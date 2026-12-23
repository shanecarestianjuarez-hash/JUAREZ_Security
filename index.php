<?php session_start(); ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FarmFresh - Login / Register</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container" style="max-width:520px;margin:30px auto;font-family:Arial,sans-serif;">
    <h1>FarmFresh</h1>
    <p>Simple marketplace prototype (Proto 1)</p>

    <div id="msg" style="margin:10px 0;"></div>

    <div id="loginBox">
        <h2>Login</h2>
        <form id="loginForm">
            <label>Email<br><input type="email" name="loginEmail" required></label><br><br>
            <label>Password<br><input type="password" name="password" required></label><br><br>
            <button type="submit">Login</button>
        </form>
        <p>No account? <a href="#" id="showRegister">Register</a></p>
    </div>

    <div id="registerBox" style="display:none;">
        <h2>Register</h2>
        <form id="registerForm">
            <label>Full Name<br><input type="text" name="fullName" required></label><br><br>
            <label>Email<br><input type="email" name="email" required></label><br><br>
            <label>Phone<br><input type="text" name="phone" required></label><br><br>
            <label>User Type<br>
                <select name="userType">
                    <option value="Customer">Customer</option>
                    <option value="Farmer">Farmer</option>
                </select>
            </label><br><br>
            <label>Password<br><input type="password" name="password" required></label><br><br>
            <button type="submit">Register</button>
        </form>
        <p>Already have an account? <a href="#" id="showLogin">Login</a></p>
    </div>
</div>

<script>
const msg = document.getElementById('msg');
function showMsg(text, ok){ msg.textContent = text; msg.style.color = ok ? 'green' : 'crimson'; }
document.getElementById('showRegister').onclick = (e)=>{ e.preventDefault(); loginBox.style.display='none'; registerBox.style.display='block'; msg.textContent=''; };
document.getElementById('showLogin').onclick = (e)=>{ e.preventDefault(); registerBox.style.display='none'; loginBox.style.display='block'; msg.textContent=''; };

document.getElementById('registerForm').addEventListener('submit', async (e)=>{
    e.preventDefault();
    const fd = new FormData(e.target);
    const res = await fetch('register.php', {method:'POST', body:fd});
    const data = await res.json();
    showMsg(data.message, data.success);
    if(data.success){ e.target.reset(); registerBox.style.display='none'; loginBox.style.display='block'; }
});

document.getElementById('loginForm').addEventListener('submit', async (e)=>{
    e.preventDefault();
    const fd = new FormData(e.target);
    const res = await fetch('loginunpro.php', {method:'POST', body:fd});
    const data = await res.json();
    showMsg(data.message, data.success);
    if(data.success){ window.location.href = data.redirect || 'dashboard.php'; }
});
</script>
</body>
</html>

<?php session_start(); ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FarmFresh - Login & Registration</title>
    <link rel="stylesheet" href="auth.css">
</head>
<body class="login-page">

<div class="top-brand">
    <div class="brand-mark" aria-hidden="true">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M11 20A7 7 0 0 1 9.8 6.1C15.5 5 17 4.48 19 2c1 2 2 4.18 2 8 0 5.5-4.78 10-10 10Z"/><path d="M2 21c0-3 1.85-5.36 5.08-6C9.5 14.52 12 13 13 12"/></svg>
    </div>
    <span class="brand-name">FARMFRESH</span>
</div>

<section class="hero">
    <div class="welcome-card">
        <div class="welcome-copy">
            <p class="eyebrow">Welcome to</p>
            <h1 class="hero-title"><span class="lime">Farm</span><span class="leaf">Fresh</span></h1>
            <span class="title-underline"></span>
            <p class="hero-tagline">Freshness You Can Trust,<br>Right From the Source.</p>
            <div class="benefits">
                <div class="benefit"><span class="benefit-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M20 6 9 17l-5-5"/></svg></span><span>Fresh from local farmers</span></div>
                <div class="benefit"><span class="benefit-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M20 6 9 17l-5-5"/></svg></span><span>Fair prices for everyone</span></div>
                <div class="benefit"><span class="benefit-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M20 6 9 17l-5-5"/></svg></span><span>Community-powered marketplace</span></div>
            </div>
        </div>
        <div class="welcome-visual"><img class="produce-crate" src="farmfresh-produce-crate.png" alt="Fresh produce crate"></div>
    </div>

    <div class="form-card">
        <div class="form-switcher">
            <button id="switchToLogin" type="button" class="switch-btn">Login</button>
            <button id="switchToRegister" type="button" class="switch-btn active">Register</button>
        </div>

        <div id="authMessage" class="message" role="status" aria-live="polite"></div>

        <div id="loginBox" class="form-panel" style="display:none;">
            <p class="form-kicker">Welcome Back</p>
            <h2 class="form-title">Login</h2>
            <form id="loginForm" class="auth-form">
                <label class="field-label" for="loginEmail">Email</label>
                <div class="input-shell"><span class="input-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="m22 7-8.991 5.727a2 2 0 0 1-2.009 0L2 7"/><rect x="2" y="4" width="20" height="16" rx="2"/></svg></span><input id="loginEmail" name="loginEmail" type="email" placeholder="you@example.com" required></div>
                <label class="field-label" for="loginPassword">Password</label>
                <div class="input-shell"><span class="input-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><rect width="18" height="11" x="3" y="11" rx="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg></span><input id="loginPassword" name="password" type="password" placeholder="Password" required><button type="button" class="toggle-pass" data-target="loginPassword">Show</button></div>
                <button type="submit" class="submit-btn">Login</button>
            </form>
        </div>

        <div id="registerBox" class="form-panel">
            <p class="form-kicker">Join the Community</p>
            <h2 class="form-title">Create Account</h2>
            <p class="form-subtitle">Buy fresh. Sell local. Grow together.</p>
            <form id="registerForm" class="auth-form">
                <label class="field-label" for="fullName">Full Name</label>
                <div class="input-shell"><span class="input-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M19 21v-2a4 4 0 0 0-4-4H9a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg></span><input id="fullName" name="fullName" type="text" placeholder="Full name" required></div>
                <label class="field-label" for="email">Email</label>
                <div class="input-shell"><span class="input-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="m22 7-8.991 5.727a2 2 0 0 1-2.009 0L2 7"/><rect x="2" y="4" width="20" height="16" rx="2"/></svg></span><input id="email" name="email" type="email" placeholder="you@example.com" required></div>
                <label class="field-label" for="phone">Phone</label>
                <div class="input-shell"><span class="input-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M13.832 16.568a1 1 0 0 0 1.213-.303l.355-.465A2 2 0 0 1 17 15h3a2 2 0 0 1 2 2v3a2 2 0 0 1-2 2A18 18 0 0 1 2 4a2 2 0 0 1 2-2h3a2 2 0 0 1 2 2v3a2 2 0 0 1-.8 1.6l-.468.351a1 1 0 0 0-.292 1.233 14 14 0 0 0 6.392 6.384"/></svg></span><input id="phone" name="phone" type="text" placeholder="Phone number" required></div>
                <label class="field-label" for="userType">I am a</label>
                <div class="input-shell select-shell"><span class="input-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/></svg></span>
                    <select id="userType" name="userType"><option value="Customer">Customer</option><option value="Farmer">Farmer</option></select>
                </div>
                <label class="field-label" for="regPassword">Password</label>
                <div class="input-shell"><span class="input-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><rect width="18" height="11" x="3" y="11" rx="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg></span><input id="regPassword" name="password" type="password" placeholder="Password" required><button type="button" class="toggle-pass" data-target="regPassword">Show</button></div>
                <button type="submit" class="submit-btn">Create Account</button>
            </form>
        </div>
    </div>
</section>

<script>
const authMessage = document.getElementById('authMessage');
const loginBox = document.getElementById('loginBox');
const registerBox = document.getElementById('registerBox');
const switchToLogin = document.getElementById('switchToLogin');
const switchToRegister = document.getElementById('switchToRegister');
function showMessage(msg, ok){ authMessage.textContent = msg; authMessage.className = 'message ' + (ok ? 'success' : 'error'); authMessage.style.display='block'; }
function showLogin(){ loginBox.style.display='block'; registerBox.style.display='none'; switchToLogin.classList.add('active'); switchToRegister.classList.remove('active'); authMessage.style.display='none'; }
function showRegister(){ registerBox.style.display='block'; loginBox.style.display='none'; switchToRegister.classList.add('active'); switchToLogin.classList.remove('active'); authMessage.style.display='none'; }
switchToLogin.onclick = showLogin; switchToRegister.onclick = showRegister;
document.querySelectorAll('.toggle-pass').forEach(btn=>btn.addEventListener('click',()=>{ const i=document.getElementById(btn.dataset.target); i.type = i.type==='password'?'text':'password'; btn.textContent = i.type==='password'?'Show':'Hide'; }));

document.getElementById('registerForm').addEventListener('submit', async (e)=>{
    e.preventDefault();
    const res = await fetch('register.php', {method:'POST', body:new FormData(e.target)});
    const data = await res.json(); showMessage(data.message, data.success);
    if(data.success){ e.target.reset(); showLogin(); }
});
document.getElementById('loginForm').addEventListener('submit', async (e)=>{
    e.preventDefault();
    const res = await fetch('loginunpro.php', {method:'POST', body:new FormData(e.target)});
    const data = await res.json(); showMessage(data.message, data.success);
    if(data.success){ window.location.href = data.redirect || 'dashboard.php'; }
});
</script>
</body>
</html>

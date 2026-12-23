<?php
session_start();
require_once "includes/security.php";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FarmFresh - Login & Registration</title>
    <link rel="stylesheet" href="auth.css?v=20261201">
</head>
<body class="login-page">

<svg width="0" height="0" style="position:absolute" aria-hidden="true" focusable="false">
<defs>
<symbol id="i-user" viewBox="0 0 24 24"><path d="M19 21v-2a4 4 0 0 0-4-4H9a4 4 0 0 0-4 4v2" /> <circle cx="12" cy="7" r="4" /></symbol>
<symbol id="i-mail" viewBox="0 0 24 24"><path d="m22 7-8.991 5.727a2 2 0 0 1-2.009 0L2 7" /> <rect x="2" y="4" width="20" height="16" rx="2" /></symbol>
<symbol id="i-phone" viewBox="0 0 24 24"><path d="M13.832 16.568a1 1 0 0 0 1.213-.303l.355-.465A2 2 0 0 1 17 15h3a2 2 0 0 1 2 2v3a2 2 0 0 1-2 2A18 18 0 0 1 2 4a2 2 0 0 1 2-2h3a2 2 0 0 1 2 2v3a2 2 0 0 1-.8 1.6l-.468.351a1 1 0 0 0-.292 1.233 14 14 0 0 0 6.392 6.384" /></symbol>
<symbol id="i-lock" viewBox="0 0 24 24"><rect width="18" height="11" x="3" y="11" rx="2" ry="2" /> <path d="M7 11V7a5 5 0 0 1 10 0v4" /></symbol>
<symbol id="i-eye" viewBox="0 0 24 24"><path d="M2.062 12.348a1 1 0 0 1 0-.696 10.75 10.75 0 0 1 19.876 0 1 1 0 0 1 0 .696 10.75 10.75 0 0 1-19.876 0" /> <circle cx="12" cy="12" r="3" /></symbol>
<symbol id="i-eye-off" viewBox="0 0 24 24"><path d="M10.733 5.076a10.744 10.744 0 0 1 11.205 6.575 1 1 0 0 1 0 .696 10.747 10.747 0 0 1-1.444 2.49" /> <path d="M14.084 14.158a3 3 0 0 1-4.242-4.242" /> <path d="M17.479 17.499a10.75 10.75 0 0 1-15.417-5.151 1 1 0 0 1 0-.696 10.75 10.75 0 0 1 4.446-5.143" /> <path d="m2 2 20 20" /></symbol>
<symbol id="i-users" viewBox="0 0 24 24"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2" /> <path d="M16 3.128a4 4 0 0 1 0 7.744" /> <path d="M22 21v-2a4 4 0 0 0-3-3.87" /> <circle cx="9" cy="7" r="4" /></symbol>
<symbol id="i-user-plus" viewBox="0 0 24 24"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2" /> <circle cx="9" cy="7" r="4" /> <line x1="19" x2="19" y1="8" y2="14" /> <line x1="22" x2="16" y1="11" y2="11" /></symbol>
<symbol id="i-arrow-right" viewBox="0 0 24 24"><path d="M5 12h14" /> <path d="m12 5 7 7-7 7" /></symbol>
<symbol id="i-tractor" viewBox="0 0 24 24"><path d="m10 11 11 .9a1 1 0 0 1 .8 1.1l-.665 4.158a1 1 0 0 1-.988.842H20" /> <path d="M16 18h-5" /> <path d="M18 5a1 1 0 0 0-1 1v5.573" /> <path d="M3 4h8.129a1 1 0 0 1 .99.863L13 11.246" /> <path d="M4 11V4" /> <path d="M7 15h.01" /> <path d="M8 10.1V4" /> <circle cx="18" cy="18" r="2" /> <circle cx="7" cy="15" r="5" /></symbol>
<symbol id="i-shield-check" viewBox="0 0 24 24"><path d="M20 13c0 5-3.5 7.5-7.66 8.95a1 1 0 0 1-.67-.01C7.5 20.5 4 18 4 13V6a1 1 0 0 1 1-1c2 0 4.5-1.2 6.24-2.72a1.17 1.17 0 0 1 1.52 0C14.51 3.81 17 5 19 5a1 1 0 0 1 1 1z" /> <path d="m9 12 2 2 4-4" /></symbol>
<symbol id="i-leaf" viewBox="0 0 24 24"><path d="M11 20a10 10 0 0010-10 25.9 25.9 0 00-1.04-7.281 1 1 0 00-1.755-.325C15.833 5.5 13 5.5 9.8 6.1A7 7 0 0011 20" /> <path d="M2 21a5 5 0 012.911-4.544C7.613 15.212 8.351 15.24 11 13" /></symbol>
<symbol id="i-sprout" viewBox="0 0 24 24"><path d="M14 9.536V7a4 4 0 0 1 4-4h1.5a.5.5 0 0 1 .5.5V5a4 4 0 0 1-4 4 4 4 0 0 0-4 4c0 2 1 3 1 5a5 5 0 0 1-1 3" /> <path d="M4 9a5 5 0 0 1 8 4 5 5 0 0 1-8-4" /> <path d="M5 21h14" /></symbol>
<symbol id="i-calendar" viewBox="0 0 24 24"><path d="M8 2v4" /> <path d="M16 2v4" /> <rect width="18" height="18" x="3" y="4" rx="2" /> <path d="M3 10h18" /></symbol>
<symbol id="i-map-pin" viewBox="0 0 24 24"><path d="M20 10c0 4.993-5.539 10.193-7.399 11.799a1 1 0 0 1-1.202 0C9.539 20.193 4 14.993 4 10a8 8 0 0 1 16 0" /> <circle cx="12" cy="10" r="3" /></symbol>
<symbol id="i-home" viewBox="0 0 24 24"><path d="M15 21v-8a1 1 0 0 0-1-1h-4a1 1 0 0 0-1 1v8" /> <path d="M3 10a2 2 0 0 1 .709-1.528l7-5.999a2 2 0 0 1 2.582 0l7 5.999A2 2 0 0 1 21 10v9a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z" /></symbol>
<symbol id="i-alert" viewBox="0 0 24 24"><path d="m21.73 18-8-14a2 2 0 0 0-3.48 0l-8 14A2 2 0 0 0 4 21h16a2 2 0 0 0 1.73-3" /> <path d="M12 9v4" /> <path d="M12 17h.01" /></symbol>
<symbol id="i-chevron-down" viewBox="0 0 24 24"><path d="m6 9 6 6 6-6" /></symbol>
<symbol id="i-log-in" viewBox="0 0 24 24"><path d="m10 17 5-5-5-5" /> <path d="M15 12H3" /> <path d="M15 3h4a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-4" /></symbol>
<symbol id="logo-mark" viewBox="0 0 76 64">
  <path d="M13 21C24 5 47 4 60 17" fill="none" stroke="#f4a81c" stroke-width="4.5" stroke-linecap="round"/>
  <path d="M35 41C20 41 9 31 8 15c17-1 28 8 27 26z" fill="#79bf3f"/>
  <path d="M37 41C36 22 47 10 68 8c1 21-11 33-31 33z" fill="#1e7a3c"/>
  <path d="M30 34C24 28 18 23 12 18" fill="none" stroke="#d9f0bf" stroke-width="2" stroke-linecap="round"/>
  <path d="M41 35c5-9 13-17 22-22" fill="none" stroke="#a6dc8a" stroke-width="2" stroke-linecap="round"/>
  <path d="M5 51c18-9 42-8 67 4" fill="none" stroke="#2f8f43" stroke-width="4.5" stroke-linecap="round"/>
  <path d="M12 59c17-6 35-5 52 3" fill="none" stroke="#6bb53d" stroke-width="4.5" stroke-linecap="round"/>
</symbol>
<symbol id="leaf-pair" viewBox="0 0 104 72">
  <defs>
    <linearGradient id="lpDark" x1="0" y1="1" x2="1" y2="0"><stop offset="0" stop-color="#14612b"/><stop offset="1" stop-color="#3f9d3a"/></linearGradient>
    <linearGradient id="lpLight" x1="0" y1="1" x2="1" y2="0"><stop offset="0" stop-color="#3b9a34"/><stop offset="1" stop-color="#86d04a"/></linearGradient>
  </defs>
  <path d="M52 68C47 37 62 11 98 4c3 36-13 60-46 64z" fill="url(#lpDark)"/>
  <path d="M54 63C64 42 77 24 93 11" fill="none" stroke="#c9eeb0" stroke-opacity=".7" stroke-width="2" stroke-linecap="round"/>
  <path d="M49 68C20 66 3 48 6 21c31 0 46 20 43 47z" fill="url(#lpLight)"/>
  <path d="M46 62C36 46 24 33 12 26" fill="none" stroke="#ecf9dc" stroke-opacity=".75" stroke-width="2" stroke-linecap="round"/>
</symbol>
<symbol id="leaf-float" viewBox="0 0 40 40">
  <defs><linearGradient id="lfG" x1="0" y1="1" x2="1" y2="0"><stop offset="0" stop-color="#2f9a3a"/><stop offset="1" stop-color="#9be05a"/></linearGradient></defs>
  <path d="M3 37C2 16 15 3 37 3c1 22-12 35-34 34z" fill="url(#lfG)"/>
  <path d="M7 33C14 23 22 14 33 7" fill="none" stroke="#e6f7cf" stroke-opacity=".8" stroke-width="1.6" stroke-linecap="round"/>
</symbol>
<symbol id="g-logo" viewBox="0 0 24 24">
  <path fill="#4285F4" d="M23.49 12.27c0-.79-.07-1.54-.19-2.27H12v4.51h6.47c-.29 1.48-1.14 2.73-2.4 3.58v3h3.86c2.26-2.09 3.56-5.17 3.56-8.82z"/>
  <path fill="#34A853" d="M12 24c3.24 0 5.95-1.08 7.93-2.91l-3.86-3c-1.08.72-2.45 1.16-4.07 1.16-3.13 0-5.78-2.11-6.73-4.96H1.29v3.09C3.26 21.3 7.31 24 12 24z"/>
  <path fill="#FBBC05" d="M5.27 14.29c-.25-.72-.38-1.49-.38-2.29s.14-1.57.38-2.29V6.62H1.29C.47 8.24 0 10.06 0 12s.47 3.76 1.29 5.38l3.98-3.09z"/>
  <path fill="#EA4335" d="M12 4.75c1.77 0 3.35.61 4.6 1.8l3.42-3.42C17.95 1.19 15.24 0 12 0 7.31 0 3.26 2.7 1.29 6.62l3.98 3.09c.95-2.85 3.6-4.96 6.73-4.96z"/>
</symbol>

</defs>
</svg>

<header class="ff-topbar">
    <a class="ff-brand" href="index.php" aria-label="FarmFresh home">
        <svg class="ff-brand-mark" aria-hidden="true"><use href="#logo-mark"/></svg>
        <span>Farm<span>Fresh</span></span>
    </a>
    <div class="ff-topbar-action">
        <span id="topbarPrompt">Already have an account?</span>
        <button type="button" class="ff-pill-link" id="topbarSwitch" onclick="showLogin(event)"><span id="topbarSwitchLabel">Login</span> <svg class="ic ic-sm" aria-hidden="true"><use href="#i-arrow-right"/></svg></button>
    </div>
</header>

<main class="ff-auth-shell">
    <section class="welcome-section" aria-labelledby="welcomeTitle">
        <svg class="ff-float ff-float-1" aria-hidden="true"><use href="#leaf-float"/></svg>
        <svg class="ff-float ff-float-2" aria-hidden="true"><use href="#leaf-float"/></svg>
        <svg class="ff-float ff-float-3" aria-hidden="true"><use href="#leaf-float"/></svg>

        <div class="ff-welcome-top">
            <h1 id="welcomeTitle">Join <span>FarmFresh</span></h1>
            <h2 id="welcomeSubtitle">Be part of a greener<br>and healthier community.</h2>
            <div class="ff-swoosh" aria-hidden="true"></div>
        </div>

        <div class="ff-welcome-bottom">
            <img class="ff-crate" src="farmfresh-produce-crate.png" alt="Fresh vegetables in a wooden farm crate">
            <ul class="farm-items">
                <li><span class="ff-benefit-icon"><svg class="ic" aria-hidden="true"><use href="#i-sprout"/></svg></span><b>Fresh<br>Products</b></li>
                <li><span class="ff-benefit-icon"><svg class="ic" aria-hidden="true"><use href="#i-tractor"/></svg></span><b>Support<br>Local Farmers</b></li>
                <li><span class="ff-benefit-icon"><svg class="ic" aria-hidden="true"><use href="#i-shield-check"/></svg></span><b>Safe &amp;<br>Trusted</b></li>
            </ul>
        </div>
    </section>

    <section class="form-section">

        <!-- ===================== LOGIN ===================== -->
        <div class="form-box hidden" id="loginBox">
            <div class="form-header">
                <svg class="ff-form-leaf" aria-hidden="true"><use href="#leaf-pair"/></svg>
                <h2>Welcome Back</h2>
                <p>Login to your FarmFresh account</p>
                <span class="ff-underline" aria-hidden="true"></span>
            </div>

            <div class="attempt-banner hidden" id="attemptBanner" role="alert" aria-live="assertive">
                <svg class="ic ab-icon" aria-hidden="true"><use href="#i-alert"/></svg>
                <div class="ab-text">
                    <strong id="attemptTitle"></strong>
                    <span id="attemptDetail"></span>
                </div>
                <div class="ab-side">
                    <div class="ab-timer hidden" id="attemptTimer" aria-hidden="true">0:15</div>
                    <div class="ab-pips" id="attemptPips" aria-hidden="true"><i></i><i></i><i></i></div>
                </div>
                <div class="ab-bar hidden" id="attemptBarWrap" aria-hidden="true"><span id="attemptBar"></span></div>
            </div>

            <form id="loginForm" novalidate>
                <div class="field">
                    <label class="sr-only" for="loginEmail">Email or Username</label>
                    <div class="input-wrapper">
                        <svg class="ic" aria-hidden="true"><use href="#i-mail"/></svg>
                        <input type="text" id="loginEmail" placeholder="Email or Username" autocomplete="username">
                    </div>
                    <small class="error" id="loginEmailError"></small>
                </div>

                <div class="field">
                    <label class="sr-only" for="loginPassword">Password</label>
                    <div class="input-wrapper">
                        <svg class="ic" aria-hidden="true"><use href="#i-lock"/></svg>
                        <input type="password" id="loginPassword" placeholder="Password" autocomplete="current-password">
                        <button type="button" class="password-toggle" aria-label="Show password" aria-pressed="false" onclick="togglePassword('loginPassword', this)">
                            <svg class="ic" aria-hidden="true"><use href="#i-eye-off"/></svg>
                        </button>
                    </div>
                    <small class="error" id="loginPasswordError"></small>
                    <a href="#" class="forgot-link hidden" id="forgotLink" onclick="showForgot(event)">Forgot Password?</a>
                </div>

                <div class="field captcha-field">
                    <div class="captcha-box">
                        <img id="loginCaptchaImg" class="captcha-img" alt="CAPTCHA code" width="170" height="56">
                        <button type="button" class="captcha-refresh" aria-label="Get a new CAPTCHA image" onclick="loadCaptcha('login')">&#8635;</button>
                    </div>
                    <div class="input-wrapper">
                        <svg class="ic" aria-hidden="true"><use href="#i-shield-check"/></svg>
                        <label class="sr-only" for="loginCaptcha">Type the characters shown in the image</label>
                        <input type="text" id="loginCaptcha" placeholder="Type the characters above" maxlength="8" autocomplete="off" autocapitalize="characters" spellcheck="false">
                    </div>
                    <small class="error" id="loginCaptchaError"></small>
                </div>

                <button type="submit" class="main-button"><svg class="ic" aria-hidden="true"><use href="#i-log-in"/></svg> <span>Login</span> <svg class="ic ff-button-arrow" aria-hidden="true"><use href="#i-arrow-right"/></svg></button>
                <div class="message" id="loginMessage" role="status"></div>

                <div class="ff-or"><span>or</span></div>
                <button type="button" class="google-button" onclick="googleUnavailable('loginMessage')"><svg class="g-ic" aria-hidden="true"><use href="#g-logo"/></svg> Continue with Google</button>
            </form>

            <p class="switch-text">Don't have an account? <a href="#" onclick="showRegister(event)">Register Now</a></p>
        </div>

        <!-- ===================== EMAIL OTP (login + registration) ===================== -->
        <div class="form-box hidden" id="otpBox">
            <div class="form-header">
                <svg class="ff-form-leaf" aria-hidden="true"><use href="#leaf-pair"/></svg>
                <h2 id="otpTitle">Verify Your Email</h2>
                <p id="otpSubtitle">Enter the 6-digit code we emailed you</p>
                <span class="ff-underline" aria-hidden="true"></span>
            </div>

            <form id="otpForm" novalidate>
                <div class="field">
                    <label class="sr-only" for="otpCode">One-time code</label>
                    <div class="input-wrapper">
                        <svg class="ic" aria-hidden="true"><use href="#i-shield-check"/></svg>
                        <input type="text" id="otpCode" class="otp-input" placeholder="6-digit code" inputmode="numeric" maxlength="6" autocomplete="one-time-code">
                    </div>
                    <small class="error" id="otpCodeError"></small>
                </div>
                <button type="submit" class="main-button" id="otpSubmit"><span>Verify Code</span> <svg class="ic ff-button-arrow" aria-hidden="true"><use href="#i-arrow-right"/></svg></button>
                <div class="message" id="otpMessage" role="status"></div>
                <p class="switch-text otp-actions">
                    Didn't get it? <button type="button" class="link-button" id="otpResend" onclick="resendOtp()">Resend code</button>
                    &middot; <a href="#" onclick="cancelOtp(event)">Cancel</a>
                </p>
            </form>
        </div>

        <!-- ===================== FORGOT PASSWORD ===================== -->
        <div class="form-box hidden" id="forgotBox">
            <div class="form-header">
                <svg class="ff-form-leaf" aria-hidden="true"><use href="#leaf-pair"/></svg>
                <h2>Reset Password</h2>
                <p id="forgotSubtitle">Enter your email or username to get a one-time code</p>
                <span class="ff-underline" aria-hidden="true"></span>
            </div>

            <form id="forgotForm" novalidate>
                <div id="forgotStep1">
                    <div class="field">
                        <label class="sr-only" for="forgotIdentifier">Email or Username</label>
                        <div class="input-wrapper">
                            <svg class="ic" aria-hidden="true"><use href="#i-mail"/></svg>
                            <input type="text" id="forgotIdentifier" placeholder="Email or Username" autocomplete="username">
                        </div>
                    </div>
                    <div class="field captcha-field">
                    <div class="captcha-box">
                        <img id="forgotCaptchaImg" class="captcha-img" alt="CAPTCHA code" width="170" height="56">
                        <button type="button" class="captcha-refresh" aria-label="Get a new CAPTCHA image" onclick="loadCaptcha('forgot')">&#8635;</button>
                    </div>
                    <div class="input-wrapper">
                        <svg class="ic" aria-hidden="true"><use href="#i-shield-check"/></svg>
                        <label class="sr-only" for="forgotCaptcha">Type the characters shown in the image</label>
                        <input type="text" id="forgotCaptcha" placeholder="Type the characters above" maxlength="8" autocomplete="off" autocapitalize="characters" spellcheck="false">
                    </div>
                    <small class="error" id="forgotCaptchaError"></small>
                </div>

                <button type="submit" class="main-button"><span>Send Code</span> <svg class="ic ff-button-arrow" aria-hidden="true"><use href="#i-arrow-right"/></svg></button>
                </div>

                <div id="forgotStep2" class="hidden">
                    <div class="field">
                        <label class="sr-only" for="forgotOtp">One-time code</label>
                        <div class="input-wrapper">
                            <svg class="ic" aria-hidden="true"><use href="#i-shield-check"/></svg>
                            <input type="text" id="forgotOtp" placeholder="6-digit code" inputmode="numeric" maxlength="6" autocomplete="one-time-code">
                        </div>
                    </div>
                    <button type="submit" class="main-button"><span>Verify Code</span> <svg class="ic ff-button-arrow" aria-hidden="true"><use href="#i-arrow-right"/></svg></button>
                    <p class="switch-text otp-actions">
                        Didn't get it? <button type="button" class="link-button" id="forgotResend" onclick="resendForgotCode()">Resend code</button>
                    </p>
                </div>

                <div id="forgotStep3" class="hidden">
                    <div class="field"><p class="forgot-q" id="forgotQ1"></p>
                        <div class="input-wrapper"><svg class="ic" aria-hidden="true"><use href="#i-lock"/></svg>
                        <input type="text" id="forgotA1" placeholder="Your answer" maxlength="100" autocomplete="off" aria-labelledby="forgotQ1"></div></div>
                    <div class="field"><p class="forgot-q" id="forgotQ2"></p>
                        <div class="input-wrapper"><svg class="ic" aria-hidden="true"><use href="#i-lock"/></svg>
                        <input type="text" id="forgotA2" placeholder="Your answer" maxlength="100" autocomplete="off" aria-labelledby="forgotQ2"></div></div>
                    <div class="field"><p class="forgot-q" id="forgotQ3"></p>
                        <div class="input-wrapper"><svg class="ic" aria-hidden="true"><use href="#i-lock"/></svg>
                        <input type="text" id="forgotA3" placeholder="Your answer" maxlength="100" autocomplete="off" aria-labelledby="forgotQ3"></div></div>
                    <div class="field">
                        <label class="sr-only" for="forgotNewPassword">New password</label>
                        <div class="input-wrapper">
                            <svg class="ic" aria-hidden="true"><use href="#i-lock"/></svg>
                            <input type="password" id="forgotNewPassword" placeholder="New Password" autocomplete="new-password">
                            <button type="button" class="password-toggle" aria-label="Show password" aria-pressed="false" onclick="togglePassword('forgotNewPassword', this)">
                                <svg class="ic" aria-hidden="true"><use href="#i-eye-off"/></svg>
                            </button>
                        </div>
                    </div>
                    <div class="field">
                        <label class="sr-only" for="forgotConfirmPassword">Confirm new password</label>
                        <div class="input-wrapper">
                            <svg class="ic" aria-hidden="true"><use href="#i-lock"/></svg>
                            <input type="password" id="forgotConfirmPassword" placeholder="Confirm New Password" autocomplete="new-password">
                            <button type="button" class="password-toggle" aria-label="Show password" aria-pressed="false" onclick="togglePassword('forgotConfirmPassword', this)">
                                <svg class="ic" aria-hidden="true"><use href="#i-eye-off"/></svg>
                            </button>
                        </div>
                    </div>
                    <button type="submit" class="main-button"><span>Reset Password</span> <svg class="ic ff-button-arrow" aria-hidden="true"><use href="#i-arrow-right"/></svg></button>
                </div>

                <div class="message" id="forgotMessage" role="status"></div>
            </form>

            <p class="switch-text"><a href="#" onclick="showLogin(event)">Back to Login</a></p>
        </div>

        <!-- ===================== REGISTER ===================== -->
        <div class="form-box" id="registerBox">
            <div class="form-header">
                <svg class="ff-form-leaf" aria-hidden="true"><use href="#leaf-pair"/></svg>
                <h2>Create Account</h2>
                <p>Start your FarmFresh journey today!</p>
                <span class="ff-underline" aria-hidden="true"></span>
            </div>

            <form id="registerForm" novalidate>
                <div class="field-row">
                <div class="field">
                    <label class="sr-only" for="fullName">Full Name</label>
                    <div class="input-wrapper">
                        <svg class="ic" aria-hidden="true"><use href="#i-user"/></svg>
                        <input type="text" id="fullName" placeholder="Full Name" autocomplete="name" maxlength="50">
                    </div>
                    <small class="error" id="nameError"></small>
                </div>

                <div class="field">
                    <label class="sr-only" for="registerUsername">Username</label>
                    <div class="input-wrapper">
                        <svg class="ic" aria-hidden="true"><use href="#i-user"/></svg>
                        <input type="text" id="registerUsername" placeholder="Username" autocomplete="username" maxlength="20" aria-describedby="usernameHint">
                    </div>
                    <small class="password-hint" id="usernameHint">6-20 characters: letters and underscore only (no numbers).</small>
                    <small class="error" id="usernameError"></small>
                </div>

                </div>

                <div class="field-row">
                <div class="field">
                    <label class="sr-only" for="registerEmail">Email Address</label>
                    <div class="input-wrapper">
                        <svg class="ic" aria-hidden="true"><use href="#i-mail"/></svg>
                        <input type="email" id="registerEmail" placeholder="Email Address" autocomplete="email">
                    </div>
                    <small class="error" id="emailError"></small>
                </div>

                <div class="field">
                    <label class="sr-only" for="phone">Phone Number</label>
                    <div class="input-wrapper">
                        <svg class="ic" aria-hidden="true"><use href="#i-phone"/></svg>
                        <input type="tel" id="phone" placeholder="Phone Number" autocomplete="tel">
                    </div>
                    <small class="error" id="phoneError"></small>
                </div>

                </div>

                <div class="field-row">
                <div class="field">
                    <label class="sr-only" for="age">Age</label>
                    <div class="input-wrapper">
                        <svg class="ic" aria-hidden="true"><use href="#i-calendar"/></svg>
                        <input type="text" id="age" placeholder="Age" inputmode="numeric" maxlength="3" autocomplete="off">
                    </div>
                    <small class="error" id="ageError"></small>
                </div>

                <div class="field">
                    <div class="input-wrapper select-row">
                        <svg class="ic" aria-hidden="true"><use href="#i-user"/></svg>
                        <label class="sr-only" for="gender">Gender</label>
                        <span class="select-wrap wide">
                            <select id="gender">
                                <option value="" selected>Gender</option>
                                <option value="Male">Male</option>
                                <option value="Female">Female</option>
                                <option value="Prefer not to say">Prefer not to say</option>
                            </select>
                            <svg class="ic ic-sm" aria-hidden="true"><use href="#i-chevron-down"/></svg>
                        </span>
                    </div>
                    <small class="error" id="genderError"></small>
                </div>

                </div>

                <div class="field-row">
                <div class="field">
                    <label class="sr-only" for="purok">Purok</label>
                    <div class="input-wrapper">
                        <svg class="ic" aria-hidden="true"><use href="#i-map-pin"/></svg>
                        <input type="text" id="purok" placeholder="Purok" maxlength="50" autocomplete="address-line2">
                    </div>
                    <small class="error" id="purokError"></small>
                </div>

                <div class="field">
                    <label class="sr-only" for="barangay">Barangay</label>
                    <div class="input-wrapper">
                        <svg class="ic" aria-hidden="true"><use href="#i-home"/></svg>
                        <input type="text" id="barangay" placeholder="Barangay" maxlength="50" autocomplete="address-level3">
                    </div>
                    <small class="error" id="barangayError"></small>
                </div>

                </div>

                <div class="field-row">
                <div class="field">
                    <label class="sr-only" for="registerPassword">Password</label>
                    <div class="input-wrapper">
                        <svg class="ic" aria-hidden="true"><use href="#i-lock"/></svg>
                        <input type="password" id="registerPassword" placeholder="Password" autocomplete="new-password" aria-describedby="passwordHint">
                        <button type="button" class="password-toggle" aria-label="Show password" aria-pressed="false" onclick="togglePassword('registerPassword', this)">
                            <svg class="ic" aria-hidden="true"><use href="#i-eye-off"/></svg>
                        </button>
                    </div>
                    <small class="password-hint" id="passwordHint">At least 8 characters with a letter and a number.</small>
                    <div class="strength" id="pwStrength" data-level="" hidden>
                        <div class="strength-bars" aria-hidden="true"><span></span><span></span><span></span></div>
                        <span class="strength-label" id="pwStrengthLabel" role="status" aria-live="polite"></span>
                    </div>
                    <small class="error" id="registerPasswordError"></small>
                </div>

                <div class="field">
                    <label class="sr-only" for="confirmPassword">Confirm Password</label>
                    <div class="input-wrapper">
                        <svg class="ic" aria-hidden="true"><use href="#i-lock"/></svg>
                        <input type="password" id="confirmPassword" placeholder="Confirm Password" autocomplete="new-password">
                        <button type="button" class="password-toggle" aria-label="Show password" aria-pressed="false" onclick="togglePassword('confirmPassword', this)">
                            <svg class="ic" aria-hidden="true"><use href="#i-eye-off"/></svg>
                        </button>
                    </div>
                    <small class="error" id="confirmPasswordError"></small>
                </div>

                </div>

                <div class="field">
                    <div class="input-wrapper select-row">
                        <svg class="ic" aria-hidden="true"><use href="#i-users"/></svg>
                        <label for="userType">Register as:</label>
                        <span class="select-wrap">
                            <select id="userType">
                                <option value="Customer" selected>Customer</option>
                                <option value="Farmer">Farmer</option>
                            </select>
                            <svg class="ic ic-sm" aria-hidden="true"><use href="#i-chevron-down"/></svg>
                        </span>
                    </div>
                    <small class="error" id="userTypeError"></small>
                </div>

                <div class="field field-row q-row">
                    <div class="input-wrapper select-row">
                        <svg class="ic" aria-hidden="true"><use href="#i-shield-check"/></svg>
                        <label class="sr-only" for="question1">Authentication question 1</label>
                        <span class="select-wrap wide">
                            <select id="question1" class="auth-q"></select>
                            <svg class="ic ic-sm" aria-hidden="true"><use href="#i-chevron-down"/></svg>
                        </span>
                    </div>
                    <div class="input-wrapper q-answer">
                        <svg class="ic" aria-hidden="true"><use href="#i-lock"/></svg>
                        <label class="sr-only" for="answer1">Answer 1</label>
                        <input type="text" id="answer1" placeholder="Answer 1" maxlength="100" autocomplete="off">
                    </div>
                    <small class="error" id="question1Error"></small>
                </div>

                <div class="field field-row q-row">
                    <div class="input-wrapper select-row">
                        <svg class="ic" aria-hidden="true"><use href="#i-shield-check"/></svg>
                        <label class="sr-only" for="question2">Authentication question 2</label>
                        <span class="select-wrap wide">
                            <select id="question2" class="auth-q"></select>
                            <svg class="ic ic-sm" aria-hidden="true"><use href="#i-chevron-down"/></svg>
                        </span>
                    </div>
                    <div class="input-wrapper q-answer">
                        <svg class="ic" aria-hidden="true"><use href="#i-lock"/></svg>
                        <label class="sr-only" for="answer2">Answer 2</label>
                        <input type="text" id="answer2" placeholder="Answer 2" maxlength="100" autocomplete="off">
                    </div>
                    <small class="error" id="question2Error"></small>
                </div>

                <div class="field field-row q-row">
                    <div class="input-wrapper select-row">
                        <svg class="ic" aria-hidden="true"><use href="#i-shield-check"/></svg>
                        <label class="sr-only" for="question3">Authentication question 3</label>
                        <span class="select-wrap wide">
                            <select id="question3" class="auth-q"></select>
                            <svg class="ic ic-sm" aria-hidden="true"><use href="#i-chevron-down"/></svg>
                        </span>
                    </div>
                    <div class="input-wrapper q-answer">
                        <svg class="ic" aria-hidden="true"><use href="#i-lock"/></svg>
                        <label class="sr-only" for="answer3">Answer 3</label>
                        <input type="text" id="answer3" placeholder="Answer 3" maxlength="100" autocomplete="off">
                    </div>
                    <small class="error" id="question3Error"></small>
                </div>

                <div class="terms">
                    <input type="checkbox" id="terms">
                    <label for="terms">I agree to the <a href="#" onclick="showPrivacy(event)">Terms and Conditions</a></label>
                </div>
                <small class="error terms-error" id="termsError"></small>

                <div class="field captcha-field">
                    <div class="captcha-box">
                        <img id="registerCaptchaImg" class="captcha-img" alt="CAPTCHA code" width="170" height="56">
                        <button type="button" class="captcha-refresh" aria-label="Get a new CAPTCHA image" onclick="loadCaptcha('register')">&#8635;</button>
                    </div>
                    <div class="input-wrapper">
                        <svg class="ic" aria-hidden="true"><use href="#i-shield-check"/></svg>
                        <label class="sr-only" for="registerCaptcha">Type the characters shown in the image</label>
                        <input type="text" id="registerCaptcha" placeholder="Type the characters above" maxlength="8" autocomplete="off" autocapitalize="characters" spellcheck="false">
                    </div>
                    <small class="error" id="registerCaptchaError"></small>
                </div>

                <button type="submit" class="main-button"><svg class="ic" aria-hidden="true"><use href="#i-user-plus"/></svg> <span>Sign Up</span> <svg class="ic ff-button-arrow" aria-hidden="true"><use href="#i-arrow-right"/></svg></button>
                <div class="message" id="registerMessage" role="status"></div>

                <div class="ff-or"><span>or</span></div>
                <button type="button" class="google-button" onclick="googleUnavailable('registerMessage')"><svg class="g-ic" aria-hidden="true"><use href="#g-logo"/></svg> Continue with Google</button>
            </form>
        </div>
    </section>
</main>

<div class="privacy-modal hidden" id="privacyModal" role="dialog" aria-modal="true" aria-labelledby="privacyTitle">
    <div class="privacy-content">
        <button class="close-button" onclick="closePrivacy()" aria-label="Close">&times;</button>
        <div class="privacy-icon"><svg class="ic" aria-hidden="true"><use href="#i-shield-check"/></svg></div>
        <h2 id="privacyTitle">Privacy Notice</h2>
        <p>FarmFresh collects only the information needed to create and manage your account.</p>
        <p>Your account information should be handled responsibly and kept confidential. Passwords should never be shared with other people.</p>
        <p>This student project stores account information in a MySQL database.</p>
        <button class="main-button compact" onclick="closePrivacy()">Got it</button>
    </div>
</div>

<script>
// ---- CAPTCHA ----
function loadCaptcha(pre) {
    const img = document.getElementById(pre + "CaptchaImg");
    const input = document.getElementById(pre + "Captcha");
    if (img) img.src = "captcha.php?t=" + Date.now();
    if (input) input.value = "";
}
function captchaValue(pre) { return document.getElementById(pre + "Captcha").value.trim(); }
function captchaMissing(pre) {
    if (captchaValue(pre) !== "") return false;
    document.getElementById(pre + "CaptchaError").textContent = "Please type the characters shown in the image.";
    return true;
}
function showCaptchaError(pre, text) { document.getElementById(pre + "CaptchaError").textContent = text; loadCaptcha(pre); }

function showRegister(event) {
    if (event) event.preventDefault();
    document.getElementById("otpBox").classList.add("hidden");
    document.getElementById("forgotBox").classList.add("hidden");
    document.getElementById("loginBox").classList.add("hidden");
    document.getElementById("registerBox").classList.remove("hidden");
    setTopbar("Already have an account?", "Login", showLogin);
    clearMessages();
    loadCaptcha("register");
}

function showLogin(event) {
    if (event) event.preventDefault();
    document.getElementById("otpBox").classList.add("hidden");
    document.getElementById("forgotBox").classList.add("hidden");
    document.getElementById("registerBox").classList.add("hidden");
    document.getElementById("loginBox").classList.remove("hidden");
    setTopbar("New to FarmFresh?", "Register", showRegister);
    clearMessages();
    loadCaptcha("login");
    // keep an active lockout banner visible; hide the rest
    if (!document.getElementById("attemptBanner").classList.contains("locked")) hideAttemptBanner();
}

function showForgot(event) {
    if (event) event.preventDefault();
    document.getElementById("otpBox").classList.add("hidden");
    document.getElementById("loginBox").classList.add("hidden");
    document.getElementById("registerBox").classList.add("hidden");
    document.getElementById("forgotBox").classList.remove("hidden");
    setTopbar("Remembered your password?", "Login", showLogin);
    clearMessages();
    setForgotStep(1);
    loadCaptcha("forgot");
    document.getElementById("forgotIdentifier").value = document.getElementById("loginEmail").value.trim();
}

function setTopbar(prompt, label, handler) {
    document.getElementById("topbarPrompt").textContent = prompt;
    document.getElementById("topbarSwitchLabel").textContent = label;
    document.getElementById("topbarSwitch").onclick = handler;
}

function togglePassword(inputId, button) {
    const input = document.getElementById(inputId);
    const showing = input.type === "password";
    input.type = showing ? "text" : "password";
    button.setAttribute("aria-pressed", showing ? "true" : "false");
    button.setAttribute("aria-label", showing ? "Hide password" : "Show password");
    button.querySelector("use").setAttribute("href", showing ? "#i-eye" : "#i-eye-off");
}

function googleUnavailable(messageId) {
    const message = document.getElementById(messageId);
    message.textContent = "Google sign-in isn't available yet. Please use your email for now.";
    message.className = "message error-message";
}

const SECURITY_QUESTIONS = <?php echo json_encode(SECURITY_QUESTIONS); ?>;
const USERNAME_RE = /^[A-Za-z_]{6,20}$/;
const PLACE_RE = /^[\p{L}\p{N}\s.,\-'#\/]{1,50}$/u;
const AGE_MIN = <?php echo AGE_MIN; ?>, AGE_MAX = <?php echo AGE_MAX; ?>;

// Fill the 3 question dropdowns; a question picked in one is hidden from the others.
function initQuestionSelects() {
    const selects = Array.from(document.querySelectorAll(".auth-q"));
    selects.forEach(sel => {
        const ph = new Option("Select question " + (selects.indexOf(sel) + 1), "");
        sel.add(ph);
        Object.entries(SECURITY_QUESTIONS).forEach(([id, text]) => sel.add(new Option(text, id)));
        sel.addEventListener("change", refreshQuestionOptions);
    });
}

function refreshQuestionOptions() {
    const selects = Array.from(document.querySelectorAll(".auth-q"));
    const chosen = selects.map(s => s.value).filter(Boolean);
    selects.forEach(sel => {
        Array.from(sel.options).forEach(opt => {
            opt.disabled = opt.value !== "" && opt.value !== sel.value && chosen.includes(opt.value);
        });
    });
}
initQuestionSelects();

function isValidEmail(email) {
    return /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email);
}

function isValidPassword(password) {
    return /^(?=.*[A-Za-z])(?=.*\d).{8,}$/.test(password);
}

document.getElementById("registerForm").addEventListener("submit", async function(event) {
    event.preventDefault();
    clearRegisterErrors();

    const fullName = document.getElementById("fullName").value.trim();
    const email = document.getElementById("registerEmail").value.trim();
    const phone = document.getElementById("phone").value.trim();
    const userType = document.getElementById("userType").value;
    const password = document.getElementById("registerPassword").value;
    const confirmPassword = document.getElementById("confirmPassword").value;
    const terms = document.getElementById("terms").checked;

    let valid = true;

    if (fullName === "") {
        document.getElementById("nameError").textContent = "Please enter your full name.";
        valid = false;
    }

    if (fullName.length > 50) {
        document.getElementById("nameError").textContent = "Full name must be at most 50 characters.";
        valid = false;
    }

    const username = document.getElementById("registerUsername").value.trim();
    if (username === "") {
        document.getElementById("usernameError").textContent = "Please choose a username.";
        valid = false;
    } else if (!USERNAME_RE.test(username)) {
        document.getElementById("usernameError").textContent =
            "Username must be 6-20 characters (letters and underscore only, no numbers).";
        valid = false;
    }

    const qs = [1, 2, 3].map(i => ({
        q: document.getElementById("question" + i).value,
        a: document.getElementById("answer" + i).value.trim()
    }));
    qs.forEach((item, idx) => {
        const err = document.getElementById("question" + (idx + 1) + "Error");
        if (!item.q) { err.textContent = "Please choose a question."; valid = false; }
        else if (item.a === "") { err.textContent = "Please answer this question."; valid = false; }
    });

    if (email === "") {
        document.getElementById("emailError").textContent = "Please enter your email address.";
        valid = false;
    } else if (!isValidEmail(email)) {
        document.getElementById("emailError").textContent = "Please enter a valid email address.";
        valid = false;
    }

    if (phone === "") {
        document.getElementById("phoneError").textContent = "Please enter your phone number.";
        valid = false;
    } else if (!/^[0-9+\-\s()]{7,20}$/.test(phone)) {
        document.getElementById("phoneError").textContent = "Please enter a valid phone number.";
        valid = false;
    }

    const age = document.getElementById("age").value.trim();
    if (age === "") {
        document.getElementById("ageError").textContent = "Enter your age.";
        valid = false;
    } else if (!/^\d{1,3}$/.test(age) || +age < AGE_MIN || +age > AGE_MAX) {
        document.getElementById("ageError").textContent = "Age must be " + AGE_MIN + "-" + AGE_MAX + ".";
        valid = false;
    }

    const gender = document.getElementById("gender").value;
    if (!["Male", "Female", "Prefer not to say"].includes(gender)) {
        document.getElementById("genderError").textContent = "Please select your gender.";
        valid = false;
    }

    const purok = document.getElementById("purok").value.trim().replace(/\s+/g, " ");
    if (purok === "") {
        document.getElementById("purokError").textContent = "Enter your purok.";
        valid = false;
    } else if (!PLACE_RE.test(purok)) {
        document.getElementById("purokError").textContent = "Use letters, numbers and . , - # / only.";
        valid = false;
    }

    const barangay = document.getElementById("barangay").value.trim().replace(/\s+/g, " ");
    if (barangay === "") {
        document.getElementById("barangayError").textContent = "Enter your barangay.";
        valid = false;
    } else if (!PLACE_RE.test(barangay)) {
        document.getElementById("barangayError").textContent = "Use letters, numbers and . , - # / only.";
        valid = false;
    }

    if (userType === "") {
        document.getElementById("userTypeError").textContent = "Please select a user type.";
        valid = false;
    }

    if (password === "") {
        document.getElementById("registerPasswordError").textContent = "Please create a password.";
        valid = false;
    } else if (!isValidPassword(password)) {
        document.getElementById("registerPasswordError").textContent =
            "Password must be at least 8 characters and include a letter and number.";
        valid = false;
    }

    if (confirmPassword === "") {
        document.getElementById("confirmPasswordError").textContent = "Please confirm your password.";
        valid = false;
    } else if (password !== confirmPassword) {
        document.getElementById("confirmPasswordError").textContent = "Passwords do not match.";
        valid = false;
    }

    if (!terms) {
        document.getElementById("termsError").textContent =
            "You must agree to the Terms and Privacy Policy.";
        valid = false;
    }

    if (captchaMissing("register")) valid = false;
    if (!valid) return;

    const formData = new FormData();
    formData.append("captcha", captchaValue("register"));
    formData.append("fullName", fullName);
    formData.append("username", username);
    qs.forEach((item, idx) => {
        formData.append("question" + (idx + 1), item.q);
        formData.append("answer" + (idx + 1), item.a);
    });
    formData.append("email", email);
    formData.append("phone", phone);
    formData.append("age", age);
    formData.append("gender", gender);
    formData.append("purok", purok);
    formData.append("barangay", barangay);
    formData.append("userType", userType);
    formData.append("password", password);

    try {
        const response = await fetch("register.php", {
            method: "POST",
            body: formData
        });
        const result = await response.json();

        const message = document.getElementById("registerMessage");
        message.textContent = result.message;
        message.className = result.success ? "message success" : "message error-message";

        if (!result.success) loadCaptcha("register");
        if (result.success && result.otp_required) {
            message.textContent = "";
            showOtp(result);
        }
    } catch (error) {
        document.getElementById("registerMessage").textContent =
            "Could not connect to the server.";
        document.getElementById("registerMessage").className = "message error-message";
    }
});

document.getElementById("loginForm").addEventListener("submit", async function(event) {
    event.preventDefault();
    clearLoginErrors();

    const loginEmail = document.getElementById("loginEmail").value.trim();
    const loginPassword = document.getElementById("loginPassword").value;
    let valid = true;

    if (loginEmail === "") {
        document.getElementById("loginEmailError").textContent =
            "Please enter your email or username.";
        valid = false;
    }

    if (loginPassword === "") {
        document.getElementById("loginPasswordError").textContent =
            "Please enter your password.";
        valid = false;
    }

    if (captchaMissing("login")) valid = false;
    if (!valid) return;

    const formData = new FormData();
    formData.append("loginEmail", loginEmail);
    formData.append("password", loginPassword);
    formData.append("captcha", captchaValue("login"));

    try {
        const response = await fetch("loginunpro.php", {
            method: "POST",
            body: formData
        });
        const result = await response.json();

        const message = document.getElementById("loginMessage");
        message.textContent = result.message;
        message.className = result.success ? "message success" : "message error-message";

        if (!result.success) loadCaptcha("login");
        if (result.show_forgot) {
            document.getElementById("forgotLink").classList.remove("hidden");
        }

        if (result.success && result.otp_required) {
            message.textContent = "";
            hideAttemptBanner();
            loginPassword_clear();
            showOtp(result);
        } else if (result.locked_seconds > 0) {
            message.textContent = "";          // the banner shows the lockout + countdown
            startLockCountdown(result.locked_seconds, result.max_attempts || 3);
        } else if (!result.success && typeof result.attempts_left === "number") {
            message.textContent = "Invalid email or password.";
            showAttemptsLeft(result.attempts_left, result.max_attempts || 3);
        }
    } catch (error) {
        document.getElementById("loginMessage").textContent =
            "Could not connect to the server.";
        document.getElementById("loginMessage").className = "message error-message";
    }
});

// ---- Password strength (Weak / Medium / Strong) ----
const COMMON_PASSWORDS = ["password", "password1", "password123", "12345678", "123456789", "1234567890",
    "qwerty123", "qwertyuiop", "iloveyou", "admin123", "letmein1", "welcome1", "abc12345", "farmfresh"];

function passwordStrength(pw) {
    if (pw === "") return null;
    const classes = [/[a-z]/, /[A-Z]/, /\d/, /[^A-Za-z0-9]/].filter(re => re.test(pw)).length;
    const score = classes + (pw.length >= 8 ? 1 : 0) + (pw.length >= 12 ? 1 : 0);
    const common = COMMON_PASSWORDS.includes(pw.toLowerCase()) || /^(.)\1+$/.test(pw);
    if (common || pw.length < 8 || score <= 3) return "weak";
    if (score >= 5 && pw.length >= 10) return "strong";
    return "medium";
}

function updateStrength() {
    const box = document.getElementById("pwStrength");
    const level = passwordStrength(document.getElementById("registerPassword").value);
    box.hidden = level === null;
    box.dataset.level = level || "";
    document.getElementById("pwStrengthLabel").textContent =
        level ? "Strength: " + level.charAt(0).toUpperCase() + level.slice(1) : "";
}
document.getElementById("registerPassword").addEventListener("input", updateStrength);
document.getElementById("registerForm").addEventListener("reset", () => setTimeout(updateStrength, 0));

// ---- Email OTP (login + registration) ----
let otpPurpose = "";
let resendTimer = null;

function loginPassword_clear() { document.getElementById("loginPassword").value = ""; }

function showOtp(info) {
    otpPurpose = info.purpose;
    ["loginBox", "registerBox", "forgotBox"].forEach(id => document.getElementById(id).classList.add("hidden"));
    document.getElementById("otpBox").classList.remove("hidden");
    setTopbar("Wrong place?", "Back", cancelOtp);
    document.getElementById("otpTitle").textContent = otpPurpose === "login" ? "Two-Step Login" : "Verify Your Email";
    document.getElementById("otpSubtitle").textContent =
        "Enter the 6-digit code sent to " + info.email + ". It expires in " + info.expiry_minutes + " minutes.";
    document.getElementById("otpCode").value = "";
    document.getElementById("otpCodeError").textContent = "";
    const m = document.getElementById("otpMessage");
    m.textContent = "Check your inbox (and spam folder).";
    m.className = "message";
    document.getElementById("otpSubmit").disabled = false;
    startResendCountdown(info.resend_in || 30);
    document.getElementById("otpCode").focus();
}

function startResendCountdown(seconds) {
    clearInterval(resendTimer);
    resendTimer = runResendCountdown(document.getElementById("otpResend"), seconds);
}

// Disables the button and counts down; returns the interval id.
function runResendCountdown(btn, seconds) {
    let left = seconds;
    let id = null;
    const tick = () => {
        btn.disabled = left > 0;
        btn.textContent = left > 0 ? "Resend code (" + left + "s)" : "Resend code";
        if (left <= 0) clearInterval(id);
        left--;
    };
    tick();
    id = setInterval(tick, 1000);
    return id;
}

function cancelOtp(event) {
    if (event) event.preventDefault();
    clearInterval(resendTimer);
    if (otpPurpose === "login") showLogin(); else showRegister();
}

async function otpPost(action, extra) {
    const fd = new FormData();
    fd.append("action", action);
    fd.append("purpose", otpPurpose);
    Object.entries(extra || {}).forEach(([k, v]) => fd.append(k, v));
    const response = await fetch("otp.php", { method: "POST", body: fd });
    return response.json();
}

async function resendOtp() {
    const m = document.getElementById("otpMessage");
    try {
        const r = await otpPost("resend");
        m.textContent = r.message;
        m.className = r.success ? "message success" : "message error-message";
        if (r.resend_in) startResendCountdown(r.resend_in);
        if (r.expired) setTimeout(cancelOtp, 1800);
    } catch (e) {
        m.textContent = "Could not connect to the server.";
        m.className = "message error-message";
    }
}

document.getElementById("age").addEventListener("input", function() {
    this.value = this.value.replace(/\D/g, "").slice(0, 3);
});

document.getElementById("otpCode").addEventListener("input", function() {
    this.value = this.value.replace(/\D/g, "").slice(0, 6);
});

document.getElementById("otpForm").addEventListener("submit", async function(event) {
    event.preventDefault();
    const code = document.getElementById("otpCode").value.trim();
    const err = document.getElementById("otpCodeError");
    const m = document.getElementById("otpMessage");
    err.textContent = "";
    if (!/^\d{6}$/.test(code)) { err.textContent = "Please enter the 6-digit code."; return; }

    try {
        const r = await otpPost("verify", { otp: code });
        m.textContent = r.message;
        m.className = r.success ? "message success" : "message error-message";
        if (r.success && otpPurpose === "login") {
            document.getElementById("otpSubmit").disabled = true;
            setTimeout(() => { window.location.href = "dashboard.php"; }, 700);
        } else if (r.success) {
            document.getElementById("otpSubmit").disabled = true;
            document.getElementById("registerForm").reset();
            refreshQuestionOptions();
            setTimeout(() => { showLogin(); 
                document.getElementById("loginMessage").textContent = r.message;
                document.getElementById("loginMessage").className = "message success"; }, 1500);
        } else if (r.expired) {
            setTimeout(cancelOtp, 1800);
        } else {
            document.getElementById("otpCode").select();
        }
    } catch (e) {
        m.textContent = "Could not connect to the server.";
        m.className = "message error-message";
    }
});

// ---- Login attempts banner: "X attempts left" + lockout countdown ----
let lockTimer = null;

function setPips(used, max) {
    document.querySelectorAll("#attemptPips i").forEach((pip, i) => {
        pip.classList.toggle("used", i < used);
        pip.hidden = i >= max;
    });
}

function hideAttemptBanner() {
    clearInterval(lockTimer);
    document.getElementById("attemptBanner").classList.add("hidden");
}

function showAttemptsLeft(left, max) {
    clearInterval(lockTimer);
    const b = document.getElementById("attemptBanner");
    b.className = "attempt-banner " + (left <= 1 ? "danger" : "warn");
    document.getElementById("attemptTitle").textContent = "Wrong password";
    document.getElementById("attemptDetail").textContent =
        "Only " + max + " attempts allowed. " + left + " attempt" + (left === 1 ? "" : "s") + " left before a temporary lock.";
    document.getElementById("attemptTimer").classList.add("hidden");
    document.getElementById("attemptBarWrap").classList.add("hidden");
    setPips(max - left, max);
}

function fmtTime(sec) {
    return Math.floor(sec / 60) + ":" + String(sec % 60).padStart(2, "0");
}

function startLockCountdown(seconds, max) {
    const button = document.querySelector("#loginForm .main-button");
    const b = document.getElementById("attemptBanner");
    const timer = document.getElementById("attemptTimer");
    const barWrap = document.getElementById("attemptBarWrap");
    const bar = document.getElementById("attemptBar");
    clearInterval(lockTimer);
    button.disabled = true;

    b.className = "attempt-banner locked";
    document.getElementById("attemptTitle").textContent = "Too many failed attempts";
    timer.classList.remove("hidden");
    barWrap.classList.remove("hidden");
    setPips(max, max);

    const end = Date.now() + seconds * 1000;
    const tick = () => {
        const left = Math.max(0, Math.ceil((end - Date.now()) / 1000));
        if (left <= 0) {
            clearInterval(lockTimer);
            button.disabled = false;
            b.className = "attempt-banner ok";
            document.getElementById("attemptTitle").textContent = "You can try again now";
            document.getElementById("attemptDetail").textContent = max + " new attempts available.";
            timer.classList.add("hidden");
            barWrap.classList.add("hidden");
            setPips(0, max);
            return;
        }
        document.getElementById("attemptDetail").textContent = "Login is locked. Try again in " + left + " second" + (left === 1 ? "" : "s") + ".";
        timer.textContent = fmtTime(left);
        bar.style.width = (left / seconds * 100) + "%";
    };
    tick();
    lockTimer = setInterval(tick, 250);
}

// ---- Forgot password flow ----
function setForgotStep(step) {
    [1, 2, 3].forEach(n => document.getElementById("forgotStep" + n).classList.toggle("hidden", n !== step));
    document.getElementById("forgotSubtitle").textContent = [
        "",
        "Enter your email or username to get a one-time code",
        "Enter the 6-digit code we sent you",
        "Answer your authentication questions and choose a new password"
    ][step];
    forgotStep = step;
    if (step !== 2) clearInterval(forgotResendTimer);
}
let forgotStep = 1;
let forgotIdentifier = "";
let forgotResendTimer = null;

async function resendForgotCode() {
    const message = document.getElementById("forgotMessage");
    const show = (text, ok) => { message.textContent = text; message.className = ok ? "message success" : "message error-message"; };
    try {
        const r = await forgotPost({ action: "resend" });
        show(r.message, r.success);
        if (r.resend_in) {
            clearInterval(forgotResendTimer);
            forgotResendTimer = runResendCountdown(document.getElementById("forgotResend"), r.resend_in);
        }
        if (r.expired) setTimeout(() => { setForgotStep(1); loadCaptcha("forgot"); show("", true); }, 1800);
        else document.getElementById("forgotOtp").value = "";
    } catch (e) {
        show("Could not connect to the server.", false);
    }
}

async function forgotPost(data) {
    const fd = new FormData();
    Object.entries(data).forEach(([k, v]) => fd.append(k, v));
    const response = await fetch("forgot_password.php", { method: "POST", body: fd });
    return response.json();
}

document.getElementById("forgotForm").addEventListener("submit", async function(event) {
    event.preventDefault();
    const message = document.getElementById("forgotMessage");
    const show = (text, ok) => { message.textContent = text; message.className = ok ? "message success" : "message error-message"; };

    try {
        if (forgotStep === 1) {
            const id = document.getElementById("forgotIdentifier").value.trim();
            if (id === "") return show("Please enter your email or username.", false);
            if (captchaMissing("forgot")) return;
            const r = await forgotPost({ action: "request", identifier: id, captcha: captchaValue("forgot") });
            if (!r.success) { loadCaptcha("forgot"); return show(r.message, false); }
            forgotIdentifier = id;
            setForgotStep(2);
            clearInterval(forgotResendTimer);
            forgotResendTimer = runResendCountdown(document.getElementById("forgotResend"), r.resend_in || 30);
            show("If that account exists, a 6-digit code was sent to its registered email. It expires in 5 minutes. Check your inbox (and spam folder).", true);
        } else if (forgotStep === 2) {
            const otp = document.getElementById("forgotOtp").value.trim();
            if (!/^\d{6}$/.test(otp)) return show("Please enter the 6-digit code.", false);
            const r = await forgotPost({ action: "verify_otp", identifier: forgotIdentifier, otp: otp });
            if (!r.success) return show(r.message, false);
            r.questions.forEach((q, i) => { document.getElementById("forgotQ" + (i + 1)).textContent = q; });
            setForgotStep(3);
            show("", true);
        } else {
            const pw = document.getElementById("forgotNewPassword").value;
            const cf = document.getElementById("forgotConfirmPassword").value;
            const answers = [1, 2, 3].map(i => document.getElementById("forgotA" + i).value.trim());
            if (answers.some(a => a === "")) return show("Please answer all three questions.", false);
            if (!isValidPassword(pw)) return show("Password must be at least 8 characters and include a letter and number.", false);
            if (pw !== cf) return show("Passwords do not match.", false);
            const r = await forgotPost({ action: "reset", password: pw, answer1: answers[0], answer2: answers[1], answer3: answers[2] });
            if (!r.success) {
                show(r.message, false);
                if (r.expired) setTimeout(() => { setForgotStep(1); loadCaptcha("forgot"); }, 1500);
                return;
            }
            show(r.message, true);
            document.getElementById("forgotForm").reset();
            setTimeout(() => { showLogin(); document.getElementById("loginMessage").textContent = r.message; document.getElementById("loginMessage").className = "message success"; }, 1500);
        }
    } catch (error) {
        show("Could not connect to the server.", false);
    }
});

function clearRegisterErrors() {
    ["nameError", "emailError", "phoneError", "ageError", "genderError", "purokError", "barangayError", "userTypeError",
     "registerPasswordError", "confirmPasswordError", "termsError",
     "usernameError", "question1Error", "question2Error", "question3Error"].forEach(id => {
        document.getElementById(id).textContent = "";
    });
    document.getElementById("registerCaptchaError").textContent = "";
    document.getElementById("registerMessage").textContent = "";
}

function clearLoginErrors() {
    document.getElementById("loginEmailError").textContent = "";
    document.getElementById("loginPasswordError").textContent = "";
    document.getElementById("loginCaptchaError").textContent = "";
    document.getElementById("loginMessage").textContent = "";
}

function clearMessages() {
    clearRegisterErrors();
    clearLoginErrors();
    ["login", "register", "forgot"].forEach(p => { document.getElementById(p + "CaptchaError").textContent = ""; });
}

function showPrivacy(event) {
    if (event) event.preventDefault();
    document.getElementById("privacyModal").classList.remove("hidden");
}

function closePrivacy() {
    document.getElementById("privacyModal").classList.add("hidden");
}

if (new URLSearchParams(location.search).get("expired") === "1") {
    showLogin();
    const m = document.getElementById("loginMessage");
    m.textContent = "You were logged out after 15 minutes of inactivity. Please login again.";
    m.className = "message error-message";
} else {
    loadCaptcha("register");   // register form is the default view; only one CAPTCHA is active at a time
}

document.getElementById("privacyModal").addEventListener("click", function(event) {
    if (event.target === this) closePrivacy();
});
</script>
</body>
</html>
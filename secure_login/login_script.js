'use strict';

let csrfToken = '';

// Fetch the CSRF token from the server when the page loads
async function initializeSecurity() {
    try {
        const res  = await fetch('login.php', { method: 'GET', credentials: 'same-origin' });
        const data = await res.json();
        csrfToken  = data.csrf_token;
    } catch (err) {
        console.error('Security token init failed:', err);
    }
}

// Validate email format
function isValidEmail(email) {
    return /^[a-zA-Z0-9._%+]+@[a-zA-Z0-9.]+\.[a-zA-Z]{2,}$/.test(email);
}

// Validate all login fields
function validateForm(email, password) {
    if (!email || !password)      return { ok: false, msg: 'All fields are required.' };
    if (!isValidEmail(email))     return { ok: false, msg: 'Please enter a valid email address.' };
    if (password.length < 8)      return { ok: false, msg: 'Password must be at least 8 characters.' };
    if (password.length > 128)    return { ok: false, msg: 'Password is too long.' };
    return { ok: true };
}

// Display message safely using textContent (prevents XSS)
function showMsg(type, text) {
    const el    = document.getElementById(type === 'error' ? 'errorMsg' : 'successMsg');
    const other = document.getElementById(type === 'error' ? 'successMsg' : 'errorMsg');
    el.textContent = text;   // Safe: encodes < > & " automatically
    el.hidden = false;
    other.hidden = true;
}

// Handle login button click
async function handleLogin() {
    const email    = document.getElementById('email').value.trim();
    const password = document.getElementById('password').value;
    const btn      = document.getElementById('loginBtn');

    document.getElementById('errorMsg').hidden   = true;
    document.getElementById('successMsg').hidden = true;

    const v = validateForm(email, password);
    if (!v.ok) { showMsg('error', v.msg); return; }

    btn.disabled    = true;
    btn.textContent = 'Logging in...';

    try {
        const res = await fetch('login.php', {
            method:      'POST',
            headers:     { 'Content-Type': 'application/json' },
            credentials: 'same-origin',
            body:        JSON.stringify({ email, password, csrf_token: csrfToken })
        });
        if (!res.ok) throw new Error('Server error');
        const data = await res.json();
        if (data.success) {
            showMsg('success', data.message);
            setTimeout(() => { window.location.href = 'dashboard.php'; }, 900);
        } else {
            showMsg('error', data.message);
        }
    } catch (err) {
        showMsg('error', 'An unexpected error occurred. Please try again.');
    } finally {
        btn.disabled    = false;
        btn.textContent = '\uD83D\uDD10 Log In';
    }
}

document.addEventListener('DOMContentLoaded', initializeSecurity);

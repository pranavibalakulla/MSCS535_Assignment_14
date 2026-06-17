'use strict';

let csrfToken = '';

async function initializeSecurity() {
    try {
        const res  = await fetch('register.php', { method: 'GET', credentials: 'same-origin' });
        const data = await res.json();
        csrfToken  = data.csrf_token;
    } catch (err) {
        console.error('Security token init failed:', err);
    }
}

function isValidEmail(email) {
    return /^[a-zA-Z0-9._%+]+@[a-zA-Z0-9.]+\.[a-zA-Z]{2,}$/.test(email);
}

function showMsg(type, text) {
    const el    = document.getElementById(type === 'error' ? 'errorMsg' : 'successMsg');
    const other = document.getElementById(type === 'error' ? 'successMsg' : 'errorMsg');
    el.textContent = text;
    el.hidden = false;
    other.hidden = true;
}

async function handleRegister() {
    const email    = document.getElementById('email').value.trim();
    const password = document.getElementById('password').value;
    const confirm  = document.getElementById('confirm').value;
    const btn      = document.getElementById('registerBtn');

    document.getElementById('errorMsg').hidden   = true;
    document.getElementById('successMsg').hidden = true;

    if (!email || !password || !confirm) { showMsg('error', 'All fields are required.'); return; }
    if (!isValidEmail(email))            { showMsg('error', 'Please enter a valid email address.'); return; }
    if (password.length < 8)             { showMsg('error', 'Password must be at least 8 characters.'); return; }
    if (password.length > 128)           { showMsg('error', 'Password is too long.'); return; }
    if (password !== confirm)            { showMsg('error', 'Passwords do not match.'); return; }

    btn.disabled    = true;
    btn.textContent = 'Creating account...';

    try {
        const res = await fetch('register.php', {
            method:      'POST',
            headers:     { 'Content-Type': 'application/json' },
            credentials: 'same-origin',
            body:        JSON.stringify({ email, password, confirm, csrf_token: csrfToken })
        });
        if (!res.ok) throw new Error('Server error');
        const data = await res.json();
        if (data.success) {
            showMsg('success', data.message);
            setTimeout(() => { window.location.href = 'index.html'; }, 1500);
        } else {
            showMsg('error', data.message);
        }
    } catch (err) {
        showMsg('error', 'An unexpected error occurred. Please try again.');
    } finally {
        btn.disabled    = false;
        btn.textContent = '\u2713 Create Account';
    }
}

document.addEventListener('DOMContentLoaded', initializeSecurity);

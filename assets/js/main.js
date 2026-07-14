function showToast(message, type = 'success') {
    const wrap = document.getElementById('toastWrap') || (() => {
        const d = document.createElement('div');
        d.id = 'toastWrap';
        d.style.cssText = 'position:fixed;top:20px;right:20px;z-index:2000;';
        document.body.appendChild(d);
        return d;
    })();
    const el = document.createElement('div');
    el.className = `alert alert-${type === 'error' ? 'danger' : type} shadow-sm mb-2`;
    el.style.cssText = 'min-width:260px;border-radius:10px;font-size:14px;';
    el.innerHTML = `${message} <button type="button" class="btn-close float-end" onclick="this.parentElement.remove()"></button>`;
    wrap.appendChild(el);
    setTimeout(() => el.remove(), 3500);
}

function formData(form) {
    return Object.fromEntries(new FormData(form).entries());
}

async function apiPost(url, data) {
    const body = new FormData();
    Object.entries(data).forEach(([k, v]) => body.append(k, v));
    body.append('csrf_token', window.CSRF_TOKEN || '');
    const res = await fetch(url, { method: 'POST', body });
    return res.json();
}

function confirmAction(message) {
    return window.confirm(message);
}

function fmtMoney(n) {
    return '৳' + Number(n || 0).toLocaleString(undefined, { minimumFractionDigits: 2, maximumFractionDigits: 2 });
}

function reloadPage() {
    setTimeout(() => window.location.reload(), 700);
}

document.addEventListener('DOMContentLoaded', () => {
    const toggle = document.getElementById('navToggle');
    const sidebar = document.querySelector('.atelier-sidebar');
    if (toggle && sidebar) {
        toggle.addEventListener('click', () => sidebar.classList.toggle('open'));
    }
});

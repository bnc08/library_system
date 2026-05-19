/**
 * utils.js — Helper / utility functions
 */

/**
 * Initialises live filtering on a <table> using a search input.
 * @param {HTMLInputElement} input
 * @param {HTMLTableElement} table
 */
export function initSearch(input, table) {
    input.addEventListener('input', () => {
        const query = input.value.toLowerCase();
        Array.from(table.querySelectorAll('tbody tr')).forEach(row => {
            row.style.display = row.textContent.toLowerCase().includes(query) ? '' : 'none';
        });
    });
}

/**
 * Formats a date string as "Jan 01, 2025".
 * @param {string} dateStr  ISO date string
 * @returns {string}
 */
export function formatDate(dateStr) {
    if (!dateStr) return '—';
    return new Date(dateStr).toLocaleDateString('en-US', {
        year: 'numeric', month: 'short', day: '2-digit'
    });
}

/**
 * Returns true if a due-date string is in the past.
 * @param {string} dueDateStr
 * @returns {boolean}
 */
export function isOverdue(dueDateStr) {
    return new Date(dueDateStr) < new Date();
}

/**
 * Generates a two-letter avatar string from a username.
 * @param {string} username
 * @returns {string}
 */
export function getInitials(username = '') {
    return username.slice(0, 1).toUpperCase();
}

/**
 * Displays a toast notification.
 * @param {string} message
 * @param {'success'|'error'} type
 */
export function showToast(message, type = 'success') {
    const toast = document.createElement('div');
    toast.textContent = message;
    toast.style.cssText = `
        position:fixed; bottom:24px; right:24px; z-index:9999;
        padding:12px 20px; border-radius:8px; font-size:14px;
        background:${type === 'success' ? '#166534' : '#7f1d1d'};
        color:${type === 'success' ? '#86efac' : '#fca5a5'};
        border:1px solid ${type === 'success' ? 'rgba(34,197,94,0.3)' : 'rgba(239,68,68,0.3)'};
        box-shadow:0 8px 24px rgba(0,0,0,0.4);
        animation:fadeUp 0.3s ease;
    `;
    document.body.appendChild(toast);
    setTimeout(() => toast.remove(), 3000);
}

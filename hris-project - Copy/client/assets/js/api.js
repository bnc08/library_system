/**
 * api.js — Fetch calls to the server
 * Centralises all API communication.
 */

const BASE_URL = '/server';

/**
 * Generic GET request helper.
 * @param {string} endpoint  e.g. '/routes/books.php'
 * @returns {Promise<any>}
 */
export async function get(endpoint) {
    const res = await fetch(`${BASE_URL}${endpoint}`);
    if (!res.ok) throw new Error(`GET ${endpoint} failed: ${res.status}`);
    return res.json();
}

/**
 * Generic POST request helper.
 * @param {string} endpoint
 * @param {object} body
 * @returns {Promise<any>}
 */
export async function post(endpoint, body = {}) {
    const res = await fetch(`${BASE_URL}${endpoint}`, {
        method:  'POST',
        headers: { 'Content-Type': 'application/json' },
        body:    JSON.stringify(body),
    });
    if (!res.ok) throw new Error(`POST ${endpoint} failed: ${res.status}`);
    return res.json();
}

// ── Named API calls ──────────────────────────────────────────

export const fetchBooks        = ()          => get('/routes/books.php');
export const fetchBorrowedBooks = (userId)   => get(`/routes/borrowed.php?user_id=${userId}`);
export const fetchRecords      = ()          => get('/routes/records.php');
export const fetchLogs         = ()          => get('/routes/logs.php');
export const borrowBook        = (userId, bookId) => post('/routes/borrow.php', { user_id: userId, book_id: bookId });
export const returnBook        = (borrowedId)     => post('/routes/return.php', { borrowed_id: borrowedId });
export const loginUser         = (username, password) => post('/routes/auth.php', { username, password });

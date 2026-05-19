/**
 * main.js — Entry point
 * Initialises all client-side features on DOMContentLoaded.
 */

import { initSearch } from './utils.js';

document.addEventListener('DOMContentLoaded', () => {
    // Live table search (search_books page)
    const searchInput = document.getElementById('searchInput');
    const booksTable  = document.getElementById('booksTable');
    if (searchInput && booksTable) {
        initSearch(searchInput, booksTable);
    }

    // Mark active sidebar link
    const links = document.querySelectorAll('.sidebar a');
    links.forEach(link => {
        if (link.href === window.location.href) {
            link.classList.add('active');
        }
    });
});

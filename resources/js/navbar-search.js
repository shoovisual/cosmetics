// Live product search in navbar
import axios from 'axios';

function debounce(fn, delay = 300) {
    let t;
    return (...args) => {
        clearTimeout(t);
        t = setTimeout(() => fn(...args), delay);
    };
}

function initNavbarLiveSearch() {
    const input = document.getElementById('navbar-search');
    const panel = document.getElementById('navbar-search-results');
    if (!input || !panel) return;

    const list = panel.querySelector('ul');
    const emptyMsg = panel.querySelector('[data-empty]');

    const renderResults = (items) => {
        list.innerHTML = '';
        if (!items || items.length === 0) {
            emptyMsg?.classList.remove('hidden');
            return;
        }
        emptyMsg?.classList.add('hidden');
        items.forEach((p) => {
            const li = document.createElement('li');
            li.className = 'p-3 hover:bg-gray-50';
            li.innerHTML = `
                <a href="${p.url}" class="flex items-center gap-3">
                    <img src="${p.image || 'https://via.placeholder.com/40x40/F3F4F6/9CA3AF?text=IMG'}" alt="${p.name}" class="w-10 h-10 rounded object-cover">
                    <div class="flex-1 min-w-0">
                        <div class="text-sm font-medium text-gray-900 truncate">${p.name}</div>
                        <div class="text-xs text-purple-600">TZS ${p.price}</div>
                    </div>
                    <i class="bi bi-arrow-right text-gray-400"></i>
                </a>
            `;
            list.appendChild(li);
        });
    };

    const showPanel = () => {
        panel.classList.remove('hidden');
    };
    const hidePanel = () => {
        panel.classList.add('hidden');
    };

    const search = debounce(async (term) => {
        term = (term || '').trim();
        if (term.length < 2) {
            list.innerHTML = '';
            emptyMsg?.classList.remove('hidden');
            hidePanel();
            return;
        }
        try {
            const { data } = await axios.get('/search/products', { params: { q: term } });
            renderResults(data?.results || []);
            showPanel();
        } catch (e) {
            renderResults([]);
            showPanel();
        }
    }, 300);

    input.addEventListener('input', (e) => {
        search(e.target.value);
    });

    input.addEventListener('focus', () => {
        if (list.children.length > 0) showPanel();
    });

    document.addEventListener('click', (e) => {
        if (!panel.contains(e.target) && e.target !== input) {
            hidePanel();
        }
    });

    input.addEventListener('keydown', (e) => {
        if (e.key === 'Escape') hidePanel();
    });
}

document.addEventListener('DOMContentLoaded', initNavbarLiveSearch);
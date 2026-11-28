const API_BASE = 'http://localhost:8081/api';

const state = {
    news: [],
    categories: [],
    filters: {
        category: '',
        dateFrom: '',
        dateTo: '',
    },
    pagination: {
        currentPage: 1,
        totalPages: 1,
        perPage: 12,
    },
};

async function loadCategories() {
    try {
        const res = await fetch(`${API_BASE}/categories`);
        const data = await res.json();
        state.categories = data.categories || [];
        renderCategories();
    } catch (err) {
        console.error('Failed to load categories:', err);
    }
}

async function loadNews() {
    const newsList = document.getElementById('newsList');
    newsList.innerHTML = '<div class="loading">Загрузка...</div>';

    try {
        const params = new URLSearchParams({
            limit: state.pagination.perPage,
            offset: (state.pagination.currentPage - 1) * state.pagination.perPage,
        });

        if (state.filters.category) params.set('category', state.filters.category);
        if (state.filters.dateFrom) params.set('date_from', state.filters.dateFrom);
        if (state.filters.dateTo) params.set('date_to', state.filters.dateTo);

        const res = await fetch(`${API_BASE}/news?${params}`);
        if (!res.ok) throw new Error(`HTTP ${res.status}`);

        const data = await res.json();
        state.news = data.news || [];
        state.pagination.totalPages = data.pagination?.total_pages || 1;
        state.pagination.currentPage = data.pagination?.current_page || 1;

        renderNews();
        renderPagination();
    } catch (err) {
        newsList.innerHTML = `<div class="error">Ошибка загрузки: ${err.message}</div>`;
    }
}

function renderCategories() {
    const select = document.getElementById('category');
    select.innerHTML = '<option value="">Все</option>';
    state.categories.forEach(cat => {
        const option = document.createElement('option');
        option.value = cat;
        option.textContent = cat;
        select.appendChild(option);
    });
}

function renderNews() {
    const newsList = document.getElementById('newsList');

    if (state.news.length === 0) {
        newsList.innerHTML = '<div class="empty">Новости не найдены</div>';
        return;
    }

    newsList.innerHTML = state.news.map(news => `
        <article class="news-card">
            ${news.image ? `<img src="${news.image}" alt="${escapeHtml(news.title)}">` : ''}
            <div class="content">
                <span class="category">${escapeHtml(news.category)}</span>
                <h3>${escapeHtml(news.title)}</h3>
                <p class="description">${escapeHtml(news.description)}</p>
            </div>
        </article>
    `).join('');
}

function renderPagination() {
    const prevBtn = document.getElementById('prevPage');
    const nextBtn = document.getElementById('nextPage');
    const pageInfo = document.getElementById('pageInfo');

    prevBtn.disabled = state.pagination.currentPage <= 1;
    nextBtn.disabled = state.pagination.currentPage >= state.pagination.totalPages;
    pageInfo.textContent = `Страница ${state.pagination.currentPage} из ${state.pagination.totalPages}`;
}

function escapeHtml(str) {
    if (!str) return '';
    const div = document.createElement('div');
    div.textContent = str;
    return div.innerHTML;
}

document.getElementById('applyFilters').addEventListener('click', () => {
    state.filters.category = document.getElementById('category').value;
    state.filters.dateFrom = document.getElementById('dateFrom').value;
    state.filters.dateTo = document.getElementById('dateTo').value;
    state.pagination.currentPage = 1;
    loadNews();
});

document.getElementById('resetFilters').addEventListener('click', () => {
    document.getElementById('category').value = '';
    document.getElementById('dateFrom').value = '';
    document.getElementById('dateTo').value = '';
    state.filters = { category: '', dateFrom: '', dateTo: '' };
    state.pagination.currentPage = 1;
    loadNews();
});

document.getElementById('prevPage').addEventListener('click', () => {
    if (state.pagination.currentPage > 1) {
        state.pagination.currentPage--;
        loadNews();
    }
});

document.getElementById('nextPage').addEventListener('click', () => {
    if (state.pagination.currentPage < state.pagination.totalPages) {
        state.pagination.currentPage++;
        loadNews();
    }
});

loadCategories();
loadNews();

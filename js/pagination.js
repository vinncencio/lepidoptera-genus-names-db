class Pagination {
    constructor(config = {}) {
        this.container = config.container || document.getElementById('pagination-container');
        this.dataContainer = config.dataContainer || document.getElementById('data-container');
        this.totalContainer = config.totalContainer || document.getElementById('totalResults');
        this.searchInput = config.searchInput || document.getElementById('search-input');
        this.searchField = config.searchField || document.getElementById('search-field');
        this.pageSizeSelect = config.pageSizeSelect || document.getElementById('page-size');

        this.currentPage = 1;
        this.pageSize = 10;
        this.totalPages = 1;
        this.searchTerm = '';
        this.searchFieldValue = 'Genus';
        this.apiUrl = config.apiUrl || './../pagination.php';
        
        this.init();
    }
    
    init() {
        if (this.searchInput) {
            this.searchInput.addEventListener('input', this.debounce(() => {
                this.searchTerm = this.searchInput.value;
                this.currentPage = 1;
                this.loadData();
            }, 300));
        }
        if (this.searchField) {
            this.searchField.addEventListener('change', () => {
                this.searchFieldValue = this.searchField.value;
                this.currentPage = 1;
                this.loadData();
            });
        }
        if (this.pageSizeSelect) {
            this.pageSizeSelect.addEventListener('change', () => {
                this.pageSize = parseInt(this.pageSizeSelect.value);
                this.currentPage = 1;
                this.loadData();
            });
        }
        this.loadData();
    }
    
    debounce(func, wait) {
        let timeout;
        return function executedFunction(...args) {
            const later = () => {
                clearTimeout(timeout);
                func(...args);
            };
            clearTimeout(timeout);
            timeout = setTimeout(later, wait);
        };
    }
    
    async loadData() {
        try {
            const params = new URLSearchParams({
                page: this.currentPage,
                limit: this.pageSize,
                search: this.searchTerm,
                search_field: this.searchFieldValue
            });
            
            const response = await fetch(`${this.apiUrl}?${params}`);
            const data = await response.json();
            // console.log(data);

            this.totalPages = data.total_pages;
            this.total = data.total;
            this.renderTotal();

            this.renderData(data.data);
            this.renderPagination();
        } catch (error) {
            console.error('Error loading data:', error);
        }
    }
    
    renderData(data) {
        if (!this.dataContainer) return;
        if (data.length === 0) {
            this.dataContainer.innerHTML = '<tr><td colspan="4">No data found</td></tr>';
            return;
        }
        let html = data.map(item => `
            <tr>
                <td class="td-id">${item.id}</td>
                <td><span class="taxon-name">${this.escapeHtml(item.Genus)}</span>&nbsp;&nbsp;${this.escapeHtml(item.Author)}, ${this.escapeHtml(item.Year)}</td>
                <td>${this.escapeHtml(item.Family)}</td>
                <td>${this.escapeHtml(item.Status)}</td>
            </tr>
        `).join('');
        this.dataContainer.innerHTML = html;
    }

    renderTotal(){
        if (!this.totalContainer) return;
        const html = `${this.total}`;
        this.totalContainer.innerHTML = html;
    }
    
    escapeHtml(text) {
        const div = document.createElement('div');
        div.textContent = text;
        return div.innerHTML;
    }
    
    renderPagination() {
        if (!this.container) return;
        
        let html = '';
        
        // Кнопка "Предыдущая"
        html += `
            <button class="page-btn ${this.currentPage === 1 ? 'disabled' : ''}" 
                onclick="pagination.goToPage(${this.currentPage - 1})" 
                ${this.currentPage === 1 ? 'disabled' : ''}>
                &laquo; Previous
            </button>`;
        
        // Номера страниц
        const maxVisiblePages = 5;
        let startPage = Math.max(1, this.currentPage - Math.floor(maxVisiblePages / 2));
        let endPage = Math.min(this.totalPages, startPage + maxVisiblePages - 1);
        
        if (endPage - startPage + 1 < maxVisiblePages) {
            startPage = Math.max(1, endPage - maxVisiblePages + 1);
        }
        
        for (let i = startPage; i <= endPage; i++) {
            html += `
                <button class="page-btn ${i === this.currentPage ? 'active' : ''}" 
                    onclick="pagination.goToPage(${i})">
                    ${i}
                </button>`;
        }
        
        // Кнопка "Следующая"
        html += `
            <button class="page-btn ${this.currentPage === this.totalPages ? 'disabled' : ''}" 
                onclick="pagination.goToPage(${this.currentPage + 1})" 
                ${this.currentPage === this.totalPages ? 'disabled' : ''}>
                Next &raquo;
            </button>`;
        
        // Информация о странице
        html += `
            <span class="page-info">
                Page ${this.currentPage} of ${this.totalPages}
            </span>`;
        
        this.container.innerHTML = html;
    }
    
    goToPage(page) {
        if (page < 1 || page > this.totalPages || page === this.currentPage) {
            return;
        }
        this.currentPage = page;
        this.loadData();
        
        // Прокрутка к началу таблицы
        if (this.dataContainer) {
            this.dataContainer.scrollIntoView({ behavior: 'smooth' });
        }
    }
}

// Инициализация при загрузке страницы
document.addEventListener('DOMContentLoaded', () => {
    window.pagination = new Pagination();
});
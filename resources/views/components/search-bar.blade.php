<!-- Search Bar Component -->
<div class="search-container position-relative">
    <form action="{{ route('products.search') }}" method="GET" id="searchForm">
        <div class="input-group">
            <input
                type="text"
                id="searchInput"
                name="q"
                class="form-control"
                placeholder="Search products by name..."
                autocomplete="off"
            >
            
            <select id="categoryFilter" name="category" class="form-select" style="max-width: 200px;">
                <option value="all">All Categories</option>
                <option value="PlayStation Games">PlayStation Games</option>
                <option value="Xbox Games">Xbox Games</option>
                <option value="Nintendo Games">Nintendo Games</option>
                <option value="PlayStation Cards">PlayStation Cards</option>
                <option value="Xbox Cards">Xbox Cards</option>
                <option value="Consoles">Consoles</option>
                <option value="Headphones">Headphones</option>
            </select>
            
            <button class="btn btn-primary" type="submit" id="searchButton">
                🔍 Search
            </button>
        </div>
    </form>

    <!-- Search Results Dropdown -->
    <div id="searchResults" class="search-dropdown position-absolute w-100 mt-2" style="display: none;">
        <div id="resultsContainer"></div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const searchInput = document.getElementById('searchInput');
    const searchResults = document.getElementById('searchResults');
    const resultsContainer = document.getElementById('resultsContainer');
    const categoryFilter = document.getElementById('categoryFilter');
    let searchTimeout;

    // Real-time search as user types
    searchInput.addEventListener('input', function() {
        clearTimeout(searchTimeout);
        const query = this.value.trim();
        
        if (query.length < 2) {
            searchResults.style.display = 'none';
            return;
        }

        searchTimeout = setTimeout(() => {
            performSearch(query);
        }, 300); // Wait 300ms after user stops typing
    });

    // Category filter change
    categoryFilter.addEventListener('change', function() {
        if (searchInput.value.trim().length >= 2) {
            performSearch(searchInput.value.trim());
        }
    });

    // Perform AJAX search
    function performSearch(query) {
        const category = categoryFilter.value;
        
        // #region agent log
        fetch('http://127.0.0.1:7242/ingest/adea8491-07d9-4236-912d-b673d51f1863', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({
                sessionId: 'debug-session',
                runId: 'run1',
                hypothesisId: 'A',
                location: 'search-bar.blade:performSearch:entry',
                message: 'Perform search invoked',
                data: { query, category },
                timestamp: Date.now()
            })
        }).catch(() => {});
        // #endregion

        fetch(`/search?q=${encodeURIComponent(query)}&category=${encodeURIComponent(category)}`, {
            headers: {
                'X-Requested-With': 'XMLHttpRequest'
            }
        })
        .then(response => response.json())
        .then(data => {
            // #region agent log
            fetch('http://127.0.0.1:7242/ingest/adea8491-07d9-4236-912d-b673d51f1863', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({
                    sessionId: 'debug-session',
                    runId: 'run1',
                    hypothesisId: 'C',
                    location: 'search-bar.blade:performSearch:response',
                    message: 'Search response received',
                    data: {
                        keys: Object.keys(data || {}),
                        isArray: Array.isArray(data),
                        length: Array.isArray(data) ? data.length : null,
                        preview: data && data.products ? data.products.slice(0, 3) : null
                    },
                    timestamp: Date.now()
                })
            }).catch(() => {});
            // #endregion

            displayResults(data);
        })
        .catch(error => {
            console.error('Search error:', error);

            // #region agent log
            fetch('http://127.0.0.1:7242/ingest/adea8491-07d9-4236-912d-b673d51f1863', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({
                    sessionId: 'debug-session',
                    runId: 'run1',
                    hypothesisId: 'E',
                    location: 'search-bar.blade:performSearch:catch',
                    message: 'Fetch failed',
                    data: { error: String(error) },
                    timestamp: Date.now()
                })
            }).catch(() => {});
            // #endregion
        });
    }

    // Display search results
    function displayResults(products) {
        // #region agent log
        fetch('http://127.0.0.1:7242/ingest/adea8491-07d9-4236-912d-b673d51f1863', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({
                sessionId: 'debug-session',
                runId: 'run1',
                hypothesisId: 'D',
                location: 'search-bar.blade:displayResults:entry',
                message: 'Display results invoked',
                data: {
                    isArray: Array.isArray(products),
                    length: Array.isArray(products) ? products.length : null,
                    hasProductsField: !!(products && products.products),
                    productsFieldLength: products && products.products ? products.products.length : null
                },
                timestamp: Date.now()
            })
        }).catch(() => {});
        // #endregion

        if (Array.isArray(products) && products.length === 0) {
            resultsContainer.innerHTML = '<div class="p-3 text-center">No products found</div>';
            searchResults.style.display = 'block';
            return;
        }

        const list = Array.isArray(products) ? products : (products && products.products ? products.products : []);

        let html = '<div class="list-group">';
        list.forEach(product => {
            html += `
                <a href="/product/${product.id}" class="list-group-item list-group-item-action">
                    <div class="d-flex align-items-center">
                        ${product.image ? `<img src="${product.image}" alt="${product.name}" style="width: 50px; height: 50px; object-fit: cover; margin-right: 15px;">` : ''}
                        <div>
                            <h6 class="mb-0">${product.name}</h6>
                            <small class="text-muted">${product.category}</small>
                            <div class="fw-bold text-primary">$${product.price}</div>
                        </div>
                    </div>
                </a>
            `;
        });
        html += '</div>';
        
        resultsContainer.innerHTML = html;
        searchResults.style.display = 'block';
    }

    // Close dropdown when clicking outside
    document.addEventListener('click', function(event) {
        if (!event.target.closest('.search-container')) {
            searchResults.style.display = 'none';
        }
    });
});
</script>

<style>
.search-dropdown {
    background: white;
    border: 1px solid #ddd;
    border-radius: 4px;
    box-shadow: 0 4px 6px rgba(0,0,0,0.1);
    max-height: 400px;
    overflow-y: auto;
    z-index: 1000;
}
</style>


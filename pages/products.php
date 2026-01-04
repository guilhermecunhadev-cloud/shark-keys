<?php require_once __DIR__ . '/../includes/header.php'; ?>

<div class="products-page">
  <!-- Botão de Filtro Mobile -->
  <button class="mobile-filter-btn" onclick="toggleMobileFilters()">
    <span class="filter-icon">⚙</span>
    <span>Filtros</span>
    <span class="filter-arrow">▼</span>
  </button>

  <div class="filters-sidebar" id="filtersSidebar">
    <div class="filters-header">
      <h3>Filtros</h3>
      <div class="filters-header-buttons">
        <button class="clear-filters" onclick="clearAllFilters()">Limpar</button>
        <button class="close-filters" onclick="toggleMobileFilters()">✕</button>
      </div>
    </div>
    
    <!-- Busca por nome -->
    <div class="filter-group">
      <label>Buscar por nome:</label>
      <input type="text" id="searchInput" placeholder="Digite o nome do jogo..." onkeyup="filterProducts()" oninput="filterProducts()">
      <small style="color: var(--muted); font-size: 12px; margin-top: 4px; display: block;">
        Busca em todos os produtos, independente da categoria
      </small>
      <div id="activeFilter" style="display: none; margin-top: 8px; padding: 6px 10px; background: rgba(106, 171, 194, 0.1); border: 1px solid rgba(106, 171, 194, 0.3); border-radius: 6px; font-size: 12px; color: var(--accent);">
        <strong>Filtro ativo:</strong> <span id="activeFilterText"></span>
      </div>
    </div>
    
    <!-- Categorias -->
    <div class="filter-group">
      <label>Categoria:</label>
      <div class="category-buttons">
        <button class="category-btn active" data-category="all" onclick="filterByCategory('all')">Todos</button>
        <button class="category-btn" data-category="CONTA" onclick="filterByCategory('CONTA')">Contas</button>
        <div class="dropdown">
          <button class="category-btn dropdown-btn" onclick="toggleDropdown()">Keys ▼</button>
          <div class="dropdown-content" id="keysDropdown">
            <button class="subcategory-btn" data-category="KEY_COM_DLC" onclick="filterByCategory('KEY_COM_DLC')">Key com todas as DLCs</button>
            <button class="subcategory-btn" data-category="KEY_SEM_DLC" onclick="filterByCategory('KEY_SEM_DLC')">Key sem DLCs</button>
          </div>
        </div>
      </div>
    </div>
    
    <!-- Filtro de preço -->
    <div class="filter-group">
      <label>Preço:</label>
      <div class="price-range">
        <div class="price-inputs">
          <input type="number" id="minPrice" placeholder="Min" min="0" max="1000" onchange="filterProducts()">
          <span>-</span>
          <input type="number" id="maxPrice" placeholder="Max" min="0" max="1000" onchange="filterProducts()">
        </div>
        <div class="price-slider">
          <input type="range" id="priceRange" min="0" max="1000" value="1000" oninput="updatePriceFilter(this.value)">
          <div class="price-labels">
            <span>R$ 0</span>
            <span id="currentPrice">R$ 1000</span>
          </div>
        </div>
      </div>
    </div>
    
    <!-- Ordenação -->
    <div class="filter-group">
      <label>Ordenar por:</label>
      <select id="sortSelect" onchange="sortProducts()">
        <option value="newest">Mais recentes</option>
        <option value="price-low">Menor preço</option>
        <option value="price-high">Maior preço</option>
        <option value="name">Nome A-Z</option>
        <option value="discount">Maior desconto</option>
      </select>
    </div>
  </div>
  
  <div class="products-content">
    <div class="products-header">
      <h2>Catálogo de Produtos</h2>
      <div class="results-info">
        <span id="resultsCount">Carregando...</span>
      </div>
    </div>
    
    <div class="products-grid" id="productsGrid">
      <!-- Produtos serão carregados via JavaScript -->
    </div>
  </div>
</div>

<style>
.products-page {
  display: grid;
  grid-template-columns: 280px 1fr;
  gap: 24px;
  min-height: calc(100vh - 200px);
}

.filters-sidebar {
  background: var(--card);
  border: 1px solid rgba(255,255,255,.06);
  border-radius: 16px;
  padding: 20px;
  height: fit-content;
  position: sticky;
  top: 100px;
}

.filters-header {
  display: flex;
  justify-content: space-between;
  align-items: center;
  margin-bottom: 20px;
  padding-bottom: 12px;
  border-bottom: 1px solid rgba(255,255,255,.06);
}

.filters-header-buttons {
  display: flex;
  gap: 8px;
  align-items: center;
}

.close-filters {
  display: none;
  background: var(--danger);
  color: white;
  border: none;
  border-radius: 6px;
  padding: 8px 12px;
  font-size: 14px;
  cursor: pointer;
  transition: all 0.3s ease;
}

.close-filters:hover {
  background: #dc2626;
  transform: scale(1.05);
}

.filters-header h3 {
  margin: 0;
  color: var(--text);
}

.clear-filters {
  background: transparent;
  border: 1px solid var(--accent);
  color: var(--accent);
  padding: 6px 12px;
  border-radius: 8px;
  cursor: pointer;
  font-size: 12px;
  transition: all 0.3s ease;
}

.clear-filters:hover {
  background: var(--accent);
  color: white;
}

.filter-group {
  margin-bottom: 24px;
}

.filter-group label {
  display: block;
  margin-bottom: 8px;
  color: var(--muted);
  font-weight: 500;
  font-size: 14px;
}

.filter-group input[type="text"],
.filter-group input[type="number"],
.filter-group select {
  width: 100%;
  padding: 10px 12px;
  border-radius: 10px;
  border: 1px solid rgba(255,255,255,.08);
  background: var(--card);
  color: var(--text);
  transition: all 0.3s ease;
}

.filter-group input:focus,
.filter-group select:focus {
  outline: none;
  border-color: var(--accent);
  box-shadow: 0 0 0 3px rgba(106,171,194,.1);
}

.category-buttons {
  display: flex;
  flex-direction: column;
  gap: 8px;
}

.category-btn {
  background: transparent;
  border: 1px solid rgba(255,255,255,.1);
  color: var(--muted);
  padding: 10px 12px;
  border-radius: 10px;
  cursor: pointer;
  transition: all 0.3s ease;
  text-align: left;
  font-size: 14px;
}

.category-btn:hover,
.category-btn.active {
  background: var(--accent);
  color: white;
  border-color: var(--accent);
}

.dropdown {
  position: relative;
}

.dropdown-content {
  display: none;
  position: absolute;
  top: 100%;
  left: 0;
  right: 0;
  background: var(--card);
  border: 1px solid rgba(255,255,255,.1);
  border-radius: 10px;
  padding: 8px;
  z-index: 10;
  box-shadow: 0 8px 25px rgba(0,0,0,.2);
}

.dropdown-content.show {
  display: block;
}

.subcategory-btn {
  display: block;
  width: 100%;
  background: transparent;
  border: none;
  color: var(--muted);
  padding: 8px 12px;
  border-radius: 8px;
  cursor: pointer;
  transition: all 0.3s ease;
  text-align: left;
  font-size: 13px;
}

.subcategory-btn:hover {
  background: rgba(106,171,194,.15);
  color: var(--accent);
}

.price-range {
  display: flex;
  flex-direction: column;
  gap: 12px;
}

.price-inputs {
  display: flex;
  align-items: center;
  gap: 8px;
}

.price-inputs input {
  flex: 1;
  padding: 8px 10px;
  font-size: 13px;
}

.price-inputs span {
  color: var(--muted);
  font-weight: 500;
}

.price-slider {
  position: relative;
}

.price-slider input[type="range"] {
  width: 100%;
  height: 6px;
  border-radius: 3px;
  background: rgba(255,255,255,.1);
  outline: none;
  -webkit-appearance: none;
}

.price-slider input[type="range"]::-webkit-slider-thumb {
  -webkit-appearance: none;
  width: 18px;
  height: 18px;
  border-radius: 50%;
  background: var(--accent);
  cursor: pointer;
  box-shadow: 0 2px 6px rgba(106,171,194,.3);
}

.price-labels {
  display: flex;
  justify-content: space-between;
  margin-top: 8px;
  font-size: 12px;
  color: var(--muted);
}

.products-content {
  min-height: 400px;
}

.products-header {
  display: flex;
  justify-content: space-between;
  align-items: center;
  margin-bottom: 20px;
}

.products-header h2 {
  margin: 0;
  color: var(--text);
}

.results-info {
  color: var(--muted);
  font-size: 14px;
}

.products-grid {
  display: grid;
  grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
  gap: 20px;
}

.product-card {
  background: var(--card);
  border: 1px solid rgba(255,255,255,.06);
  border-radius: 16px;
  overflow: hidden;
  transition: all 0.3s ease;
  display: flex;
  flex-direction: column;
}

.product-link {
  text-decoration: none;
  color: inherit;
  flex: 1;
  display: flex;
  flex-direction: column;
  cursor: pointer;
  position: relative;
  z-index: 1;
  pointer-events: auto;
}

.product-card:hover {
  transform: translateY(-8px);
  box-shadow: 0 20px 40px rgba(106,171,194,.25);
  border-color: rgba(106,171,194,.35);
}

.product-thumb {
  position: relative;
  aspect-ratio: 3/4;
  background: #0b0c10;
  overflow: hidden;
}

.product-thumb img {
  width: 100%;
  height: 100%;
  object-fit: cover;
  transition: transform 0.4s ease;
}

.product-card:hover .product-thumb img {
  transform: scale(1.1);
}

.badge {
  position: absolute;
  top: 10px;
  left: 10px;
  background: #ef4444;
  color: white;
  font-size: 12px;
  padding: 6px 8px;
  border-radius: 999px;
  font-weight: bold;
}

.category-badge {
  position: absolute;
  top: 10px;
  right: 10px;
  background: var(--accent);
  color: white;
  font-size: 10px;
  padding: 4px 8px;
  border-radius: 999px;
  font-weight: 500;
}

.product-body {
  padding: 14px;
}

.product-title {
  font-weight: 700;
  font-size: 15px;
  line-height: 1.3;
  margin: 0 0 8px;
  color: var(--text);
}

.price {
  display: flex;
  gap: 8px;
  align-items: baseline;
}

.price .now {
  color: #22c55e;
  font-weight: 800;
  font-size: 16px;
}

.price .old {
  color: var(--muted);
  text-decoration: line-through;
  font-size: 12px;
}

.product-actions {
  padding: 16px;
  border-top: 1px solid rgba(255,255,255,.06);
  background: rgba(255,255,255,.02);
  position: relative;
  z-index: 2;
  pointer-events: auto;
}

.buy-btn {
  width: 100%;
  padding: 12px 16px;
  background: linear-gradient(135deg, var(--accent), var(--accent-2));
  border: none;
  border-radius: 8px;
  color: white;
  font-size: 14px;
  font-weight: 600;
  cursor: pointer;
  transition: all 0.3s ease;
  display: flex;
  align-items: center;
  justify-content: center;
  gap: 8px;
  position: relative;
  z-index: 2;
  pointer-events: auto;
}

.buy-btn:hover {
  transform: translateY(-2px);
  box-shadow: 0 8px 20px rgba(106, 171, 194, 0.3);
}

.buy-btn:active {
  transform: translateY(0);
}

.btn-icon {
  font-size: 16px;
}

/* Botão de Filtro Mobile */
.mobile-filter-btn {
  display: none;
  width: 100%;
  padding: 16px;
  background: var(--card);
  border: 1px solid rgba(255,255,255,.1);
  border-radius: 12px;
  color: var(--text);
  font-size: 16px;
  font-weight: 600;
  cursor: pointer;
  transition: all 0.3s ease;
  margin-bottom: 16px;
  justify-content: space-between;
  align-items: center;
}

.mobile-filter-btn:hover {
  background: rgba(255,255,255,.05);
  border-color: var(--accent);
}

.mobile-filter-btn.active {
  background: var(--accent);
  color: white;
}

.filter-icon {
  font-size: 18px;
}

.filter-arrow {
  transition: transform 0.3s ease;
  font-size: 12px;
}

.mobile-filter-btn.active .filter-arrow {
  transform: rotate(180deg);
}

/* Garantir que os filtros funcionem no desktop */
@media (min-width: 769px) {
  .filters-sidebar {
    pointer-events: auto !important;
  }
  
  .filters-sidebar * {
    pointer-events: auto !important;
  }
}

/* Garantir que o conteúdo seja clicável apenas no mobile */
@media (max-width: 768px) {
  .products-page {
    position: relative;
    z-index: 1;
  }

  .products-page * {
    pointer-events: auto;
  }

  .filters-sidebar:not(.show) {
    pointer-events: none !important;
  }

  .filters-sidebar:not(.show) * {
    pointer-events: none !important;
  }
}

/* Responsivo Mobile */
@media (max-width: 768px) {
  .products-page {
    grid-template-columns: 1fr;
    gap: 16px;
    padding: 0 16px;
    min-height: auto;
  }
  
  .mobile-filter-btn {
    display: flex;
    margin-bottom: 20px;
    padding: 16px 20px;
    font-size: 16px;
    border-radius: 12px;
    position: relative;
    z-index: 2;
    pointer-events: auto;
  }
  
  .filters-sidebar {
    position: fixed;
    top: 0;
    left: -100%;
    width: 100%;
    height: 100vh;
    background: var(--bg);
    z-index: 999;
    padding: 20px;
    transition: left 0.3s ease;
    overflow-y: auto;
    border-radius: 0;
  }
  
  .filters-sidebar.show {
    left: 0;
  }
  
  .filters-sidebar::before {
    content: '';
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: rgba(0,0,0,0.5);
    z-index: -1;
    opacity: 0;
    transition: opacity 0.3s ease;
  }
  
  .filters-sidebar.show::before {
    opacity: 1;
  }
  
  .filters-header {
    flex-direction: column;
    gap: 16px;
    align-items: stretch;
    margin-bottom: 24px;
    padding-bottom: 16px;
  }
  
  .filters-header h3 {
    text-align: center;
    font-size: 20px;
  }
  
  .filters-header-buttons {
    justify-content: space-between;
    gap: 12px;
  }
  
  .clear-filters {
    flex: 1;
    text-align: center;
    padding: 12px 16px;
    font-size: 14px;
  }
  
  .close-filters {
    display: block;
    padding: 12px 16px;
    font-size: 14px;
  }
  
  .filter-group {
    margin-bottom: 28px;
  }
  
  .filter-group label {
    font-size: 16px;
    margin-bottom: 12px;
  }
  
  .filter-group input[type="text"],
  .filter-group input[type="number"],
  .filter-group select {
    padding: 14px 16px;
    font-size: 16px;
    border-radius: 12px;
  }
  
  .category-buttons {
    gap: 8px;
  }
  
  .category-btn {
    padding: 14px 18px;
    font-size: 16px;
    border-radius: 12px;
  }
  
  .dropdown-content {
    position: static;
    display: block;
    box-shadow: none;
    border: 1px solid rgba(255,255,255,.1);
    margin-top: 8px;
    border-radius: 12px;
    padding: 12px;
  }
  
  .dropdown-content.show {
    display: block;
  }
  
  .subcategory-btn {
    padding: 14px 18px;
    font-size: 16px;
    border-radius: 10px;
  }
  
  .price-inputs {
    flex-direction: column;
    gap: 12px;
  }
  
  .price-inputs input {
    width: 100%;
    padding: 14px 16px;
    font-size: 16px;
  }
  
  .price-slider input[type="range"] {
    height: 8px;
  }
  
  .price-slider input[type="range"]::-webkit-slider-thumb {
    width: 20px;
    height: 20px;
  }
  
  .products-content {
    min-height: auto;
    position: relative;
    z-index: 1;
    pointer-events: auto;
  }
  
  .products-header {
    flex-direction: column;
    gap: 12px;
    align-items: stretch;
    margin-bottom: 24px;
  }
  
  .products-header h2 {
    font-size: 24px;
    text-align: center;
  }
  
  .results-info {
    text-align: center;
    font-size: 16px;
  }
  
  .products-grid {
    grid-template-columns: repeat(auto-fill, minmax(160px, 1fr));
    gap: 16px;
    position: relative;
    z-index: 1;
    pointer-events: auto;
  }
  
  .product-card {
    border-radius: 16px;
    transition: all 0.3s ease;
  }
  
  .product-card:hover {
    transform: translateY(-4px);
  }
  
  .product-thumb {
    aspect-ratio: 3/4;
  }
  
  .product-body {
    padding: 16px;
  }
  
  .product-title {
    font-size: 15px;
    line-height: 1.3;
    margin-bottom: 10px;
  }
  
  .price .now {
    font-size: 16px;
  }
  
  .price .old {
    font-size: 12px;
  }
  
  .product-actions {
    padding: 16px;
  }
  
  .buy-btn {
    padding: 14px 18px;
    font-size: 15px;
    border-radius: 10px;
  }
  
  .badge {
    font-size: 11px;
    padding: 6px 8px;
  }
  
  .category-badge {
    font-size: 10px;
    padding: 4px 8px;
  }
}

@media (max-width: 480px) {
  .products-page {
    padding: 0 12px;
  }
  
  .mobile-filter-btn {
    padding: 14px 18px;
    font-size: 15px;
    margin-bottom: 16px;
  }
  
  .filters-sidebar {
    padding: 16px;
  }
  
  .filters-header {
    gap: 12px;
    margin-bottom: 20px;
  }
  
  .filters-header h3 {
    font-size: 18px;
  }
  
  .clear-filters,
  .close-filters {
    padding: 10px 14px;
    font-size: 13px;
  }
  
  .filter-group {
    margin-bottom: 24px;
  }
  
  .filter-group label {
    font-size: 15px;
    margin-bottom: 10px;
  }
  
  .filter-group input[type="text"],
  .filter-group input[type="number"],
  .filter-group select {
    padding: 12px 14px;
    font-size: 15px;
  }
  
  .category-btn {
    padding: 12px 16px;
    font-size: 15px;
  }
  
  .subcategory-btn {
    padding: 12px 16px;
    font-size: 15px;
  }
  
  .price-inputs input {
    padding: 12px 14px;
    font-size: 15px;
  }
  
  .products-header h2 {
    font-size: 20px;
  }
  
  .results-info {
    font-size: 14px;
  }
  
  .products-grid {
    grid-template-columns: repeat(auto-fill, minmax(140px, 1fr));
    gap: 12px;
  }
  
  .product-body {
    padding: 12px;
  }
  
  .product-title {
    font-size: 14px;
    margin-bottom: 8px;
  }
  
  .price .now {
    font-size: 15px;
  }
  
  .price .old {
    font-size: 11px;
  }
  
  .product-actions {
    padding: 12px;
  }
  
  .buy-btn {
    padding: 12px 16px;
    font-size: 14px;
  }
  
  .badge {
    font-size: 10px;
    padding: 4px 6px;
  }
  
  .category-badge {
    font-size: 9px;
    padding: 3px 6px;
  }
}
</style>

<script>
let allProducts = [];
let filteredProducts = [];

// Carregar produtos via AJAX
async function loadProducts() {
  try {
    const response = await fetch('<?= base_url('api/products.php') ?>');
    const data = await response.json();
    allProducts = data.products || [];
    filteredProducts = [...allProducts];
    
    // Debug: mostrar produtos carregados
    console.log('Produtos carregados:', allProducts);
    console.log('Produtos com CONTA:', allProducts.filter(p => p.title.toLowerCase().includes('conta')));
    
    renderProducts();
    updateResultsCount();
  } catch (error) {
    console.error('Erro ao carregar produtos:', error);
    document.getElementById('productsGrid').innerHTML = '<p>Erro ao carregar produtos</p>';
  }
}

// Renderizar produtos
function renderProducts() {
  const grid = document.getElementById('productsGrid');
  
  console.log('Renderizando produtos:', {
    total: allProducts.length,
    filtrados: filteredProducts.length,
    produtos: filteredProducts.map(p => p.title)
  });
  
  if (filteredProducts.length === 0) {
    grid.innerHTML = '<div class="no-results"><h3>Nenhum produto encontrado</h3><p>Tente ajustar os filtros</p></div>';
    return;
  }
  
  grid.innerHTML = filteredProducts.map(product => `
    <div class="product-card">
      <a href="<?= base_url('pages/product.php?id=') ?>${product.id}" class="product-link" onclick="console.log('Clique no produto:', ${product.id})">
        <div class="product-thumb">
          ${product.promo_percent > 0 ? `<div class="badge">-${product.promo_percent}%</div>` : ''}
          <img src="${product.image || '<?= base_url('assets/img/placeholder.svg') ?>'}" alt="${product.title}">
        </div>
        <div class="product-body">
          <div class="product-title">${product.title}</div>
          <div class="price">
            <span class="now">R$ ${product.final_price.toFixed(2).replace('.', ',')}</span>
            ${product.promo_percent > 0 ? `<span class="old">R$ ${product.price.toFixed(2).replace('.', ',')}</span>` : ''}
          </div>
        </div>
      </a>
      <div class="product-actions">
        <button class="buy-btn" onclick="console.log('Clique no botão comprar:', ${product.id}); buyProduct(${product.id})">
          <span class="btn-icon">+</span>
          <span>Comprar</span>
        </button>
      </div>
    </div>
  `).join('');
  
  // Adicionar event listeners para debug
  setTimeout(() => {
    const productLinks = document.querySelectorAll('.product-link');
    const buyButtons = document.querySelectorAll('.buy-btn');
    
    console.log('Event listeners adicionados:', {
      productLinks: productLinks.length,
      buyButtons: buyButtons.length
    });
    
    productLinks.forEach((link, index) => {
      link.addEventListener('click', function(e) {
        console.log('Event listener - Clique no produto:', index, this.href);
      });
    });
    
    buyButtons.forEach((btn, index) => {
      btn.addEventListener('click', function(e) {
        console.log('Event listener - Clique no botão:', index);
        e.stopPropagation(); // Evitar conflito com o link do produto
      });
    });
  }, 100);
}

// Obter label da categoria
function getCategoryLabel(category) {
  const labels = {
    'CONTA': 'Conta',
    'KEY_COM_DLC': 'Key+DLC',
    'KEY_SEM_DLC': 'Key'
  };
  return labels[category] || 'Key';
}

// Filtrar produtos
function filterProducts() {
  const searchTerm = document.getElementById('searchInput').value.toLowerCase().trim();
  const minPrice = parseFloat(document.getElementById('minPrice').value) || 0;
  const maxPrice = parseFloat(document.getElementById('maxPrice').value) || Infinity;
  
  // Buscar categoria ativa de forma mais robusta
  let activeCategory = 'all';
  const activeBtn = document.querySelector('.category-btn.active');
  const activeSubBtn = document.querySelector('.subcategory-btn.active');
  
  if (activeSubBtn) {
    activeCategory = activeSubBtn.dataset.category;
  } else if (activeBtn) {
    activeCategory = activeBtn.dataset.category;
  }
  
  console.log('Filtrando produtos:', {
    searchTerm,
    activeCategory,
    totalProducts: allProducts.length,
    activeBtn: activeBtn?.textContent,
    activeSubBtn: activeSubBtn?.textContent
  });
  
  filteredProducts = allProducts.filter(product => {
    const productTitle = product.title.toLowerCase();
    
    // Busca por nome funciona independente da categoria
    let matchesSearch = true;
    if (searchTerm !== '') {
      const searchWords = searchTerm.split(' ');
      matchesSearch = searchWords.every(word => productTitle.includes(word));
    }
    
    const matchesPrice = product.final_price >= minPrice && product.final_price <= maxPrice;
    
    // Para filtros de categoria, usar busca por nome em vez da categoria do banco
    let matchesCategory = true;
    if (activeCategory !== 'all') {
      if (activeCategory === 'CONTA') {
        matchesCategory = productTitle.includes('conta');
      } else if (activeCategory === 'KEY_COM_DLC') {
        matchesCategory = productTitle.includes('key') && productTitle.includes('com');
      } else if (activeCategory === 'KEY_SEM_DLC') {
        matchesCategory = productTitle.includes('key') && productTitle.includes('sem');
      }
    }
    
    const matches = matchesSearch && matchesPrice && matchesCategory;
    
    // Debug apenas para produtos que não fazem match quando deveriam
    if (activeCategory === 'KEY_SEM_DLC' && productTitle.includes('key') && productTitle.includes('sem') && !matches) {
      console.log('Produto KEY SEM não passou no filtro:', product.title, {
        matchesSearch,
        matchesPrice,
        matchesCategory,
        searchTerm,
        activeCategory
      });
    }
    
    return matches;
  });
  
  console.log('Produtos filtrados:', filteredProducts.length);
  
  renderProducts();
  updateResultsCount();
}

// Filtrar por categoria
function filterByCategory(category) {
  console.log('=== FILTRO POR CATEGORIA ===');
  console.log('Categoria selecionada:', category);
  
  // Atualizar botões ativos
  document.querySelectorAll('.category-btn').forEach(btn => btn.classList.remove('active'));
  document.querySelectorAll('.subcategory-btn').forEach(btn => btn.classList.remove('active'));
  
  // Encontrar o botão correto para ativar
  if (category === 'all') {
    document.querySelector('[data-category="all"]').classList.add('active');
  } else if (category === 'CONTA') {
    document.querySelector('[data-category="CONTA"]').classList.add('active');
  } else if (category === 'KEY_COM_DLC') {
    // Ativar o botão dropdown principal
    document.querySelector('.dropdown-btn').classList.add('active');
    // Ativar o subcategoria
    document.querySelector('[data-category="KEY_COM_DLC"]').classList.add('active');
  } else if (category === 'KEY_SEM_DLC') {
    // Ativar o botão dropdown principal
    document.querySelector('.dropdown-btn').classList.add('active');
    // Ativar o subcategoria
    document.querySelector('[data-category="KEY_SEM_DLC"]').classList.add('active');
  }
  
  // Fechar dropdown se aberto
  document.getElementById('keysDropdown').classList.remove('show');
  
  // Aplicar filtro de categoria
  applyCategoryFilter(category);
  
  console.log('Chamando filterProducts()...');
  filterProducts();
}

// Aplicar filtro de categoria baseado no conteúdo do nome
function applyCategoryFilter(category) {
  const activeFilter = document.getElementById('activeFilter');
  const activeFilterText = document.getElementById('activeFilterText');
  
  if (category === 'all') {
    activeFilter.style.display = 'none';
  } else if (category === 'CONTA') {
    activeFilterText.textContent = 'Contas (CONTA)';
    activeFilter.style.display = 'block';
  } else if (category === 'KEY_COM_DLC') {
    activeFilterText.textContent = 'Keys com DLCs (KEY COM)';
    activeFilter.style.display = 'block';
  } else if (category === 'KEY_SEM_DLC') {
    activeFilterText.textContent = 'Keys sem DLCs (KEY SEM)';
    activeFilter.style.display = 'block';
  }
  
  console.log('Filtro aplicado:', category);
}

// Alternar dropdown
function toggleDropdown() {
  const dropdown = document.getElementById('keysDropdown');
  dropdown.classList.toggle('show');
}

// Atualizar filtro de preço
function updatePriceFilter(value) {
  document.getElementById('maxPrice').value = value;
  document.getElementById('currentPrice').textContent = `R$ ${value}`;
  filterProducts();
}

// Ordenar produtos
function sortProducts() {
  const sortBy = document.getElementById('sortSelect').value;
  
  filteredProducts.sort((a, b) => {
    switch(sortBy) {
      case 'newest':
        return new Date(b.created_at) - new Date(a.created_at);
      case 'price-low':
        return a.final_price - b.final_price;
      case 'price-high':
        return b.final_price - a.final_price;
      case 'name':
        return a.title.localeCompare(b.title);
      case 'discount':
        return b.promo_percent - a.promo_percent;
      default:
        return 0;
    }
  });
  
  renderProducts();
}

// Limpar todos os filtros
function clearAllFilters() {
  document.getElementById('searchInput').value = '';
  document.getElementById('minPrice').value = '';
  document.getElementById('maxPrice').value = '';
  document.getElementById('priceRange').value = 1000;
  document.getElementById('currentPrice').textContent = 'R$ 1000';
  document.getElementById('sortSelect').value = 'newest';
  
  // Esconder indicador de filtro ativo
  document.getElementById('activeFilter').style.display = 'none';
  
  // Fechar dropdown se aberto
  document.getElementById('keysDropdown').classList.remove('show');
  
  // Resetar botões de categoria
  document.querySelectorAll('.category-btn').forEach(btn => btn.classList.remove('active'));
  document.querySelectorAll('.subcategory-btn').forEach(btn => btn.classList.remove('active'));
  document.querySelector('.dropdown-btn').classList.remove('active');
  document.querySelector('[data-category="all"]').classList.add('active');
  
  filteredProducts = [...allProducts];
  renderProducts();
  updateResultsCount();
}

// Toggle do menu de filtros mobile
function toggleMobileFilters() {
  const sidebar = document.getElementById('filtersSidebar');
  const button = document.querySelector('.mobile-filter-btn');
  
  sidebar.classList.toggle('show');
  button.classList.toggle('active');
  
  // Prevenir scroll do body quando menu estiver aberto
  if (sidebar.classList.contains('show')) {
    document.body.style.overflow = 'hidden';
  } else {
    document.body.style.overflow = 'auto';
  }
}

// Fechar menu ao clicar fora (apenas mobile)
document.addEventListener('click', function(event) {
  const sidebar = document.getElementById('filtersSidebar');
  const button = document.querySelector('.mobile-filter-btn');
  
  if (window.innerWidth <= 768 && 
      sidebar.classList.contains('show') && 
      !sidebar.contains(event.target) && 
      !button.contains(event.target)) {
    sidebar.classList.remove('show');
    button.classList.remove('active');
    document.body.style.overflow = 'auto';
  }
});

// Fechar menu ao redimensionar para desktop
window.addEventListener('resize', function() {
  if (window.innerWidth > 768) {
    const sidebar = document.getElementById('filtersSidebar');
    const button = document.querySelector('.mobile-filter-btn');
    
    sidebar.classList.remove('show');
    button.classList.remove('active');
    document.body.style.overflow = 'auto';
  }
});

// Função para comprar produto
function buyProduct(productId) {
  // Verificar se usuário está logado
  <?php if (!current_user()): ?>
    if (confirm('Você precisa estar logado para comprar. Deseja fazer login?')) {
      window.location.href = '<?= base_url('auth/login.php') ?>';
    }
    return;
  <?php endif; ?>
  
  // Redirecionar para checkout
  window.location.href = '<?= base_url('pages/checkout.php?id=') ?>' + productId;
}

// Atualizar contador de resultados
function updateResultsCount() {
  const count = filteredProducts.length;
  const total = allProducts.length;
  document.getElementById('resultsCount').textContent = `${count} de ${total} produtos`;
}

// Fechar dropdown ao clicar fora
document.addEventListener('click', function(event) {
  const dropdown = document.getElementById('keysDropdown');
  const dropdownBtn = document.querySelector('.dropdown-btn');
  
  if (!dropdown.contains(event.target) && !dropdownBtn.contains(event.target)) {
    dropdown.classList.remove('show');
  }
});

// Carregar produtos quando a página carregar
document.addEventListener('DOMContentLoaded', loadProducts);
</script>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>


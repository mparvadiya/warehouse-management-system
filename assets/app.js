// Default Warehouse Data
const defaultProducts = [
  { sku: "WMS-101", title: "Industrial Pallet Racks", category: "Light Weight Goods", stock: 45 },
  { sku: "WMS-102", title: "Fresh Produce Packets", category: "Perishable Goods", stock: 120 },
  { sku: "WMS-103", title: "Heavy Duty Workbenches", category: "Heavy Goods", stock: 30 }
];

const defaultLocations = [
  { code: "Zone A - Aisle 1", type: "High Rack", capacity: 500 },
  { code: "Zone B - Aisle 4", type: "Bulk Storage", capacity: 1200 },
  { code: "Zone C - Cold Bay", type: "Cold Storage", capacity: 300 }
];

const defaultMovements = [
  { product: "Fresh Produce Packets", type: "Stock IN", qty: 50, location: "Zone C - Cold Bay", date: new Date().toLocaleDateString() },
  { product: "Industrial Pallet Racks", type: "Stock OUT", qty: 5, location: "Zone B - Aisle 4", date: new Date().toLocaleDateString() }
];

// Theme Switcher
function toggleTheme() {
  const current = document.body.getAttribute('data-theme');
  const target = current === 'light' ? 'dark' : 'light';
  document.body.setAttribute('data-theme', target);
  localStorage.setItem('theme', target);
}

(function initTheme() {
  const saved = localStorage.getItem('theme') || 'dark';
  document.body.setAttribute('data-theme', saved);
})();

// Data Storage Getters & Setters
function getProducts() {
  const saved = localStorage.getItem('wms_products');
  return saved ? JSON.parse(saved) : defaultProducts;
}

function getLocations() {
  const saved = localStorage.getItem('wms_locations');
  return saved ? JSON.parse(saved) : defaultLocations;
}

function getMovements() {
  const saved = localStorage.getItem('wms_movements');
  return saved ? JSON.parse(saved) : defaultMovements;
}

// Dashboard Functions
function initDashboard() {
  const prods = getProducts();
  const locs = getLocations();
  const moves = getMovements();

  const prodEl = document.getElementById('stat-products');
  const locEl = document.getElementById('stat-locations');
  const moveEl = document.getElementById('stat-movements');

  if (prodEl) prodEl.textContent = prods.length;
  if (locEl) locEl.textContent = locs.length;
  if (moveEl) moveEl.textContent = moves.length;

  const list = document.getElementById('recent-movements-list');
  if (list) {
    if (moves.length === 0) {
      list.innerHTML = '<li class="msg-item">No movement logs recorded yet.</li>';
    } else {
      list.innerHTML = moves.slice(0, 5).map(m => `
        <li class="msg-item">
          <strong>${m.type}</strong>: ${m.qty}x ${m.product} @ ${m.location} <br><small style="color:var(--muted);">${m.date}</small>
        </li>
      `).join('');
    }
  }
}

// Products / Inventory Functions
function initProductsPage() {
  renderProducts(getProducts());
}

function renderProducts(items) {
  const grid = document.getElementById('products-grid');
  if (!grid) return;
  grid.innerHTML = items.map(item => `
    <div class="card">
      <h3>${item.title}</h3>
      <p>SKU: <strong>${item.sku}</strong></p>
      <p>Stock Qty: <strong>${item.stock}</strong> units</p>
      <span class="card-tag">${item.category}</span>
    </div>
  `).join('');
}

function filterProducts(category) {
  document.querySelectorAll('.filter-btn').forEach(btn => {
    btn.classList.toggle('active', btn.textContent === category || (category === 'all' && btn.textContent === 'All'));
  });
  const all = getProducts();
  const filtered = category === 'all' ? all : all.filter(p => p.category === category);
  renderProducts(filtered);
}

function addProduct(e) {
  e.preventDefault();
  const title = document.getElementById('prod-name').value;
  const category = document.getElementById('prod-category').value;
  const stock = parseInt(document.getElementById('prod-stock').value);
  const sku = document.getElementById('prod-sku').value;

  const current = getProducts();
  current.unshift({ sku, title, category, stock });
  localStorage.setItem('wms_products', JSON.stringify(current));

  renderProducts(current);
  e.target.reset();
}

// Storage Locations Functions
function initLocationsPage() {
  renderLocations(getLocations());
}

function renderLocations(items) {
  const grid = document.getElementById('locations-grid');
  if (!grid) return;
  grid.innerHTML = items.map(item => `
    <div class="card">
      <h3>${item.code}</h3>
      <p>Type: <strong>${item.type}</strong></p>
      <p>Capacity: <strong>${item.capacity} units</strong></p>
      <span class="card-tag">Active Zone</span>
    </div>
  `).join('');
}

function addLocation(e) {
  e.preventDefault();
  const code = document.getElementById('loc-code').value;
  const type = document.getElementById('loc-type').value;
  const capacity = parseInt(document.getElementById('loc-capacity').value);

  const current = getLocations();
  current.unshift({ code, type, capacity });
  localStorage.setItem('wms_locations', JSON.stringify(current));

  renderLocations(current);
  e.target.reset();
}

// Movement Logging Functions
function initMovementsPage() {
  populateMovementSelects();
  renderMovements();
}

function populateMovementSelects() {
  const prodSelect = document.getElementById('move-product');
  const locSelect = document.getElementById('move-location');
  if (!prodSelect || !locSelect) return;

  const prods = getProducts();
  const locs = getLocations();

  prodSelect.innerHTML = prods.map(p => `<option value="${p.title}">${p.title} (Stock: ${p.stock})</option>`).join('');
  locSelect.innerHTML = locs.map(l => `<option value="${l.code}">${l.code}</option>`).join('');
}

function recordMovement(e) {
  e.preventDefault();
  const product = document.getElementById('move-product').value;
  const type = document.getElementById('move-type').value;
  const qty = parseInt(document.getElementById('move-qty').value);
  const location = document.getElementById('move-location').value;
  const date = new Date().toLocaleDateString();

  const currentMovements = getMovements();
  currentMovements.unshift({ product, type, qty, location, date });
  localStorage.setItem('wms_movements', JSON.stringify(currentMovements));

  // Update product stock level locally
  const products = getProducts();
  const prodObj = products.find(p => p.title === product);
  if (prodObj) {
    if (type === 'Stock IN') prodObj.stock += qty;
    else if (type === 'Stock OUT') prodObj.stock = Math.max(0, prodObj.stock - qty);
    localStorage.setItem('wms_products', JSON.stringify(products));
  }

  populateMovementSelects();
  renderMovements();
  e.target.reset();
}

function renderMovements() {
  const list = document.getElementById('movements-list');
  if (!list) return;
  const moves = getMovements();
  if (moves.length === 0) {
    list.innerHTML = '<li class="msg-item">No stock movements recorded yet.</li>';
    return;
  }
  list.innerHTML = moves.map(m => `
    <li class="msg-item">
      <strong>${m.type}</strong>: ${m.qty}x ${m.product}<br>
      Location: <em>${m.location}</em> | <small>${m.date}</small>
    </li>
  `).join('');
}
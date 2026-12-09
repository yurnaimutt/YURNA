<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>KaryaTani &amp; Craft — 3 Produk Utama</title>
  <style>
    :root {
      --primary: #0f766e;
      --primary-hover: #115e59;
      --accent: #d97706;
      --bg: #f8fafc;
      --card: #ffffff;
      --text: #0f172a;
      --muted: #64748b;
      --border: #e2e8f0;
      --danger: #dc2626;
      --success: #16a34a;
    }

    * {
      box-sizing: border-box;
      margin: 0;
      padding: 0;
    }

    body {
      font-family: system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
      background-color: var(--bg);
      color: var(--text);
      line-height: 1.5;
    }

    header {
      background: var(--card);
      border-bottom: 1px solid var(--border);
      position: sticky;
      top: 0;
      z-index: 20;
    }

    .nav-container {
      max-width: 1100px;
      margin: 0 auto;
      padding: 0.95rem 1.25rem;
      display: flex;
      align-items: center;
      justify-content: space-between;
      gap: 1rem;
    }

    .brand {
      font-size: 1.25rem;
      font-weight: 800;
      color: var(--primary);
      text-decoration: none;
    }

    .cart-btn {
      background: var(--primary);
      color: #fff;
      border: none;
      padding: 0.6rem 1rem;
      border-radius: 8px;
      font-weight: 600;
      cursor: pointer;
      display: flex;
      align-items: center;
      gap: 0.5rem;
    }

    .cart-btn:hover {
      background: var(--primary-hover);
    }

    .cart-badge {
      background: #fff;
      color: var(--primary);
      font-size: 0.8rem;
      padding: 0.1rem 0.5rem;
      border-radius: 999px;
      font-weight: 700;
    }

    .container {
      max-width: 1100px;
      margin: 0 auto;
      padding: 2rem 1.25rem 3rem;
    }

    .page-title {
      font-size: 1.5rem;
      font-weight: 800;
      margin-bottom: 0.35rem;
    }

    .page-sub {
      color: var(--muted);
      margin-bottom: 1.5rem;
      font-size: 0.95rem;
    }

    /* 3 Kolom Produk */
    .grid {
      display: grid;
      grid-template-columns: repeat(3, minmax(0, 1fr));
      gap: 1.25rem;
    }

    @media (max-width: 820px) {
      .grid {
        grid-template-columns: 1fr;
      }
    }

    .card {
      background: var(--card);
      border: 1px solid var(--border);
      border-radius: 12px;
      overflow: hidden;
      display: flex;
      flex-direction: column;
      justify-content: space-between;
    }

    .card-thumb {
      height: 180px;
      background: #f1f5f9;
      display: flex;
      align-items: center;
      justify-content: center;
      border-bottom: 1px solid var(--border);
    }

    .card-thumb svg {
      width: 84px;
      height: 84px;
    }

    .card-body {
      padding: 1rem;
      flex: 1;
    }

    .card-cat {
      font-size: 0.75rem;
      text-transform: uppercase;
      color: var(--accent);
      font-weight: 700;
      letter-spacing: 0.04em;
    }

    .card-title {
      font-size: 1.05rem;
      font-weight: 700;
      margin: 0.25rem 0 0.35rem;
    }

    .card-desc {
      font-size: 0.88rem;
      color: var(--muted);
    }

    .card-footer {
      padding: 0 1rem 1rem;
      display: flex;
      align-items: center;
      justify-content: space-between;
      gap: 0.5rem;
    }

    .price {
      font-weight: 800;
      font-size: 1rem;
    }

    .add-btn {
      background: var(--primary);
      color: #fff;
      border: none;
      padding: 0.5rem 0.85rem;
      border-radius: 8px;
      cursor: pointer;
      font-size: 0.88rem;
      font-weight: 600;
    }

    .add-btn:hover {
      background: var(--primary-hover);
    }

    /* Cart Drawer */
    .overlay {
      position: fixed;
      inset: 0;
      background: rgba(15, 23, 42, 0.5);
      display: none;
      justify-content: flex-end;
      z-index: 50;
    }

    .overlay.open {
      display: flex;
    }

    .drawer {
      background: var(--card);
      width: 100%;
      max-width: 400px;
      height: 100%;
      padding: 1.25rem;
      display: flex;
      flex-direction: column;
      justify-content: space-between;
      overflow-y: auto;
    }

    .drawer-header {
      display: flex;
      justify-content: space-between;
      align-items: center;
      border-bottom: 1px solid var(--border);
      padding-bottom: 0.75rem;
    }

    .close-btn {
      background: none;
      border: none;
      font-size: 1.5rem;
      cursor: pointer;
    }

    .cart-items {
      flex: 1;
      margin: 1rem 0;
      display: flex;
      flex-direction: column;
      gap: 0.75rem;
    }

    .cart-item {
      border: 1px solid var(--border);
      border-radius: 8px;
      padding: 0.75rem;
      display: flex;
      justify-content: space-between;
      align-items: center;
      gap: 0.5rem;
    }

    .qty-controls {
      display: flex;
      align-items: center;
      gap: 0.4rem;
    }

    .qty-btn {
      width: 26px;
      height: 26px;
      border: 1px solid var(--border);
      background: var(--bg);
      border-radius: 6px;
      cursor: pointer;
      font-weight: 700;
    }

    .remove-btn {
      background: none;
      border: none;
      color: var(--danger);
      cursor: pointer;
      font-size: 0.85rem;
      margin-left: 0.25rem;
    }

    .checkout-form {
      border-top: 1px solid var(--border);
      padding-top: 1rem;
      display: flex;
      flex-direction: column;
      gap: 0.65rem;
    }

    .checkout-form input {
      width: 100%;
      padding: 0.55rem 0.75rem;
      border: 1px solid var(--border);
      border-radius: 8px;
      font-size: 0.92rem;
    }

    .total-row {
      display: flex;
      justify-content: space-between;
      font-weight: 800;
      font-size: 1.05rem;
      margin: 0.2rem 0;
    }

    .checkout-btn {
      background: var(--success);
      color: #fff;
      border: none;
      padding: 0.7rem;
      border-radius: 8px;
      font-weight: 700;
      cursor: pointer;
      font-size: 0.95rem;
    }

    .checkout-btn:disabled {
      background: #94a3b8;
      cursor: not-allowed;
    }

    .status-msg {
      margin-top: 0.35rem;
      font-size: 0.88rem;
      color: var(--success);
      font-weight: 600;
    }
  </style>
</head>
<body>
  <header>
    <div class="nav-container">
      <a href="#" class="brand">KaryaTani &amp; Craft</a>
      <button class="cart-btn" id="openCartBtn" aria-label="Buka Keranjang">
        Keranjang <span class="cart-badge" id="cartCount">0</span>
      </button>
    </div>
  </header>

  <main class="container">
    <h1 class="page-title">Katalog Produk</h1>
    <p class="page-sub">Mesin pencacah rumput, kaos sablon, dan hiasan dinding dari besi.</p>

    <div class="grid" id="productGrid"></div>
  </main>

  <!-- Cart Drawer -->
  <div class="overlay" id="cartOverlay">
    <aside class="drawer" aria-label="Keranjang Belanja">
      <div>
        <div class="drawer-header">
          <h2>Keranjang Belanja</h2>
          <button class="close-btn" id="closeCartBtn" aria-label="Tutup Keranjang">&times;</button>
        </div>
        <div class="cart-items" id="cartItems"></div>
      </div>

      <form class="checkout-form" id="checkoutForm">
        <div class="total-row">
          <span>Total</span>
          <span id="cartTotal">Rp0</span>
        </div>
        <input type="text" id="customerName" placeholder="Nama lengkap penerima" required />
        <input type="text" id="customerAddress" placeholder="Alamat pengiriman" required />
        <button type="submit" class="checkout-btn" id="checkoutBtn" disabled>Buat Pesanan</button>
        <div class="status-msg" id="statusMsg"></div>
      </form>
    </aside>
  </div>

  <script>
    const SVG_ICONS = {
      mesin: `
        <svg viewBox="0 0 80 80" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
          <rect x="14" y="34" width="42" height="24" rx="5" fill="#0f766e"/>
          <rect x="22" y="22" width="22" height="12" rx="3" fill="#14b8a6"/>
          <path d="M56 40H68V52H56" stroke="#334155" stroke-width="4" stroke-linejoin="round"/>
          <circle cx="24" cy="62" r="7" fill="#1e293b"/>
          <circle cx="48" cy="62" r="7" fill="#1e293b"/>
        </svg>
      `,
      kaos: `
        <svg viewBox="0 0 80 80" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
          <path d="M24 18L33 14C35 17 45 17 47 14L56 18L68 29L60 39L52 33V64H28V33L20 39L12 29L24 18Z" fill="#0f172a"/>
          <circle cx="40" cy="40" r="8" stroke="#f59e0b" stroke-width="3"/>
        </svg>
      `,
      besi: `
        <svg viewBox="0 0 80 80" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
          <rect x="16" y="14" width="48" height="52" rx="4" stroke="#1e293b" stroke-width="4" fill="#e2e8f0"/>
          <path d="M40 56V26M40 38L28 28M40 44L52 34" stroke="#b45309" stroke-width="4" stroke-linecap="round"/>
        </svg>
      `
    };

    // Hanya 3 produk (3 gambar)
    const PRODUCTS = [
      {
        id: 1,
        name: "Mesin Pencacah Rumput Chopper",
        category: "Mesin Pencacah Rumput",
        price: 2650000,
        svg: SVG_ICONS.mesin,
        desc: "Mencacah rumput odot, tebon, dan pakan ternak lebih cepat dan rapi."
      },
      {
        id: 2,
        name: "Kaos Sablon Katun Combed",
        category: "Kaos Sablon",
        price: 85000,
        svg: SVG_ICONS.kaos,
        desc: "Bahan katun nyaman dipakai sehari-hari dengan sablon awet."
      },
      {
        id: 3,
        name: "Hiasan Dinding dari Besi",
        category: "Hiasan Dinding Besi",
        price: 165000,
        svg: SVG_ICONS.besi,
        desc: "Potongan besi artistik finishing cat tahan karat untuk dekorasi dinding."
      }
    ];

    let cart = [];

    const productGrid = document.getElementById("productGrid");
    const cartOverlay = document.getElementById("cartOverlay");
    const openCartBtn = document.getElementById("openCartBtn");
    const closeCartBtn = document.getElementById("closeCartBtn");
    const cartItemsEl = document.getElementById("cartItems");
    const cartCountEl = document.getElementById("cartCount");
    const cartTotalEl = document.getElementById("cartTotal");
    const checkoutForm = document.getElementById("checkoutForm");
    const checkoutBtn = document.getElementById("checkoutBtn");
    const statusMsg = document.getElementById("statusMsg");

    const formatRupiah = (amount) =>
      new Intl.NumberFormat("id-ID", {
        style: "currency",
        currency: "IDR",
        maximumFractionDigits: 0
      }).format(amount);

    function renderProducts() {
      productGrid.innerHTML = PRODUCTS.map(
        (product) => `
        <article class="card">
          <div>
            <div class="card-thumb">${product.svg}</div>
            <div class="card-body">
              <div class="card-cat">${product.category}</div>
              <h2 class="card-title">${product.name}</h2>
              <p class="card-desc">${product.desc}</p>
            </div>
          </div>
          <div class="card-footer">
            <span class="price">${formatRupiah(product.price)}</span>
            <button type="button" class="add-btn" onclick="addToCart(${product.id})">+ Keranjang</button>
          </div>
        </article>
      `
      ).join("");
    }

    function addToCart(productId) {
      const product = PRODUCTS.find((p) => p.id === productId);
      if (!product) return;
      statusMsg.textContent = "";
      const existing = cart.find((item) => item.product.id === productId);
      if (existing) {
        existing.qty += 1;
      } else {
        cart.push({ product, qty: 1 });
      }
      renderCart();
    }

    function updateQty(productId, delta) {
      const idx = cart.findIndex((item) => item.product.id === productId);
      if (idx === -1) return;
      cart[idx].qty += delta;
      if (cart[idx].qty <= 0) {
        cart.splice(idx, 1);
      }
      renderCart();
    }

    function removeItem(productId) {
      cart = cart.filter((item) => item.product.id !== productId);
      renderCart();
    }

    function renderCart() {
      const totalQty = cart.reduce((sum, item) => sum + item.qty, 0);
      const totalPrice = cart.reduce((sum, item) => sum + item.product.price * item.qty, 0);

      cartCountEl.textContent = totalQty;
      cartTotalEl.textContent = formatRupiah(totalPrice);
      checkoutBtn.disabled = cart.length === 0;

      if (cart.length === 0) {
        cartItemsEl.innerHTML = `<p style="color: var(--muted);">Keranjang masih kosong.</p>`;
        return;
      }

      cartItemsEl.innerHTML = cart
        .map(
          (item) => `
        <div class="cart-item">
          <div>
            <div style="font-weight: 700;">${item.product.name}</div>
            <div style="font-size: 0.85rem; color: var(--muted);">
              ${formatRupiah(item.product.price)} &times; ${item.qty}
            </div>
          </div>
          <div class="qty-controls">
            <button type="button" class="qty-btn" onclick="updateQty(${item.product.id}, -1)">-</button>
            <span>${item.qty}</span>
            <button type="button" class="qty-btn" onclick="updateQty(${item.product.id}, 1)">+</button>
            <button type="button" class="remove-btn" onclick="removeItem(${item.product.id})">Hapus</button>
          </div>
        </div>
      `
        )
        .join("");
    }

    openCartBtn.addEventListener("click", () => cartOverlay.classList.add("open"));
    closeCartBtn.addEventListener("click", () => cartOverlay.classList.remove("open"));
    cartOverlay.addEventListener("click", (e) => {
      if (e.target === cartOverlay) cartOverlay.classList.remove("open");
    });

    checkoutForm.addEventListener("submit", (e) => {
      e.preventDefault();
      const name = document.getElementById("customerName").value.trim();
      const address = document.getElementById("customerAddress").value.trim();
      if (!name || !address || cart.length === 0) return;

      const total = formatRupiah(cart.reduce((sum, item) => sum + item.product.price * item.qty, 0));
      statusMsg.textContent = `Pesanan atas nama ${name} (${total}) tercatat untuk dikirim ke ${address}.`;
      cart = [];
      checkoutForm.reset();
      renderCart();
    });

    renderProducts();
    renderCart();
  </script>
</body>
</html>
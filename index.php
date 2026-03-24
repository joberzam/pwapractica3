<?php
// ============================================================
//  CLASE PRÁCTICA 3 — Carrito de Compras
//  Tecnologías: PHP · HTML · CSS · JavaScript
// ============================================================

// --- Arreglo PHP con los productos ---
$productos = [
    [
        "id"          => 1,
        "nombre"      => "Auriculares Bluetooth",
        "descripcion" => "Sonido premium con cancelación de ruido activa y 30 h de batería.",
        "precio"      => 89.99,
        "imagen"      => "https://images.unsplash.com/photo-1505740420928-5e560c06d30e?w=400&q=80"
    ],
    [
        "id"          => 2,
        "nombre"      => "Teclado Mecánico",
        "descripcion" => "Switches táctiles, retroiluminación RGB y diseño compacto TKL.",
        "precio"      => 65.00,
        "imagen"      => "https://images.unsplash.com/photo-1587829741301-dc798b83add3?w=400&q=80"
    ],
    [
        "id"          => 3,
        "nombre"      => "Mouse Inalámbrico",
        "descripcion" => "Sensor de 4 000 DPI, receptor USB-C y batería recargable.",
        "precio"      => 45.50,
        "imagen"      => "https://images.unsplash.com/photo-1527864550417-7fd91fc51a46?w=400&q=80"
    ],
    [
        "id"          => 4,
        "nombre"      => "Webcam Full HD",
        "descripcion" => "Resolución 1080p a 60 fps, micrófono integrado con reducción de ruido.",
        "precio"      => 55.00,
        "imagen"      => "https://images.unsplash.com/photo-1588872657578-7efd1f1555ed?w=400&q=80"
    ],
    [
        "id"          => 5,
        "nombre"      => "Hub USB-C 7 en 1",
        "descripcion" => "HDMI 4K, 3× USB-A, SD/microSD y carga rápida de 100 W.",
        "precio"      => 38.99,
        "imagen"      => "https://images.unsplash.com/photo-1625895197185-efcec01cffe0?w=400&q=80"
    ],
    [
        "id"          => 6,
        "nombre"      => "Lámpara LED de Escritorio",
        "descripcion" => "Temperatura de color ajustable, control táctil y puerto USB de carga.",
        "precio"      => 29.99,
        "imagen"      => "https://images.unsplash.com/photo-1507473885765-e6ed057f782c?w=400&q=80"
    ],
];
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>TechShop · Carrito de Compras</title>

  <!-- Google Fonts -->
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link
    href="https://fonts.googleapis.com/css2?family=Syne:wght@700;800&family=DM+Sans:wght@400;500;600&display=swap"
    rel="stylesheet"
  />

  <style>
    /* ── RESET & VARIABLES ───────────────────────────────────── */
    *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

    :root {
      --bg:        #0d0f14;
      --surface:   #161a23;
      --card:      #1c2130;
      --border:    #2a3046;
      --accent:    #f0c040;
      --accent2:   #ff6b35;
      --text:      #e8eaf0;
      --muted:     #7a8099;
      --radius:    14px;
      --shadow:    0 8px 32px rgba(0,0,0,.45);
    }

    html { scroll-behavior: smooth; }

    body {
      font-family: 'DM Sans', sans-serif;
      background: var(--bg);
      color: var(--text);
      min-height: 100vh;
    }

    /* ── HEADER ─────────────────────────────────────────────── */
    header {
      position: sticky; top: 0; z-index: 100;
      background: rgba(13,15,20,.85);
      backdrop-filter: blur(18px);
      border-bottom: 1px solid var(--border);
      padding: 0 2rem;
      display: flex; align-items: center; justify-content: space-between;
      height: 68px;
    }

    .logo {
      font-family: 'Syne', sans-serif;
      font-size: 1.5rem;
      letter-spacing: -.5px;
      color: var(--accent);
    }
    .logo span { color: var(--text); }

    /* carrito botón */
    #cart-btn {
      position: relative;
      background: var(--card);
      border: 1px solid var(--border);
      border-radius: 50px;
      padding: .55rem 1.2rem;
      cursor: pointer;
      color: var(--text);
      font-family: 'DM Sans', sans-serif;
      font-size: .9rem;
      font-weight: 600;
      display: flex; align-items: center; gap: .5rem;
      transition: background .2s, border-color .2s;
    }
    #cart-btn:hover { background: var(--border); border-color: var(--accent); }

    #cart-count {
      background: var(--accent);
      color: #000;
      border-radius: 50%;
      width: 22px; height: 22px;
      font-size: .75rem;
      font-weight: 800;
      display: flex; align-items: center; justify-content: center;
      transition: transform .25s;
    }
    #cart-count.bounce { animation: bounce .3s ease; }
    @keyframes bounce {
      0%,100% { transform: scale(1); }
      50%      { transform: scale(1.45); }
    }

    /* ── HERO ────────────────────────────────────────────────── */
    .hero {
      padding: 4rem 2rem 2.5rem;
      max-width: 1200px; margin: 0 auto;
    }
    .hero h1 {
      font-family: 'Syne', sans-serif;
      font-size: clamp(2.2rem, 5vw, 3.6rem);
      line-height: 1.08;
      letter-spacing: -1.5px;
    }
    .hero h1 em {
      font-style: normal;
      color: var(--accent);
    }
    .hero p {
      color: var(--muted);
      margin-top: .75rem;
      font-size: 1.05rem;
    }

    /* ── PRODUCT GRID ────────────────────────────────────────── */
    .grid {
      max-width: 1200px; margin: 0 auto;
      padding: 1rem 2rem 5rem;
      display: grid;
      grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
      gap: 1.5rem;
    }

    .card {
      background: var(--card);
      border: 1px solid var(--border);
      border-radius: var(--radius);
      overflow: hidden;
      display: flex; flex-direction: column;
      transition: transform .25s, box-shadow .25s, border-color .25s;
    }
    .card:hover {
      transform: translateY(-6px);
      box-shadow: var(--shadow);
      border-color: var(--accent);
    }

    .card-img {
      width: 100%; height: 200px;
      object-fit: cover;
      display: block;
      filter: brightness(.9);
      transition: filter .3s;
    }
    .card:hover .card-img { filter: brightness(1.05); }

    .card-body {
      padding: 1.2rem 1.4rem 1.4rem;
      display: flex; flex-direction: column; flex: 1;
      gap: .5rem;
    }

    .card-name {
      font-family: 'Syne', sans-serif;
      font-size: 1.05rem;
      color: var(--text);
    }

    .card-desc {
      font-size: .875rem;
      color: var(--muted);
      line-height: 1.5;
      flex: 1;
    }

    .card-footer {
      display: flex; align-items: center; justify-content: space-between;
      margin-top: .8rem;
    }

    .card-price {
      font-family: 'Syne', sans-serif;
      font-size: 1.3rem;
      color: var(--accent);
    }

    .btn-add {
      background: var(--accent);
      color: #000;
      border: none;
      border-radius: 8px;
      padding: .55rem 1.1rem;
      font-family: 'DM Sans', sans-serif;
      font-weight: 700;
      font-size: .85rem;
      cursor: pointer;
      transition: background .2s, transform .15s;
    }
    .btn-add:hover  { background: #f7d060; }
    .btn-add:active { transform: scale(.95); }

    /* ── CARRITO SIDEBAR ─────────────────────────────────────── */
    .overlay {
      display: none;
      position: fixed; inset: 0; z-index: 200;
      background: rgba(0,0,0,.6);
      backdrop-filter: blur(4px);
    }
    .overlay.open { display: block; }

    #cart-sidebar {
      position: fixed; top: 0; right: -420px; z-index: 201;
      width: min(420px, 100vw);
      height: 100vh;
      background: var(--surface);
      border-left: 1px solid var(--border);
      display: flex; flex-direction: column;
      transition: right .35s cubic-bezier(.4,0,.2,1);
      box-shadow: -12px 0 40px rgba(0,0,0,.5);
    }
    #cart-sidebar.open { right: 0; }

    .sidebar-header {
      padding: 1.4rem 1.6rem;
      border-bottom: 1px solid var(--border);
      display: flex; align-items: center; justify-content: space-between;
    }
    .sidebar-header h2 {
      font-family: 'Syne', sans-serif;
      font-size: 1.2rem;
    }
    #close-cart {
      background: none; border: none;
      color: var(--muted); font-size: 1.5rem;
      cursor: pointer; line-height: 1;
      transition: color .2s;
    }
    #close-cart:hover { color: var(--text); }

    #cart-items {
      flex: 1; overflow-y: auto;
      padding: 1rem 1.6rem;
      display: flex; flex-direction: column; gap: .8rem;
    }

    /* item en el carrito */
    .ci {
      background: var(--card);
      border: 1px solid var(--border);
      border-radius: 10px;
      padding: .8rem 1rem;
      display: flex; align-items: center; gap: .9rem;
      animation: slideIn .25s ease;
    }
    @keyframes slideIn {
      from { opacity:0; transform: translateX(20px); }
      to   { opacity:1; transform: translateX(0); }
    }

    .ci img {
      width: 54px; height: 54px;
      border-radius: 8px;
      object-fit: cover;
      flex-shrink: 0;
    }

    .ci-info { flex: 1; }
    .ci-name { font-weight: 600; font-size: .9rem; }
    .ci-price { color: var(--accent); font-size: .85rem; margin-top: .15rem; }

    .ci-qty {
      display: flex; align-items: center; gap: .4rem;
    }
    .qty-btn {
      width: 26px; height: 26px;
      background: var(--border);
      border: none; border-radius: 6px;
      color: var(--text); font-size: 1rem; font-weight: 700;
      cursor: pointer; display: flex; align-items: center; justify-content: center;
      transition: background .2s;
    }
    .qty-btn:hover { background: var(--accent); color: #000; }
    .qty-val { min-width: 20px; text-align: center; font-weight: 700; }

    .ci-remove {
      background: none; border: none;
      color: var(--muted); font-size: 1.1rem; cursor: pointer;
      transition: color .2s;
    }
    .ci-remove:hover { color: var(--accent2); }

    /* empty state */
    .empty-cart {
      text-align: center;
      color: var(--muted);
      padding: 3rem 1rem;
    }
    .empty-cart span { font-size: 3rem; display: block; margin-bottom: .8rem; }

    /* total & checkout */
    .sidebar-footer {
      padding: 1.2rem 1.6rem 1.8rem;
      border-top: 1px solid var(--border);
    }
    .total-row {
      display: flex; justify-content: space-between;
      font-family: 'Syne', sans-serif;
      font-size: 1.1rem;
      margin-bottom: 1rem;
    }
    .total-row .amount { color: var(--accent); font-size: 1.3rem; }

    .btn-checkout {
      width: 100%;
      background: var(--accent);
      color: #000;
      border: none; border-radius: 10px;
      padding: .9rem;
      font-family: 'Syne', sans-serif;
      font-weight: 800;
      font-size: 1rem;
      cursor: pointer;
      transition: background .2s, transform .15s;
    }
    .btn-checkout:hover  { background: #f7d060; }
    .btn-checkout:active { transform: scale(.98); }

    /* ── TOAST ───────────────────────────────────────────────── */
    #toast {
      position: fixed; bottom: 2rem; left: 50%; z-index: 300;
      transform: translateX(-50%) translateY(30px);
      background: var(--card);
      border: 1px solid var(--accent);
      color: var(--text);
      padding: .7rem 1.4rem;
      border-radius: 50px;
      font-size: .9rem; font-weight: 600;
      opacity: 0;
      pointer-events: none;
      transition: opacity .3s, transform .3s;
    }
    #toast.show {
      opacity: 1;
      transform: translateX(-50%) translateY(0);
    }

    /* ── SCROLLBAR ───────────────────────────────────────────── */
    ::-webkit-scrollbar { width: 5px; }
    ::-webkit-scrollbar-track { background: transparent; }
    ::-webkit-scrollbar-thumb { background: var(--border); border-radius: 99px; }
  </style>
</head>
<body>

<!-- HEADER -->
<header>
  <div class="logo">Tech<span>Shop</span></div>
  <button id="cart-btn" onclick="toggleCart()">
    🛒 Carrito
    <span id="cart-count">0</span>
  </button>
</header>

<!-- HERO -->
<section class="hero">
  <h1>Los mejores productos<br><em>tech</em> al mejor precio.</h1>
  <p>Elige, agrega al carrito y lleva la tecnología a tu mesa.</p>
</section>

<!-- PRODUCT GRID (generado con PHP) -->
<main class="grid">
  <?php foreach ($productos as $p): ?>
  <article class="card">
    <img
      class="card-img"
      src="<?= htmlspecialchars($p['imagen']) ?>"
      alt="<?= htmlspecialchars($p['nombre']) ?>"
      loading="lazy"
    />
    <div class="card-body">
      <h2 class="card-name"><?= htmlspecialchars($p['nombre']) ?></h2>
      <p  class="card-desc"><?= htmlspecialchars($p['descripcion']) ?></p>
      <div class="card-footer">
        <span class="card-price">$<?= number_format($p['precio'], 2) ?></span>
        <button
          class="btn-add"
          onclick='addToCart(<?= json_encode([
            "id"     => $p["id"],
            "nombre" => $p["nombre"],
            "precio" => $p["precio"],
            "imagen" => $p["imagen"]
          ]) ?>)'
        >+ Agregar</button>
      </div>
    </div>
  </article>
  <?php endforeach; ?>
</main>

<!-- OVERLAY -->
<div class="overlay" id="overlay" onclick="toggleCart()"></div>

<!-- CART SIDEBAR -->
<aside id="cart-sidebar">
  <div class="sidebar-header">
    <h2>Tu carrito</h2>
    <button id="close-cart" onclick="toggleCart()">✕</button>
  </div>

  <div id="cart-items">
    <!-- items inyectados por JS -->
  </div>

  <div class="sidebar-footer">
    <div class="total-row">
      <span>Total</span>
      <span class="amount" id="total-price">$0.00</span>
    </div>
    <button class="btn-checkout" onclick="checkout()">
      Ir al pago →
    </button>
  </div>
</aside>

<!-- TOAST -->
<div id="toast"></div>

<script>
// ── Estado del carrito ──────────────────────────────────────
let cart = [];   // [{ id, nombre, precio, imagen, qty }]

// ── Abrir / cerrar sidebar ──────────────────────────────────
function toggleCart() {
  const sidebar = document.getElementById('cart-sidebar');
  const overlay = document.getElementById('overlay');
  sidebar.classList.toggle('open');
  overlay.classList.toggle('open');
}

// ── Agregar producto ────────────────────────────────────────
function addToCart(producto) {
  const existente = cart.find(i => i.id === producto.id);
  if (existente) {
    existente.qty++;
  } else {
    cart.push({ ...producto, qty: 1 });
  }
  renderCart();
  updateCounter();
  showToast('✓ ' + producto.nombre + ' agregado');
}

// ── Cambiar cantidad ────────────────────────────────────────
function changeQty(id, delta) {
  const item = cart.find(i => i.id === id);
  if (!item) return;
  item.qty += delta;
  if (item.qty <= 0) {
    cart = cart.filter(i => i.id !== id);
  }
  renderCart();
  updateCounter();
}

// ── Eliminar producto ───────────────────────────────────────
function removeItem(id) {
  cart = cart.filter(i => i.id !== id);
  renderCart();
  updateCounter();
}

// ── Renderizar items del carrito ────────────────────────────
function renderCart() {
  const container = document.getElementById('cart-items');

  if (cart.length === 0) {
    container.innerHTML = `
      <div class="empty-cart">
        <span>🛒</span>
        <p>Tu carrito está vacío.<br>¡Agrega algunos productos!</p>
      </div>`;
    document.getElementById('total-price').textContent = '$0.00';
    return;
  }

  container.innerHTML = cart.map(item => `
    <div class="ci">
      <img src="${item.imagen}" alt="${item.nombre}" />
      <div class="ci-info">
        <div class="ci-name">${item.nombre}</div>
        <div class="ci-price">$${(item.precio * item.qty).toFixed(2)}</div>
      </div>
      <div class="ci-qty">
        <button class="qty-btn" onclick="changeQty(${item.id}, -1)">−</button>
        <span class="qty-val">${item.qty}</span>
        <button class="qty-btn" onclick="changeQty(${item.id}, +1)">+</button>
      </div>
      <button class="ci-remove" onclick="removeItem(${item.id})">🗑</button>
    </div>
  `).join('');

  // Total
  const total = cart.reduce((s, i) => s + i.precio * i.qty, 0);
  document.getElementById('total-price').textContent = '$' + total.toFixed(2);
}

// ── Actualizar contador del header ──────────────────────────
function updateCounter() {
  const count = cart.reduce((s, i) => s + i.qty, 0);
  const el = document.getElementById('cart-count');
  el.textContent = count;
  el.classList.remove('bounce');
  void el.offsetWidth;            // reflow para reiniciar animación
  el.classList.add('bounce');
}

// ── Toast notification ──────────────────────────────────────
function showToast(msg) {
  const t = document.getElementById('toast');
  t.textContent = msg;
  t.classList.add('show');
  clearTimeout(t._timer);
  t._timer = setTimeout(() => t.classList.remove('show'), 2200);
}

// ── Checkout (demo) ─────────────────────────────────────────
function checkout() {
  if (cart.length === 0) {
    showToast('⚠ Agrega productos primero');
    return;
  }
  const total = cart.reduce((s, i) => s + i.precio * i.qty, 0);
  alert(`✅ Pedido confirmado\nProductos: ${cart.reduce((s,i)=>s+i.qty,0)}\nTotal: $${total.toFixed(2)}\n\n¡Gracias por tu compra!`);
  cart = [];
  renderCart();
  updateCounter();
  toggleCart();
}
</script>
</body>
</html>

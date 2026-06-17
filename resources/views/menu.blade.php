<x-app-layout>

<style>
@import url('https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800;900&display=swap');

* { font-family: 'Poppins', sans-serif; box-sizing: border-box; }

.menu-page {
    background: #fff9f0;
    min-height: 100vh;
    padding-bottom: 80px;
}

/* ── PAGE HEADER ─────────────────────────────────────────── */
.page-header {
    background: linear-gradient(135deg, #fff3e0 0%, #ffeadb 100%);
    border-bottom: 1.5px solid #ffe0cc;
    padding: 48px 0 40px;
    text-align: center;
    position: relative;
    overflow: hidden;
}
.page-header::before {
    content: '';
    position: absolute;
    width: 400px; height: 400px; border-radius: 50%;
    background: radial-gradient(circle, rgba(255,209,102,0.2) 0%, transparent 70%);
    top: -120px; left: -80px; pointer-events: none;
}
.page-header::after {
    content: '';
    position: absolute;
    width: 300px; height: 300px; border-radius: 50%;
    background: radial-gradient(circle, rgba(255,107,53,0.1) 0%, transparent 70%);
    bottom: -80px; right: 5%; pointer-events: none;
}
.header-inner { position: relative; z-index: 1; }
.header-eyebrow {
    display: inline-flex; align-items: center; gap: 7px;
    background: #fff3cd; border: 1.5px solid #ffd166;
    color: #7a4b00; padding: 6px 16px;
    border-radius: 50px; font-size: 12px; font-weight: 700;
    margin-bottom: 16px; letter-spacing: .5px;
}
.page-header h1 {
    font-size: 3rem; font-weight: 900;
    letter-spacing: -1.5px; line-height: 1.1;
    margin-bottom: 10px; color: #1a1a1a;
}
.page-header h1 em { color: #ff6b35; font-style: normal; }
.header-sub { font-size: 15px; color: #888; margin-bottom: 28px; }
.header-stats {
    display: inline-flex; gap: 24px;
    background: white; border: 1.5px solid #ffe0cc;
    border-radius: 50px; padding: 10px 28px;
}
.hstat { font-size: 13px; color: #aaa; font-weight: 600; }
.hstat span { color: #ff6b35; font-weight: 800; }

/* ── SEARCH & FILTER ─────────────────────────────────────── */
.filter-bar {
    background: white;
    border-bottom: 1.5px solid #ffe0cc;
    padding: 18px 0;
    position: sticky; top: 0; z-index: 100;
}
.filter-inner {
    max-width: 1200px; margin: 0 auto; padding: 0 28px;
    display: flex; align-items: center; gap: 14px; flex-wrap: wrap;
}
.search-box {
    flex: 1; min-width: 200px;
    display: flex; align-items: center; gap: 10px;
    background: #fff9f0; border: 1.5px solid #ffe0cc;
    border-radius: 50px; padding: 10px 18px;
    transition: border-color .2s;
}
.search-box:focus-within { border-color: #ff6b35; }
.search-box input {
    border: none; background: transparent;
    font-size: 14px; color: #333; width: 100%;
    font-family: 'Poppins', sans-serif; outline: none;
}
.search-box input::placeholder { color: #ccc; }
.search-icon { font-size: 16px; flex-shrink: 0; }

.filter-tabs { display: flex; gap: 8px; flex-wrap: wrap; }
.ftab {
    padding: 8px 18px; border-radius: 50px;
    font-size: 13px; font-weight: 600; cursor: pointer;
    border: 1.5px solid #ffe0cc; background: white;
    color: #888; transition: all .2s;
    font-family: 'Poppins', sans-serif;
}
.ftab:hover, .ftab.active {
    background: #ff6b35; color: white;
    border-color: #ff6b35;
    box-shadow: 0 4px 12px rgba(255,107,53,0.25);
}

/* ── GRID ────────────────────────────────────────────────── */
.menu-container {
    max-width: 1200px; margin: 0 auto;
    padding: 40px 28px;
}
.menu-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 22px;
}

/* ── PRODUCT CARD ────────────────────────────────────────── */
.prod-card {
    background: white;
    border: 1.5px solid #ffe0cc;
    border-radius: 24px;
    overflow: hidden;
    transition: transform .25s, box-shadow .25s, border-color .25s;
    position: relative;
}
.prod-card:hover {
    transform: translateY(-6px);
    box-shadow: 0 20px 48px rgba(255,107,53,0.12);
    border-color: #ffb899;
}

/* badge */
.prod-badge {
    position: absolute; top: 14px; left: 14px; z-index: 2;
    font-size: 10px; font-weight: 700; letter-spacing: .5px;
    padding: 4px 12px; border-radius: 20px;
}
.badge-hot  { background: #fff0eb; color: #ff4500; border: 1px solid #ffc4ac; }
.badge-new  { background: #f0f8eb; color: #3a8a00; border: 1px solid #b8e090; }
.badge-fav  { background: #fff8e0; color: #cc8800; border: 1px solid #f5d06a; }
.badge-sale { background: #ebf0ff; color: #2a56cc; border: 1px solid #aabcf5; }

/* image area */
.prod-img-wrap {
    width: 100%; height: 220px;
    background: linear-gradient(135deg, #fff3e0, #ffeadb);
    position: relative; overflow: hidden;
}
.prod-img-wrap img {
    width: 100%; height: 100%;
    object-fit: cover;
    transition: transform .4s;
}
.prod-card:hover .prod-img-wrap img { transform: scale(1.05); }
.prod-img-placeholder {
    width: 100%; height: 100%;
    display: flex; align-items: center; justify-content: center;
    font-size: 72px;
}

/* card body */
.prod-body { padding: 20px; }
.prod-name {
    font-size: 17px; font-weight: 800;
    color: #1a1a1a; margin-bottom: 6px;
    letter-spacing: -.3px;
}
.prod-desc {
    font-size: 12px; color: #aaa; line-height: 1.6;
    margin-bottom: 16px;
    display: -webkit-box;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
    overflow: hidden;
}
.prod-foot {
    display: flex; align-items: center; justify-content: space-between;
    gap: 10px;
}
.prod-price {
    font-size: 20px; font-weight: 900;
    color: #ff6b35; letter-spacing: -.5px;
}
.prod-price-label {
    font-size: 10px; color: #ccc;
    font-weight: 600; display: block;
    margin-bottom: 1px;
}

/* order button */
.order-btn {
    background: #ff6b35; color: white;
    border: none; border-radius: 50px;
    padding: 11px 22px;
    font-size: 14px; font-weight: 700; cursor: pointer;
    font-family: 'Poppins', sans-serif;
    display: flex; align-items: center; gap: 6px;
    box-shadow: 0 4px 14px rgba(255,107,53,0.3);
    transition: transform .15s, box-shadow .2s, background .15s;
    white-space: nowrap; flex-shrink: 0;
}
.order-btn:hover {
    background: #e55a26;
    transform: translateY(-1px);
    box-shadow: 0 8px 20px rgba(255,107,53,0.4);
}
.order-btn:active { transform: scale(0.97); }

/* icon only on mobile */
.btn-text { display: inline; }

/* ── EMPTY STATE ─────────────────────────────────────────── */
.empty-state {
    text-align: center; padding: 80px 20px;
    grid-column: 1 / -1;
}
.empty-state .empty-icon { font-size: 64px; margin-bottom: 16px; }
.empty-state h3 { font-size: 20px; font-weight: 700; color: #555; margin-bottom: 8px; }
.empty-state p { font-size: 14px; color: #aaa; }

/* ── PROMO STRIP ─────────────────────────────────────────── */
.promo-strip {
    background: linear-gradient(135deg, #ff6b35, #ff9a5c);
    border-radius: 20px;
    padding: 28px 36px;
    display: flex; align-items: center; justify-content: space-between;
    margin-bottom: 36px;
    position: relative; overflow: hidden;
    gap: 20px;
}
.promo-strip::before {
    content: '';
    position: absolute; inset: 0;
    background: repeating-linear-gradient(
        -45deg, transparent, transparent 20px,
        rgba(255,255,255,0.04) 20px, rgba(255,255,255,0.04) 40px
    );
}
.promo-strip-left { position: relative; z-index: 1; }
.promo-strip-left h3 { font-size: 18px; font-weight: 800; color: white; margin-bottom: 4px; }
.promo-strip-left p  { font-size: 13px; color: rgba(255,255,255,.8); }
.promo-strip-emoji   { font-size: 40px; position: relative; z-index: 1; }
.promo-strip-btn {
    background: white; color: #ff6b35; border: none;
    padding: 11px 24px; border-radius: 50px;
    font-size: 13px; font-weight: 800; cursor: pointer;
    font-family: 'Poppins', sans-serif;
    position: relative; z-index: 1; white-space: nowrap; flex-shrink: 0;
    box-shadow: 0 4px 14px rgba(0,0,0,0.12);
    transition: transform .15s;
}
.promo-strip-btn:hover { transform: translateY(-1px); }

/* ── RESPONSIVE ─────────────────────────────────────────── */
@media (max-width: 900px) {
    .menu-grid { grid-template-columns: repeat(2,1fr); }
    .page-header h1 { font-size: 2.2rem; }
}
@media (max-width: 600px) {
    .menu-grid { grid-template-columns: 1fr; }
    .page-header h1 { font-size: 1.8rem; }
    .header-stats { flex-direction: column; gap: 4px; padding: 14px 20px; }
    .filter-inner { gap: 10px; }
    .promo-strip { flex-direction: column; text-align: center; }
    .promo-strip-emoji { display: none; }
    .prod-body { padding: 16px; }
    .btn-text { display: none; }
}
</style>

<div class="menu-page">

    {{-- ── PAGE HEADER ──────────────────────────────────────── --}}
    <div class="page-header">
        <div class="header-inner">
            <div class="header-eyebrow">🍽️ Semua Menu</div>
            <h1>Pilih yang <em>Bikin Ngiler</em></h1>
            <p class="header-sub">Ratusan pilihan menu lezat siap memanjakan perutmu hari ini!</p>
            <div class="header-stats">
                <div class="hstat"><span>{{ $products->count() }}</span> Menu Tersedia</div>
                <div class="hstat"><span>4.9★</span> Rating</div>
                <div class="hstat"><span>500+</span> Pesanan</div>
            </div>
        </div>
    </div>

    {{-- ── SEARCH & FILTER ──────────────────────────────────── --}}
    <div class="filter-bar">
        <div class="filter-inner">
            <div class="search-box">
                <span class="search-icon">🔍</span>
                <input
                    type="text"
                    id="searchInput"
                    placeholder="Cari menu favoritmu..."
                    oninput="filterMenu()"
                >
            </div>
            <div class="filter-tabs">
                <button class="ftab active" onclick="setFilter('semua', this)">🍽️ Semua</button>
                <button class="ftab" onclick="setFilter('makanan', this)">🍔 Makanan</button>
                <button class="ftab" onclick="setFilter('minuman', this)">🧋 Minuman</button>
                <button class="ftab" onclick="setFilter('snack', this)">🧁 Snack</button>
            </div>
        </div>
    </div>

    {{-- ── MAIN CONTENT ─────────────────────────────────────── --}}
    <div class="menu-container">

        {{-- Promo Strip --}}
        <div class="promo-strip">
            <div class="promo-strip-left">
                <h3>🎉 Pesan Pertama? Gratis Minuman!</h3>
                <p>Order pertamamu dapat bonus Boba Sultan gratis. Jangan sampai kehabisan!</p>
            </div>
            <div class="promo-strip-emoji">🎁</div>
            <button class="promo-strip-btn">Klaim Sekarang →</button>
        </div>

        {{-- Menu Grid --}}
        <div class="menu-grid" id="menuGrid">

            @forelse($products as $index => $product)

            @php
                $badges = ['badge-hot', 'badge-new', 'badge-fav', 'badge-sale'];
                $badgeLabels = ['🔥 Best Seller', '✨ New', '⭐ Favorit', '💙 Promo'];
                $placeholders = ['🍔', '🍕', '🍜', '🧁', '🧋', '🌮', '🍗', '🥤'];
                $bi = $index % 4;
                $pi = $index % count($placeholders);
            @endphp

            <div class="prod-card" data-name="{{ strtolower($product->name) }}">

                {{-- Badge --}}
                <div class="prod-badge {{ $badges[$bi] }}">{{ $badgeLabels[$bi] }}</div>

                {{-- Image --}}
                <div class="prod-img-wrap">
                    @if($product->image)
                        <img
                            src="{{ asset('storage/'.$product->image) }}"
                            alt="{{ $product->name }}"
                            loading="lazy"
                        >
                    @else
                        <div class="prod-img-placeholder">
                            {{ $placeholders[$pi] }}
                        </div>
                    @endif
                </div>

                {{-- Body --}}
                <div class="prod-body">

                    <div class="prod-name">{{ $product->name }}</div>

                    <div class="prod-desc">
                        {{ $product->description ?? 'Menu lezat pilihan terbaik chef kami, dibuat dengan bahan segar setiap hari.' }}
                    </div>

                    <div class="prod-foot">
                        <div>
                            <span class="prod-price-label">Harga</span>
                            <div class="prod-price">
                                Rp {{ number_format($product->price, 0, ',', '.') }}
                            </div>
                        </div>

                        <form action="/order/{{ $product->id }}" method="POST">
                            @csrf
                            <button type="submit" class="order-btn">
                                🛒 <span class="btn-text">Pesan</span>
                            </button>
                        </form>

                    </div>

                </div>

            </div>

            @empty

            <div class="empty-state">
                <div class="empty-icon">🍽️</div>
                <h3>Belum Ada Menu</h3>
                <p>Menu sedang disiapkan. Kembali lagi sebentar ya!</p>
            </div>

            @endforelse

        </div>

    </div>

</div>

{{-- ── SEARCH SCRIPT ──────────────────────────────────────── --}}
<script>
function filterMenu() {
    const q = document.getElementById('searchInput').value.toLowerCase();
    document.querySelectorAll('.prod-card').forEach(card => {
        const name = card.dataset.name || '';
        card.style.display = name.includes(q) ? '' : 'none';
    });
}

function setFilter(type, btn) {
    document.querySelectorAll('.ftab').forEach(b => b.classList.remove('active'));
    btn.classList.add('active');
    // Extend with real category filtering when categories are added
}
</script>

</x-app-layout>
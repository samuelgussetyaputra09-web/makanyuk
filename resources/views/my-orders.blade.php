<x-app-layout>

<style>
@import url('https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800;900&display=swap');

* { font-family: 'Poppins', sans-serif; box-sizing: border-box; }

.history-page {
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

/* ── FILTER BAR ──────────────────────────────────────────── */
.filter-bar {
    background: white;
    border-bottom: 1.5px solid #ffe0cc;
    padding: 18px 0;
    position: sticky; top: 0; z-index: 100;
    box-shadow: 0 2px 12px rgba(255,107,53,0.07);
}
.filter-inner {
    max-width: 900px; margin: 0 auto; padding: 0 28px;
    display: flex; align-items: center; gap: 14px; flex-wrap: wrap;
}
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
.filter-right {
    margin-left: auto;
    font-size: 13px; color: #aaa; font-weight: 600;
}
.filter-right span { color: #ff6b35; font-weight: 800; }

/* ── MAIN CONTAINER ──────────────────────────────────────── */
.history-container {
    max-width: 900px; margin: 0 auto;
    padding: 40px 28px;
}

/* ── SUMMARY CARDS ───────────────────────────────────────── */
.summary-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 16px;
    margin-bottom: 36px;
}
.summary-card {
    background: white;
    border: 1.5px solid #ffe0cc;
    border-radius: 20px;
    padding: 22px 24px;
    display: flex; align-items: center; gap: 16px;
    transition: transform .2s, box-shadow .2s;
}
.summary-card:hover {
    transform: translateY(-3px);
    box-shadow: 0 12px 32px rgba(255,107,53,0.1);
}
.summary-icon {
    width: 52px; height: 52px; border-radius: 16px;
    display: flex; align-items: center; justify-content: center;
    font-size: 24px; flex-shrink: 0;
}
.icon-orange { background: #fff3eb; }
.icon-green  { background: #f0fbf0; }
.icon-blue   { background: #eef3ff; }
.summary-label { font-size: 12px; color: #aaa; font-weight: 600; margin-bottom: 4px; }
.summary-value { font-size: 22px; font-weight: 900; color: #1a1a1a; letter-spacing: -.5px; }
.summary-value.orange { color: #ff6b35; }
.summary-value.green  { color: #3a8a00; }
.summary-value.blue   { color: #2a56cc; }

/* ── ORDER CARDS ─────────────────────────────────────────── */
.order-list { display: flex; flex-direction: column; gap: 16px; }

.order-card {
    background: white;
    border: 1.5px solid #ffe0cc;
    border-radius: 24px;
    overflow: hidden;
    transition: box-shadow .25s, border-color .25s;
}
.order-card:hover {
    box-shadow: 0 12px 36px rgba(255,107,53,0.1);
    border-color: #ffb899;
}

/* card top */
.order-top {
    padding: 18px 24px;
    display: flex; align-items: center; gap: 16px;
    border-bottom: 1.5px solid #fff3eb;
}
.order-img {
    width: 72px; height: 72px; border-radius: 16px;
    object-fit: cover; flex-shrink: 0;
    border: 1.5px solid #ffe0cc;
}
.order-img-placeholder {
    width: 72px; height: 72px; border-radius: 16px;
    background: linear-gradient(135deg, #fff3e0, #ffeadb);
    display: flex; align-items: center; justify-content: center;
    font-size: 32px; flex-shrink: 0;
    border: 1.5px solid #ffe0cc;
}
.order-info { flex: 1; min-width: 0; }
.order-name {
    font-size: 16px; font-weight: 800; color: #1a1a1a;
    margin-bottom: 4px; letter-spacing: -.3px;
    white-space: nowrap; overflow: hidden; text-overflow: ellipsis;
}
.order-meta {
    font-size: 12px; color: #aaa; font-weight: 500;
    display: flex; align-items: center; gap: 10px; flex-wrap: wrap;
}
.order-meta-dot { color: #ffd0b8; }

.order-status-badge {
    padding: 6px 14px; border-radius: 50px;
    font-size: 11px; font-weight: 700; letter-spacing: .4px;
    flex-shrink: 0;
}
.status-pending  { background: #fff8e0; color: #cc8800; border: 1px solid #f5d06a; }
.status-process  { background: #fff0eb; color: #ff6b35; border: 1px solid #ffb899; }
.status-done     { background: #f0fbf0; color: #3a8a00; border: 1px solid #b8e090; }
.status-cancel   { background: #fff0f0; color: #cc2200; border: 1px solid #f5b0a0; }

/* card bottom */
.order-bottom {
    padding: 14px 24px;
    display: flex; align-items: center; justify-content: space-between;
    gap: 12px;
    background: #fffaf7;
}
.order-price-wrap { display: flex; flex-direction: column; }
.order-price-label { font-size: 10px; color: #ccc; font-weight: 600; margin-bottom: 2px; }
.order-price { font-size: 18px; font-weight: 900; color: #ff6b35; letter-spacing: -.4px; }

.order-actions { display: flex; gap: 8px; }
.action-btn {
    padding: 9px 18px; border-radius: 50px;
    font-size: 13px; font-weight: 700; cursor: pointer;
    font-family: 'Poppins', sans-serif;
    border: 1.5px solid #ffe0cc; background: white;
    color: #888; transition: all .2s;
    display: flex; align-items: center; gap: 5px;
}
.action-btn:hover {
    border-color: #ff6b35; color: #ff6b35;
}
.action-btn.primary {
    background: #ff6b35; color: white;
    border-color: #ff6b35;
    box-shadow: 0 4px 12px rgba(255,107,53,0.25);
}
.action-btn.primary:hover {
    background: #e55a26;
    box-shadow: 0 6px 16px rgba(255,107,53,0.35);
}

/* ── DATE GROUP LABEL ────────────────────────────────────── */
.date-group-label {
    font-size: 13px; font-weight: 700; color: #bbb;
    letter-spacing: .5px; text-transform: uppercase;
    margin: 28px 0 12px;
    display: flex; align-items: center; gap: 12px;
}
.date-group-label::after {
    content: ''; flex: 1;
    height: 1.5px; background: #ffe0cc; border-radius: 2px;
}

/* ── EMPTY STATE ─────────────────────────────────────────── */
.empty-state {
    text-align: center;
    padding: 80px 20px;
}
.empty-illustration {
    width: 140px; height: 140px;
    background: linear-gradient(135deg, #fff3e0, #ffeadb);
    border: 2px dashed #ffb899;
    border-radius: 50%;
    display: flex; align-items: center; justify-content: center;
    font-size: 60px;
    margin: 0 auto 24px;
}
.empty-state h3 {
    font-size: 22px; font-weight: 800; color: #1a1a1a;
    margin-bottom: 10px; letter-spacing: -.3px;
}
.empty-state p { font-size: 14px; color: #aaa; margin-bottom: 28px; line-height: 1.7; }
.empty-cta {
    display: inline-flex; align-items: center; gap: 8px;
    background: #ff6b35; color: white;
    padding: 14px 32px; border-radius: 50px;
    font-size: 15px; font-weight: 700;
    text-decoration: none;
    box-shadow: 0 6px 20px rgba(255,107,53,0.3);
    transition: transform .15s, box-shadow .2s;
}
.empty-cta:hover {
    transform: translateY(-2px);
    box-shadow: 0 10px 28px rgba(255,107,53,0.4);
    color: white; text-decoration: none;
}

/* ── RESPONSIVE ─────────────────────────────────────────── */
@media (max-width: 700px) {
    .summary-grid { grid-template-columns: 1fr 1fr; }
    .summary-grid .summary-card:last-child { grid-column: 1 / -1; }
    .page-header h1 { font-size: 2.2rem; }
    .order-top { gap: 12px; }
    .order-img, .order-img-placeholder { width: 58px; height: 58px; font-size: 24px; }
    .action-btn span { display: none; }
}
@media (max-width: 480px) {
    .summary-grid { grid-template-columns: 1fr; }
    .summary-card:last-child { grid-column: unset; }
    .page-header h1 { font-size: 1.8rem; }
    .order-bottom { flex-direction: column; align-items: flex-start; }
    .header-stats { flex-direction: column; gap: 4px; padding: 14px 20px; }
}
</style>

<div class="history-page">

    {{-- ── PAGE HEADER ──────────────────────────────────────── --}}
    <div class="page-header">
        <div class="header-inner">
            <div class="header-eyebrow">📋 Riwayat</div>
            <h1>Pesanan <em>Kamu</em></h1>
            <p class="header-sub">Pantau semua pesananmu dari sini, kapan saja!</p>
            <div class="header-stats">
                <div class="hstat"><span>{{ $orders->count() }}</span> Total Pesanan</div>
                <div class="hstat">
                    <span>
                        Rp {{ number_format($orders->sum('total_price') ?? $orders->sum(fn($o) => $o->product->price ?? 0), 0, ',', '.') }}
                    </span> Total Belanja
                </div>
                <div class="hstat">
                    <span>{{ $orders->where('status', 'done')->count() }}</span> Selesai
                </div>
            </div>
        </div>
    </div>

    {{-- ── FILTER BAR ────────────────────────────────────────── --}}
    <div class="filter-bar">
        <div class="filter-inner">
            <div class="filter-tabs">
                <button class="ftab active" onclick="filterStatus('semua', this)">🍽️ Semua</button>
                <button class="ftab" onclick="filterStatus('pending', this)">⏳ Menunggu</button>
                <button class="ftab" onclick="filterStatus('process', this)">🔥 Diproses</button>
                <button class="ftab" onclick="filterStatus('done', this)">✅ Selesai</button>
                <button class="ftab" onclick="filterStatus('cancel', this)">❌ Dibatal</button>
            </div>
            <div class="filter-right">
                Total: <span id="countDisplay">{{ $orders->count() }}</span> pesanan
            </div>
        </div>
    </div>

    {{-- ── MAIN CONTENT ─────────────────────────────────────── --}}
    <div class="history-container">

        @if($orders->isEmpty())

            {{-- ── EMPTY STATE ──────────────────────────────── --}}
            <div class="empty-state">
                <div class="empty-illustration">🛒</div>
                <h3>Belum Ada Pesanan</h3>
                <p>
                    Kamu belum pernah memesan apapun.<br>
                    Yuk, mulai jelajahi menu lezat kami!
                </p>
                <a href="{{ route('menu.index') }}" class="empty-cta">
                    🍽️ Lihat Menu
                </a>
            </div>

        @else

            {{-- ── SUMMARY CARDS ────────────────────────────── --}}
            <div class="summary-grid">
                <div class="summary-card">
                    <div class="summary-icon icon-orange">🛍️</div>
                    <div>
                        <div class="summary-label">Total Pesanan</div>
                        <div class="summary-value orange">{{ $orders->count() }}</div>
                    </div>
                </div>
                <div class="summary-card">
                    <div class="summary-icon icon-green">✅</div>
                    <div>
                        <div class="summary-label">Pesanan Selesai</div>
                        <div class="summary-value green">{{ $orders->where('status', 'done')->count() }}</div>
                    </div>
                </div>
                <div class="summary-card">
                    <div class="summary-icon icon-blue">💰</div>
                    <div>
                        <div class="summary-label">Total Belanja</div>
                        <div class="summary-value blue" style="font-size:15px;">
                            Rp {{ number_format($orders->sum('total_price') ?? 0, 0, ',', '.') }}
                        </div>
                    </div>
                </div>
            </div>

            {{-- ── ORDER LIST ───────────────────────────────── --}}
            <div class="order-list" id="orderList">

                @php
                $foodPhotos = [
                    'https://images.unsplash.com/photo-1568901346375-23c9450c58cd?w=200&q=80',
                    'https://images.unsplash.com/photo-1565299624946-b28f40a0ae38?w=200&q=80',
                    'https://images.unsplash.com/photo-1569050467447-ce54b3bbc37d?w=200&q=80',
                    'https://images.unsplash.com/photo-1603532648955-039310d9ed75?w=200&q=80',
                    'https://images.unsplash.com/photo-1544145945-f90425340c7e?w=200&q=80',
                    'https://images.unsplash.com/photo-1552332386-f8dd00dc2f85?w=200&q=80',
                    'https://images.unsplash.com/photo-1527477396000-e27163b481c2?w=200&q=80',
                    'https://images.unsplash.com/photo-1497534446932-c925b458314e?w=200&q=80',
                ];

                $statusConfig = [
                    'pending' => ['class' => 'status-pending', 'label' => '⏳ Menunggu'],
                    'process' => ['class' => 'status-process', 'label' => '🔥 Diproses'],
                    'done'    => ['class' => 'status-done',    'label' => '✅ Selesai'],
                    'cancel'  => ['class' => 'status-cancel',  'label' => '❌ Dibatalkan'],
                ];

                $prevDate = null;
                @endphp

                @foreach($orders as $index => $order)

                @php
                    $orderDate  = $order->created_at->format('d M Y');
                    $statusKey  = $order->status ?? 'pending';
                    $sc         = $statusConfig[$statusKey] ?? $statusConfig['pending'];
                    $productImg = optional($order->product)->image;
                    $fallbackImg = $foodPhotos[$index % count($foodPhotos)];
                @endphp

                {{-- Date group separator --}}
                @if($orderDate !== $prevDate)
                    <div class="date-group-label">
                        {{ $order->created_at->isToday() ? 'Hari ini' : ($order->created_at->isYesterday() ? 'Kemarin' : $orderDate) }}
                    </div>
                    @php $prevDate = $orderDate; @endphp
                @endif

                <div class="order-card" data-status="{{ $statusKey }}">

                    {{-- Top section: image + info + status --}}
                    <div class="order-top">

                        {{-- Product image --}}
                        @if($productImg)
                            <img
                                class="order-img"
                                src="{{ asset('storage/'.$productImg) }}"
                                alt="{{ optional($order->product)->name }}"
                                loading="lazy"
                            >
                        @else
                            <img
                                class="order-img"
                                src="{{ $fallbackImg }}"
                                alt="{{ optional($order->product)->name ?? 'Menu' }}"
                                loading="lazy"
                            >
                        @endif

                        {{-- Info --}}
                        <div class="order-info">
                            <div class="order-name">
                                {{ optional($order->product)->name ?? 'Menu Tidak Tersedia' }}
                            </div>
                            <div class="order-meta">
                                <span>#{{ str_pad($order->id, 5, '0', STR_PAD_LEFT) }}</span>
                                <span class="order-meta-dot">•</span>
                                <span>{{ $order->created_at->format('H:i') }} WIB</span>
                                <span class="order-meta-dot">•</span>
                                <span>Qty: {{ $order->quantity ?? 1 }}x</span>
                            </div>
                        </div>

                        {{-- Status badge --}}
                        <div class="order-status-badge {{ $sc['class'] }}">
                            {{ $sc['label'] }}
                        </div>

                    </div>

                    {{-- Bottom section: price + actions --}}
                    <div class="order-bottom">

                        <div class="order-price-wrap">
                            <span class="order-price-label">Total Pembayaran</span>
                            <span class="order-price">
                                Rp {{ number_format($order->total_price ?? optional($order->product)->price ?? 0, 0, ',', '.') }}
                            </span>
                        </div>

                        <div class="order-actions">

                            

                            {{-- Context action based on status --}}
                            @if($statusKey === 'done')
                                <form action="/order/reorder/{{ $order->product_id ?? $order->id }}" method="POST">
                                    @csrf
                                    <button type="submit" class="action-btn primary">
                                        🔄 <span>Pesan Lagi</span>
                                    </button>
                                </form>
                            @elseif($statusKey === 'pending')
                                <form action="/order/cancel/{{ $order->id }}" method="POST">
                                    @csrf
                                    @method('PATCH')
                                    <button
                                        type="submit"
                                        class="action-btn"
                                        onclick="return confirm('Batalkan pesanan ini?')"
                                    >
                                        ❌ <span>Batalkan</span>
                                    </button>
                                </form>
                            @elseif($statusKey === 'process')
                                <button class="action-btn" disabled style="opacity:.5;cursor:not-allowed;">
                                    🔥 <span>Sedang Dimasak</span>
                                </button>
                            @endif

                        </div>

                    </div>

                </div>

                @endforeach

            </div>

            {{-- ── NO RESULTS (after filter) ───────────────── --}}
            <div id="noResults" style="display:none;" class="empty-state">
                <div class="empty-illustration">🔍</div>
                <h3>Tidak Ditemukan</h3>
                <p>Tidak ada pesanan dengan status yang kamu pilih.</p>
            </div>

        @endif

    </div>

</div>

{{-- ── FILTER SCRIPT ──────────────────────────────────────── --}}
<script>
function filterStatus(status, btn) {
    document.querySelectorAll('.ftab').forEach(b => b.classList.remove('active'));
    btn.classList.add('active');

    const cards   = document.querySelectorAll('.order-card');
    const labels  = document.querySelectorAll('.date-group-label');
    let   visible = 0;

    cards.forEach(card => {
        const match = status === 'semua' || card.dataset.status === status;
        card.style.display = match ? '' : 'none';
        if (match) visible++;
    });

    // Hide date labels that have no visible cards after them
    labels.forEach(label => {
        let next = label.nextElementSibling;
        let hasVisible = false;
        while (next && !next.classList.contains('date-group-label')) {
            if (next.classList.contains('order-card') && next.style.display !== 'none') {
                hasVisible = true;
            }
            next = next.nextElementSibling;
        }
        label.style.display = hasVisible ? '' : 'none';
    });

    const countEl = document.getElementById('countDisplay');
    if (countEl) countEl.textContent = visible;

    const noResults = document.getElementById('noResults');
    if (noResults) noResults.style.display = visible === 0 ? 'block' : 'none';
}
</script>

</x-app-layout>

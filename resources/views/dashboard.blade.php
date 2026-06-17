<x-app-layout>

<div style="padding:30px; max-width:1200px; margin:auto;">

    <div style="
        background:linear-gradient(135deg,#ff6b35,#ff9f1c);
        color:white;
        border-radius:20px;
        padding:50px;
        margin-bottom:30px;
    ">
        <h1 style="font-size:42px;font-weight:bold;">
            🍜 Selamat Datang, {{ auth()->user()->name }}
        </h1>

        <p style="font-size:18px;margin-top:10px;">
            Pesan makanan favoritmu dengan cepat dan mudah di MaamYuk.
        </p>

        <div style="margin-top:25px;">
            <a href="/menu"
               style="
               background:white;
               color:#ff6b35;
               padding:12px 25px;
               border-radius:10px;
               text-decoration:none;
               font-weight:bold;">
                🍔 Pesan Sekarang
            </a>

            <a href="/my-orders"
               style="
               margin-left:10px;
               background:#111827;
               color:white;
               padding:12px 25px;
               border-radius:10px;
               text-decoration:none;">
                📦 Riwayat Pesanan
            </a>
        </div>
    </div>

    <h2 style="margin-bottom:20px;">🔥 Menu Favorit</h2>

    <div style="
        display:grid;
        grid-template-columns:repeat(3,1fr);
        gap:20px;
    ">

        <div style="
            background:white;
            border-radius:15px;
            overflow:hidden;
            box-shadow:0 5px 15px rgba(0,0,0,.1);
        ">
            <img src="https://images.unsplash.com/photo-1568901346375-23c9450c58cd?w=800"
                 style="width:100%;height:220px;object-fit:cover;">

            <div style="padding:20px;">
                <h3>Classic Burger</h3>
                <p>Rp 25.000</p>
            </div>
        </div>

        <div style="
            background:white;
            border-radius:15px;
            overflow:hidden;
            box-shadow:0 5px 15px rgba(0,0,0,.1);
        ">
            <img src="https://images.unsplash.com/photo-1513104890138-7c749659a591?w=800"
                 style="width:100%;height:220px;object-fit:cover;">

            <div style="padding:20px;">
                <h3>Pizza Special</h3>
                <p>Rp 40.000</p>
            </div>
        </div>

        <div style="
            background:white;
            border-radius:15px;
            overflow:hidden;
            box-shadow:0 5px 15px rgba(0,0,0,.1);
        ">
            <img src="https://images.unsplash.com/photo-1569718212165-3a8278d5f624?w=800"
                 style="width:100%;height:220px;object-fit:cover;">

            <div style="padding:20px;">
                <h3>Ayam Crispy</h3>
                <p>Rp 30.000</p>
            </div>
        </div>

    </div>

    <div style="margin-top:40px;">

        <h2>📊 Ringkasan Akun</h2>

        <div style="
            display:grid;
            grid-template-columns:repeat(3,1fr);
            gap:20px;
            margin-top:20px;
        ">

            <div style="
                background:white;
                padding:25px;
                border-radius:15px;
                box-shadow:0 5px 15px rgba(0,0,0,.08);
            ">
                <h3>🛒 Total Pesanan</h3>
                <h1>0</h1>
            </div>

            <div style="
                background:white;
                padding:25px;
                border-radius:15px;
                box-shadow:0 5px 15px rgba(0,0,0,.08);
            ">
                <h3>⏳ Pending</h3>
                <h1>0</h1>
            </div>

            <div style="
                background:white;
                padding:25px;
                border-radius:15px;
                box-shadow:0 5px 15px rgba(0,0,0,.08);
            ">
                <h3>✅ Selesai</h3>
                <h1>0</h1>
            </div>

        </div>

    </div>

</div>

</x-app-layout>
```

<!DOCTYPE html>
<html>
<head>
    <title>Makanyuk</title>
</head>
<body>

    <h1>Daftar Menu Makanyuk</h1>

    @foreach ($products as $product)
        <div style="border:1px solid #ccc; padding:10px; margin:10px;">
            <h3>{{ $product->nama_produk }}</h3>

            <p>
                Harga :
                Rp {{ number_format($product->harga,0,',','.') }}
            </p>

            <p>
                Stok :
                {{ $product->stok }}
            </p>

            <button>
                Pesan
            </button>
        </div>
    @endforeach

</body>
</html>
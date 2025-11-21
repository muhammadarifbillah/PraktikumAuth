<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 2rem; }
        section { margin-bottom: 2rem; padding: 1rem; border: 1px solid #ddd; border-radius: 8px; }
        form { display: flex; flex-direction: column; gap: 0.5rem; margin-top: 1rem; max-width: 420px; }
        label { display: flex; flex-direction: column; gap: 0.25rem; font-weight: 600; }
        input, button { padding: 0.5rem; font-size: 1rem; }
        ul { padding-left: 1.2rem; }
    </style>
</head>
<body>
    <h1>Dashboard</h1>

    @if (session('status'))
        <div style="padding: 0.75rem; background: #ecfdf3; border: 1px solid #bbf7d0; margin-bottom: 1rem;">
            {{ session('status') }}
        </div>
    @endif

    @if ($errors->any())
        <div style="padding: 0.75rem; background: #fef2f2; border: 1px solid #fecdd3; margin-bottom: 1rem;">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @auth('admin')
    <section>
        <h2>Admin</h2>
        <p>Anda bisa mengedit atau menghapus produk.</p>
        <ul>
            <li>PUT `/products/{product}` (edit)</li>
            <li>DELETE `/products/{product}` (hapus)</li>
        </ul>

        <form method="POST" action="{{ route('admin.products.update') }}">
            @csrf
            @method('PUT')
            <label>
                ID Produk
                <input type="number" name="product_id" value="1" required>
            </label>
            <label>
                Nama (opsional)
                <input type="text" name="name" placeholder="Nama baru">
            </label>
            <label>
                Harga (opsional)
                <input type="number" step="0.01" name="price" placeholder="Harga baru">
            </label>
            <label>
                Stok (opsional)
                <input type="number" name="stock" placeholder="Stok baru">
            </label>
            <button type="submit">Update Produk (Admin)</button>
        </form>

        <form method="POST" action="{{ route('admin.products.delete') }}">
            @csrf
            @method('DELETE')
            <label>
                ID Produk
                <input type="number" name="product_id" value="1" required>
            </label>
            <button type="submit">Hapus Produk (Admin)</button>
        </form>
    </section>
    @endauth

    @auth('seller')
    <section>
        <h2>Penjual</h2>
        <p>Anda bisa menambah atau mengedit produk.</p>
        <ul>
            <li>POST `/products` (tambah)</li>
            <li>PUT `/seller/products/{product}` (edit)</li>
        </ul>

        <form method="POST" action="{{ route('seller.products.store') }}">
            @csrf
            <label>
                Nama
                <input type="text" name="name" required>
            </label>
            <label>
                Deskripsi
                <input type="text" name="description">
            </label>
            <label>
                Harga
                <input type="number" step="0.01" name="price" required>
            </label>
            <label>
                Stok
                <input type="number" name="stock" required>
            </label>
            <button type="submit">Tambah Produk (Penjual)</button>
        </form>

        <form method="POST" action="{{ route('seller.products.update') }}">
            @csrf
            @method('PUT')
            <label>
                ID Produk
                <input type="number" name="product_id" value="1" required>
            </label>
            <label>
                Nama (opsional)
                <input type="text" name="name" placeholder="Nama baru">
            </label>
            <label>
                Harga (opsional)
                <input type="number" step="0.01" name="price" placeholder="Harga baru">
            </label>
            <label>
                Stok (opsional)
                <input type="number" name="stock" placeholder="Stok baru">
            </label>
            <button type="submit">Update Produk (Penjual)</button>
        </form>
    </section>
    @endauth

    @auth('buyer')
    <section>
        <h2>Pembeli</h2>
        <p>Anda bisa melihat produk dan memasukkan ke keranjang.</p>
        <ul>
            <li><a href="{{ route('buyer.products.index') }}">Lihat produk</a></li>
            <li><a href="{{ route('buyer.cart.index') }}">Lihat keranjang</a></li>
            <li>POST `/cart/{product}` (tambah ke keranjang)</li>
        </ul>

        <form method="POST" action="{{ route('buyer.cart.add') }}">
            @csrf
            <label>
                ID Produk
                <input type="number" name="product_id" value="1" required>
            </label>
            <label>
                Jumlah
                <input type="number" name="quantity" value="1" min="1">
            </label>
            <button type="submit">Tambahkan ke Keranjang (Pembeli)</button>
        </form>
    </section>
    @endauth

    <form method="POST" action="{{ route('logout') }}">
        @csrf
        <button type="submit">Logout</button>
    </form>
</body>
</html>

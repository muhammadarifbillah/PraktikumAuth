<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Keranjang</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 2rem; }
        table { border-collapse: collapse; width: 100%; max-width: 720px; }
        th, td { border: 1px solid #ddd; padding: 0.5rem; text-align: left; }
        th { background: #f3f4f6; }
    </style>
</head>
<body>
    <h1>Keranjang Belanja</h1>

    <table>
        <thead>
            <tr>
                <th>Produk</th>
                <th>Qty</th>
                <th>Harga</th>
                <th>Subtotal</th>
            </tr>
        </thead>
        <tbody>
            @php $total = 0; @endphp
            @forelse ($items as $item)
                @php
                    $name = $item->product?->name ?? 'Produk telah dihapus';
                    $price = $item->product?->price ?? 0;
                    $subtotal = $price * $item->quantity;
                    $total += $subtotal;
                @endphp
                <tr>
                    <td>{{ $name }}</td>
                    <td>{{ $item->quantity }}</td>
                    <td>{{ $price }}</td>
                    <td>{{ $subtotal }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="4">Keranjang kosong.</td>
                </tr>
            @endforelse
        </tbody>
        <tfoot>
            <tr>
                <th colspan="3">Total</th>
                <th>{{ $total }}</th>
            </tr>
        </tfoot>
    </table>

    <p><a href="{{ url()->previous() }}">Kembali</a></p>
</body>
</html>

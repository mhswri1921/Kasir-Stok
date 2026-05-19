<!DOCTYPE html>

<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Data Produk PDF</title>

```
<style>

    body{
        font-family: sans-serif;
        padding:20px;
    }

    h2{
        text-align:center;
        margin-bottom:5px;
    }

    p{
        text-align:center;
        color:gray;
        margin-bottom:25px;
    }

    table{
        width:100%;
        border-collapse:collapse;
    }

    table th{
        background:#111827;
        color:white;
        padding:12px;
        font-size:13px;
    }

    table td{
        border:1px solid #d1d5db;
        padding:10px;
        font-size:12px;
    }

    tr:nth-child(even){
        background:#f9fafb;
    }

    .badge-danger{
        background:#dc2626;
        color:white;
        padding:4px 8px;
        border-radius:6px;
        font-size:11px;
    }

    .badge-success{
        background:#16a34a;
        color:white;
        padding:4px 8px;
        border-radius:6px;
        font-size:11px;
    }

</style>
```

</head>

<body>

```
<h2>Data Produk</h2>

<p>
    Export data produk kasir stok
</p>

<table>

    <thead>
        <tr>
            <th>No</th>
            <th>Nama Produk</th>
            <th>Kategori</th>
            <th>Harga</th>
            <th>Stok</th>
            <th>Status</th>
        </tr>
    </thead>

    <tbody>

        @foreach($produks as $p)

        <tr>

            <td>
                {{ $loop->iteration }}
            </td>

            <td>
                {{ $p->nama_produk }}
            </td>

            <td>
                {{ $p->kategori->nama_kategori }}
            </td>

            <td>
                Rp {{ number_format($p->harga) }}
            </td>

            <td>
                {{ $p->stok }}
            </td>

            <td>

                @if($p->stok < 5)

                    <span class="badge-danger">
                        Stok Tipis
                    </span>

                @else

                    <span class="badge-success">
                        Aman
                    </span>

                @endif

            </td>

        </tr>

        @endforeach

    </tbody>

</table>
```

</body>
</html>

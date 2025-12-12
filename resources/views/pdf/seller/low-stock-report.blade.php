@extends('pdf.layouts.master')

@section('content')
<h3>{{ $title }}</h3>
<table>
    <thead>
        <tr>
            <th>No</th>
            <th>Produk</th>
            <th>Kategori</th>
            <th>Harga</th>
            <th>Stock</th>
        </tr>
    </thead>
    <tbody>
        @forelse($products as $i => $p)
        <tr class="highlight">
            <td>{{ $i+1 }}</td>
            <td>{{ $p->name }}</td>
            <td>{{ $p->category?->name }}</td>
            <td>Rp {{ number_format($p->price,0,',','.') }}</td>
            <td>{{ $p->stock }}</td>
        </tr>
        @empty
        <tr>
            <td colspan="5">Tidak ada produk yang perlu segera dipesan (stok < 5).</td>
        </tr>
        @endforelse
    </tbody>
</table>
<p class="small">Recommendation: Restock segera untuk menghindari kehabisan stok.</p>
@endsection


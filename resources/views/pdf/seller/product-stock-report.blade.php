@extends('pdf.layouts.master')

@section('content')
<table>
    <thead>
        <tr>
            <th>No</th>
            <th>Produk</th>
            <th>Kategori</th>
            <th>Harga</th>
            <th>Rating</th>
            <th>Stock</th>
        </tr>
    </thead>
    <tbody>
        @foreach($products as $i => $p)
        <tr class="{{ $p->stock < 2 ? 'highlight' : '' }}">
            <td>{{ $i+1 }}</td>
            <td>{{ $p->name }}</td>
            <td>{{ $p->category?->name }}</td>
            <td>Rp {{ number_format($p->price,0,',','.') }}</td>
            <td>{{ number_format($p->approved_ratings_avg_rating ?? 0, 1) }}</td>
            <td>{{ $p->stock }}</td>
        </tr>
        @endforeach
    </tbody>
</table>
@endsection


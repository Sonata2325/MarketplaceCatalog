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
            <th>Nama Toko</th>
            <th>Kota Toko</th>
            <th>Propinsi (Reviewer)</th>
        </tr>
    </thead>
    <tbody>
        @foreach($ratings as $i => $r)
        <tr>
            <td>{{ $i+1 }}</td>
            <td>{{ $r->product?->name }}</td>
            <td>{{ $r->product?->category?->name }}</td>
            <td>Rp {{ number_format($r->product?->price,0,',','.') }}</td>
            <td>{{ $r->rating }}</td>
            <td>{{ $r->product?->seller?->store_name }}</td>
            <td>{{ $r->product?->seller?->pic_city }}</td>
            <td>{{ $r->province }}</td>
        </tr>
        @endforeach
    </tbody>
</table>
@endsection

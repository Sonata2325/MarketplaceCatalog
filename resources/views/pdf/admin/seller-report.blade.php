@extends('pdf.layouts.master')

@section('content')
<table>
    <thead>
        <tr>
            <th>No</th>
            <th>Nama User</th>
            <th>Nama PIC</th>
            <th>Nama Toko</th>
            <th>Status</th>
        </tr>
    </thead>
    <tbody>
        @foreach($sellers as $i => $s)
        <tr>
            <td>{{ $i+1 }}</td>
            <td>{{ $s->user?->name }}</td>
            <td>{{ $s->pic_name }}</td>
            <td>{{ $s->store_name }}</td>
            <td>{{ $s->is_active ? 'Aktif' : 'Tidak Aktif' }}</td>
        </tr>
        @endforeach
    </tbody>
</table>
@endsection

@section('footer')
Total Aktif: {{ $activeCount }} | Total Tidak Aktif: {{ $inactiveCount }}
@endsection


@extends('pdf.layouts.master')

@section('content')
@foreach($grouped as $province => $cities)
    <h3>Provinsi: {{ $province ?? 'Unknown' }}</h3>
    @foreach($cities as $city => $districts)
        <h4 style="margin-left: 20px;">Kota/Kab: {{ $city ?? 'Unknown' }}</h4>
        @foreach($districts as $district => $list)
            <h5 style="margin-left: 40px;">Kecamatan: {{ $district ?? 'Unknown' }}</h5>
            <table style="margin-left: 40px; width: 90%;">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama Toko</th>
                        <th>Nama PIC</th>
                        <th>Propinsi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($list as $s)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $s->store_name }}</td>
                        <td>{{ $s->pic_name }}</td>
                        <td>{{ $s->pic_province }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
            <br/>
        @endforeach
    @endforeach
    <hr>
@endforeach
@endsection


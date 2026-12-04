@extends('layouts.buyer')

@section('title', 'Beranda Pembeli')

@section('buyer-content')

    @include('buyer.partials.beranda-konten', [
        'showSearch' => false
    ])

@endsection

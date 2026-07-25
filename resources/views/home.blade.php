@extends('layouts.app')

@section('content')

<h1>Our Products</h1>

@foreach($products as $product)

<div style="
background:white;
border:1px solid #ddd;
border-radius:10px;
padding:20px;
margin-bottom:20px;
box-shadow:0 2px 8px rgba(0,0,0,0.1);
"> 
   <h2>{{ $product['name'] }}</h2>

    <p>{{ $product['description'] }}</p>

    <p>Price: ${{ $product['price'] }}</p>

    @if($product['is_available'])
        <p style="color:green;">Available</p>
    @else
        <p style="color:red;">Out of Stock</p>
    @endif
   <a href="/products/{{ $product['id'] }}">
        <button style="
background:#007bff;
color:white;
border:none;
padding:8px 16px;
border-radius:5px;
cursor:pointer;
">Details</button>
    </a>

</div>


@endforeach

@endsection
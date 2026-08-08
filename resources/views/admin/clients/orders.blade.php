@extends('admin.layouts.app')

@section('content')
    <h1>Commandes du client</h1>
    <ul>
        @foreach($orders as $order)
            <li>#{{ $order->id }} - {{ $order->status }} - {{ $order->total }}</li>
        @endforeach
    </ul>
    {{ $orders->links() }}
@endsection

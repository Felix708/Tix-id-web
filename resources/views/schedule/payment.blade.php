@extends('templates.app')

@section('content')
    <div class="card w-50 d-bloc mx-auto my-5 p-4">
        <div class="card-body">
            <h5>selesaikan pembayaran</h5>
            <img src="{{ asset('storage/' . $ticket['ticketPayment']['barcode']) }}" alt=""
            class="d-block mx-auto">
            <div class="d-flex justify-content-between">
                <p>{{ $ticket['quantity'] }} Ticket</p>
            </div>
            <div class="d-flex justify-content-between">
                <p>Harga Ticket</p>
                <p><b>Rp. {{ number_format($ticket['schedule']['price'], 0, ',', '.') }} <span class="text-secondary">X{{ $ticket['quantity'] }}</span></b></p>
            </div>
            <div class="d-flex justify-content-between">
                <p>Biaya Layanan</p>
                <p><b>Rp. 4,000 <span class="text-secondary">X{{ $ticket['quantity'] }}</span></b></p>
            </div>
            <div class="d-flex justify-content-between">
                <p>promo</p>
                @if ($ticket ['promo_id'] != null) {{-- jika promonya bukan null (milih promo sebelumnya) --}}
                    <p><b>{{ $ticket['promo']['type'] == 'percent' ? $ticket['promo']['discount'] . '%' : 'Rp.' . number_format($ticket['promo']['discount'], 0, ',', '.') }}</b></p>
                @else
                    <p><b>-</b></p>
                @endif
            </div>
            <hr>
            @php
                // harga keseluruhan dari total price yang uda dapet diskon promo ditambah biaya layanan 4000 dikali jumlah tiket
                $price = $ticket['total_price'] + (4000 * $ticket['quantity']);
            @endphp
            <div class="d-flex justify-content-end">
                <p><b>Rp. {{ number_format($price, 0, ',', '.') }}</b></p>
            </div>
            <form action="{{ route('tickets.payment.proof', $ticket['id']) }}" method="post">
                @csrf
                @method('patch')
                <button class="btn btn-primary btn-lg btn-block">sudah dibayar</button>
            </form>
        </div>
    </div>
@endsection

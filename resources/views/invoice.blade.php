@extends('layouts.app')

@section('title', 'Invoice #' . $order->id)

@section('content')
    <div class="container py-5">
        {{-- Tombol Navigasi (Hilang saat Print) --}}
        <div class="d-flex justify-content-between align-items-center mb-4 no-print">
            <a href="{{ route('orders.index') }}" class="btn btn-outline-secondary rounded-pill">
                <i class="fas fa-arrow-left me-2"></i> Kembali
            </a>
            <button onclick="window.print()" class="btn btn-primary-custom rounded-pill">
                <i class="fas fa-print me-2"></i> Cetak Invoice
            </button>
        </div>

        {{-- Area Invoice --}}
        <div class="card border-0 shadow-lg rounded-4 overflow-hidden" id="invoice-area">
            <div class="card-body p-5 print-p-0">

                {{-- Header --}}
                <div class="row mb-4 border-bottom pb-3">
                    <div class="col-6">
                        <h3 class="fw-bold text-primary-custom mb-1"><i class="fas fa-mug-hot me-2"></i> KopiQ</h3>
                        <p class="text-muted small mb-0">
                            Jl. Kopi Nikmat No. 1, Jakarta Selatan<br>
                            Email: support@kopiq.com
                        </p>
                    </div>
                    <div class="col-6 text-end">
                        <h2 class="fw-bold text-dark opacity-25 mb-0">INVOICE</h2>
                        <p class="text-dark fw-bold mb-0">#{{ $order->id }}</p>
                        <small class="text-muted">{{ $order->created_at->format('d/m/Y H:i') }}</small>
                    </div>
                </div>

                {{-- Info Customer --}}
                <div class="row mb-4">
                    <div class="col-6">
                        <h6 class="fw-bold text-uppercase text-muted small mb-2">Penerima</h6>
                        <h5 class="fw-bold fs-6 mb-1">{{ Auth::user()->name }}</h5>
                        <p class="text-muted small mb-0">{{ $order->phone }}</p>
                        <p class="text-muted small mb-0">{{ Auth::user()->email }}</p>
                    </div>
                    <div class="col-6">
                        <h6 class="fw-bold text-uppercase text-muted small mb-2">Alamat Pengiriman</h6>
                        <p class="text-muted small fst-italic mb-2">
                            "{{ $order->address }}"
                        </p>
                        @if($order->note)
                            <div class="border rounded p-2 bg-light small">
                                <strong>Note:</strong> {{ $order->note }}
                            </div>
                        @endif
                    </div>
                </div>

                {{-- Tabel Item --}}
                <div class="table-responsive mb-4">
                    <table class="table table-borderless table-sm align-middle mb-0">
                        <thead class="bg-light border-bottom">
                            <tr>
                                <th class="ps-3 py-2">Menu</th>
                                <th class="text-center py-2">Qty</th>
                                <th class="text-end py-2">Harga</th>
                                <th class="text-end pe-3 py-2">Total</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($order->items as $item)
                                <tr class="border-bottom">
                                    <td class="ps-3 py-2">
                                        <span class="fw-bold text-dark d-block">{{ $item->product->name }}</span>
                                        @if($item->note)
                                            <small class="text-danger fst-italic" style="font-size: 0.75rem;">
                                                * {{ $item->note }}
                                            </small>
                                        @endif
                                    </td>
                                    <td class="text-center py-2">{{ $item->quantity }}</td>
                                    <td class="text-end py-2">{{ number_format($item->price, 0, ',', '.') }}</td>
                                    <td class="text-end pe-3 py-2 fw-bold">
                                        {{ number_format($item->price * $item->quantity, 0, ',', '.') }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                {{-- Footer Total --}}
                <div class="row justify-content-end">
                    <div class="col-5">
                        <table class="table table-sm table-borderless mb-0">
                            <tr>
                                <td class="text-muted">Subtotal</td>
                                <td class="text-end fw-bold">{{ number_format($order->total_price, 0, ',', '.') }}</td>
                            </tr>
                            <tr>
                                <td class="text-muted">Ongkir</td>
                                <td class="text-end text-success fw-bold">GRATIS</td>
                            </tr>
                            <tr class="border-top">
                                <td class="pt-2 fw-bold fs-5">Total</td>
                                <td class="pt-2 text-end fw-bold fs-5 text-primary-custom">
                                    {{ number_format($order->total_price, 0, ',', '.') }}</td>
                            </tr>
                        </table>
                        <p class="text-end small text-muted mt-2">
                            Pembayaran: <span class="fw-bold text-dark text-uppercase">{{ $order->payment_method }}</span>
                        </p>
                    </div>
                </div>

                <div class="mt-4 text-center pt-3 border-top opacity-50 small">
                    <p class="mb-0">Terima kasih telah berbelanja di KopiQ!</p>
                </div>

            </div>
        </div>
    </div>

    <style>
        /* CSS Tampilan Web */
        .font-playfair {
            font-family: 'Playfair Display', serif;
        }

        /* CSS KHUSUS PRINT (Lebih Agresif) */
        @media print {
            @page {
                size: A4;
                margin: 10mm;
                /* Margin kertas diperkecil jadi 1cm */
            }

            body {
                background-color: white !important;
                font-size: 12px;
                /* Perkecil font agar muat */
                color: black !important;
            }

            /* Sembunyikan elemen web yang tidak perlu */
            .no-print,
            nav,
            footer,
            .btn {
                display: none !important;
            }

            /* Reset Container Invoice */
            #invoice-area {
                position: absolute;
                left: 0;
                top: 0;
                width: 100%;
                margin: 0 !important;
                padding: 0 !important;
                border: none !important;
                box-shadow: none !important;
                overflow: visible !important;
            }

            /* Hilangkan padding besar bawaan Bootstrap p-5 */
            .print-p-0 {
                padding: 0 !important;
            }

            /* Atur Grid System agar tetap 2 kolom di kertas */
            .col-6 {
                width: 50% !important;
                float: left !important;
            }

            .col-5 {
                width: 45% !important;
                float: right !important;
            }

            /* Hilangkan URL link yang tercetak otomatis */
            a[href]:after {
                content: none !important;
            }

            /* Pastikan warna background (header tabel) tercetak */
            .bg-light {
                background-color: #f8f9fa !important;
                -webkit-print-color-adjust: exact;
            }

            /* Pastikan teks warna (Harga/Total) tetap hitam/gelap agar jelas */
            .text-primary-custom,
            .text-success,
            .text-danger {
                color: black !important;
            }
        }
    </style>
@endsection
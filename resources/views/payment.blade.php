@extends('layouts.app')

@section('title', 'Pembayaran')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card border-0 shadow-lg rounded-4 overflow-hidden">
                <div class="card-header bg-primary-custom text-white text-center py-4">
                    <h5 class="mb-0 fw-bold">Selesaikan Pembayaran</h5>
                    <p class="mb-0 small opacity-75">Order ID: #{{ $order->id }}</p>
                </div>
                <div class="card-body p-4 text-center">
                    
                    <div class="mb-4">
                        <h2 class="fw-bold text-primary-custom">Rp {{ number_format($order->total_price, 0, ',', '.') }}</h2>
                        <span class="badge bg-warning text-dark px-3 py-2 rounded-pill mt-2">Menunggu Pembayaran</span>
                    </div>

                    <hr class="my-4 border-secondary opacity-10">

                    {{-- TAMPILAN QRIS --}}
                    @if($order->payment_method == 'qris')
                        <div class="qris-section">
                            <h6 class="fw-bold mb-3">Scan QRIS Berikut</h6>
                            <div class="bg-white p-3 d-inline-block rounded-3 border mb-3 shadow-sm">
                                {{-- Placeholder QR Code --}}
                                <img src="https://api.qrserver.com/v1/create-qr-code/?size=200x200&data=BayarOrder_{{ $order->id }}" alt="QRIS Code" class="img-fluid" width="200">
                            </div>
                            <div class="alert alert-light border small text-start">
                                <ol class="mb-0 ps-3">
                                    <li>Buka aplikasi e-wallet / banking Anda.</li>
                                    <li>Scan QR Code di atas.</li>
                                    <li>Periksa nama penerima <strong>KopiQ</strong>.</li>
                                    <li>Konfirmasi pembayaran.</li>
                                </ol>
                            </div>
                        </div>

                    {{-- TAMPILAN TRANSFER BANK --}}
                    @elseif($order->payment_method == 'transfer')
                        <div class="transfer-section">
                            <h6 class="fw-bold mb-4">Transfer ke Rekening Berikut</h6>

                            <div class="card border-0 bg-light mb-3 text-start">
                                <div class="card-body p-3 d-flex align-items-center justify-content-between">
                                    <div>
                                        <div class="small text-muted fw-bold">BCA</div>
                                        <div class="fs-5 fw-bold text-dark">123 456 7890</div>
                                        <div class="small text-muted">A/N KopiQ Indonesia</div>
                                    </div>
                                    <i class="fas fa-university fa-2x text-primary-custom opacity-50"></i>
                                </div>
                            </div>
                            
                            <div class="card border-0 bg-light mb-3 text-start">
                                <div class="card-body p-3 d-flex align-items-center justify-content-between">
                                    <div>
                                        <div class="small text-muted fw-bold">Mandiri</div>
                                        <div class="fs-5 fw-bold text-dark">098 765 43210</div>
                                        <div class="small text-muted">A/N KopiQ Indonesia</div>
                                    </div>
                                    <i class="fas fa-university fa-2x text-primary-custom opacity-50"></i>
                                </div>
                            </div>

                            <div class="alert alert-warning small text-start border-0 bg-warning bg-opacity-10 text-dark">
                                <strong>Penting:</strong> Pastikan transfer sesuai dengan nominal total <strong>(Rp {{ number_format($order->total_price, 0, ',', '.') }})</strong> hingga 3 digit terakhir.
                            </div>
                        </div>
                    @endif

                    <div class="mt-4">
                        <form action="{{ route('orders.pay', $order) }}" method="POST">
                            @csrf
                            <button type="submit" class="btn btn-primary-custom w-100 rounded-pill fw-bold py-3 shadow-sm">
                                <i class="fas fa-check-circle me-2"></i> Saya Sudah Bayar
                            </button>
                        </form>
                        <a href="{{ route('orders.index') }}" class="btn btn-link text-muted mt-2 text-decoration-none small">Cek Status Nanti</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

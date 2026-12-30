<?php

namespace App\Http\Controllers;

use App\Models\Pelanggan;
use App\Models\Pemesanan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class PembayaranController extends Controller
{
    private function milikSaya(Pemesanan $pesanan): void
    {
        abort_unless((int) $pesanan->pelanggan_id === (int) session('pelanggan_id'), 403);
    }

    private function snapBaseUrl(): string
    {
        return config('services.midtrans.is_production')
            ? 'https://app.midtrans.com'
            : 'https://app.sandbox.midtrans.com';
    }

    private function apiBaseUrl(): string
    {
        return config('services.midtrans.is_production')
            ? 'https://api.midtrans.com'
            : 'https://api.sandbox.midtrans.com';
    }

    private function httpMidtrans(string $serverKey)
    {
        $request = Http::withBasicAuth($serverKey, '')->acceptJson();

        $caBundle = config('services.midtrans.ca_bundle');
        if ($caBundle && is_file($caBundle)) {
            $request = $request->withOptions(['verify' => $caBundle]);
        }

        return $request;
    }

    /**
     * Unggah bukti pembayaran manual (transfer bank).
     */
    public function uploadBukti(Request $request, Pemesanan $pesanan)
    {
        $this->milikSaya($pesanan);

        if ($pesanan->status_pesanan !== Pemesanan::DISETUJUI) {
            return back()->with('error', 'Pesanan belum disetujui admin.');
        }

        if ($pesanan->status_pembayaran === Pemesanan::BAYAR_LUNAS) {
            return back()->with('error', 'Pembayaran sudah dikonfirmasi.');
        }

        $request->validate([
            'bukti' => 'required|image|max:2048',
        ], [
            'bukti.required' => 'Bukti pembayaran wajib dipilih.',
            'bukti.image' => 'Bukti pembayaran harus berupa gambar.',
            'bukti.max' => 'Ukuran bukti pembayaran maksimal 2 MB.',
        ]);

        $bukti = $request->file('bukti')->store('bukti', 'public');

        $pesanan->update([
            'status_pembayaran' => Pemesanan::BAYAR_MENUNGGU,
            'bukti_pembayaran' => $bukti,
        ]);

        return back()->with('sukses', 'Bukti pembayaran berhasil diunggah. Tunggu verifikasi admin.');
    }

    /**
     * Buat transaksi Snap Midtrans dan tampilkan pembayaran QR.
     */
    public function buatTransaksi(Request $request, Pemesanan $pesanan)
    {
        $this->milikSaya($pesanan);

        if ($pesanan->status_pesanan !== Pemesanan::DISETUJUI) {
            return back()->with('error', 'Pesanan belum disetujui admin.');
        }

        if ($pesanan->status_pembayaran === Pemesanan::BAYAR_LUNAS) {
            return back()->with('error', 'Pembayaran sudah dikonfirmasi.');
        }

        $serverKey = config('services.midtrans.server_key');
        if (!$serverKey) {
            return back()->with('error', 'Server key Midtrans belum diatur pada file .env.');
        }

        $orderId = 'PROJ-' . $pesanan->id . '-' . now()->format('YmdHis') . '-' . strtoupper(Str::random(4));
        $pelanggan = Pelanggan::find($pesanan->pelanggan_id);

        $payload = [
            'transaction_details' => [
                'order_id' => $orderId,
                'gross_amount' => (int) $pesanan->total_harga,
            ],
            'item_details' => [
                [
                    'id' => 'alat-' . $pesanan->alat_id,
                    'price' => (int) $pesanan->total_harga,
                    'quantity' => 1,
                    'name' => Str::limit('Sewa ' . $pesanan->alat->nama_alat . ' ' . $pesanan->durasi_hari . ' hari', 45, ''),
                ],
            ],
            'customer_details' => [
                'first_name' => Str::limit($pesanan->nama_pemesan, 45, ''),
                'email' => $pelanggan->email ?? '',
                'phone' => $pelanggan->no_whatsapp ?? '',
            ],
            'enabled_payments' => ['other_qris'],
            'callbacks' => [
                'finish' => route('pembayaran.selesai'),
            ],
        ];

        try {
            $response = $this->httpMidtrans($serverKey)
                ->timeout(30)
                ->post($this->snapBaseUrl() . '/snap/v1/transactions', $payload);
        } catch (\Throwable $e) {
            Log::error('Midtrans Snap tidak dapat dihubungi: ' . $e->getMessage());

            return back()->with('error', 'Tidak dapat terhubung ke Midtrans. Periksa koneksi internet lalu coba lagi.');
        }

        if ($response->failed()) {
            Log::error('Midtrans Snap gagal: ' . $response->body());

            return back()->with('error', 'Gagal membuat transaksi pembayaran. Periksa konfigurasi Midtrans Anda.');
        }

        $data = $response->json();
        $snapToken = $data['token'] ?? null;
        $redirectUrl = $data['redirect_url'] ?? null;

        if (!$snapToken) {
            return back()->with('error', 'Token pembayaran Midtrans tidak diterima.');
        }

        $pesanan->update([
            'status_pembayaran' => Pemesanan::BAYAR_MENUNGGU,
            'midtrans_order_id' => $orderId,
            'tanggal_pembayaran' => null,
        ]);

        // Arahkan langsung ke halaman pembayaran Midtrans (hosted Snap).
        // Halaman ini menampilkan kode QR QRIS tanpa bergantung pada popup JavaScript.
        if ($redirectUrl) {
            return redirect()->away($redirectUrl);
        }

        if ($snapToken) {
            return view('pembayaran.qr', compact('pesanan', 'snapToken', 'redirectUrl', 'orderId'));
        }

        return back()->with('error', 'Halaman pembayaran Midtrans tidak tersedia. Silakan coba lagi.');
    }

    /**
     * Notifikasi pembayaran dari Midtrans (Notification URL).
     */
    public function webhook(Request $request)
    {
        $serverKey = config('services.midtrans.server_key');
        if (!$serverKey) {
            return response('Server key belum diatur', 500);
        }

        $payload = $request->all();
        $orderId = (string) ($payload['order_id'] ?? '');
        $statusCode = (string) ($payload['status_code'] ?? '');
        $grossAmount = (string) ($payload['gross_amount'] ?? '');
        $signature = (string) ($payload['signature_key'] ?? '');

        if ($orderId === '' || $signature === '') {
            return response('Invalid payload', 400);
        }

        $expected = hash('sha512', $orderId . $statusCode . $grossAmount . $serverKey);
        if (!hash_equals($expected, $signature)) {
            Log::warning('Midtrans webhook: signature tidak valid untuk order ' . $orderId);

            return response('Signature tidak valid', 403);
        }

        $pesanan = Pemesanan::where('midtrans_order_id', $orderId)->first();
        if (!$pesanan) {
            return response('Not found', 404);
        }

        if ((int) $grossAmount !== (int) $pesanan->total_harga) {
            Log::warning('Midtrans webhook: nominal tidak sesuai untuk order ' . $orderId);

            return response('Nominal tidak sesuai', 422);
        }

        $this->terapkanStatusMidtrans($pesanan, $payload);

        return response('OK', 200);
    }

    /**
     * Halaman selesai setelah kembali dari Midtrans.
     */
    public function selesai(Request $request)
    {
        $orderId = (string) $request->query('order_id', '');
        $pesanan = $orderId !== ''
            ? Pemesanan::where('midtrans_order_id', $orderId)->first()
            : null;

        if ($pesanan) {
            $this->milikSaya($pesanan);

            $status = $this->cekStatusKeMidtrans($pesanan);
            if ($status) {
                $this->terapkanStatusMidtrans($pesanan, $status);
            }

            $pesanan->refresh();
        }

        if ($pesanan && $pesanan->status_pembayaran === Pemesanan::BAYAR_LUNAS) {
            return view('pembayaran.berhasil', compact('pesanan'));
        }

        $status = $request->query('status_message')
            ?: ($pesanan
                ? 'Pembayaran belum terkonfirmasi. Jika Anda sudah membayar, tunggu beberapa saat lalu muat ulang halaman ini.'
                : 'Transaksi pembayaran tidak ditemukan.');

        return view('pembayaran.gagal', compact('pesanan', 'status'));
    }

    /**
     * Ambil status transaksi langsung ke API Midtrans.
     */
    private function cekStatusKeMidtrans(Pemesanan $pesanan): ?array
    {
        $serverKey = config('services.midtrans.server_key');
        if (!$serverKey || !$pesanan->midtrans_order_id) {
            return null;
        }

        try {
            $response = $this->httpMidtrans($serverKey)
                ->timeout(20)
                ->get($this->apiBaseUrl() . '/v2/' . $pesanan->midtrans_order_id . '/status');
        } catch (\Throwable $e) {
            Log::warning('Cek status Midtrans gagal: ' . $e->getMessage());

            return null;
        }

        if ($response->failed()) {
            return null;
        }

        $data = $response->json();
        if (($data['order_id'] ?? null) !== $pesanan->midtrans_order_id) {
            return null;
        }

        if (isset($data['gross_amount']) && (int) $data['gross_amount'] !== (int) $pesanan->total_harga) {
            return null;
        }

        return $data;
    }

    private function terapkanStatusMidtrans(Pemesanan $pesanan, array $payload): void
    {
        $transactionStatus = (string) ($payload['transaction_status'] ?? '');
        $fraudStatus = $payload['fraud_status'] ?? null;

        if ($transactionStatus === 'settlement' || ($transactionStatus === 'capture' && $fraudStatus === 'accept')) {
            $pesanan->update([
                'status_pembayaran' => Pemesanan::BAYAR_LUNAS,
                'tanggal_pembayaran' => now(),
            ]);

            return;
        }

        if ($pesanan->status_pembayaran === Pemesanan::BAYAR_LUNAS) {
            return;
        }

        if ($transactionStatus === 'pending') {
            $pesanan->update(['status_pembayaran' => Pemesanan::BAYAR_MENUNGGU]);
        } elseif (in_array($transactionStatus, ['deny', 'cancel', 'expire', 'failure'], true)) {
            $pesanan->update(['status_pembayaran' => Pemesanan::BAYAR_GAGAL]);
        }
    }
}

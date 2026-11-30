<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class OrderBaruNotification extends Notification
{
    use Queueable;

    protected $order;

    public function __construct($order)
    {
        $this->order = $order;
    }

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function toArray(object $notifiable): array
    {
        $namaPembeli = $this->order->namaPembeli();
        $items = $this->order->groupedItems();

        $ringkasan = [];
        foreach ($items as $item) {
            if ($item->product) {
                $ringkasan[] = $item->product->nama . ' (' . $item->jumlah . 'x)';
            }
        }

        $daftarProduk = implode(', ', $ringkasan);
        $sumberLabel = $this->order->sumberOrderLabel();
        $totalGrup = $items->sum('total_harga') ?: $this->order->total_harga;

        return [
            'order_id'       => $this->order->id,
            'nama_pelanggan' => $namaPembeli,
            'total_bayar'    => $totalGrup,
            'pesan'          => "[{$sumberLabel}] Pesanan baru dari {$namaPembeli}: {$daftarProduk} — Total Rp " . number_format($totalGrup, 0, ',', '.'),
            'url'            => route('admin.order.show', $this->order->id),
        ];
    }
}

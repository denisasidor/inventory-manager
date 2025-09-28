<?php

namespace App\Mail;
use App\Models\Item;


use App\Models\Stock;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class LowStockAlert extends Mailable
{
    use Queueable, SerializesModels;

    public Item $item;
    public function __construct(public Stock $stock)
    {
        $this->stock = $stock;
    }
    public function build()
    {
        return $this->subject(__('messages.low_stock') . $this->stock->item->name)
            ->view('emails.low-stock-alert');
    }
    /**
     * Get the message envelope.
     */

}

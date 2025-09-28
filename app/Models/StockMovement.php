<?php

namespace App\Models;


use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use App\Mail\LowStockAlert;


class StockMovement extends Model
{

    protected static function booted(): void
    {
        static::creating(function (StockMovement $movement) {
            if (auth()->check()) {
                $movement->company_id = auth()->user()->company_id;
            } elseif (! $movement->company_id && $movement->stock_id) {
                $movement->company_id = $movement->stock->item->company_id ?? null;
            }
        });

        static::created(function (StockMovement $movement) {
            $stock = $movement->stock;

            if (! $stock) {
                return;
            }


            if ($movement->type === 'in') {
                $stock->quantity += $movement->quantity;
            } elseif ($movement->type === 'out') {
                $stock->quantity -= $movement->quantity;

                if ($stock->quantity < 0) {
                    $stock->quantity = 0;
                }


                if ($stock->quantity < 10) {
                    $stock->load(['item', 'location']);

                    $adminEmails = \App\Models\User::where('company_id', $stock->item->company_id)
                        ->whereHas('roles', fn($q) => $q->where('name', 'admin'))
                        ->pluck('email');

                    foreach ($adminEmails as $email) {
                        Mail::to($email)->send(new LowStockAlert($stock));
                    }

                }

            }

            $stock->save();


            if (auth()->check()) {
                DB::table('activity_logs')->insert([
                    'company_id' => auth()->user()->company_id,
                    'user_id' => auth()->id(),
                    'user_name' => auth()->user()->name,
                    'action' => "Stock {$movement->type} - {$stock->item->name} ({$movement->quantity})",
                    'model_type' => __('messages.stock_movements_title'),
                    'model_id' => $movement->id,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
        });
    }

    public function stock()
    {
        return $this->belongsTo(Stock::class);
    }

    public function item()
    {

        return $this->stock?->item;
    }


    protected $fillable = [
        'stock_id',
        'type',
        'quantity',
        'notes',
    ];

}

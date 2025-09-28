<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class Item extends Model
{
    protected static function booted(): void
    {
        static::created(function (Item $item) {
            if (auth()->check()) {
                DB::table('activity_logs')->insert([
                    'company_id' => auth()->user()->company_id,
                    'user_id' => auth()->id(),
                    'user_name' => auth()->user()->name,
                    'action' => "Created item: {$item->name}",
                    'model_type' => 'Item',
                    'model_id' => $item->id,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
        });

        static::updated(function (Item $item) {
            if (auth()->check()) {
                $changes = $item->getChanges();
                foreach ($changes as $field => $newValue) {
                    if (in_array($field, ['updated_at'])) {
                        continue;
                    }

                    $oldValue = $item->getOriginal($field);

                    DB::table('activity_logs')->insert([
                        'company_id' => auth()->user()->company_id,
                        'user_id' => auth()->id(),
                        'user_name' => auth()->user()->name,
                        'action' => "Updated {$field} for {$item->name} from '{$oldValue}' to '{$newValue}'",
                        'model_type' => 'Item',
                        'model_id' => $item->id,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);
                }
            }
        });
    }
    protected $fillable = [
        'name',
        'company_id',
    ];
    public function stockMovements()
    {
        return $this->hasMany(StockMovement::class);
    }

    public function company()
    {
        return $this->belongsTo(Company::class);
    }

    public function stocks()
    {
        return $this->hasMany(Stock::class);
    }

}

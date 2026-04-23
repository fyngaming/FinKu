<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * @property int $id
 * @property int $user_id
 * @property int|null $account_id
 * @property string $item_name
 * @property float $price
 * @property int $duration_value
 * @property string $duration_unit
 * @property string $saving_frequency
 * @property array $checked_steps
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read int $total_steps
 * @property-read float $target_saving
 * @property-read int $completed_steps
 * @property-read float $progress_percentage
 * @property-read float $amount_saved
 * @property-read \Illuminate\Database\Eloquent\Collection|\App\Models\Transaction[] $transactions
 */
class Wishlist extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'account_id',
        'item_name',
        'price',
        'duration_value',
        'duration_unit',
        'saving_frequency',
        'checked_steps',
    ];

    protected $casts = [
        'checked_steps' => 'array',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Menghitung total kotak/step yang harus ditampilkan.
     */
    public function getTotalStepsAttribute(): int
    {
        $days = 0;
        switch ($this->duration_unit) {
            case 'days': $days = $this->duration_value; break;
            case 'weeks': $days = $this->duration_value * 7; break;
            case 'months': $days = $this->duration_value * 30; break;
            case 'years': $days = $this->duration_value * 365; break;
        }

        if ($this->saving_frequency === 'daily') return $days;
        if ($this->saving_frequency === 'weekly') return ceil($days / 7);
        if ($this->saving_frequency === 'monthly') return ceil($days / 30);

        return 1;
    }

    /**
     * Menghitung jumlah tabungan per periode (harian, mingguan, atau bulanan).
     */
    public function getTargetSavingAttribute(): float
    {
        $days = 0;
        
        switch ($this->duration_unit) {
            case 'days':
                $days = $this->duration_value;
                break;
            case 'weeks':
                $days = $this->duration_value * 7;
                break;
            case 'months':
                $days = $this->duration_value * 30; // Estimasi standar
                break;
            case 'years':
                $days = $this->duration_value * 365; // Estimasi standar
                break;
        }

        if ($days <= 0) return $this->price;

        $periods = 1;
        switch ($this->saving_frequency) {
            case 'daily':
                $periods = $days;
                break;
            case 'weekly':
                $periods = max(1, $days / 7);
                break;
            case 'monthly':
                $periods = max(1, $days / 30);
                break;
        }

        return $this->price / $periods;
    }
    public function transactions()
    {
        return $this->hasMany(Transaction::class);
    }

    /**
     * Menghitung berapa banyak periode (hari/minggu/bulan) yang sudah memiliki transaksi.
     */
    public function getCompletedStepsAttribute(): int
    {
        $transactions = $this->transactions()->where('type', 'income')->get();
        
        if ($transactions->isEmpty()) return 0;

        $uniquePeriods = $transactions->map(function ($t) {
            $date = \Carbon\Carbon::parse($t->date);
            return match ($this->saving_frequency) {
                'daily' => $date->format('Y-m-d'),
                'weekly' => $date->format('Y-W'), // ISO Week
                'monthly' => $date->format('Y-m'),
                default => $date->format('Y-m-d'),
            };
        })->unique();

        return $uniquePeriods->count();
    }

    /**
     * Menghitung persentase progres berdasarkan langkah yang selesai.
     */
    public function getProgressPercentageAttribute(): float
    {
        if ($this->total_steps <= 0) return 0;
        $percentage = ($this->completed_steps / $this->total_steps) * 100;
        return min(100, $percentage);
    }

    /**
     * Menghitung total uang yang sudah terkumpul.
     */
    public function getAmountSavedAttribute(): float
    {
        return $this->transactions()->where('type', 'income')->sum('amount');
    }
}

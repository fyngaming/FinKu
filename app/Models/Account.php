<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * @property-read string $type_label
 * @property-read string $type_icon
 * @property-read string $type_color
 */
class Account extends Model
{
    protected $fillable = ['user_id', 'name', 'type', 'icon', 'balance', 'is_locked'];

    /**
     * Tipe dompet yang tersedia.
     */
    public const TYPES = [
        'cash'        => ['label' => 'Tunai', 'icon' => '💵', 'color' => 'emerald'],
        'bank'        => ['label' => 'Rekening Bank', 'icon' => '🏦', 'color' => 'blue'],
        'e_wallet'    => ['label' => 'E-Wallet', 'icon' => '📱', 'color' => 'purple'],
        'credit_card' => ['label' => 'Kartu Kredit', 'icon' => '💳', 'color' => 'amber'],
        'savings'     => ['label' => 'Tabungan', 'icon' => '🐷', 'color' => 'rose'],
    ];

    /**
     * Hitung saldo saat ini: saldo_awal + income - expense
     */
    public function calculatedBalance(): float
    {
        $income  = $this->transactions()->where('type', 'income')->sum('amount');
        $expense = $this->transactions()->where('type', 'expense')->sum('amount');

        return $this->balance + $income - $expense;
    }

    /**
     * Mendapatkan label tipe dompet.
     */
    public function getTypeLabelAttribute(): string
    {
        return self::TYPES[$this->type]['label'] ?? $this->type;
    }

    /**
     * Mendapatkan icon untuk tipe dompet.
     */
    public function getTypeIconAttribute(): string
    {
        if ($this->icon) {
            return $this->icon;
        }
        return self::TYPES[$this->type]['icon'] ?? '💰';
    }

    /**
     * Mendapatkan warna untuk tipe dompet.
     */
    public function getTypeColorAttribute(): string
    {
        return self::TYPES[$this->type]['color'] ?? 'gray';
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function transactions()
    {
        return $this->hasMany(Transaction::class);
    }
}

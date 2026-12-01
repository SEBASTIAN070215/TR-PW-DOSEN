<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Peminjaman extends Model
{
    use HasFactory;

    public const STATUS_MENUNGGU = 'menunggu';

    public const STATUS_DISETUJUI = 'disetujui';

    public const STATUS_DITOLAK = 'ditolak';

    /**
     * Daftar status permohonan beserta labelnya.
     *
     * @var array<string, string>
     */
    public const STATUSES = [
        self::STATUS_MENUNGGU => 'Menunggu',
        self::STATUS_DISETUJUI => 'Disetujui',
        self::STATUS_DITOLAK => 'Ditolak',
    ];

    protected $table = 'peminjamans';

    protected $fillable = [
        'laboratorium_id',
        'nama_peminjam',
        'tanggal',
        'jam_mulai',
        'jam_selesai',
        'tujuan',
        'status',
        'catatan_admin',
    ];

    protected $casts = [
        'tanggal' => 'date',
    ];

    public function laboratorium(): BelongsTo
    {
        return $this->belongsTo(Laboratorium::class);
    }

    /**
     * Filter permohonan berdasarkan status.
     */
    public function scopeStatus(Builder $query, string $status): Builder
    {
        return $query->where('status', $status);
    }

    /**
     * Cek apakah ada peminjaman lain yang sudah disetujui dan jadwalnya bentrok.
     */
    public function hasApprovedConflict(): bool
    {
        return static::query()
            ->where('id', '!=', $this->id)
            ->where('laboratorium_id', $this->laboratorium_id)
            ->whereDate('tanggal', $this->tanggal)
            ->status(self::STATUS_DISETUJUI)
            ->where('jam_mulai', '<', $this->jam_selesai)
            ->where('jam_selesai', '>', $this->jam_mulai)
            ->exists();
    }

    /**
     * Kelas warna Bootstrap untuk badge status.
     */
    public function statusBadgeClass(): string
    {
        return match ($this->status) {
            self::STATUS_DISETUJUI => 'bg-success',
            self::STATUS_DITOLAK => 'bg-danger',
            default => 'bg-warning text-dark',
        };
    }

    public function statusLabel(): string
    {
        return self::STATUSES[$this->status] ?? ucfirst((string) $this->status);
    }
}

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
            ->bentrok($this->laboratorium_id, $this->tanggal, $this->jam_mulai, $this->jam_selesai, $this->id)
            ->status(self::STATUS_DISETUJUI)
            ->exists();
    }

    /**
     * Scope: jadwal yang bertabrakan pada lab dan tanggal yang sama.
     *
     * Dua rentang waktu bentrok jika mulai_A < selesai_B DAN selesai_A > mulai_B.
     * Jadi 08:00-10:00 dan 10:00-12:00 TIDAK dianggap bentrok (berurutan).
     * Permohonan berstatus ditolak diabaikan.
     */
    public function scopeBentrok(Builder $query, $laboratoriumId, $tanggal, string $jamMulai, string $jamSelesai, ?int $exceptId = null): Builder
    {
        return $query
            ->where('laboratorium_id', $laboratoriumId)
            ->whereDate('tanggal', $tanggal)
            ->where('status', '!=', self::STATUS_DITOLAK)
            ->where('jam_mulai', '<', $jamSelesai)
            ->where('jam_selesai', '>', $jamMulai)
            ->when($exceptId, fn ($q) => $q->where('id', '!=', $exceptId));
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

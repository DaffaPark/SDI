<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PengajuanIzinSakit extends Model
{
    use HasFactory;

    protected $table = 'pegawai_pengajuan_izin_sakit';
    protected $primaryKey = 'id_pengajuan_izin_sakit';
    public $timestamps = false;

    protected $fillable = [
        'id_pegawai',
        'tgl_pengajuan',
        'jenis',
        'id_shift',
        'alasan',
        'surat_sakit',
        'status',
        'catatan',
        'dibuat',
    ];

    protected $casts = [
        'tgl_pengajuan' => 'date',
        'dibuat' => 'datetime',
    ];

    public function getTanggalAttribute()
    {
        return $this->attributes['tgl_pengajuan'] ?? null;
    }

    public function getSuratSakitPathAttribute()
    {
        return $this->attributes['surat_sakit'] ?? null;
    }

    public function getCreatedAtAttribute()
    {
        return $this->attributes['dibuat'] ?? null;
    }
}
<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class RiwayatJabatan extends Model {
    protected $table='riwayat_jabatan';
    protected $primaryKey='id_riwayat_jabatan';
    protected $fillable=['id_dosen','id_prodi','jabatan','tanggal_mulai','tanggal_selesai','ditetapkan_oleh'];
    protected $casts=['tanggal_mulai'=>'date','tanggal_selesai'=>'date'];
    public function dosen() { return $this->belongsTo(Dosen::class,'id_dosen','id_dosen'); }
    public function prodi() { return $this->belongsTo(Prodi::class,'id_prodi','id_prodi'); }
    public function penetap() { return $this->belongsTo(User::class,'ditetapkan_oleh','id_user'); }
    public function scopeAktif($query) {
        return $query->where('tanggal_mulai','<=',now()->toDateString())
          ->where(fn ($q)=>$q->whereNull('tanggal_selesai')->orWhere('tanggal_selesai','>=',now()->toDateString()));
    }
}

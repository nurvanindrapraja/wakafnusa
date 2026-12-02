<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pcnu extends Model
{
    protected $connection = 'mysql_no_prefix';
    protected $table = 'mc_pcnu';
    protected $primaryKey = 'ID_PCNU';
    public $timestamps = false;

    protected $fillable = [
        'KODE_PCNU',
        'NAMA_PCNU',
        'WEBSITE',
        'IG',
        'TW',
        'FB',
    ];

    /**
     * Use default connection during automated tests (SQLite in-memory).
     */
    public function getConnectionName()
    {
        return app()->environment('testing') ? config('database.default') : $this->connection;
    }

    /**
     * Scope to East Java (Jawa Timur, kode 35.xx).
     */
    public function scopeJawaTimur($query)
    {
        return $query->where('KODE_PCNU', 'like', '35.%')
            ->orderBy('NAMA_PCNU', 'asc');
    }
}

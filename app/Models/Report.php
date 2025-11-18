<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Report extends Model
{
    use HasFactory;

    protected $fillable = ['user_id','title','body','photo_path','category','status'];

    public function user()  { return $this->belongsTo(User::class); }
    public function responses() { return $this->hasMany(ReportResponse::class); }

    public function getStatusLabelAttribute(): string
    {
        return match($this->status) {
            'pending' => 'Menunggu',
            'in_process' => 'Diproses',
            'resolved' => 'Selesai',
            default => ucfirst($this->status),
        };
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Laporan extends Model
{
    protected $fillable = [
        'user_id', 
        'tanggal', 
        'kegiatan', 
        'file_path', 
        'file_name',
        'file_type',
        'file_size',
        'keterangan',
        'status', 
        'feedback', 
        'approved_by', 
        'approved_at'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function approvedBy()
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    /**
     * Get the status badge class
     */
    public function getStatusBadgeClass()
    {
        return match($this->status) {
            'approved' => 'badge bg-success',
            'rejected' => 'badge bg-danger',
            default => 'badge bg-warning',
        };
    }

    /**
     * Get file size in human readable format
     */
    public function getFileSizeAttribute($value)
    {
        if (!$value) return null;
        
        $units = ['B', 'KB', 'MB', 'GB'];
        $size = $value;
        $unit = 0;
        
        while ($size >= 1024 && $unit < count($units) - 1) {
            $size /= 1024;
            $unit++;
        }
        
        return round($size, 2) . ' ' . $units[$unit];
    }

    /**
     * Scope for searching
     */
    public function scopeSearch($query, $search)
    {
        return $query->where(function($q) use ($search) {
            $q->where('kegiatan', 'like', "%{$search}%")
              ->orWhere('keterangan', 'like', "%{$search}%")
              ->orWhereHas('user', function($userQuery) use ($search) {
                  $userQuery->where('name', 'like', "%{$search}%");
              });
        });
    }
}

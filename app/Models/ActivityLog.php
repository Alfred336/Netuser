<?php

    namespace App\Models;

    use Illuminate\Database\Eloquent\Model;

    class ActivityLog extends Model
    {
        protected $fillable = [
            'device_id',
            'ip_address',
            'status',
            'detected_at',
        ];

        protected $casts = [
            'detected_at' => 'datetime',
        ];

        // 🔗 Relationship: Log → Device
        public function device()
        {
            return $this->belongsTo(Device::class);
        }
    }

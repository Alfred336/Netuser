<?php
    namespace App\Models;

    use Illuminate\Database\Eloquent\Model;

    class Device extends Model
    {
        protected $fillable = [
            'mac_address',
            'ip_address',
            'user_name',
            'device_name',
            'vendor',
            'last_seen',
            'status',
        ];

        protected $casts = [
            'last_seen' => 'datetime',
        ];

        // 🔗 Relationship: Device → Activity Logs
        public function logs()
        {
            return $this->hasMany(ActivityLog::class);
        }

        // 🔍 Scope: Only online devices
        public function scopeOnline($query)
        {
            return $query->where('status', 'online');
        }

        // 🔍 Scope: Only offline devices
        public function scopeOffline($query)
        {
            return $query->where('status', 'offline');
        }
    }
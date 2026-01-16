<?php

namespace App\Models;

use CodeIgniter\Model;

class LoginAttemptModel extends Model
{
    protected $table            = 'login_attempts';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    
    protected $allowedFields = [
        'identifier', 
        'attempts', 
        'last_attempt', 
        'ip_address',
        'user_agent'
    ];

    protected $useTimestamps = true;
    protected $dateFormat    = 'datetime';
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    protected $validationRules = [
        'identifier' => 'required|max_length[255]',
        'attempts'   => 'required|integer',
        'ip_address' => 'permit_empty|max_length[45]',
        'user_agent' => 'permit_empty'
    ];

    protected $validationMessages = [];
    protected $skipValidation     = false;
    protected $cleanValidationRules = true;

    /**
     * Tambah atau update attempt login
     */
    public function addAttempt($identifier, $ipAddress = null, $userAgent = null)
    {
        // Potong user agent jika terlalu panjang
        if ($userAgent && strlen($userAgent) > 500) {
            $userAgent = substr($userAgent, 0, 500);
        }

        $existing = $this->where('identifier', $identifier)->first();
        
        if ($existing) {
            return $this->update($existing['id'], [
                'attempts' => $existing['attempts'] + 1,
                'last_attempt' => date('Y-m-d H:i:s'),
                'ip_address' => $ipAddress,
                'user_agent' => $userAgent
            ]);
        } else {
            return $this->insert([
                'identifier' => $identifier,
                'attempts' => 1,
                'last_attempt' => date('Y-m-d H:i:s'),
                'ip_address' => $ipAddress,
                'user_agent' => $userAgent
            ]);
        }
    }

    /**
     * Dapatkan jumlah attempt untuk identifier tertentu
     */
    public function getAttempts($identifier)
    {
        $attempt = $this->where('identifier', $identifier)->first();
        return $attempt ? (int) $attempt['attempts'] : 0;
    }

    /**
     * Reset attempt counter untuk identifier tertentu
     */
    public function clearAttempts($identifier)
    {
        return $this->where('identifier', $identifier)->delete();
    }

    /**
     * Cek apakah identifier terkunci
     */
    public function isLockedOut($identifier, $maxAttempts = 5, $lockTimeMinutes = 30)
    {
        $attempt = $this->where('identifier', $identifier)->first();
        
        if (!$attempt || $attempt['attempts'] < $maxAttempts) {
            return false;
        }

        $lastAttempt = strtotime($attempt['last_attempt']);
        $lockTimeSeconds = $lockTimeMinutes * 60;
        
        return (time() - $lastAttempt) < $lockTimeSeconds;
    }

    /**
     * Dapatkan sisa waktu lock dalam menit
     */
    public function getRemainingLockTime($identifier, $lockTimeMinutes = 30)
    {
        $attempt = $this->where('identifier', $identifier)->first();
        
        if (!$attempt) {
            return 0;
        }

        $lastAttempt = strtotime($attempt['last_attempt']);
        $lockTimeSeconds = $lockTimeMinutes * 60;
        $elapsed = time() - $lastAttempt;
        $remaining = $lockTimeSeconds - $elapsed;
        
        return max(0, ceil($remaining / 60));
    }

    /**
     * Bersihkan record attempt yang sudah expired
     */
    public function cleanupOldAttempts($hours = 24)
    {
        $expiredTime = date('Y-m-d H:i:s', strtotime("-{$hours} hours"));
        return $this->where('last_attempt <', $expiredTime)->delete();
    }
}
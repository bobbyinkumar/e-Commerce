<?php

namespace App\Models;

use CodeIgniter\Model;

class WalletModel extends Model
{
    protected $table            = 'wallets';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $allowedFields    = ['user_id', 'balance'];

    protected $useTimestamps = false;

    public function getBalance($userId)
    {
        $result = $this->where('user_id', $userId)->first();
        return $result ? $result['balance'] : 0.00;
    }

    public function addCredit($userId, $amount, $note = 'Credit Added')
    {
        $balance = $this->getBalance($userId);
        $newBalance = $balance + $amount;

        $data = [
            'user_id' => $userId,
            'balance' => $newBalance
        ];

        if ($this->where('user_id', $userId)->countAllResults() > 0) {
            return $this->update($this->where('user_id', $userId)->first()['id'], $data);
        } else {
            return $this->insert($data);
        }
    }

    public function debit($userId, $amount)
    {
        $balance = $this->getBalance($userId);

        if ($balance < $amount) {
            return false; // Insufficient balance
        }

        $newBalance = $balance - $amount;

        $data = [
            'user_id' => $userId,
            'balance' => $newBalance
        ];

        if ($this->where('user_id', $userId)->countAllResults() > 0) {
            return $this->update($this->where('user_id', $userId)->first()['id'], $data);
        } else {
            // Should not happen in this app logic, but good for safety
            return $this->insert($data);
        }
    }
}

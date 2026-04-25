<?php

namespace App\Controllers\Account;

use App\Controllers\BaseController;
use App\Models\WalletModel;
use App\Models\WalletTransactionModel;

class Wallet extends BaseController
{
    public function index()
    {
        $userId = session()->get('user_id');
        if (!$userId) return redirect()->to('login');

        $walletModel = new WalletModel();
        $wallet = $walletModel->where('user_id', $userId)->first();

        if (!$wallet) {
            // Create wallet if not exists
            $walletId = $walletModel->insert(['user_id' => $userId, 'balance' => 0]);
            $wallet = $walletModel->find($walletId);
        }

        $transactionModel = new WalletTransactionModel();
        $transactions = $transactionModel->where('wallet_id', $wallet['id'])
                                          ->orderBy('created_at', 'DESC')
                                          ->findAll();

        return view('account/wallet', [
            'wallet'       => $wallet,
            'transactions' => $transactions
        ]);
    }

    public function addMoney()
    {
        $userId = session()->get('user_id');
        $amount = $this->request->getPost('amount');

        if (!$amount || $amount <= 0) {
            return redirect()->back()->with('error', 'Please enter a valid amount.');
        }

        $walletModel = new WalletModel();
        $wallet = $walletModel->where('user_id', $userId)->first();

        $db = \Config\Database::connect();
        $db->transStart();

        $newBalance = $wallet['balance'] + $amount;
        $walletModel->update($wallet['id'], ['balance' => $newBalance]);

        $transactionModel = new WalletTransactionModel();
        $transactionModel->insert([
            'wallet_id'   => $wallet['id'],
            'amount'      => $amount,
            'type'        => 'credit',
            'description' => 'Money added to wallet'
        ]);

        $db->transComplete();

        return redirect()->to('account/wallet')->with('success', '₹' . $amount . ' added to your wallet!');
    }
}

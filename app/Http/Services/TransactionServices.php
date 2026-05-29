<?php

namespace App\Http\Services;

use App\Models\Wallet;
use App\Models\Transactions;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class TransactionServices
{
    public function createTransaction(array $data): Transactions
    {
       DB::transaction(function () use ($data) {

           //check for the idempotency key to confirm this transaction hasn't happened before
           $existingTransaction = Transactions::where('idempotency_key', $data['idempotency_key'])->first();
           if ($existingTransaction && $existingTransaction->status === 'success') {
               return $existingTransaction;
           }

        //find sender's wallet
        $senderWallet = Wallet::findOrFail($data['wallet_id'])
                        ->lockForUpdate()
                        ->first();

        //find recipient
        $recipient = User::where('account_number', $data['recipient_account_number'])
                        ->firstOrFail();

        //get recipient wallet
        $recipientWallet = Wallet::where('user_id', $recipient->id)
                                ->lockForUpdate()
                                ->firstOrFail();

        //confirm sender's balance is enough in kobo
        if ($senderWallet->balance < $data['amount'] * 100) {
            throw new \Exception('Insufficient balance');
        }

        //decrement sender's wallet balance with row locking (kobo)
        $senderWallet->decrement('balance', $data['amount'] * 100);

        //increment recipient's balance (kobo)
        $recipientWallet->increment('balance', $data['amount'] * 100);

        //if it all goes well set status to success
        $data['status'] = 'success';
     });

        return Transactions::create($data);
    }

    public function validateAccountNumber(string $acctNum): string
    {
        $user = User::where('account_number', $acctNum)->first();
        if (!$user) {
            throw new \Exception('User not found');
        }
        return $user->name;
    }
}

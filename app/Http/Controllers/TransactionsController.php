<?php

namespace App\Http\Controllers;

use App\Http\Requests\TransactionsRequest;
use App\Models\Transactions;
use App\Models\User;
use App\Services\TransactionServices;

class TransactionsController extends Controller
{
    private $transactionServices;

    public function __construct(TransactionServices $transactionServices)
    {
        $this->transactionServices = $transactionServices;
    }

    public function index()
    {
        return Transactions::all();
    }

    public function store(TransactionsRequest $request)
    {
            //       call service
        return $this->transactionServices->createTransaction($request);
    }

    public function show(Transactions $transactions)
    {
        return $transactions;
    }

    public function update(TransactionsRequest $request, Transactions $transactions)
    {
        $this->transactionServices->updateTransaction($request, $transactions);
        return $transactions;
    }

    public function destroy(Transactions $transactions)
    {
        $this->transactionServices->deleteTransaction($transactions);

        return response()->json();
    }

    public function getAccountName(string $acctNum): string
    {
        return $this->transactionServices->validateAccountNumber($acctNum);

    }
}

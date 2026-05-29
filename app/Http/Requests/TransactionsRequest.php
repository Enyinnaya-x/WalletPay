<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class TransactionsRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'wallet_id' => ['required', 'integer'],
            'amount' => ['required', 'integer'],
            'type' => ['required', 'in:transfer,airtime,betting,tv,loan,education'],
            'idempotency_key' => ['required', 'string', 'max:255', 'unique:transactions,idempotency_key'],
        ];
    }

    public function authorize(): bool
    {
        return true;
    }

    public function getIdempotencyKey(): string
    {
        return $this->validated()['idempotency_key'];
    }
}

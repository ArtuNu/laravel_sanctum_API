<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class BulkStoreInvoiceRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        $user = $this->user();
        return $user != null && $user->tokenCan('delete');
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            '*.customerId' => ['required', 'integer'],
            '*.amount' => ['required', 'numeric'],
            '*.status' => ['required', Rule::in(['B', 'P', 'V', 'b', 'v', 'p'])],
            '*.billedDated' => ['required', 'date_format:Y-m-d H:i:s'],
            '*.paidDated' => ['date_format:Y-m-d H:i:s', 'nullable'],
        ];
    }
    protected function prepareForValidation(){
        $data = [];
        foreach($this->all() as $invoice){
            $invoice['customer_id'] = $invoice['customerId'];
            $invoice['billed_dated'] = $invoice['billedDated'];
            $invoice['paid_dated'] = $invoice['paidDated'];
            $data[] = $invoice;
        }
        $this->merge($data);
    }
}

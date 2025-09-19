<?php
namespace App\Filters;
use Illuminate\Http\Request;

class InvoiceFilter extends ApiFilter{
    protected $safeParams = [
        'customerId' => ['eq'],
        'amount' => ['eq', 'lt', 'lte', 'gt', 'gte'],
        'status' => ['eq','ne'],
        'billedDated' => ['eq', 'lt', 'lte', 'gt', 'gte'],
        'paidDated' => ['eq', 'lt', 'lte', 'gt', 'gte'],
    ];   
    protected $columnMap = [
        'customerId' => 'customer_id',
        'billedDated' => 'billed_dated',
        'paidDated' => 'paid_dated',
    ];   
    protected $operatorMap = [
        'eq' => '=',
        'lt' => '<',
        'lte' => '<=',
        'gt' => '>',
        'gte' => '>=',
    ];   
}
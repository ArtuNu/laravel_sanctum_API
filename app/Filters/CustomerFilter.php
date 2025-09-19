<?php
namespace App\Filters;
use Illuminate\Http\Request;

class CustomerFilter extends ApiFilter{
    protected $safeParams = [
        'id' => ['eq'],
        'name' => ['eq'],
        'type' => ['eq'],
        'email' => ['eq'],
        'address' => ['eq'],
        'city' => ['eq'],
        'state' => ['eq'],
        'postalCode' => ['eq', 'lt', 'lte', 'gt', 'gte'],
    ];   
    protected $columnMap = [
        'postalCode' => 'postal_code',
    ];   
    protected $operatorMap = [
        'eq' => '=',
        'lt' => '<',
        'lte' => '<=',
        'gt' => '>',
        'gte' => '>=',
    ];   
}
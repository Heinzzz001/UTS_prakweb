<?php

namespace App\Http\Controllers;

use Illuminate\Auth\Events\Validated;
use Illuminate\Http\Request;

class CustomerController extends Controller
{
    public function index(){
        return view('customers.index');
    }
    public function create(Request $request){
        $validate = validate
    }
}

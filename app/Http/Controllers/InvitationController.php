<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Company;
use App\Models\Invitation;
use Illuminate\Support\Str;

class InvitationController extends Controller
{
    public function inviteAdmin(Request $request)
    {
        $company = Company::create(['name'=>$request->company_name]);

        $token = Str::random(32);

        Invitation::create([
            'email'=>$request->email,
            'role'=>'admin',
            'company_id'=>$company->id,
            'token'=>$token
        ]);
    }
}

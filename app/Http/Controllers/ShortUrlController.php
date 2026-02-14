<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ShortUrl;
use Illuminate\Support\Str;

class ShortUrlController extends Controller
{
    public function store(Request $request)
    {
        if(auth()->user()->role == 'super_admin'){
            abort(403);
        }

        $shortCode = Str::random(6);

        ShortUrl::create([
            'user_id'=>auth()->id(),
            'company_id'=>auth()->user()->companies->first()->id,
            'original_url'=>$request->url,
            'short_code'=>$shortCode
        ]);
    }
    public function index()
    {
        $user = auth()->user();

        if($user->role == 'super_admin'){
            return ShortUrl::all();
        }

        if($user->role == 'admin'){
            return ShortUrl::where('company_id',$user->companies->first()->id)->get();
        }

        return $user->shortUrls;
    }
}

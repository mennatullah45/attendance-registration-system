<?php

namespace App\Http\Controllers;
use App\Models\attendants;
use App\Models\attendant;

use Illuminate\Http\Request;

class attendantSubmit extends Controller
{
    function formview(){
        return view('welcome');
    }
    function submit (Request $r){
        
        if ($r['job']){
            $r->validate([
            'name'=>['required','unique:attendants'],
            'phone'=>['required','unique:attendants']
            ]);
            attendant::create([
                'name'=>$r['name'],
                'phone'=>$r['phone'],
                'job'=>$r['job']
                ]);
        }
        else{
            $r->validate([
            'name'=>['required','unique:attendants'],
            'phone'=>['required','unique:attendants']
            ]);
            attendant::create([
                'name'=>$r['name'],
                'phone'=>$r['phone']
                ]);

        }
        
        return redirect('sbmt_done');
    }
}

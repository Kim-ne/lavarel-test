<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;


class LangController extends Controller
{
    public $languages = ['en' => 'English', 'vi' => 'Tiếng Việt'];
    public function selectLang($lang){
        if(isset($this->languages[$lang]))
        {
            // tiến hành ghi sự lựa chon vào session
            session(['lang'=>$lang]);
            return redirect()->route('home');
        }
        return redirect()->route('home');
    }

}

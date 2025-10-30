<?php


namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Session;

class LanguageController extends Controller
{
    public function switchLanguage($locale)
    {
        // التأكد من أن اللغة المختارة مدعومة
        if (!in_array($locale, ['ar', 'en', 'fr'])) {
            $locale = 'ar';
        }

        // ضبط اللغة في الجلسة
        Session::put('locale', $locale);
        App::setLocale($locale);

        return redirect()->back();
    }
}

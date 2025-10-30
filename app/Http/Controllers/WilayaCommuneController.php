<?php

namespace App\Http\Controllers;

use App\Models\Wilaya;
use App\Models\Commune;
use Illuminate\Http\Request;

class WilayaCommuneController extends Controller
{

    public function getcommune($wilayaId)
    {
        // البحث عن الولاية باستخدام ID
        $wilaya = Wilaya::find($wilayaId);
    
        // التحقق من وجود الولاية
        if (!$wilaya) {
            return response()->json(['error' => 'Wilaya not found'], 404);
        }
    
        // جلب البلديات المرتبطة بالولاية
        $communes = $wilaya->communes;
    
        // إرجاع البلديات بصيغة JSON
        return response()->json($communes);
    }
    


}
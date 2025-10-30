<?php

namespace App\Http\Controllers;
use App\Models\User;

use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function __construct()
    {
      $this->middleware('role:admin');
    }
    public function index()
    {

      $users = User::all();  
      
      return view('admin.users.index', compact('users'));
    }

  
    public function approveReceipt($id)
    {
        $user = User::findOrFail($id);
        $user->receipt_status = 'approved';
        $user->save();
    
        return redirect()->back()->with('success', 'تمت الموافقة على الوصل.');
    }
    
    public function rejectReceipt($id)
    {
        $user = User::findOrFail($id);
        $user->receipt_status = 'rejected';
        $user->save();
    
        return redirect()->back()->with('error', 'تم رفض الوصل.');
    }
    public function pendingReceipt($id)
    {
        $user = User::findOrFail($id);
        $user->receipt_status = 'pending';
        $user->save();
    
        return redirect()->back()->with('success', 'تم إرجاع الوصل إلى "معلق".');
    }    
   

    //
}

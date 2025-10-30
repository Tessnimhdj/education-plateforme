<?php 

namespace App\Http\Controllers; 

use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth; 
use App\Models\Subscription;
use App\Models\User; 

class SubscriptionController extends Controller
{
    
    public function index()
    {
        $subscriptions = Subscription::all();
        return view('subscriptions.index', compact('subscriptions'));
    }

    public function subscribe($id)
    {
        $subscription = Subscription::findOrFail($id);
        return view('subscriptions.subscribe', compact('subscription'));
    }

    public function upload(Request $request)
    {
        $request->validate([
            'receipt' => 'image|mimes:jpg,png|max:10000'
        ]);

        $name = time() .'.'. $request->receipt->getClientOriginalExtension();
        $path = $request->receipt->storeAs('receipts', $name, 'public');
        $user = User::find(auth()->user()->id);
        $user->receipt_path = $path;
        $user->save();

        return back()->with('success', 'تم رفع الوصل');
    }
}

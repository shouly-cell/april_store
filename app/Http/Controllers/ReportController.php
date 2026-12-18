<?php
namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\Order;
use App\Models\PaymentSubmission;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Support\Facades\DB;

class ReportController extends Controller
{
    public function index()
    {
        abort_unless(auth()->user()?->is_admin, 403);

        // Funnel: unique visitors reaching each step
        $steps = ['view_product', 'add_to_cart', 'begin_checkout', 'purchase'];
        $funnel = [];
        foreach ($steps as $s) {
            $funnel[$s] = Event::where('event_name', $s)->distinct()->count('session_id');
        }

        // Q: Which products are viewed most but not bought?
        $viewed = Event::where('event_name', 'view_product')
            ->select(DB::raw("JSON_UNQUOTE(JSON_EXTRACT(properties,'$.product_name')) as name"), DB::raw('COUNT(*) as total'))
            ->groupBy('name')->orderByDesc('total')->limit(5)->get();

        $carted = Event::where('event_name', 'add_to_cart')
            ->select(DB::raw("JSON_UNQUOTE(JSON_EXTRACT(properties,'$.product_name')) as name"), DB::raw('COUNT(*) as total'))
            ->groupBy('name')->orderByDesc('total')->limit(5)->get();

        // Q: What skin types do our visitors have?
        $skinTypes = Event::where('event_name', 'complete_skin_quiz')
            ->select(DB::raw("JSON_UNQUOTE(JSON_EXTRACT(properties,'$.skin_type')) as skin_type"), DB::raw('COUNT(*) as total'))
            ->groupBy('skin_type')->get();

        // Q: Does the quiz increase conversion?
        $quizVisitors  = Event::where('event_name', 'complete_skin_quiz')->distinct()->pluck('session_id');
        $quizBuyers    = Event::where('event_name', 'purchase')->whereIn('session_id', $quizVisitors)->distinct()->count('session_id');
        $quizRate      = $quizVisitors->count() ? round($quizBuyers / $quizVisitors->count() * 100, 1) : 0;
        $allVisitors   = Event::distinct()->count('session_id');
        $allBuyers     = $funnel['purchase'];
        $overallRate   = $allVisitors ? round($allBuyers / $allVisitors * 100, 1) : 0;

        return view('admin.report', [
            'funnel'      => $funnel,
            'viewed'      => $viewed,
            'carted'      => $carted,
            'skinTypes'   => $skinTypes,
            'quizRate'    => $quizRate,
            'overallRate' => $overallRate,
            'revenue'     => Order::sum('total'),
            'orderCount'  => Order::count(),
            'recent'      => Order::with('user')->latest()->take(8)->get(),
            'pendingPayments' => PaymentSubmission::with('user')->where('status', 'pending')->latest()->get(),
            'categories'  => Category::orderBy('name')->get(),
            'products'    => Product::with('category')->latest()->get(),
        ]);
    }
}

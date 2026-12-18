<?php
namespace App\Http\Controllers;

use App\Models\Product;
use App\Services\EventTracker;
use Illuminate\Http\Request;

class QuizController extends Controller
{
    public function show()
    {
        return view('quiz', ['products' => null, 'skinType' => null]);
    }

    public function result(Request $request)
    {
        $data = $request->validate([
            'skin_type' => 'required|in:oily,dry,combination,sensitive',
            'concern'   => 'required|in:acne,aging,dark_spots,dryness',
        ]);

        if (auth()->check()) {
            auth()->user()->update(['skin_type' => $data['skin_type']]);
        }

        EventTracker::track('complete_skin_quiz', $data);

        $products = Product::with('category')
            ->whereIn('skin_type', [$data['skin_type'], 'all'])
            ->take(6)->get();

        return view('quiz', ['products' => $products, 'skinType' => $data['skin_type']]);
    }
}

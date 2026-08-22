<?php

namespace App\Http\Controllers;

use App\Models\Review;
use Illuminate\Http\Request;

class ReviewController extends Controller
{
    public function index(Request $request)
    {
        $filter = $request->input('filter', 'all');
        $sort = $request->input('sort', 'rating_desc');

        $reviews = Review::query()
            ->when($filter !== 'all', function ($query) use ($filter) {
                $query->where('rating', $filter);
            })
            ->when($sort === 'rating_desc', function ($query) {
                $query->orderBy('rating', 'desc');
            }, function ($query) {
                $query->orderBy('rating', 'asc');
            })
            ->orderBy('created_at', 'desc')
            ->paginate(12)
            ->withQueryString();

        $counts = Review::query()
            ->selectRaw('rating, COUNT(*) as count')
            ->groupBy('rating')
            ->pluck('count', 'rating');

        $total = Review::count();
        $average = $total ? round(Review::avg('rating'), 2) : 0;

        return view('reviews', [
            'reviews' => $reviews,
            'counts' => $counts,
            'totalReviews' => $total,
            'averageRating' => $average,
            'filter' => $filter,
            'sort' => $sort,
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['nullable', 'email', 'max:255'],
            'rating' => ['required', 'integer', 'between:1,5'],
            'message' => ['required', 'string', 'max:1000'],
        ]);

        Review::create($validated);

        return response()->json(['status' => 'success', 'msg' => 'Review submitted successfully.']);
    }
}

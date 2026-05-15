<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Portfolio;

class PortfolioController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'title'     => 'required|string',
            'file_path' => 'required|string',
            'file_type' => 'required|string',
        ]);
        $portfolio = Portfolio::create([
            'user_id'   => auth()->id(),
            'title'     => $request->title,
            'file_path' => $request->file_path,
            'file_type' => $request->file_type,
        ]);
        return response()->json($portfolio,201);
    }
    public function index()
    {
        $portfolios = Portfolio::where('user_id', auth()->id())->get();
        return response()->json($portfolios);
    }
    public function destroy(Portfolio $portfolio)
    {
        $portfolio->delete();
        return response()->json(['message' => 'portfolio supprimé']);
    }
}

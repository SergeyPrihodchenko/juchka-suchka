<?php

namespace App\Http\Controllers;

use App\Models\Dog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SearchController extends Controller
{
    public function search(Request $request)
    {
        $query = $request->get('q');
        $myDog = Auth::user()->dog ?? null;
        
        $dogs = Dog::where('is_active', true)
            ->where(function($q) use ($query) {
                $q->where('name', 'like', "%{$query}%")
                  ->orWhere('breed', 'like', "%{$query}%")
                  ->orWhere('city', 'like', "%{$query}%")
                  ->orWhere('description', 'like', "%{$query}%");
            });
        
        if ($myDog) {
            $dogs->where('id', '!=', $myDog->id);
        }
        
        $dogs = $dogs->paginate(12);
        
        if ($request->ajax()) {
            return view('dogs.partials.search_results', compact('dogs'))->render();
        }
        
        return view('dogs.search', compact('dogs', 'query'));
    }
    
    public function advancedSearch(Request $request)
    {
        $myDog = Auth::user()->dog;
        
        $query = Dog::where('is_active', true);
        
        if ($myDog) {
            $query->where('id', '!=', $myDog->id);
        }
        
        // Расширенные фильтры
        if ($request->filled('name')) {
            $query->where('name', 'like', "%{$request->name}%");
        }
        
        if ($request->filled('breed')) {
            $query->where('breed', $request->breed);
        }
        
        if ($request->filled('city')) {
            $query->where('city', 'like', "%{$request->city}%");
        }
        
        if ($request->filled('gender')) {
            $query->where('gender', $request->gender);
        }
        
        if ($request->filled('weight_min')) {
            $query->where('weight', '>=', $request->weight_min);
        }
        
        if ($request->filled('weight_max')) {
            $query->where('weight', '<=', $request->weight_max);
        }
        
        if ($request->filled('has_vaccinations')) {
            $query->where('has_vaccinations', true);
        }
        
        if ($request->filled('has_chip')) {
            $query->where('has_chip', true);
        }
        
        // Возраст
        if ($request->filled('age_min')) {
            $query->whereRaw('YEAR(birth_date) <= ?', [date('Y') - $request->age_min]);
        }
        
        if ($request->filled('age_max')) {
            $query->whereRaw('YEAR(birth_date) >= ?', [date('Y') - $request->age_max]);
        }
        
        $dogs = $query->paginate(12)->withQueryString();
        
        // Список пород для фильтра
        $breeds = Dog::where('is_active', true)->distinct()->pluck('breed');
        $cities = Dog::where('is_active', true)->distinct()->pluck('city');
        
        return view('dogs.advanced-search', compact('dogs', 'breeds', 'cities'));
    }
}
<?php

namespace App\Http\Controllers;

use App\Models\Laptop;
use Illuminate\Http\Request;

class LaptopController extends Controller
{
    public function index(Request $request)
    {
        $search = trim((string) $request->query('q', ''));

        $query = Laptop::query();

        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('merek', 'like', "%{$search}%")
                  ->orWhere('model', 'like', "%{$search}%");

                if (is_numeric($search)) {
                    $q->orWhere('id_dataset', (int) $search);
                }
            });
        }

        $paginator = $query
            ->orderBy('id_laptop', 'asc')
            ->paginate(15)
            ->withQueryString();

        $totalLaptop = Laptop::query()->count();

        return view('laptop.index', [
            'totalLaptop' => $totalLaptop,
            'search'      => $search,
            'paginator'   => $paginator,
        ]);
    }
}

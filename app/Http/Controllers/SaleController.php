<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Sale;

class SaleController extends Controller
{
    public function index()
    {
        $sales = Sale::all();
        return view('sales')->with('sales',$sales);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('create_sale');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $sale = new Sale();
        $sale->name = $request->test;
        $sale->save();
        return redirect()->route('sales.index');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {     
        $sale = Sale::find($id);
        return view('edit_sales')->with('sale', $sale);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
    
        $sale = Sale::find($id);
        $sale->name = $request->test;
        $sale->save();
        return redirect()->route('sales.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
    
        $sale = Sale::find($id);
        $sale->delete();
        return redirect()->route('sales.index');
    }
}

<?php

namespace App\Http\Controllers;

use App\Models\Business_type;
use App\Models\Business_detail;
use Illuminate\Http\Request;

class BusinessDetailController extends Controller
{
    public function index()
        {
            $businessTypes = Business_type::all();
            $businesses = Business_detail::selectRaw("
                            name,
                            business_types_id,
                            images,
                            ST_Y(location::geometry) as lat,
                            ST_X(location::geometry) as lng
                        ")->get();

            return view('dashboard', compact('businessTypes','businesses'));
        }

    

    public function store(Request $request)
    {
        $request->validate([
            'business_type_id' => 'required|',
            'name' => 'required|string|max:255',
            'image' => 'nullable',
            'lat' => 'required|numeric',
            'lng' => 'required|numeric',
        ]);



        $imagePath = null;

        if ($request->hasFile('image')) {

            $imagePath = $request
                ->file('image')
                ->store('businesses', 'public');

        }

        $businessDetail = new Business_detail();
        $businessDetail->business_types_id = $request->input('business_type_id');
        $businessDetail->name = $request->input('name');
        //$businessDetail->images = $request->input('image');
        $businessDetail->images = $imagePath;
        $businessDetail->location = new \MatanYadaev\EloquentSpatial\Objects\Point(
            $request->input('lat'),
            $request->input('lng')
        );
        $businessDetail->save();

        return redirect()->route('dashboard')->with('success', 'Saved successfully');

       // return response()->json(['message' => 'Business detail created successfully']);
    }



     public function indexmaplibre()
        {
            $businessTypes = Business_type::all();
            $businesses = Business_detail::selectRaw("
                            name,
                            business_types_id,
                            images,
                            ST_Y(location::geometry) as lat,
                            ST_X(location::geometry) as lng
                        ")->get();

            return view('maplibre', compact('businessTypes','businesses'));
        }

    
}

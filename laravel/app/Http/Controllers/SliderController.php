<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Banner;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;

class SliderController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        try {
            $sliders = Banner::orderBy('priority')->get();
            return view('admin.sliders.index', compact('sliders'));
        } catch (\Exception $e) {
            // Log the error and show a simple error page
            \Log::error('Slider index error: ' . $e->getMessage());
            
            // Check if it's a database connection issue
            if (strpos($e->getMessage(), 'No connection') !== false) {
                return response()->view('errors.database', [], 500);
            }
            
            // Check if table doesn't exist
            if (strpos($e->getMessage(), "Base table or view not found") !== false) {
                return response()->view('errors.migration', [
                    'message' => 'Banners table not found. Please check your database setup.',
                    'migration' => 'php artisan migrate'
                ], 500);
            }
            
            // Generic error
            return response()->view('errors.generic', [
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.sliders.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'image' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
            'link_url' => 'nullable|url',
            'is_active' => 'boolean',
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        $imagePath = $request->file('image')->store('banners', 'public');

        $maxPriority = Banner::max('priority') ?? 0;

        Banner::create([
            'title' => $request->title,
            'caption' => $request->description,
            'image_path' => $imagePath,
            'link_url' => $request->link_url,
            'is_enabled' => $request->has('is_active'),
            'priority' => $maxPriority + 1,
            'from_date' => now(),
            'to_date' => null,
        ]);

        return redirect()->route('sliders.index')->with('success', 'Slider image created successfully.');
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
        $slider = Banner::findOrFail($id);
        return view('admin.sliders.edit', compact('slider'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $slider = Banner::findOrFail($id);

        $validator = Validator::make($request->all(), [
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'link_url' => 'nullable|url',
            'is_active' => 'boolean',
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        $data = [
            'title' => $request->title,
            'caption' => $request->description,
            'link_url' => $request->link_url,
            'is_enabled' => $request->has('is_active'),
        ];

        if ($request->hasFile('image')) {
            // Delete old image
            if ($slider->image_path) {
                Storage::disk('public')->delete($slider->image_path);
            }
            $data['image_path'] = $request->file('image')->store('banners', 'public');
        }

        $slider->update($data);

        return redirect()->route('sliders.index')->with('success', 'Slider image updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $slider = Banner::findOrFail($id);
        
        // Delete image
        if ($slider->image_path) {
            Storage::disk('public')->delete($slider->image_path);
        }
        
        $slider->delete();

        return redirect()->route('sliders.index')->with('success', 'Slider image deleted successfully.');
    }

    /**
     * Toggle slider status
     */
    public function toggleStatus(string $id)
    {
        $slider = Banner::findOrFail($id);
        $slider->is_enabled = !$slider->is_enabled;
        $slider->save();

        return response()->json(['success' => true, 'status' => $slider->is_enabled]);
    }

    /**
     * Update slider order
     */
    public function updateOrder(Request $request)
    {
        $order = $request->input('order');
        
        foreach ($order as $index => $id) {
            Banner::where('id', $id)->update(['priority' => $index]);
        }

        return response()->json(['success' => true]);
    }
}

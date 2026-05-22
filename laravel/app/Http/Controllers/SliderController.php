<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\SliderImage;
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
            $sliders = SliderImage::orderBy('sort_order')->get();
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
                    'message' => 'Slider images table not found. Please run the migration.',
                    'migration' => 'php artisan migrate --path=database/migrations/2026_05_22_093255_create_slider_images_table.php'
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

        $imagePath = $request->file('image')->store('sliders', 'public');

        $maxSortOrder = SliderImage::max('sort_order') ?? 0;

        SliderImage::create([
            'title' => $request->title,
            'description' => $request->description,
            'image_path' => $imagePath,
            'link_url' => $request->link_url,
            'is_active' => $request->has('is_active'),
            'sort_order' => $maxSortOrder + 1,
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
        $slider = SliderImage::findOrFail($id);
        return view('admin.sliders.edit', compact('slider'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $slider = SliderImage::findOrFail($id);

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
            'description' => $request->description,
            'link_url' => $request->link_url,
            'is_active' => $request->has('is_active'),
        ];

        if ($request->hasFile('image')) {
            // Delete old image
            if ($slider->image_path) {
                Storage::disk('public')->delete($slider->image_path);
            }
            $data['image_path'] = $request->file('image')->store('sliders', 'public');
        }

        $slider->update($data);

        return redirect()->route('sliders.index')->with('success', 'Slider image updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $slider = SliderImage::findOrFail($id);
        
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
        $slider = SliderImage::findOrFail($id);
        $slider->is_active = !$slider->is_active;
        $slider->save();

        return response()->json(['success' => true, 'status' => $slider->is_active]);
    }

    /**
     * Update slider order
     */
    public function updateOrder(Request $request)
    {
        $order = $request->input('order');
        
        foreach ($order as $index => $id) {
            SliderImage::where('id', $id)->update(['sort_order' => $index]);
        }

        return response()->json(['success' => true]);
    }
}

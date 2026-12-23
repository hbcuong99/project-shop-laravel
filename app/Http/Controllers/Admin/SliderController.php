<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Slider\CreateFormRequest;
use App\Http\Services\Slider\SliderService;
use App\Models\Slider;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class SliderController extends Controller
{
    protected $slider;

    public function __construct(SliderService $slider)
    {
        $this->slider = $slider;
    }

    public function create()
    {
        return view('admin.slider.add', [
            'title' => 'Add New Slider',
        ]);
    }

    public function store(CreateFormRequest $request)
    {
        $this->slider->insert($request->validated());

        return redirect()->back();
    }

    public function index()
    {
        return view('admin.slider.list', [
            'title' => 'List Slider',
            'sliders' => $this->slider->get(),
        ]);
    }

    public function show(Slider $slider)
    {
        return view('admin.slider.edit', [
            'title' => 'Edit Slider',
            'slider' => $slider,
        ]);
    }

    public function update(CreateFormRequest $request, Slider $slider)
    {
        $this->slider->update($request->validated(), $slider);

        return redirect('/admin/sliders/list');
    }

    public function destroy(Request $request): JsonResponse
    {
        if ($this->slider->destroy($request)) {
            return response()->json([
                'error' => false,
                'message' => 'Delete success slider',
            ]);
        }

        return response()->json(['error' => true]);
    }
}

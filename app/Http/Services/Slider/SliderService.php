<?php

namespace App\Http\Services\Slider;

use App\Models\Slider;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class SliderService
{
    /**
     * @param  array<string, mixed>  $data  Validated slider fields
     */
    public function insert(array $data): void
    {
        Slider::create($data);
        Session::flash('success', 'Add slider success');
    }

    public function get()
    {
        return Slider::orderbyDesc('id')->paginate(15);
    }

    /**
     * @param  array<string, mixed>  $data  Validated slider fields
     */
    public function update(array $data, Slider $slider): void
    {
        $slider->update($data);
        Session::flash('success', 'Update slider success');
    }

    public function destroy($request): bool
    {
        $slider = Slider::find((int) $request->input('id'));

        if ($slider === null) {
            return false;
        }

        if (Str::startsWith($slider->thumb, '/storage/uploads/')) {
            Storage::disk('public')->delete(Str::after($slider->thumb, '/storage/'));
        }

        return (bool) $slider->delete();
    }

    public function show()
    {
        return Slider::where('active', 1)->orderbyDesc('sort_by')->get();
    }
}

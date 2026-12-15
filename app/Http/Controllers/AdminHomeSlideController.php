<?php

namespace App\Http\Controllers;

use App\Models\HomeSlide;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\File;
use Illuminate\View\View;

class AdminHomeSlideController extends Controller
{
    public function index(): View
    {
        $slides = HomeSlide::orderBy('sort_order')->orderBy('id')->get();

        return view('admin.home-slides.index', compact('slides'));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validatedData($request, true);
        $data['tag'] = '';
        $data['title'] = '';
        $data['description'] = '';
        $data['art'] = null;

        if ($request->hasFile('image')) {
            $data['image_path'] = $request->file('image')->store('home-slides', 'public');
        }

        unset($data['image']);
        HomeSlide::create($data);

        return redirect()
            ->route('admin.home-slides.index')
            ->with('success', 'Slide baru berhasil ditambahkan.');
    }

    public function update(Request $request, HomeSlide $homeSlide): RedirectResponse
    {
        $data = $this->validatedData($request, false);
        $data['tag'] = '';
        $data['title'] = '';
        $data['description'] = '';
        $data['art'] = null;
        $oldImagePath = $homeSlide->image_path;

        if ($request->hasFile('image')) {
            $data['image_path'] = $request->file('image')->store('home-slides', 'public');
        } elseif ($request->boolean('remove_image')) {
            $data['image_path'] = null;
        }

        unset($data['image'], $data['remove_image']);
        $homeSlide->update($data);

        if ($oldImagePath && ($request->hasFile('image') || $request->boolean('remove_image'))) {
            Storage::disk('public')->delete($oldImagePath);
        }

        return redirect()
            ->route('admin.home-slides.index')
            ->with('success', 'Slide berhasil diperbarui.');
    }

    public function destroy(HomeSlide $homeSlide): RedirectResponse
    {
        $imagePath = $homeSlide->image_path;
        $homeSlide->delete();

        if ($imagePath) {
            Storage::disk('public')->delete($imagePath);
        }

        return redirect()
            ->route('admin.home-slides.index')
            ->with('success', 'Slide berhasil dihapus.');
    }

    private function validatedData(Request $request, bool $imageRequired): array
    {
        return $request->validate([
            'action_label' => ['nullable', 'string', 'max:40'],
            'action_url' => ['nullable', 'string', 'max:2048', Rule::when(
                filled($request->input('action_url')),
                ['regex:/^(https?:\/\/|\/(?!\/))/i']
            )],
            'sort_order' => ['required', 'integer', 'min:0', 'max:999'],
            'is_active' => ['required', 'boolean'],
            'image' => [
                $imageRequired ? 'required' : 'nullable',
                File::image()->max(4 * 1024),
            ],
            'remove_image' => ['nullable', 'boolean'],
        ]);
    }
}

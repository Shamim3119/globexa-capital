<?php

namespace App\Livewire\Website;

use App\Models\PhotoGallery;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;
use Livewire\Component;
use Livewire\WithFileUploads;
use Livewire\WithPagination;

class PhotoGalleryCrud extends Component
{
    use WithFileUploads;
    use WithPagination;

    protected $paginationTheme = 'bootstrap';

    public $photoId = null;
    public $image = null;
    public $existingImage = null;

    public $title = '';
    public $description = '';
    public $sort_order = 0;
    public $is_active = true;

    public $search = '';
    public $updateMode = false;

    public function mount()
    {
        Gate::authorize('manage-client-passwords');
    }

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function resetInputFields()
    {
        $this->reset([
            'photoId',
            'image',
            'existingImage',
            'title',
            'description',
        ]);

        $this->sort_order = 0;
        $this->is_active = true;
        $this->updateMode = false;

        $this->resetValidation();
    }

    public function cancel()
    {
        Gate::authorize('manage-client-passwords');

        $this->resetInputFields();
    }

    public function edit($id)
    {
        Gate::authorize('manage-client-passwords');

        $photo = PhotoGallery::findOrFail($id);

        $this->photoId = $photo->id;
        $this->title = $photo->title;
        $this->description = $photo->description ?? '';
        $this->sort_order = $photo->sort_order;
        $this->is_active = (bool) $photo->is_active;

        $this->existingImage = $photo->image;
        $this->image = null;
        $this->updateMode = true;

        $this->resetValidation();
    }

    public function save()
    {
        Gate::authorize('manage-client-passwords');

        $this->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:5000'],
            'image' => [
                $this->photoId ? 'nullable' : 'required',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:5120',
            ],
            'sort_order' => ['required', 'integer', 'min:0'],
            'is_active' => ['required', 'boolean'],
        ]);

        $photo = $this->photoId
            ? PhotoGallery::findOrFail($this->photoId)
            : new PhotoGallery();

        $oldImage = $photo->exists ? $photo->image : null;
        $newImagePath = null;

        if ($this->image) {
            $newImagePath = $this->image->store(
                'photo-gallery',
                'public'
            );
        }

        try {
            $photo->title = trim($this->title);
            $photo->description = trim($this->description) ?: null;
            $photo->sort_order = (int) $this->sort_order;
            $photo->is_active = (bool) $this->is_active;

            if ($newImagePath) {
                $photo->image = $newImagePath;
            }

            $photo->save();
        } catch (\Throwable $e) {
            if ($newImagePath) {
                Storage::disk('public')->delete($newImagePath);
            }

            throw $e;
        }

        if ($newImagePath && $oldImage && $oldImage !== $newImagePath) {
            Storage::disk('public')->delete($oldImage);
        }

        $this->resetInputFields();
        $this->resetPage();

        session()->flash('success', 'Photo saved successfully.');
    }

    public function toggleStatus($id)
    {
        Gate::authorize('manage-client-passwords');

        $photo = PhotoGallery::findOrFail($id);
        $photo->is_active = !$photo->is_active;
        $photo->save();

        session()->flash('success', 'Photo status updated successfully.');
    }

    public function delete($id)
    {
        Gate::authorize('manage-client-passwords');

        $photo = PhotoGallery::findOrFail($id);
        $imagePath = $photo->image;

        $photo->delete();

        if ($imagePath) {
            Storage::disk('public')->delete($imagePath);
        }

        if ((int) $this->photoId === (int) $id) {
            $this->resetInputFields();
        }

        session()->flash('success', 'Photo deleted successfully.');
    }

    public function render()
    {
        Gate::authorize('manage-client-passwords');

        $photos = PhotoGallery::query()
            ->when($this->search, function ($query) {
                $query->where('title', 'like', '%' . $this->search . '%');
            })
            ->orderBy('sort_order')
            ->orderByDesc('id')
            ->paginate(12);

        return view('livewire.website.photo-gallery-crud', [
            'photos' => $photos,
        ])->layout('layouts.app', [
            'title' => 'Photo Gallery',
            'sub_title' => 'Website Photo Gallery Management',
        ]);
    }
}
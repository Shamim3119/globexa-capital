<?php

namespace App\Livewire\Settings;

use App\Models\ClientBanner;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Livewire\Component;
use Livewire\WithFileUploads;
use Livewire\WithPagination;

class ClientBannersCrud extends Component
{
    use WithFileUploads;
    use WithPagination;

    protected $paginationTheme = 'bootstrap';

    public $bannerId = null;

    public $image = null;
    public $existingImage = null;

    public $title = '';
    public $description = '';
    public $link_type = 'none';
    public $link = '';
    public $sort_order = 0;
    public $is_active = true;

    public $updateMode = false;

    public $search = '';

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
            'bannerId',
            'image',
            'existingImage',
            'title',
            'description',
            'link',
        ]);

        $this->link_type = 'none';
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

        $banner = ClientBanner::findOrFail($id);

        $this->bannerId = $banner->id;

        $this->title = $banner->title;
        $this->description = $banner->description ?? '';

        $this->link_type = $banner->link_type;
        $this->link = $banner->link ?? '';

        $this->sort_order = $banner->sort_order;
        $this->is_active = (bool) $banner->is_active;

        // Existing image path from database
        $this->existingImage = $banner->image;

        // Clear previous temporary upload
        $this->image = null;

        $this->updateMode = true;

        $this->resetValidation();
    }

    public function updatedLinkType()
    {
        if ($this->link_type === 'none') {
            $this->link = '';
        }
    }

    public function save()
    {
        Gate::authorize('manage-client-passwords');

        $this->validate([
            'title' => ['required', 'string', 'max:255'],

            'description' => [
                'nullable',
                'string',
                'max:5000',
            ],

            'image' => [
                $this->bannerId ? 'nullable' : 'required',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:5120',
            ],

            'link_type' => [
                'required',
                Rule::in(['internal', 'external', 'none']),
            ],

            'link' => [
                Rule::requiredIf(
                    in_array($this->link_type, ['internal', 'external'])
                ),
                'nullable',
                'string',
                'max:1000',
            ],

            'sort_order' => [
                'required',
                'integer',
                'min:0',
            ],

            'is_active' => [
                'required',
                'boolean',
            ],
        ]);

        $link = trim($this->link);

        if ($this->link_type === 'internal') {
            if (
                !str_starts_with($link, '/') ||
                str_starts_with($link, '//') ||
                str_contains($link, '\\')
            ) {
                $this->addError(
                    'link',
                    'Internal link must start with a single / character.'
                );

                return;
            }

            // Restrict navigation to supported client routes.
            $allowedRoutes = [
                '/dashboard',
                '/deposit',
                '/investment',
                '/withdraw',
                '/team',
                '/profile',
                '/transfer',
                '/p2p',
            ];

            if (!in_array($link, $allowedRoutes, true)) {
                $this->addError(
                    'link',
                    'Please select a supported internal client page.'
                );

                return;
            }
        }

        if ($this->link_type === 'external') {
            if (
                !filter_var($link, FILTER_VALIDATE_URL) ||
                strtolower((string) parse_url($link, PHP_URL_SCHEME)) !== 'https'
            ) {
                $this->addError(
                    'link',
                    'Please enter a valid HTTPS URL.'
                );

                return;
            }
        }

        if ($this->link_type === 'none') {
            $link = null;
        }

        $banner = $this->bannerId
            ? ClientBanner::findOrFail($this->bannerId)
            : new ClientBanner();

        $oldImage = $banner->exists ? $banner->image : null;

        $newImagePath = null;

        if ($this->image) {
            $newImagePath = $this->image->store(
                'banners',
                'public'
            );
        }

        try {
            $banner->title = trim($this->title);

            $banner->description = trim($this->description) ?: null;

            $banner->link_type = $this->link_type;
            $banner->link = $link;

            $banner->sort_order = (int) $this->sort_order;
            $banner->is_active = (bool) $this->is_active;

            if ($newImagePath) {
                $banner->image = $newImagePath;
            }

            $banner->save();
        } catch (\Throwable $e) {
            if ($newImagePath) {
                Storage::disk('public')->delete($newImagePath);
            }

            throw $e;
        }

        // Delete old image only after successful database save.
        if (
            $newImagePath &&
            $oldImage &&
            $oldImage !== $newImagePath
        ) {
            Storage::disk('public')->delete($oldImage);
        }

        $this->resetInputFields();
        $this->resetPage();

        session()->flash(
            'success',
            'Banner saved successfully.'
        );
    }

    public function toggleStatus($id)
    {
        Gate::authorize('manage-client-passwords');

        $banner = ClientBanner::findOrFail($id);

        $banner->is_active = !$banner->is_active;

        $banner->save();

        session()->flash(
            'success',
            'Banner status updated successfully.'
        );
    }

    public function delete($id)
    {
        Gate::authorize('manage-client-passwords');

        $banner = ClientBanner::findOrFail($id);

        $imagePath = $banner->image;

        $banner->delete();

        if ($imagePath) {
            Storage::disk('public')->delete($imagePath);
        }

        if ((int) $this->bannerId === (int) $id) {
            $this->resetInputFields();
        }

        session()->flash(
            'success',
            'Banner deleted successfully.'
        );
    }

    public function render()
    {
        Gate::authorize('manage-client-passwords');

        $banners = ClientBanner::query()
            ->when($this->search, function ($query) {
                $query->where(
                    'title',
                    'like',
                    '%' . $this->search . '%'
                );
            })
            ->orderBy('sort_order')
            ->orderByDesc('id')
            ->paginate(10);

        return view(
            'livewire.settings.client-banners-crud',
            [
                'banners' => $banners,
            ]
        )->layout('layouts.app', [
            'title' => 'Client Banners',
            'sub_title' => 'Manage Client Banners',
        ]);
    }
}
<div>

    <div class="container-fluid py-3">

        {{-- Success Message --}}
        @if(session()->has('success'))
            <div class="alert alert-success alert-dismissible fade show">
                <i class="bi bi-check-circle me-2"></i>
                {{ session('success') }}

                <button
                    type="button"
                    class="btn-close"
                    data-bs-dismiss="alert">
                </button>
            </div>
        @endif


        {{-- Add / Edit Banner --}}
        <div class="card card-primary card-outline mb-4">

            <div class="card-header">
                <h5 class="card-title mb-0">
                    <i class="bi bi-images me-2"></i>
                    {{ $updateMode ? 'Edit Client Banner' : 'Add Client Banner' }}
                </h5>
            </div>

            <div class="card-body">

                <form wire:submit.prevent="save">

                    <div class="row">

                        {{-- Image --}}
                        <div class="col-md-6 mb-3">

                            <label class="form-label fw-semibold">
                                Banner Image
                                @if(!$updateMode)
                                    <span class="text-danger">*</span>
                                @endif
                            </label>

                            <input
                                type="file"
                                wire:model="image"
                                accept="image/jpeg,image/png,image/webp"
                                class="form-control @error('image') is-invalid @enderror"
                            >

                            @error('image')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror

                            <small class="text-muted">
                                JPG, PNG or WebP. Maximum 5 MB.
                                Recommended ratio: 16:9.
                            </small>

                            <div wire:loading wire:target="image"
                                 class="text-primary mt-2">
                                Uploading image...
                            </div>

                            {{-- Banner Image Preview --}}

                            <div class="mt-3">

                                @if($image)

                                    {{-- Newly Selected Image --}}

                                    <label class="form-label fw-semibold">
                                        New Image Preview
                                    </label>

                                    <div class="border rounded p-2">

                                        <img
                                            src="{{ $image->temporaryUrl() }}"
                                            alt="New Banner Preview"
                                            class="img-fluid rounded"
                                            style="
                                                width: 100%;
                                                max-height: 250px;
                                                object-fit: contain;
                                            "
                                        >

                                    </div>

                                @elseif($existingImage)

                                    {{-- Existing Image From Database --}}

                                    <label class="form-label fw-semibold">
                                        Current Banner Image
                                    </label>

                                    <div class="border rounded p-2">

                                        <img
                                            src="{{ asset('storage/' . ltrim($existingImage, '/')) }}"
                                            alt="Current Banner Image"
                                            class="img-fluid rounded"
                                            style="
                                                width: 100%;
                                                max-height: 250px;
                                                object-fit: contain;
                                            "
                                        >

                                    </div>

                                    <div class="small text-muted mt-2">
                                        Current Image:
                                        {{ basename($existingImage) }}
                                    </div>

                                @else

                                    <div class="alert alert-light border">
                                        No image selected.
                                    </div>

                                @endif

                            </div>

                        </div>


                        <div class="col-md-6">

                            {{-- Title --}}
                            <div class="mb-3">

                                <label class="form-label fw-semibold">
                                    Banner Title
                                    <span class="text-danger">*</span>
                                </label>

                                <input
                                    type="text"
                                    wire:model="title"
                                    maxlength="255"
                                    class="form-control @error('title') is-invalid @enderror"
                                    placeholder="Enter banner title"
                                >

                                @error('title')
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                @enderror

                            </div>


                            {{-- Description --}}
                            <div class="mb-3">

                                <label class="form-label fw-semibold">
                                    Description
                                </label>

                                <textarea
                                    wire:model="description"
                                    rows="3"
                                    class="form-control @error('description') is-invalid @enderror"
                                    placeholder="Optional banner description"
                                ></textarea>

                                @error('description')
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                @enderror

                            </div>

                        </div>

                    </div>


                    <div class="row">

                        {{-- Link Type --}}
                        <div class="col-md-4 mb-3">

                            <label class="form-label fw-semibold">
                                Link Type
                            </label>

                            <select
                                wire:model.live="link_type"
                                class="form-select @error('link_type') is-invalid @enderror"
                            >
                                <option value="none">No Link</option>
                                <option value="internal">Internal Page</option>
                                <option value="external">External Website</option>
                            </select>

                            @error('link_type')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror

                        </div>


                        {{-- Link --}}
                        <div class="col-md-5 mb-3">

                            <label class="form-label fw-semibold">
                                Destination Link
                            </label>

                            @if($link_type === 'internal')

                                <select
                                    wire:model="link"
                                    class="form-select @error('link') is-invalid @enderror"
                                >
                                    <option value="">Select Client Page</option>
                                    <option value="/dashboard">Dashboard</option>
                                    <option value="/deposit">Deposit</option>
                                    <option value="/investment">Investment</option>
                                    <option value="/withdraw">Withdraw</option>
                                    <option value="/team">Team</option>
                                    <option value="/profile">Profile</option>
                                    <option value="/transfer">Transfer</option>
                                    <option value="/p2p">P2P</option>
                                </select>

                            @elseif($link_type === 'external')

                                <input
                                    type="url"
                                    wire:model="link"
                                    class="form-control @error('link') is-invalid @enderror"
                                    placeholder="https://example.com"
                                >

                            @else

                                <input
                                    type="text"
                                    class="form-control"
                                    value="No destination"
                                    disabled
                                >

                            @endif

                            @error('link')
                                <div class="text-danger small mt-1">
                                    {{ $message }}
                                </div>
                            @enderror

                        </div>


                        {{-- Sort Order --}}
                        <div class="col-md-3 mb-3">

                            <label class="form-label fw-semibold">
                                Sort Order
                            </label>

                            <input
                                type="number"
                                min="0"
                                wire:model="sort_order"
                                class="form-control @error('sort_order') is-invalid @enderror"
                            >

                            @error('sort_order')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror

                        </div>

                    </div>


                    {{-- Active --}}
                    <div class="form-check form-switch mb-4">

                        <input
                            type="checkbox"
                            class="form-check-input"
                            id="bannerActive"
                            wire:model="is_active"
                        >

                        <label
                            class="form-check-label fw-semibold"
                            for="bannerActive"
                        >
                            Active Banner
                        </label>

                        <div class="form-text">
                            Only active banners will appear in the
                            Client Web and Mobile App slider.
                        </div>

                    </div>


                    {{-- Buttons --}}
                    <div class="d-flex flex-wrap gap-2">

                        <button
                            type="submit"
                            class="btn btn-primary"
                            wire:loading.attr="disabled"
                            wire:target="save,image"
                        >

                            <span wire:loading.remove wire:target="save">
                                <i class="bi bi-save me-1"></i>
                                {{ $updateMode ? 'Update Banner' : 'Save Banner' }}
                            </span>

                            <span wire:loading wire:target="save">
                                Saving...
                            </span>

                        </button>

                        @if($updateMode)
                            <button
                                type="button"
                                class="btn btn-secondary"
                                wire:click="cancel"
                            >
                                <i class="bi bi-x-circle me-1"></i>
                                Cancel
                            </button>
                        @endif

                    </div>

                </form>

            </div>
        </div>


        {{-- Banner List --}}
        <div class="card card-secondary card-outline">

            <div class="card-header">

                <div class="d-flex flex-wrap justify-content-between align-items-center gap-2">

                    <h5 class="card-title mb-0">
                        <i class="bi bi-list-ul me-2"></i>
                        Client Banner List
                    </h5>

                    <div style="max-width:280px; width:100%;">

                        <input
                            type="search"
                            wire:model.live.debounce.400ms="search"
                            class="form-control"
                            placeholder="Search banner title..."
                        >

                    </div>

                </div>

            </div>


            <div class="card-body">

                <div class="table-responsive">

                    <table class="table table-bordered table-hover align-middle">

                        <thead>

                            <tr>
                                <th>ID</th>
                                <th>Image</th>
                                <th>Title</th>
                                <th>Link</th>
                                <th>Order</th>
                                <th>Status</th>
                                <th style="min-width:160px;">Actions</th>
                            </tr>

                        </thead>

                        <tbody>

                            @forelse($banners as $banner)

                                <tr wire:key="banner-{{ $banner->id }}">

                                    <td>
                                        {{ $banner->id }}
                                    </td>

                                    <td>
                                        <img
                                            src="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($banner->image) }}"
                                            alt="{{ $banner->title }}"
                                            class="rounded border"
                                            style="width:130px; height:75px; object-fit:cover;"
                                        >
                                    </td>

                                    <td style="min-width:180px;">

                                        <div class="fw-semibold">
                                            {{ $banner->title }}
                                        </div>

                                        @if($banner->description)
                                            <small class="text-muted">
                                                {{ \Illuminate\Support\Str::limit($banner->description, 100) }}
                                            </small>
                                        @endif

                                    </td>

                                    <td style="max-width:200px; overflow-wrap:anywhere;">

                                        <span class="badge bg-info text-dark">
                                            {{ ucfirst($banner->link_type) }}
                                        </span>

                                        <div class="small mt-1">
                                            {{ $banner->link ?: '-' }}
                                        </div>

                                    </td>

                                    <td>
                                        {{ $banner->sort_order }}
                                    </td>

                                    <td>

                                        @if($banner->is_active)

                                            <span class="badge bg-success">
                                                Active
                                            </span>

                                        @else

                                            <span class="badge bg-secondary">
                                                Inactive
                                            </span>

                                        @endif

                                    </td>

                                    <td>

                                        <div class="d-flex flex-wrap gap-1">

                                            {{-- Edit --}}
                                            <button
                                                type="button"
                                                class="btn btn-sm btn-primary"
                                                wire:click="edit({{ $banner->id }})"
                                                title="Edit"
                                            >
                                                <i class="bi bi-pencil-square"></i>
                                            </button>


                                            {{-- Toggle Status --}}
                                            <button
                                                type="button"
                                                class="btn btn-sm {{ $banner->is_active ? 'btn-warning' : 'btn-success' }}"
                                                wire:click="toggleStatus({{ $banner->id }})"
                                                title="{{ $banner->is_active ? 'Deactivate' : 'Activate' }}"
                                            >
                                                <i class="bi {{ $banner->is_active ? 'bi-pause-circle' : 'bi-play-circle' }}"></i>
                                            </button>


                                            {{-- Delete --}}
                                            <button
                                                type="button"
                                                class="btn btn-sm btn-danger"
                                                wire:click="delete({{ $banner->id }})"
                                                wire:confirm="Are you sure you want to delete this banner?"
                                                title="Delete"
                                            >
                                                <i class="bi bi-trash"></i>
                                            </button>

                                        </div>

                                    </td>

                                </tr>

                            @empty

                                <tr>
                                    <td
                                        colspan="7"
                                        class="text-center text-muted py-4"
                                    >
                                        No banners found.
                                    </td>
                                </tr>

                            @endforelse

                        </tbody>

                    </table>

                </div>


                {{-- Pagination --}}
                <div class="mt-3">
                    {{ $banners->links() }}
                </div>

            </div>

        </div>

    </div>

</div>
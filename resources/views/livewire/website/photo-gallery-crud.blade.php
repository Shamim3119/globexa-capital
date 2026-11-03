<div class="container-fluid py-3">

    @if(session()->has('success'))
        <div class="alert alert-success alert-dismissible fade show">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="card card-primary card-outline mb-4">
        <div class="card-header">
            <h5 class="mb-0">
                <i class="bi bi-images me-2"></i>
                {{ $updateMode ? 'Edit Photo' : 'Upload Photo' }}
            </h5>
        </div>

        <div class="card-body">
            <form wire:submit.prevent="save">

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-semibold">
                            Photo Image
                            @unless($updateMode)
                                <span class="text-danger">*</span>
                            @endunless
                        </label>

                        <input
                            type="file"
                            wire:model="image"
                            accept="image/jpeg,image/png,image/webp"
                            class="form-control @error('image') is-invalid @enderror"
                        >

                        @error('image')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror

                        <small class="text-muted">
                            JPG, PNG, WebP — Maximum 5 MB.
                        </small>

                        <div wire:loading wire:target="image" class="text-primary mt-2">
                            Uploading...
                        </div>

                        <div class="mt-3">
                            @if($image)
                                <img
                                    src="{{ $image->temporaryUrl() }}"
                                    alt="New photo preview"
                                    class="img-fluid rounded border"
                                    style="max-height:250px; width:100%; object-fit:contain;"
                                >
                            @elseif($existingImage)
                                <img
                                    src="{{ asset('storage/' . ltrim($existingImage, '/')) }}"
                                    alt="Current photo"
                                    class="img-fluid rounded border"
                                    style="max-height:250px; width:100%; object-fit:contain;"
                                >
                                <div class="small text-muted mt-2">
                                    Current: {{ basename($existingImage) }}
                                </div>
                            @endif
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Photo Title *</label>
                            <input
                                type="text"
                                wire:model="title"
                                maxlength="255"
                                class="form-control @error('title') is-invalid @enderror"
                                placeholder="Enter photo title"
                            >
                            @error('title')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Description</label>
                            <textarea
                                wire:model="description"
                                rows="4"
                                class="form-control @error('description') is-invalid @enderror"
                                placeholder="Optional photo description"
                            ></textarea>
                            @error('description')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-semibold">Sort Order</label>
                                <input
                                    type="number"
                                    min="0"
                                    wire:model="sort_order"
                                    class="form-control @error('sort_order') is-invalid @enderror"
                                >
                                @error('sort_order')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label d-block fw-semibold">Visibility</label>
                                <div class="form-check form-switch mt-2">
                                    <input
                                        type="checkbox"
                                        id="galleryActive"
                                        wire:model="is_active"
                                        class="form-check-input"
                                    >
                                    <label class="form-check-label" for="galleryActive">
                                        Active / Public
                                    </label>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="d-flex gap-2">
                    <button
                        type="submit"
                        class="btn btn-primary"
                        wire:loading.attr="disabled"
                        wire:target="save,image"
                    >
                        <i class="bi bi-save me-1"></i>
                        {{ $updateMode ? 'Update Photo' : 'Save Photo' }}
                    </button>

                    @if($updateMode)
                        <button
                            type="button"
                            class="btn btn-secondary"
                            wire:click="cancel"
                        >
                            Cancel
                        </button>
                    @endif
                </div>

            </form>
        </div>
    </div>

    <div class="card card-secondary card-outline">
        <div class="card-header">
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2">
                <h5 class="mb-0">
                    <i class="bi bi-grid-3x3-gap me-2"></i>
                    Photo Gallery
                </h5>

                <input
                    type="search"
                    wire:model.live.debounce.400ms="search"
                    class="form-control"
                    placeholder="Search photo title..."
                    style="max-width:280px;"
                >
            </div>
        </div>

        <div class="card-body">
            <div class="row g-3">

                @forelse($photos as $photo)
                    <div
                        class="col-12 col-sm-6 col-lg-4 col-xl-3"
                        wire:key="photo-{{ $photo->id }}"
                    >
                        <div class="card h-100">

                            <img
                                src="{{ asset('storage/' . ltrim($photo->image, '/')) }}"
                                class="card-img-top"
                                alt="{{ $photo->title }}"
                                style="height:190px; object-fit:cover;"
                            >

                            <div class="card-body">
                                <h6 class="card-title">
                                    {{ $photo->title }}
                                </h6>

                                @if($photo->description)
                                    <p class="small text-muted">
                                        {{ \Illuminate\Support\Str::limit($photo->description, 100) }}
                                    </p>
                                @endif

                                <div class="mb-2">
                                    <span class="badge bg-info text-dark">
                                        Order: {{ $photo->sort_order }}
                                    </span>

                                    @if($photo->is_active)
                                        <span class="badge bg-success">Active</span>
                                    @else
                                        <span class="badge bg-secondary">Inactive</span>
                                    @endif
                                </div>
                            </div>

                            <div class="card-footer d-flex gap-2">
                                <button
                                    type="button"
                                    class="btn btn-sm btn-primary"
                                    wire:click="edit({{ $photo->id }})"
                                    title="Edit"
                                >
                                    <i class="bi bi-pencil-square"></i>
                                </button>

                                <button
                                    type="button"
                                    class="btn btn-sm {{ $photo->is_active ? 'btn-warning' : 'btn-success' }}"
                                    wire:click="toggleStatus({{ $photo->id }})"
                                    title="{{ $photo->is_active ? 'Deactivate' : 'Activate' }}"
                                >
                                    <i class="bi {{ $photo->is_active ? 'bi-pause-circle' : 'bi-play-circle' }}"></i>
                                </button>

                                <button
                                    type="button"
                                    class="btn btn-sm btn-danger"
                                    wire:click="delete({{ $photo->id }})"
                                    wire:confirm="Delete this photo permanently?"
                                    title="Delete"
                                >
                                    <i class="bi bi-trash"></i>
                                </button>
                            </div>

                        </div>
                    </div>
                @empty
                    <div class="col-12 text-center text-muted py-5">
                        No photos uploaded yet.
                    </div>
                @endforelse

            </div>

            <div class="mt-4">
                {{ $photos->links() }}
            </div>
        </div>
    </div>

</div>
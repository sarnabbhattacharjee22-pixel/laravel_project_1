@extends('backend.layout')

@section('backend_content')
<div class="py-4">
  {{-- Page Header --}}
  <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-2">
    <div>
      <h4 class="fw-bold mb-1">Create Product</h4>
      <p class="text-muted mb-0">Add a new product, set pricing, and manage availability.</p>
    </div>
    <a href="{{ route('admin.product.index') }}" class="btn btn-outline-secondary">
      <i class="bx bx-arrow-back me-1"></i> Back to Products
    </a>
  </div>

  <form action="{{ route('admin.product.store') }}" method="POST" enctype="multipart/form-data" id="productForm">
    @csrf

    <div class="row g-4">
      {{-- Left Column: Core Info & Details --}}
      <div class="col-lg-8">
        <div class="card border-0 shadow-sm mb-4">
          <div class="card-header bg-transparent border-bottom py-3">
            <h5 class="card-title mb-0 fw-semibold">
              <i class="bx bx-package text-primary me-1"></i> Product Information
            </h5>
          </div>
          <div class="card-body pt-4">
            <div class="row g-3">
              {{-- Title --}}
              <div class="col-md-6">
                <label for="title" class="form-label fw-medium">
                  Title <span class="text-danger">*</span>
                </label>
                <input
                  type="text"
                  id="title"
                  name="title"
                  value="{{ old('title') }}"
                  class="form-control @error('title') is-invalid @enderror"
                  placeholder="e.g., Wireless Noise-Cancelling Headphones"
                  required
                />
                @error('title')
                  <div class="invalid-feedback">{{ $message }}</div>
                @enderror
              </div>

              {{-- Slug --}}
              <div class="col-md-6">
                <label for="slug" class="form-label fw-medium">
                  Slug <span class="text-danger">*</span>
                </label>
                <div class="input-group">
                  <span class="input-group-text text-muted">/product/</span>
                  <input
                    type="text"
                    id="slug"
                    name="slug"
                    value="{{ old('slug') }}"
                    class="form-control @error('slug') is-invalid @enderror"
                    placeholder="wireless-noise-cancelling-headphones"
                    required
                  />
                  @error('slug')
                    <div class="invalid-feedback">{{ $message }}</div>
                  @enderror
                </div>
                <small class="text-muted">Auto-generated from title; editable if needed.</small>
              </div>

              {{-- Category --}}
              <div class="col-12">
                <label for="category_id" class="form-label fw-medium">
                  Category <span class="text-danger">*</span>
                </label>
<select
  id="category_id"
  name="category_id"
  class="form-select @error('category_id') is-invalid @enderror"
  required
>
  <option value="" disabled {{ old('category_id') ? '' : 'selected' }}>Select a category</option>
  @foreach ($categories ?? [] as $category)
    @php
      $label = $category->category_name ?: $category->sub_category_name;
    @endphp
    @if ($label)
      <option value="{{ $category->id }}" {{ (string) old('category_id') === (string) $category->id ? 'selected' : '' }}>
        {{ $label }}
      </option>
    @endif
  @endforeach
</select>


                @error('category_id')
                  <div class="invalid-feedback">{{ $message }}</div>
                @enderror
              </div>

              {{-- Details --}}
              <div class="col-12">
                <label for="details" class="form-label fw-medium">Details</label>
                <textarea
                  id="details"
                  name="details"
                  rows="6"
                  class="form-control @error('details') is-invalid @enderror"
                  placeholder="Write product features, specifications, or description..."
                >{{ old('details') }}</textarea>
                @error('details')
                  <div class="invalid-feedback">{{ $message }}</div>
                @enderror
              </div>
            </div>
          </div>
        </div>

        {{-- Pricing Card --}}
        <div class="card border-0 shadow-sm">
          <div class="card-header bg-transparent border-bottom py-3">
            <h5 class="card-title mb-0 fw-semibold">
              <i class="bx bx-purchase-tag text-primary me-1"></i> Pricing
            </h5>
          </div>
          <div class="card-body pt-4">
            <div class="row g-3">
              <div class="col-sm-6">
                <label for="price" class="form-label fw-medium">
                  Regular Price <span class="text-danger">*</span>
                </label>
                <div class="input-group">
                  <span class="input-group-text">$</span>
                  <input
                    type="text"
                    id="price"
                    name="price"
                    value="{{ old('price') }}"
                    class="form-control @error('price') is-invalid @enderror"
                    placeholder="0.00"
                    required
                  />
                  @error('price')
                    <div class="invalid-feedback">{{ $message }}</div>
                  @enderror
                </div>
              </div>

              <div class="col-sm-6">
                <label for="offer_price" class="form-label fw-medium">Offer Price</label>
                <div class="input-group">
                  <span class="input-group-text">$</span>
                  <input
                    type="text"
                    id="offer_price"
                    name="offer_price"
                    value="{{ old('offer_price') }}"
                    class="form-control @error('offer_price') is-invalid @enderror"
                    placeholder="Optional discount price"
                  />
                  @error('offer_price')
                    <div class="invalid-feedback">{{ $message }}</div>
                  @enderror
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>

      {{-- Right Column: Image, Status Toggles & Submit --}}
      <div class="col-lg-4">
        {{-- Product Image Card --}}
        <div class="card border-0 shadow-sm mb-4">
          <div class="card-header bg-transparent border-bottom py-3">
            <h5 class="card-title mb-0 fw-semibold">
              <i class="bx bx-image text-primary me-1"></i> Product Image
            </h5>
          </div>
          <div class="card-body pt-4 text-center">
            <div
              class="border rounded-3 bg-light d-flex align-items-center justify-content-center mx-auto mb-3 overflow-hidden"
              style="width: 100%; max-width: 260px; height: 200px;"
            >
              <img
                id="imagePreview"
                src=""
                alt="Selected product preview"
                class="w-100 h-100 object-fit-cover d-none"
              />
              <div id="imagePlaceholder" class="text-muted p-3">
                <i class="bx bx-cloud-upload fs-1 d-block mb-1"></i>
                <small>No image selected</small>
              </div>
            </div>

            <input
              type="file"
              id="image"
              name="image"
              accept="image/*"
              class="form-control @error('image') is-invalid @enderror"
            />
            <small class="text-muted d-block mt-2">JPG, PNG, or WEBP recommended.</small>
            @error('image')
              <div class="invalid-feedback d-block">{{ $message }}</div>
            @enderror
          </div>
        </div>

        {{-- Status Card --}}
        <div class="card border-0 shadow-sm mb-4">
          <div class="card-header bg-transparent border-bottom py-3">
            <h5 class="card-title mb-0 fw-semibold">
              <i class="bx bx-slider-alt text-primary me-1"></i> Status & Stock
            </h5>
          </div>
          <div class="card-body pt-4">
            {{-- Hidden inputs ensure unchecked switches send "0" --}}
            <input type="hidden" name="is_stock" value="0" />
            <div class="form-check form-switch mb-3">
              <input
                class="form-check-input"
                type="checkbox"
                role="switch"
                id="is_stock"
                name="is_stock"
                value="1"
                {{ old('is_stock', 1) ? 'checked' : '' }}
              />
              <label class="form-check-label fw-medium" for="is_stock">In Stock</label>
              <div class="form-text mt-0">Mark whether this item is available to buy.</div>
            </div>

            <input type="hidden" name="is_active" value="0" />
            <div class="form-check form-switch">
              <input
                class="form-check-input"
                type="checkbox"
                role="switch"
                id="is_active"
                name="is_active"
                value="1"
                {{ old('is_active', 1) ? 'checked' : '' }}
              />
              <label class="form-check-label fw-medium" for="is_active">Active / Published</label>
              <div class="form-text mt-0">Show or hide this product in the store.</div>
            </div>
          </div>
        </div>

        {{-- Submit Actions --}}
        <div class="d-grid gap-2">
          <button type="submit" class="btn btn-primary btn-lg">
            <i class="bx bx-check-circle me-1"></i> Save Product
          </button>
          <a href="{{ route('admin.product.index') }}" class="btn btn-outline-secondary">
            Cancel
          </a>
        </div>
      </div>
    </div>
  </form>
</div>
@endsection

@push('backend_scripts')
<script>
  document.addEventListener('DOMContentLoaded', function () {
    const titleInput = document.getElementById('title');
    const slugInput = document.getElementById('slug');
    const imageInput = document.getElementById('image');
    const imagePreview = document.getElementById('imagePreview');
    const imagePlaceholder = document.getElementById('imagePlaceholder');

    let slugManuallyEdited = slugInput.value.trim().length > 0;

    function slugify(text) {
      return text
        .toString()
        .toLowerCase()
        .trim()
        .replace(/[^a-z0-9\s-]/g, '')
        .replace(/\s+/g, '-')
        .replace(/-+/g, '-');
    }

    slugInput.addEventListener('input', function () {
      slugManuallyEdited = slugInput.value.trim().length > 0;
    });

    titleInput.addEventListener('input', function () {
      if (!slugManuallyEdited) {
        slugInput.value = slugify(titleInput.value);
      }
    });

    imageInput.addEventListener('change', function () {
      const file = this.files && this.files[0];
      if (!file) {
        imagePreview.src = '';
        imagePreview.classList.add('d-none');
        imagePlaceholder.classList.remove('d-none');
        return;
      }

      const reader = new FileReader();
      reader.onload = function (e) {
        imagePreview.src = e.target.result;
        imagePreview.classList.remove('d-none');
        imagePlaceholder.classList.add('d-none');
      };
      reader.readAsDataURL(file);
    });
  });
</script>
@endpush

@extends('backend.layout')

@section('backend_content')
@php
    $selectedCategoryId = old('category_id');
    $isSubcategory = filled($selectedCategoryId);
@endphp

<style>
    .category-manager {
        --category-accent: #696cff;
        --category-ink: #384152;
        --category-muted: #8592a3;
        color: var(--category-ink);
    }

    .category-manager__intro {
        background: linear-gradient(120deg, #f3f4ff 0%, #fff 72%);
        border: 1px solid #e8e9ff;
        border-radius: 1rem;
        padding: 1.5rem;
    }

    .category-manager__eyebrow {
        color: var(--category-accent);
        font-size: .75rem;
        font-weight: 700;
        letter-spacing: .12em;
        text-transform: uppercase;
    }

    .category-manager__panel {
        border: 1px solid #e7eaf0;
        border-radius: 1rem;
        box-shadow: 0 .25rem 1rem rgba(67, 89, 113, .06);
        height: 100%;
        overflow: hidden;
    }

    .category-manager__panel-header {
        align-items: center;
        background: #fff;
        border-bottom: 1px solid #eef0f4;
        display: flex;
        gap: 1rem;
        justify-content: space-between;
        padding: 1.25rem 1.5rem;
    }

    .category-manager__panel-body {
        padding: 1.5rem;
    }

    .category-manager__icon {
        align-items: center;
        background: #f0f0ff;
        border-radius: .75rem;
        color: var(--category-accent);
        display: inline-flex;
        flex: 0 0 2.75rem;
        font-size: 1.35rem;
        height: 2.75rem;
        justify-content: center;
    }

    .category-manager__tree {
        display: grid;
        gap: .75rem;
    }

    .category-manager__children {
        border-left: 1px solid #e5e7ee;
        display: grid;
        gap: .5rem;
        margin-left: 1.4rem;
        padding-left: 1.25rem;
        position: relative;
    }

    .category-manager__children::before {
        background: #e5e7ee;
        content: "";
        height: 1px;
        left: 0;
        position: absolute;
        top: .95rem;
        width: .75rem;
    }

    .category-manager__choice {
        border-radius: .75rem;
        cursor: pointer;
        display: flex;
        gap: .75rem;
        min-width: 0;
        padding: .75rem;
        transition: background-color .15s ease, box-shadow .15s ease;
    }

    .category-manager__choice > .flex-grow-1 {
        min-width: 0;
    }

    .category-manager__choice:hover {
        background: #f7f7ff;
    }

    .category-manager__radio:checked + .category-manager__choice {
        background: #f1f1ff;
        box-shadow: inset 0 0 0 1px #d8d9ff;
    }

    .category-manager__radio:focus-visible + .category-manager__choice {
        outline: 2px solid var(--category-accent);
        outline-offset: 2px;
    }

    .category-manager__empty {
        background: #f8f9fc;
        border: 1px dashed #d9deea;
        border-radius: .75rem;
        color: var(--category-muted);
        padding: 2rem 1rem;
        text-align: center;
    }

    @media (max-width: 575.98px) {
        .category-manager__intro,
        .category-manager__panel-body {
            padding: 1.125rem;
        }

        .category-manager__panel-header {
            padding: 1rem 1.125rem;
        }
    }
</style>

<main class="category-manager container-fluid py-4">
    <header class="category-manager__intro mb-4">
        <div class="d-flex align-items-center gap-3">
            <span class="category-manager__icon" aria-hidden="true">
                <i class="bx bx-category"></i>
            </span>
            <div>
                <div class="category-manager__eyebrow">Content organization</div>
                <h1 class="h3 mb-1">Categories</h1>
                <p class="mb-0 text-muted">Create categories, add subcategories, and keep everything organized.</p>
            </div>
        </div>
    </header>

    @if (session('success'))
        <div class="alert alert-success d-flex align-items-center gap-2" role="status">
            <i class="bx bx-check-circle fs-4" aria-hidden="true"></i>
            <span>{{ session('success') }}</span>
        </div>
    @endif

    <div class="row g-4 align-items-stretch">
        <section class="col-12 col-xl-5" aria-labelledby="category-entry-heading">
            <div class="category-manager__panel card">
                <div class="category-manager__panel-header">
                    <div class="d-flex align-items-center gap-3">
                        <span class="category-manager__icon" aria-hidden="true">
                            <i class="bx bx-plus"></i>
                        </span>
                        <div>
                            <h2 class="h5 mb-1" id="category-entry-heading">Add to your categories</h2>
                            <p class="small text-muted mb-0">Choose a parent or create a new category.</p>
                        </div>
                    </div>
                </div>

                <div class="category-manager__panel-body card-body">
                    <form
                        id="categoryEntryForm"
                        action="{{ $isSubcategory ? route('category.subcategories.store') : route('category.store') }}"
                        method="POST"
                        data-category-action="{{ route('category.store') }}"
                        data-subcategory-action="{{ route('category.subcategories.store') }}"
                    >
                        @csrf

                        <div class="mb-4">
                            <label for="category_id" class="form-label fw-semibold">Parent category</label>
                            <select
                                name="category_id"
                                id="category_id"
                                class="form-select"
                                @disabled($categories->isEmpty())
                            >
                                @if ($categories->isEmpty())
                                    <option value="">No categories yet - create the first</option>
                                @else
                                    <option value="">Create a top-level category</option>
                                    @foreach ($categoryOptions as $categoryOption)
                                        <option value="{{ $categoryOption['id'] }}" @selected($selectedCategoryId == $categoryOption['id'])>
                                            {{ $categoryOption['path'] }}
                                        </option>
                                    @endforeach
                                @endif
                            </select>
                            @error('category_id')
                                <div class="text-danger small mt-1">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-4">
                            <label for="categoryName" class="form-label fw-semibold" id="categoryNameLabel">
                                {{ $isSubcategory ? 'Subcategory name' : 'Category name' }}
                            </label>
                            <input
                                type="text"
                                name="{{ $isSubcategory ? 'sub_category_name' : 'category_name' }}"
                                id="categoryName"
                                class="form-control form-control-lg"
                                value="{{ $isSubcategory ? old('sub_category_name') : old('category_name', old('sub_category_name')) }}"
                                placeholder="{{ $isSubcategory ? 'Enter a subcategory name' : 'Enter a category name' }}"
                                maxlength="255"
                                required
                            >
                            @error('category_name')
                                <div class="text-danger small mt-1">{{ $message }}</div>
                            @enderror
                            @error('sub_category_name')
                                <div class="text-danger small mt-1">{{ $message }}</div>
                            @enderror
                        </div>

                        <button type="submit" class="btn btn-primary btn-lg w-100" id="categorySubmitButton">
                            <i class="bx bx-plus me-1" aria-hidden="true"></i>
                            <span>{{ $isSubcategory ? 'Create Subcategory' : 'Create Category' }}</span>
                        </button>
                    </form>
                </div>
            </div>
        </section>

        <section class="col-12 col-xl-7" aria-labelledby="category-tree-heading">
            <div class="category-manager__panel card">
                <div class="category-manager__panel-header">
                    <div class="d-flex align-items-center gap-3">
                        <span class="category-manager__icon" aria-hidden="true">
                            <i class="bx bx-git-branch"></i>
                        </span>
                        <div>
                            <h2 class="h5 mb-1" id="category-tree-heading">Category tree</h2>
                            <p class="small text-muted mb-0">Select a category or subcategory to delete it.</p>
                        </div>
                    </div>
                    <span class="badge bg-label-primary">{{ count($categoryOptions) }} {{ \Illuminate\Support\Str::plural('category', count($categoryOptions)) }}</span>
                </div>

                <div class="category-manager__panel-body card-body">
                    <form
                        id="categoryDeleteForm"
                        action="{{ route('category.destroy', 0) }}"
                        method="POST"
                        onsubmit="return confirm('Delete the selected item? Deleting a category also deletes its subcategories.')"
                    >
                        @csrf
                        @method('DELETE')

                        @if ($categories->isEmpty())
                            <div class="category-manager__empty">
                                <i class="bx bx-folder-open fs-1 d-block mb-2" aria-hidden="true"></i>
                                <h3 class="h6 text-dark">Your category tree is empty</h3>
                                <p class="small mb-0">Create your first category to see it here.</p>
                            </div>
                        @else
                            <div class="category-manager__tree">
                                @foreach ($categoryTree as $node)
                                    @include('backend.category.partials.category-tree-node', ['node' => $node])
                                @endforeach
                            </div>
                        @endif

                        <div class="d-flex align-items-center justify-content-between gap-3 mt-4">
                            <span class="small text-muted">Select an item before deleting.</span>
                            <button type="submit" class="btn btn-outline-danger" id="deleteCategoryButton" disabled>
                                <i class="bx bx-trash me-1" aria-hidden="true"></i>
                                Delete selected
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </section>
    </div>
</main>

@push('backend_scripts')
    <script>
        (() => {
            const entryForm = document.getElementById('categoryEntryForm');
            const parentSelect = document.getElementById('category_id');
            const categoryName = document.getElementById('categoryName');
            const categoryNameLabel = document.getElementById('categoryNameLabel');
            const categorySubmitButton = document.querySelector('#categorySubmitButton span');

            const updateEntryMode = () => {
                const isSubcategory = !parentSelect.disabled && parentSelect.value !== '';

                entryForm.action = isSubcategory
                    ? entryForm.dataset.subcategoryAction
                    : entryForm.dataset.categoryAction;
                categoryName.name = isSubcategory ? 'sub_category_name' : 'category_name';
                categoryNameLabel.textContent = isSubcategory ? 'Subcategory name' : 'Category name';
                categoryName.placeholder = isSubcategory
                    ? 'Enter a subcategory name'
                    : 'Enter a category name';
                categorySubmitButton.textContent = isSubcategory
                    ? 'Create Subcategory'
                    : 'Create Category';
            };

            parentSelect.addEventListener('change', updateEntryMode);
            updateEntryMode();

            const deleteForm = document.getElementById('categoryDeleteForm');
            const deleteButton = document.getElementById('deleteCategoryButton');

            deleteForm.querySelectorAll('input[name="category_selection"]').forEach((choice) => {
                choice.addEventListener('change', () => {
                    deleteForm.action = choice.dataset.deleteUrl;
                    deleteButton.disabled = false;
                });
            });
        })();
    </script>
@endpush

@endsection

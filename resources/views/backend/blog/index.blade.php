@extends('backend.layout')

@section('backend_content')
<div class="container-xxl flex-grow-1 container-p-y">
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-2">
        <div>
            <h4 class="fw-bold mb-1">Blog Management</h4>
            <p class="text-muted mb-0">Create, edit, and publish dynamic articles for your storefront blog.</p>
        </div>
        <div class="d-flex gap-2">
            @if($editing)
                <a href="{{ route('admin.blog.index') }}" class="btn btn-outline-secondary btn-sm">+ New Post</a>
            @endif
            <a href="{{ route('frontend.blog') }}" target="_blank" class="btn btn-outline-primary btn-sm">
                <i class="bx bx-link-external me-1"></i> View /blog
            </a>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="bx bx-check-circle me-1"></i> {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif
    @if($errors->any())
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <ul class="mb-0 ps-3">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="row g-4">
        {{-- Create / Edit Form --}}
        <div class="col-lg-5">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">{{ $editing ? 'Edit Blog Post' : 'Create New Blog Post' }}</h5>
                </div>
                <div class="card-body">
                    <form action="{{ route('admin.blog.save') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <input type="hidden" name="id" value="{{ $editing?->id }}">

                        <div class="mb-3">
                            <label class="form-label">TITLE *</label>
                            <input type="text" name="title" class="form-control" value="{{ old('title', $editing?->title) }}" required>
                        </div>
                        <div class="row g-2 mb-3">
                            <div class="col-md-6">
                                <label class="form-label">CATEGORY *</label>
                                <input type="text" name="category" class="form-control" value="{{ old('category', $editing?->category ?? 'Organic Food') }}" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">AUTHOR</label>
                                <input type="text" name="author_name" class="form-control" value="{{ old('author_name', $editing?->author_name ?? auth()->user()->name ?? 'Admin') }}">
                            </div>
                        </div>
                        <div class="row g-2 mb-3">
                            <div class="col-md-6">
                                <label class="form-label">URL SLUG (AUTO IF BLANK)</label>
                                <input type="text" name="slug" class="form-control" value="{{ old('slug', $editing?->slug) }}" placeholder="fresh-organic-tips">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">TAGS (COMMA-SEPARATED)</label>
                                <input type="text" name="tags_csv" class="form-control" value="{{ old('tags_csv', $editing ? implode(', ', $editing->tags ?? []) : 'Organic, Healthy, Fresh') }}">
                            </div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">COVER IMAGE UPLOAD</label>
                            <input type="file" name="featured_image_file" class="form-control mb-2" accept="image/*">
                            <input type="text" name="featured_image_url" class="form-control form-control-sm" value="{{ old('featured_image_url', $editing?->featured_image) }}" placeholder="Or image path e.g. /frontend/assets/blog-1.png">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">SHORT EXCERPT</label>
                            <textarea name="excerpt" rows="2" class="form-control">{{ old('excerpt', $editing?->excerpt) }}</textarea>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">ARTICLE CONTENT *</label>
                            <textarea name="content" rows="6" class="form-control" required>{{ old('content', $editing?->content) }}</textarea>
                        </div>
                        <div class="form-check form-switch mb-3">
                            <input class="form-check-input" type="checkbox" name="is_published" value="1" id="pubSwitch" @checked($editing ? $editing->is_published : true)>
                            <label class="form-check-label" for="pubSwitch">Published (Visible on /blog)</label>
                        </div>
                        <button type="submit" class="btn btn-primary w-100">
                            <i class="bx bx-save me-1"></i> {{ $editing ? 'Update Post' : 'Publish Post' }}
                        </button>
                    </form>
                </div>
            </div>
        </div>

        {{-- Posts Table --}}
        <div class="col-lg-7">
            <div class="card">
                <div class="card-header"><h5 class="mb-0">All Blog Posts ({{ $posts->count() }})</h5></div>
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead><tr><th>Post</th><th>Category</th><th>Views</th><th>Status</th><th>Actions</th></tr></thead>
                        <tbody>
                            @forelse($posts as $post)
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center gap-2">
                                            <img src="{{ $post->imageUrl() }}" alt="" class="rounded" style="width:46px;height:36px;object-fit:cover;">
                                            <div>
                                                <a href="{{ route('frontend.blog.show', $post->slug) }}" target="_blank" class="fw-semibold text-dark">{{ Str::limit($post->title, 42) }}</a>
                                                <div class="small text-muted">{{ ($post->published_at ?? $post->created_at)?->format('M d, Y') }}</div>
                                            </div>
                                        </div>
                                    </td>
                                    <td><span class="badge bg-label-info">{{ $post->category }}</span></td>
                                    <td>{{ $post->views_count }}</td>
                                    <td>
                                        <span class="badge bg-label-{{ $post->is_published ? 'success' : 'secondary' }}">
                                            {{ $post->is_published ? 'Published' : 'Draft' }}
                                        </span>
                                    </td>
                                    <td class="text-nowrap">
                                        <a href="{{ route('admin.blog.index', ['edit' => $post->id]) }}" class="btn btn-xs btn-outline-primary">Edit</a>
                                        <form action="{{ route('admin.blog.toggle', $post) }}" method="POST" class="d-inline">@csrf<button class="btn btn-xs btn-outline-secondary">{{ $post->is_published ? 'Hide' : 'Show' }}</button></form>
                                        <form action="{{ route('admin.blog.delete', $post) }}" method="POST" class="d-inline" onsubmit="return confirm('Delete this post?')">@csrf @method('DELETE')<button class="btn btn-xs btn-outline-danger">Del</button></form>
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="5" class="text-center text-muted py-4">No blog posts yet. Create your first post on the left.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

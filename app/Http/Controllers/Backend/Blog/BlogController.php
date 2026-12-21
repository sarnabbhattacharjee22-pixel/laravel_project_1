<?php

namespace App\Http\Controllers\Backend\Blog;

use App\Http\Controllers\Controller;
use App\Models\BlogPost;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class BlogController extends Controller
{
    public function index(Request $request)
    {
        $posts = BlogPost::latest('published_at')->latest('id')->get();
        $editing = $request->filled('edit') ? BlogPost::find($request->get('edit')) : null;

        return view('backend.blog.index', compact('posts', 'editing'));
    }

    public function save(Request $request)
    {
        $id = $request->input('id');
        $existing = $id ? BlogPost::find($id) : null;

        $data = $request->validate([
            'title' => 'required|string|max:200',
            'slug' => 'nullable|string|max:220',
            'category' => 'required|string|max:80',
            'tags_csv' => 'nullable|string|max:300',
            'author_name' => 'nullable|string|max:100',
            'excerpt' => 'nullable|string|max:500',
            'content' => 'required|string',
            'featured_image_file' => 'nullable|image|max:4096',
            'featured_image_url' => 'nullable|string|max:255',
        ]);

        $baseSlug = Str::slug($request->filled('slug') ? $request->input('slug') : $data['title']);
        $slug = $baseSlug ?: 'post-' . time();
        $suffix = 1;
        while (BlogPost::where('slug', $slug)->when($existing, fn ($q) => $q->where('id', '!=', $existing->id))->exists()) {
            $slug = $baseSlug . '-' . $suffix++;
        }

        $tags = array_values(array_filter(array_map('trim', explode(',', (string) $request->input('tags_csv', '')))));

        $imagePath = $existing?->featured_image ?: $request->input('featured_image_url') ?: '/frontend/assets/blog-1.png';
        if ($request->hasFile('featured_image_file')) {
            $imagePath = '/storage/' . $request->file('featured_image_file')->store('blog', 'public');
        } elseif ($request->filled('featured_image_url')) {
            $imagePath = trim($request->input('featured_image_url'));
        }

        $payload = [
            'title' => $data['title'],
            'slug' => $slug,
            'category' => $data['category'],
            'tags' => $tags,
            'author_name' => $request->input('author_name') ?: (auth()->user()->name ?? 'Admin'),
            'featured_image' => $imagePath,
            'excerpt' => $data['excerpt'] ?: Str::limit(strip_tags($data['content']), 140),
            'content' => $data['content'],
            'is_published' => $request->boolean('is_published', true),
            'published_at' => $existing?->published_at ?? now(),
        ];

        if ($existing) {
            $existing->update($payload);
            $msg = 'Blog post updated successfully.';
        } else {
            BlogPost::create($payload);
            $msg = 'New blog post published successfully.';
        }

        return redirect()->route('admin.blog.index')->with('success', $msg);
    }

    public function togglePublish(BlogPost $post)
    {
        $post->update(['is_published' => !$post->is_published]);
        return redirect()->route('admin.blog.index')->with('success', 'Post visibility updated.');
    }

    public function destroy(BlogPost $post)
    {
        $post->delete();
        return redirect()->route('admin.blog.index')->with('success', 'Blog post deleted.');
    }
}

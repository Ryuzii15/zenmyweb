@extends('layouts.admin')

@section('content')
<div class="header-actions">
    <h1 class="page-title">Edit News</h1>
    <a href="{{ route('admin.news.index') }}" class="btn btn-secondary">
        <i class="fas fa-arrow-left"></i> Back
    </a>
</div>

<div style="background: white; padding: 2rem; border-radius: 0.5rem;">
    <form action="{{ route('admin.news.update', $news) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        <div class="form-group">
            <label for="title" class="form-label">Title</label>
            <input type="text" name="title" id="title" class="form-control" value="{{ old('title', $news->title) }}" required>
            @error('title') <div style="color: red; font-size: 0.875rem;">{{ $message }}</div> @enderror
        </div>

        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem; margin-bottom: 1.5rem;">
            <div class="form-group" style="margin-bottom: 0;">
                <label for="category_id" class="form-label">Category</label>
                <select name="category_id" id="category_id" class="form-control" required>
                    @foreach($categories as $category)
                        <option value="{{ $category->id }}" {{ old('category_id', $news->category_id) == $category->id ? 'selected' : '' }}>{{ $category->name }}</option>
                    @endforeach
                </select>
                @error('category_id') <div style="color: red; font-size: 0.875rem;">{{ $message }}</div> @enderror
            </div>
            
            <div class="form-group" style="margin-bottom: 0;">
                <label for="status" class="form-label">Status</label>
                <select name="status" id="status" class="form-control" required>
                    <option value="draft" {{ old('status', $news->status) == 'draft' ? 'selected' : '' }}>Draft</option>
                    <option value="publish" {{ old('status', $news->status) == 'publish' ? 'selected' : '' }}>Publish</option>
                </select>
            </div>
        </div>

        <div class="form-group">
            <label for="image" class="form-label">Cover Image</label>
            @if($news->image)
                <div style="margin-bottom: 0.5rem;">
                    <img src="{{ asset('storage/' . $news->image) }}" alt="Current Image" style="width: 150px; border-radius: 4px;">
                </div>
            @endif
            <input type="file" name="image" id="image" class="form-control" accept="image/*">
            @error('image') <div style="color: red; font-size: 0.875rem;">{{ $message }}</div> @enderror
        </div>

        <div class="form-group">
            <label for="content" class="form-label">Content</label>
            <textarea name="content" id="content" class="form-control rich-text" rows="10">{{ old('content', $news->content) }}</textarea>
            @error('content') <div style="color: red; font-size: 0.875rem;">{{ $message }}</div> @enderror
        </div>

        <button type="submit" class="btn btn-primary">Update News</button>
    </form>
</div>
@endsection

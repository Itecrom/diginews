@csrf
<div class="mb-3">
    <label>Title</label>
    <input type="text" name="title" class="form-control"
        value="{{ old('title', $article->title ?? '') }}" required>
</div>

<div class="mb-3">
    <label>Category</label>
    <select name="category_id" class="form-control" required>
        @foreach($categories as $cat)
            <option value="{{ $cat->id }}"
                {{ (isset($article) && $article->category_id == $cat->id) ? 'selected' : '' }}>
                {{ $cat->name }}
            </option>
        @endforeach
    </select>
</div>

<div class="mb-3">
    <label>Content</label>
    <textarea name="content" class="form-control rich-editor" rows="8">
        {{ old('content', $article->content ?? '') }}
    </textarea>
</div>

<div class="mb-3">
    <label>Thumbnail</label>
    <input type="file" name="thumbnail" class="form-control">
    @if(isset($article) && $article->thumbnail)
        <img src="{{ asset('storage/'.$article->thumbnail) }}" width="120" class="mt-2">
    @endif
</div>

<button class="btn btn-primary">Save</button>

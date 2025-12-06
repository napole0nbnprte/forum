<h2 class="mb-4">Ask a Question</h2>

<form action="/question" method="POST">
    @csrf
    <div class="mb-3">
        <label for="title" class="form-label">Question Title</label>
        <input type="text" class="form-control" id="title" name="title" required>
    </div>
    <div class="mb-3">
        <label for="content" class="form-label">Question Content</label>
        <textarea class="form-control" id="content" name="content" rows="5" required></textarea>
    </div>
    
    <button type="submit" class="btn btn-primary">Post Question</button>
    <a href="/" class="btn btn-secondary">Cancel</a>
</form>
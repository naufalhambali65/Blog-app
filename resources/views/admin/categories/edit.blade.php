@extends('admin.layouts.main')
@section('container')
    <div class="row card shadow-sm col-lg-8">
        <div class="col">
            <form method="post" action="/admin/categories/{{ $category->slug }}" enctype="multipart/form-data">
                @method('put')
                @csrf
                <div class="mb-3 mt-3">
                    <label for="name" class="form-label">Category</label>
                    <input type="text" class="form-control @error('name') is-invalid @enderror" id="name"
                        name="name" required autofocus value="{{ old('name', $category->name) }}">
                    @error('name')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                    @enderror
                    <input type="hidden" class="form-control" id="slug" name="slug"
                        value="{{ old('slug', $category->slug) }}" required>
                </div>
                <div class="mb-3">
                    <a href="/admin/categories" class="btn btn-xs btn-primary">Back</a>
                    <button type="submit" class="btn btn-success" id="submitBtn" disabled>Save Changes</button>
                </div>
            </form>
        </div>
    </div>
@endsection
@section('js')
    <script>
        const name = document.querySelector('#name');
        const slug = document.querySelector('#slug');

        function checkSlugFilled() {
            const slug = document.querySelector('#slug');
            const submitBtn = document.querySelector('#submitBtn');

            if (slug.value.trim() !== '') {
                submitBtn.removeAttribute('disabled');
            } else {
                submitBtn.setAttribute('disabled', true);
            }
        }

        name.addEventListener('change', function() {
            if (name.value == "") {
                slug.value = "";
                return 0;
            }
            fetch('/admin/categories/createSlug?name=' + name.value)
                .then(response => response.json())
                .then(data => {
                    slug.value = data.slug;
                    checkSlugFilled();
                });
        });
    </script>
@endsection

@extends('admin.layouts.main')

@section('container')
    <div class="row">
        <div class="col-lg-8">
            <div class="card shadow-sm">
                <div class="card-body">

                    {{-- Title --}}
                    <h1 class="fw-bold mb-2">{{ $post->title }}</h1>

                    {{-- Category --}}
                    <p class="text-muted mb-3">
                        <i class="bi bi-folder-fill me-1 text-primary"></i>
                        <strong>Category:</strong> {{ $post->category->name ?? 'Uncategorized' }}
                    </p>

                    {{-- Image --}}
                    @if ($post->image)
                        <div class="mb-3 rounded overflow-hidden" style="max-height: 400px;">
                            <img src="{{ asset('storage/' . $post->image) }}" class="img-fluid w-100 object-fit-cover"
                                alt="{{ $post->title }}">
                        </div>
                    @endif

                    {{-- Action Buttons --}}
                    <div class="mb-4 d-flex gap-2">
                        <a href="/admin/posts" class="btn btn-success" title="Back to Posts">
                            <i class="bi bi-arrow-left"></i>
                        </a>
                        <a href="/admin/posts/{{ $post->slug }}/edit" class="btn btn-primary" title="Edit Post">
                            <i class="bi bi-pencil-fill"></i>
                        </a>
                        <form action="/admin/posts/{{ $post->slug }}" method="post" class="d-inline">
                            @method('delete')
                            @csrf
                            <button type="submit" class="btn btn-danger" title="Delete Post"
                                onclick="return confirm('Are you sure you want to delete this post?')">
                                <i class="bi bi-trash3-fill"></i>
                            </button>
                        </form>
                    </div>

                    {{-- Body --}}
                    <article class="fs-5 lh-base border-top pt-3">
                        {!! $post->body !!}
                    </article>

                </div>
            </div>
        </div>
    </div>
@endsection

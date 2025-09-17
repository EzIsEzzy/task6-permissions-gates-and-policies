<x-admin-layout title="Blogs">
    <x-slot name="content">
        <div class="container-xxl flex-grow-1 container-p-y">

            <div class="card mb-4">
                <h5 class="card-header">Update a Blog</h5>
                <div class="card-body">
                    <form action="{{ route('blogs.update',$blog->id) }}" method="post">
                        @csrf
                        @method('PUT')
                        {{-- Title --}}
                        <div class="form-floating mb-3">
                            <input type="text" class="form-control @error('title') is-invalid @enderror" id="title"
                                placeholder="Enter Title" name="title" value="{{ old('title', $blog->title) }}">
                            <label for="title">title</label>
                            @error('title')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Content --}}
                        <div class="form-floating mb-3">
                            <input type="text" class="form-control @error('content') is-invalid @enderror"
                                id="content" placeholder="Enter Content" name="content"
                                value="{{ old('content', $blog->content) }}">
                            <label for="content">content</label>
                            @error('content')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <button type="submit" class="btn btn-primary me-2">Save</button>
                    </form>
                </div>
            </div>
        </div>
    </x-slot>
</x-admin-layout>

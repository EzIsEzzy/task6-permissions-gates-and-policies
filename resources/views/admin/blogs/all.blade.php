<x-admin-layout title="Blogs">
    <x-slot name="content">
        <div class="container-xxl flex-grow-1 container-p-y">
            <div class="card shadow-sm">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">Blogs</h5>
                    <a class="btn btn-primary btn-sm" href="{{ route('blogs.create') }}">
                        <i class="bx bx-plus"></i> Add Blog
                    </a>
                </div>

                <div class="table-responsive">
                    <table class="table table-hover table-striped align-middle mb-0">
                        <thead>
                            <tr>
                                <th scope="col">#</th>
                                <th scope="col">Title</th>
                                <th scope="col">Content</th>
                                <th scope="col" class="text-center">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($blogs as $index => $blog)
                           
                                <tr>
                                    <td>{{ $index + 1 }}</td>
                                    <td><strong>{{ $blog->title }}</strong></td>
                                    <td>{{ $blog->content }}</td>
                                    
                                    <td class="text-center">
                                        <a href="{{ route('blogs.edit', $blog->id) }}" 
                                           class="btn btn-sm btn-warning me-1">
                                            <i class="bx bx-edit-alt"></i> Edit
                                        </a>
                                        <form action="{{ route('blogs.destroy', $blog->id) }}" 
                                              method="POST" 
                                              class="d-inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-danger"
                                                onclick="return confirm('Are you sure you want to delete this blog?')">
                                                <i class="bx bx-trash"></i> Delete
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="text-center text-muted py-4">
                                        No Blogs found.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </x-slot>
</x-admin-layout>

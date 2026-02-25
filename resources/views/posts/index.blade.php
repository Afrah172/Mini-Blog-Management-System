@extends('layouts.app')

@section('content')
    <div class="card">

        <div style="display:flex; justify-content:space-between; align-items:center;">
            <h2>Posts</h2>

            <a href="{{ route('posts.create') }}" class="btn btn-primary">
                + Add Post
            </a>
        </div>

        <table class="table">
            <thead>
                <tr>
                    <th>Title</th>
                    <th>Category</th>
                    <th>Status</th>
                    <th width="180">Actions</th>
                </tr>
            </thead>

            <tbody>
                @forelse($posts as $post)
                    <tr>
                        <td>
                            <strong>{{ $post->title }}</strong>
                        </td>

                        <td>
                            {{ $post->category->name ?? 'N/A' }}
                        </td>

                        <td>
                            @if ($post->published_at)
                                <span style="color:green; font-weight:bold;">
                                    Published
                                </span>
                            @else
                                <span style="color:#f59e0b; font-weight:bold;">
                                    Draft
                                </span>
                            @endif
                        </td>

                        <td>
                            <a href="{{ route('posts.edit', $post->id) }}" class="btn btn-secondary">
                                Edit
                            </a>

                            <form action="{{ route('posts.destroy', $post->id) }}" method="POST" style="display:inline;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger" onclick="return confirm('Delete this post?')">
                                    Delete
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4">No posts found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>

    </div>
@endsection

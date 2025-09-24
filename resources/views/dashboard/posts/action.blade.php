<div class="d-flex">
    {{-- Change Status --}}
    <form action="{{ route('admin.posts.changeStatus', $post->id) }}" method="POST" class="mr-1">
        @csrf
        @method('PATCH')
        <button type="submit" class="btn btn-sm {{ $post->status ? 'btn-warning' : 'btn-success' }}">
            {{ $post->status ? __('Unpublish') : __('Publish') }}
        </button>
    </form>

    {{-- Delete --}}
    <form action="{{ route('admin.posts.destroy', $post->id) }}" 
          method="POST" 
          onsubmit="return confirm('{{ __('Are you sure you want to delete this post?') }}')">
        @csrf
        @method('DELETE')
        <button type="submit" class="btn btn-sm btn-danger">
            <i class="fa fa-trash"></i> {{ __('Delete') }}
        </button>
    </form>
</div>

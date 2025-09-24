@if($id != 1)
<a class="btn btn-custom-edit btn-icon"
   href="{{ route('admin.admins.edit', $id) }}">
    <i class="fa fa-pencil white"></i></a>
    @if($id != auth()->id())

<a class="btn btn-danger btn-icon" onclick="delete_form(this)"
   data-href="{{ route('admin.admins.destroy', $id) }}">
    <i class="fa fa-trash white"></i></a>
    @endif
@endif

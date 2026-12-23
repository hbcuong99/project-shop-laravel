@extends('admin.main')

@section('head')
    <link rel="stylesheet" href="/template/admin/plugins/summernote/summernote-bs4.min.css">
@endsection
@section('content')
    <form action="" method="POST">
        <div class="card-body">
            <div class="form-group">
                <label>Category Name</label>
                <input type="text" name="name" value="{{ $menu->name }}" class="form-control" placeholder="Enter category name">
            </div>

            <div class="form-group">
                <label>Parent Category</label>
                <select class="form-control" name="parent_id">
                    <option value="0">Top level</option>
                    @foreach($menus as $menuParent)
                        <option value="{{ $menuParent->id }}" @selected($menu->parent_id == $menuParent->id)>{{ $menuParent->name }}</option>
                    @endforeach
                </select>
            </div>

            <div class="form-group">
                <label>Description</label>
                <textarea name="description" class="form-control">{{ $menu->description }}</textarea>
            </div>

            <div class="form-group">
                <label>Detailed Description</label>
                <textarea name="content" class="form-control">{{ $menu->content }}</textarea>
            </div>

            <div class="form-group">
                <label>Active</label>
                <div class="custom-control custom-radio">
                    <input class="custom-control-input" value="1" type="radio" id="active" name="active" {{ $menu->active == 1 ? 'checked=""' : '' }}>
                    <label for="active" class="custom-control-label">Yes</label>
                </div>
                <div class="custom-control custom-radio">
                    <input class="custom-control-input" value="0" type="radio" id="no_active" name="active" {{ $menu->active == 0 ? 'checked=""' : '' }}>
                    <label for="no_active" class="custom-control-label">No</label>
                </div>
            </div>
        </div>
        <!-- /.card-body -->

        <div class="card-footer">
            <button type="submit" class="btn btn-primary">Update Category</button>
        </div>
        @csrf
    </form>
@endsection

@section('footer')
    @include('admin.editor')
@endsection

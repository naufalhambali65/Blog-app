@extends('admin.layouts.main')
@section('container')
    <div class="card col-lg-8 px-0">
        <div class="card-header">
            <h2 class="card-title"><b>All Categories</b></h2>
            <div class="card-tools">
                <a href="/admin/categories/create" class="btn btn-sm btn-primary"><i class="fas fa-plus-circle"></i>
                    Add Category!</a>
            </div>
        </div>
        <!-- /.card-header -->
        <div class="card-body">
            <table id="dataTable" class="table table-bordered table-striped">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Name</th>
                        <th style="width: auto">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @if ($categories->count() > 0)
                        @foreach ($categories as $category)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $category->name }}</td>
                                <td>
                                    <a href="/admin/categories/{{ $category->slug }}/edit">
                                        <button class="btn btn-primary">
                                            <i class="fas fa-pencil-alt "></i>
                                        </button>
                                    </a>
                                    <form action="/admin/categories/{{ $category->slug }}" method="post" class="d-inline ">
                                        @method('delete')
                                        @csrf
                                        <button type="submit" class="btn btn-danger border-0 btn-hapus">
                                            <i class="fas fa-trash-alt"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    @else
                        <tr class="bg-light">
                            <td colspan="5" class="text-muted py-4 text-center">
                                <i class="fas fa-info-circle me-1"></i>
                                You haven't created any categories. Start by adding one!
                            </td>
                        </tr>
                    @endif
                </tbody>
            </table>
        </div>
        <!-- /.card-body -->
    </div>
@endsection
@section('js')
    <script>
        $(function() {
            $("#dataTable").DataTable({
                "responsive": true,
                "lengthChange": false,
                "autoWidth": false,
                "buttons": ["copy", "csv", "excel", "pdf", "print"]
            }).buttons().container().appendTo('#dataTable_wrapper .col-md-6:eq(0)');
        });

        $('.btn-hapus').on('click', function(e) {
            e.preventDefault();

            const form = $(this).closest('form');

            Swal.fire({
                title: 'Are you sure?',
                text: "This category will be permanently deleted.",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Yes, delete it!',
                cancelButtonText: 'Cancel'
            }).then((result) => {
                if (result.isConfirmed) {
                    form.submit();
                }
            });
        });
    </script>
@endsection

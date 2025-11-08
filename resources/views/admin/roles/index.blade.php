@extends('admin.layouts.app')

@section('title')
রোলস তালিকা
@endsection


@section('content')


<section class="content pt-4">
    <div class="container-fluid">
        <div class="row">


            <div class="col-md-12">

                <div class="card card-cyan">
                    <div class="card-header">
                        <h3 class="card-title">রোলস তালিকা</h3>
                        @can('create role')

                        <a href="{{ route('admin.roles.create') }}" class="btn btn-success float-right"><i class="fa fa-plus"> নতুন যোগ করুন</i></a>

                        @endcan

                    </div>
                    <!-- /.card-header -->
                    <div class="card-body">
                        <table id="example0" class="table table-bordered table-striped">
                            <thead>
                                <tr>
                                    <th>ক্রমিক</th>
                                    <th>নাম</th>
                                    <th>অনুমতিসমূহ</th>
                                    <th>অ্যাকশন</th>

                                </tr>
                            </thead>
                            <tbody>
                                @foreach($roles as $role)
                                @can('view role')
                                <tr>
                                    <td>{{$loop->iteration}}</td>
                                    <td>{{ $role->name }}</td>
                                    <td>
                                        @foreach($role->permissions as $permission)
                                        <span class="badge bg-primary me-1">{{ $permission->name }}</span>
                                        @endforeach
                                    </td>

                                    <td class="text-center">
                                        @can('edit role')
                                        <a href="{{ route('admin.roles.edit', $role->id) }}" class="btn btn-sm btn-primary"><i class="fa fa-edit"></i></a>
                                        @endcan
                                        @can('delete role')
                                        <form id="delete-form-{{ $role->id }}" action="{{ route('admin.roles.destroy', $role->id) }}" method="POST" style="display: none;">
                                            @csrf
                                            @method('DELETE')
                                        </form>

                                        <a href="#" class="btn btn-sm btn-danger delete-btn" data-id="{{ $role->id }}">
                                            <i class="fa fa-trash"></i>
                                        </a>
                                        @endcan
                                    </td>
                                </tr>
                                @endcan
                                @endforeach


                            </tbody>

                        </table>
                    </div>
                    <!-- /.card-body -->
                </div>

            </div>



        </div>

    </div>
</section>

@section('script')
<script>
    $(document).ready(function() {
        // Handle delete button click
        $('.delete-btn').on('click', function(e) {
            e.preventDefault(); // Prevent the default action of the link
            var itemId = $(this).data('id'); // Get the item ID

            // Show SweetAlert2 confirmation dialog
            Swal.fire({
                title: 'আপনি কি নিশ্চিত?',
                text: "আপনি কি সত্যিই এই আইটেমটি মুছে ফেলতে চান?",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: 'হ্যাঁ, মুছে ফেলুন!',
                cancelButtonText: 'না, বাতিল করুন',
                reverseButtons: true
            }).then((result) => {
                if (result.isConfirmed) {
                    // If the user clicks "Yes", submit the form to delete the item
                    $('#delete-form-' + itemId).submit();
                } else {
                    // If the user clicks "No", do nothing (alert will close)
                    Swal.fire({
                        icon: 'error',
                        title: 'মুছে ফেলা হয়নি!',
                        text: 'আপনি মুছে ফেলা বাতিল করেছেন।'
                    });
                }
            });
        });
    });
</script>
@endsection


@endsection
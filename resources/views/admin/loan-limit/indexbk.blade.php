@extends('admin.layouts.app')

@section('title')
Loan Limit List
@endsection


@section('content')

<div class="content-header">
    <div class="container-fluid">
        <div class="row mb-2">
            <div class="col-sm-6">
                <h1 class="m-0">Loan Limit List</h1>
            </div>
            <div class="col-sm-6">
                <ol class="breadcrumb float-sm-right">
                    <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Home</a></li>
                    <li class="breadcrumb-item active">Loan Limit List</li>
                </ol>
            </div>
        </div>
    </div>
</div>

<section class="content">
    <div class="container-fluid">
        <div class="row">
            @can('create loanlimit')
            <div class="col-12 mb-3 text-right">
                <a href="{{ route('admin.loan-limits.create') }}" class="btn btn-success">Add New</a>
            </div>
            @endcan

            <div class="col-md-12">

                <div class="card card-cyan">
                    <div class="card-header">
                        <h3 class="card-title">Loan Limit List</h3>
                       
                    </div>
                    <!-- /.card-header -->
                    <div class="card-body">
                        <table id="example1" class="table table-bordered table-striped">
                            <thead>
                                <tr>
                                    <th>SL NO</th>
                                    <th>Limit</th>                  
                                    <th>Status</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($data as $item)
                                @can('view loanlimit')
                                <tr>
                                    <td>{{$loop->iteration}}</td>
                                    <td>{{ $item->limit }}</td>
                                    <td class="text-center">
                                        <label class="switch">
                                            <input type="checkbox"
                                                class="status-toggle"
                                                data-id="{{ $item->id }}"
                                                {{ $item->status == 1 ? 'checked' : '' }}>
                                            <span class="slider round"></span>
                                        </label>
                                    </td>
                                    <td class="text-center">
                                        @can('edit loanlimit')
                                        <a href="{{ route('admin.loan-limits.edit',$item->id) }}" class="btn btn-sm btn-primary"><i class="fa fa-edit"></i></a>
                                        @endcan
                                        @can('delete loanlimit')
                                        <form id="delete-form-{{ $item->id }}" action="{{ route('admin.loan-limits.destroy', $item->id) }}" method="POST" style="display: none;">
                                            @csrf
                                            @method('DELETE')
                                        </form>

                                        <a href="#" class="btn btn-sm btn-danger delete-btn" data-id="{{ $item->id }}">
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
        $('.status-toggle').on('change', function() {
            let checkbox = $(this);
            let id = checkbox.data('id');
            let status = checkbox.is(':checked') ? 1 : 0;

            $.ajax({
                url: "{{ route('admin.loan-limits.status.update') }}",
                method: "POST",
                data: {
                    _token: "{{ csrf_token() }}",
                    id: id,
                    status: status
                },
                success: function(res) {
                    if (res.status == 1) {
                        // Success message using SweetAlert2
                        Swal.fire({
                            icon: 'success',
                            title: 'স্ট্যাটাস সফলভাবে অ্যাকটিভ করা হয়েছে।',
                            showConfirmButton: false,
                            timer: 1500
                        });
                    } else {
                        // Warning message using SweetAlert2
                        Swal.fire({
                            icon: 'warning',
                            title: 'স্ট্যাটাস সফলভাবে ডিঅ্যাকটিভ করা হয়েছে।',
                            showConfirmButton: false,
                            timer: 1500
                        });
                    }
                },
                error: function() {
                    // Error message using SweetAlert2
                    Swal.fire({
                        icon: 'error',
                        title: 'স্ট্যাটাস আপডেট করতে সমস্যা হয়েছে।',
                        showConfirmButton: false,
                        timer: 1500
                    });
                    checkbox.prop('checked', !status); // Rollback if the update fails
                }
            });
        });
    });
</script>
<script>
    $(document).ready(function () {
    // Handle delete button click
    $('.delete-btn').on('click', function (e) {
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
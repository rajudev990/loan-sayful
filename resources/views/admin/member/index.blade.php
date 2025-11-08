@extends('admin.layouts.app')

@section('title')
সদস্য তালিকা
@endsection


@section('content')



<section class="content pt-4">
    <div class="container-fluid">
        <div class="row">


            <div class="col-md-12">

                <div class="card card-cyan">
                    <div class="card-header">
                        <h3 class="card-title">সদস্য তালিকা</h3>
                        @can('create loan-member')

                        <a href="{{ route('admin.members.create') }}" class="btn btn-success float-right"><i class="fa fa-plus"></i> নতুন যোগ করুন</a>

                        @endcan

                    </div>
                    <!-- /.card-header -->
                    <div class="card-body">
                        <table id="example0" class="table table-bordered table-striped">
                            <thead>
                                <tr>
                                    <th>ক্রমিক</th>
                                    <th>সদস্য</th>
                                    <th>পিতা</th>
                                    <th>মাতা</th>
                                    <th>ছবি</th>
                                    <th>স্ট্যাটাস</th>
                                    <th>অ্যাকশন</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($data as $item)
                                @can('view loan-member')
                                <tr>
                                    <td>{{$item->serial}}</td>
                                    <td>
                                        <p class="mb-0">{{ $item->name }} - ({{ $item->phone }})</p>
                                        <!-- <p class="mb-0">{{ $item->address }}</p> -->

                                    </td>
                                    <td>
                                        <p class="mb-0">{{ $item->f_name }}</p>
                                    </td>
                                    <td>
                                        <p class="mb-0">{{ $item->m_name }}</p>
                                    </td>


                                    <td class="text-center">
                                        <img src="{{ Storage::url($item->image) }}" alt="" width="50" height="50" class="border border-danger rounded rounded-circle">
                                    </td>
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
                                        @can('edit loan-member')
                                        <a href="{{ route('admin.members.edit',$item->id) }}" class="btn btn-sm btn-primary"><i class="fa fa-edit"></i></a>
                                        @endcan
                                        @can('delete loan-member')
                                        <form id="delete-form-{{ $item->id }}" action="{{ route('admin.members.destroy', $item->id) }}" method="POST" style="display: none;">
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
@endsection


@section('script')
<script>
    $(document).ready(function() {
        $('.status-toggle').on('change', function() {
            let checkbox = $(this);
            let id = checkbox.data('id');
            let status = checkbox.is(':checked') ? 1 : 0;

            $.ajax({
                url: "{{ route('admin.members.status.update') }}",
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
@endsection
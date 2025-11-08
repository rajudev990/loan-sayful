@extends('admin.layouts.app')

@section('title')
ঋণের তালিকা
@endsection


@section('content')



<section class="content pt-4">
    <div class="container-fluid">
        <div class="row">
            <div class="col-md-12">
                <div class="card card-cyan">
                    <div class="card-header">
                        <h3 class="card-title">ঋণের তালিকা</h3>
                        @can('create loan')
                        <a href="{{ route('admin.loans.create') }}" class="btn btn-success float-right"><i class="fa fa-plus"> নতুন যোগ করুন</i></a>
                        @endcan

                    </div>
                    <!-- /.card-header -->
                    <div class="card-body">
                        <table id="example1" class="table table-bordered table-striped">
                            <thead>
                                <tr>
                                    <th>ক্রমিক</th>
                                    <th>সদস্যের তথ্য</th>
                                    <th>ঋণের পরিমাণ</th>
                                    <th>বাকি পরিমাণ</th>
                                    <th>স্ট্যাটাস</th>
                                    <th>অ্যাকশন</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($data as $item)
                                @can('view loan')
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>
                                        <p class="mb-0">নাম : {{$item->member->name}}</p>
                                        <p class="mb-0">ফোন : {{$item->member->phone}}</p>
                                        <p class="mb-0">
                                            <img src="{{Storage::url($item->member->image)}}" alt="" width="75" height="75">
                                        </p>

                                    </td>
                                    <td>
                                        <p class="mb-0">পরিমাণ : {{ $item->amount }} টাকা</p>
                                        <p class="mb-0">সীমা : {{ $item->loanLimit->limit }}</p>
                                        <p class="mb-0 text-success">ঋণের নাম : {{ $item->member_loan }}</p>
                                        <p class="mb-0">শতকরা হার : {{ $item->percentage->weekly }} / {{ $item->percentage->amount }}%</p>
                                        <p class="mb-0">গ্রুপ নাম : {{ $item->group->name }}</p>
                                        <p class="mb-0">লোনের তারিখ : {{ $item->loan_date }}</p>
                                        <p class="mb-0">লোনের দিন : {{ $item->loan_day }}</p>

                                    </td>
                                    <td>
                                         @php
                                            $loanAmount = $item->amount;
                                            $loanPaid = $item->loanReceive->sum('amount'); // ঋণ গ্রহণ
                                            $savings = $item->loanReceive->sum('savings_amount'); // সঞ্চয়
                                            $withdraws = $item->withdraws->sum('amount'); // উত্তোলন
                                            $savingsBalance = $savings - $withdraws;
                                            $profit = ($loanAmount * $item->percentage->amount) / 100;

                                            $total_due = $profit + $loanAmount - $loanPaid;
                                        @endphp

                                        <p class="mb-0">ঋণ পরিমান : {{ number_format($loanAmount) }} টাকা</p>
                                        <p class="mb-0">লাভ ({{$item->percentage->amount}})% : {{ number_format($profit) }} টাকা</p>
                                        <p class="mb-0">ঋণ গ্রহণ : {{ number_format($loanPaid) }} টাকা</p>
                                        <p class="mb-0 text-success">ঋণ : {{ number_format($total_due) }} টাকা</p>
                                        <p class="mb-0">সঞ্চয় : {{ number_format($savings) }} টাকা</p>
                                        <p class="mb-0">উত্তোলন : {{ number_format($withdraws) }} টাকা</p>
                                        <p class="mb-0 text-success">সঞ্চয় ব্যালেন্স : {{ number_format($savingsBalance) }} টাকা</p>
                                    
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
                                        @can('edit loan')
                                        <a href="{{ route('admin.loans.edit',$item->id) }}" class="btn btn-sm btn-primary"><i class="fa fa-edit"></i></a>
                                        @endcan
                                        @can('delete loan')
                                        <form id="delete-form-{{ $item->id }}" action="{{ route('admin.loans.destroy', $item->id) }}" method="POST" style="display: none;">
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
                url: "{{ route('admin.loans.status.update') }}",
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
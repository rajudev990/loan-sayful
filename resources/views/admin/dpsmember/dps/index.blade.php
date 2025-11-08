@extends('admin.layouts.app')

@section('title')
ডিপিএস তালিকা
@endsection


@section('content')



<section class="content pt-4">
    <div class="container-fluid">
        <div class="row">
            <div class="col-md-12">
                <div class="card card-cyan">
                    <div class="card-header">
                        <h3 class="card-title">ডিপিএস তালিকা</h3>
                        @can('create dps')
                        <a href="{{ route('admin.dps.create') }}" class="btn btn-success float-right"><i class="fa fa-plus"> নতুন যোগ করুন</i></a>
                        @endcan

                    </div>
                    <!-- /.card-header -->
                    <div class="card-body">
                        <table id="example1" class="table table-bordered table-striped">
                            <thead>
                                <tr>
                                    <th>ক্রমিক</th>
                                    <th>নাম</th>
                                    <th>মোবাইল</th>
                                    <th>ছবি</th>
                                    <th>ডিপিএস টাকা</th>
                                    <th>আদায় টাকা</th>
                                    <th>অবশিষ্ট টাকা</th>
                                    <!-- <th>স্ট্যাটাস</th> -->
                                    <th>অ্যাকশন</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($data as $item)
                                @can('view dps')
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>
                                        {{$item->member->name}}
                                    </td>
                                    <td>
                                        {{$item->member->phone}}
                                    </td>
                                    <td>
                                        @if($item->member->image)
                                        <img src="{{Storage::url($item->member->image)}}" alt="" width="55" height="55">
                                        @else
                                        <img src="{{ asset('admin/dist/img/avatar5.png') }}" alt="" width="55" height="55">
                                        @endif
                                    </td>
                                    <td>

                                        {{ number_format($item->amount) }} টাকা

                                    </td>
                                    <td>
                                        {{ number_format($item->dpsReceive?->sum('amount')) }} টাকা
                                    </td>
                                    <td>
                                        {{ number_format( $item->amount - $item->dpsReceive?->sum('amount')) }} টাকা
                                    </td>

                                    <td class="text-center">
                                        @can('view dps')
                                        <a href="javascript:void(0)"
                                            data-id="{{ $item->id }}"
                                            class="btn btn-sm btn-secondary editDpsBtn"
                                            data-toggle="modal"
                                            data-target="#editDpsModal-{{ $item->id }}">
                                            <i class="fa fa-eye"></i>
                                        </a>

                                        <!-- DPS Receive Modal -->
                                        <div class="modal fade" id="editDpsModal-{{ $item->id }}" tabindex="-1" role="dialog" aria-labelledby="editDpsModalLabel{{ $item->id }}" aria-hidden="true">
                                            <div class="modal-dialog modal-xl" role="document">
                                                <div class="modal-content">

                                                    <div class="modal-header bg-info text-white">
                                                        <h5 class="modal-title" id="editDpsModalLabel{{ $item->id }}">
                                                            {{ $item->member->name }} - {{ $item->member->phone }}
                                                        </h5>
                                                        <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                                                            <span aria-hidden="true">&times;</span>
                                                        </button>
                                                    </div>

                                                    <div class="modal-body">
                                                        @if($item->dpsReceive && $item->dpsReceive->count() > 0)
                                                        @php
                                                            $totalDeposit = $item->dpsReceive->sum('amount');
                                                            $totalSavings = $item->dpsReceive->sum('savings_amount');
                                                            $withdrawSavings = $item->withdraws->sum('amount'); 
                                                            // যদি status = withdraw হয় তাহলে এটা কাজ করবে
                                                            $remainingSavings = $totalSavings - $withdrawSavings;
                                                            $percentage = $item->percentage->percentage;
                                                            $percentageAmount = $item->amount * ($item->percentage->percentage / 100);
                                                            $savingsPercentage = $item->amount + $percentageAmount;
                                                        @endphp

                                                        <div class="table-responsive">
                                                            <table class="table table-bordered table-striped">
                                                                <thead class="bg-light">
                                                                    <tr>
                                                                        <th>ক্রমিক</th>
                                                                        <th>তারিখ</th>
                                                                        <th>আদায় টাকা</th>
                                                                        <th>সঞ্চয় টাকা</th>
                                                                        <th>স্বাক্ষর</th>
                                                                    </tr>
                                                                </thead>
                                                                <tbody>
                                                                    @foreach($item->dpsReceive as $receive)
                                                                    <tr>
                                                                        <td>{{ $loop->iteration }}</td>
                                                                        <td>{{ $receive->date }}</td>
                                                                        <td>{{ number_format($receive->amount, 2) }} টাকা</td>
                                                                        <td>{{ number_format($receive->savings_amount, 2) }} টাকা</td>
                                                                        <td>
                                                                            <span class="badge badge-secondary">{{ $receive->signature }}</span>
                                                                        </td>
                                                                    </tr>
                                                                    @endforeach
                                                                </tbody>

                                                                <!-- ✅ Footer Section -->
                                                                <tfoot class="bg-light font-weight-bold">
                                                                    <tr>
                                                                        <td colspan="2" class="text-right">মোট আদায়</td>
                                                                        <td>{{ number_format($totalDeposit, 2) }} টাকা</td>
                                                                        <td colspan="2"></td>
                                                                    </tr>
                                                                    <tr>
                                                                        <td colspan="2" class="text-right">মোট সঞ্চয়</td>
                                                                        <td>{{ number_format($totalSavings, 2) }} টাকা</td>
                                                                        <td colspan="2"></td>
                                                                    </tr>
                                                                    <tr>
                                                                        <td colspan="2" class="text-right">মোট সঞ্চয় উত্তোলন</td>
                                                                        <td>{{ number_format($withdrawSavings, 2) }} টাকা</td>
                                                                        <td colspan="2"></td>
                                                                    </tr>
                                                                    <tr>
                                                                        <td colspan="2" class="text-right">শেষ সঞ্চয় অবশিষ্ট</td>
                                                                        <td>{{ number_format($remainingSavings, 2) }} টাকা</td>
                                                                        <td colspan="2"></td>
                                                                    </tr>
                                                                    <tr>
                                                                        <td colspan="2" class="text-right">সঞ্চয়ের শতকরা হার {{ $percentage }}% (Deposit এর উপর)</td>
                                                                        <td>{{ number_format($savingsPercentage,2) }} টাকা</td>
                                                                        <td colspan="2"></td>
                                                                    </tr>
                                                                    <tr>
                                                                        <td colspan="2" class="text-right">ডিপিএস বন্ধ করা হয়েছে কিনা</td>
                                                                        <td>
                                                                            @if($item->status==2)
                                                                            <span class="badge badge-success">Yes</span>
                                                                            @else
                                                                            <span class="badge badge-danger">No</span>
                                                                            @endif
                                                                        </td>
                                                                        <td colspan="2"></td>
                                                                    </tr>
                                                                </tfoot>
                                                            </table>
                                                        </div>
                                                        @else
                                                            <p class="text-center text-muted">কোনো DPS Receive রেকর্ড পাওয়া যায়নি।</p>
                                                        @endif
                                                    </div>


                                                    <div class="modal-footer">
                                                        <button type="button" class="btn btn-secondary" data-dismiss="modal">বন্ধ করুন</button>
                                                    </div>

                                                </div>
                                            </div>
                                        </div>



                                        @endcan
                                        @can('edit dps')
                                        <a href="{{ route('admin.dps.edit',$item->id) }}" class="btn btn-sm btn-primary"><i class="fa fa-edit"></i></a>
                                        @endcan
                                        @can('delete dps')

                                        @if ($item->dpsReceive->count())
                                        @else
                                        <form id="delete-form-{{ $item->id }}" action="{{ route('admin.dps.destroy', $item->id) }}" method="POST" style="display: none;">
                                            @csrf
                                            @method('DELETE')
                                        </form>

                                        <a href="#" class="btn btn-sm btn-danger delete-btn" data-id="{{ $item->id }}">
                                            <i class="fa fa-trash"></i>
                                        </a>                                        
                                        @endif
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
                url: "{{ route('admin.dps.status.update') }}",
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


@endsection
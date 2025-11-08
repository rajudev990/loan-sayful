@extends('admin.layouts.app')

@section('title')
ডিপিএস সঞ্চয় উত্তোলন তালিকা
@endsection


@section('content')

<section class="content pt-4">
    <div class="container-fluid">
        <div class="row">

            <div class="col-md-12">

                <div class="card card-cyan">
                    <div class="card-header">
                        <h3 class="card-title">ডিপিএস সঞ্চয় উত্তোলন তালিকা</h3>
                        @can('create dps-withdrawal')
                        <a href="{{ route('admin.dps-withdrawal.create') }}" class="btn btn-success float-right"><i class="fa fa-plus"> নতুন সঞ্চয় যোগ করুন</i></a>
                        @endcan

                    </div>
                    <!-- /.card-header -->
                    <div class="card-body">

                        <div class="row">
                            <div class="form-group col-md-6">
                                <label for="member_id">সদস্য নির্বাচন করুন</label>
                                <select id="member_id" class="form-control select2">
                                    <option value="">সদস্য নির্বাচন করুন</option>
                                    @foreach($members as $member)
                                    <option value="{{ $member->id }}">{{ $member->name }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="form-group col-md-6">
                                <label for="dps_id">ডিপিএস নির্বাচন করুন</label>
                                <select id="dps_id" class="form-control select2">
                                    <option value="">প্রথমে সদস্য নির্বাচন করুন</option>
                                </select>
                            </div>

                            <div class="form-group col-md-12 text-right mt-2">
                                <button type="button" class="btn btn-info">অনুসন্ধান করুন</button>
                            </div>
                        </div>


                        <hr>

                        <table class="table table-bordered">
                            <thead>
                                <tr>
                                    <th>ক্রমিক</th>
                                    <th>সদস্য</th>
                                    <th>ডিপিএস নং</th>
                                    <th>তারিখ</th>
                                    <th>পরিমাণ</th>
                                    <th>টাকা</th>
                                    <th>সঞ্চয়</th>
                                    <th>স্বাক্ষর</th>
                                </tr>
                            </thead>
                            <tbody></tbody>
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
        $('.select2').select2();

        // সদস্য নির্বাচন করলে ডিপিএস লোড হবে
        $('#member_id').on('change', function() {
            let memberId = $(this).val();
            $('#dps_id').html('<option>লোড হচ্ছে...</option>');

            $.ajax({
                url: '/admin/get-member-dps/' + memberId,
                type: 'GET',
                success: function(res) {
                    let options = '<option value="">ডিপিএস নির্বাচন করুন</option>';
                    $.each(res, function(index, dps) {
                        options += `<option value="${dps.id}">${dps.serial}</option>`;
                    });
                    $('#dps_id').html(options);
                },
                error: function() {
                    $('#dps_id').html('<option value="">ডিপিএস লোড ব্যর্থ</option>');
                }
            });
        });

        // অনুসন্ধান বাটনে ক্লিক করলে রিপোর্ট ফেচ
        $('button.btn-info').on('click', function() {
            let dpsId = $('#dps_id').val();
            if (!dpsId) {
                alert("অনুগ্রহ করে ডিপিএস নির্বাচন করুন");
                return;
            }

            $.ajax({
                url: '/admin/get-dps-receives/' + dpsId,
                type: 'GET',
                success: function(response) {
                    let rows = '';
let dueTracker = {};

$.each(response.receives, function(index, data) {
    let dpsId = data.dps_id;
    let dpsAmount = parseFloat(data.dps?.amount || 0);
    let receivedNow = parseFloat(data.amount || 0);

    // প্রথমবার হলে initialize করে সাথে সাথে প্রথম কিস্তি বাদ দিয়ে রাখি
    if (!(dpsId in dueTracker)) {
        dueTracker[dpsId] = dpsAmount - receivedNow;
    } else {
        // পরবর্তী কিস্তিগুলোতে শুধু কমিয়ে নেই
        dueTracker[dpsId] -= receivedNow;
    }

    let dueAmount = dueTracker[dpsId];

    rows += `<tr>
        <td>${index + 1}</td>
        <td>${data.member?.name || ''}</td>
        <td>${data.dps?.serial || ''}</td>
        <td>${data.date}</td>
        <td>${receivedNow.toFixed(2)}</td>
        <td>${dueAmount.toFixed(2)}</td>
        <td>${parseFloat(data.savings_amount).toFixed(2)}</td>
        <td>${data.signature}</td>
    </tr>`;
});




                    // সারাংশ
                    rows += `<tr><td colspan="8"><hr></td></tr>`;
                    rows += `<tr><td colspan="5" class="text-end"><strong>১. মূল পরিমাণ:</strong></td><td colspan="3"><strong>${response.total_dps_amount} টাকা</strong></td></tr>`;
                    rows += `<tr><td colspan="5" class="text-end"><strong>২. লাভের হার:</strong></td><td colspan="3"><strong>${response.percentage} %</strong></td></tr>`;
                    rows += `<tr><td colspan="5" class="text-end"><strong>৩. লাভের পরিমাণ:</strong></td><td colspan="3"><strong>${response.profit} টাকা</strong></td></tr>`;
                    rows += `<tr><td colspan="5" class="text-end"><strong>৪. কিস্তির সংখ্যা:</strong></td><td colspan="3"><strong>${response.installment_limit} টি এবং প্রতি কিস্তির পরিমান ${response.perkisty}</strong></td></tr>`;
                    rows += `<tr><td colspan="5" class="text-end"><strong>৪. অবশিষ্ট টাকা:</strong></td><td colspan="3"><strong>${response.balance}</strong></td></tr>`;
                    rows += `<tr><td colspan="5" class="text-end"><strong>৫. মোট সঞ্চয়:</strong></td><td colspan="3"><strong>${response.total_saving} টাকা</strong></td></tr>`;
                    rows += `<tr><td colspan="5" class="text-end"><strong>৬. সঞ্চয় উত্তোলন:</strong></td><td colspan="3"><strong>${response.total_withdrawn} টাকা</strong></td></tr>`;
                    rows += `<tr><td colspan="5" class="text-end"><strong>৭. অবশিষ্ট সঞ্চয়:</strong></td><td colspan="3"><strong>${response.available_balance} টাকা</strong></td></tr>`;



                    $('table tbody').html(rows);
                }
            });
        });
    });
</script>

@endsection


@endsection
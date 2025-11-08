@extends('admin.layouts.app')

@section('title')
সঞ্চয় উত্তোলন তালিকা
@endsection


@section('content')

<section class="content pt-4">
    <div class="container-fluid">
        <div class="row">

            <div class="col-md-12">

                <div class="card card-cyan">
                    <div class="card-header">
                        <h3 class="card-title">সঞ্চয় উত্তোলন তালিকা</h3>
                        @can('create loan-savings')
                        <a href="{{ route('admin.loan-savings-withdrawal.create') }}" class="btn btn-success float-right"><i class="fa fa-plus"> নতুন যোগ করুন</i></a>
                        @endcan

                    </div>
                    <!-- /.card-header -->
                    <div class="card-body">

                        <div class="row">

                            <div class="form-group col-md-3">
                                <label for="group_id">গ্রুপ নাম <span class="text-danger">*</span></label>
                                <select name="group_id" id="group_id" class="select2 @error('group_id') is-invalid @enderror" data-placeholder="গ্রুপ নির্বাচন করুন" style="width: 100%;">
                                    <option value="">গ্রুপ নির্বাচন করুন</option>
                                    @foreach($groups as $group)
                                    <option value="{{ $group->id }}">{{ $group->name }}</option>
                                    @endforeach
                                </select>
                                @error('group_id') <span class="text-danger">{{ $message }}</span> @enderror
                            </div>

                            <div class="form-group col-lg-3">
                                <label for="member_id">সদস্যের নাম <span class="text-danger">*</span></label>
                                <select name="member_id" id="member_id" class="select2 @error('member_id') is-invalid @enderror" data-placeholder="সদস্য নির্বাচন করুন" style="width: 100%;">
                                    <!-- <option value="">সদস্য নির্বাচন করুন</option>
                                    @foreach($members as $member)
                                    <option value="{{ $member->id }}">{{ $member->name }}</option>
                                    @endforeach -->
                                </select>
                                @error('member_id') <span class="text-danger">{{ $message }}</span> @enderror
                            </div>
                            <div class="form-group col-lg-3">
                                <label for="member_loan">সদস্যের লোন সংখ্যা <span class="text-danger">*</span></label>
                                <select name="member_loan" id="member_loan" class="select2 @error('member_loan') is-invalid @enderror" style="width: 100%;">
                                    <option value="">প্রথমে সদস্য নির্বাচন করুন</option>
                                </select>
                                @error('member_loan') <span class="text-danger">{{ $message }}</span> @enderror
                            </div>
                            <div class="align-items-center col-lg-2 d-flex form-group mt-4">
                                <button type="button" class="btn btn-info">অনুসন্ধান করুন</button>
                            </div>
                        </div>


                        <!-- <div class="align-items-center col-lg-12 d-flex form-group mt-2 justify-content-end">
                            <button type="button" id="download-pdf" class="btn btn-danger btn-sm d-none">
                                <i class="fa fa-file-pdf"></i> PDF ডাউনলোড করুন
                            </button>
                        </div> -->
                        <table class="table table-bordered table-striped">
                            <thead>
                                <tr>
                                    <th>ক্রমিক</th>
                                    <th>সদস্যের নাম</th>
                                    <th>সদস্যের লোন নাম</th>
                                    <th>তারিখ</th>
                                    <th>ঋণের পরিমাণ</th>
                                    <th>সঞ্চয়ের পরিমাণ</th>
                                    <th>স্বাক্ষর</th>

                                </tr>
                            </thead>
                            <tbody>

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


    // গ্রুপ অনুযায়ী মেম্বারদের দেখাবে (Loan table অনুযায়ী)
    $('#group_id').change(function() {
        let groupId = $(this).val();
        if (groupId) {
            $.ajax({
                url: `{{ url('/admin/group') }}/${groupId}/loan-members`,
                type: 'GET',
                success: function(res) {
                    let options = '<option value="">সদস্য নির্বাচন করুন</option>';
                    res.forEach(function(item) {
                        options += `<option value="${item.member_id}">${item.member_name}</option>`;
                    });
                    $('#member_id').html(options).trigger('change');
                },
                error: function() {
                    $('#member_id').html('<option value="">সদস্য পাওয়া যায়নি</option>');
                }
            });
        } else {
            $('#member_id').html('<option value="">গ্রুপ নির্বাচন করুন</option>');
        }
    });

        // সদস্য নির্বাচন করলে loan dropdown show
        $('#member_id').on('change', function() {
            var memberId = $(this).val();
            $('#member_loan').html('<option>লোড হচ্ছে...</option>');
            $.ajax({
                url: '/admin/get-member-loans/' + memberId,
                type: 'GET',
                success: function(res) {
                    var options = '<option value="">ঋণ নির্বাচন করুন</option>';
                    $.each(res, function(index, loan) {
                        options += '<option value="' + loan.id + '">' + loan.serial + '</option>';
                    });
                    $('#member_loan').html(options);
                }
            });
        });

        // অনুসন্ধান বাটন ক্লিক করলে loan_receive data fetch এবং table show
        $('button.btn-info').on('click', function() {
            var loanId = $('#member_loan').val();
            if (!loanId) {
                alert("অনুগ্রহ করে সদস্যের লোন নির্বাচন করুন");
                return;
            }

             $('#download-pdf').removeClass('d-none'); // show PDF button

            $.ajax({
                url: '/admin/get-loan-receives/' + loanId,
                type: 'GET',
                success: function(response) {
                    var rows = '';
                    $.each(response.receives, function(index, data) {
                        rows += '<tr>' +
                            '<td>' + (index + 1) + '</td>' +
                            '<td>' + (data.member ? data.member.name : '') + '</td>' +
                            '<td>' + (data.loan ? data.loan.serial : '') + '</td>' +
                            '<td>' + data.date + '</td>' +
                            '<td>' + parseFloat(data.amount).toFixed(2) + '</td>' +
                            // '<td>' + parseFloat(data.savings_amount).toFixed(2) + '</td>' +
                            '<td>' + parseFloat(response.total_saving).toFixed(2) + '</td>' +
                            '<td>' + data.signature + '</td>' +
                            '</tr>';
                    });

                    // summary/footer
                    rows += '<tr><td colspan="7"><hr></td></tr>'; // line break
                    rows += '<tr><td colspan="4" class="text-end"><strong>১. মোট ঋণের পরিমাণ:</strong></td><td colspan="3"><strong>' + response.total_loan_amount + ' টাকা</strong></td></tr>';
                    rows += '<tr><td colspan="4" class="text-end"><strong>২. লাভের হার:</strong></td><td colspan="3"><strong>' + response.percentage + ' %</strong></td></tr>';
                    rows += '<tr><td colspan="4" class="text-end"><strong>৩. লাভের পরিমাণ:</strong></td><td colspan="3"><strong>' + response.profit + ' টাকা</strong></td></tr>';
                    rows += '<tr><td colspan="4" class="text-end"><strong>৪. কিস্তির সংখ্যা:</strong></td><td colspan="3"><strong>' + response.installment_limit + ' টি</strong></td></tr>';
                    rows += '<tr><td colspan="4" class="text-end"><strong>৫. প্রতি কিস্তির পরিমাণ:</strong></td><td colspan="3"><strong>' + response.installment_amount + ' টাকা</strong></td></tr>';
                    rows += '<tr><td colspan="4" class="text-end"><strong>৬. লাভসহ মোট পরিশোধ:</strong></td><td colspan="3"><strong>' + response.total_with_percentage + ' টাকা</strong></td></tr>';
                    rows += '<tr><td colspan="4" class="text-end"><strong>৭. মোট পরিশোধ:</strong></td><td colspan="3"><strong>' + response.total_paid_loan + ' টাকা</strong></td></tr>';
                    rows += '<tr><td colspan="4" class="text-end"><strong>৮. মোট সঞ্চয়:</strong></td><td colspan="3"><strong>' + response.total_saving + ' টাকা</strong></td></tr>';
                    rows += '<tr><td colspan="4" class="text-end"><strong>৯. বাকি ঋণ:</strong></td><td colspan="3"><strong>' + response.remaining_amount + ' টাকা</strong></td></tr>';

                    $('table tbody').html(rows);
                }
            });
        });

        // PDF ডাউনলোড বাটন ক্লিক
        $('#download-pdf').on('click', function () {
            var loanId = $('#member_loan').val();
            if (!loanId) {
                alert("অনুগ্রহ করে সদস্যের লোন নির্বাচন করুন");
                return;
            }

            // নতুন window/tab-এ PDF লিঙ্ক ওপেন
            window.open('/admin/loan-savings-withdrawal/pdf/' + loanId, '_blank');
        });



    });
</script>

@endsection


@endsection
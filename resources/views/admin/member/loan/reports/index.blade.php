@extends('admin.layouts.app')

@section('title')
রিপোর্টস
@endsection

@section('content')
<section class="content pt-4">
    <div class="container-fluid">
        <div class="row">
            <div class="col-md-12">
                <div class="card card-cyan">
                    <div class="card-header">
                        <h3 class="card-title">রিপোর্টস</h3>
                    </div>

                    <div class="card-body">
                        <!-- ফর্ম: সদস্য নির্বাচন ও লোন নির্বাচন -->
                        <div class="row">

                            <div class="form-group col-md-4">
                                <label for="group_id">গ্রুপ নাম <span class="text-danger">*</span></label>
                                <select name="group_id" id="group_id" class="select2 @error('group_id') is-invalid @enderror" data-placeholder="গ্রুপ নির্বাচন করুন" style="width: 100%;">
                                    <option value="">গ্রুপ নির্বাচন করুন</option>
                                    @foreach($groups as $group)
                                    <option value="{{ $group->id }}">{{ $group->name }}</option>
                                    @endforeach
                                </select>
                                @error('group_id') <span class="text-danger">{{ $message }}</span> @enderror
                            </div>


                            <div class="form-group col-lg-4">
                                <label for="member_id">সদস্যের নাম <span class="text-danger">*</span></label>
                                <select name="member_id" id="member_id" class="select2 form-control @error('member_id') is-invalid @enderror" data-placeholder="সদস্য নির্বাচন করুন">
                                    <!-- <option value="">সদস্য নির্বাচন করুন</option>
                                    @foreach($members as $member)
                                    <option value="{{ $member->id }}">{{ $member->name }}</option>
                                    @endforeach -->
                                </select>
                                @error('member_id') <span class="text-danger">{{ $message }}</span> @enderror
                            </div>

                            <div class="form-group col-lg-3">
                                <label for="member_loan">সদস্যের লোন সংখ্যা <span class="text-danger">*</span></label>
                                <select name="member_loan" id="member_loan" class="select2 form-control @error('member_loan') is-invalid @enderror">
                                    <option value="">প্রথমে সদস্য নির্বাচন করুন</option>
                                </select>
                                @error('member_loan') <span class="text-danger">{{ $message }}</span> @enderror
                            </div>

                            <div class="form-group col-lg-1 d-flex align-items-end">
                                <button type="button" class="btn btn-info" id="search-btn">অনুসন্ধান করুন</button>
                            </div>
                        </div>

                        <!-- সদস্যের তথ্য -->
                        <div class="row pt-3">
                            <div class="col-12 d-flex justify-content-between member-info">
                                <!-- AJAX এর মাধ্যমে সদস্যের তথ্য আসবে -->
                            </div>
                        </div>

                        <!-- কিস্তি তালিকা -->
                        <table class="table table-bordered table-striped mt-3">
                            <thead>
                                <tr>
                                    <th>তারিখ</th>
                                    <th>কিস্তি নং</th>
                                    <th>কিস্তি</th>
                                    <th>ঋণের স্থিতি</th>
                                    <th>সঞ্চয় জমা</th>
                                    <th>মোট সঞ্চয়</th>
                                    <th>সাক্ষর</th>
                                </tr>
                            </thead>
                            <tbody>
                                <!-- AJAX এর মাধ্যমে কিস্তি তথ্য আসবে -->
                            </tbody>
                        </table>

                        <!-- সঞ্চয়ের সারাংশ -->
                        <div class="row pt-3">
                            <div class="col-12 savings-info">
                                <!-- AJAX এর মাধ্যমে সঞ্চয়ের সংক্ষিপ্ত তথ্য আসবে -->
                            </div>
                        </div>
                    </div> <!-- /.card-body -->
                </div>
            </div>
        </div>
    </div>
</section>
@endsection

@section('script')
<script>
    function formatNumber(number) {
        return Number(number).toLocaleString('en-US');
    }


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
                    $('#member_loan').html('<option value="">প্রথমে সদস্য নির্বাচন করুন</option>');
                    
                },
                error: function() {
                    $('#member_id').html('<option value="">সদস্য পাওয়া যায়নি</option>');
                }
            });
        } else {
            $('#member_id').html('<option value="">গ্রুপ নির্বাচন করুন</option>');
            $('#member_loan').html('<option value="">প্রথমে সদস্য নির্বাচন করুন</option>');
            
        }
    });

    // সদস্য নির্বাচন করলে সদস্যের ঋণ লোড করো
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

    // অনুসন্ধান বাটনে ক্লিক করলে তথ্য লোড করো
    $('#search-btn').on('click', function() {
        var loanId = $('#member_loan').val();

        if (!loanId) {
            alert("প্রথমে সদস্যের ঋণ নির্বাচন করুন");
            return;
        }

        $.ajax({
            url: '{{ route("admin.loanInstallments.details") }}',
            method: 'GET',
            data: {
                member_loan_id: loanId
            },
            success: function(res) {
                if (res.status === 'success') {
                    // সদস্য তথ্য দেখাও
                    $('.member-info').html(`
                        <p class="mb-0">সদস্যের নাম : ${res.member.name}</p>
                        <p class="mb-0">ফোন : ${res.member.phone}</p>
                        <p class="mb-0">ঠিকানা : ${res.member.address}</p>
                        <p class="mb-0">সদস্য নং: ${res.member.number}</p>
                    `);
                    $('.savings-info').html(`
                        <p class="mb-0"><strong>মোট সঞ্চয়:</strong> ${formatNumber(res.savings_summary.total_savings)} টাকা</p>
                        <p class="mb-0"><strong>মোট উত্তোলন:</strong> ${formatNumber(res.savings_summary.total_withdraws)} টাকা</p>
                        <p class="mb-0"><strong>অবশিষ্ট সঞ্চয়:</strong> ${formatNumber(res.savings_summary.savings_balance)} টাকা</p>
                    `);

                    // কিস্তির তথ্য দেখাও
                    let rows = '';
                    res.installments.forEach(row => {
                        rows += `
                        <tr>
                            <td>${row.date}</td>
                            <td>${row.kisti_no}</td>
                            <td>${formatNumber(row.kisti)} টাকা</td>
                            <td>${formatNumber(row.loan_balance)} টাকা</td>
                            <td>${formatNumber(row.savings)} টাকা</td>
                            <td>${formatNumber(row.savings_balance)} টাকা</td>
                            <td>${row.signature}</td>
                        </tr>
                    `;
                    });
                    $('table tbody').html(rows);
                }
            }
        });
    });
</script>
@endsection
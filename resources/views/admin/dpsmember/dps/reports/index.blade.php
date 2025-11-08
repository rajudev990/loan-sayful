@extends('admin.layouts.app')

@section('title') রিপোর্টস @endsection

@section('content')
<section class="content pt-4">
    <div class="container-fluid">
        <div class="card card-cyan">
            <div class="card-header">
                <h3 class="card-title">ডিপিএস রিপোর্ট</h3>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="form-group col-lg-5">
                        <label>সদস্য <span class="text-danger">*</span></label>
                        <select id="member_id" class="form-control select2">
                            <option value="">সদস্য নির্বাচন করুন</option>
                            @foreach($members as $member)
                            <option value="{{ $member->id }}">{{ $member->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-group col-lg-5">
                        <label>ঋণ নির্বাচন <span class="text-danger">*</span></label>
                        <select id="member_loan" class="form-control select2">
                            <option value="">প্রথমে সদস্য নির্বাচন করুন</option>
                        </select>
                    </div>
                    <div class="form-group col-lg-2 d-flex align-items-end">
                        <button id="search-btn" class="btn btn-info">অনুসন্ধান</button>
                    </div>
                </div>

                <div class="row pt-3">
                    <div class="col-md-12 member-info d-flex justify-content-between"></div>
                </div>

                <table class="table table-bordered mt-3" id="dps-table">
                    <thead>
                        <tr>
                            <th>তারিখ</th>
                            <th>কিস্তি নং</th>
                            <th>কিস্তি</th>
                            <th>ঋণের স্থিতি</th>
                            <th>সঞ্চয়</th>
                            <th>মোট সঞ্চয়</th>
                            <th>সাক্ষর</th>
                        </tr>
                    </thead>
                    <tbody></tbody>
                </table>

                <div class="row pt-3">
                    <div class="col-md-12 savings-info"></div>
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

    $('#member_id').on('change', function() {
        const memberId = $(this).val();
        $('#member_loan').html('<option>লোড হচ্ছে...</option>');

        $.ajax({
            url: '/admin/get-member-dps/' + memberId,
            method: 'GET',
            success: function(res) {
                let options = '<option value="">ঋণ নির্বাচন করুন</option>';
                res.forEach(loan => {
                    options += `<option value="${loan.id}">${loan.serial}</option>`;
                });
                $('#member_loan').html(options);
            },
            error: function() {
                alert("ঋণের তথ্য আনতে সমস্যা হয়েছে।");
            }
        });
    });

    $('#search-btn').on('click', function () {
    const dpsId = $('#member_loan').val();

    if (!dpsId) {
        alert("প্রথমে সদস্যের ডিপিএস নির্বাচন করুন");
        return;
    }

    $.ajax({
        url: '{{ route("admin.dpsInstallments.details") }}',
        method: 'GET',
        data: {
            dps_id: dpsId
        },
        success: function (res) {
            if (res.status === 'success') {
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
                            <td>${row.signature ?? ''}</td>
                        </tr>
                    `;
                });

                $('table tbody').html(rows);
            } else {
                alert(res.message);
            }
        },
        error: function () {
            alert("তথ্য আনতে সমস্যা হয়েছে");
        }
    });
});

    
</script>
@endsection
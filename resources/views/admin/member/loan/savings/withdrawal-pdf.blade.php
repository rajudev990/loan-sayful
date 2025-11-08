<!DOCTYPE html>
<html lang="bn">
<head>
    <meta charset="UTF-8">
    <title>ঋণ গ্রহণের বিবরণী</title>
    <style>
        body {
            font-family: 'kalpurush', sans-serif;
            font-size: 14px;
            line-height: 1.6;
        }
        table {
            width: 100%;
            border-collapse: collapse;
        }
        table td, table th {
            border: 1px solid #333;
            padding: 6px;
            text-align: center;
        }
        h2, h4 {
            text-align: center;
            margin: 0;
        }
        .summary {
            margin-top: 30px;
        }
        .summary td {
            border: none;
            text-align: right;
            padding: 4px 10px;
        }
    </style>
</head>
<body>

    <h2>সঞ্চয় উত্তোলনের বিবরণী</h2>
    <h4>সদস্য: {{ $loan->member->name ?? 'N/A' }} | লোনঃ {{ $loan->member_loan }}</h4>
    <br>

    <table>
        <thead>
            <tr>
                <th>ক্রমিক</th>
                <th>তারিখ</th>
                <th>ঋণের পরিমাণ</th>
                <th>সঞ্চয়ের পরিমাণ</th>
                <th>স্বাক্ষর</th>
            </tr>
        </thead>
        <tbody>
            @foreach($receives as $key => $receive)
                <tr>
                    <td>{{ $key + 1 }}</td>
                    <td>{{ $receive->date }}</td>
                    <td>{{ number_format($receive->amount, 2) }}</td>
                    <td>{{ number_format($receive->savings_amount, 2) }}</td>
                    <td>{{ $receive->signature }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <table class="summary">
        <tr><td colspan="2"><hr></td></tr>
        <tr>
            <td><strong>১. মোট ঋণের পরিমাণ:</strong></td>
            <td><strong>{{ $totalLoanAmount }} টাকা</strong></td>
        </tr>
        <tr>
            <td><strong>২. লাভের হার:</strong></td>
            <td><strong>{{ $percentage }} %</strong></td>
        </tr>
        <tr>
            <td><strong>৩. লাভের পরিমাণ:</strong></td>
            <td><strong>{{ $profit }} টাকা</strong></td>
        </tr>
        <tr>
            <td><strong>৪. লাভসহ মোট পরিশোধ:</strong></td>
            <td><strong>{{ $totalWithPercentage }} টাকা</strong></td>
        </tr>
        <tr>
            <td><strong>৫. মোট পরিশোধ:</strong></td>
            <td><strong>{{ $totalPaidLoan }} টাকা</strong></td>
        </tr>
        <tr>
            <td><strong>৬. মোট সঞ্চয়:</strong></td>
            <td><strong>{{ $totalSaving }} টাকা</strong></td>
        </tr>
        <tr>
            <td><strong>৭. বাকি ঋণ:</strong></td>
            <td><strong>{{ $remainingAmount }} টাকা</strong></td>
        </tr>
    </table>

</body>
</html>

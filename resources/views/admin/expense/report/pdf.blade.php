<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <title>ব্যয়ের রিপোর্ট</title>
    <style>
        body {
            font-family: DejaVu Sans;
            font-size: 12px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }

        th,
        td {
            border: 1px solid #000;
            padding: 6px;
            text-align: center;
        }
    </style>
</head>

<body>

    <h3 style="text-align: center;">ব্যয়ের রিপোর্ট</h3>

    <table>
        <thead>
            <tr>
                <th>ক্রমিক</th>
                <th>তারিখ</th>
                <th>কারণ</th>
                <th>পরিমাণ (৳)</th>
                <th>তৈরি করেছেন</th>
            </tr>
        </thead>
        <tbody>
            @foreach($expenses as $key => $expense)
            <tr>
                <td>{{ $key + 1 }}</td>
                <td>{{ date('d-m-Y', strtotime($expense->date)) }}</td>
                <td>{{ $expense->reason }}</td>
                <td>{{ number_format($expense->amount, 2) }}</td>
                <td>{{ $expense->created }}</td>
            </tr>
            @endforeach
        </tbody>
        <tfoot>
            <tr>
                <th colspan="3">মোট</th>
                <th colspan="2">{{ number_format($expenses->sum('amount'), 2) }} ৳</th>
            </tr>
        </tfoot>
    </table>

</body>

</html>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Transaction</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
        }

        .container {
            width: 100%;
            margin: 0 auto;
            background-color: white;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        table,
        th,
        td {
            border: 1px solid black;
        }

        th,
        td {
            padding: 8px;
            text-align: left;
        }

        success-badge {
            color: white;
            background-color: green;
            padding: 5px;
            border-radius: 100%;
        }

        warning-badge {
            color: white;
            background-color: orange;
            padding: 5px;
            border-radius: 100%;
        }

        danger-badge {
            color: white;
            background-color: red;
            padding: 5px;
            border-radius: 100%;
        }

        secondary-badge {
            color: white;
            background-color: gray;
            padding: 5px;
            border-radius: 100%;
        }
    </style>
</head>

<body>
    <div class="container">
        <h2>Transaction Report</h2>
        <table>
            <thead>
                <tr>
                    <th>Sr. No.</th>
                    <th>Tracking ID</th>
                    <th>Name</th>
                    <th>Type</th>
                    <th>Amount</th>
                    <th>Status</th>
                    <th>Date</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($data as $item)
                    <tr>
                        <td>{{ $item->id }}</td>
                        <td>{{ $item->track }}</td>
                        <td>{{ $item->holder?->full_name ?? 'Admin User' }}</td>
                        <td>{{ $item->type }}</td>
                        <td>{{ amountWithSymbol($item->amount) }}</td>
                        <td>
                            @if ($item->status == 'paid')
                                <span
                                    style="color: white; background-color: green; padding: 5px; padding-left: 10px; padding-right: 10px;border-radius: 100%;">{{ $item->status }}</span>
                            @elseif ($item->status == 'pending')
                                <span
                                    style="color: white; background-color: orange; padding: 5px; padding-left: 10px; padding-right: 10px;border-radius: 100%;">{{ $item->status }}</span>
                            @elseif ($item->status == 'failed')
                                <span
                                    style="color: white; background-color: red; padding: 5px; padding-left: 10px; padding-right: 10px;border-radius: 100%;">{{ $item->status }}</span>
                            @else
                                <span
                                    style="color: white; background-color: gray; padding: 5px; padding-left: 10px; padding-right: 10px;border-radius: 100%;">{{ $item->status }}</span>
                            @endif
                        </td>
                        <td>{{ $item->created_at->format('d-m-Y') }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</body>

</html>

<!DOCTYPE html>
<html>
<head>
    <style>
        body { font-family: Arial, sans-serif; }
        table { width: 100%; border-collapse: collapse; }
        th { background-color: #007bff; color: white; padding: 10px; }
        td { padding: 8px; border: 1px solid #ddd; }
        tr:nth-child(even) { background-color: #f2f2f2; }
    </style>
</head>
<body>
    <h2>Submitted Attendants</h2>
    <table>
        <thead>
            <tr>
                <th>#</th>
                <th>Name</th>
                <th>Phone</th>
                <th>Job Title</th>
                <th>Registered At</th>
            </tr>
        </thead>
        <tbody>
            @foreach($attendants as $index => $attendant)
            <tr>
                <td>{{ $index + 1 }}</td>
                <td>{{ $attendant->name }}</td>
                <td>{{ $attendant->phone }}</td>
                <td>{{ $attendant->job ?? 'N/A' }}</td>
                <td>{{ $attendant->created_at }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>
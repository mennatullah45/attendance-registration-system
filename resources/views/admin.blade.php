<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" integrity="sha512-p1CmPjY9p0F1aWn1Pj6K6D1G0M5vY4r6N5G+XPk2bF0q2K8+j3b8zKXU7q8LGjQ1zw5yX7E6B4K6N5R1X5Xw==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f6f9;
            margin: 0;
            padding: 0;
        }
        .container {
            max-width: 1100px;
            margin: 40px auto;
            padding: 20px;
            background: #fff;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        h1 {
            margin-bottom: 20px;
            font-size: 28px;
            color: #333;
        }
        .toolbar {
            display: flex;
            justify-content: flex-end;
            gap: 10px;
            margin-bottom: 20px;
        }
        .toolbar button {
            padding: 10px 18px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 14px;
            color: #fff;
        }
        .toolbar .excel-btn {
            background-color: #28a745;
        }
        .toolbar .pdf-btn {
            background-color: #dc3545;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }
        table thead {
            background-color: #007bff;
            color: #fff;
        }
        table th,
        table td {
            padding: 12px 15px;
            border: 1px solid #e9ecef;
            text-align: left;
        }
        table tbody tr:nth-child(even) {
            background-color: #f8f9fa;
        }
        .empty-row {
            text-align: center;
            color: #777;
        }
        .edit-form-row {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            align-items: center;
            padding: 10px 0;
        }
        .edit-form-row input {
            padding: 8px 10px;
            border: 1px solid #ced4da;
            border-radius: 4px;
            flex: 1 1 180px;
        }
        .edit-form-row button {
            padding: 10px 18px;
            border: none;
            border-radius: 5px;
            background-color: #007bff;
            color: #fff;
            cursor: pointer;
        }
        .edit-form-row button:hover {
            background-color: #0056b3;
        }
        .edit-row {
            display: none;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Submitted Attendants</h1>
        <div class="toolbar">
            <button class="excel-btn" onclick="window.location.href='{{ url('admin/export/excel') }}'">
                <i class="fa fa-file-excel"></i> Export as Excel
            </button>
            <button class="pdf-btn" onclick="window.location.href='{{ url('admin/export/pdf') }}'">
                <i class="fa fa-file-pdf"></i> Export as PDF
            </button>
        </div>
        <table>
            <thead>
                <tr>
                    <th>#</th>
                    <th>Name</th>
                    <th>Phone</th>
                    <th>Job title</th>
                    <th>Registered At</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($attendants ?? [] as $index => $attendant)
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td>{{ $attendant->name ?? 'N/A' }}</td>
                        <td>{{ $attendant->phone ?? 'N/A' }}</td>
                        <td>{{ $attendant->job ?? 'N/A' }}</td>
                        <td>{{ $attendant->created_at ?? 'N/A' }}</td>
                        <td>
                            <a href="/deleteAttendant/{{ $attendant->id }}">X</a>
                            <a href="javascript:void(0)" onclick="toggleEditRow({{ $attendant->id }})">update</a>
                        </td>
                    </tr>
                    <tr id="edit-row-{{ $attendant->id }}" class="edit-row">
                        <td colspan="7">
                            <form action="/updateAttendant/{{$attendant->id}}" method="POST">
                                @csrf
                                <div class="edit-form-row">
                                    <input type="text" name="name" value="{{ $attendant->name }}" placeholder="Name">
                                    <input type="text" name="phone" value="{{ $attendant->phone }}" placeholder="Phone">
                                    <input type="text" name="job" value="{{ $attendant->job }}" placeholder="Job title">
                                    <button type="submit">Save changes</button>
                                </div>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td class="empty-row" colspan="7">No submitted attendants found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <script>
        function toggleEditRow(id) {
            const row = document.getElementById('edit-row-' + id);
            if (!row) return;
            row.style.display = row.style.display === 'table-row' ? 'none' : 'table-row';
        }
    </script>
</body>
</html>

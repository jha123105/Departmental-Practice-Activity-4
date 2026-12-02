<!DOCTYPE html>
<html>
<head>
    <title>Mural Inspection Report</title>
    <style>
        body { font-family: sans-serif; font-size: 11px; }
        h2 { text-align: center; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #000; padding: 6px; text-align: left; }
        th { background-color: #eee; }
    </style>
</head>
<body>
    <h2>Public Mural Condition Monitoring Report</h2>
    <p>Generated on: {{ now()->format('F d, Y h:i A') }}</p>
    <table>
        <thead>
            <tr><th>Code</th><th>Mural Name</th><th>Site</th><th>Date</th><th>Condition</th><th>Area (%)</th><th>Priority</th></tr>
        </thead>
        <tbody>
            @foreach($inspections as $i)
            <tr>
                <td>{{ $i->mural_code }}</td>
                <td>{{ $i->mural_name }}</td>
                <td>{{ $i->site_type }}</td>
                <td>{{ $i->inspection_date }}</td>
                <td>{{ $i->condition }}</td>
                <td>{{ $i->affected_area_percent }}%</td>
                <td>{{ $i->follow_up_priority }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>

<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>SEA/Contract Expiry Alert</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #111;
            color: #ddd;
            padding: 20px;
        }
        h2 {
            color: #fff;
        }
        .highlight {
            color: #ff4d4d;
            font-weight: bold;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
        }
        th, td {
            border: 1px solid #444;
            padding: 8px;
            text-align: left;
            font-size: 13px;
        }
        th {
            background-color: #222;
            color: #fff;
        }
        tr:nth-child(even) {
            background-color: #1a1a1a;
        }
        .footer {
            margin-top: 20px;
            font-size: 13px;
            color: #aaa;
        }
    </style>
</head>
<body>
    <p>Dear Crewing Team,</p>

    <p>
        <span class="highlight">Subject:</span> SEA/Contract Expiry Alert – 
        <strong>Crew Sign-Off Due Within 30 Days</strong>
    </p>

    <p>
        Please review the following on-board crew members whose Contract/SEA durations are approaching expiry within the next 30 days, as per system records. Kindly initiate sign-off planning and coordinate with vessel command, Fleet manager, and relevant authorities to ensure smooth crew rotation.
    </p>

    <h2>SEA/Contract Expiry Summary:</h2>

    <table>
        <thead>
            <tr>
                <th>Crew ID</th>
                <th>Crew Name</th>
                <th>Rank</th>
                <th>Date of Birth</th>
                <th>Ship Name</th>
                <th>Current Status</th>
                <th>Contract Start Date</th>
                <th>Sign on Date</th>
                <th>Contract Due Date</th>
                <th>Recent Remarks</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>{{ $data['crew_id'] }}</td>
                <td>{{ $data['crew_name'] }}</td>
                <td>{{ $data['rank'] }}</td>
                <td>{{ $data['dob'] }}</td>
                <td>{{ $data['ship_name'] }}</td>
                <td>{{ $data['status'] }}</td>
                <td>{{ $data['contract_start'] }}</td>
                <td>{{ $data['sign_on_date'] }}</td>
                <td>{{ $data['contract_end'] }}</td>
                <td>{{ $data['remark'] }}</td>
            </tr>
        </tbody>
    </table>

    <div class="footer">
        <p><strong>Action Required:</strong></p>
        <ul>
            <li>Confirm sign-off dates with vessel and reliever availability.</li>
            <li>Coordinate travel, visa, and documentation for off-signers.</li>
            <li>Update system records and notify Compliance Desk once finalized.</li>
        </ul>
        <p>For urgent cases or delays, escalate to Senior manager immediately.</p>
    </div>
</body>
</html>

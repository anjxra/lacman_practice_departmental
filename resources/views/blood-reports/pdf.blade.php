<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Blood Donation Report</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: Arial, sans-serif; }
        body { padding: 30px; color: #1a1a1a; font-size: 12px; }

        .header {
            background: linear-gradient(135deg, #8B0000, #C0392B);
            color: white; padding: 24px 28px; border-radius: 10px;
            margin-bottom: 24px; text-align: center;
        }
        .header h1 { font-size: 22px; font-weight: 800; margin-bottom: 4px; }
        .header p { opacity: 0.88; font-size: 12px; }

        .meta-row {
            display: flex; justify-content: space-between; align-items: center;
            background: #F9FAFB; border: 1px solid #E5E7EB; border-radius: 8px;
            padding: 12px 18px; margin-bottom: 20px; font-size: 11px; color: #6B7280;
        }
        .meta-row strong { color: #111827; }

        /* Summary Cards */
        .summary-grid { display: flex; gap: 12px; margin-bottom: 24px; }
        .summary-card {
            flex: 1; background: #fff; border: 1px solid #E5E7EB;
            border-radius: 10px; padding: 14px 16px; text-align: center;
        }
        .summary-card .label { font-size: 10px; color: #6B7280; font-weight: 600; text-transform: uppercase; letter-spacing: 0.05em; margin-bottom: 6px; }
        .summary-card .value { font-size: 24px; font-weight: 800; }
        .summary-card.total .value { color: #C0392B; }
        .summary-card.available .value { color: #059669; }
        .summary-card.used .value { color: #2563EB; }
        .summary-card.expired .value { color: #D97706; }

        /* Tables */
        table { width: 100%; border-collapse: collapse; margin-bottom: 24px; }
        thead th {
            background: #7F1D1D; color: #fff; padding: 10px 14px;
            font-size: 10px; font-weight: 700; text-transform: uppercase;
            letter-spacing: 0.05em; text-align: left;
        }
        tbody tr:nth-child(even) { background: #FEF2F2; }
        tbody td { padding: 9px 14px; border-bottom: 1px solid #F3F4F6; font-size: 11px; }

        .blood-badge {
            background: #C0392B; color: #fff; padding: 2px 8px;
            border-radius: 4px; font-size: 10px; font-weight: 700;
        }
        .badge-available { background: #D1FAE5; color: #065F46; padding: 2px 8px; border-radius: 4px; font-size: 10px; font-weight: 600; }
        .badge-used      { background: #DBEAFE; color: #1E40AF; padding: 2px 8px; border-radius: 4px; font-size: 10px; font-weight: 600; }
        .badge-expired   { background: #FEE2E2; color: #991B1B; padding: 2px 8px; border-radius: 4px; font-size: 10px; font-weight: 600; }

        .section-title {
            font-size: 13px; font-weight: 700; color: #7F1D1D;
            border-left: 4px solid #C0392B; padding-left: 10px;
            margin-bottom: 12px;
        }

        .footer {
            margin-top: 30px; text-align: center; color: #9CA3AF;
            font-size: 10px; border-top: 1px solid #E5E7EB; padding-top: 12px;
        }
    </style>
</head>
<body>
    <!-- Header -->
    <div class="header">
        <h1>🩸 Blood Donation Center</h1>
        <p>Official Blood Inventory Report</p>
    </div>

    <!-- Meta Info -->
    <div class="meta-row">
        <span><strong>Report Type:</strong> Blood Inventory Summary</span>
        <span><strong>Date Generated:</strong> {{ $dateGenerated }}</span>
        <span><strong>Total Records:</strong> {{ $totalRecords }}</span>
    </div>

    <!-- Summary Cards -->
    <div class="summary-grid">
        <div class="summary-card total">
            <div class="label">Total Donation Records</div>
            <div class="value">{{ $totalRecords }}</div>
        </div>
        <div class="summary-card available">
            <div class="label">Available Blood Bags</div>
            <div class="value">{{ $totalAvailable }}</div>
        </div>
        <div class="summary-card used">
            <div class="label">Used Blood Bags</div>
            <div class="value">{{ $totalUsed }}</div>
        </div>
        <div class="summary-card expired">
            <div class="label">Expired Blood Bags</div>
            <div class="value">{{ $totalExpired }}</div>
        </div>
    </div>

    <!-- Blood Type Summary Table -->
    <div class="section-title">Blood Type Inventory Summary</div>
    <table>
        <thead>
            <tr>
                <th>Blood Type</th>
                <th>Total Bags</th>
                <th>Available</th>
                <th>Used</th>
                <th>Expired</th>
            </tr>
        </thead>
        <tbody>
            @foreach($bloodTypeSummary as $type => $data)
                <tr>
                    <td><span class="blood-badge">{{ $type }}</span></td>
                    <td><strong>{{ $data['total'] }}</strong></td>
                    <td><span class="badge-available">{{ $data['available'] }}</span></td>
                    <td><span class="badge-used">{{ $data['used'] }}</span></td>
                    <td><span class="badge-expired">{{ $data['expired'] }}</span></td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <!-- All Records Table -->
    <div class="section-title">Complete Donation Records</div>
    <table>
        <thead>
            <tr>
                <th>#</th>
                <th>Donor Name</th>
                <th>Blood Type</th>
                <th>Bags</th>
                <th>Status</th>
                <th>Donation Date</th>
                <th>Notes</th>
            </tr>
        </thead>
        <tbody>
            @foreach($donations as $i => $donation)
                <tr>
                    <td>{{ $i + 1 }}</td>
                    <td><strong>{{ $donation->donor_name }}</strong></td>
                    <td><span class="blood-badge">{{ $donation->blood_type }}</span></td>
                    <td>{{ $donation->bags_count }}</td>
                    <td>
                        @if($donation->status === 'available')
                            <span class="badge-available">Available</span>
                        @elseif($donation->status === 'used')
                            <span class="badge-used">Used</span>
                        @else
                            <span class="badge-expired">Expired</span>
                        @endif
                    </td>
                    <td>{{ $donation->donation_date->format('M d, Y') }}</td>
                    <td>{{ $donation->notes ?? '—' }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <div class="footer">
        Blood Donation Center — Confidential Report | Generated: {{ $dateGenerated }}
    </div>
</body>
</html>

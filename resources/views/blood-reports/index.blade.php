<x-app-layout>
    @section('title', 'Blood Reports')

    <div class="page-header">
        <div class="main-container" style="margin-bottom:0;padding-bottom:0;">
            <h1><i class="fas fa-chart-bar" style="margin-right:10px;opacity:0.9;"></i>Blood Inventory Report</h1>
            <p>Summary of blood donations as of {{ now()->format('F d, Y') }}</p>
        </div>
    </div>

    <div class="main-container">
        <!-- Export Buttons -->
        <div style="display:flex;gap:12px;margin-bottom:24px;justify-content:flex-end;">
            <a href="{{ route('blood-reports.pdf') }}" class="btn-primary">
                <i class="fas fa-file-pdf"></i> Export PDF
            </a>
            <a href="{{ route('blood-reports.excel') }}" class="btn-success">
                <i class="fas fa-file-excel"></i> Export Excel
            </a>
        </div>

        <!-- Summary Cards -->
        <div class="stat-grid" style="display:grid;grid-template-columns:repeat(4,1fr);gap:20px;margin-bottom:28px;">
            <div class="stat-card">
                <div class="stat-icon red"><i class="fas fa-database"></i></div>
                <div>
                    <div class="stat-label">Total Donation Records</div>
                    <div class="stat-value">{{ $totalRecords }}</div>
                </div>
            </div>
            <div class="stat-card">
                <div class="stat-icon green"><i class="fas fa-check-circle"></i></div>
                <div>
                    <div class="stat-label">Available Blood Bags</div>
                    <div class="stat-value" style="color:#059669;">{{ $totalAvailable }}</div>
                </div>
            </div>
            <div class="stat-card">
                <div class="stat-icon blue"><i class="fas fa-hand-holding-medical"></i></div>
                <div>
                    <div class="stat-label">Used Blood Bags</div>
                    <div class="stat-value" style="color:#2563EB;">{{ $totalUsed }}</div>
                </div>
            </div>
            <div class="stat-card">
                <div class="stat-icon orange"><i class="fas fa-exclamation-triangle"></i></div>
                <div>
                    <div class="stat-label">Expired Blood Bags</div>
                    <div class="stat-value" style="color:#D97706;">{{ $totalExpired }}</div>
                </div>
            </div>
        </div>

        <!-- Blood Type Summary Table -->
        <div class="card" style="margin-bottom:28px;">
            <div class="card-header">
                <span class="card-title">
                    <i class="fas fa-table" style="color:#C0392B;margin-right:8px;"></i>Blood Type Summary
                </span>
                <span style="color:#6B7280;font-size:0.825rem;">Total Bags: <strong style="color:#111827;">{{ $totalBags }}</strong></span>
            </div>
            <div style="overflow-x:auto;">
                <table class="bds-table">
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
                            @if($data['total'] > 0)
                            <tr>
                                <td><span class="badge-blood">{{ $type }}</span></td>
                                <td style="font-weight:700;">{{ $data['total'] }}</td>
                                <td><span class="badge badge-available">{{ $data['available'] }}</span></td>
                                <td><span class="badge badge-used">{{ $data['used'] }}</span></td>
                                <td><span class="badge badge-expired">{{ $data['expired'] }}</span></td>
                            </tr>
                            @endif
                        @endforeach
                        @if($totalBags === 0)
                            <tr>
                                <td colspan="5" style="text-align:center;padding:32px;color:#9CA3AF;">
                                    No blood donation records yet.
                                </td>
                            </tr>
                        @endif
                    </tbody>
                </table>
            </div>
        </div>

        <!-- All Records Table -->
        <div class="card">
            <div class="card-header">
                <span class="card-title">
                    <i class="fas fa-list" style="color:#C0392B;margin-right:8px;"></i>All Donation Records
                </span>
            </div>
            <div style="overflow-x:auto;">
                <table class="bds-table">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Donor Name</th>
                            <th>Blood Type</th>
                            <th>Bags</th>
                            <th>Status</th>
                            <th>Donation Date</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($donations as $i => $donation)
                            <tr>
                                <td style="color:#9CA3AF;font-size:0.8rem;">{{ $i + 1 }}</td>
                                <td style="font-weight:600;">{{ $donation->donor_name }}</td>
                                <td><span class="badge-blood">{{ $donation->blood_type }}</span></td>
                                <td style="font-weight:700;">{{ $donation->bags_count }}</td>
                                <td>
                                    @if($donation->status === 'available')
                                        <span class="badge badge-available">Available</span>
                                    @elseif($donation->status === 'used')
                                        <span class="badge badge-used">Used</span>
                                    @else
                                        <span class="badge badge-expired">Expired</span>
                                    @endif
                                </td>
                                <td>{{ $donation->donation_date->format('M d, Y') }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" style="text-align:center;padding:32px;color:#9CA3AF;">No records found.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>

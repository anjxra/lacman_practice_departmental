<x-app-layout>
    @section('title', 'Dashboard')

    <div class="page-header">
        <div class="main-container" style="margin-bottom:0;padding-bottom:0;">
            <h1><i class="fas fa-tint" style="margin-right:10px;opacity:0.9;"></i>Blood Donation Center</h1>
            <p>Welcome back, {{ Auth::user()->name }}! Here's your system overview.</p>
        </div>
    </div>

    <div class="main-container">
        <!-- Stats Grid -->
        <div class="stat-grid" style="display:grid;grid-template-columns:repeat(4,1fr);gap:20px;margin-bottom:28px;">
            <div class="stat-card">
                <div class="stat-icon red"><i class="fas fa-database"></i></div>
                <div>
                    <div class="stat-label">Total Records</div>
                    <div class="stat-value">{{ $totalRecords }}</div>
                </div>
            </div>
            <div class="stat-card">
                <div class="stat-icon green"><i class="fas fa-check-circle"></i></div>
                <div>
                    <div class="stat-label">Available Bags</div>
                    <div class="stat-value" style="color:#059669;">{{ $totalAvailable }}</div>
                </div>
            </div>
            <div class="stat-card">
                <div class="stat-icon blue"><i class="fas fa-hand-holding-medical"></i></div>
                <div>
                    <div class="stat-label">Used Bags</div>
                    <div class="stat-value" style="color:#2563EB;">{{ $totalUsed }}</div>
                </div>
            </div>
            <div class="stat-card">
                <div class="stat-icon orange"><i class="fas fa-exclamation-triangle"></i></div>
                <div>
                    <div class="stat-label">Expired Bags</div>
                    <div class="stat-value" style="color:#D97706;">{{ $totalExpired }}</div>
                </div>
            </div>
        </div>

        <!-- Quick Actions -->
        <div style="display:grid;grid-template-columns:1fr 1fr;gap:20px;">
            <div class="card">
                <div class="card-header">
                    <span class="card-title"><i class="fas fa-tint" style="color:#C0392B;margin-right:8px;"></i>Manage Blood Donations</span>
                </div>
                <div class="card-body">
                    <p style="color:#6B7280;font-size:0.875rem;margin:0 0 16px;">Add, edit, or remove blood donation records from the system.</p>
                    <div style="display:flex;gap:10px;">
                        <a href="{{ route('blood-donations.index') }}" class="btn-primary">
                            <i class="fas fa-list"></i> View All Records
                        </a>
                        <a href="{{ route('blood-donations.create') }}" class="btn-outline">
                            <i class="fas fa-plus"></i> Add New
                        </a>
                    </div>
                </div>
            </div>
            <div class="card">
                <div class="card-header">
                    <span class="card-title"><i class="fas fa-chart-bar" style="color:#C0392B;margin-right:8px;"></i>Blood Reports</span>
                </div>
                <div class="card-body">
                    <p style="color:#6B7280;font-size:0.875rem;margin:0 0 16px;">View summarized blood inventory reports and export to PDF or Excel.</p>
                    <div style="display:flex;gap:10px;">
                        <a href="{{ route('blood-reports.index') }}" class="btn-primary">
                            <i class="fas fa-file-alt"></i> View Reports
                        </a>
                        <a href="{{ route('blood-reports.pdf') }}" class="btn-outline">
                            <i class="fas fa-file-pdf"></i> Export PDF
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>

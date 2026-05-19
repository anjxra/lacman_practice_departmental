<x-app-layout>
    @section('title', 'Manage Blood')

    <div class="page-header">
        <div class="main-container" style="margin-bottom:0;padding-bottom:0;">
            <h1><i class="fas fa-tint" style="margin-right:10px;opacity:0.9;"></i>Manage Blood Donations</h1>
            <p>View, add, edit, and delete blood donation records.</p>
        </div>
    </div>

    <div class="main-container">
        @if(session('success'))
            <div class="alert-success">
                <i class="fas fa-check-circle"></i>
                {{ session('success') }}
            </div>
        @endif

        <div class="card">
            <div class="card-header">
                <span class="card-title">
                    <i class="fas fa-list" style="color:#C0392B;margin-right:8px;"></i>
                    Blood Donation Records
                    <span style="background:#FEE2E2;color:#C0392B;padding:3px 10px;border-radius:999px;font-size:0.75rem;margin-left:8px;">
                        {{ $donations->total() }} total
                    </span>
                </span>
                <a href="{{ route('blood-donations.create') }}" class="btn-primary">
                    <i class="fas fa-plus"></i> Add New Donation
                </a>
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
                            <th>Notes</th>
                            <th style="text-align:center;">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($donations as $donation)
                            <tr>
                                <td style="color:#9CA3AF;font-size:0.8rem;">{{ $donation->id }}</td>
                                <td style="font-weight:600;color:#111827;">{{ $donation->donor_name }}</td>
                                <td><span class="badge-blood">{{ $donation->blood_type }}</span></td>
                                <td style="font-weight:700;color:#374151;">{{ $donation->bags_count }}</td>
                                <td>
                                    @if($donation->status === 'available')
                                        <span class="badge badge-available"><i class="fas fa-circle" style="font-size:0.5rem;"></i> Available</span>
                                    @elseif($donation->status === 'used')
                                        <span class="badge badge-used"><i class="fas fa-circle" style="font-size:0.5rem;"></i> Used</span>
                                    @else
                                        <span class="badge badge-expired"><i class="fas fa-circle" style="font-size:0.5rem;"></i> Expired</span>
                                    @endif
                                </td>
                                <td>{{ $donation->donation_date->format('M d, Y') }}</td>
                                <td style="color:#6B7280;max-width:150px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;">
                                    {{ $donation->notes ?? '—' }}
                                </td>
                                <td style="text-align:center;">
                                    <div style="display:flex;gap:6px;justify-content:center;">
                                        <a href="{{ route('blood-donations.edit', $donation) }}" class="btn-warning">
                                            <i class="fas fa-edit"></i> Edit
                                        </a>
                                        <form method="POST" action="{{ route('blood-donations.destroy', $donation) }}"
                                              onsubmit="return confirm('Delete this record?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn-danger">
                                                <i class="fas fa-trash"></i> Delete
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" style="text-align:center;padding:48px;color:#9CA3AF;">
                                    <i class="fas fa-inbox" style="font-size:2.5rem;display:block;margin-bottom:12px;"></i>
                                    No blood donation records found.
                                    <br><a href="{{ route('blood-donations.create') }}" style="color:#C0392B;font-weight:600;">Add the first record</a>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            @if($donations->hasPages())
                <div style="padding:16px 24px;border-top:1px solid #F3F4F6;">
                    {{ $donations->links() }}
                </div>
            @endif
        </div>
    </div>
</x-app-layout>

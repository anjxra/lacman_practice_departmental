<x-app-layout>
    @section('title', 'Add Blood Donation')

    <div class="page-header">
        <div class="main-container" style="margin-bottom:0;padding-bottom:0;">
            <h1><i class="fas fa-plus-circle" style="margin-right:10px;opacity:0.9;"></i>Add Blood Donation</h1>
            <p>Record a new blood donation entry.</p>
        </div>
    </div>

    <div class="main-container">
        <div style="max-width:700px;margin:0 auto;">
            <div class="card">
                <div class="card-header">
                    <span class="card-title"><i class="fas fa-tint" style="color:#C0392B;margin-right:8px;"></i>Donation Information</span>
                    <a href="{{ route('blood-donations.index') }}" class="btn-outline">
                        <i class="fas fa-arrow-left"></i> Back
                    </a>
                </div>
                <div class="card-body">
                    <form method="POST" action="{{ route('blood-donations.store') }}">
                        @csrf

                        <div style="display:grid;grid-template-columns:1fr 1fr;gap:20px;margin-bottom:20px;">
                            <!-- Donor Name -->
                            <div style="grid-column:1/-1;">
                                <label class="form-label" for="donor_name">
                                    <i class="fas fa-user" style="color:#C0392B;margin-right:6px;"></i>Donor Name
                                </label>
                                <input type="text" id="donor_name" name="donor_name"
                                       class="form-control {{ $errors->has('donor_name') ? 'is-invalid' : '' }}"
                                       value="{{ old('donor_name') }}"
                                       placeholder="Enter donor's full name">
                                @error('donor_name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Blood Type -->
                            <div>
                                <label class="form-label" for="blood_type">
                                    <i class="fas fa-tint" style="color:#C0392B;margin-right:6px;"></i>Blood Type
                                </label>
                                <select id="blood_type" name="blood_type"
                                        class="form-control {{ $errors->has('blood_type') ? 'is-invalid' : '' }}">
                                    <option value="">— Select Blood Type —</option>
                                    @foreach(['A+','A-','B+','B-','AB+','AB-','O+','O-'] as $type)
                                        <option value="{{ $type }}" {{ old('blood_type') == $type ? 'selected' : '' }}>
                                            {{ $type }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('blood_type')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Bags Count -->
                            <div>
                                <label class="form-label" for="bags_count">
                                    <i class="fas fa-box" style="color:#C0392B;margin-right:6px;"></i>Number of Bags
                                </label>
                                <input type="number" id="bags_count" name="bags_count" min="1"
                                       class="form-control {{ $errors->has('bags_count') ? 'is-invalid' : '' }}"
                                       value="{{ old('bags_count', 1) }}">
                                @error('bags_count')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Status -->
                            <div>
                                <label class="form-label" for="status">
                                    <i class="fas fa-tag" style="color:#C0392B;margin-right:6px;"></i>Status
                                </label>
                                <select id="status" name="status"
                                        class="form-control {{ $errors->has('status') ? 'is-invalid' : '' }}">
                                    <option value="available" {{ old('status') == 'available' ? 'selected' : '' }}>Available</option>
                                    <option value="used" {{ old('status') == 'used' ? 'selected' : '' }}>Used</option>
                                    <option value="expired" {{ old('status') == 'expired' ? 'selected' : '' }}>Expired</option>
                                </select>
                                @error('status')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Donation Date -->
                            <div style="grid-column:1/-1;">
                                <label class="form-label" for="donation_date">
                                    <i class="fas fa-calendar" style="color:#C0392B;margin-right:6px;"></i>Donation Date
                                </label>
                                <input type="date" id="donation_date" name="donation_date"
                                       class="form-control {{ $errors->has('donation_date') ? 'is-invalid' : '' }}"
                                       value="{{ old('donation_date', date('Y-m-d')) }}">
                                @error('donation_date')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Notes -->
                            <div style="grid-column:1/-1;">
                                <label class="form-label" for="notes">
                                    <i class="fas fa-sticky-note" style="color:#C0392B;margin-right:6px;"></i>Notes
                                    <span style="color:#9CA3AF;font-weight:400;">(Optional)</span>
                                </label>
                                <textarea id="notes" name="notes" rows="3"
                                          class="form-control {{ $errors->has('notes') ? 'is-invalid' : '' }}"
                                          placeholder="Any additional notes...">{{ old('notes') }}</textarea>
                                @error('notes')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div style="display:flex;gap:12px;justify-content:flex-end;">
                            <a href="{{ route('blood-donations.index') }}" class="btn-outline">
                                <i class="fas fa-times"></i> Cancel
                            </a>
                            <button type="submit" class="btn-primary">
                                <i class="fas fa-save"></i> Save Donation Record
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>

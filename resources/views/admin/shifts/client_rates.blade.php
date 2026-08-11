@extends('admin.layouts.admin')

@section('content')
<div class="container-fluid pt-4 px-4">
    <div class="d-flex align-items-center justify-content-between mb-4">
        <h5 class="mb-0">Client Shift Rates</h5>
        <a href="{{ route('admin.shifts.index') }}" class="btn btn-secondary">Back to Shifts</a>
    </div>

    <div class="bg-light rounded p-4 mb-3">
        <form method="GET" action="{{ route('admin.shifts.client_rates') }}">
            <div class="row g-3">
                <div class="col-md-2">
                    <label for="date_from" class="form-label">Date From</label>
                    <input type="date" name="date_from" id="date_from" class="form-control" value="{{ request('date_from') }}">
                </div>

                <div class="col-md-2">
                    <label for="date_to" class="form-label">Date To</label>
                    <input type="date" name="date_to" id="date_to" class="form-control" value="{{ request('date_to') }}">
                </div>

                <div class="col-md-3">
                    <label for="user_id" class="form-label">User</label>
                    <select name="user_id" id="user_id" class="form-select">
                        <option value="">All Users</option>
                        @foreach($users as $user)
                            <option value="{{ $user->id }}" {{ (string) request('user_id') === (string) $user->id ? 'selected' : '' }}>
                                {{ $user->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-3">
                    <label for="client_id" class="form-label">Company</label>
                    <select name="client_id" id="client_id" class="form-select">
                        <option value="">All Companies</option>
                        @foreach($accounts as $account)
                            <option value="{{ $account->accountid }}" {{ (string) request('client_id') === (string) $account->accountid ? 'selected' : '' }}>
                                {{ $account->company ?: $account->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-2">
                    <label class="form-label">Filter</label>
                    <div class="form-check mt-2">
                        <input class="form-check-input" type="checkbox" id="show_all" name="show_all" value="1" {{ request('show_all') === '1' ? 'checked' : '' }}>
                        <label class="form-check-label" for="show_all">Show all shifts</label>
                    </div>
                </div>

                <div class="col-12 d-flex gap-2">
                    <button type="submit" class="btn btn-primary">Apply Filters</button>
                    <a href="{{ route('admin.shifts.client_rates') }}" class="btn btn-outline-secondary">Clear</a>
                </div>
            </div>
        </form>
    </div>

    <div class="bg-light rounded p-4">
        <div class="table-responsive">
            <table class="table table-bordered table-hover align-middle mb-0">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>User</th>
                        <th>Company</th>
                        <th>Shift Date</th>
                        <th>Total Hours</th>
                        <th>Client Rate</th>
                        <th>Total Billed</th>
                        <th>Actions</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($shifts as $shift)
                        @php
                            $hours = (float) ($shift->total_hours ?? 0);
                            $clientRate = $shift->client_rate ?? '';
                            $totalBilled = $shift->total_billed_client ?? '';
                        @endphp

                        <tr>
                            <td>{{ $loop->iteration + ($shifts->currentPage() - 1) * $shifts->perPage() }}</td>
                            <td>{{ optional($shift->user)->name ?? 'N/A' }}</td>
                            <td>{{ optional($shift->client)->company ?: optional($shift->client)->name ?: 'N/A' }}</td>
                            <td>{{ $shift->shift_date }}</td>
                            <td>{{ number_format($hours, 2) }}</td>
                            <td>£{{ number_format((float) ($shift->client_rate ?? 0), 2) }}</td>
                            <td>£{{ number_format((float) ($shift->total_billed_client ?? 0), 2) }}</td>

                            <td>
                                <form method="POST"
                                      action="{{ route('admin.shifts.update_client_rate', $shift->id) }}"
                                      class="row g-2 align-items-center client-rate-form"
                                      data-hours="{{ $hours }}">

                                    @csrf
                                    @method('PATCH')

                                    <input type="hidden" name="date_from" value="{{ request('date_from') }}">
                                    <input type="hidden" name="date_to" value="{{ request('date_to') }}">
                                    <input type="hidden" name="show_all" value="{{ request('show_all') }}">
                                    <input type="hidden" name="user_id" value="{{ request('user_id') }}">
                                    <input type="hidden" name="client_id" value="{{ request('client_id') }}">

                                    <div class="col-auto">
                                        <input type="number"
                                               step="0.01"
                                               name="client_rate"
                                               class="form-control form-control-sm client-rate-input"
                                               placeholder="Hourly"
                                               value="{{ old('client_rate', $clientRate) }}">
                                    </div>

                                    <div class="col-auto">
                                        <input type="number"
                                               step="0.01"
                                               name="total_billed_client"
                                               class="form-control form-control-sm total-billed-input"
                                               placeholder="Total"
                                               value="{{ old('total_billed_client', $totalBilled) }}">
                                    </div>

                                    <div class="col-auto">
                                        <button type="submit" class="btn btn-sm btn-primary">Save</button>
                                    </div>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center">No shifts found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-3">
            {{ $shifts->links() }}
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('.client-rate-form').forEach(function (form) {
        const hours = parseFloat(form.dataset.hours) || 0;
        const rateInput = form.querySelector('.client-rate-input');
        const totalInput = form.querySelector('.total-billed-input');

        if (!rateInput || !totalInput) {
            return;
        }

        rateInput.addEventListener('input', function () {
            const rate = parseFloat(rateInput.value);

            if (hours > 0 && !isNaN(rate)) {
                totalInput.value = (rate * hours).toFixed(2);
            }
        });

        totalInput.addEventListener('input', function () {
            const total = parseFloat(totalInput.value);

            if (hours > 0 && !isNaN(total)) {
                rateInput.value = (total / hours).toFixed(2);
            }
        });
    });
});
</script>
@endsection
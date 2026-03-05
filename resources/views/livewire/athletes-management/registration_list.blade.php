<div class="nxl-content">

    <!-- Page Header -->
    <div class="page-header">
        <div class="page-header-left d-flex align-items-center">
            <div class="page-header-title">
                <h5 class="m-b-10">Registrations</h5>
            </div>
            <ul class="breadcrumb">
                <li class="breadcrumb-item"><a href="./">Home</a></li>
                <li class="breadcrumb-item">Athlete Registrations</li>
            </ul>
        </div>
    </div>

    <div class="main-content">
        <div class="row">
            <div class="col-lg-12">

                <div class="card stretch stretch-full">
                    <div class="card-body p-0">

                        <div class="table-responsive">

                            <table class="table table-hover">

                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>Athlete</th>
                                        <th>Tournament</th>
                                        <th>Team</th>
                                        <th>Mobile</th>
                                        <th>Fight Category</th>
                                        <th>Status</th>
                                        <th>Submitted At</th>
                                        <th class="text-end">Action</th>
                                    </tr>
                                </thead>

                                <tbody>

                                    @forelse($registrations as $registration)

                                    <tr>

                                        <td>{{ $loop->iteration }}</td>

                                        <td>
                                            {{ $registration->athlete->full_name ?? '-' }}
                                        </td>

                                        <td>
                                            {{ $registration->tournament->name ?? '-' }}
                                        </td>

                                        <td>
                                            {{ $registration->team->name ?? '-' }}
                                        </td>

                                        <td>
                                            {{ $registration->mobile_no }}
                                        </td>

                                        <td>
                                            {{ $registration->fight_category_name->name }}
                                        </td>

                                        <td>
                                            @if($registration->status == 'hold')
                                                <span class="badge bg-warning">Pending</span>
                                            @elseif($registration->status == 'approved')
                                                <span class="badge bg-success">Approved</span>
                                            @elseif($registration->status == 'rejected')
                                                <span class="badge bg-danger">Rejected</span>
                                            @endif
                                        </td>

                                        <td>
                                            {{ $registration->created_at->format('d M Y h:i A') }}
                                        </td>

                                        <td class="text-end">

                                            <a href="{{ route('athlete.registration.view',$registration->id) }}"  wire:navigate
                                               class="btn btn-sm btn-info">
                                                <i class="feather-eye"></i>
                                            </a>

                                        </td>

                                    </tr>

                                    @empty

                                    <tr>
                                        <td colspan="9" class="text-center py-4">
                                            No registrations found
                                        </td>
                                    </tr>

                                    @endforelse

                                </tbody>

                            </table>

                        </div>

                        <!-- Pagination -->

                        <div class="p-3">
                            {{ $registrations->links() }}
                        </div>

                    </div>
                </div>

            </div>
        </div>
    </div>

</div>
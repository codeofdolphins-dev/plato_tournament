<div class="nxl-content">

    <!-- Page Header -->
    <div class="page-header">
        <div class="page-header-left">
            <h5 class="m-b-10">Tournament Registration</h5>
        </div>
    </div>

    <div class="main-content">
        <div class="row">
            <div class="col-lg-12">

                <div class="card stretch stretch-full">
                    <div class="card-body">

                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>Tournament Name</th>
                                        <th>Sport Type</th>
                                        <th>Registration Type</th>
                                        <th>Start Date</th>
                                        <th>End Date</th>
                                        <th>Status</th>
                                        <th class="text-end">Action</th>
                                    </tr>
                                </thead>

                                <tbody>
                                    @forelse($tournaments as $tournament)
                                        <tr>
                                            <td>{{ $tournament->name }}</td>
                                            <td>{{ $tournament->sport_type }}</td>
                                            <td>
                                                <span class="badge bg-info">
                                                    {{ ucfirst($tournament->registration_type) }}
                                                </span>
                                            </td>
                                            <td>{{ $tournament->start_date->format('d M Y h:i A') }}</td>
                                            <td>{{ $tournament->end_date->format('d M Y h:i A') }}</td>
                                            <td>
                                                @if($tournament->status === 'registration_open')
                                                    <span class="badge bg-success">Registration Open</span>
                                                @elseif($tournament->status === 'locked')
                                                    <span class="badge bg-warning">Locked</span>
                                                @elseif($tournament->status === 'completed')
                                                    <span class="badge bg-secondary">Completed</span>
                                                @else
                                                    <span class="badge bg-dark">Draft</span>
                                                @endif
                                            </td>

                                            <td class="text-end">

                                                {{-- If Registration Open --}}
                                                @if($tournament->status === 'registration_open')

                                                    {{-- If Athlete Registration --}}
                                                    @if($tournament->registration_type === 'athlete')
                                                        <button 
                                                            class="btn btn-success btn-sm copy-link-btn"
                                                            onclick="copyTournamentLink(this, '{{ route('athlete.create', $tournament->id) }}')">
                                                            <i class="feather-send me-1"></i>
                                                            Send Registration Link
                                                        </button>

                                                    {{-- If Team Head Registration --}}
                                                    @elseif($tournament->registration_type === 'team_head')
                                                        <a href="{{ route('athlete.create', $tournament->id) }}"  wire:navigate
                                                           class="btn btn-primary btn-sm">
                                                            <i class="feather-user-plus me-1"></i>
                                                            Process Registration
                                                        </a>
                                                    @endif

                                                {{-- If Not Open --}}
                                                @else
                                                    <button class="btn btn-danger btn-sm" disabled>
                                                        <i class="feather-lock me-1"></i>
                                                        Registration Closed
                                                    </button>
                                                @endif

                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="7" class="text-center py-4">
                                                No tournaments available.
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>

                    </div>
                </div>

            </div>
        </div>
    </div>

</div>
<script>
    function copyTournamentLink(button, url) {
        // Copy URL to clipboard
        navigator.clipboard.writeText(url).then(() => {
            // Change button text and color
            button.innerHTML = '<i class="feather-check me-1"></i> Copied!';
            button.classList.remove('btn-success');
            button.classList.add('btn-primary');

            // Reset after 2 seconds
            setTimeout(() => {
                button.innerHTML = '<i class="feather-send me-1"></i> Copy Registration Link';
                button.classList.remove('btn-primary');
                button.classList.add('btn-success');
            }, 2000);
        }).catch(err => {
            console.error('Could not copy link: ', err);
        });
    }
</script>
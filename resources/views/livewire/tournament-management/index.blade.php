<div class="nxl-content">

    <div class="page-header d-flex justify-content-between">
        <h5>Tournaments</h5>

        <a href="{{ route('tournaments.create') }}" wire:navigate class="btn btn-primary">
            <i class="feather-plus"></i> Create Tournament
        </a>
    </div>

    <div class="card">
        <div class="card-body">

            <div class="mb-3">
                <input type="text"
                       class="form-control"
                       placeholder="Search tournament..."
                       wire:model.live="search">
            </div>

            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th wire:click="sortBy('name')" style="cursor:pointer">Name</th>
                            <th>Sport</th>
                            <th>Registration</th>
                            <th>Status</th>
                            <th>Start</th>
                            <th>End</th>
                            <th>Created</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($tournaments as $tournament)
                            <tr>
                                <td>{{ $tournament->name }}</td>
                                <td>{{ $tournament->sport_type }}</td>
                                <td>
                                    <div class="dropdown">
                                        <button class="btn btn-sm dropdown-toggle
                                            @if($tournament->registration_type === 'athlete') btn-primary
                                            @else btn-dark
                                            @endif"
                                            type="button"
                                            data-bs-toggle="dropdown"
                                            wire:loading.attr="disabled"
                                            wire:target="changeRegistrationType">

                                            @if($tournament->registration_type === 'athlete')
                                                <i class="feather-user me-1"></i> Athlete
                                            @else
                                                <i class="feather-users me-1"></i> Team Head
                                            @endif
                                        </button>

                                        <ul class="dropdown-menu">
                                            <li>
                                                <a class="dropdown-item"
                                                href="#"
                                                wire:click.prevent="changeRegistrationType({{ $tournament->id }}, 'athlete')">
                                                    <i class="feather-user me-2"></i> Athlete
                                                </a>
                                            </li>
                                            <li>
                                                <a class="dropdown-item"
                                                href="#"
                                                wire:click.prevent="changeRegistrationType({{ $tournament->id }}, 'team_head')">
                                                    <i class="feather-users me-2"></i> Team Head
                                                </a>
                                            </li>
                                        </ul>
                                    </div>
                                </td>
                                <td>
                                    <div class="dropdown">
                                        <button class="btn btn-sm dropdown-toggle
                                            @if($tournament->status === 'draft') btn-secondary
                                            @elseif($tournament->status === 'registration_open') btn-success
                                            @elseif($tournament->status === 'locked') btn-warning
                                            @elseif($tournament->status === 'completed') btn-danger
                                            @endif"
                                            type="button"
                                            data-bs-toggle="dropdown"
                                            wire:loading.attr="disabled"
                                            wire:target="changeStatus">

                                            @if($tournament->status === 'draft')
                                                <i class="feather-edit-3 me-1"></i> Draft
                                            @elseif($tournament->status === 'registration_open')
                                                <i class="feather-unlock me-1"></i> Registration Open
                                            @elseif($tournament->status === 'locked')
                                                <i class="feather-lock me-1"></i> Locked
                                            @elseif($tournament->status === 'completed')
                                                <i class="feather-check-circle me-1"></i> Completed
                                            @endif
                                        </button>

                                        <ul class="dropdown-menu">
                                            <li>
                                                <a class="dropdown-item"
                                                href="#"
                                                wire:click.prevent="changeStatus({{ $tournament->id }}, 'draft')">
                                                    <i class="feather-edit-3 me-2"></i> Draft
                                                </a>
                                            </li>
                                            <li>
                                                <a class="dropdown-item"
                                                href="#"
                                                wire:click.prevent="changeStatus({{ $tournament->id }}, 'registration_open')">
                                                    <i class="feather-unlock me-2"></i> Registration Open
                                                </a>
                                            </li>
                                            <li>
                                                <a class="dropdown-item"
                                                href="#"
                                                wire:click.prevent="changeStatus({{ $tournament->id }}, 'locked')">
                                                    <i class="feather-lock me-2"></i> Locked
                                                </a>
                                            </li>
                                            <li>
                                                <a class="dropdown-item"
                                                href="#"
                                                wire:click.prevent="changeStatus({{ $tournament->id }}, 'completed')">
                                                    <i class="feather-check-circle me-2"></i> Completed
                                                </a>
                                            </li>
                                        </ul>
                                    </div>
                                </td>
                                <td>{{ $tournament->start_date->format('d M Y h:i A') }}</td>
                                <td>{{ $tournament->end_date->format('d M Y h:i A') }}</td>
                                <td>{{ $tournament->created_at->format('d M Y') }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center">No tournaments found.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{ $tournaments->links() }}

        </div>
    </div>
</div>
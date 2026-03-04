<div class="nxl-content">

    <!-- Page Header -->
    <div class="page-header">
        <div class="page-header-left d-flex align-items-center">
            <div class="page-header-title">
                <h5 class="m-b-10">Teams</h5>
            </div>
            <ul class="breadcrumb">
                <li class="breadcrumb-item"><a href="./">Home</a></li>
                <li class="breadcrumb-item">Teams</li>
            </ul>
        </div>

        <div class="page-header-right ms-auto">
            <div class="d-flex align-items-center gap-2">

                <!-- Search -->
                <input type="text"
                       class="form-control"
                       placeholder="Search teams..."
                       wire:model.live="search"
                       style="width:220px;">

                <!-- Filters -->
                <div class="btn-group">
                    <button type="button" class="btn btn-light" data-bs-toggle="dropdown">
                        Filters <i class="feather-filter ms-1"></i>
                    </button>

                    <div class="dropdown-menu p-3 dropdown-menu-end" style="min-width:220px;">
                        <div class="mb-2">
                            <label class="form-label mb-1">Status</label>
                            <select class="form-control" wire:model="filterStatus">
                                <option value="all">All</option>
                                <option value="active">Active</option>
                                <option value="inactive">Inactive</option>
                            </select>
                        </div>

                        <div class="form-check">
                            <input class="form-check-input"
                                   type="checkbox"
                                   id="filterNew"
                                   wire:model="filterNew">
                            <label class="form-check-label" for="filterNew">
                                New (last 30 days)
                            </label>
                        </div>

                        <div class="mt-2">
                            <label class="form-label mb-1">Per page</label>
                            <select class="form-control" wire:model="perPage">
                                <option>10</option>
                                <option>25</option>
                                <option>50</option>
                                <option>100</option>
                            </select>
                        </div>
                    </div>
                </div>

                <a href="{{ route('teams.create') }}" wire:navigate class="btn btn-primary">
                    <i class="feather-plus me-2"></i>
                    <span>Create Team</span>
                </a>
            </div>
        </div>
    </div>


    <!-- Main Content -->
    <div class="main-content">
        <div class="card stretch stretch-full">
            <div class="card-body p-0">
                <div class="table-responsive">

                    <table class="table table-hover">
                        <thead>
                        <tr>
                            <th width="30">
                                <input type="checkbox" wire:model="selectAll">
                            </th>

                            <th wire:click="sortBy('name')" style="cursor:pointer">
                                Team Name
                                @if($sortField==='name')
                                    <small>({{ $sortDirection }})</small>
                                @endif
                            </th>

                            <th>Team Head</th>

                            <th wire:click="sortBy('city')" style="cursor:pointer">
                                City
                                @if($sortField==='city')
                                    <small>({{ $sortDirection }})</small>
                                @endif
                            </th>

                            <th>State</th>
                            <th>Country</th>

                            <th wire:click="sortBy('created_at')" style="cursor:pointer">
                                Created
                                @if($sortField==='created_at')
                                    <small>({{ $sortDirection }})</small>
                                @endif
                            </th>

                            <th>Status</th>
                            <th class="text-end">Actions</th>
                        </tr>
                        </thead>

                        <tbody>
                        @forelse($teams as $team)
                            <tr>
                                <td>
                                    <input type="checkbox"
                                           value="{{ $team->id }}"
                                           wire:model="selected">
                                </td>

                                <!-- Team Name -->
                                <td>
                                    <a href="{{ route('teams.show', $team->id) }}"
                                       wire:navigate
                                       class="fw-semibold text-decoration-none">
                                        {{ $team->name }}
                                    </a>
                                </td>

                                <!-- Team Head -->
                                <td>
                                    {{ optional($team->teamHead)->full_name ?? 'N/A' }} <br>
                                    <small class="text-muted">
                                        {{ optional($team->teamHead)->email }}
                                    </small>
                                </td>

                                <!-- City -->
                                <td>{{ $team->city->name ?? '-' }}</td>
                                <td>{{ $team->state->name ?? '-' }}</td>

                                <!-- Country -->
                                <td>{{ $team->country->name ?? '-' }}</td>

                                <!-- Created -->
                                <td>
                                    {{ optional($team->created_at)->format('d M, Y') }}
                                </td>

                                <!-- Status -->
                                <td>
                                    <div class="form-check form-switch">
                                        <input class="form-check-input"
                                               type="checkbox"
                                               wire:click="toggleStatus({{ $team->id }})"
                                               {{ $team->is_active ? 'checked' : '' }}>
                                    </div>
                                </td>

                                <!-- Actions -->
                                <td class="text-end">
                                    <div class="d-flex justify-content-end gap-2">

                                        <a href="{{ route('teams.show', $team->id) }}"
                                           wire:navigate
                                           class="btn btn-sm btn-light">
                                            <i class="feather-eye"></i>
                                        </a>

                                        <a href="{{ route('teams.edit', $team->id) }}"
                                           wire:navigate
                                           class="btn btn-sm btn-light">
                                            <i class="feather-edit-3"></i>
                                        </a>

                                        <button class="btn btn-sm btn-light"
                                                wire:click="confirmDelete({{ $team->id }})">
                                            <i class="feather-trash-2 text-danger"></i>
                                        </button>
                                    </div>
                                </td>
                            </tr>

                        @empty
                            <tr>
                                <td colspan="8" class="text-center py-4">
                                    No teams found.
                                </td>
                            </tr>
                        @endforelse
                        </tbody>
                    </table>
                </div>

                <!-- Bulk + Pagination -->
                <div class="d-flex justify-content-between align-items-center p-3">

                    <div class="d-flex align-items-center gap-2">
                        <div class="dropdown">
                            <button class="btn btn-outline-secondary dropdown-toggle"
                                    data-bs-toggle="dropdown">
                                Bulk Actions
                            </button>

                            <ul class="dropdown-menu">
                                <li>
                                    <a class="dropdown-item"
                                       wire:click.prevent="confirmBulkAction('delete')">
                                        Delete Selected
                                    </a>
                                </li>
                                <li>
                                    <a class="dropdown-item"
                                       wire:click.prevent="confirmBulkAction('set_active')">
                                        Set Active
                                    </a>
                                </li>
                                <li>
                                    <a class="dropdown-item"
                                       wire:click.prevent="confirmBulkAction('set_inactive')">
                                        Set Inactive
                                    </a>
                                </li>
                            </ul>
                        </div>

                        <small class="text-muted">
                            {{ $teams->total() }} results
                        </small>
                    </div>

                    <div>
                        {{ $teams->links() }}
                    </div>

                </div>
            </div>
        </div>
    </div>


    <!-- Delete Modal -->
    <div class="modal fade" id="deleteModal" tabindex="-1" wire:ignore.self>
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5>Confirm Delete</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    Are you sure you want to delete this team?
                </div>
                <div class="modal-footer">
                    <button class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button class="btn btn-danger"
                            wire:click="delete"
                            data-bs-dismiss="modal">
                        Yes, Delete
                    </button>
                </div>
            </div>
        </div>
    </div>

</div>
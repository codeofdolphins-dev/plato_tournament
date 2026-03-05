<div class="nxl-content">
    <div class="page-header">
        <div class="page-header-left d-flex align-items-center">
            <div class="page-header-title">
                <h5 class="m-b-10">Fight Categories</h5>
            </div>
            <ul class="breadcrumb">
                <li class="breadcrumb-item"><a href="#">Home</a></li>
                <li class="breadcrumb-item">Fight Master</li>
            </ul>
        </div>
        <div class="page-header-right ms-auto">
            <div class="d-flex align-items-center gap-2">
                <input type="text"
                    class="form-control"
                    placeholder="Search fight category..."
                    wire:model.live="search"
                    style="width:220px;">
                <div class="btn-group">
                    <button class="btn btn-light dropdown-toggle" data-bs-toggle="dropdown">
                        Filters
                    </button>
                    <div class="dropdown-menu p-3 dropdown-menu-end">
                        <label>Status</label>
                        <select class="form-control" wire:model="filterStatus">
                            <option value="all">All</option>
                            <option value="active">Active</option>
                            <option value="inactive">Inactive</option>
                        </select>
                        <label class="mt-2">Per Page</label>
                        <select class="form-control" wire:model="perPage">
                            <option>10</option>
                            <option>25</option>
                            <option>50</option>
                            <option>100</option>
                        </select>
                    </div>
                </div>
                <a href="{{ route('fight.master.create') }}"
                    wire:navigate
                    class="btn btn-primary">

                    <i class="feather-plus me-2"></i>
                    Create Fight
                </a>
            </div>
        </div>
    </div>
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
                                    Fight Category
                                </th>
                                <th>Sport</th>
                                <th wire:click="sortBy('created_at')" style="cursor:pointer">
                                    Created
                                </th>
                                <th>Status</th>
                                <th class="text-end">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($fights as $fight)
                            <tr>
                                <td>
                                    <input type="checkbox"
                                        value="{{ $fight->id }}"
                                        wire:model="selected">
                                </td>
                                <td class="fw-semibold">
                                    {{ $fight->name }}
                                </td>
                                <td>
                                    {{ $fight->sport->name ?? '-' }}
                                </td>
                                <td>
                                    {{ $fight->created_at->format('d M Y') }}
                                </td>
                                <td>
                                    <div class="form-check form-switch">
                                        <input class="form-check-input"
                                            type="checkbox"
                                            wire:click="toggleStatus({{ $fight->id }})"
                                            {{ $fight->is_active ? 'checked' : '' }}>
                                    </div>
                                </td>
                                <td class="text-end">
                                    <div class="d-flex justify-content-end gap-2">
                                        <a href="{{ route('fight.master.edit',$fight->id) }}" wire:navigate
                                            class="btn btn-sm btn-light">
                                            <i class="feather-edit"></i>
                                        </a>
                                        <button
                                            class="btn btn-sm btn-light"
                                            wire:click="confirmDelete({{ $fight->id }})">
                                            <i class="feather-trash text-danger"></i>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="6" class="text-center py-4">
                                    No Fight Category Found
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                <div class="d-flex justify-content-between align-items-center p-3">
                    <div>
                        <div class="dropdown">
                            <button class="btn btn-outline-secondary dropdown-toggle"
                                data-bs-toggle="dropdown">
                                Bulk Actions
                            </button>
                            <ul class="dropdown-menu">
                                <li>
                                    <a class="dropdown-item"
                                        wire:click.prevent="confirmBulkAction('delete')">
                                        Delete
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
                    </div>
                    <div>
                        {{ $fights->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
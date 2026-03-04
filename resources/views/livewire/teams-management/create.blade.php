<div class="nxl-content">

    <!-- Page Header -->
    <div class="page-header">
        <div class="page-header-left">
            <h5>Create Team</h5>
        </div>
        <div class="page-header-right ms-auto">
            <a href="{{ route('teams') }}" wire:navigate class="btn btn-light">
                <i class="feather-arrow-left me-2"></i> Back
            </a>
        </div>
    </div>

    <div class="main-content">
        <div class="card">
            <div class="card-body">

                <form wire:submit.prevent="save">

                    <div class="row">

                        <!-- Team Name -->
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Team Name *</label>
                            <input type="text" class="form-control" wire:model="name">
                            @error('name') <small class="text-danger">{{ $message }}</small> @enderror
                        </div>

                        <!-- Team Head -->
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Team Head *</label>
                            <select class="form-control" wire:model="team_head_id">
                                <option value="">Select Team Head</option>
                                @foreach($teamHeads as $head)
                                    <option value="{{ $head->id }}">
                                        {{ $head->full_name }} ({{ $head->email }})
                                    </option>
                                @endforeach
                            </select>
                            @error('team_head_id') <small class="text-danger">{{ $message }}</small> @enderror
                        </div>

                        <!-- Country -->
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Country *</label>
                            <select wire:model.live="country_id" class="form-control">
                                <option value="">Select Country</option>
                                @foreach ($countries as $country)
                                    <option value="{{ $country->id }}">
                                        {{ $country->name }}</option>
                                @endforeach
                            </select>
                            @error('country_id')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>

                        <!-- State -->
                        <div class="col-md-6 mb-3">
                            <label class="form-label">State</label>
                            <select wire:model.live="state_id" class="form-control">
                                <option value="">Select State</option>
                                @foreach ($states as $state)
                                    <option value="{{ $state->id }}">
                                        {{ $state->name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('state_id')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>

                        <!-- City -->
                        <div class="col-md-6 mb-3">
                            <label class="form-label">City *</label>
                            <select wire:model="city_id" class="form-control">
                                <option value="">Select City</option>
                                @foreach ($cities as $city)
                                    <option value="{{ $city->id }}">
                                        {{ $city->name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('city_id')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>

                        <!-- District -->
                        <div class="col-md-6 mb-3">
                            <label class="form-label">District</label>
                            <input type="text" class="form-control" wire:model="district">
                        </div>

                        <!-- Photo -->
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Team Photo</label>
                            <input type="file" class="form-control" wire:model="photo">
                            @error('photo') <small class="text-danger">{{ $message }}</small> @enderror
                        </div>

                        <!-- Signature -->
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Team Signature</label>
                            <input type="file" class="form-control" wire:model="signature">
                            @error('signature') <small class="text-danger">{{ $message }}</small> @enderror
                        </div>

                        <!-- Active Toggle -->
                        <div class="col-md-12 mb-3">
                            <div class="form-check form-switch">
                                <input type="checkbox"
                                       class="form-check-input"
                                       wire:model="is_active">
                                <label class="form-check-label">
                                    Active
                                </label>
                            </div>
                        </div>

                    </div>

                    <div class="text-end">
                        <button type="submit" class="btn btn-primary">
                            <i class="feather-save me-2"></i> Save Team
                        </button>
                    </div>

                </form>

            </div>
        </div>
    </div>

</div>
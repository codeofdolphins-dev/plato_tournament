<div class="nxl-content">

    <div class="page-header d-flex justify-content-between">
        <h5>Create Tournament</h5>

        <a href="{{ route('tournaments.index') }}" wire:navigate class="btn btn-light">
            Back
        </a>
    </div>

    <div class="card">
        <div class="card-body">

            <form wire:submit.prevent="save">

                <div class="row">

                    <div class="col-md-6 mb-3">
                        <label>Name *</label>
                        <input type="text" class="form-control" wire:model="name">
                        @error('name') <small class="text-danger">{{ $message }}</small> @enderror
                    </div>

                    <div class="col-md-6 mb-3">
                        <label>Sport Type *</label>
                        <select class="form-control" wire:model="sport_type">
                            <option value="">Select</option>
                            <option value="Kickboxing">Kickboxing</option>
                            <option value="Grappling">Grappling</option>
                            <option value="MMA">MMA</option>
                        </select>
                        @error('sport_type') <small class="text-danger">{{ $message }}</small> @enderror
                    </div>

                    <div class="col-md-6 mb-3">
                        <label>Registration Type *</label>
                        <select class="form-control" wire:model="registration_type">
                            <option value="">Select</option>
                            <option value="athlete">Athlete</option>
                            <option value="team_head">Team Head</option>
                        </select>
                        @error('registration_type') <small class="text-danger">{{ $message }}</small> @enderror
                    </div>

                    <div class="col-md-6 mb-3">
                        <label>Status *</label>
                        <select class="form-control" wire:model="status">
                            <option value="draft">Draft</option>
                            <option value="registration_open">Registration Open</option>
                            <option value="locked">Locked</option>
                            <option value="completed">Completed</option>
                        </select>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label>Start Date & Time *</label>
                        <input type="datetime-local" class="form-control" wire:model="start_date">
                        @error('start_date') <small class="text-danger">{{ $message }}</small> @enderror
                    </div>

                    <div class="col-md-6 mb-3">
                        <label>End Date & Time *</label>
                        <input type="datetime-local" class="form-control" wire:model="end_date">
                        @error('end_date') <small class="text-danger">{{ $message }}</small> @enderror
                    </div>

                </div>

                <div class="text-end">
                    <button type="submit" class="btn btn-primary">
                        Save Tournament
                    </button>
                </div>

            </form>

        </div>
    </div>
</div>
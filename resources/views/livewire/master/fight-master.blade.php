<div class="card p-4">

    <h4 class="mb-4">Fight Master Management</h4>

    @if(session()->has('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="row mb-4">
        <div class="col-md-4">
            <label>Sport</label>
            <select wire:model="sport_id" class="form-control">
                <option value="">Select Sport</option>
                @foreach($sports as $sport)
                    <option value="{{ $sport->id }}">{{ $sport->name }}</option>
                @endforeach
            </select>
        </div>
    </div>

    <hr>

    {{-- Fight Category --}}
    <div class="row mb-3">
        <div class="col-md-6">
            <label>New Fight Category</label>
            <input type="text" wire:model="fight_name" class="form-control">
        </div>
        <div class="col-md-3 mt-4">
            <button wire:click="saveFightCategory" class="btn btn-primary">
                Add Fight Category
            </button>
        </div>
    </div>

    <hr>

    {{-- Weight Category --}}
    <div class="row mb-3">

        <div class="col-md-3">
            <label>Fight Category</label>
            <select wire:model="fight_category_id" class="form-control">
                <option value="">Select Fight Category</option>
                @foreach($fightCategories as $cat)
                    <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                @endforeach
            </select>
            @error('fight_category_id') <small class="text-danger">{{ $message }}</small> @enderror
        </div>

        <div class="col-md-3">
            <label>Weight Category Name</label>
            <input type="text" wire:model="weight_name" class="form-control">
            @error('weight_name') <small class="text-danger">{{ $message }}</small> @enderror
        </div>

        <div class="col-md-2">
            <label>Min Weight (kg)</label>
            <input type="number" wire:model="min_weight" class="form-control">
            @error('min_weight') <small class="text-danger">{{ $message }}</small> @enderror
        </div>

        <div class="col-md-2">
            <label>Max Weight (kg)</label>
            <input type="number" wire:model="max_weight" class="form-control">
            @error('max_weight') <small class="text-danger">{{ $message }}</small> @enderror
        </div>

        <div class="col-md-2 mt-4">
            <button wire:click="saveWeightCategory" class="btn btn-success w-100">
                Add Weight
            </button>
        </div>

    </div>

    <hr>

   {{-- Height Category --}}
    <div class="row mb-3">

        <div class="col-md-3">
            <label>Weight Category</label>
            <select wire:model="weight_category_id" class="form-control">
                <option value="">Select Weight Category</option>
                @foreach($weightCategories as $weight)
                    <option value="{{ $weight->id }}">{{ $weight->name }}</option>
                @endforeach
            </select>
            @error('weight_category_id') <small class="text-danger">{{ $message }}</small> @enderror
        </div>

        <div class="col-md-3">
            <label>Height Category Name</label>
            <input type="text" wire:model="height_name" class="form-control">
            @error('height_name') <small class="text-danger">{{ $message }}</small> @enderror
        </div>

        <div class="col-md-2">
            <label>Min Height (cm)</label>
            <input type="number" wire:model="min_height" class="form-control">
            @error('min_height') <small class="text-danger">{{ $message }}</small> @enderror
        </div>

        <div class="col-md-2">
            <label>Max Height (cm)</label>
            <input type="number" wire:model="max_height" class="form-control">
            @error('max_height') <small class="text-danger">{{ $message }}</small> @enderror
        </div>

        <div class="col-md-2 mt-4">
            <button wire:click="saveHeightCategory" class="btn btn-warning w-100">
                Add Height
            </button>
        </div>

    </div>

</div>
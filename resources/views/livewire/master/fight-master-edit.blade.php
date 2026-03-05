<div class="nxl-content">
    <!-- Page Header -->
    <div class="page-header">
        <div class="page-header-left d-flex align-items-center">
            <div class="page-header-title">
                <h5 class="m-b-10">Fight Master Edit</h5>
            </div>
            <ul class="breadcrumb">
                <li class="breadcrumb-item"><a href="./">Home</a></li>
                <li class="breadcrumb-item">Edit</li>
            </ul>
        </div>

        <div class="page-header-right ms-auto">
            <a href="{{ route('fight.master') }}" wire:navigate class="btn btn-light">
                <i class="feather-arrow-left me-2"></i> Back
            </a>
        </div>
    </div>
    

    <!-- Main Content -->
    <div class="main-content">
        <div class="row">
            <div class="col-lg-12">
                <div class="row mb-4">
                    <div class="col-md-4">
                        <label>Sport</label>
                        <select wire:model="sport_id" class="form-control">
                            <option value="">Select Sport</option>
                            @foreach($sports as $sport)
                            <option value="{{ $sport->id }}">
                                {{ $sport->name }}
                            </option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <hr>

                {{-- Fight Category --}}
                <div class="row mb-4">
                    <div class="col-md-6">
                        <label>Fight Category</label>
                        <input type="text" wire:model="fight_name" class="form-control">
                    </div>
                    <div class="col-md-3 mt-4">
                        <button wire:click="updateFightCategory" class="btn btn-primary">
                            Update Fight
                        </button>
                    </div>
                </div>
                <hr>

                {{-- Weight Category --}}
                <div class="row mb-3">
                    <div class="col-md-2">
                        <label>Fight Category</label>
                        <select wire:model="fight_category_id" class="form-control">
                            <option value="">Select Fight Category</option>
                            @foreach($fightCategories as $cat)
                            <option value="{{ $cat->id }}">
                                {{ $cat->name }}
                            </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-2">
                        <label>Weight Category</label>
                        <select wire:model.live="weight_category_id" class="form-control">
                            <option value="">Select Weight</option>
                            @foreach($weightCategories as $weight)
                            <option value="{{ $weight->id }}">
                                {{ $weight->name }}
                            </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-2">
                        <label>Weight Category Name</label>
                        <input type="text" wire:model="weight_name" class="form-control"
                            placeholder="Enter Weight Category">
                    </div>

                    <div class="col-md-2">
                        <label>Min Weight</label>
                        <input type="number" wire:model="min_weight" class="form-control">
                    </div>

                    <div class="col-md-2">
                        <label>Max Weight</label>
                        <input type="number" wire:model="max_weight" class="form-control">
                    </div>

                    <div class="col-md-2 mt-4">
                        <button wire:click="updateWeightCategory" class="btn btn-success w-100">
                            Update Weight
                        </button>
                    </div>
                </div>
                <hr>


                {{-- Height Category --}}
                <div class="row mb-3">
                    <div class="col-md-2">
                        <label>Weight Category</label>
                        <select wire:model="weight_category_id" class="form-control">
                            <option value="">Select Weight</option>
                            @foreach($weightCategories as $weight)
                            <option value="{{ $weight->id }}">
                                {{ $weight->name }}
                            </option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Height Category Dropdown -->
                    <div class="col-md-2">
                        <label>Height Category</label>
                        <select wire:model.live="height_category_id" class="form-control">
                            <option value="">Select Height</option>
                            @foreach($heightCategories as $height)
                            <option value="{{ $height->id }}">
                                {{ $height->name }}
                            </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-2">
                        <label>Height Name</label>
                        <input type="text" wire:model="height_name" class="form-control">
                    </div>

                    <div class="col-md-2">
                        <label>Min Height</label>
                        <input type="number" wire:model="min_height" class="form-control">
                    </div>

                    <div class="col-md-2">
                        <label>Max Height</label>
                        <input type="number" wire:model="max_height" class="form-control">
                    </div>

                    <div class="col-md-2 mt-4">
                        <button wire:click="updateHeightCategory" class="btn btn-warning w-100">
                            Update Height
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<div class="nxl-content">

    <!-- Page Header -->
    <div class="page-header">
        <div class="page-header-left d-flex align-items-center">
            <div class="page-header-title">
                <h5 class="m-b-10">Fight Master Create</h5>
            </div>
            <ul class="breadcrumb">
                <li class="breadcrumb-item"><a href="./">Home</a></li>
                <li class="breadcrumb-item">Create</li>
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

        <div class="card">
            <div class="card-body">

                {{-- SPORT --}}
                <div class="row mb-4">

                    <div class="col-md-4">
                        <label class="form-label fw-bold">Sport</label>
                        <select wire:model.live="sport_id" class="form-control">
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

                {{-- FIGHT CATEGORY --}}
                <div class="row mb-4">

                    <div class="col-md-4">
                        <label class="form-label fw-bold">Fight Category</label>

                        <select wire:model.live="fight_category_id" class="form-control">
                            <option value="">Select Fight</option>

                            @foreach($fightCategories as $fight)
                            <option value="{{ $fight->id }}">
                                {{ $fight->name }}
                            </option>
                            @endforeach

                            <option value="new">+ Create New</option>
                        </select>
                    </div>

                    @if($isNewFight)

                    <div class="col-md-4">
                        <label class="form-label fw-bold">New Fight Category</label>

                        <input type="text"
                            class="form-control"
                            placeholder="Enter Fight Category"
                            wire:model="fight_name">
                    </div>

                    @endif

                </div>

                <hr>

                {{-- WEIGHT CATEGORY --}}
                <div class="row mb-4">

                    @if(!$isNewFight)

                    <div class="col-md-4">
                        <label class="form-label fw-bold">Weight Category</label>

                        <select wire:model.live="weight_category_id" class="form-control">
                            <option value="">Select Weight</option>

                            @foreach($weightCategories as $weight)
                            <option value="{{ $weight->id }}">
                                {{ $weight->name }}
                            </option>
                            @endforeach

                            <option value="new">+ Create New</option>
                        </select>
                    </div>

                    @endif


                    @if($isNewFight || $isNewWeight)

                    <div class="col-md-3">
                        <label class="form-label fw-bold">Weight Name</label>

                        <input type="text"
                            class="form-control"
                            placeholder="Weight Category"
                            wire:model="weight_name">
                    </div>

                    <div class="col-md-2">
                        <label class="form-label fw-bold">Min Weight</label>

                        <input type="number"
                            class="form-control"
                            placeholder="Min"
                            wire:model="min_weight">
                    </div>

                    <div class="col-md-2">
                        <label class="form-label fw-bold">Max Weight</label>

                        <input type="number"
                            class="form-control"
                            placeholder="Max"
                            wire:model="max_weight">
                    </div>

                    @endif

                </div>

                <hr>

                {{-- HEIGHT CATEGORY --}}
                <div class="row mb-4">

                    @if(!$isNewWeight)

                    <div class="col-md-4">
                        <label class="form-label fw-bold">Height Category</label>

                        <select wire:model.live="height_category_id" class="form-control">

                            <option value="">Select Height</option>

                            @foreach($heightCategories as $height)
                            <option value="{{ $height->id }}">
                                {{ $height->name }}
                            </option>
                            @endforeach

                            <option value="new">+ Create New</option>

                        </select>
                    </div>

                    @endif


                    @if($isNewWeight || $isNewHeight)

                    <div class="col-md-3">
                        <label class="form-label fw-bold">Height Name</label>

                        <input type="text"
                            class="form-control"
                            placeholder="Height Category"
                            wire:model="height_name">
                    </div>

                    <div class="col-md-2">
                        <label class="form-label fw-bold">Min Height</label>

                        <input type="number"
                            class="form-control"
                            placeholder="Min"
                            wire:model="min_height">
                    </div>

                    <div class="col-md-2">
                        <label class="form-label fw-bold">Max Height</label>

                        <input type="number"
                            class="form-control"
                            placeholder="Max"
                            wire:model="max_height">
                    </div>

                    @endif

                </div>

                <hr>

                {{-- SAVE BUTTON --}}
                <div class="row">
                    <div class="col-md-3">

                        <button wire:click="saveData"
                            class="btn btn-primary w-100">

                            <i class="feather-save me-2"></i>
                            Save Fight Master

                        </button>

                    </div>
                </div>

            </div>
        </div>

    </div>
</div>
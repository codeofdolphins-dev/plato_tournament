<div class="nxl-content">
    <div class="page-header">
        <div class="page-header-left d-flex align-items-center">
            <div class="page-header-title">
                <h5 class="m-b-10">Tournament Athlete Registration</h5>
            </div>
        </div>
    </div>

    <div class="main-content">
        <form wire:submit.prevent="save">
            <div class="card">

                {{-- ================= TABS ================= --}}
                <div class="card-header p-0">
                    <ul class="nav nav-tabs flex-wrap w-100 text-center">
                        @for($i=1; $i<=8; $i++)
                            <li class="nav-item flex-fill">
                            <span class="nav-link {{ $currentStep == $i ? 'active' : '' }}">
                                Step {{ $i }}
                            </span>
                            </li>
                            @endfor
                    </ul>
                </div>

                <div class="card-body">

                    {{-- ========================================================= --}}
                    {{-- STEP 1 : REGISTRATION TYPE --}}
                    {{-- ========================================================= --}}
                    @if($currentStep == 1)

                        <h5 class="mb-3">Registration Type</h5>

                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label>Athlete Status *</label>
                                <select wire:model="athlete_status" class="form-control">
                                    <option value="">Select</option>
                                    <option value="new">New Athlete</option>
                                    <option value="old">Old Athlete</option>
                                </select>
                                @error('athlete_status') <small class="text-danger">{{ $message }}</small> @enderror
                            </div>
                        </div>

                        @if($athlete_status == 'old')
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label>Search Athlete *</label>
                                <input type="text" wire:model="search_old"
                                    placeholder="Name / License No / Govt ID"
                                    class="form-control">
                            </div>
                        </div>
                        @endif

                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label>Select Team *</label>
                                <select wire:model="team_id" class="form-control">
                                    <option value="">Select Team</option>
                                    @foreach($teams as $team)
                                    <option value="{{ $team->id }}">{{ $team->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                    @endif

                    {{-- ========================================================= --}}
                    {{-- STEP 2 : ATHLETE DETAILS --}}
                    {{-- ========================================================= --}}
                    @if($currentStep == 2)

                    <h5 class="mb-3">Athlete Details</h5>

                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label>Full Name *</label>
                            <input type="text" wire:model="full_name" class="form-control">
                        </div>
                        <div class="col-md-6">
                            <label>Date of Birth *</label>
                            <input type="date" wire:model="dob" class="form-control">
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label>Sex *</label>
                            <select wire:model="sex" class="form-control">
                                <option value="">Select</option>
                                <option value="Male">Male</option>
                                <option value="Female">Female</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label>City *</label>
                            <input type="text" wire:model="city" class="form-control">
                        </div>
                    </div>

                    @endif

                    {{-- ========================================================= --}}
                    {{-- STEP 3 : FIGHT DETAILS --}}
                    {{-- ========================================================= --}}
                    @if($currentStep == 3)

                    <h5 class="mb-3">Fight Details</h5>

                    <div class="row mb-3">

                        <!-- Sport -->
                        <div class="col-md-6">
                            <label>Sport *</label>
                            <select wire:model.live="sport_id" class="form-control">
                                <option value="">Select Sport</option>
                                @foreach($sports as $sport)
                                <option value="{{ $sport->id }}">{{ $sport->name }}</option>
                                @endforeach
                            </select>
                            @error('sport_id') <small class="text-danger">{{ $message }}</small> @enderror
                        </div>

                        <!-- Fight Category -->
                        <div class="col-md-6">
                            <label>Fight Category *</label>
                            <select wire:model.live="fight_category_id" class="form-control">
                                <option value="">Select</option>
                                @foreach($fightCategories as $cat)
                                <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                                @endforeach
                            </select>
                            @error('fight_category_id') <small class="text-danger">{{ $message }}</small> @enderror
                        </div>

                    </div>

                    <div class="row mb-3">

                        <!-- Weight Category -->
                        <div class="col-md-6">
                            <label>Weight Category *</label>
                            <select wire:model.live="weight_category_id" class="form-control">
                                <option value="">Select</option>
                                @foreach($weightCategories as $weight)
                                <option value="{{ $weight->id }}">{{ $weight->name }}</option>
                                @endforeach
                            </select>
                            @error('weight_category_id') <small class="text-danger">{{ $message }}</small> @enderror
                        </div>

                        <!-- Height Category -->
                        <div class="col-md-6">
                            <label>Height Category *</label>
                            <select wire:model="height_category_id" class="form-control">
                                <option value="">Select</option>
                                @foreach($heightCategories as $height)
                                <option value="{{ $height->id }}">{{ $height->name }}</option>
                                @endforeach
                            </select>
                            @error('height_category_id') <small class="text-danger">{{ $message }}</small> @enderror
                        </div>

                    </div>

                    @endif

                    {{-- ========================================================= --}}
                    {{-- STEP 4 : TSHIRT & MEAL --}}
                    {{-- ========================================================= --}}
                    @if($currentStep == 4)

                    <h5 class="mb-3">T-Shirt & Meal Details</h5>

                    <div class="card p-3 mb-3">

                        <div class="row mb-3">

                            <!-- Complimentary T-Shirt -->
                            <div class="col-md-4">
                                <label>Complimentary T-Shirt Size (Chest in Inches) *</label>
                                <input type="number" wire:model="tshirt_size" class="form-control">
                                @error('tshirt_size') <small class="text-danger">{{ $message }}</small> @enderror
                            </div>

                            <!-- Extra T-Shirt Size -->
                            <div class="col-md-4">
                                <label>Extra T-Shirt Size (Chest in Inches)</label>
                                <input type="number" wire:model="extra_tshirt_size" class="form-control">
                            </div>

                            <!-- Extra T-Shirt Quantity -->
                            <div class="col-md-4">
                                <label>Extra T-Shirt Quantity (Paid)</label>
                                <input type="number" wire:model="extra_tshirt_qty" class="form-control" min="0">
                            </div>

                        </div>
                    </div>

                    <div class="card p-3">

                        <h6 class="mb-3">🍽 Meal Details</h6>

                        <div class="row mb-3">

                            <!-- Athlete Meal Preference -->
                            <div class="col-md-4">
                                <label>Athlete Meal Preference (Free) *</label>
                                <select wire:model="athlete_meal_pref" class="form-control">
                                    <option value="">Select</option>
                                    <option value="Veg">Veg</option>
                                    <option value="Non Veg">Non Veg</option>
                                    <option value="None">None</option>
                                </select>
                                @error('athlete_meal_pref') <small class="text-danger">{{ $message }}</small> @enderror
                            </div>

                            <!-- Extra Veg Meals -->
                            <div class="col-md-4">
                                <label>Extra Veg Meals Qty (Paid)</label>
                                <input type="number" wire:model="extra_meal_veg_qty" class="form-control" min="0">
                            </div>

                            <!-- Extra Non-Veg Meals -->
                            <div class="col-md-4">
                                <label>Extra Non-Veg Meals Qty (Paid)</label>
                                <input type="number" wire:model="extra_meal_nonveg_qty" class="form-control" min="0">
                            </div>

                        </div>

                    </div>

                    @endif

                    {{-- ========================================================= --}}
                    {{-- STEP 5 : CONTACT & EMERGENCY --}}
                    {{-- ========================================================= --}}
                    @if($currentStep == 5)

                    <h5 class="mb-3">Contact & Emergency</h5>

                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label>Mobile No *</label>
                            <input type="text" wire:model="mobile_no" class="form-control">
                        </div>
                        <div class="col-md-6">
                            <label>WhatsApp</label>
                            <input type="text" wire:model="whatsapp_no" class="form-control">
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label>Email *</label>
                            <input type="email" wire:model="email" class="form-control">
                        </div>
                        <div class="col-md-6">
                            <label>Emergency Contact *</label>
                            <input type="text" wire:model="emergency_contact" class="form-control">
                        </div>
                    </div>

                    @endif

                    @if($currentStep == 6)

                        <h5 class="mb-3">Emergency Details</h5>
                        <div class="card p-3">
                            <div class="row mb-3">
                                <!-- Emergency Contact Number -->
                                <div class="col-md-6">
                                    <label>Emergency Contact Number *</label>
                                    <input type="text" wire:model="emergency_contact_no" class="form-control">
                                    @error('emergency_contact_no') 
                                        <small class="text-danger">{{ $message }}</small> 
                                    @enderror
                                </div>
                                <!-- Emergency Person Name -->
                                <div class="col-md-6">
                                    <label>Name of Person *</label>
                                    <input type="text" wire:model="emergency_person_name" class="form-control">
                                    @error('emergency_person_name') 
                                        <small class="text-danger">{{ $message }}</small> 
                                    @enderror
                                </div>
                            </div>

                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <label>Relationship *</label>
                                    <input type="text" wire:model="emergency_relationship" class="form-control">
                                    @error('emergency_relationship') 
                                        <small class="text-danger">{{ $message }}</small> 
                                    @enderror
                                </div>
                                <div class="col-md-6">
                                    <label>Upload Mediclaim Card (If Any)</label>
                                    <input type="file" wire:model="mediclaim_card" class="form-control">

                                    @error('mediclaim_card') 
                                        <small class="text-danger">{{ $message }}</small> 
                                    @enderror

                                    {{-- Preview --}}
                                    @if($mediclaim_card)
                                        <div class="mt-2">
                                            <img src="{{ $mediclaim_card->temporaryUrl() }}" 
                                                width="120" 
                                                class="img-thumbnail">
                                        </div>
                                    @endif
                                </div>
                            </div>
                        </div>

                    @endif

                    @if($currentStep == 7)
                        <h5 class="mb-3">Document Uploads</h5>
                        <div class="card p-3 mb-3">
                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <label>Photo of Athlete *</label>
                                    <input type="file" wire:model="athlete_photo" class="form-control">
                                    @error('athlete_photo') <small class="text-danger">{{ $message }}</small> @enderror
                                    @if($athlete_photo)
                                        <div class="mt-2">
                                            <img src="{{ $athlete_photo->temporaryUrl() }}" 
                                                width="120" 
                                                class="img-thumbnail">
                                        </div>
                                    @endif
                                </div>
                                <div class="col-md-6">
                                    <label>Govt. ID Number *</label>
                                    <input type="text" wire:model="govt_id_no" class="form-control">
                                    @error('govt_id_no') <small class="text-danger">{{ $message }}</small> @enderror
                                </div>
                            </div>
                            @if($athlete_status == 'new')

                                <hr>
                                <h6 class="mb-3">Aadhaar / Alternative ID (Required for New Athlete)</h6>

                                <div class="row mb-3">
                                    <div class="col-md-6">
                                        <label>Aadhaar Card Front</label>
                                        <input type="file" wire:model="aadhaar_front" class="form-control">
                                        @if($aadhaar_front)
                                            <div class="mt-2">
                                                <img src="{{ $aadhaar_front->temporaryUrl() }}" 
                                                    width="120" 
                                                    class="img-thumbnail">
                                            </div>
                                        @endif
                                    </div>
                                    <div class="col-md-6">
                                        <label>Aadhaar Card Back</label>
                                        <input type="file" wire:model="aadhaar_back" class="form-control">
                                        @if($aadhaar_back)
                                            <div class="mt-2">
                                                <img src="{{ $aadhaar_back->temporaryUrl() }}" 
                                                    width="120" 
                                                    class="img-thumbnail">
                                            </div>
                                        @endif
                                    </div>
                                </div>

                                <p class="text-muted">If no Aadhaar, upload any one:</p>
                                <div class="row mb-3">
                                    <div class="col-md-4">
                                        <label>Birth Certificate</label>
                                        <input type="file" wire:model="birth_certificate" class="form-control">
                                        @if($birth_certificate)
                                            <div class="mt-2">
                                                <img src="{{ $birth_certificate->temporaryUrl() }}" 
                                                    width="120" 
                                                    class="img-thumbnail">
                                            </div>
                                        @endif
                                    </div>
                                    <div class="col-md-4">
                                        <label>Passport (First & Last Page)</label>
                                        <input type="file" wire:model="passport_pages" class="form-control">
                                        @if($passport_pages)
                                            <div class="mt-2">
                                                <img src="{{ $passport_pages->temporaryUrl() }}" 
                                                    width="120" 
                                                    class="img-thumbnail">
                                            </div>
                                        @endif
                                    </div>
                                    <div class="col-md-4">
                                        <label>Voter Card (Both Sides)</label>
                                        <input type="file" wire:model="voter_card" class="form-control">
                                        @if($voter_card)
                                            <div class="mt-2">
                                                <img src="{{ $voter_card->temporaryUrl() }}" 
                                                    width="120" 
                                                    class="img-thumbnail">
                                            </div>
                                        @endif
                                    </div>
                                </div>
                                <hr>
                                <div class="row mb-3">
                                    <div class="col-md-6">
                                        <label>Athlete Signature *</label>
                                        <input type="file" wire:model="athlete_signature" class="form-control">
                                        @error('athlete_signature') <small class="text-danger">{{ $message }}</small> @enderror
                                        @if($athlete_signature)
                                            <div class="mt-2">
                                                <img src="{{ $athlete_signature->temporaryUrl() }}" 
                                                    width="120" 
                                                    class="img-thumbnail">
                                            </div>
                                        @endif
                                    </div>
                                    <div class="col-md-6">
                                        <label>
                                            Parent Signature (If Minor)
                                            <input type="checkbox" wire:model="is_minor">
                                        </label>

                                        @if($is_minor)
                                            <input type="file" wire:model="parent_signature" class="form-control mt-2">
                                            @error('parent_signature') <small class="text-danger">{{ $message }}</small> @enderror
                                            @if($parent_signature)
                                                <div class="mt-2">
                                                    <img src="{{ $parent_signature->temporaryUrl() }}" 
                                                        width="120" 
                                                        class="img-thumbnail">
                                                </div>
                                            @endif
                                        @endif
                                    </div>
                                </div>
                            @endif
                            <hr>
                            <div class="row">
                                <div class="col-md-6">
                                    <label>MBBS Doctor's Fitness Certificate *</label>
                                    <input type="file" wire:model="fitness_certificate" class="form-control">
                                    @error('fitness_certificate') <small class="text-danger">{{ $message }}</small> @enderror
                                    @if($fitness_certificate)
                                        <div class="mt-2">
                                            <img src="{{ $fitness_certificate->temporaryUrl() }}" 
                                                width="120" 
                                                class="img-thumbnail">
                                        </div>
                                    @endif
                                </div>
                            </div>
                        </div>
                    @endif

                    @if($currentStep == 8)

                        <h5 class="mb-3">Declaration</h5>
                        <div class="alert alert-warning">
                            I hereby declare that all information provided is true and correct.
                        </div>
                        <div class="form-check mb-3">
                            <input type="checkbox" wire:model="agree" class="form-check-input">
                            <label class="form-check-label">
                                Thoroughly Read, Understood & Agreed
                            </label>
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <label>Upload Full Signature *</label>
                                <input type="file" wire:model="signature" class="form-control">
                            </div>
                        </div>

                    @endif

                </div>

                {{-- ================= FOOTER BUTTONS ================= --}}
                <div class="card-footer d-flex justify-content-between">
                    @if($currentStep > 1)
                    <button type="button" wire:click="previousStep" class="btn btn-light">
                        Previous
                    </button>
                    @endif

                    @if($currentStep < 8)
                        <button type="button" wire:click="nextStep" class="btn btn-primary">
                        Next
                        </button>
                        @else
                        <button type="submit" class="btn btn-success">
                            Submit Registration
                        </button>
                        @endif
                </div>

            </div>
        </form>
    </div>
</div>
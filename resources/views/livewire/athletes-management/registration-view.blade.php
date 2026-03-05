<div class="nxl-content">

    <div class="page-header">
        <div class="page-header-left">
            <h5>Athlete Registration Details</h5>
        </div>
    </div>

    <div class="main-content">

        <div class="row">

            <!-- Athlete Information -->
            <div class="col-lg-6">
                <div class="card">
                    <div class="card-header">
                        <h6>Athlete Information</h6>
                    </div>

                    <div class="card-body">

                        <p><strong>Name:</strong> {{ $registration->athlete->full_name }}</p>
                        <p><strong>DOB:</strong> {{ $registration->athlete->dob }}</p>
                        <p><strong>Gender:</strong> {{ $registration->athlete->sex }}</p>
                        <p><strong>Email:</strong> {{ $registration->athlete->email }}</p>
                        <p><strong>Mobile:</strong> {{ $registration->mobile_no }}</p>
                        <p><strong>WhatsApp:</strong> {{ $registration->whatsapp_no }}</p>

                    </div>
                </div>
            </div>

            <!-- Tournament Information -->
            <div class="col-lg-6">
                <div class="card">
                    <div class="card-header">
                        <h6>Tournament Information</h6>
                    </div>

                    <div class="card-body">

                        <p><strong>Tournament:</strong> {{ $registration->tournament->name }}</p>
                        <p><strong>Team:</strong> {{ $registration->team->name }}</p>
                        <p><strong>Sport:</strong> {{ $registration->sport->name }}</p>
                        <p><strong>Fight Category:</strong> {{ $registration->fight_category_name->name }}</p>
                        <p><strong>Weight Category:</strong> {{ $registration->weight_category_name->name }}</p>
                        <p><strong>Height Category:</strong> {{ $registration->height_category_name->name }}</p>

                    </div>
                </div>
            </div>

        </div>

        <div class="row mt-3">

            <!-- T-Shirt and Meal -->
            <div class="col-lg-6">

                <div class="card">
                    <div class="card-header">
                        <h6>T-Shirt & Meal Details</h6>
                    </div>

                    <div class="card-body">

                        <p><strong>T-Shirt Size:</strong> {{ $registration->tshirt_size }}</p>
                        <p><strong>Extra T-Shirt Qty:</strong> {{ $registration->extra_tshirt_qty }}</p>
                        <p><strong>Extra T-Shirt Size:</strong> {{ $registration->extra_tshirt_size }}</p>

                        <p><strong>Athlete Meal Preference:</strong> {{ $registration->athlete_meal_preference }}</p>
                        <p><strong>Extra Veg Meal Qty:</strong> {{ $registration->extra_meal_veg_qty }}</p>
                        <p><strong>Extra Non-Veg Meal Qty:</strong> {{ $registration->extra_meal_nonveg_qty }}</p>

                    </div>
                </div>

            </div>

            <!-- Emergency Contact -->
            <div class="col-lg-6">

                <div class="card">
                    <div class="card-header">
                        <h6>Emergency Contact</h6>
                    </div>

                    <div class="card-body">

                        <p><strong>Person Name:</strong> {{ $registration->emergency_person_name }}</p>
                        <p><strong>Relationship:</strong> {{ $registration->emergency_relationship }}</p>
                        <p><strong>Contact:</strong> {{ $registration->emergency_contact }}</p>

                    </div>
                </div>

            </div>

        </div>

        <!-- Documents -->
        <div class="row mt-3">

            <div class="col-lg-12">

                <div class="card">

                    <div class="card-header">
                        <h6>Uploaded Documents</h6>
                    </div>

                    <div class="card-body">

                        <div class="row">

                            @if($registration->getFirstMediaUrl('athlete_photo'))
                            <div class="col-md-3">
                                <label>Athlete Photo</label>
                                <img src="{{ $registration->getFirstMediaUrl('athlete_photo') }}" class="img-fluid">
                            </div>
                            @endif

                            @if($registration->getFirstMediaUrl('aadhaar_front'))
                            <div class="col-md-3">
                                <label>Aadhaar Front</label>
                                <img src="{{ $registration->getFirstMediaUrl('aadhaar_front') }}" class="img-fluid">
                            </div>
                            @endif

                            @if($registration->getFirstMediaUrl('aadhaar_back'))
                            <div class="col-md-3">
                                <label>Aadhaar Back</label>
                                <img src="{{ $registration->getFirstMediaUrl('aadhaar_back') }}" class="img-fluid">
                            </div>
                            @endif

                            @if($registration->getFirstMediaUrl('fitness_certificate'))
                            <div class="col-md-3">
                                <label>Fitness Certificate</label>
                                <a href="{{ $registration->getFirstMediaUrl('fitness_certificate') }}" target="_blank">View</a>
                            </div>
                            @endif

                            @if($registration->getFirstMediaUrl('signature'))
                            <div class="col-md-3">
                                <label>Signature</label>
                                <img src="{{ $registration->getFirstMediaUrl('signature') }}" class="img-fluid">
                            </div>
                            @endif

                            @if($registration->getFirstMediaUrl('parent_signature'))
                            <div class="col-md-3">
                                <label>Parent Signature</label>
                                <img src="{{ $registration->getFirstMediaUrl('parent_signature') }}" class="img-fluid">
                            </div>
                            @endif

                        </div>

                    </div>

                </div>

            </div>

        </div>

        <!-- Approval Section -->

        <div class="row mt-4">

            <div class="col-lg-12">

                <div class="card">

                    <div class="card-body text-center">

                        <h6>Status :
                            <span class="badge bg-warning">{{ ucfirst($registration->status) }}</span>
                        </h6>

                        @if($registration->status == 'hold')

                        <button wire:click="approve" class="btn btn-success">
                            Approve
                        </button>

                        <button wire:click="reject" class="btn btn-danger">
                            Reject
                        </button>

                        @endif

                    </div>

                </div>

            </div>

        </div>

    </div>

</div>
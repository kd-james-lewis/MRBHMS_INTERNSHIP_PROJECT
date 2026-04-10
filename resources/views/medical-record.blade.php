<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Medical Record - {{ $patient->first_name }} {{ $patient->last_name }}</title>

    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="{{ asset('css/bootstrap.min.css') }}">
     <script src="{{ asset('js/bootstrap.bundle.min.js') }}"></script>

    <link rel="stylesheet" href="{{ asset('bootstrap-icons/font/bootstrap-icons.css') }}">

    <link rel="stylesheet" href="{{ asset('css/custom-css/dashboard.css') }}">
     <link rel="stylesheet" href="{{ asset('css/custom-css/medical_record.css') }}">
    
      <link rel="stylesheet" href="{{ asset('js/custom-js/medical_record.js') }}">
     
    
    <!-- Quill Editor -->
    <link href="https://cdn.jsdelivr.net/npm/quill@1.3.7/dist/quill.snow.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/quill@1.3.7/dist/quill.min.js"></script>

    
</head>

<body>
    <!-- Go Back Button -->
    <a href="{{ route('dashboard') }}" class="go-back-btn" style="text-decoration: none;">
        <i class="bi bi-arrow-left me-2"></i>Go Back
    </a>

    <div class="medical-record-container">
        <!-- Patient Information Header -->
        <div class="patient-info-header">
            <h2><i class="bi bi-file-medical me-2"></i>Medical Record</h2>
            <div class="patient-info-row">
                <div class="patient-info-item">
                    <label>Patient:</label>
                    <span>{{ $patient->first_name }} {{ $patient->last_name }}</span>
                </div>
                <div class="patient-info-item">
                    <label>Email:</label>
                    <span>{{ $patient->email }}</span>
                </div>
            </div>
            <div class="patient-info-row">
                <div class="patient-info-item">
                    <label>DOB:</label>
                    <span>{{ $patient->date_of_birth ?? 'N/A' }}</span>
                </div>
                <div class="patient-info-item">
                    <label>Phone:</label>
                    <span>{{ $patient->phone_number ?? 'N/A' }}</span>
                </div>
            </div>
        </div>

        <!-- VITALS SECTION (FIRST) -->
        <div class="section-title">
            <i class="bi bi-heart-pulse me-2"></i>Vital Signs
        </div>

        @if ($latestVital)
            <div class="vital-card">
                <div class="vital-field">
                    <label>Blood Group:</label>
                    <span>{{ $latestVital->blood_group ?? 'Not recorded' }}</span>
                </div>
                <div class="vital-field">
                    <label>Temperature:</label>
                    <span>{{ $latestVital->temperature ? $latestVital->temperature . '°C' : 'Not recorded' }}</span>
                </div>
                <div class="vital-field">
                    <label>Blood Pressure:</label>
                    <span>{{ $latestVital->blood_pressure ?? 'Not recorded' }}</span>
                </div>
                <div class="vital-field">
                    <label>Heart Rate:</label>
                    <span>{{ $latestVital->heart_rate ? $latestVital->heart_rate . ' bpm' : 'Not recorded' }}</span>
                </div>
                <div class="vital-field">
                    <label>Respiratory Rate:</label>
                    <span>{{ $latestVital->respiratory_rate ? $latestVital->respiratory_rate . ' breaths/min' : 'Not recorded' }}</span>
                </div>
                <div class="vital-field">
                    <label>Weight:</label>
                    <span>{{ $latestVital->weight ? $latestVital->weight . ' kg' : 'Not recorded' }}</span>
                </div>
                <div class="vital-field">
                    <label>Height:</label>
                    <span>{{ $latestVital->height ? $latestVital->height . ' cm' : 'Not recorded' }}</span>
                </div>
                <div class="vital-field">
                    <label>Oxygen Saturation:</label>
                    <span>{{ $latestVital->oxygen_saturation ? $latestVital->oxygen_saturation . '%' : 'Not recorded' }}</span>
                </div>
                <div class="vital-field" style="margin-top: 10px; border-top: 1px solid #e0e0e0; padding-top: 10px;">
                    <label>Last Recorded:</label>
                    <span>{{ $latestVital->created_at->format('d/m/Y H:i') }} by
                        {{ $latestVital->recordedBy->first_name }} {{ $latestVital->recordedBy->last_name }}</span>
                </div>
            </div>
        @else
            <div class="no-data">
                <i class="bi bi-exclamation-circle me-2"></i>No vital signs recorded yet.
            </div>
        @endif

        @if ($canEditVitals)
            <button class="add-btn" onclick="toggleVitalsForm()">
                <i class="bi bi-plus-circle me-2"></i>Update Vital Signs
            </button>

            <!-- Vitals Form -->
            <div id="vitals-form" class="form-section">
                <h5>Update Vital Signs</h5>
                <form id="vitalsFormElement">
                    @csrf
                    <div class="vitals-form-grid">
                        <div class="form-group">
                            <label>Blood Group</label>
                            <input type="text" name="blood_group" placeholder="e.g., O+, B-">
                        </div>
                        <div class="form-group">
                            <label>Temperature (°C)</label>
                            <input type="number" name="temperature" placeholder="36.5" step="0.1" min="30" max="45">
                        </div>
                        <div class="form-group">
                            <label>Blood Pressure (mmHg)</label>
                            <input type="text" name="blood_pressure" placeholder="e.g., 120/80">
                        </div>
                        <div class="form-group">
                            <label>Heart Rate (bpm)</label>
                            <input type="number" name="heart_rate" placeholder="72" min="30" max="200">
                        </div>
                        <div class="form-group">
                            <label>Respiratory Rate (breaths/min)</label>
                            <input type="number" name="respiratory_rate" placeholder="16" min="5" max="50">
                        </div>
                        <div class="form-group">
                            <label>Weight (kg)</label>
                            <input type="number" name="weight" placeholder="70" step="0.1" min="10" max="500">
                        </div>
                        <div class="form-group">
                            <label>Height (cm)</label>
                            <input type="number" name="height" placeholder="170" min="50" max="250">
                        </div>
                        <div class="form-group">
                            <label>Oxygen Saturation (%)</label>
                            <input type="number" name="oxygen_saturation" placeholder="98" step="0.1" min="50" max="100">
                        </div>
                    </div>
                    <div class="form-actions">
                        <button type="submit" class="add-btn">Save Vitals</button>
                        <button type="button" class="add-btn btn-cancel" onclick="toggleVitalsForm()">Cancel</button>
                    </div>
                </form>
            </div>
        @endif

        <!-- DIAGNOSES SECTION -->
        <div class="section-title">
            <i class="bi bi-stethoscope me-2"></i>Diagnoses
        </div>

        @if ($diagnoses && $diagnoses->count() > 0)
            @foreach ($diagnoses as $diagnosis)
                <div class="document-item">
                    <div class="document-info">
                        <div class="document-title">{{ $diagnosis->title }}</div>
                        <div class="document-meta">
                            <i class="bi bi-calendar me-2"></i>{{ $diagnosis->created_at->format('d/m/Y H:i') }}
                            <i class="bi bi-person ms-3 me-2"></i>{{ $diagnosis->creator->first_name }}
                            {{ $diagnosis->creator->last_name }}
                        </div>
                        @if ($diagnosis->description)
                            <div class="document-description">{{ $diagnosis->description }}</div>
                        @endif
                        @if ($diagnosis->content)
                            <div class="document-content" style="margin-top: 10px; padding: 10px; background: #f9f9f9; border-left: 3px solid var(--primary); border-radius: 4px; font-size: 0.9rem; line-height: 1.5;">
                                {!! substr(strip_tags($diagnosis->content), 0, 200) !!}...
                            </div>
                        @endif
                    </div>
                    <div class="document-actions">
                        @if ($diagnosis->file_path)
                            <a href="{{ route('medical-record-document-download', $diagnosis->id) }}" class="btn btn-sm btn-primary" title="Download">
                                <i class="bi bi-download"></i>
                            </a>
                        @else
                            <button class="btn btn-sm btn-info view-document-btn" data-title="{{ htmlspecialchars($diagnosis->title, ENT_QUOTES, 'UTF-8') }}" data-content="{{ htmlspecialchars($diagnosis->content, ENT_QUOTES, 'UTF-8') }}" title="View Full Content">
                                View
                            </button>
                        @endif
                    </div>
                </div>
            @endforeach
        @else
            <div class="no-data">
                <i class="bi bi-exclamation-circle me-2"></i>No diagnoses recorded yet.
            </div>
        @endif

        @if ($canAddDiagnosis)
            <button class="add-btn" onclick="toggleDiagnosisForm()">
                Add Diagnosis
            </button>

            <!-- Diagnosis Form with Rich Text Editor Modal -->
            <div id="diagnosis-form" class="form-section">
                <h5>Add Diagnosis</h5>
                <form id="diagnosisFormElement">
                    @csrf
                    <input type="hidden" name="document_type" value="diagnosis">
                    <div class="form-group">
                        <label>Diagnosis Title</label>
                        <input type="text" name="title" placeholder="e.g., Hypertension, Diabetes Type 2" required>
                    </div>
                    <div class="form-group">
                        <label>Description/Summary</label>
                        <textarea name="description" placeholder="Brief summary of the diagnosis" rows="2" maxlength="1000"></textarea>
                    </div>
                    <div class="form-group">
                        <label>Detailed Diagnosis Notes</label>
                        <div id="diagnosis-editor" class="quill-editor" style="height: 200px;"></div>
                        <input type="hidden" name="content" id="diagnosis-content">
                    </div>
                    <div class="form-actions">
                        <button type="submit" class="add-btn">Save Diagnosis</button>
                        <button type="button" class="add-btn btn-cancel" onclick="toggleDiagnosisForm()">Cancel</button>
                    </div>
                </form>
            </div>
        @endif

        <!-- CONSULTATIONS SECTION -->
        <div class="section-title">
            Consultations Notes
        </div>

        @if ($consultations && $consultations->count() > 0)
            @foreach ($consultations as $consultation)
                <div class="document-item">
                    <div class="document-info">
                        <div class="document-title">{{ $consultation->title }}</div>
                        <div class="document-meta">
                            <i class="bi bi-calendar me-2"></i>{{ $consultation->created_at->format('d/m/Y H:i') }}
                            <i class="bi bi-person ms-3 me-2"></i>{{ $consultation->creator->first_name }}
                            {{ $consultation->creator->last_name }}
                        </div>
                        @if ($consultation->description)
                            <div class="document-description">{{ $consultation->description }}</div>
                        @endif
                        @if ($consultation->content)
                            <div class="document-content" style="margin-top: 10px; padding: 10px; background: #f9f9f9; border-left: 3px solid var(--primary); border-radius: 4px; font-size: 0.9rem; line-height: 1.5;">
                                {!! substr(strip_tags($consultation->content), 0, 200) !!}...
                            </div>
                        @endif
                    </div>
                    <div class="document-actions">
                        @if ($consultation->file_path)
                            <a href="{{ route('medical-record-document-download', $consultation->id) }}" class="btn btn-sm btn-primary" title="Download">
                                <i class="bi bi-download"></i>
                            </a>
                        @else
                            <button class="btn btn-sm btn-info view-document-btn" data-title="{{ htmlspecialchars($consultation->title, ENT_QUOTES, 'UTF-8') }}" data-content="{{ htmlspecialchars($consultation->content, ENT_QUOTES, 'UTF-8') }}" title="View Full Content">
                                View
                            </button>
                        @endif
                    </div>
                </div>
            @endforeach
        @else
            <div class="no-data">
                <i class="bi bi-exclamation-circle me-2"></i>No consultation notes yet.
            </div>
        @endif

        @if ($canAddConsultation)
            <button class="add-btn" onclick="toggleConsultationForm()">
                <i class="bi bi-plus-circle me-2"></i>Add Consultation Note
            </button>

            <!-- Consultation Form with Rich Text Editor -->
            <div id="consultation-form" class="form-section">
                <h5>Add Consultation Note</h5>
                <form id="consultationFormElement">
                    @csrf
                    <input type="hidden" name="document_type" value="consultation">
                    <div class="form-group">
                        <label>Consultation Title</label>
                        <input type="text" name="title" placeholder="e.g., Follow-up Consultation, Initial Assessment" required>
                    </div>
                    <div class="form-group">
                        <label>Summary</label>
                        <textarea name="description" placeholder="Brief summary of the consultation" rows="2" maxlength="1000"></textarea>
                    </div>
                    <div class="form-group">
                        <label>Detailed Notes</label>
                        <div id="consultation-editor" class="quill-editor" style="height: 200px;"></div>
                        <input type="hidden" name="content" id="consultation-content">
                    </div>
                    <div class="form-actions">
                        <button type="submit" class="add-btn">Save Consultation</button>
                        <button type="button" class="add-btn btn-cancel" onclick="toggleConsultationForm()">Cancel</button>
                    </div>
                </form>
            </div>
        @endif

        <!-- LAB RESULTS SECTION -->
        <div class="section-title">
            Lab Results & Imaging
        </div>

        @if ($labResults && $labResults->count() > 0)
            @foreach ($labResults as $result)
                <div class="document-item">
                    <div class="document-info">
                        <div class="document-title">{{ $result->title }}</div>
                        <div class="document-meta">
                            <i class="bi bi-calendar me-2"></i>{{ $result->created_at->format('d/m/Y H:i') }}
                            <i class="bi bi-person ms-3 me-2"></i>{{ $result->creator->first_name }}
                            {{ $result->creator->last_name }}
                            <span class="ms-3 badge bg-info">{{ strtoupper($result->file_extension) }}</span>
                        </div>
                        @if ($result->description)
                            <div class="document-description">{{ $result->description }}</div>
                        @endif
                    </div>
                    <div class="document-actions">
                        <a href="{{ route('medical-record-document-download', $result->id) }}" class="btn btn-sm btn-primary"
                            title="Download">
                            <i class="bi bi-download"></i>
                        </a>
                    </div>
                </div>
            @endforeach
        @else
            <div class="no-data">
                <i class="bi bi-exclamation-circle me-2"></i>No lab results or imaging yet.
            </div>
        @endif

        @if ($canUploadLabResult)
            <button class="add-btn" onclick="toggleLabResultForm()">
                <i class="bi bi-plus-circle me-2"></i>Upload Lab Result/Imaging
            </button>

            <!-- Lab Result Form -->
            <div id="lab-result-form" class="form-section">
                <h5>Upload Lab Result or Imaging</h5>
                <form id="labResultFormElement">
                    @csrf
                    <input type="hidden" name="document_type" value="lab_result">
                    <div class="form-group">
                        <label>Test Name / Description</label>
                        <input type="text" name="title" placeholder="e.g., Blood Test, X-Ray Chest" required>
                    </div>
                    <div class="form-group">
                        <label>Additional Notes</label>
                        <textarea name="description" placeholder="Any additional notes" rows="3"></textarea>
                    </div>
                    <div class="form-group">
                        <label>File (PDF, Image, or Document)</label>
                        <input type="file" name="file" accept=".pdf,.jpg,.jpeg,.png,.docx,.doc,.gif" required>
                    </div>
                    <div class="form-actions">
                        <button type="submit" class="add-btn">Upload</button>
                        <button type="button" class="add-btn btn-cancel" onclick="toggleLabResultForm()">Cancel</button>
                    </div>
                </form>
            </div>
        @endif

        <!-- LAB TEST REQUESTS SECTION -->
        <div class="section-title">
            <i class="bi bi-flask me-2"></i>Lab Test Requests
        </div>

        @if ($labTests && $labTests->count() > 0)
            @foreach ($labTests as $labTest)
                <div class="document-item">
                    <div class="document-info">
                        <div class="document-title">
                            {{ $labTest->description }}
                            <span class="badge ms-2" style="background-color: {{ $labTest->status === 'pending' ? '#FFC107' : '#28A745' }};">
                                {{ ucfirst($labTest->status) }}
                            </span>
                        </div>
                        <div class="document-meta">
                            <i class="bi bi-calendar me-2"></i>{{ $labTest->created_at->format('d/m/Y H:i') }}
                            <i class="bi bi-person ms-3 me-2"></i>{{ $labTest->doctor->first_name }}
                            {{ $labTest->doctor->last_name }} (Doctor)
                        </div>
                    </div>
                    <div class="document-actions">
                        @if ($labTest->status === 'completed' && $labTest->file_path)
                            <a href="{{ route('lab-test-download', $labTest->id) }}" class="btn btn-sm btn-primary" title="Download Result">
                                <i class="bi bi-download"></i>
                            </a>
                        @elseif ($labTest->status === 'pending' && $canUploadLabTestResult)
                            <button class="btn btn-sm btn-warning" onclick="toggleLabTestUploadForm({{ $labTest->id }})">
                                <i class="bi bi-cloud-upload me-1"></i>Upload Result
                            </button>
                        @endif
                    </div>
                </div>

                @if ($labTest->status === 'pending' && $canUploadLabTestResult)
                    <!-- Lab Test Upload Form -->
                    <div id="lab-test-upload-form-{{ $labTest->id }}" class="form-section">
                        <h5>Upload Lab Test Result</h5>
                        <form class="lab-test-upload-form" data-lab-test-id="{{ $labTest->id }}">
                            @csrf
                            <div class="form-group">
                                <label>Upload Result File (PDF or Image)</label>
                                <input type="file" name="file" accept=".pdf,.jpg,.jpeg,.png,.gif" required>
                            </div>
                            <div class="form-actions">
                                <button type="submit" class="add-btn">Upload Document</button>
                                <button type="button" class="add-btn btn-cancel" onclick="toggleLabTestUploadForm({{ $labTest->id }})">Cancel</button>
                            </div>
                        </form>
                    </div>
                @endif
            @endforeach
        @else
            <div class="no-data">
                <i class="bi bi-exclamation-circle me-2"></i>No lab test requests yet.
            </div>
        @endif

        @if ($canCreateLabTest)
            <button class="add-btn" onclick="toggleLabTestRequestForm()">
                <i class="bi bi-plus-circle me-2"></i>Request Lab Test
            </button>

            <!-- Lab Test Request Form -->
            <div id="lab-test-request-form" class="form-section">
                <h5>Request Lab Test</h5>
                <form id="labTestRequestFormElement">
                    @csrf
                    <div class="form-group">
                        <label>Test Description *</label>
                        <textarea name="description" placeholder="Describe the lab test you want to request (e.g., Blood Test, X-Ray, Ultrasound)" required minlength="10" maxlength="1000" rows="4"></textarea>
                    </div>
                    <div class="form-actions">
                        <button type="submit" class="add-btn">Submit Request</button>
                        <button type="button" class="add-btn btn-cancel" onclick="toggleLabTestRequestForm()">Cancel</button>
                    </div>
                </form>
            </div>
        @endif

        <!-- PRESCRIPTIONS SECTION -->
        <div class="section-title">
            Prescriptions
        </div>

        @if ($prescriptions && $prescriptions->count() > 0)
            @foreach ($prescriptions as $prescription)
                <div class="document-item">
                    <div class="document-info">
                        <div class="document-title">{{ $prescription->title }}</div>
                        <div class="document-meta">
                            <i class="bi bi-calendar me-2"></i>{{ $prescription->created_at->format('d/m/Y H:i') }}
                            <i class="bi bi-person ms-3 me-2"></i>{{ $prescription->creator->first_name }}
                            {{ $prescription->creator->last_name }}
                        </div>
                        @if ($prescription->description)
                            <div class="document-description">{{ $prescription->description }}</div>
                        @endif
                        @if ($prescription->content)
                            <div class="document-content" style="margin-top: 10px; padding: 10px; background: #f9f9f9; border-left: 3px solid var(--primary); border-radius: 4px; font-size: 0.9rem; line-height: 1.5;">
                                {!! substr(strip_tags($prescription->content), 0, 200) !!}...
                            </div>
                        @endif
                    </div>
                    <div class="document-actions">
                        @if ($prescription->file_path)
                            <a href="{{ route('medical-record-document-download', $prescription->id) }}" class="btn btn-sm btn-primary" title="Download">
                                <i class="bi bi-download"></i>
                            </a>
                        @else
                            <button class="btn btn-sm btn-info view-document-btn" data-title="{{ htmlspecialchars($prescription->title, ENT_QUOTES, 'UTF-8') }}" data-content="{{ htmlspecialchars($prescription->content, ENT_QUOTES, 'UTF-8') }}" title="View Full Content">
                                View
                            </button>
                        @endif
                    </div>
                </div>
            @endforeach
        @else
            <div class="no-data">
                <i class="bi bi-exclamation-circle me-2"></i>No prescriptions issued yet.
            </div>
        @endif

        @if ($canAddPrescription)
            <button class="add-btn" onclick="togglePrescriptionForm()">
                <i class="bi bi-plus-circle me-2"></i>Add Prescription
            </button>

            <!-- Prescription Form with Rich Text Editor -->
            <div id="prescription-form" class="form-section">
                <h5>Add Prescription</h5>
                <form id="prescriptionFormElement">
                    @csrf
                    <input type="hidden" name="document_type" value="prescription">
                    <div class="form-group">
                        <label>Prescription Title/Medication Name</label>
                        <input type="text" name="title" placeholder="e.g., Amoxicillin 500mg" required>
                    </div>
                    <div class="form-group">
                        <label>Quick Notes</label>
                        <textarea name="description" placeholder="Brief notes about the prescription" rows="2" maxlength="1000"></textarea>
                    </div>
                    <div class="form-group">
                        <label>Dosage & Instructions</label>
                        <div id="prescription-editor" class="quill-editor" style="height: 200px;"></div>
                        <input type="hidden" name="content" id="prescription-content">
                    </div>
                    <div class="form-actions">
                        <button type="submit" class="add-btn">Save Prescription</button>
                        <button type="button" class="add-btn btn-cancel" onclick="togglePrescriptionForm()">Cancel</button>
                    </div>
                </form>
            </div>
        @endif
    </div>

    <!-- Scripts -->
    
    <script>
        const medicalRecordId = {{ $medicalRecord->id }};

        // Initialize Quill editors
        const quillOptions = {
            theme: 'snow',
            modules: {
                toolbar: [
                    [{ header: [1, 2, 3, false] }],
                    ['bold', 'italic', 'underline', 'strike'],
                    ['blockquote', 'code-block'],
                    [{ list: 'ordered' }, { list: 'bullet' }],
                    [{ indent: '-1' }, { indent: '+1' }],
                    [{ align: [] }],
                    ['link', 'image'],
                    ['clean']
                ]
            }
        };

        const diagnosisQuill = new Quill('#diagnosis-editor', quillOptions);
        const consultationQuill = new Quill('#consultation-editor', quillOptions);
        const prescriptionQuill = new Quill('#prescription-editor', quillOptions);

        // Toggle form visibility
        function toggleVitalsForm() {
            document.getElementById('vitals-form').classList.toggle('active');
        }

        function toggleDiagnosisForm() {
            document.getElementById('diagnosis-form').classList.toggle('active');
        }

        function toggleConsultationForm() {
            document.getElementById('consultation-form').classList.toggle('active');
        }

        function toggleLabResultForm() {
            document.getElementById('lab-result-form').classList.toggle('active');
        }

        function togglePrescriptionForm() {
            document.getElementById('prescription-form').classList.toggle('active');
        }

        // View document content in modal
        function viewDocumentContent(title, content) {
            // Decode HTML entities
            function decodeHtml(html) {
                const txt = document.createElement("textarea");
                txt.innerHTML = html;
                return txt.value;
            }
            const decodedContent = decodeHtml(content);

            const modal = document.createElement('div');
            modal.style.cssText = `
                position: fixed;
                top: 0;
                left: 0;
                width: 100%;
                height: 100%;
                background: rgba(0,0,0,0.5);
                display: flex;
                align-items: center;
                justify-content: center;
                z-index: 9999;
            `;

            const modalContent = document.createElement('div');
            modalContent.style.cssText = `
                background: white;
                border-radius: 8px;
                width: 90%;
                max-width: 800px;
                max-height: 90vh;
                overflow-y: auto;
                padding: 20px;
                box-shadow: 0 2px 10px rgba(0,0,0,0.3);
            `;

            modalContent.innerHTML = `
                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
                    <h4>${title}</h4>
                    <button id="close-document-modal" style="background: none; border: none; font-size: 24px; cursor: pointer;">&times;</button>
                </div>
                <div id="document-content" style="line-height: 1.8; color: #333;"></div>
            `;

            modal.appendChild(modalContent);
            document.body.appendChild(modal);

            // Set the decoded content
            document.getElementById('document-content').innerHTML = decodedContent;

            document.getElementById('close-document-modal').addEventListener('click', function() {
                document.body.removeChild(modal);
            });

            modal.addEventListener('click', function(e) {
                if (e.target === modal) {
                    document.body.removeChild(modal);
                }
            });
        }

        // Attach event listeners to document view buttons
        document.querySelectorAll('.view-document-btn').forEach(function(button) {
            button.addEventListener('click', function () {
                const title = this.dataset.title || 'Document';
                const content = this.dataset.content || 'No content available';
                viewDocumentContent(title, content);
            });
        });

        // Form submission handlers
        const vitalsForm = document.getElementById('vitalsFormElement');
        if (vitalsForm) {
            vitalsForm.addEventListener('submit', async function(e) {
                e.preventDefault();
                await submitForm(this, `/medical-record/${medicalRecordId}/vital`);
            });
        }

        const diagnosisForm = document.getElementById('diagnosisFormElement');
        if (diagnosisForm) {
            diagnosisForm.addEventListener('submit', async function(e) {
                e.preventDefault();
                const editorContent = diagnosisQuill.root.innerHTML.trim();
                if (diagnosisQuill.getText().trim().length < 10) {
                    showToast('Please enter detailed diagnosis information (at least 10 characters)', 'warning');
                    return;
                }
                document.getElementById('diagnosis-content').value = editorContent;
                await submitDocument(this, `/medical-record/${medicalRecordId}/document`);
            });
        }

        const consultationForm = document.getElementById('consultationFormElement');
        if (consultationForm) {
            consultationForm.addEventListener('submit', async function(e) {
                e.preventDefault();
                const editorContent = consultationQuill.root.innerHTML.trim();
                if (consultationQuill.getText().trim().length < 10) {
                    showToast('Please enter detailed consultation notes (at least 10 characters)', 'warning');
                    return;
                }
                document.getElementById('consultation-content').value = editorContent;
                await submitDocument(this, `/medical-record/${medicalRecordId}/document`);
            });
        }

        const labResultForm = document.getElementById('labResultFormElement');
        if (labResultForm) {
            labResultForm.addEventListener('submit', async function(e) {
                e.preventDefault();
                await submitDocument(this, `/medical-record/${medicalRecordId}/document`);
            });
        }

        const prescriptionForm = document.getElementById('prescriptionFormElement');
        if (prescriptionForm) {
            prescriptionForm.addEventListener('submit', async function(e) {
                e.preventDefault();
                const editorContent = prescriptionQuill.root.innerHTML.trim();
                if (prescriptionQuill.getText().trim().length < 10) {
                    showToast('Please enter dosage and instructions (at least 10 characters)', 'warning');
                    return;
                }
                document.getElementById('prescription-content').value = editorContent;
                await submitDocument(this, `/medical-record/${medicalRecordId}/document`);
            });
        }

        // Submit vital signs
        async function parseJsonSafe(response) {
            const text = await response.text();
            try {
                return text ? JSON.parse(text) : {};
            } catch (e) {
                return { error: text || 'Unexpected server response (non-JSON)' };
            }
        }

        async function submitForm(form, url) {
            const formData = new FormData(form);
            try {
                const response = await fetch(url, {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                    },
                    body: formData,
                });
                const data = await parseJsonSafe(response);
                if (response.ok) {
                    showToast('Vital signs saved successfully!', 'success');
                    form.reset();
                    setTimeout(() => location.reload(), 1500);
                } else {
                    showToast(data.error || 'Error saving vital signs', 'danger');
                }
            } catch (error) {
                showToast('Error: ' + error.message, 'danger');
            }
        }

        // Submit document (for file uploads and rich text documents)
        async function submitDocument(form, url) {
            const formData = new FormData(form);
            try {
                const response = await fetch(url, {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                    },
                    body: formData,
                });
                const data = await parseJsonSafe(response);
                if (response.ok) {
                    showToast('Document saved successfully!', 'success');
                    form.reset();
                    // Reset quill editors after save
                    diagnosisQuill && diagnosisQuill.setContents([{ insert: '\n' }]);
                    consultationQuill && consultationQuill.setContents([{ insert: '\n' }]);
                    prescriptionQuill && prescriptionQuill.setContents([{ insert: '\n' }]);
                    setTimeout(() => location.reload(), 1500);
                } else {
                    showToast(data.error || 'Error saving document', 'danger');
                }
            } catch (error) {
                showToast('Error: ' + error.message, 'danger');
            }
        }

        // Lab Test Request Toggle
        function toggleLabTestRequestForm() {
            const form = document.getElementById('lab-test-request-form');
            if (form) {
                form.classList.toggle('active');
            }
        }

        // Lab Test Upload Form Toggle
        function toggleLabTestUploadForm(labTestId) {
            const form = document.getElementById(`lab-test-upload-form-${labTestId}`);
            if (form) {
                form.classList.toggle('active');
            }
        }

        // Lab Test Request Form Submission
        const labTestRequestForm = document.getElementById('labTestRequestFormElement');
        if (labTestRequestForm) {
            labTestRequestForm.addEventListener('submit', async function(e) {
                e.preventDefault();
                const formData = new FormData(this);
                try {
                    const response = await fetch(`/medical-record/${medicalRecordId}/lab-test`, {
                        method: 'POST',
                        headers: {
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                        },
                        body: formData,
                    });
                    const data = await parseJsonSafe(response);
                    if (response.ok) {
                        showToast('Lab test request submitted successfully!', 'success');
                        this.reset();
                        document.getElementById('lab-test-request-form').classList.remove('active');
                        setTimeout(() => location.reload(), 1500);
                    } else {
                        showToast(data.error || 'Error submitting lab test request', 'danger');
                    }
                } catch (error) {
                    showToast('Error: ' + error.message, 'danger');
                }
            });
        }

        // Lab Test Upload Form Submission
        document.querySelectorAll('.lab-test-upload-form').forEach(function(form) {
            form.addEventListener('submit', async function(e) {
                e.preventDefault();
                const labTestId = this.dataset.labTestId;
                const formData = new FormData(this);
                try {
                    const response = await fetch(`/lab-test/${labTestId}/upload`, {
                        method: 'POST',
                        headers: {
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                        },
                        body: formData,
                    });
                    const data = await parseJsonSafe(response);
                    if (response.ok) {
                        showToast('Lab test result uploaded successfully!', 'success');
                        this.reset();
                        document.getElementById(`lab-test-upload-form-${labTestId}`).classList.remove('active');
                        setTimeout(() => location.reload(), 1500);
                    } else {
                        showToast(data.error || 'Error uploading lab test result', 'danger');
                    }
                } catch (error) {
                    showToast('Error: ' + error.message, 'danger');
                }
            });
        });

        // Toast notification
        function showToast(message, type = 'info') {
            const toast = document.createElement('div');
            toast.style.cssText = `
                position: fixed;
                top: 20px;
                right: 20px;
                background: ${type === 'success' ? '#28a745' : type === 'danger' ? '#dc3545' : type === 'warning' ? '#ffc107' : '#17a2b8'};
                color: ${type === 'warning' ? '#333' : 'white'};
                padding: 15px 20px;
                border-radius: 5px;
                box-shadow: 0 2px 10px rgba(0,0,0,0.2);
                z-index: 10000;
                max-width: 300px;
                word-wrap: break-word;
            `;
            toast.textContent = message;
            document.body.appendChild(toast);
            
            setTimeout(() => {
                document.body.removeChild(toast);
            }, 4000);
        }
    </script>
</body>

</html>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Medical Record - {{ $patient->first_name }} {{ $patient->last_name }}</title>

    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="{{ asset('css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('bootstrap-icons/font/bootstrap-icons.css') }}">
    <link rel="stylesheet" href="{{ asset('css/custom-css/dashboard.css') }}">
    
    <!-- Quill Editor -->
    <link href="https://cdn.jsdelivr.net/npm/quill@1.3.7/dist/quill.snow.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/quill@1.3.7/dist/quill.min.js"></script>

    <style>
        .medical-record-container {
            max-width: 1000px;
            margin: 0 auto;
            padding: 20px;
        }

        .section-title {
            border-left: 4px solid var(--primary);
            padding-left: 15px;
            margin-top: 30px;
            margin-bottom: 20px;
            font-size: 1.3rem;
            font-weight: bold;
        }

        .vital-card {
            background: #f8f9fa;
            border-radius: 8px;
            padding: 20px;
            margin-bottom: 20px;
        }

        .vital-field {
            display: flex;
            justify-content: space-between;
            padding: 10px 0;
            border-bottom: 1px solid #e0e0e0;
        }

        .vital-field:last-child {
            border-bottom: none;
        }

        .vital-field label {
            font-weight: 600;
            color: #333;
        }

        .vital-field value {
            color: #666;
        }

        .document-item {
            background: white;
            border: 1px solid #ddd;
            border-radius: 6px;
            padding: 15px;
            margin-bottom: 15px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .document-info {
            flex-grow: 1;
        }

        .document-title {
            font-weight: 600;
            font-size: 1rem;
            margin-bottom: 5px;
        }

        .document-meta {
            font-size: 0.85rem;
            color: #666;
        }

        .document-description {
            font-size: 0.9rem;
            color: #555;
            margin-top: 5px;
            font-style: italic;
        }

        .document-actions {
            display: flex;
            gap: 10px;
        }

        .go-back-btn {
            position: fixed;
            top: 20px;
            left: 20px;
            background: var(--primary);
            color: white;
            border: none;
            padding: 10px 15px;
            border-radius: 5px;
            cursor: pointer;
            font-size: 0.9rem;
            z-index: 1000;
        }

        .go-back-btn:hover {
            background: var(--secondary);
            color: white;
            text-decoration: none;
        }

        .patient-info-header {
            background: var(--primary);
            color: white;
            padding: 20px;
            border-radius: 8px;
            margin-bottom: 30px;
        }

        .patient-info-row {
            display: flex;
            gap: 30px;
            margin: 10px 0;
        }

        .patient-info-item {
            display: flex;
            gap: 10px;
        }

        .patient-info-item label {
            font-weight: 600;
        }

        .no-data {
            text-align: center;
            color: #999;
            padding: 20px;
            background: #f5f5f5;
            border-radius: 5px;
        }

        .add-btn {
            background: var(--primary);
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 5px;
            cursor: pointer;
            margin-bottom: 15px;
        }

        .add-btn:hover {
            background: var(--secondary);
        }

        .form-section {
            background: white;
            border: 1px solid #ddd;
            border-radius: 6px;
            padding: 20px;
            margin-bottom: 20px;
            display: none;
        }

        .form-section.active {
            display: block;
        }

        .vitals-form-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 15px;
            margin-bottom: 15px;
        }

        .form-group {
            display: flex;
            flex-direction: column;
        }

        .form-group label {
            font-weight: 600;
            margin-bottom: 5px;
            color: #333;
        }

        .form-group input,
        .form-group textarea,
        .form-group select {
            padding: 8px;
            border: 1px solid #ddd;
            border-radius: 4px;
            font-size: 0.95rem;
        }

        .form-actions {
            display: flex;
            gap: 10px;
            justify-content: flex-start;
        }

        .btn-cancel {
            background: #ccc;
            color: #333;
        }

        .btn-cancel:hover {
            background: #aaa;
        }
    </style>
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
    <script src="{{ asset('js/bootstrap.bundle.min.js') }}"></script>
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

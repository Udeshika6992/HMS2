// Doctor Panel JavaScript

document.addEventListener('DOMContentLoaded', function() {
    initDoctorDashboard();
    initAppointmentManagement();
    initPatientManagement();
    initMedicalRecords();
    initPrescriptions();
    initProgressTracking();
    initScheduleManagement();
});

// Doctor Dashboard
function initDoctorDashboard() {
    // Today's appointments
    const todayAppointments = document.querySelectorAll('.appointment-item');
    todayAppointments.forEach(item => {
        item.addEventListener('click', function() {
            const appointmentId = this.dataset.appointmentId;
            window.location.href = 'doctor/view-appointment.php?id=' + appointmentId;
        });
    });
    
    // Quick stats refresh
    const refreshStats = document.getElementById('refreshStats');
    if (refreshStats) {
        refreshStats.addEventListener('click', function() {
            location.reload();
        });
    }
}

// Appointment Management
function initAppointmentManagement() {
    // Confirm appointment
    const confirmBtns = document.querySelectorAll('.confirm-appointment');
    confirmBtns.forEach(btn => {
        btn.addEventListener('click', function(e) {
            e.preventDefault();
            const appointmentId = this.dataset.appointmentId;
            confirmAppointment(appointmentId);
        });
    });
    
    // Cancel appointment
    const cancelBtns = document.querySelectorAll('.cancel-appointment');
    cancelBtns.forEach(btn => {
        btn.addEventListener('click', function(e) {
            e.preventDefault();
            const appointmentId = this.dataset.appointmentId;
            cancelAppointment(appointmentId);
        });
    });
    
    // Complete appointment
    const completeBtns = document.querySelectorAll('.complete-appointment');
    completeBtns.forEach(btn => {
        btn.addEventListener('click', function(e) {
            e.preventDefault();
            const appointmentId = this.dataset.appointmentId;
            completeAppointment(appointmentId);
        });
    });
    
    // Filter appointments
    const filterDate = document.getElementById('filterDate');
    if (filterDate) {
        filterDate.addEventListener('change', function() {
            filterAppointmentsByDate(this.value);
        });
    }
    
    const filterStatus = document.getElementById('filterStatus');
    if (filterStatus) {
        filterStatus.addEventListener('change', function() {
            filterAppointmentsByStatus(this.value);
        });
    }
}

function confirmAppointment(appointmentId) {
    if (confirm('Confirm this appointment?')) {
        fetch('doctor/confirm-appointment.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded',
            },
            body: 'appointment_id=' + appointmentId
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                showAlert('Appointment confirmed', 'success');
                setTimeout(() => location.reload(), 1000);
            } else {
                showAlert('Error confirming appointment', 'error');
            }
        });
    }
}

function cancelAppointment(appointmentId) {
    const reason = prompt('Please enter cancellation reason:');
    if (reason !== null) {
        fetch('doctor/cancel-appointment.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded',
            },
            body: `appointment_id=${appointmentId}&reason=${encodeURIComponent(reason)}`
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                showAlert('Appointment cancelled', 'success');
                setTimeout(() => location.reload(), 1000);
            } else {
                showAlert('Error cancelling appointment', 'error');
            }
        });
    }
}

function completeAppointment(appointmentId) {
    if (confirm('Mark this appointment as completed?')) {
        fetch('doctor/complete-appointment.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded',
            },
            body: 'appointment_id=' + appointmentId
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                showAlert('Appointment completed', 'success');
                setTimeout(() => {
                    window.location.href = 'doctor/add-medical-record.php?appointment_id=' + appointmentId;
                }, 1000);
            } else {
                showAlert('Error completing appointment', 'error');
            }
        });
    }
}

function filterAppointmentsByDate(date) {
    if (date) {
        window.location.href = 'doctor/appointments.php?date=' + date;
    }
}

function filterAppointmentsByStatus(status) {
    const url = new URL(window.location.href);
    url.searchParams.set('status', status);
    window.location.href = url.toString();
}

// Patient Management
function initPatientManagement() {
    // Search patients
    const patientSearch = document.getElementById('patientSearch');
    if (patientSearch) {
        patientSearch.addEventListener('keyup', function() {
            searchPatients(this.value);
        });
    }
    
    // Patient card click
    const patientCards = document.querySelectorAll('.patient-card');
    patientCards.forEach(card => {
        card.addEventListener('click', function(e) {
            if (!e.target.classList.contains('btn')) {
                const patientId = this.dataset.patientId;
                window.location.href = 'doctor/patient-details.php?id=' + patientId;
            }
        });
    });
}

function searchPatients(searchTerm) {
    searchTerm = searchTerm.toLowerCase();
    const cards = document.querySelectorAll('.patient-card');
    
    cards.forEach(card => {
        const name = card.querySelector('.patient-name')?.textContent.toLowerCase() || '';
        const phone = card.querySelector('.patient-phone')?.textContent || '';
        
        if (name.includes(searchTerm) || phone.includes(searchTerm)) {
            card.style.display = 'flex';
        } else {
            card.style.display = 'none';
        }
    });
}

// Medical Records
function initMedicalRecords() {
    // Add medical record form
    const recordForm = document.getElementById('medicalRecordForm');
    if (recordForm) {
        recordForm.addEventListener('submit', function(e) {
            e.preventDefault();
            saveMedicalRecord(this);
        });
    }
    
    // Add vital signs
    const addVitalBtn = document.getElementById('addVital');
    if (addVitalBtn) {
        addVitalBtn.addEventListener('click', function() {
            addVitalSign();
        });
    }
    
    // View record history
    const viewHistoryBtns = document.querySelectorAll('.view-history');
    viewHistoryBtns.forEach(btn => {
        btn.addEventListener('click', function() {
            const patientId = this.dataset.patientId;
            window.location.href = 'doctor/patient-medical-history.php?patient_id=' + patientId;
        });
    });
    
    // Delete record
    const deleteBtns = document.querySelectorAll('.delete-record');
    deleteBtns.forEach(btn => {
        btn.addEventListener('click', function(e) {
            e.preventDefault();
            deleteMedicalRecord(this.dataset.recordId);
        });
    });
}

function saveMedicalRecord(form) {
    const formData = new FormData(form);
    
    fetch('doctor/save-medical-record.php', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            showAlert('Medical record saved successfully', 'success');
            setTimeout(() => {
                window.location.href = 'doctor/patient-details.php?id=' + data.patient_id;
            }, 1500);
        } else {
            showAlert('Error saving medical record: ' + data.message, 'error');
        }
    });
}

function addVitalSign() {
    const vitalsContainer = document.getElementById('vitalsContainer');
    const vitalIndex = vitalsContainer.children.length;
    
    const vitalDiv = document.createElement('div');
    vitalDiv.className = 'vital-item';
    vitalDiv.innerHTML = `
        <input type="text" name="vital_name[${vitalIndex}]" placeholder="Vital Name" required>
        <input type="text" name="vital_value[${vitalIndex}]" placeholder="Value" required>
        <input type="text" name="vital_unit[${vitalIndex}]" placeholder="Unit">
        <button type="button" class="btn btn-danger btn-sm remove-vital">Remove</button>
    `;
    
    vitalsContainer.appendChild(vitalDiv);
    
    vitalDiv.querySelector('.remove-vital').addEventListener('click', function() {
        vitalDiv.remove();
    });
}

function deleteMedicalRecord(recordId) {
    if (confirm('Are you sure you want to delete this medical record?')) {
        fetch('doctor/delete-medical-record.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded',
            },
            body: 'record_id=' + recordId
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                showAlert('Medical record deleted', 'success');
                setTimeout(() => location.reload(), 1000);
            } else {
                showAlert('Error deleting record', 'error');
            }
        });
    }
}

// Prescriptions
function initPrescriptions() {
    // Add prescription form
    const prescriptionForm = document.getElementById('prescriptionForm');
    if (prescriptionForm) {
        prescriptionForm.addEventListener('submit', function(e) {
            e.preventDefault();
            savePrescription(this);
        });
    }
    
    // Add medicine item
    const addMedicineBtn = document.getElementById('addMedicine');
    if (addMedicineBtn) {
        addMedicineBtn.addEventListener('click', function() {
            addMedicineItem();
        });
    }
    
    // Delete prescription
    const deleteBtns = document.querySelectorAll('.delete-prescription');
    deleteBtns.forEach(btn => {
        btn.addEventListener('click', function(e) {
            e.preventDefault();
            deletePrescription(this.dataset.prescriptionId);
        });
    });
}

function savePrescription(form) {
    const formData = new FormData(form);
    
    fetch('doctor/save-prescription.php', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            showAlert('Prescription saved successfully', 'success');
            setTimeout(() => {
                window.location.href = 'doctor/patient-details.php?id=' + data.patient_id;
            }, 1500);
        } else {
            showAlert('Error saving prescription', 'error');
        }
    });
}

function addMedicineItem() {
    const medicinesContainer = document.getElementById('medicinesContainer');
    const medicineIndex = medicinesContainer.children.length;
    
    const medicineDiv = document.createElement('div');
    medicineDiv.className = 'medicine-item';
    medicineDiv.innerHTML = `
        <input type="text" name="medicine_name[${medicineIndex}]" placeholder="Medicine Name" required>
        <input type="text" name="dosage[${medicineIndex}]" placeholder="Dosage" required>
        <input type="text" name="frequency[${medicineIndex}]" placeholder="Frequency" required>
        <input type="number" name="duration[${medicineIndex}]" placeholder="Duration (days)" required>
        <textarea name="instructions[${medicineIndex}]" placeholder="Special Instructions"></textarea>
        <button type="button" class="btn btn-danger btn-sm remove-medicine">Remove</button>
    `;
    
    medicinesContainer.appendChild(medicineDiv);
    
    medicineDiv.querySelector('.remove-medicine').addEventListener('click', function() {
        medicineDiv.remove();
    });
}

function deletePrescription(prescriptionId) {
    if (confirm('Are you sure you want to delete this prescription?')) {
        fetch('doctor/delete-prescription.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded',
            },
            body: 'prescription_id=' + prescriptionId
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                showAlert('Prescription deleted', 'success');
                setTimeout(() => location.reload(), 1000);
            } else {
                showAlert('Error deleting prescription', 'error');
            }
        });
    }
}

// Progress Tracking
function initProgressTracking() {
    // Add progress data
    const progressForm = document.getElementById('progressForm');
    if (progressForm) {
        progressForm.addEventListener('submit', function(e) {
            e.preventDefault();
            saveProgressData(this);
        });
    }
    
    // View progress charts
    const viewChartBtns = document.querySelectorAll('.view-progress-chart');
    viewChartBtns.forEach(btn => {
        btn.addEventListener('click', function() {
            const patientId = this.dataset.patientId;
            window.location.href = 'doctor/progress-charts.php?patient_id=' + patientId;
        });
    });
    
    // Export progress data
    const exportBtn = document.getElementById('exportProgress');
    if (exportBtn) {
        exportBtn.addEventListener('click', function() {
            exportProgressData(this.dataset.patientId);
        });
    }
}

function saveProgressData(form) {
    const formData = new FormData(form);
    
    fetch('doctor/save-progress.php', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            showAlert('Progress data saved', 'success');
            setTimeout(() => location.reload(), 1000);
        } else {
            showAlert('Error saving progress data', 'error');
        }
    });
}

function exportProgressData(patientId) {
    window.location.href = 'doctor/export-progress.php?patient_id=' + patientId;
}

// Schedule Management
function initScheduleManagement() {
    // Set availability
    const availabilityForm = document.getElementById('availabilityForm');
    if (availabilityForm) {
        availabilityForm.addEventListener('submit', function(e) {
            e.preventDefault();
            saveAvailability(this);
        });
    }
    
    // Time slot click
    const timeSlots = document.querySelectorAll('.time-slot');
    timeSlots.forEach(slot => {
        slot.addEventListener('click', function() {
            toggleTimeSlot(this);
        });
    });
    
    // Week selection
    const weekSelect = document.getElementById('weekSelect');
    if (weekSelect) {
        weekSelect.addEventListener('change', function() {
            loadSchedule(this.value);
        });
    }
}

function saveAvailability(form) {
    const formData = new FormData(form);
    
    fetch('doctor/save-availability.php', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            showAlert('Schedule saved successfully', 'success');
        } else {
            showAlert('
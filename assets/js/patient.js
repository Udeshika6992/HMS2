// Patient Panel JavaScript

document.addEventListener('DOMContentLoaded', function() {
    initPatientDashboard();
    initAppointmentBooking();
    initAppointmentManagement();
    initMedicalHistory();
    initProgressTracking();
    initPrescriptions();
    initProfileManagement();
    initFeedback();
});

// Patient Dashboard
function initPatientDashboard() {
    // Upcoming appointments
    const appointmentCards = document.querySelectorAll('.appointment-card');
    appointmentCards.forEach(card => {
        card.addEventListener('click', function(e) {
            if (!e.target.classList.contains('btn')) {
                const appointmentId = this.dataset.appointmentId;
                window.location.href = 'patient/view-appointment.php?id=' + appointmentId;
            }
        });
    });
    
    // Health summary refresh
    const refreshHealth = document.getElementById('refreshHealth');
    if (refreshHealth) {
        refreshHealth.addEventListener('click', function() {
            location.reload();
        });
    }
}

// Appointment Booking
function initAppointmentBooking() {
    // Doctor selection
    const doctorCards = document.querySelectorAll('.doctor-select-card');
    doctorCards.forEach(card => {
        card.addEventListener('click', function() {
            selectDoctor(this.dataset.doctorId);
        });
    });
    
    // Date selection
    const dateInput = document.getElementById('appointmentDate');
    if (dateInput) {
        dateInput.addEventListener('change', function() {
            loadAvailableSlots(this.value);
        });
    }
    
    // Time slot selection
    const timeSlots = document.querySelectorAll('.time-slot');
    timeSlots.forEach(slot => {
        slot.addEventListener('click', function() {
            if (!this.classList.contains('booked')) {
                selectTimeSlot(this);
            }
        });
    });
    
    // Booking form submission
    const bookingForm = document.getElementById('bookingForm');
    if (bookingForm) {
        bookingForm.addEventListener('submit', function(e) {
            e.preventDefault();
            submitBooking(this);
        });
    }
    
    // Step navigation
    const nextBtn = document.getElementById('nextStep');
    const prevBtn = document.getElementById('prevStep');
    if (nextBtn) {
        nextBtn.addEventListener('click', nextBookingStep);
    }
    if (prevBtn) {
        prevBtn.addEventListener('click', prevBookingStep);
    }
}

function selectDoctor(doctorId) {
    document.querySelectorAll('.doctor-select-card').forEach(card => {
        card.classList.remove('selected');
    });
    document.querySelector(`[data-doctor-id="${doctorId}"]`).classList.add('selected');
    document.getElementById('selectedDoctor').value = doctorId;
    
    // Enable date selection
    document.getElementById('appointmentDate').disabled = false;
}

function loadAvailableSlots(date) {
    const doctorId = document.getElementById('selectedDoctor').value;
    if (!doctorId) {
        showAlert('Please select a doctor first', 'warning');
        return;
    }
    
    fetch(`patient/get-available-slots.php?doctor_id=${doctorId}&date=${date}`)
    .then(response => response.json())
    .then(data => {
        const slotsContainer = document.getElementById('timeSlots');
        slotsContainer.innerHTML = '';
        
        if (data.slots && data.slots.length > 0) {
            data.slots.forEach(slot => {
                const slotDiv = document.createElement('div');
                slotDiv.className = 'time-slot';
                slotDiv.dataset.time = slot.time;
                slotDiv.textContent = slot.time;
                
                if (!slot.available) {
                    slotDiv.classList.add('booked');
                }
                
                slotDiv.addEventListener('click', function() {
                    if (!this.classList.contains('booked')) {
                        selectTimeSlot(this);
                    }
                });
                
                slotsContainer.appendChild(slotDiv);
            });
        } else {
            slotsContainer.innerHTML = '<p>No available slots for this date</p>';
        }
    });
}

function selectTimeSlot(slot) {
    document.querySelectorAll('.time-slot').forEach(s => {
        s.classList.remove('selected');
    });
    slot.classList.add('selected');
    document.getElementById('selectedTime').value = slot.dataset.time;
}

function submitBooking(form) {
    const formData = new FormData(form);
    
    fetch('patient/book-appointment.php', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            showAlert('Appointment booked successfully!', 'success');
            setTimeout(() => {
                window.location.href = 'patient/my-appointments.php';
            }, 1500);
        } else {
            showAlert('Error booking appointment: ' + data.message, 'error');
        }
    });
}

let currentStep = 1;
function nextBookingStep() {
    if (currentStep < 3) {
        document.getElementById(`step${currentStep}`).style.display = 'none';
        currentStep++;
        document.getElementById(`step${currentStep}`).style.display = 'block';
        updateStepIndicators();
    }
}

function prevBookingStep() {
    if (currentStep > 1) {
        document.getElementById(`step${currentStep}`).style.display = 'none';
        currentStep--;
        document.getElementById(`step${currentStep}`).style.display = 'block';
        updateStepIndicators();
    }
}

function updateStepIndicators() {
    document.querySelectorAll('.step').forEach((step, index) => {
        if (index + 1 < currentStep) {
            step.classList.add('completed');
            step.classList.remove('active');
        } else if (index + 1 === currentStep) {
            step.classList.add('active');
            step.classList.remove('completed');
        } else {
            step.classList.remove('active', 'completed');
        }
    });
}

// Appointment Management
function initAppointmentManagement() {
    // Cancel appointment
    const cancelBtns = document.querySelectorAll('.cancel-appointment');
    cancelBtns.forEach(btn => {
        btn.addEventListener('click', function(e) {
            e.preventDefault();
            const appointmentId = this.dataset.appointmentId;
            cancelPatientAppointment(appointmentId);
        });
    });
    
    // Reschedule appointment
    const rescheduleBtns = document.querySelectorAll('.reschedule-appointment');
    rescheduleBtns.forEach(btn => {
        btn.addEventListener('click', function(e) {
            e.preventDefault();
            const appointmentId = this.dataset.appointmentId;
            window.location.href = 'patient/reschedule-appointment.php?id=' + appointmentId;
        });
    });
    
    // Filter appointments
    const filterStatus = document.getElementById('filterStatus');
    if (filterStatus) {
        filterStatus.addEventListener('change', function() {
            filterPatientAppointments(this.value);
        });
    }
}

function cancelPatientAppointment(appointmentId) {
    const reason = prompt('Please enter cancellation reason:');
    if (reason !== null) {
        fetch('patient/cancel-appointment.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded',
            },
            body: `appointment_id=${appointmentId}&reason=${encodeURIComponent(reason)}`
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                showAlert('Appointment cancelled successfully', 'success');
                setTimeout(() => location.reload(), 1000);
            } else {
                showAlert('Error cancelling appointment', 'error');
            }
        });
    }
}

function filterPatientAppointments(status) {
    const url = new URL(window.location.href);
    if (status) {
        url.searchParams.set('status', status);
    } else {
        url.searchParams.delete('status');
    }
    window.location.href = url.toString();
}

// Medical History
function initMedicalHistory() {
    // View record details
    const viewRecordBtns = document.querySelectorAll('.view-record');
    viewRecordBtns.forEach(btn => {
        btn.addEventListener('click', function(e) {
            e.preventDefault();
            const recordId = this.dataset.recordId;
            window.location.href = 'patient/view-record.php?id=' + recordId;
        });
    });
    
    // Download record
    const downloadBtns = document.querySelectorAll('.download-record');
    downloadBtns.forEach(btn => {
        btn.addEventListener('click', function(e) {
            e.preventDefault();
            const recordId = this.dataset.recordId;
            downloadMedicalRecord(recordId);
        });
    });
    
    // Filter history
    const filterDate = document.getElementById('filterDate');
    if (filterDate) {
        filterDate.addEventListener('change', function() {
            filterMedicalHistory(this.value);
        });
    }
}

function downloadMedicalRecord(recordId) {
    window.location.href = 'patient/download-record.php?id=' + recordId;
}

function filterMedicalHistory(date) {
    const url = new URL(window.location.href);
    if (date) {
        url.searchParams.set('date', date);
    } else {
        url.searchParams.delete('date');
    }
    window.location.href = url.toString();
}

// Progress Tracking
function initProgressTracking() {
    // Time range selection
    const timeRange = document.getElementById('timeRange');
    if (timeRange) {
        timeRange.addEventListener('change', function() {
            updateProgressCharts(this.value);
        });
    }
    
    // Metric selection
    const metricSelect = document.getElementById('metricSelect');
    if (metricSelect) {
        metricSelect.addEventListener('change', function() {
            toggleMetrics(this.value);
        });
    }
    
    // Export data
    const exportBtn = document.getElementById('exportProgress');
    if (exportBtn) {
        exportBtn.addEventListener('click', function() {
            exportPatientProgress();
        });
    }
}

function updateProgressCharts(range) {
    // Reload page with new range parameter
    const url = new URL(window.location.href);
    url.searchParams.set('range', range);
    window.location.href = url.toString();
}

function toggleMetrics(metric) {
    const charts = document.querySelectorAll('.metric-chart');
    charts.forEach(chart => {
        if (metric === 'all' || chart.dataset.metric === metric) {
            chart.style.display = 'block';
        } else {
            chart.style.display = 'none';
        }
    });
}

function exportPatientProgress() {
    window.location.href = 'patient/export-progress.php';
}

// Prescriptions
function initPrescriptions() {
    // View prescription
    const viewPrescriptionBtns = document.querySelectorAll('.view-prescription');
    viewPrescriptionBtns.forEach(btn => {
        btn.addEventListener('click', function(e) {
            e.preventDefault();
            const prescriptionId = this.dataset.prescriptionId;
            window.location.href = 'patient/view-prescription.php?id=' + prescriptionId;
        });
    });
    
    // Download prescription
    const downloadBtns = document.querySelectorAll('.download-prescription');
    downloadBtns.forEach(btn => {
        btn.addEventListener('click', function(e) {
            e.preventDefault();
            const prescriptionId = this.dataset.prescriptionId;
            downloadPrescription(prescriptionId);
        });
    });
    
    // Filter prescriptions
    const filterDate = document.getElementById('filterPrescriptionDate');
    if (filterDate) {
        filterDate.addEventListener('change', function() {
            filterPrescriptions(this.value);
        });
    }
}

function downloadPrescription(prescriptionId) {
    window.location.href = 'patient/download-prescription.php?id=' + prescriptionId;
}

function filterPrescriptions(date) {
    const url = new URL(window.location.href);
    if (date) {
        url.searchParams.set('date', date);
    } else {
        url.searchParams.delete('date');
    }
    window.location.href = url.toString();
}

// Profile Management
function initProfileManagement() {
    // Edit profile form
    const profileForm = document.getElementById('profileForm');
    if (profileForm) {
        profileForm.addEventListener('submit', function(e) {
            e.preventDefault();
            updateProfile(this);
        });
    }
    
    // Change password
    const passwordForm = document.getElementById('passwordForm');
    if (passwordForm) {
        passwordForm.addEventListener('submit', function(e) {
            e.preventDefault();
            changePassword(this);
        });
    }
    
    // Profile picture upload
    const profilePic = document.getElementById('profilePicture');
    if (profilePic) {
        profilePic.addEventListener('change', function() {
            uploadProfilePicture(this.files[0]);
        });
    }
}

function updateProfile(form) {
    const formData = new FormData(form);
    
    fetch('patient/update-profile.php', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            showAlert('Profile updated successfully', 'success');
        } else {
            showAlert('Error updating profile: ' + data.message, 'error');
        }
    });
}

function changePassword(form) {
    const formData = new FormData(form);
    
    fetch('patient/change-password.php', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            showAlert('Password changed successfully', 'success');
            form.reset();
        } else {
            showAlert('Error changing password: ' + data.message, 'error');
        }
    });
}

function uploadProfilePicture(file) {
    const formData = new FormData();
    formData.append('profile_picture', file);
    
    fetch('patient/upload-profile-picture.php', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            document.getElementById('profileAvatar').src = data.file_path;
            showAlert('Profile picture updated', 'success');
        } else {
            showAlert('Error uploading picture', 'error');
        }
    });
}

// Feedback
function initFeedback() {
    // Submit feedback
    const feedbackForm = document.getElementById('feedbackForm');
    if (feedbackForm) {
        feedbackForm.addEventListener('submit', function(e) {
            e.preventDefault();
            submitFeedback(this);
        });
    }
    
    // Rating stars
    const ratingInputs = document.querySelectorAll('.rating input');
    ratingInputs.forEach(input => {
        input.addEventListener('change', function() {
            updateRatingDisplay(this.value);
        });
    });
}

function submitFeedback(form) {
    const formData = new FormData(form);
    
    fetch('patient/submit-feedback.php', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            showAlert('Thank you for your feedback!', 'success');
            form.reset();
            updateRatingDisplay(0);
        } else {
            showAlert('Error submitting feedback', 'error');
        }
    });
}

function updateRatingDisplay(rating) {
    const stars = document.querySelectorAll('.rating label');
    stars.forEach((star, index) => {
        if (index < 5 - rating) {
            star.style.color = '#ddd';
        } else {
            star.style.color = '#f39c12';
        }
    });
}

// Notifications
function initNotifications() {
    // Mark as read
    const markReadBtns = document.querySelectorAll('.mark-read');
    markReadBtns.forEach(btn => {
        btn.addEventListener('click', function(e) {
            e.preventDefault();
            markNotificationRead(this.dataset.notificationId);
        });
    });
    
    // Mark all as read
    const markAllRead = document.getElementById('markAllRead');
    if (markAllRead) {
        markAllRead.addEventListener('click', function() {
            markAllNotificationsRead();
        });
    }
}

function markNotificationRead(notificationId) {
    fetch('patient/mark-notification-read.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/x-www-form-urlencoded',
        },
        body: 'notification_id=' + notificationId
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            const notification = document.querySelector(`[data-notification-id="${notificationId}"]`);
            notification.closest('.notification-item').classList.remove('unread');
        }
    });
}

function markAllNotificationsRead() {
    fetch('patient/mark-all-read.php', {
        method: 'POST'
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            document.querySelectorAll('.notification-item').forEach(item => {
                item.classList.remove('unread');
            });
            showAlert('All notifications marked as read', 'success');
        }
    });
}

// Utility Functions
function showAlert(message, type) {
    const alertDiv = document.createElement('div');
    alertDiv.className = `alert alert-${type}`;
    alertDiv.textContent = message;
    
    const container = document.querySelector('.patient-content');
    container.insertBefore(alertDiv, container.firstChild);
    
    setTimeout(() => {
        alertDiv.remove();
    }, 3000);
}
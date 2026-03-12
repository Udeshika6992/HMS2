/**
 * Hospital Management System - Admin Panel JavaScript
 * Version: 2.0.0
 * Author: Delthota Hospital HMS Team
 */

// ===== MAIN INITIALIZATION =====
document.addEventListener('DOMContentLoaded', function() {
    console.log('Admin Panel Initialized');
    
    // Initialize all modules
    initAdminDashboard();
    initUserManagement();
    initDoctorManagement();
    initPatientManagement();
    initAppointmentManagement();
    initDepartmentManagement();
    initMedicalRecords();
    initPrescriptions();
    initReportGeneration();
    initGalleryManagement();
    initBlogManagement();
    initSettings();
    initCharts();
    initDataTables();
    initFormValidation();
    initNotifications();
    initModals();
    initTooltips();
});

// ===== UTILITY FUNCTIONS =====
const AdminUtils = {
    // Show alert message
    showAlert: function(message, type = 'info', duration = 3000) {
        const alertDiv = document.createElement('div');
        alertDiv.className = `alert alert-${type} alert-dismissible fade show position-fixed top-0 end-0 m-3`;
        alertDiv.style.zIndex = '9999';
        alertDiv.innerHTML = `
            <i class="fas ${this.getAlertIcon(type)} me-2"></i>
            ${message}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        `;
        
        document.body.appendChild(alertDiv);
        
        setTimeout(() => {
            alertDiv.remove();
        }, duration);
    },
    
    // Get alert icon based on type
    getAlertIcon: function(type) {
        const icons = {
            success: 'fa-check-circle',
            error: 'fa-exclamation-circle',
            warning: 'fa-exclamation-triangle',
            info: 'fa-info-circle'
        };
        return icons[type] || icons.info;
    },
    
    // Format date
    formatDate: function(date, format = 'YYYY-MM-DD') {
        const d = new Date(date);
        const year = d.getFullYear();
        const month = String(d.getMonth() + 1).padStart(2, '0');
        const day = String(d.getDate()).padStart(2, '0');
        const hours = String(d.getHours()).padStart(2, '0');
        const minutes = String(d.getMinutes()).padStart(2, '0');
        
        return format
            .replace('YYYY', year)
            .replace('MM', month)
            .replace('DD', day)
            .replace('HH', hours)
            .replace('mm', minutes);
    },
    
    // Format currency
    formatCurrency: function(amount, currency = 'LKR') {
        return currency + ' ' + parseFloat(amount).toFixed(2).replace(/\d(?=(\d{3})+\.)/g, '$&,');
    },
    
    // Debounce function for search inputs
    debounce: function(func, wait) {
        let timeout;
        return function executedFunction(...args) {
            const later = () => {
                clearTimeout(timeout);
                func(...args);
            };
            clearTimeout(timeout);
            timeout = setTimeout(later, wait);
        };
    },
    
    // Confirm action
    confirmAction: function(message, callback) {
        if (confirm(message)) {
            callback();
        }
    },
    
    // Loader show/hide
    showLoader: function(show = true) {
        const loader = document.getElementById('globalLoader');
        if (loader) {
            loader.style.display = show ? 'flex' : 'none';
        }
    },
    
    // Fetch API wrapper
    fetchAPI: async function(url, options = {}) {
        try {
            this.showLoader(true);
            const response = await fetch(url, {
                ...options,
                headers: {
                    'Content-Type': 'application/json',
                    ...options.headers
                }
            });
            const data = await response.json();
            this.showLoader(false);
            return data;
        } catch (error) {
            this.showLoader(false);
            this.showAlert('Network error occurred', 'error');
            console.error('API Error:', error);
            throw error;
        }
    }
};

// ===== DASHBOARD MODULE =====
function initAdminDashboard() {
    console.log('Dashboard initialized');
    
    // Refresh dashboard
    const refreshBtn = document.getElementById('refreshDashboard');
    if (refreshBtn) {
        refreshBtn.addEventListener('click', function() {
            AdminUtils.showLoader(true);
            setTimeout(() => {
                location.reload();
            }, 500);
        });
    }
    
    // Quick action buttons
    const quickActions = document.querySelectorAll('.quick-action');
    quickActions.forEach(action => {
        action.addEventListener('click', function(e) {
            e.preventDefault();
            const actionUrl = this.dataset.url || this.getAttribute('href');
            if (actionUrl) {
                window.location.href = actionUrl;
            }
        });
    });
    
    // Dashboard stats animation
    const stats = document.querySelectorAll('.stats-card .number');
    stats.forEach(stat => {
        const value = stat.textContent;
        if (!isNaN(value)) {
            animateValue(stat, 0, parseInt(value), 1000);
        }
    });
    
    // Recent activity hover effects
    document.querySelectorAll('.activity-item').forEach(item => {
        item.addEventListener('mouseenter', function() {
            this.style.backgroundColor = '#f8f9fa';
        });
        item.addEventListener('mouseleave', function() {
            this.style.backgroundColor = '';
        });
    });
}

// Animate number counter
function animateValue(element, start, end, duration) {
    const range = end - start;
    const increment = range / (duration / 10);
    let current = start;
    
    const timer = setInterval(() => {
        current += increment;
        if (current >= end) {
            current = end;
            clearInterval(timer);
        }
        element.textContent = Math.round(current);
    }, 10);
}

// ===== USER MANAGEMENT MODULE =====
function initUserManagement() {
    console.log('User Management initialized');
    
    // User search with debounce
    const userSearch = document.getElementById('userSearch');
    if (userSearch) {
        const debouncedSearch = AdminUtils.debounce(function() {
            searchTable('userSearch', 'usersTable');
        }, 300);
        userSearch.addEventListener('keyup', debouncedSearch);
    }
    
    // Filter by role
    const roleFilter = document.getElementById('roleFilter');
    if (roleFilter) {
        roleFilter.addEventListener('change', function() {
            filterUsersByRole(this.value);
        });
    }
    
    // Filter by status
    const statusFilter = document.getElementById('statusFilter');
    if (statusFilter) {
        statusFilter.addEventListener('change', function() {
            filterUsersByStatus(this.value);
        });
    }
    
    // User status toggle
    document.querySelectorAll('.user-status-toggle').forEach(toggle => {
        toggle.addEventListener('change', function() {
            AdminUtils.confirmAction(
                `Are you sure you want to ${this.checked ? 'activate' : 'deactivate'} this user?`,
                () => toggleUserStatus(this.dataset.userId, this.checked)
            );
        });
    });
    
    // Bulk actions
    const applyBulkAction = document.getElementById('applyBulkAction');
    if (applyBulkAction) {
        applyBulkAction.addEventListener('click', function() {
            const action = document.getElementById('bulkAction')?.value;
            performBulkUserAction(action);
        });
    }
    
    // Select all checkbox
    const selectAll = document.getElementById('selectAll');
    if (selectAll) {
        selectAll.addEventListener('change', function() {
            document.querySelectorAll('.user-checkbox').forEach(cb => {
                cb.checked = this.checked;
            });
        });
    }
    
    // Export users
    const exportBtn = document.getElementById('exportUsers');
    if (exportBtn) {
        exportBtn.addEventListener('click', function() {
            exportData('users', this.dataset.format);
        });
    }
}

function filterUsersByRole(role) {
    const rows = document.querySelectorAll('#usersTable tbody tr');
    let visibleCount = 0;
    
    rows.forEach(row => {
        const userRole = row.dataset.role;
        const statusFilter = document.getElementById('statusFilter')?.value || 'all';
        const userStatus = row.dataset.status;
        
        const roleMatch = role === 'all' || userRole === role;
        const statusMatch = statusFilter === 'all' || userStatus === statusFilter;
        
        if (roleMatch && statusMatch) {
            row.style.display = '';
            visibleCount++;
        } else {
            row.style.display = 'none';
        }
    });
    
    // Update results count
    const resultsSpan = document.getElementById('filterResults');
    if (resultsSpan) {
        resultsSpan.textContent = `Showing ${visibleCount} of ${rows.length} users`;
    }
}

function filterUsersByStatus(status) {
    const rows = document.querySelectorAll('#usersTable tbody tr');
    const roleFilter = document.getElementById('roleFilter')?.value || 'all';
    
    rows.forEach(row => {
        const userStatus = row.dataset.status;
        const userRole = row.dataset.role;
        
        const statusMatch = status === 'all' || userStatus === status;
        const roleMatch = roleFilter === 'all' || userRole === roleFilter;
        
        row.style.display = (statusMatch && roleMatch) ? '' : 'none';
    });
}

function toggleUserStatus(userId, status) {
    AdminUtils.fetchAPI('admin/users/toggle-status.php', {
        method: 'POST',
        body: JSON.stringify({ user_id: userId, status: status ? 1 : 0 })
    }).then(data => {
        if (data.success) {
            AdminUtils.showAlert('User status updated successfully', 'success');
        } else {
            AdminUtils.showAlert('Error updating user status', 'error');
            // Revert toggle
            const toggle = document.querySelector(`.user-status-toggle[data-user-id="${userId}"]`);
            if (toggle) toggle.checked = !status;
        }
    });
}

function performBulkUserAction(action) {
    const checkboxes = document.querySelectorAll('.user-checkbox:checked');
    const userIds = Array.from(checkboxes).map(cb => cb.value);
    
    if (userIds.length === 0) {
        AdminUtils.showAlert('Please select at least one user', 'warning');
        return;
    }
    
    const actions = {
        delete: () => {
            AdminUtils.confirmAction(
                `Are you sure you want to delete ${userIds.length} user(s)?`,
                () => bulkDeleteUsers(userIds)
            );
        },
        activate: () => bulkUpdateUserStatus(userIds, 1),
        deactivate: () => bulkUpdateUserStatus(userIds, 0),
        export: () => exportSelectedUsers(userIds)
    };
    
    if (actions[action]) {
        actions[action]();
    }
}

function bulkDeleteUsers(userIds) {
    AdminUtils.fetchAPI('admin/users/bulk-delete.php', {
        method: 'POST',
        body: JSON.stringify({ user_ids: userIds })
    }).then(data => {
        if (data.success) {
            AdminUtils.showAlert(`${userIds.length} user(s) deleted successfully`, 'success');
            setTimeout(() => location.reload(), 1000);
        } else {
            AdminUtils.showAlert('Error deleting users', 'error');
        }
    });
}

function bulkUpdateUserStatus(userIds, status) {
    AdminUtils.fetchAPI('admin/users/bulk-update-status.php', {
        method: 'POST',
        body: JSON.stringify({ user_ids: userIds, status: status })
    }).then(data => {
        if (data.success) {
            AdminUtils.showAlert(`User status updated successfully`, 'success');
            setTimeout(() => location.reload(), 1000);
        } else {
            AdminUtils.showAlert('Error updating user status', 'error');
        }
    });
}

function exportSelectedUsers(userIds) {
    const params = new URLSearchParams({ ids: JSON.stringify(userIds) });
    window.location.href = `admin/users/export.php?${params}`;
}

// ===== DOCTOR MANAGEMENT MODULE =====
function initDoctorManagement() {
    console.log('Doctor Management initialized');
    
    // Doctor search
    const doctorSearch = document.getElementById('doctorSearch');
    if (doctorSearch) {
        const debouncedSearch = AdminUtils.debounce(filterDoctors, 300);
        doctorSearch.addEventListener('keyup', debouncedSearch);
    }
    
    // Department filter
    const deptFilter = document.getElementById('deptFilter');
    if (deptFilter) {
        deptFilter.addEventListener('change', filterDoctors);
    }
    
    // Specialization filter
    const specFilter = document.getElementById('specFilter');
    if (specFilter) {
        specFilter.addEventListener('change', filterDoctors);
    }
    
    // Department assignment
    document.querySelectorAll('.doctor-department').forEach(select => {
        select.addEventListener('change', function() {
            assignDoctorDepartment(this.dataset.doctorId, this.value);
        });
    });
    
    // Schedule management
    document.querySelectorAll('.schedule-form').forEach(form => {
        form.addEventListener('submit', function(e) {
            e.preventDefault();
            saveDoctorSchedule(this);
        });
    });
    
    // Availability toggles
    document.querySelectorAll('.doctor-availability').forEach(toggle => {
        toggle.addEventListener('change', function() {
            toggleDoctorAvailability(this.dataset.doctorId, this.checked);
        });
    });
    
    // Export doctors
    const exportBtn = document.getElementById('exportDoctors');
    if (exportBtn) {
        exportBtn.addEventListener('click', function() {
            exportData('doctors', this.dataset.format);
        });
    }
}

function filterDoctors() {
    const searchTerm = document.getElementById('doctorSearch')?.value.toLowerCase() || '';
    const department = document.getElementById('deptFilter')?.value || 'all';
    const specialization = document.getElementById('specFilter')?.value || 'all';
    const rows = document.querySelectorAll('#doctorsTable tbody tr');
    
    rows.forEach(row => {
        const name = row.querySelector('.doctor-name')?.textContent.toLowerCase() || '';
        const specialty = row.querySelector('.doctor-specialty')?.textContent.toLowerCase() || '';
        const rowDepartment = row.dataset.department;
        const rowSpecialization = row.dataset.specialization;
        
        const matchesSearch = name.includes(searchTerm) || specialty.includes(searchTerm);
        const matchesDept = department === 'all' || rowDepartment === department;
        const matchesSpec = specialization === 'all' || rowSpecialization === specialization;
        
        row.style.display = (matchesSearch && matchesDept && matchesSpec) ? '' : 'none';
    });
}

function assignDoctorDepartment(doctorId, departmentId) {
    AdminUtils.fetchAPI('admin/doctors/assign-department.php', {
        method: 'POST',
        body: JSON.stringify({ doctor_id: doctorId, department_id: departmentId })
    }).then(data => {
        if (data.success) {
            AdminUtils.showAlert('Department assigned successfully', 'success');
        } else {
            AdminUtils.showAlert('Error assigning department', 'error');
        }
    });
}

function saveDoctorSchedule(form) {
    const formData = new FormData(form);
    const data = Object.fromEntries(formData.entries());
    
    AdminUtils.fetchAPI('admin/doctors/save-schedule.php', {
        method: 'POST',
        body: JSON.stringify(data)
    }).then(result => {
        if (result.success) {
            AdminUtils.showAlert('Schedule saved successfully', 'success');
        } else {
            AdminUtils.showAlert('Error saving schedule', 'error');
        }
    });
}

function toggleDoctorAvailability(doctorId, isAvailable) {
    AdminUtils.fetchAPI('admin/doctors/toggle-availability.php', {
        method: 'POST',
        body: JSON.stringify({ doctor_id: doctorId, available: isAvailable })
    }).then(data => {
        if (data.success) {
            AdminUtils.showAlert(`Doctor is now ${isAvailable ? 'available' : 'unavailable'}`, 'success');
        }
    });
}

// ===== PATIENT MANAGEMENT MODULE =====
function initPatientManagement() {
    console.log('Patient Management initialized');
    
    // Patient search
    const patientSearch = document.getElementById('patientSearch');
    if (patientSearch) {
        const debouncedSearch = AdminUtils.debounce(filterPatients, 300);
        patientSearch.addEventListener('keyup', debouncedSearch);
    }
    
    // Blood group filter
    const bloodFilter = document.getElementById('bloodFilter');
    if (bloodFilter) {
        bloodFilter.addEventListener('change', filterPatients);
    }
    
    // Gender filter
    const genderFilter = document.getElementById('genderFilter');
    if (genderFilter) {
        genderFilter.addEventListener('change', filterPatients);
    }
    
    // Export patients
    const exportBtn = document.getElementById('exportPatients');
    if (exportBtn) {
        exportBtn.addEventListener('click', function() {
            exportPatientData(this.dataset.format);
        });
    }
    
    // Medical history view
    document.querySelectorAll('.view-medical-history').forEach(btn => {
        btn.addEventListener('click', function() {
            viewPatientMedicalHistory(this.dataset.patientId);
        });
    });
    
    // Quick actions
    document.querySelectorAll('.patient-quick-action').forEach(btn => {
        btn.addEventListener('click', function() {
            const action = this.dataset.action;
            const patientId = this.dataset.patientId;
            
            const actions = {
                'appointment': () => window.location.href = `admin/appointments/create.php?patient_id=${patientId}`,
                'record': () => window.location.href = `admin/medical-records/create.php?patient_id=${patientId}`,
                'prescription': () => window.location.href = `admin/prescriptions/create.php?patient_id=${patientId}`
            };
            
            if (actions[action]) {
                actions[action]();
            }
        });
    });
}

function filterPatients() {
    const searchTerm = document.getElementById('patientSearch')?.value.toLowerCase() || '';
    const bloodGroup = document.getElementById('bloodFilter')?.value || 'all';
    const gender = document.getElementById('genderFilter')?.value || 'all';
    const rows = document.querySelectorAll('#patientsTable tbody tr');
    
    rows.forEach(row => {
        const name = row.querySelector('.patient-name')?.textContent.toLowerCase() || '';
        const phone = row.querySelector('.patient-phone')?.textContent || '';
        const email = row.querySelector('.patient-email')?.textContent.toLowerCase() || '';
        const rowBlood = row.dataset.blood;
        const rowGender = row.dataset.gender;
        
        const matchesSearch = name.includes(searchTerm) || phone.includes(searchTerm) || email.includes(searchTerm);
        const matchesBlood = bloodGroup === 'all' || rowBlood === bloodGroup;
        const matchesGender = gender === 'all' || rowGender === gender;
        
        row.style.display = (matchesSearch && matchesBlood && matchesGender) ? '' : 'none';
    });
}

function exportPatientData(format) {
    const filters = {
        blood_group: document.getElementById('bloodFilter')?.value || '',
        gender: document.getElementById('genderFilter')?.value || '',
        from_date: document.getElementById('fromDate')?.value || '',
        to_date: document.getElementById('toDate')?.value || ''
    };
    
    const params = new URLSearchParams({
        format: format,
        ...filters
    });
    
    window.location.href = `admin/patients/export.php?${params}`;
}

function viewPatientMedicalHistory(patientId) {
    window.location.href = `admin/patients/medical-history.php?id=${patientId}`;
}

// ===== APPOINTMENT MANAGEMENT MODULE =====
function initAppointmentManagement() {
    console.log('Appointment Management initialized');
    
    // Date range filter
    const fromDate = document.getElementById('fromDate');
    const toDate = document.getElementById('toDate');
    
    if (fromDate && toDate) {
        [fromDate, toDate].forEach(input => {
            input.addEventListener('change', filterAppointments);
        });
    }
    
    // Status filter
    const statusFilter = document.getElementById('appointmentStatus');
    if (statusFilter) {
        statusFilter.addEventListener('change', filterAppointments);
    }
    
    // Doctor filter
    const doctorFilter = document.getElementById('doctorFilter');
    if (doctorFilter) {
        doctorFilter.addEventListener('change', filterAppointments);
    }
    
    // Appointment actions
    document.querySelectorAll('.appointment-action').forEach(btn => {
        btn.addEventListener('click', function(e) {
            e.preventDefault();
            const action = this.dataset.action;
            const appointmentId = this.dataset.appointmentId;
            
            const actions = {
                'confirm': () => updateAppointmentStatus(appointmentId, 'confirmed'),
                'cancel': () => updateAppointmentStatus(appointmentId, 'cancelled'),
                'complete': () => updateAppointmentStatus(appointmentId, 'completed'),
                'reschedule': () => rescheduleAppointment(appointmentId)
            };
            
            if (actions[action]) {
                AdminUtils.confirmAction(`Are you sure you want to ${action} this appointment?`, actions[action]);
            }
        });
    });
    
    // Calendar view
    const calendar = document.getElementById('appointmentCalendar');
    if (calendar) {
        initAppointmentCalendar();
    }
    
    // Export appointments
    const exportBtn = document.getElementById('exportAppointments');
    if (exportBtn) {
        exportBtn.addEventListener('click', function() {
            exportData('appointments', this.dataset.format);
        });
    }
}

function filterAppointments() {
    const fromDate = document.getElementById('fromDate')?.value || '';
    const toDate = document.getElementById('toDate')?.value || '';
    const status = document.getElementById('appointmentStatus')?.value || 'all';
    const doctorId = document.getElementById('doctorFilter')?.value || 'all';
    
    const params = new URLSearchParams({
        from_date: fromDate,
        to_date: toDate,
        status: status,
        doctor_id: doctorId
    });
    
    window.location.href = `admin/appointments/index.php?${params}`;
}

function updateAppointmentStatus(appointmentId, status) {
    AdminUtils.fetchAPI('admin/appointments/update-status.php', {
        method: 'POST',
        body: JSON.stringify({ appointment_id: appointmentId, status: status })
    }).then(data => {
        if (data.success) {
            AdminUtils.showAlert(`Appointment ${status} successfully`, 'success');
            setTimeout(() => location.reload(), 1000);
        } else {
            AdminUtils.showAlert('Error updating appointment', 'error');
        }
    });
}

function rescheduleAppointment(appointmentId) {
    window.location.href = `admin/appointments/reschedule.php?id=${appointmentId}`;
}

function initAppointmentCalendar() {
    // Initialize FullCalendar if available
    if (typeof FullCalendar !== 'undefined') {
        const calendarEl = document.getElementById('appointmentCalendar');
        const calendar = new FullCalendar.Calendar(calendarEl, {
            initialView: 'dayGridMonth',
            headerToolbar: {
                left: 'prev,next today',
                center: 'title',
                right: 'dayGridMonth,timeGridWeek,timeGridDay'
            },
            events: 'admin/appointments/calendar-events.php',
            eventClick: function(info) {
                window.location.href = `admin/appointments/view.php?id=${info.event.id}`;
            }
        });
        calendar.render();
    }
}

// ===== DEPARTMENT MANAGEMENT MODULE =====
function initDepartmentManagement() {
    console.log('Department Management initialized');
    
    // Department forms
    document.querySelectorAll('.department-form').forEach(form => {
        form.addEventListener('submit', function(e) {
            e.preventDefault();
            saveDepartment(this);
        });
    });
    
    // Delete department
    document.querySelectorAll('.delete-department').forEach(btn => {
        btn.addEventListener('click', function() {
            AdminUtils.confirmAction(
                'Are you sure you want to delete this department?',
                () => deleteDepartment(this.dataset.deptId)
            );
        });
    });
    
    // Assign head
    document.querySelectorAll('.assign-head').forEach(btn => {
        btn.addEventListener('click', function() {
            const deptId = this.dataset.deptId;
            const doctorId = document.getElementById(`headDoctor_${deptId}`)?.value;
            if (doctorId) {
                assignDepartmentHead(deptId, doctorId);
            }
        });
    });
}

function saveDepartment(form) {
    const formData = new FormData(form);
    const data = Object.fromEntries(formData.entries());
    
    AdminUtils.fetchAPI('admin/departments/save.php', {
        method: 'POST',
        body: JSON.stringify(data)
    }).then(result => {
        if (result.success) {
            AdminUtils.showAlert('Department saved successfully', 'success');
            setTimeout(() => location.reload(), 1000);
        } else {
            AdminUtils.showAlert('Error saving department', 'error');
        }
    });
}

function deleteDepartment(deptId) {
    AdminUtils.fetchAPI('admin/departments/delete.php', {
        method: 'POST',
        body: JSON.stringify({ dept_id: deptId })
    }).then(data => {
        if (data.success) {
            AdminUtils.showAlert('Department deleted successfully', 'success');
            setTimeout(() => location.reload(), 1000);
        } else {
            AdminUtils.showAlert('Error deleting department', 'error');
        }
    });
}

function assignDepartmentHead(deptId, doctorId) {
    AdminUtils.fetchAPI('admin/departments/assign-head.php', {
        method: 'POST',
        body: JSON.stringify({ dept_id: deptId, doctor_id: doctorId })
    }).then(data => {
        if (data.success) {
            AdminUtils.showAlert('Department head assigned successfully', 'success');
        } else {
            AdminUtils.showAlert('Error assigning department head', 'error');
        }
    });
}

// ===== MEDICAL RECORDS MODULE =====
function initMedicalRecords() {
    console.log('Medical Records initialized');
    
    // Search records
    const recordSearch = document.getElementById('recordSearch');
    if (recordSearch) {
        recordSearch.addEventListener('keyup', AdminUtils.debounce(function() {
            searchTable('recordSearch', 'recordsTable');
        }, 300));
    }
    
    // Filter by date
    const recordDate = document.getElementById('recordDate');
    if (recordDate) {
        recordDate.addEventListener('change', function() {
            window.location.href = `admin/medical-records/index.php?date=${this.value}`;
        });
    }
    
    // Export records
    const exportBtn = document.getElementById('exportRecords');
    if (exportBtn) {
        exportBtn.addEventListener('click', function() {
            exportData('medical-records', this.dataset.format);
        });
    }
    
    // Print record
    document.querySelectorAll('.print-record').forEach(btn => {
        btn.addEventListener('click', function() {
            printElement('recordContent');
        });
    });
}

// ===== PRESCRIPTIONS MODULE =====
function initPrescriptions() {
    console.log('Prescriptions initialized');
    
    // Search prescriptions
    const prescriptionSearch = document.getElementById('prescriptionSearch');
    if (prescriptionSearch) {
        prescriptionSearch.addEventListener('keyup', AdminUtils.debounce(function() {
            searchTable('prescriptionSearch', 'prescriptionsTable');
        }, 300));
    }
    
    // Add medicine row
    const addMedicineBtn = document.getElementById('addMedicine');
    if (addMedicineBtn) {
        addMedicineBtn.addEventListener('click', addMedicineRow);
    }
    
    // Print prescription
    document.querySelectorAll('.print-prescription').forEach(btn => {
        btn.addEventListener('click', function() {
            printElement('prescriptionContent');
        });
    });
}

function addMedicineRow() {
    const container = document.getElementById('medicinesContainer');
    const template = document.getElementById('medicineRowTemplate');
    
    if (container && template) {
        const newRow = template.content.cloneNode(true);
        const rowCount = container.children.length + 1;
        
        // Update IDs
        newRow.querySelectorAll('[name]').forEach(input => {
            input.name = input.name.replace('[]', `[${rowCount}]`);
        });
        
        container.appendChild(newRow);
    }
}

// ===== REPORT GENERATION MODULE =====
function initReportGeneration() {
    console.log('Report Generation initialized');
    
    // Report type selection
    const reportType = document.getElementById('reportType');
    if (reportType) {
        reportType.addEventListener('change', function() {
            toggleReportOptions(this.value);
        });
    }
    
    // Date range presets
    const datePreset = document.getElementById('datePreset');
    if (datePreset) {
        datePreset.addEventListener('change', function() {
            setDateRangeFromPreset(this.value);
        });
    }
    
    // Generate report
    const generateBtn = document.getElementById('generateReport');
    if (generateBtn) {
        generateBtn.addEventListener('click', generateReport);
    }
    
    // Export report
    document.querySelectorAll('.export-report').forEach(btn => {
        btn.addEventListener('click', function() {
            exportReport(this.dataset.format);
        });
    });
    
    // Print report
    const printBtn = document.getElementById('printReport');
    if (printBtn) {
        printBtn.addEventListener('click', function() {
            printElement('reportContent');
        });
    }
    
    // Schedule report
    const scheduleBtn = document.getElementById('scheduleReport');
    if (scheduleBtn) {
        scheduleBtn.addEventListener('click', function() {
            scheduleReport();
        });
    }
}

function toggleReportOptions(reportType) {
    document.querySelectorAll('.report-options').forEach(opt => {
        opt.style.display = 'none';
    });
    
    const selectedOptions = document.getElementById(reportType + 'Options');
    if (selectedOptions) {
        selectedOptions.style.display = 'block';
    }
}

function setDateRangeFromPreset(preset) {
    const today = new Date();
    let fromDate = new Date();
    let toDate = new Date();
    
    switch(preset) {
        case 'today':
            fromDate = today;
            toDate = today;
            break;
        case 'yesterday':
            fromDate.setDate(today.getDate() - 1);
            toDate.setDate(today.getDate() - 1);
            break;
        case 'this_week':
            fromDate.setDate(today.getDate() - today.getDay());
            toDate = today;
            break;
        case 'last_week':
            fromDate.setDate(today.getDate() - today.getDay() - 7);
            toDate.setDate(today.getDate() - today.getDay() - 1);
            break;
        case 'this_month':
            fromDate = new Date(today.getFullYear(), today.getMonth(), 1);
            toDate = today;
            break;
        case 'last_month':
            fromDate = new Date(today.getFullYear(), today.getMonth() - 1, 1);
            toDate = new Date(today.getFullYear(), today.getMonth(), 0);
            break;
        case 'this_year':
            fromDate = new Date(today.getFullYear(), 0, 1);
            toDate = today;
            break;
    }
    
    document.getElementById('fromDate').value = AdminUtils.formatDate(fromDate);
    document.getElementById('toDate').value = AdminUtils.formatDate(toDate);
}

function generateReport() {
    const form = document.getElementById('reportForm');
    if (form) {
        form.submit();
    }
}

function exportReport(format) {
    const reportId = document.getElementById('reportId')?.value;
    const params = new URLSearchParams({
        id: reportId,
        format: format
    });
    
    if (reportId) {
        window.location.href = `admin/reports/export.php?${params}`;
    }
}

function scheduleReport() {
    // Open scheduling modal
    const modal = new bootstrap.Modal(document.getElementById('scheduleReportModal'));
    modal.show();
}

// ===== GALLERY MANAGEMENT MODULE =====
function initGalleryManagement() {
    console.log('Gallery Management initialized');
    
    // Image upload
    const uploadForm = document.getElementById('galleryUploadForm');
    if (uploadForm) {
        uploadForm.addEventListener('submit', function(e) {
            e.preventDefault();
            uploadGalleryImage(this);
        });
    }
    
    // Image preview
    const imageInput = document.getElementById('galleryImage');
    if (imageInput) {
        imageInput.addEventListener('change', previewImage);
    }
    
    // Delete image
    document.querySelectorAll('.delete-image').forEach(btn => {
        btn.addEventListener('click', function() {
            AdminUtils.confirmAction(
                'Are you sure you want to delete this image?',
                () => deleteGalleryImage(this.dataset.imageId)
            );
        });
    });
    
    // Category filter
    const categoryFilter = document.getElementById('galleryCategory');
    if (categoryFilter) {
        categoryFilter.addEventListener('change', function() {
            filterGallery(this.value);
        });
    }
    
    // Bulk upload
    const bulkUpload = document.getElementById('bulkUpload');
    if (bulkUpload) {
        bulkUpload.addEventListener('change', handleBulkUpload);
    }
}

function uploadGalleryImage(form) {
    const formData = new FormData(form);
    
    AdminUtils.fetchAPI('admin/gallery/upload.php', {
        method: 'POST',
        body: formData
    }).then(data => {
        if (data.success) {
            AdminUtils.showAlert('Image uploaded successfully', 'success');
            setTimeout(() => location.reload(), 1000);
        } else {
            AdminUtils.showAlert('Error uploading image: ' + (data.message || ''), 'error');
        }
    });
}

function previewImage(event) {
    const preview = document.getElementById('imagePreview');
    if (preview && event.target.files[0]) {
        const reader = new FileReader();
        reader.onload = function(e) {
            preview.src = e.target.result;
            preview.style.display = 'block';
        };
        reader.readAsDataURL(event.target.files[0]);
    }
}

function deleteGalleryImage(imageId) {
    AdminUtils.fetchAPI('admin/gallery/delete.php', {
        method: 'POST',
        body: JSON.stringify({ image_id: imageId })
    }).then(data => {
        if (data.success) {
            AdminUtils.showAlert('Image deleted successfully', 'success');
            setTimeout(() => location.reload(), 1000);
        } else {
            AdminUtils.showAlert('Error deleting image', 'error');
        }
    });
}

function filterGallery(category) {
    const items = document.querySelectorAll('.gallery-item');
    items.forEach(item => {
        if (category === 'all' || item.dataset.category === category) {
            item.style.display = 'block';
        } else {
            item.style.display = 'none';
        }
    });
}

function handleBulkUpload(event) {
    const files = event.target.files;
    if (files.length > 0) {
        AdminUtils.showAlert(`Uploading ${files.length} files...`, 'info');
        // Implement bulk upload logic
    }
}

// ===== BLOG MANAGEMENT MODULE =====
function initBlogManagement() {
    console.log('Blog Management initialized');
    
    // Blog post form
    const blogForm = document.getElementById('blogForm');
    if (blogForm) {
        blogForm.addEventListener('submit', function(e) {
            e.preventDefault();
            saveBlogPost(this);
        });
    }
    
    // Delete post
    document.querySelectorAll('.delete-post').forEach(btn => {
        btn.addEventListener('click', function() {
            AdminUtils.confirmAction(
                'Are you sure you want to delete this post?',
                () => deleteBlogPost(this.dataset.postId)
            );
        });
    });
    
    // Category filter
    const categoryFilter = document.getElementById('blogCategory');
    if (categoryFilter) {
        categoryFilter.addEventListener('change', function() {
            filterBlogPosts(this.value);
        });
    }
    
    // Status filter
    const statusFilter = document.getElementById('postStatus');
    if (statusFilter) {
        statusFilter.addEventListener('change', function() {
            filterBlogPosts(null, this.value);
        });
    }
    
    // Rich text editor
    initRichTextEditor();
    
    // Auto-save draft
    let autoSaveTimer;
    const contentEditor = document.getElementById('postContent');
    if (contentEditor) {
        contentEditor.addEventListener('keyup', function() {
            clearTimeout(autoSaveTimer);
            autoSaveTimer = setTimeout(autoSaveDraft, 2000);
        });
    }
}

function saveBlogPost(form) {
    const formData = new FormData(form);
    
    AdminUtils.fetchAPI('admin/blog/save.php', {
        method: 'POST',
        body: formData
    }).then(data => {
        if (data.success) {
            AdminUtils.showAlert('Blog post saved successfully', 'success');
            if (!formData.has('draft')) {
                setTimeout(() => window.location.href = 'admin/blog/index.php', 1000);
            }
        } else {
            AdminUtils.showAlert('Error saving blog post', 'error');
        }
    });
}

function deleteBlogPost(postId) {
    AdminUtils.fetchAPI('admin/blog/delete.php', {
        method: 'POST',
        body: JSON.stringify({ post_id: postId })
    }).then(data => {
        if (data.success) {
            AdminUtils.showAlert('Blog post deleted successfully', 'success');
            setTimeout(() => location.reload(), 1000);
        } else {
            AdminUtils.showAlert('Error deleting blog post', 'error');
        }
    });
}

function filterBlogPosts(category, status) {
    const rows = document.querySelectorAll('#blogTable tbody tr');
    rows.forEach(row => {
        const rowCategory = row.dataset.category;
        const rowStatus = row.dataset.status;
        
        const categoryMatch = !category || category === 'all' || rowCategory === category;
        const statusMatch = !status || status === 'all' || rowStatus === status;
        
        row.style.display = (categoryMatch && statusMatch) ? '' : 'none';
    });
}

function initRichTextEditor() {
    // Initialize TinyMCE or similar if available
    if (typeof tinymce !== 'undefined') {
        tinymce.init({
            selector: '#postContent',
            height: 500,
            menubar: true,
            plugins: [
                'advlist autolink lists link image charmap print preview anchor',
                'searchreplace visualblocks code fullscreen',
                'insertdatetime media table paste code help wordcount'
            ],
            toolbar: 'undo redo | formatselect | bold italic backcolor | \
                     alignleft aligncenter alignright alignjustify | \
                     bullist numlist outdent indent | removeformat | help',
            images_upload_url: 'admin/blog/upload-image.php',
            automatic_uploads: true
        });
    }
}

function autoSaveDraft() {
    const title = document.getElementById('postTitle')?.value;
    const content = document.getElementById('postContent')?.value;
    
    if (title || content) {
        AdminUtils.fetchAPI('admin/blog/auto-save.php', {
            method: 'POST',
            body: JSON.stringify({
                title: title,
                content: content,
                excerpt: document.getElementById('postExcerpt')?.value
            })
        }).then(data => {
            if (data.success) {
                AdminUtils.showAlert('Draft saved', 'info', 1500);
            }
        });
    }
}

// ===== SETTINGS MODULE =====
function initSettings() {
    console.log('Settings initialized');
    
    // Settings tabs
    document.querySelectorAll('.settings-tab').forEach(tab => {
        tab.addEventListener('click', function(e) {
            e.preventDefault();
            switchSettingsTab(this.dataset.tab);
        });
    });
    
    // Save settings
    const saveSettings = document.getElementById('saveSettings');
    if (saveSettings) {
        saveSettings.addEventListener('click', saveSystemSettings);
    }
    
    // Backup database
    const backupBtn = document.getElementById('backupDatabase');
    if (backupBtn) {
        backupBtn.addEventListener('click', backupDatabase);
    }
    
    // Restore database
    const restoreBtn = document.getElementById('restoreDatabase');
    if (restoreBtn) {
        restoreBtn.addEventListener('click', () => document.getElementById('restoreFile').click());
    }
    
    const restoreFile = document.getElementById('restoreFile');
    if (restoreFile) {
        restoreFile.addEventListener('change', function() {
            restoreDatabase(this.files[0]);
        });
    }
    
    // Clear logs
    const clearLogs = document.getElementById('clearLogs');
    if (clearLogs) {
        clearLogs.addEventListener('click', function() {
            AdminUtils.confirmAction(
                'Are you sure you want to clear all logs?',
                clearSystemLogs
            );
        });
    }
    
    // Test email
    const testEmail = document.getElementById('testEmail');
    if (testEmail) {
        testEmail.addEventListener('click', testEmailSettings);
    }
}

function switchSettingsTab(tabId) {
    // Hide all tabs
    document.querySelectorAll('.settings-tab-pane').forEach(pane => {
        pane.style.display = 'none';
    });
    
    // Deactivate all tabs
    document.querySelectorAll('.settings-tab').forEach(tab => {
        tab.classList.remove('active');
    });
    
    // Show selected tab
    const selectedPane = document.getElementById(tabId + 'Tab');
    if (selectedPane) {
        selectedPane.style.display = 'block';
    }
    
    // Activate selected tab
    const selectedTab = document.querySelector(`.settings-tab[data-tab="${tabId}"]`);
    if (selectedTab) {
        selectedTab.classList.add('active');
    }
    
    // Update URL hash
    window.location.hash = tabId;
}

function saveSystemSettings() {
    const form = document.getElementById('settingsForm');
    if (!form) return;
    
    const formData = new FormData(form);
    const data = Object.fromEntries(formData.entries());
    
    AdminUtils.fetchAPI('admin/settings/save.php', {
        method: 'POST',
        body: JSON.stringify(data)
    }).then(result => {
        if (result.success) {
            AdminUtils.showAlert('Settings saved successfully', 'success');
        } else {
            AdminUtils.showAlert('Error saving settings', 'error');
        }
    });
}

function backupDatabase() {
    AdminUtils.showLoader(true);
    
    fetch('admin/settings/backup.php')
        .then(response => response.blob())
        .then(blob => {
            const url = window.URL.createObjectURL(blob);
            const a = document.createElement('a');
            a.href = url;
            a.download = `backup_${AdminUtils.formatDate(new Date(), 'YYYY-MM-DD_HHmm')}.sql`;
            a.click();
            window.URL.revokeObjectURL(url);
            AdminUtils.showLoader(false);
            AdminUtils.showAlert('Database backup created successfully', 'success');
        })
        .catch(error => {
            AdminUtils.showLoader(false);
            AdminUtils.showAlert('Error creating backup', 'error');
        });
}

function restoreDatabase(file) {
    if (!file) return;
    
    const formData = new FormData();
    formData.append('backup', file);
    
    AdminUtils.confirmAction(
        'Restoring will overwrite current data. Continue?',
        () => {
            AdminUtils.showLoader(true);
            
            fetch('admin/settings/restore.php', {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                AdminUtils.showLoader(false);
                if (data.success) {
                    AdminUtils.showAlert('Database restored successfully', 'success');
                    setTimeout(() => location.reload(), 2000);
                } else {
                    AdminUtils.showAlert('Error restoring database', 'error');
                }
            });
        }
    );
}

function clearSystemLogs() {
    AdminUtils.fetchAPI('admin/settings/clear-logs.php', {
        method: 'POST'
    }).then(data => {
        if (data.success) {
            AdminUtils.showAlert('Logs cleared successfully', 'success');
            setTimeout(() => location.reload(), 1000);
        } else {
            AdminUtils.showAlert('Error clearing logs', 'error');
        }
    });
}

function testEmailSettings() {
    const email = document.getElementById('testEmailAddress')?.value;
    if (!email) {
        AdminUtils.showAlert('Please enter an email address', 'warning');
        return;
    }
    
    AdminUtils.fetchAPI('admin/settings/test-email.php', {
        method: 'POST',
        body: JSON.stringify({ email: email })
    }).then(data => {
        if (data.success) {
            AdminUtils.showAlert('Test email sent successfully', 'success');
        } else {
            AdminUtils.showAlert('Error sending test email', 'error');
        }
    });
}

// ===== CHARTS MODULE =====
function initCharts() {
    // Initialize charts if Chart.js is available
    if (typeof Chart === 'undefined') return;
    
    // Appointments chart
    const appointmentsCtx = document.getElementById('appointmentsChart');
    if (appointmentsCtx) {
        new Chart(appointmentsCtx, {
            type: 'line',
            data: {
                labels: JSON.parse(appointmentsCtx.dataset.labels || '[]'),
                datasets: [{
                    label: 'Appointments',
                    data: JSON.parse(appointmentsCtx.dataset.values || '[]'),
                    borderColor: '#4361ee',
                    backgroundColor: 'rgba(67, 97, 238, 0.1)',
                    tension: 0.4,
                    fill: true
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: false }
                }
            }
        });
    }
    
    // Department distribution chart
    const deptCtx = document.getElementById('departmentChart');
    if (deptCtx) {
        new Chart(deptCtx, {
            type: 'doughnut',
            data: {
                labels: JSON.parse(deptCtx.dataset.labels || '[]'),
                datasets: [{
                    data: JSON.parse(deptCtx.dataset.values || '[]'),
                    backgroundColor: [
                        '#4361ee',
                        '#3f37c9',
                        '#4cc9f0',
                        '#f72585',
                        '#f8961e'
                    ]
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { position: 'bottom' }
                }
            }
        });
    }
}

// ===== DATA TABLES MODULE =====
function initDataTables() {
    // Initialize DataTables if available
    if (typeof $.fn.DataTable !== 'undefined') {
        $('.data-table').DataTable({
            pageLength: 25,
            responsive: true,
            language: {
                search: "_INPUT_",
                searchPlaceholder: "Search...",
                lengthMenu: "Show _MENU_ entries",
                info: "Showing _START_ to _END_ of _TOTAL_ entries",
                paginate: {
                    first: '<i class="fas fa-angle-double-left"></i>',
                    previous: '<i class="fas fa-angle-left"></i>',
                    next: '<i class="fas fa-angle-right"></i>',
                    last: '<i class="fas fa-angle-double-right"></i>'
                }
            }
        });
    }
}

// ===== FORM VALIDATION MODULE =====
function initFormValidation() {
    const forms = document.querySelectorAll('.needs-validation');
    
    forms.forEach(form => {
        form.addEventListener('submit', function(event) {
            if (!form.checkValidity()) {
                event.preventDefault();
                event.stopPropagation();
            }
            form.classList.add('was-validated');
        }, false);
    });
    
    // Password strength indicator
    const passwordInput = document.getElementById('password');
    if (passwordInput) {
        passwordInput.addEventListener('keyup', checkPasswordStrength);
    }
}

function checkPasswordStrength() {
    const password = document.getElementById('password').value;
    const strengthBar = document.getElementById('passwordStrength');
    
    if (!strengthBar) return;
    
    let strength = 0;
    
    if (password.length >= 8) strength++;
    if (password.match(/[a-z]+/)) strength++;
    if (password.match(/[A-Z]+/)) strength++;
    if (password.match(/[0-9]+/)) strength++;
    if (password.match(/[$@#&!]+/)) strength++;
    
    const strengths = ['Very Weak', 'Weak', 'Fair', 'Good', 'Strong'];
    const colors = ['#dc3545', '#fd7e14', '#ffc107', '#20c997', '#28a745'];
    
    strengthBar.style.width = (strength * 20) + '%';
    strengthBar.textContent = strengths[strength - 1] || '';
    strengthBar.style.backgroundColor = colors[strength - 1] || '#dc3545';
}

// ===== NOTIFICATIONS MODULE =====
function initNotifications() {
    // Mark notification as read
    document.querySelectorAll('.mark-notification-read').forEach(btn => {
        btn.addEventListener('click', function() {
            markNotificationRead(this.dataset.notificationId);
        });
    });
    
    // Mark all as read
    const markAllBtn = document.getElementById('markAllRead');
    if (markAllBtn) {
        markAllBtn.addEventListener('click', markAllNotificationsRead);
    }
    
    // Fetch new notifications periodically
    if (document.getElementById('notificationBell')) {
        setInterval(fetchNotifications, 30000); // Every 30 seconds
    }
}

function markNotificationRead(notificationId) {
    AdminUtils.fetchAPI('admin/notifications/mark-read.php', {
        method: 'POST',
        body: JSON.stringify({ notification_id: notificationId })
    }).then(data => {
        if (data.success) {
            const badge = document.getElementById('notificationCount');
            if (badge) {
                const count = parseInt(badge.textContent) - 1;
                badge.textContent = count;
                if (count <= 0) {
                    badge.style.display = 'none';
                }
            }
        }
    });
}

function markAllNotificationsRead() {
    AdminUtils.fetchAPI('admin/notifications/mark-all-read.php', {
        method: 'POST'
    }).then(data => {
        if (data.success) {
            location.reload();
        }
    });
}

function fetchNotifications() {
    AdminUtils.fetchAPI('admin/notifications/get.php')
        .then(data => {
            if (data.count > 0) {
                const badge = document.getElementById('notificationCount');
                if (badge) {
                    badge.textContent = data.count;
                    badge.style.display = 'inline';
                }
            }
        });
}

// ===== MODALS MODULE =====
function initModals() {
    // Modal close on escape
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') {
            const modals = document.querySelectorAll('.modal.show');
            modals.forEach(modal => {
                const instance = bootstrap.Modal.getInstance(modal);
                if (instance) instance.hide();
            });
        }
    });
    
    // Modal backdrop click prevention for important modals
    document.querySelectorAll('.modal[data-backdrop="static"]').forEach(modal => {
        modal.addEventListener('hidePrevented', function() {
            AdminUtils.showAlert('Please complete the action before closing', 'warning');
        });
    });
}

// ===== TOOLTIPS MODULE =====
function initTooltips() {
    // Initialize Bootstrap tooltips
    const tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
    tooltipTriggerList.map(tooltipTriggerEl => new bootstrap.Tooltip(tooltipTriggerEl));
    
    // Initialize Bootstrap popovers
    const popoverTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="popover"]'));
    popoverTriggerList.map(popoverTriggerEl => new bootstrap.Popover(popoverTriggerEl));
}

// ===== HELPER FUNCTIONS =====
function searchTable(inputId, tableId) {
    const input = document.getElementById(inputId);
    const table = document.getElementById(tableId);
    
    if (!input || !table) return;
    
    const searchTerm = input.value.toLowerCase();
    const rows = table.querySelectorAll('tbody tr');
    
    rows.forEach(row => {
        const text = row.textContent.toLowerCase();
        row.style.display = text.includes(searchTerm) ? '' : 'none';
    });
}

function exportData(type, format) {
    const params = new URLSearchParams({
        type: type,
        format: format,
        from_date: document.getElementById('fromDate')?.value || '',
        to_date: document.getElementById('toDate')?.value || '',
        filters: document.getElementById('filterData')?.value || ''
    });
    
    window.location.href = `admin/export.php?${params}`;
}

function printElement(elementId) {
    const element = document.getElementById(elementId);
    if (!element) return;
    
    const printWindow = window.open('', '_blank');
    const styles = document.querySelectorAll('style, link[rel="stylesheet"]');
    let stylesHtml = '';
    
    styles.forEach(style => {
        if (style.tagName === 'STYLE') {
            stylesHtml += style.outerHTML;
        } else if (style.tagName === 'LINK') {
            stylesHtml += style.outerHTML;
        }
    });
    
    printWindow.document.write(`
        <html>
            <head>
                <title>Print</title>
                ${stylesHtml}
                <style>
                    body { padding: 20px; }
                    @media print {
                        .no-print { display: none; }
                        .page-break { page-break-before: always; }
                    }
                </style>
            </head>
            <body>
                <div class="no-print text-end mb-3">
                    <button onclick="window.print()" class="btn btn-primary">
                        <i class="fas fa-print"></i> Print
                    </button>
                    <button onclick="window.close()" class="btn btn-secondary">
                        <i class="fas fa-times"></i> Close
                    </button>
                </div>
                <div class="print-content">
                    ${element.outerHTML}
                </div>
            </body>
        </html>
    `);
    
    printWindow.document.close();
}

// Export utilities for use in other scripts
window.AdminUtils = AdminUtils;
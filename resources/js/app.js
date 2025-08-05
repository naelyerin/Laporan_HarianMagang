import './bootstrap';

import Alpine from 'alpinejs';
import * as bootstrap from 'bootstrap';
import Chart from 'chart.js/auto';
import jsPDF from 'jspdf';
import autoTable from 'jspdf-autotable';
import * as XLSX from 'xlsx';

// Make libraries available globally
window.Alpine = Alpine;
window.bootstrap = bootstrap;
window.Chart = Chart;
window.jsPDF = jsPDF;
window.autoTable = autoTable;
window.XLSX = XLSX;

Alpine.start();

// Custom validation functions
window.validateForm = function(formId) {
    const form = document.getElementById(formId);
    if (!form) return false;
    
    const inputs = form.querySelectorAll('input[required], select[required], textarea[required]');
    let isValid = true;
    
    inputs.forEach(input => {
        if (!input.value.trim()) {
            input.classList.add('is-invalid');
            isValid = false;
        } else {
            input.classList.remove('is-invalid');
        }
    });
    
    return isValid;
};

// File upload validation
window.validateFileUpload = function(input, maxSize = 5) {
    const file = input.files[0];
    if (!file) return true;
    
    const maxSizeMB = maxSize * 1024 * 1024; // Convert to bytes
    if (file.size > maxSizeMB) {
        alert(`File terlalu besar. Maksimal ${maxSize}MB`);
        input.value = '';
        return false;
    }
    
    return true;
};

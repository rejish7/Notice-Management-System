document.addEventListener('DOMContentLoaded', function() {
    // Question Bank form
    updateSubjectOptions('facultySelect', 'subjectSelect');
    
    // Syllabus form
    updateSubjectOptions('syllabusFactultySelect', 'syllabusSubjectSelect');
    
    // Notes form
    updateSubjectOptions('notesFacultySelect', 'notesSubjectSelect');
    
    // Add validation to prevent form submission if required fields are empty
    const forms = document.querySelectorAll('form');
    forms.forEach(form => {
        form.addEventListener('submit', function(e) {
            const requiredFields = form.querySelectorAll('[required]');
            let isValid = true;
            
            requiredFields.forEach(field => {
                if (!field.value.trim()) {
                    isValid = false;
                    field.classList.add('error');
                } else {
                    field.classList.remove('error');
                }
            });
            
            if (!isValid) {
                e.preventDefault();
                alert('Please fill in all required fields');
            }
        });
    });
  });
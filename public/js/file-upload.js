/**
 * PetFinder - File Upload Preview Handler
 * Handles drag-and-drop and preview for file uploads
 */
document.addEventListener('DOMContentLoaded', function() {
    // Find all file upload areas
    const uploadAreas = document.querySelectorAll('.file-upload-area');
    
    uploadAreas.forEach(uploadArea => {
        const fileInput = uploadArea.querySelector('input[type="file"]');
        if (!fileInput) return;
        
        // Find the preview container (sibling with id containing 'preview')
        const previewContainer = uploadArea.parentElement.querySelector('.image-preview-grid:not(.mb-lg)') ||
                                 uploadArea.nextElementSibling;
        
        // Drag and drop events
        ['dragenter', 'dragover', 'dragleave', 'drop'].forEach(eventName => {
            uploadArea.addEventListener(eventName, preventDefaults, false);
        });

        function preventDefaults(e) {
            e.preventDefault();
            e.stopPropagation();
        }

        ['dragenter', 'dragover'].forEach(eventName => {
            uploadArea.addEventListener(eventName, () => uploadArea.classList.add('dragover'), false);
        });

        ['dragleave', 'drop'].forEach(eventName => {
            uploadArea.addEventListener(eventName, () => uploadArea.classList.remove('dragover'), false);
        });

        // Handle drop
        uploadArea.addEventListener('drop', function(e) {
            const dt = e.dataTransfer;
            const files = dt.files;
            fileInput.files = files;
            handleFiles(fileInput, previewContainer);
        });

        // Handle file selection
        fileInput.addEventListener('change', function() {
            handleFiles(this, previewContainer);
        });
    });

    function handleFiles(input, previewContainer) {
        if (!previewContainer) return;
        
        // Clear only new previews (keep current images)
        const newPreviews = previewContainer.querySelectorAll('.image-preview-item:not(.current-image)');
        newPreviews.forEach(item => item.remove());
        
        const files = input.files;
        if (files.length === 0) return;

        Array.from(files).forEach((file, index) => {
            if (!file.type.startsWith('image/')) return;

            const reader = new FileReader();
            reader.onload = function(e) {
                const previewItem = document.createElement('div');
                previewItem.className = 'image-preview-item';
                previewItem.innerHTML = `
                    <img src="${e.target.result}" alt="Nouvelle photo ${index + 1}">
                    <span class="image-label">Nouvelle</span>
                `;
                previewContainer.appendChild(previewItem);
            };
            reader.readAsDataURL(file);
        });
    }
});

/**
 * Image Upload Handler
 * Gère l'upload d'images avec drag & drop et preview
 */
class ImageUploadHandler {
    constructor(options = {}) {
        this.options = {
            uploadUrl: '',
            deleteUrl: '',
            maxSize: 5 * 1024 * 1024, // 5MB
            allowedTypes: ['image/jpeg', 'image/png', 'image/jpg', 'image/gif'],
            ...options
        };
        
        this.init();
    }

    init() {
        this.setupEventListeners();
    }

    setupEventListeners() {
        // Drag & drop events
        document.addEventListener('DOMContentLoaded', () => {
            const dropZones = document.querySelectorAll('.image-drop-zone');
            
            dropZones.forEach(zone => {
                zone.addEventListener('dragover', this.handleDragOver.bind(this));
                zone.addEventListener('drop', this.handleDrop.bind(this));
                zone.addEventListener('dragleave', this.handleDragLeave.bind(this));
                
                // File input change
                const fileInput = zone.querySelector('input[type="file"]');
                if (fileInput) {
                    fileInput.addEventListener('change', this.handleFileSelect.bind(this));
                }
                
                // Upload button
                const uploadBtn = zone.querySelector('.upload-btn');
                if (uploadBtn) {
                    uploadBtn.addEventListener('click', () => fileInput.click());
                }
            });
        });
    }

    handleDragOver(e) {
        e.preventDefault();
        e.currentTarget.classList.add('drag-over');
    }

    handleDragLeave(e) {
        e.preventDefault();
        e.currentTarget.classList.remove('drag-over');
    }

    handleDrop(e) {
        e.preventDefault();
        const zone = e.currentTarget;
        zone.classList.remove('drag-over');
        
        const files = e.dataTransfer.files;
        if (files.length > 0) {
            this.processFile(files[0], zone);
        }
    }

    handleFileSelect(e) {
        const file = e.target.files[0];
        if (file) {
            this.processFile(file, e.target.closest('.image-drop-zone'));
        }
    }

    processFile(file, dropZone) {
        // Validate file
        if (!this.validateFile(file)) {
            return;
        }

        // Show preview
        this.showPreview(file, dropZone);
        
        // Upload file
        this.uploadFile(file, dropZone);
    }

    validateFile(file) {
        // Check file type
        if (!this.options.allowedTypes.includes(file.type)) {
            this.showError('Type de fichier non supporté. Utilisez JPG, PNG ou GIF.');
            return false;
        }

        // Check file size
        if (file.size > this.options.maxSize) {
            this.showError(`Fichier trop volumineux. Taille maximum: ${this.formatFileSize(this.options.maxSize)}`);
            return false;
        }

        return true;
    }

    showPreview(file, dropZone) {
        const reader = new FileReader();
        reader.onload = (e) => {
            const preview = dropZone.querySelector('.image-preview');
            if (preview) {
                preview.innerHTML = `
                    <img src="${e.target.result}" alt="Preview" class="w-full h-full object-cover rounded">
                    <div class="absolute top-2 right-2">
                        <button type="button" class="remove-preview bg-red-500 text-white rounded-full w-6 h-6 flex items-center justify-center text-sm">
                            ×
                        </button>
                    </div>
                `;
                
                // Add remove preview event
                const removeBtn = preview.querySelector('.remove-preview');
                if (removeBtn) {
                    removeBtn.addEventListener('click', () => {
                        preview.innerHTML = '';
                        const fileInput = dropZone.querySelector('input[type="file"]');
                        if (fileInput) fileInput.value = '';
                    });
                }
            }
        };
        reader.readAsDataURL(file);
    }

    async uploadFile(file, dropZone) {
        const formData = new FormData();
        formData.append('image', file);

        // Get upload URL from data attribute
        const uploadUrl = dropZone.dataset.uploadUrl;
        if (!uploadUrl) {
            this.showError('URL d\'upload non configurée');
            return;
        }

        try {
            // Show loading state
            this.showLoading(dropZone, true);

            const response = await fetch(uploadUrl, {
                method: 'POST',
                body: formData,
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                }
            });

            const result = await response.json();

            if (result.success) {
                this.showSuccess(result.message);
                
                // Update hidden input with image path
                const hiddenInput = dropZone.querySelector('input[name="image_path"]');
                if (hiddenInput) {
                    hiddenInput.value = result.image_url;
                }
                
                // Update preview with server image
                const preview = dropZone.querySelector('.image-preview');
                if (preview) {
                    preview.innerHTML = `
                        <img src="${result.image_url}" alt="Uploaded" class="w-full h-full object-cover rounded">
                        <div class="absolute top-2 right-2">
                            <button type="button" class="remove-image bg-red-500 text-white rounded-full w-6 h-6 flex items-center justify-center text-sm">
                                ×
                            </button>
                        </div>
                    `;
                    
                    // Add remove image event
                    const removeBtn = preview.querySelector('.remove-image');
                    if (removeBtn) {
                        removeBtn.addEventListener('click', () => this.removeImage(dropZone));
                    }
                }
            } else {
                this.showError(result.error || 'Erreur lors de l\'upload');
            }
        } catch (error) {
            this.showError('Erreur de connexion');
            console.error('Upload error:', error);
        } finally {
            this.showLoading(dropZone, false);
        }
    }

    async removeImage(dropZone) {
        const modelType = dropZone.dataset.modelType;
        const modelId = dropZone.dataset.modelId;
        const field = dropZone.dataset.field || 'image';

        if (!modelType || !modelId) {
            this.showError('Informations manquantes pour supprimer l\'image');
            return;
        }

        try {
            const response = await fetch('/client/images', {
                method: 'DELETE',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                },
                body: JSON.stringify({
                    model_type: modelType,
                    model_id: modelId,
                    field: field
                })
            });

            const result = await response.json();

            if (result.success) {
                this.showSuccess(result.message);
                
                // Clear preview
                const preview = dropZone.querySelector('.image-preview');
                if (preview) {
                    preview.innerHTML = '';
                }
                
                // Clear hidden input
                const hiddenInput = dropZone.querySelector('input[name="image_path"]');
                if (hiddenInput) {
                    hiddenInput.value = '';
                }
            } else {
                this.showError(result.error || 'Erreur lors de la suppression');
            }
        } catch (error) {
            this.showError('Erreur de connexion');
            console.error('Delete error:', error);
        }
    }

    showLoading(dropZone, show) {
        const loading = dropZone.querySelector('.loading-spinner');
        if (loading) {
            loading.style.display = show ? 'block' : 'none';
        }
    }

    showSuccess(message) {
        this.showNotification(message, 'success');
    }

    showError(message) {
        this.showNotification(message, 'error');
    }

    showNotification(message, type) {
        // Create notification element
        const notification = document.createElement('div');
        notification.className = `fixed top-4 right-4 p-4 rounded-lg shadow-lg z-50 ${
            type === 'success' ? 'bg-green-500 text-white' : 'bg-red-500 text-white'
        }`;
        notification.textContent = message;

        // Add to page
        document.body.appendChild(notification);

        // Remove after 3 seconds
        setTimeout(() => {
            notification.remove();
        }, 3000);
    }

    formatFileSize(bytes) {
        if (bytes === 0) return '0 Bytes';
        const k = 1024;
        const sizes = ['Bytes', 'KB', 'MB', 'GB'];
        const i = Math.floor(Math.log(bytes) / Math.log(k));
        return parseFloat((bytes / Math.pow(k, i)).toFixed(2)) + ' ' + sizes[i];
    }
}

// Initialize image upload handlers
document.addEventListener('DOMContentLoaded', () => {
    // Initialize for cafe logo upload
    const cafeLogoZones = document.querySelectorAll('.cafe-logo-upload');
    cafeLogoZones.forEach(zone => {
        new ImageUploadHandler({
            uploadUrl: zone.dataset.uploadUrl,
            maxSize: 2 * 1024 * 1024 // 2MB for logos
        });
    });

    // Initialize for cafe cover upload
    const cafeCoverZones = document.querySelectorAll('.cafe-cover-upload');
    cafeCoverZones.forEach(zone => {
        new ImageUploadHandler({
            uploadUrl: zone.dataset.uploadUrl,
            maxSize: 5 * 1024 * 1024 // 5MB for covers
        });
    });

    // Initialize for menu item upload
    const menuItemZones = document.querySelectorAll('.menu-item-upload');
    menuItemZones.forEach(zone => {
        new ImageUploadHandler({
            uploadUrl: zone.dataset.uploadUrl,
            maxSize: 2 * 1024 * 1024 // 2MB for menu items
        });
    });

    // Initialize for gallery upload
    const galleryZones = document.querySelectorAll('.gallery-upload');
    galleryZones.forEach(zone => {
        new ImageUploadHandler({
            uploadUrl: zone.dataset.uploadUrl,
            maxSize: 5 * 1024 * 1024 // 5MB for gallery images
        });
    });
}); 
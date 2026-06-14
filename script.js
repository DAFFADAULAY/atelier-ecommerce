// Gallery Application - Main JavaScript
class GalleryApp {
    constructor() {
        this.currentPage = this.getCurrentPage();
        this.artworks = [
            {
                id: 1,
                title: "Winter Avenue",
                src: "https://picsum.photos/seed/artwork1/400/600.jpg",
                description: "A captivating studio portrait that captures the essence of artistic expression through subtle lighting and composition."
            },
            {
                id: 2,
                title: "Echoes of Steel",
                src: "https://picsum.photos/seed/artwork2/400/600.jpg",
                description: "Contemporary sculpture showcasing modern artistic vision with elegant forms and textures."
            },
            {
                id: 3,
                title: "Mountain Silence",
                src: "https://picsum.photos/seed/artwork3/400/600.jpg",
                description: "Architectural photography that explores the relationship between space, light, and structure."
            },
            {
                id: 4,
                title: "Soft Radiance",
                src: "https://picsum.photos/seed/artwork4/400/600.jpg",
                description: "An abstract painting detail revealing the intricate textures and color harmonies of contemporary art."
            },
            {
                id: 5,
                title: "Calm Tides",
                src: "https://picsum.photos/seed/artwork5/400/600.jpg",
                description: "Fine art still life composition demonstrating classical techniques with a modern sensibility."
            },
            {
                id: 6,
                title: "Elegy of a Cake",
                src: "https://picsum.photos/seed/artwork6/400/600.jpg",
                description: "Black and white artwork exploring contrast, form, and the power of monochromatic expression."
            },
            {
                id: 7,
                title: "Serenity Lake",
                src: "https://shanibacreative.com/wp-content/uploads/2023/10/jenis-foto-landscape.jpg",
                description: "Digital art piece exploring the boundaries between technology and traditional aesthetics."
            },
            {
                id: 8,
                title: "Skyframe",
                src: "https://picsum.photos/seed/artwork8/400/600.jpg",
                description: "Mixed media artwork combining various techniques to create a unique visual experience."
            },
            {
                id: 9,
                title: "Vertical Pulse",
                src: "https://picsum.photos/seed/artwork9/400/600.jpg",
                description: "Experimental photography pushing the limits of conventional image making."
            }
        ];

        // Load uploaded artworks from localStorage
        this.uploadedArtworks = this.loadUploadedArtworks();

        this.marqueeImages = [
            "https://picsum.photos/seed/marquee1/360/240.jpg",
            "https://picsum.photos/seed/marquee2/360/240.jpg",
            "https://picsum.photos/seed/marquee3/360/240.jpg",
            "https://picsum.photos/seed/marquee4/360/240.jpg",
            "https://picsum.photos/seed/marquee5/360/240.jpg",
            "https://picsum.photos/seed/marquee6/360/240.jpg",
            "https://picsum.photos/seed/marquee7/360/240.jpg",
            "https://picsum.photos/seed/marquee8/360/240.jpg",
            "https://picsum.photos/seed/marquee9/360/240.jpg",
            "https://picsum.photos/seed/marquee10/360/240.jpg"
        ];

        this.init();
    }

    getCurrentPage() {
        const path = window.location.pathname;
        const filename = path.split('/').pop();
        return filename.replace('.html', '') || 'index';
    }

    init() {
        this.initializeHeader();
        this.initializePageSpecific();
        this.initializeAnimations();
        this.initializeEventListeners();
    }

    initializeHeader() {
        // Set active navigation link
        const navLinks = document.querySelectorAll('.nav-link');
        navLinks.forEach(link => {
            const page = link.dataset.page;
            if (page === this.currentPage || 
                (this.currentPage === 'index' && page === 'home') ||
                (this.currentPage === 'artwork-detail' && page === 'home')) {
                link.classList.add('active');
            }
        });

        // Initialize booking dialog
        this.initializeBookingDialog();
    }

    initializeBookingDialog() {
        const bookingBtn = document.getElementById('bookingBtn');
        const bookingDialog = document.getElementById('bookingDialog');
        const cancelBooking = document.getElementById('cancelBooking');
        const confirmBooking = document.getElementById('confirmBooking');

        if (bookingBtn && bookingDialog) {
            bookingBtn.addEventListener('click', () => {
                bookingDialog.classList.add('open');
            });

            const closeDialog = () => {
                bookingDialog.classList.remove('open');
            };

            if (cancelBooking) {
                cancelBooking.addEventListener('click', closeDialog);
            }

            if (confirmBooking) {
                confirmBooking.addEventListener('click', async () => {
                    await this.handleBooking();
                    closeDialog();
                });
            }

            // Close on overlay click
            bookingDialog.addEventListener('click', (e) => {
                if (e.target === bookingDialog) {
                    closeDialog();
                }
            });
        }
    }

    async handleBooking() {
        try {
            // Simulate API call
            await this.simulateAPICall('/api/booking', {
                method: 'POST',
                body: JSON.stringify({
                    userId: 1,
                    item: 'Gallery Visit'
                })
            });

            // Redirect to home after successful booking
            window.location.href = 'index.html';
        } catch (error) {
            console.error('Booking failed:', error);
            alert('Booking failed: ' + error.message);
        }
    }

    initializePageSpecific() {
        switch (this.currentPage) {
            case 'index':
                this.initializeHomePage();
                break;
            case 'upload':
                this.initializeUploadPage();
                break;
            case 'login':
                this.initializeLoginPage();
                break;
            case 'artwork-detail':
                this.initializeArtworkDetailPage();
                break;
        }
    }


    initializeHomePage() {
        this.initializeMarquee();
        this.initializeGallery();
    }

    initializeMarquee() {
        const marquee = document.getElementById('marquee');
        if (!marquee) return;

        // Create marquee content (duplicate for seamless loop)
        const marqueeHTML = [...this.marqueeImages, ...this.marqueeImages]
            .map(src => `<img src="${src}" alt="Artwork preview" class="marquee-image">`)
            .join('');

        marquee.innerHTML = marqueeHTML;
    }

    initializeGallery() {
        const galleryGrid = document.getElementById('galleryGrid');
        if (!galleryGrid) return;

        // Combine default artworks with user uploaded artworks
        const allArtworks = [...this.artworks, ...this.uploadedArtworks];

        const galleryHTML = allArtworks.map((art, index) => `
            <div class="gallery-item" style="animation-delay: ${index * 0.05}s">
                <a href="artwork-detail.html?id=${art.id}" class="gallery-link" data-id="${art.id}">
                    <figure class="gallery-figure">
                        <div class="image-container">
                            <img src="${art.src}" alt="${art.title}" class="gallery-image" loading="lazy">
                            <div class="loading-overlay-item">
                                <div class="loading-spinner"></div>
                                <p>Loading...</p>
                            </div>
                        </div>
                        <figcaption class="gallery-caption">
                            <span class="artwork-title">${art.title}</span>
                            <span class="view-link">View →</span>
                        </figcaption>
                    </figure>
                </a>
            </div>
        `).join('');

        galleryGrid.innerHTML = galleryHTML;

        // Add click handlers
        this.addGalleryClickHandlers();

        // Note: Delete button handlers are now added dynamically in displayArtworkDetail for detail pages
    }

    deleteArtwork(artworkId) {
        if (confirm('Are you sure you want to delete this artwork?')) {
            // Remove from uploaded artworks array
            this.uploadedArtworks = this.uploadedArtworks.filter(artwork => artwork.id !== artworkId);

            // Update localStorage
            localStorage.setItem('uploadedArtworks', JSON.stringify(this.uploadedArtworks));

            // Redirect to home page and refresh the gallery
            window.location.href = 'index.html';
        }
    }

    addGalleryClickHandlers() {
        const galleryLinks = document.querySelectorAll('.gallery-link');
        
        galleryLinks.forEach(link => {
            link.addEventListener('click', (e) => {
                e.preventDefault();
                const id = link.dataset.id;
                this.handleGalleryClick(parseInt(id));
            });
        });
    }

    handleGalleryClick(id) {
        const item = document.querySelector(`.gallery-link[data-id="${id}"]`);
        const loadingOverlay = item.querySelector('.loading-overlay-item');
        
        if (loadingOverlay) {
            loadingOverlay.style.display = 'flex';
            
            // Navigate after delay
            setTimeout(() => {
                window.location.href = `artwork-detail.html?id=${id}`;
            }, 800);
        }
    }

    initializeUploadPage() {
        const uploadForm = document.getElementById('uploadForm');
        const fileInput = document.getElementById('images');
        const imagePreviews = document.getElementById('imagePreviews');

        if (fileInput && imagePreviews) {
            fileInput.addEventListener('change', (e) => {
                this.handleFileSelect(e.target.files, imagePreviews);
            });
        }

        if (uploadForm) {
            uploadForm.addEventListener('submit', (e) => {
                this.handleUploadSubmit(e);
            });
        }
    }

    handleFileSelect(files, previewContainer) {
        if (!files || files.length === 0) return;

        const previews = Array.from(files).map((file, index) => {
            const url = URL.createObjectURL(file);
            return `
                <div class="image-preview" style="animation-delay: ${index * 0.04}s">
                    <img src="${url}" alt="${file.name}">
                    <figcaption>${file.name}</figcaption>
                </div>
            `;
        }).join('');

        previewContainer.innerHTML = previews;
    }

    async handleUploadSubmit(e) {
        e.preventDefault();

        const form = e.target;
        const submitBtn = document.getElementById('uploadBtn');
        const statusDiv = document.getElementById('uploadStatus');
        const fileInput = document.getElementById('images');
        const titleInput = document.getElementById('title');
        const descriptionInput = document.getElementById('description');

        // Check if running on localhost
        if (window.location.hostname !== 'localhost' && window.location.hostname !== '127.0.0.1') {
            if (statusDiv) {
                statusDiv.textContent = 'Picture upload only available on localhost for security reasons.';
                statusDiv.className = 'upload-status error';
            }
            return;
        }

        // Validate file input
        if (!fileInput.files || fileInput.files.length === 0) {
            if (statusDiv) {
                statusDiv.textContent = 'Please select at least one image to upload.';
                statusDiv.className = 'upload-status error';
            }
            return;
        }

        // Show loading state
        if (submitBtn) {
            submitBtn.disabled = true;
            submitBtn.querySelector('.btn-text').textContent = 'Uploading…';
            submitBtn.querySelector('.btn-spinner').style.display = 'block';
        }

        if (statusDiv) {
            statusDiv.textContent = `Processing ${fileInput.files.length} image(s)…`;
            statusDiv.className = 'upload-status';
        }

        try {
            const uploadedFiles = [];
            const totalFiles = fileInput.files.length;

            // Process each file
            for (let i = 0; i < totalFiles; i++) {
                const file = fileInput.files[i];
                const title = titleInput.value.trim() || file.name;
                const description = descriptionInput.value.trim() || "User uploaded artwork";

                try {
                    // Convert file to base64
                    const base64String = await this.fileToBase64(file);

                    // Create artwork object with unique ID
                    const artworkId = Date.now() + i; // Simple unique ID
                    const artwork = {
                        id: artworkId,
                        title: title,
                        src: base64String,
                        description: description,
                        filename: file.name,
                        uploadDate: new Date().toISOString()
                    };

                    // Save artwork
                    this.saveUploadedArtwork(artwork);
                    uploadedFiles.push(artwork);

                    // Update status
                    if (statusDiv) {
                        statusDiv.textContent = `Processed ${i + 1}/${totalFiles} images…`;
                    }

                } catch (fileError) {
                    console.error('Error processing file:', file.name, fileError);
                    if (statusDiv) {
                        statusDiv.textContent = `Failed to process ${file.name}`;
                        statusDiv.className = 'upload-status';
                    }
                    return;
                }
            }

            if (statusDiv) {
                statusDiv.textContent = `Successfully uploaded ${uploadedFiles.length} image(s)!`;
                statusDiv.className = 'upload-status success';
            }

            // Reset form after delay and reinitialize gallery
            setTimeout(() => {
                form.reset();
                document.getElementById('imagePreviews').innerHTML = '';

                // Reinitialize gallery with new uploads
                if (this.currentPage === 'index') {
                    this.initializeGallery();
                }

                if (statusDiv) {
                    statusDiv.textContent = '';
                }
            }, 2000);

        } catch (error) {
            if (statusDiv) {
                statusDiv.textContent = 'Upload failed: ' + error.message;
                statusDiv.className = 'upload-status';
            }
        } finally {
            // Reset button state
            if (submitBtn) {
                submitBtn.disabled = false;
                submitBtn.querySelector('.btn-text').textContent = 'Upload';
                submitBtn.querySelector('.btn-spinner').style.display = 'none';
            }
        }
    }

    fileToBase64(file) {
        return new Promise((resolve, reject) => {
            const reader = new FileReader();
            reader.onload = () => resolve(reader.result);
            reader.onerror = reject;
            reader.readAsDataURL(file);
        });
    }

    initializeLoginPage() {
        const loginForm = document.getElementById('loginForm');
        
        if (loginForm) {
            loginForm.addEventListener('submit', (e) => {
                this.handleLoginSubmit(e);
            });
        }
    }

    async handleLoginSubmit(e) {
        e.preventDefault();
        
        const form = e.target;
        const submitBtn = document.getElementById('loginBtn');
        const statusDiv = document.getElementById('loginStatus');
        const formData = new FormData(form);

        // Show loading state
        if (submitBtn) {
            submitBtn.disabled = true;
            submitBtn.querySelector('.btn-text').textContent = 'Signing in…';
            submitBtn.querySelector('.btn-spinner').style.display = 'block';
        }

        if (statusDiv) {
            statusDiv.textContent = '';
            statusDiv.className = 'login-status';
        }

        try {
            // Simulate authentication
            await this.simulateAPICall('/api/auth/login', {
                method: 'POST',
                body: JSON.stringify({
                    email: formData.get('email'),
                    password: formData.get('password')
                })
            });

            if (statusDiv) {
                statusDiv.textContent = 'Signed in (demo). No backend yet.';
                statusDiv.className = 'login-status success';
            }

            // Redirect after delay
            setTimeout(() => {
                window.location.href = 'index.html';
            }, 1500);

        } catch (error) {
            if (statusDiv) {
                statusDiv.textContent = 'Sign in failed: ' + error.message;
                statusDiv.className = 'login-status';
            }
        } finally {
            // Reset button state
            if (submitBtn) {
                submitBtn.disabled = false;
                submitBtn.querySelector('.btn-text').textContent = 'Sign in';
                submitBtn.querySelector('.btn-spinner').style.display = 'none';
            }
        }
    }

    initializeArtworkDetailPage() {
        const urlParams = new URLSearchParams(window.location.search);
        const artworkId = parseInt(urlParams.get('id'));

        if (!artworkId) {
            this.showNotFound();
            return;
        }

        // Search in both default artworks and uploaded artworks
        const artwork = [this.artworks, this.uploadedArtworks].flat().find(a => a.id === artworkId);

        if (!artwork) {
            this.showNotFound();
            return;
        }

        this.displayArtworkDetail(artwork);
    }

    showNotFound() {
        const notFound = document.getElementById('notFound');
        const mainContent = document.querySelector('.artwork-detail-section');
        
        if (notFound && mainContent) {
            mainContent.style.display = 'none';
            notFound.style.display = 'flex';
        }
    }

    displayArtworkDetail(artwork) {
        // Update artwork details
        const image = document.getElementById('artworkImage');
        const title = document.getElementById('artworkTitle');
        const id = document.getElementById('artworkId');
        const description = document.getElementById('artworkDescription');

        if (image) {
            image.src = artwork.src;
            image.alt = artwork.title;
        }

        if (title) title.textContent = artwork.title;
        if (id) id.textContent = `Artwork #${artwork.id}`;
        if (description) description.textContent = artwork.description;

        // Initialize back button
        const backButton = document.getElementById('backButton');
        if (backButton) {
            backButton.addEventListener('click', (e) => {
                e.preventDefault();
                window.history.back();
            });
        }

        // Add delete button for uploaded artworks
        const actionsContainer = document.querySelector('.artwork-actions');
        if (actionsContainer) {
            // Check if this is an uploaded artwork
            const isUploaded = this.uploadedArtworks.some(uploaded => uploaded.id === artwork.id);

            if (isUploaded) {
                // Remove existing delete button if it exists
                const existingDeleteBtn = actionsContainer.querySelector('.delete-artwork-btn');
                if (existingDeleteBtn) {
                    existingDeleteBtn.remove();
                }

                // Add delete button
                const deleteBtn = document.createElement('button');
                deleteBtn.className = 'btn btn-secondary btn-large delete-artwork-btn';
                deleteBtn.textContent = 'Delete Artwork';
                deleteBtn.addEventListener('click', () => {
                    this.deleteArtwork(artwork.id);
                });
                actionsContainer.appendChild(deleteBtn);
            } else {
                // Remove delete button if it exists (in case we're viewing a default artwork)
                const existingDeleteBtn = actionsContainer.querySelector('.delete-artwork-btn');
                if (existingDeleteBtn) {
                    existingDeleteBtn.remove();
                }
            }
        }

        // Add animation classes
        setTimeout(() => {
            document.querySelector('.artwork-image-container')?.classList.add('animate-in');
            document.querySelector('.artwork-details')?.classList.add('animate-in');
        }, 100);
    }

    initializeAnimations() {
        // Intersection Observer for fade-in animations
        const observerOptions = {
            threshold: 0.2,
            rootMargin: '0px'
        };

        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('animate-in');
                }
            });
        }, observerOptions);

        // Observe gallery items
        document.querySelectorAll('.gallery-item').forEach(item => {
            observer.observe(item);
        });

        // Observe form cards
        document.querySelectorAll('.form-card').forEach(card => {
            observer.observe(card);
        });
    }

    initializeEventListeners() {
        // Header scroll effect
        this.initializeHeaderScroll();
        
        // Smooth scrolling for anchor links
        this.initializeSmoothScroll();
        
        // Window resize handling
        this.initializeResizeHandling();
    }

    initializeHeaderScroll() {
        let lastScroll = 0;
        const header = document.querySelector('.site-header');
        
        if (!header) return;

        const handleScroll = () => {
            const currentScroll = window.pageYOffset;
            
            if (currentScroll <= 0) {
                header.classList.remove('scroll-up');
                header.classList.add('scroll-down');
                return;
            }
            
            if (currentScroll > lastScroll && !header.classList.contains('scroll-down')) {
                header.classList.remove('scroll-up');
                header.classList.add('scroll-down');
            } else if (currentScroll < lastScroll && header.classList.contains('scroll-down')) {
                header.classList.remove('scroll-down');
                header.classList.add('scroll-up');
            }
            
            lastScroll = currentScroll;
        };

        window.addEventListener('scroll', this.debounce(handleScroll, 10));
    }

    initializeSmoothScroll() {
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', (e) => {
                e.preventDefault();
                const target = document.querySelector(anchor.getAttribute('href'));
                if (target) {
                    target.scrollIntoView({
                        behavior: 'smooth',
                        block: 'start'
                    });
                }
            });
        });
    }

    initializeResizeHandling() {
        window.addEventListener('resize', this.debounce(() => {
            // Handle responsive adjustments if needed
            this.handleResize();
        }, 250));
    }

    handleResize() {
        // Add any resize-specific logic here
        // For example, reinitialize marquee or adjust layouts
    }

    // Utility methods
    debounce(func, wait) {
        let timeout;
        return function executedFunction(...args) {
            const later = () => {
                clearTimeout(timeout);
                func(...args);
            };
            clearTimeout(timeout);
            timeout = setTimeout(later, wait);
        };
    }

    async simulateAPICall(url, options = {}) {
        // Simulate network delay
        await new Promise(resolve => setTimeout(resolve, 800 + Math.random() * 400));
        
        // Simulate random failure (10% chance)
        if (Math.random() < 0.1) {
            throw new Error('Network error occurred');
        }
        
        // Return mock success response
        return {
            ok: true,
            data: { success: true }
        };
    }

    loadUploadedArtworks() {
        try {
            const stored = localStorage.getItem('uploadedArtworks');
            return stored ? JSON.parse(stored) : [];
        } catch (error) {
            console.error('Failed to load uploaded artworks:', error);
            return [];
        }
    }

    saveUploadedArtwork(artwork) {
        try {
            this.uploadedArtworks.push(artwork);
            localStorage.setItem('uploadedArtworks', JSON.stringify(this.uploadedArtworks));
        } catch (error) {
            console.error('Failed to save uploaded artwork:', error);
        }
    }

    // Loading overlay management
    showLoading(message = 'Loading...') {
        const overlay = document.getElementById('loadingOverlay');
        if (overlay) {
            overlay.querySelector('p').textContent = message;
            overlay.classList.add('show');
        }
    }

    hideLoading() {
        const overlay = document.getElementById('loadingOverlay');
        if (overlay) {
            overlay.classList.remove('show');
        }
    }
}

// Initialize the application when DOM is ready
document.addEventListener('DOMContentLoaded', () => {
    new GalleryApp();
});

// Export for potential module usage
if (typeof module !== 'undefined' && module.exports) {
    module.exports = GalleryApp;
}

const themeToggle = document.getElementById("themeToggle");
const body = document.body;

// load theme dari localStorage
let savedTheme = localStorage.getItem("theme") || "light";
applyTheme(savedTheme);

// klik untuk toggle
themeToggle?.addEventListener("click", () => {
    savedTheme = savedTheme === "dark" ? "light" : "dark";
    applyTheme(savedTheme);
    localStorage.setItem("theme", savedTheme);
});

// fungsi apply
function applyTheme(theme) {
    if (theme === "dark") {
        body.classList.add("dark-mode");
    } else {
        body.classList.remove("dark-mode");
    }
    updateToggleIcon(theme);
}

// update icon
function updateToggleIcon(theme) {
    if (!themeToggle) return;

    if (theme === "dark") {
        themeToggle.textContent = "☀️";
        themeToggle.style.color = "#f4d35e"; // kuning biar keliatan
    } else {
        themeToggle.textContent = "🌙";
        themeToggle.style.color = "#111";
    }
}


// =============================================
// Hamburger Menu - Mobile Navigation
// =============================================
(function() {
    const hamburger = document.getElementById('hamburgerBtn');
    const navMenu   = document.querySelector('.nav-menu');

    if (!hamburger || !navMenu) return;

    hamburger.addEventListener('click', () => {
        const isOpen = navMenu.classList.toggle('open');
        hamburger.classList.toggle('open', isOpen);
        hamburger.setAttribute('aria-expanded', isOpen);
    });

    // Tutup menu saat klik link di dalamnya
    navMenu.querySelectorAll('a, button').forEach(el => {
        el.addEventListener('click', () => {
            navMenu.classList.remove('open');
            hamburger.classList.remove('open');
        });
    });

    // Tutup menu saat klik di luar
    document.addEventListener('click', (e) => {
        if (!hamburger.contains(e.target) && !navMenu.contains(e.target)) {
            navMenu.classList.remove('open');
            hamburger.classList.remove('open');
        }
    });
})();

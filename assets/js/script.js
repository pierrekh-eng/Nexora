// Toggle Background Mode Function - Global (defined immediately)
window.toggleBackgroundMode = function() {
    console.log('Change Mode button clicked');
    
    const currentTheme = document.documentElement.getAttribute('data-theme');
    console.log('Current theme before toggle:', currentTheme);
    
    // Force immediate change with direct CSS manipulation
    if (currentTheme === 'dark') {
        // Switch to light mode
        document.documentElement.removeAttribute('data-theme');
        localStorage.setItem('theme', 'light');
        console.log('✅ Switched to LIGHT mode');
        
        // Force CSS variable update
        document.documentElement.style.setProperty('--bg-primary', '#FFFFFF');
        document.documentElement.style.setProperty('--bg-secondary', '#F8F9FA');
        document.documentElement.style.setProperty('--text-primary', '#2E2E2E');
        document.documentElement.style.setProperty('--text-secondary', '#6C757D');
        
        // Direct body manipulation
        document.body.style.backgroundColor = '#FFFFFF';
        document.body.style.color = '#2E2E2E';
        
        // Update all sections
        const sections = document.querySelectorAll('section');
        sections.forEach(section => {
            section.style.backgroundColor = '#FFFFFF';
            section.style.color = '#2E2E2E';
        });
        
    } else {
        // Switch to dark mode
        document.documentElement.setAttribute('data-theme', 'dark');
        localStorage.setItem('theme', 'dark');
        console.log('✅ Switched to DARK mode');
        
        // Force CSS variable update
        document.documentElement.style.setProperty('--bg-primary', '#1A1A1A');
        document.documentElement.style.setProperty('--bg-secondary', '#2D2D2D');
        document.documentElement.style.setProperty('--text-primary', '#FFFFFF');
        document.documentElement.style.setProperty('--text-secondary', '#B0B0B0');
        
        // Direct body manipulation
        document.body.style.backgroundColor = '#1A1A1A';
        document.body.style.color = '#FFFFFF';
        
        // Update all sections
        const sections = document.querySelectorAll('section');
        sections.forEach(section => {
            section.style.backgroundColor = '#1A1A1A';
            section.style.color = '#FFFFFF';
        });
    }
    
    console.log('Theme after toggle:', document.documentElement.getAttribute('data-theme'));
    console.log('Body background:', document.body.style.backgroundColor);
};

console.log('toggleBackgroundMode function defined:', typeof window.toggleBackgroundMode);

// Global variables for properties
let properties = [];
let currentProperty = null;

// API Base URL
const API_BASE_URL = "api";

// Initialize the page
document.addEventListener("DOMContentLoaded", function () {
  // Initialize AOS
  AOS.init({
    duration: 1000,
    once: true,
    offset: 100,
  });

  loadProperties();
  initializeScrollAnimations();
  initializeCarousel();
  addServiceCardInteractions();
  addParallaxEffects();
});

// Load properties dynamically from backend API
async function loadProperties() {
  try {
    // Show loading state
    showLoadingState();

    // Fetch properties from API
    const response = await fetch(`${API_BASE_URL}/get_properties.php`);

    if (!response.ok) {
      throw new Error(`HTTP error! status: ${response.status}`);
    }

    const data = await response.json();

    if (!data.success) {
      throw new Error(data.error || "Failed to load properties");
    }

    properties = data.properties;

    // Hide loading state
    hideLoadingState();

    // Load properties into sections
    loadPropertiesIntoSections();
  } catch (error) {
    console.error("Error loading properties:", error);
    hideLoadingState();
    showErrorMessage("Failed to load properties. Please try again later.");

    // Fallback to empty state
    loadEmptyState();
  }
}

// Load properties into their respective sections
function loadPropertiesIntoSections() {
  const saleGrid = document.getElementById("saleGrid");
  const rentGrid = document.getElementById("rentGrid");
  const decorationGrid = document.getElementById("decorationGrid");

  if (!saleGrid || !rentGrid || !decorationGrid) {
    console.error("Property grid containers not found");
    return;
  }

  // Clear existing content
  saleGrid.innerHTML = "";
  rentGrid.innerHTML = "";
  decorationGrid.innerHTML = "";

  // Filter properties by type
  const saleProperties = properties.filter((p) => p.type === "sale");
  const rentProperties = properties.filter((p) => p.type === "rent");
  const decorationProperties = properties.filter(
    (p) => p.type === "decoration",
  );

  // Load sale properties
  saleProperties.forEach((property, index) => {
    const propertyCard = createPropertyCard(property, index);
    propertyCard.setAttribute("data-aos", "fade-up");
    propertyCard.setAttribute("data-aos-delay", `${index * 100}`);
    saleGrid.appendChild(propertyCard);
  });

  // Load rent properties
  rentProperties.forEach((property, index) => {
    const propertyCard = createPropertyCard(property, index);
    propertyCard.setAttribute("data-aos", "fade-up");
    propertyCard.setAttribute("data-aos-delay", `${index * 100}`);
    rentGrid.appendChild(propertyCard);
  });

  // Load decoration properties
  decorationProperties.forEach((property, index) => {
    const propertyCard = createPropertyCard(property, index);
    propertyCard.setAttribute("data-aos", "fade-up");
    propertyCard.setAttribute("data-aos-delay", `${index * 100}`);
    decorationGrid.appendChild(propertyCard);
  });

  // Reinitialize AOS for new elements
  if (typeof AOS !== "undefined") {
    AOS.refresh();
  }
}

// Show loading state
function showLoadingState() {
  const grids = ["saleGrid", "rentGrid", "decorationGrid"];
  grids.forEach((gridId) => {
    const grid = document.getElementById(gridId);
    if (grid) {
      grid.innerHTML = `
                <div class="col-12 text-center py-5">
                    <div class="spinner-border text-primary" role="status">
                        <span class="visually-hidden">Loading...</span>
                    </div>
                    <p class="mt-3">Loading properties...</p>
                </div>
            `;
    }
  });
}

// Hide loading state
function hideLoadingState() {
  // Loading state is hidden when content is loaded
}

// Show error message
function showErrorMessage(message) {
  const grids = ["saleGrid", "rentGrid", "decorationGrid"];
  grids.forEach((gridId) => {
    const grid = document.getElementById(gridId);
    if (grid) {
      grid.innerHTML = `
                <div class="col-12 text-center py-5">
                    <i class="fas fa-exclamation-triangle fa-3x text-warning mb-3"></i>
                    <h5>Unable to Load Properties</h5>
                    <p class="text-muted">${message}</p>
                    <button class="btn btn-primary" onclick="loadProperties()">
                        <i class="fas fa-sync-alt me-2"></i>Try Again
                    </button>
                </div>
            `;
    }
  });
}

// Load empty state
function loadEmptyState() {
  const grids = ["saleGrid", "rentGrid", "decorationGrid"];
  const gridNames = {
    saleGrid: "Sale",
    rentGrid: "Rent",
    decorationGrid: "Decoration",
  };

  grids.forEach((gridId) => {
    const grid = document.getElementById(gridId);
    if (grid) {
      grid.innerHTML = `
                <div class="col-12 text-center py-5">
                    <i class="fas fa-home fa-3x text-muted mb-3"></i>
                    <h5>No ${gridNames[gridId]} Properties Available</h5>
                    <p class="text-muted">Check back later for new properties.</p>
                </div>
            `;
    }
  });
}

// Create property card element
function createPropertyCard(property, index) {
  const col = document.createElement("div");
  col.className = "col-lg-4 col-md-6";

  const card = document.createElement("div");
  card.className = "property-card";
  card.onclick = () => showPropertyModal(property.id);

  // Add different badge colors based on type
  let badgeClass = "property-badge";
  if (property.type === "sale") {
    badgeClass += " badge-sale";
  } else if (property.type === "rent") {
    badgeClass += " badge-rent";
  } else if (property.type === "decoration") {
    badgeClass += " badge-decoration";
  }

  // Get first image or use placeholder
  const firstImage =
    property.image_paths && property.image_paths.length > 0
      ? property.image_paths[0]
      : "https://via.placeholder.com/400x300/cccccc/666666?text=No+Image";

  // Truncate description
  const shortDescription = property.description
    ? property.description.substring(0, 100) + "..."
    : "No description available";

  card.innerHTML = `
        <div class="property-image">
            <img src="${firstImage}" alt="${property.title}" onerror="this.src='https://via.placeholder.com/400x300/cccccc/666666?text=Image+Not+Found'">
            <span class="${badgeClass}">${property.type.charAt(0).toUpperCase() + property.type.slice(1)}</span>
        </div>
        <div class="property-content">
            <h3 class="property-title">${property.title}</h3>
            <div class="property-price">${property.price}</div>
            <p class="property-description">${shortDescription}</p>
        </div>
    `;

  col.appendChild(card);
  return col;
}

// Show property modal with dynamic content
async function showPropertyModal(propertyId) {
  try {
    // Show loading state
    const modal = new bootstrap.Modal(document.getElementById("propertyModal"));
    const modalTitle = document.getElementById("modalTitle");
    const modalCarousel = document.getElementById("modalCarousel");
    const modalDescription = document.getElementById("modalDescription");
    const modalPrice = document.getElementById("modalPrice");

    // Set loading state
    modalTitle.textContent = "Loading...";
    modalDescription.innerHTML =
      '<div class="text-center py-4"><div class="spinner-border" role="status"></div></div>';
    modalPrice.textContent = "";
    modalCarousel.innerHTML = "";

    modal.show();

    // Fetch property details
    const response = await fetch(
      `${API_BASE_URL}/get_properties.php?id=${propertyId}`,
    );

    if (!response.ok) {
      throw new Error(`HTTP error! status: ${response.status}`);
    }

    const data = await response.json();

    if (!data.success) {
      throw new Error(data.error || "Failed to load property details");
    }

    const property = data.property;
    currentProperty = property;

    // Update modal content
    modalTitle.textContent = property.title;
    modalPrice.textContent = property.price;

    // Build description with badges
    modalDescription.innerHTML = `
            <h4>Description</h4>
            <p>${property.description || "No description available"}</p>
            <div class="mt-3">
                <span class="badge bg-danger me-2">${property.type.charAt(0).toUpperCase() + property.type.slice(1)}</span>
                <span class="badge bg-primary">Premium Property</span>
                ${property.image_paths && property.image_paths.length > 1 ? `<span class="badge bg-info">${property.image_paths.length} Images</span>` : ""}
                ${property.video_paths && property.video_paths.length > 0 ? `<span class="badge bg-success">${property.video_paths.length} Videos</span>` : ""}
            </div>
        `;

    // Build carousel with images and videos
    modalCarousel.innerHTML = "";

    // Add images to carousel
    if (property.image_paths && property.image_paths.length > 0) {
      property.image_paths.forEach((image, index) => {
        const carouselItem = createCarouselItem(
          image,
          property.title,
          "image",
          index === 0,
        );
        modalCarousel.appendChild(carouselItem);
      });
    }

    // Add videos to carousel
    if (property.video_paths && property.video_paths.length > 0) {
      property.video_paths.forEach((video, index) => {
        const carouselItem = createCarouselItem(
          video,
          property.title,
          "video",
          false,
        );
        modalCarousel.appendChild(carouselItem);
      });
    }

    // If no media, show placeholder
    if (
      (!property.image_paths || property.image_paths.length === 0) &&
      (!property.video_paths || property.video_paths.length === 0)
    ) {
      modalCarousel.innerHTML = `
                <div class="carousel-item active">
                    <div class="d-flex align-items-center justify-content-center" style="height: 400px; background: #f8f9fa;">
                        <div class="text-center">
                            <i class="fas fa-image fa-3x text-muted mb-3"></i>
                            <p class="text-muted">No images or videos available</p>
                        </div>
                    </div>
                </div>
            `;
    }

    // Update contact form with property ID
    const propertyIdField = document.getElementById("contactPropertyId");
    if (propertyIdField) {
      propertyIdField.value = property.id;
    }
  } catch (error) {
    console.error("Error loading property details:", error);

    // Show error in modal
    const modalDescription = document.getElementById("modalDescription");
    if (modalDescription) {
      modalDescription.innerHTML = `
                <div class="alert alert-danger">
                    <i class="fas fa-exclamation-triangle me-2"></i>
                    Failed to load property details. Please try again.
                </div>
                <button class="btn btn-primary" onclick="bootstrap.Modal.getInstance(document.getElementById('propertyModal')).hide()">Close</button>
            `;
    }
  }
}

// Create carousel item for image or video
function createCarouselItem(src, title, type, isActive = false) {
  const carouselItem = document.createElement("div");
  carouselItem.className = `carousel-item ${isActive ? "active" : ""}`;

  if (type === "image") {
    carouselItem.innerHTML = `
            <img src="${src}" class="d-block w-100" alt="${title}" 
                 onerror="this.src='https://via.placeholder.com/800x600/cccccc/666666?text=Image+Not+Found'">
        `;
  } else if (type === "video") {
    carouselItem.innerHTML = `
            <div class="d-flex align-items-center justify-content-center" style="height: 400px; background: #000;">
                <video controls class="w-100 h-100" style="max-height: 400px;">
                    <source src="${src}" type="video/mp4">
                    Your browser does not support the video tag.
                </video>
            </div>
        `;
  }

  return carouselItem;
}

// Show contact form
function showContactForm() {
  const propertyModal = bootstrap.Modal.getInstance(
    document.getElementById("propertyModal"),
  );
  propertyModal.hide();

  setTimeout(() => {
    const contactModal = new bootstrap.Modal(
      document.getElementById("contactModal"),
    );
    contactModal.show();
  }, 500);
}

// Submit contact form to backend API
async function submitContactForm() {
  const form = document.getElementById("contactForm");
  const name = document.getElementById("contactName").value.trim();
  const email = document.getElementById("contactEmail").value.trim();
  const phone = document.getElementById("contactPhone").value.trim();
  const message = document.getElementById("contactMessage").value.trim();
  const propertyId = document.getElementById("contactPropertyId").value;

  // Validation
  if (!name || !email || !phone) {
    showNotification("Please fill in all required fields", "error");
    return;
  }

  if (!validateEmail(email)) {
    showNotification("Please enter a valid email address", "error");
    return;
  }

  if (!validatePhone(phone)) {
    showNotification("Please enter a valid phone number", "error");
    return;
  }

  try {
    const response = await fetch(`${API_BASE_URL}/register.php`, {
      method: "POST",
      headers: {
        "Content-Type": "application/json",
      },
      body: JSON.stringify({
        type: "visitor",
        fullname: name,
        email: email,
        phone: phone,
        property_id: propertyId || "",
        message: message,
      }),
    });

    if (!response.ok) {
      throw new Error(`HTTP error! status: ${response.status}`);
    }

    const data = await response.json();

    if (data.success) {
      // Show success message
      showNotification(
        "Message sent successfully! We will contact you soon.",
        "success",
      );

      // Reset form
      form.reset();

      // Close modal
      const contactModal = bootstrap.Modal.getInstance(
        document.getElementById("contactModal"),
      );
      if (contactModal) {
        contactModal.hide();
      }

      // Refresh page after delay (longer to show message)
      setTimeout(() => {
        window.location.reload();
      }, 3000);
    } else {
      showNotification(
        data.error || "Failed to send message. Please try again.",
        "error",
      );
    }
  } catch (error) {
    console.error("Error submitting contact form:", error);
    showNotification(
      "Failed to send message. Please check your connection and try again.",
      "error",
    );
  }
}

// Email validation
function validateEmail(email) {
  const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
  return emailRegex.test(email);
}

// Phone validation
function validatePhone(phone) {
  const phoneRegex = /^[\d\s\-\+\(\)]+$/;
  return phoneRegex.test(phone) && phone.replace(/\D/g, "").length >= 10;
}

// Show notification
function showNotification(message, type) {
  const notification = document.createElement("div");
  notification.className = `notification ${type}`;
  notification.innerHTML = `
        <div class="notification-content">
            <i class="fas ${type === "success" ? "fa-check-circle" : "fa-exclamation-circle"}"></i>
            <span>${message}</span>
        </div>
    `;

  document.body.appendChild(notification);

  setTimeout(() => {
    notification.classList.add("show");
  }, 100);

  setTimeout(() => {
    notification.classList.remove("show");
    setTimeout(() => {
      document.body.removeChild(notification);
    }, 300);
  }, 3000);
}

// Scroll to section
function scrollToSection(sectionId) {
  const section = document.getElementById(sectionId);
  if (section) {
    section.scrollIntoView({ behavior: "smooth" });
  }
}

// Initialize scroll animations
function initializeScrollAnimations() {
  const observerOptions = {
    threshold: 0.1,
    rootMargin: "0px 0px -50px 0px",
  };

  const observer = new IntersectionObserver((entries) => {
    entries.forEach((entry) => {
      if (entry.isIntersecting) {
        entry.target.classList.add("active");
      }
    });
  }, observerOptions);

  document.querySelectorAll(".scroll-animate").forEach((el) => {
    observer.observe(el);
  });
}

// Initialize carousel
function initializeCarousel() {
  const heroCarousel = document.getElementById("heroCarousel");
  if (heroCarousel) {
    const carousel = new bootstrap.Carousel(heroCarousel, {
      interval: 5000,
      ride: "carousel",
      pause: "hover",
    });
  }
}

// Add smooth parallax effect to hero section
window.addEventListener("scroll", () => {
  const scrolled = window.pageYOffset;
  const heroSection = document.querySelector(".hero-section");
  if (heroSection) {
    heroSection.style.transform = `translateY(${scrolled * 0.5}px)`;
  }
});

// Add service card interactions
function addServiceCardInteractions() {
  const serviceCards = document.querySelectorAll(".service-card");

  serviceCards.forEach((card, index) => {
    card.setAttribute("data-aos", "zoom-in");
    card.setAttribute("data-aos-delay", `${index * 150}`);

    card.addEventListener("mouseenter", function () {
      this.style.transform = "translateY(-15px) scale(1.05) rotate(1deg)";
      const icon = this.querySelector(".service-icon");
      if (icon) {
        icon.style.transform = "scale(1.2) rotate(360deg)";
      }
    });

    card.addEventListener("mouseleave", function () {
      this.style.transform = "translateY(0) scale(1) rotate(0deg)";
      const icon = this.querySelector(".service-icon");
      if (icon) {
        icon.style.transform = "scale(1) rotate(0deg)";
      }
    });

    // Add click interaction
    card.addEventListener("click", function () {
      const serviceTitle = this.querySelector("h3").textContent.toLowerCase();
      scrollToSection(
        serviceTitle === "sale"
          ? "sale"
          : serviceTitle === "rent"
            ? "rent"
            : "decoration",
      );
    });
  });
}

// Add parallax effects
function addParallaxEffects() {
  window.addEventListener("scroll", () => {
    const scrolled = window.pageYOffset;
    const heroSection = document.querySelector(".hero-section");
    const aboutSection = document.querySelector(".about-section");

    if (heroSection) {
      heroSection.style.transform = `translateY(${scrolled * 0.5}px)`;
    }

    if (aboutSection && scrolled > 100) {
      const aboutContent = aboutSection.querySelector(".about-content");
      const aboutImage = aboutSection.querySelector(".about-image");

      if (aboutContent) {
        aboutContent.style.transform = `translateX(${Math.min(scrolled * 0.1, 50)}px)`;
      }
      if (aboutImage) {
        aboutImage.style.transform = `translateX(${Math.min(-scrolled * 0.1, -50)}px)`;
      }
    }
  });
}

// Toggle Background Mode Function - Global
window.toggleBackgroundMode = function() {
    console.log('Change Mode button clicked');
    
    const currentTheme = document.documentElement.getAttribute('data-theme');
    console.log('Current theme before toggle:', currentTheme);
    
    // Force immediate change with direct CSS manipulation
    if (currentTheme === 'dark') {
        // Switch to light mode
        document.documentElement.removeAttribute('data-theme');
        localStorage.setItem('theme', 'light');
        console.log('✅ Switched to LIGHT mode');
        
        // Force CSS variable update
        document.documentElement.style.setProperty('--bg-primary', '#FFFFFF');
        document.documentElement.style.setProperty('--bg-secondary', '#F8F9FA');
        document.documentElement.style.setProperty('--text-primary', '#2E2E2E');
        document.documentElement.style.setProperty('--text-secondary', '#6C757D');
        
        // Direct body manipulation
        document.body.style.backgroundColor = '#FFFFFF';
        document.body.style.color = '#2E2E2E';
        
        // Update all sections
        const sections = document.querySelectorAll('section');
        sections.forEach(section => {
            section.style.backgroundColor = '#FFFFFF';
            section.style.color = '#2E2E2E';
        });
        
    } else {
        // Switch to dark mode
        document.documentElement.setAttribute('data-theme', 'dark');
        localStorage.setItem('theme', 'dark');
        console.log('✅ Switched to DARK mode');
        
        // Force CSS variable update
        document.documentElement.style.setProperty('--bg-primary', '#1A1A1A');
        document.documentElement.style.setProperty('--bg-secondary', '#2D2D2D');
        document.documentElement.style.setProperty('--text-primary', '#FFFFFF');
        document.documentElement.style.setProperty('--text-secondary', '#B0B0B0');
        
        // Direct body manipulation
        document.body.style.backgroundColor = '#1A1A1A';
        document.body.style.color = '#FFFFFF';
        
        // Update all sections
        const sections = document.querySelectorAll('section');
        sections.forEach(section => {
            section.style.backgroundColor = '#1A1A1A';
            section.style.color = '#FFFFFF';
        });
    }
    
    console.log('Theme after toggle:', document.documentElement.getAttribute('data-theme'));
    console.log('Body background:', document.body.style.backgroundColor);
};

// Dark Mode Functionality
function initDarkMode() {
    console.log('Initializing dark mode...');
    
    const darkModeToggle = document.getElementById('darkModeToggle');
    console.log('Dark mode toggle found:', darkModeToggle);
    
    if (darkModeToggle) {
        const currentTheme = document.documentElement.getAttribute('data-theme');
        console.log('Current theme:', currentTheme);
        
        // Apply saved theme
        if (currentTheme === 'dark') {
            document.documentElement.setAttribute('data-theme', 'dark');
            darkModeToggle.checked = true;
            console.log('Applied dark theme on load');
        } else {
            document.documentElement.removeAttribute('data-theme');
            darkModeToggle.checked = false;
            console.log('Applied light theme on load');
        }
        
        // Toggle dark mode
        darkModeToggle.addEventListener('change', () => {
            console.log('Toggle changed, checked:', darkModeToggle.checked);
            
            if (darkModeToggle.checked) {
                document.documentElement.setAttribute('data-theme', 'dark');
                localStorage.setItem('theme', 'dark');
                console.log('✅ Switched to DARK mode');
            } else {
                document.documentElement.removeAttribute('data-theme');
                localStorage.setItem('theme', 'light');
                console.log('✅ Switched to LIGHT mode');
            }
        });
    } else {
        console.log('Dark mode toggle not found - using Change Mode button only');
    }
}

// Navigation Scroll Effect
function initNavigation() {
    const navbar = document.getElementById('mainNav');
    
    window.addEventListener('scroll', () => {
        if (window.scrollY > 50) {
            navbar.classList.add('scrolled');
        } else {
            navbar.classList.remove('scrolled');
        }
    });
}

// Smooth Scrolling
function initSmoothScroll() {
    const navLinks = document.querySelectorAll('.navbar-nav .nav-link[href^="#"]');
    
    navLinks.forEach(link => {
        link.addEventListener('click', (e) => {
            e.preventDefault();
            
            const targetId = link.getAttribute('href').substring(1);
            const targetSection = document.getElementById(targetId);
            
            if (targetSection) {
                const navbarHeight = document.getElementById('mainNav').offsetHeight;
                const targetPosition = targetSection.offsetTop - navbarHeight;
                
                window.scrollTo({
                    top: targetPosition,
                    behavior: 'smooth'
                });
                
                // Close mobile menu if open
                const navbarCollapse = document.getElementById('navbarNav');
                const navbarToggler = document.querySelector('.navbar-toggler');
                
                if (navbarCollapse.classList.contains('show')) {
                    navbarCollapse.classList.remove('show');
                    navbarToggler.classList.add('collapsed');
                }
            }
        });
    });
}

// Active Navigation Link Highlighting
function initActiveNavLink() {
    const sections = document.querySelectorAll('section[id]');
    const navLinks = document.querySelectorAll('.navbar-nav .nav-link[href^="#"]');
    
    function updateActiveLink() {
        const scrollPosition = window.scrollY + 100;
        
        sections.forEach(section => {
            const sectionTop = section.offsetTop;
            const sectionHeight = section.offsetHeight;
            const sectionId = section.getAttribute('id');
            
            if (scrollPosition >= sectionTop && scrollPosition < sectionTop + sectionHeight) {
                navLinks.forEach(link => {
                    link.classList.remove('active');
                    if (link.getAttribute('href') === `#${sectionId}`) {
                        link.classList.add('active');
                    }
                });
            }
        });
    }
    
    window.addEventListener('scroll', updateActiveLink);
    updateActiveLink(); // Initial call
}

// DOM Content Loaded Event
document.addEventListener('DOMContentLoaded', () => {
    console.log('DOM loaded, initializing...');
    
    // Initialize dark mode FIRST
    initDarkMode();
    
    // Initialize navigation scroll effect
    initNavigation();
    
    // Initialize smooth scrolling
    initSmoothScroll();
    
    // Initialize active nav link highlighting
    initActiveNavLink();
    
    // Initialize contact form
    const contactForm = document.getElementById('contactForm');
    if (contactForm) {
        contactForm.addEventListener('submit', (e) => {
            e.preventDefault();
            submitContactForm();
        });
    }
    
    // Initialize other features
    initServiceCards();
    initParallaxEffects();
    
    // Initialize hero title typing effect
    const heroTitle = document.querySelector('.hero-title');
    if (heroTitle) {
        const text = heroTitle.textContent;
        heroTitle.textContent = '';
        let index = 0;

        function typeWriter() {
            if (index < text.length) {
                heroTitle.textContent += text.charAt(index);
                index++;
                setTimeout(typeWriter, 100);
            }
        }

        setTimeout(typeWriter, 500);
    }
    
    console.log('All features initialized');
});

// Initialize service cards
function initServiceCards() {
    const serviceCards = document.querySelectorAll('.service-card');
    serviceCards.forEach(card => {
        card.addEventListener('click', function () {
            const serviceTitle = this.querySelector('h3').textContent.toLowerCase();
            scrollToSection(
                serviceTitle === 'sale'
                    ? 'sale'
                    : serviceTitle === 'rent'
                        ? 'rent'
                        : 'decoration',
            );
        });
    });
}

// Initialize parallax effects
function initParallaxEffects() {
    window.addEventListener('scroll', () => {
        const scrolled = window.pageYOffset;
        const heroSection = document.querySelector('.hero-section');
        const aboutSection = document.querySelector('.about-section');

        if (heroSection) {
            heroSection.style.transform = `translateY(${scrolled * 0.5}px)`;
        }

        if (aboutSection && scrolled > 100) {
            const aboutContent = aboutSection.querySelector('.about-content');
            const aboutImage = aboutSection.querySelector('.about-image');

            if (aboutContent) {
                aboutContent.style.transform = `translateX(${Math.min(scrolled * 0.1, 50)}px)`;
            }
            if (aboutImage) {
                aboutImage.style.transform = `translateX(${Math.min(-scrolled * 0.1, -50)}px)`;
            }
        }
    });
}
const additionalStyles = `
    .badge-sale {
        background: linear-gradient(45deg, #D1001F, #FF6B6B);
    }
    
    .badge-rent {
        background: linear-gradient(45deg, #00FFFF, #4DD0E1);
    }
    
    .badge-decoration {
        background: linear-gradient(45deg, #9B00FF, #BA68C8);
    }
    
    .property-card {
        transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
    }
    
    .property-card:hover {
        transform: translateY(-15px) scale(1.03) rotate(1deg);
        box-shadow: 0 20px 40px rgba(209, 0, 31, 0.3);
    }
    
    .property-card:hover .property-image img {
        transform: scale(1.1) rotate(2deg);
    }
    
    /* Notification Styles */
    .notification {
        position: fixed;
        top: 20px;
        right: 20px;
        z-index: 9999;
        padding: 15px 20px;
        border-radius: 10px;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
        transform: translateX(400px);
        transition: all 0.3s ease;
        max-width: 350px;
        font-family: 'Open Sans', sans-serif;
    }
    
    .notification.show {
        transform: translateX(0);
    }
    
    .notification.success {
        background: linear-gradient(45deg, #28a745, #20c997);
        color: white;
        border-left: 4px solid #155724;
    }
    
    .notification.error {
        background: linear-gradient(45deg, #dc3545, #c82333);
        color: white;
        border-left: 4px solid #721c24;
    }
    
    .notification-content {
        display: flex;
        align-items: center;
        gap: 10px;
    }
    
    .notification-content i {
        font-size: 18px;
        flex-shrink: 0;
    }
    
    .notification-content span {
        font-weight: 600;
        line-height: 1.4;
    }
    
    .service-icon {
        transition: all 0.6s cubic-bezier(0.68, -0.55, 0.265, 1.55);
    }
    
    .about-content {
        transition: transform 0.6s ease;
    }
    
    .about-image {
        transition: transform 0.6s ease;
    }
    
    .about-image img {
        transition: all 0.4s ease;
    }
    
    .about-image img:hover {
        transform: scale(1.05) rotate(2deg);
        box-shadow: 0 15px 30px rgba(209, 0, 31, 0.2);
    }
`;

// Add additional styles to the page
const styleSheet = document.createElement("style");
styleSheet.textContent = additionalStyles;
document.head.appendChild(styleSheet);

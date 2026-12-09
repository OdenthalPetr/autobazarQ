// ============================================
// ODENTHAL AUTOBAZAR - MAIN SCRIPTS
// ============================================

// Intersection Observer pro scroll animace
const observerOptions = {
    threshold: 0.1,
    rootMargin: '0px 0px -100px 0px'
};

const observer = new IntersectionObserver((entries) => {
    entries.forEach(entry => {
        if (entry.isIntersecting) {
            entry.target.style.opacity = '1';
            entry.target.style.transform = 'translateY(0)';
            observer.unobserve(entry.target);
        }
    });
}, observerOptions);

// Observe všechny prvky s class 'animated'
document.querySelectorAll('.benefit-card, .car-card, .service-item, .testimonial-card').forEach(el => {
    el.style.opacity = '0';
    el.style.transform = 'translateY(20px)';
    el.style.transition = 'opacity 0.6s ease, transform 0.6s ease';
    observer.observe(el);
});

// ============================================
// HAMBURGER MENU TOGGLE
// ============================================

const hamburger = document.getElementById('hamburger');
const navMenu = document.getElementById('nav-menu');

if (hamburger && navMenu) {
    hamburger.addEventListener('click', (e) => {
        e.stopPropagation();
        hamburger.classList.toggle('active');
        navMenu.classList.toggle('active');
        // Zablokuj scrollování body když je menu otevřené
        document.body.style.overflow = navMenu.classList.contains('active') ? 'hidden' : '';
    });
    
    // Zavřít menu když se klikne na položku
    navMenu.querySelectorAll('a').forEach(link => {
        link.addEventListener('click', () => {
            hamburger.classList.remove('active');
            navMenu.classList.remove('active');
            document.body.style.overflow = '';
        });
    });
    
    // Zavřít menu při kliknutí mimo
    document.addEventListener('click', (e) => {
        if (!e.target.closest('.main-nav') && !e.target.closest('.hamburger')) {
            hamburger.classList.remove('active');
            navMenu.classList.remove('active');
            document.body.style.overflow = '';
        }
    });
    
    // Zavřít menu při změně velikosti okna
    window.addEventListener('resize', () => {
        if (window.innerWidth > 768) {
            hamburger.classList.remove('active');
            navMenu.classList.remove('active');
            document.body.style.overflow = '';
        }
    });
}

// ============================================
// HEADER SCROLL EFEKT
// ============================================

const header = document.querySelector('header.main-header');
let lastScrollY = 0;

window.addEventListener('scroll', () => {
    lastScrollY = window.scrollY;
    
    if (lastScrollY > 50) {
        header.classList.add('scrolled');
    } else {
        header.classList.remove('scrolled');
    }
});

// ============================================
// SMOOTH SCROLL NA KOTVY
// ============================================

document.querySelectorAll('a[href^="#"]').forEach(anchor => {
    anchor.addEventListener('click', function (e) {
        const href = this.getAttribute('href');
        if (href !== '#' && document.querySelector(href)) {
            e.preventDefault();
            
            const target = document.querySelector(href);
            const offsetTop = target.offsetTop - 100;
            
            window.scrollTo({
                top: offsetTop,
                behavior: 'smooth'
            });
        }
    });
});

// ============================================
// BUTTON RIPPLE EFEKT
// ============================================

document.querySelectorAll('.btn').forEach(btn => {
    btn.addEventListener('mouseenter', function(e) {
        const ripple = document.createElement('span');
        ripple.style.position = 'absolute';
        ripple.style.pointerEvents = 'none';
        ripple.style.borderRadius = '50%';
        ripple.style.backgroundColor = 'rgba(255, 255, 255, 0.6)';
        ripple.style.width = '20px';
        ripple.style.height = '20px';
        
        this.style.position = 'relative';
        this.style.overflow = 'hidden';
        this.appendChild(ripple);
        
        setTimeout(() => ripple.remove(), 600);
    });
});

// ============================================
// NAVIGATION ACTIVE STATE
// ============================================

const currentPage = window.location.pathname;
const navLinks = document.querySelectorAll('.nav-menu a');

navLinks.forEach(link => {
    const href = link.getAttribute('href');
    if (currentPage.includes(href) && href !== 'index.php') {
        link.style.backgroundColor = 'rgba(196, 30, 58, 0.3)';
        link.style.borderBottom = '2px solid white';
    }
});

// ============================================
// DYNAMICKÉ BARVY PRO CAR CARDS
// ============================================

const carCards = document.querySelectorAll('.car-card');
const colors = ['#e74c3c', '#3498db', '#2ecc71', '#f39c12', '#9b59b6', '#1abc9c'];

carCards.forEach((card, index) => {
    const badge = card.querySelector('.car-badge');
    if (badge) {
        const randomColor = colors[index % colors.length];
        badge.style.background = `linear-gradient(135deg, ${randomColor} 0%, ${randomColor}dd 100%)`;
    }
});

// ============================================
// QUICK SEARCH FORM
// ============================================

const quickSearchForm = document.querySelector('.quick-search');
if (quickSearchForm) {
    quickSearchForm.addEventListener('submit', function(e) {
        // Add animation
        e.target.style.transform = 'scale(0.98)';
        setTimeout(() => {
            e.target.style.transform = 'scale(1)';
        }, 100);
    });
}

// ============================================
// LAZY LOAD IMAGES
// ============================================

const images = document.querySelectorAll('img');

if ('IntersectionObserver' in window) {
    const imgObserver = new IntersectionObserver((entries, observer) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                const img = entry.target;
                img.src = img.dataset.src || img.src;
                img.style.opacity = '1';
                imgObserver.unobserve(img);
            }
        });
    });
    
    images.forEach(img => {
        img.style.opacity = '0';
        img.style.transition = 'opacity 0.3s ease';
        imgObserver.observe(img);
    });
}

// ============================================
// MODAL/LIGHTBOX PRO OBRÁZKY
// ============================================

const carImages = document.querySelectorAll('.car-image img');

carImages.forEach(img => {
    img.style.cursor = 'pointer';
    img.addEventListener('click', function() {
        openLightbox(this.src);
    });
});

function openLightbox(src) {
    const lightbox = document.createElement('div');
    lightbox.style.cssText = `
        position: fixed;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: rgba(0, 0, 0, 0.9);
        display: flex;
        align-items: center;
        justify-content: center;
        z-index: 2000;
        animation: fadeInUp 0.3s ease;
    `;
    
    const img = document.createElement('img');
    img.src = src;
    img.style.cssText = `
        max-width: 90%;
        max-height: 90%;
        object-fit: contain;
        border-radius: 10px;
    `;
    
    const closeBtn = document.createElement('button');
    closeBtn.innerHTML = '✕';
    closeBtn.style.cssText = `
        position: absolute;
        top: 20px;
        right: 30px;
        background: white;
        border: none;
        width: 40px;
        height: 40px;
        border-radius: 50%;
        font-size: 24px;
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: center;
        transition: all 0.3s ease;
    `;
    
    closeBtn.addEventListener('click', () => lightbox.remove());
    closeBtn.addEventListener('mouseover', () => {
        closeBtn.style.background = '#c41e3a';
        closeBtn.style.color = 'white';
        closeBtn.style.transform = 'scale(1.1)';
    });
    closeBtn.addEventListener('mouseout', () => {
        closeBtn.style.background = 'white';
        closeBtn.style.color = 'black';
        closeBtn.style.transform = 'scale(1)';
    });
    
    lightbox.appendChild(img);
    lightbox.appendChild(closeBtn);
    
    lightbox.addEventListener('click', (e) => {
        if (e.target === lightbox) {
            lightbox.remove();
        }
    });
    
    document.body.appendChild(lightbox);
}

// ============================================
// COUNTERS PRO STATISTIKY
// ============================================

function animateCounter(element, target, duration = 2000) {
    let current = 0;
    const increment = target / (duration / 16);
    
    const timer = setInterval(() => {
        current += increment;
        if (current >= target) {
            element.textContent = target;
            clearInterval(timer);
        } else {
            element.textContent = Math.floor(current);
        }
    }, 16);
}

// ============================================
// FORM VALIDATION
// ============================================

const forms = document.querySelectorAll('form');

forms.forEach(form => {
    form.addEventListener('submit', function(e) {
        const inputs = this.querySelectorAll('input[required], textarea[required], select[required]');
        let isValid = true;
        
        inputs.forEach(input => {
            if (!input.value.trim()) {
                input.style.borderColor = '#e74c3c';
                input.style.boxShadow = '0 0 0 3px rgba(231, 76, 60, 0.1)';
                isValid = false;
            } else {
                input.style.borderColor = '#2ecc71';
            }
        });
        
        if (!isValid) {
            e.preventDefault();
        }
    });
    
    form.addEventListener('change', function() {
        const inputs = this.querySelectorAll('input, textarea, select');
        inputs.forEach(input => {
            if (input.value.trim()) {
                input.style.borderColor = '#2ecc71';
            }
        });
    });
});

// ============================================
// PAGE LOAD ANIMATION
// ============================================

window.addEventListener('load', () => {
    document.body.style.opacity = '1';
    document.body.style.animation = 'fadeInUp 0.6s ease';
});

// ============================================
// PERFORMANCE: REQUEST ANIMATION FRAME
// ============================================

let ticking = false;

window.addEventListener('scroll', () => {
    if (!ticking) {
        window.requestAnimationFrame(() => {
            // Aktualizovat animace během scrollu
            ticking = false;
        });
        ticking = true;
    }
});

// ============================================
// TOAST NOTIFIKACE
// ============================================

function showToast(message, type = 'info') {
    const toast = document.createElement('div');
    const bgColor = type === 'success' ? '#2ecc71' : type === 'error' ? '#e74c3c' : '#3498db';
    
    toast.style.cssText = `
        position: fixed;
        bottom: 20px;
        right: 20px;
        background: ${bgColor};
        color: white;
        padding: 16px 24px;
        border-radius: 8px;
        box-shadow: 0 5px 20px rgba(0, 0, 0, 0.2);
        z-index: 1999;
        animation: slideInRight 0.3s ease;
        font-weight: 600;
    `;
    
    toast.textContent = message;
    document.body.appendChild(toast);
    
    setTimeout(() => {
        toast.style.animation = 'fadeInUp 0.3s ease reverse';
        setTimeout(() => toast.remove(), 300);
    }, 3000);
}

// ============================================
// RESPONSIVE HELPERS
// ============================================

// Debounce funkce pro resize eventy
function debounce(func, wait) {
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

// Detekce orientace a velikosti obrazovky
function updateViewportInfo() {
    const width = window.innerWidth;
    const height = window.innerHeight;
    const orientation = width > height ? 'landscape' : 'portrait';
    
    // Nastavení CSS custom properties pro použití v stylech
    document.documentElement.style.setProperty('--viewport-width', `${width}px`);
    document.documentElement.style.setProperty('--viewport-height', `${height}px`);
    
    // Přidání tříd pro orientaci
    document.body.classList.remove('landscape', 'portrait');
    document.body.classList.add(orientation);
    
    // Breakpoint classes
    document.body.classList.remove('mobile-small', 'mobile', 'tablet', 'desktop', 'desktop-large');
    if (width < 480) {
        document.body.classList.add('mobile-small');
    } else if (width < 768) {
        document.body.classList.add('mobile');
    } else if (width < 992) {
        document.body.classList.add('tablet');
    } else if (width < 1200) {
        document.body.classList.add('desktop');
    } else {
        document.body.classList.add('desktop-large');
    }
}

// Spustit při načtení a změně velikosti
updateViewportInfo();
window.addEventListener('resize', debounce(updateViewportInfo, 100));

// Detekce touch zařízení
if ('ontouchstart' in window || navigator.maxTouchPoints > 0) {
    document.body.classList.add('touch-device');
} else {
    document.body.classList.add('no-touch');
}

// Fix pro 100vh na mobilních zařízeních (iOS Safari)
function setVhProperty() {
    const vh = window.innerHeight * 0.01;
    document.documentElement.style.setProperty('--vh', `${vh}px`);
}

setVhProperty();
window.addEventListener('resize', debounce(setVhProperty, 100));

// Oprava pro iOS Safari - zabránění zoomu při double-tap
let lastTouchEnd = 0;
document.addEventListener('touchend', function(event) {
    const now = (new Date()).getTime();
    if (now - lastTouchEnd <= 300) {
        event.preventDefault();
    }
    lastTouchEnd = now;
}, false);

// Zabránění překročení hranic při scrollování na mobilech
document.body.addEventListener('touchmove', function(e) {
    if (document.body.classList.contains('menu-open')) {
        e.preventDefault();
    }
}, { passive: false });

// ============================================
// PRINT STYLESHEET
// ============================================

const printStyle = document.createElement('style');
printStyle.innerHTML = `
    @media print {
        .nav-menu, .cta-button-mobile, footer, .hamburger, .cookie-banner { display: none !important; }
        body { font-size: 12pt; color: black; }
        .container { max-width: 100%; }
    }
`;
document.head.appendChild(printStyle);

// ============================================
// ACCESSIBILITY IMPROVEMENTS
// ============================================


// Focus trap pro modály
function trapFocus(element) {
    const focusableElements = element.querySelectorAll(
        'a[href], button, textarea, input[type="text"], input[type="email"], input[type="tel"], select'
    );
    const firstFocusable = focusableElements[0];
    const lastFocusable = focusableElements[focusableElements.length - 1];

    element.addEventListener('keydown', function(e) {
        if (e.key === 'Tab') {
            if (e.shiftKey && document.activeElement === firstFocusable) {
                lastFocusable.focus();
                e.preventDefault();
            } else if (!e.shiftKey && document.activeElement === lastFocusable) {
                firstFocusable.focus();
                e.preventDefault();
            }
        }
        if (e.key === 'Escape') {
            const closeBtn = element.querySelector('.close, .lightbox-close');
            if (closeBtn) closeBtn.click();
        }
    });
}

// Aplikovat focus trap na všechny modály
document.querySelectorAll('.modal, .lightbox').forEach(modal => {
    trapFocus(modal);
});

// ============================================
// READY!
// ============================================

console.log('✓ Odenthal Autobazar scripts loaded!');
console.log(`📱 Device: ${document.body.classList.contains('touch-device') ? 'Touch' : 'Desktop'}`);
console.log(`📐 Viewport: ${window.innerWidth}x${window.innerHeight}`);

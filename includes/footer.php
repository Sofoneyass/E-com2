<footer class="main-footer">
    <!-- Newsletter Section -->
    <div class="newsletter-section">
        <div class="container">
            <div class="newsletter-content">
                <div class="newsletter-text">
                    <div class="section-label">Newsletter</div>
                    <h3>Elevate Your Experience</h3>
                    <p>Receive exclusive access to limited collections, private sales, and style insights.</p>
                </div>
                <form class="newsletter-form">
                    <div class="input-group">
                        <input type="email" placeholder="Enter your email address" required>
                        <button type="submit" class="premium-btn">
                            <span class="btn-text">Subscribe</span>
                            <div class="btn-icon">
                                <i class="fas fa-arrow-right"></i>
                            </div>
                        </button>
                    </div>
                    <div class="form-note">
                        <i class="fas fa-shield-alt"></i>
                        <span>Your information is secure and will never be shared</span>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Main Footer Content -->
    <div class="footer-content">
        <div class="container">
            <div class="footer-grid">
                <!-- Company Info -->
                <div class="footer-column">
                    <div class="footer-logo">
                        <div class="logo-icon">
                            <i class="fas fa-gem"></i>
                        </div>
                        <span>Luminova</span>
                    </div>
                    <p class="footer-description">
                        Where luxury meets innovation. We curate exceptional products that elevate everyday experiences through thoughtful design and uncompromising quality.
                    </p>
                    <div class="social-links">
                        <a href="#" class="social-link">
                            <div class="social-icon">
                                <i class="fab fa-facebook-f"></i>
                            </div>
                        </a>
                        <a href="#" class="social-link">
                            <div class="social-icon">
                                <i class="fab fa-twitter"></i>
                            </div>
                        </a>
                        <a href="#" class="social-link">
                            <div class="social-icon">
                                <i class="fab fa-instagram"></i>
                            </div>
                        </a>
                        <a href="#" class="social-link">
                            <div class="social-icon">
                                <i class="fab fa-linkedin-in"></i>
                            </div>
                        </a>
                        <a href="#" class="social-link">
                            <div class="social-icon">
                                <i class="fab fa-pinterest-p"></i>
                            </div>
                        </a>
                    </div>
                </div>

                <!-- Quick Links -->
                <div class="footer-column">
                    <h4>Explore</h4>
                    <ul class="footer-links">
                        <li><a href="index.php"><span>Home</span></a></li>
                        <li><a href="about.php"><span>Our Story</span></a></li>
                        <li><a href="collections.php"><span>Collections</span></a></li>
                        <li><a href="journal.php"><span>Journal</span></a></li>
                        <li><a href="contact.php"><span>Contact</span></a></li>
                    </ul>
                </div>

                <!-- Categories -->
                <div class="footer-column">
                    <h4>Collections</h4>
                    <ul class="footer-links">
                        <?php
                        $categories = getMainCategories();
                        if (!empty($categories)) {
                            foreach(array_slice($categories, 0, 5) as $category) {
                                echo '<li><a href="category.php?id=' . $category['id'] . '"><span>' . htmlspecialchars($category['name']) . '</span></a></li>';
                            }
                        } else {
                            echo '<li><a href="#"><span>Signature</span></a></li>
                                  <li><a href="#"><span>Limited Edition</span></a></li>
                                  <li><a href="#"><span>Home & Living</span></a></li>
                                  <li><a href="#"><span>Personal Care</span></a></li>
                                  <li><a href="#"><span>Gift Sets</span></a></li>';
                        }
                        ?>
                    </ul>
                </div>

                <!-- Customer Service -->
                <div class="footer-column">
                    <h4>Assistance</h4>
                    <ul class="footer-links">
                        <li><a href="shipping.php"><span>Shipping & Delivery</span></a></li>
                        <li><a href="returns.php"><span>Returns & Exchanges</span></a></li>
                        <li><a href="size-guide.php"><span>Size Guide</span></a></li>
                        <li><a href="care-guide.php"><span>Care Guide</span></a></li>
                        <li><a href="faq.php"><span>FAQ</span></a></li>
                    </ul>
                </div>

                <!-- Contact Info -->
                <div class="footer-column">
                    <h4>Connect</h4>
                    <div class="contact-info">
                        <div class="contact-item">
                            <div class="contact-icon">
                                <i class="fas fa-map-marker-alt"></i>
                            </div>
                            <div class="contact-text">
                                <span class="contact-label">Visit Our Showroom</span>
                                <span class="contact-detail">123 Commerce St, City, State 12345</span>
                            </div>
                        </div>
                        <div class="contact-item">
                            <div class="contact-icon">
                                <i class="fas fa-phone"></i>
                            </div>
                            <div class="contact-text">
                                <span class="contact-label">Concierge Service</span>
                                <span class="contact-detail">+1 (555) 123-4567</span>
                            </div>
                        </div>
                        <div class="contact-item">
                            <div class="contact-icon">
                                <i class="fas fa-envelope"></i>
                            </div>
                            <div class="contact-text">
                                <span class="contact-label">Email Us</span>
                                <span class="contact-detail">concierge@luminova.com</span>
                            </div>
                        </div>
                        <div class="contact-item">
                            <div class="contact-icon">
                                <i class="fas fa-clock"></i>
                            </div>
                            <div class="contact-text">
                                <span class="contact-label">Service Hours</span>
                                <span class="contact-detail">Mon-Sun: 9AM-9PM EST</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Footer Bottom -->
    <div class="footer-bottom">
        <div class="container">
            <div class="footer-bottom-content">
                <div class="copyright">
                    <p>&copy; 2024 Luminova. Crafted with excellence.</p>
                </div>
                <div class="footer-bottom-links">
                    <a href="privacy.php">Privacy Policy</a>
                    <span class="divider">|</span>
                    <a href="terms.php">Terms of Service</a>
                    <span class="divider">|</span>
                    <a href="sitemap.php">Sitemap</a>
                </div>
                <div class="trust-badges">
                    <div class="badge">
                        <i class="fas fa-award"></i>
                        <span>Premium Quality</span>
                    </div>
                    <div class="badge">
                        <i class="fas fa-shipping-fast"></i>
                        <span>Free Shipping</span>
                    </div>
                    <div class="badge">
                        <i class="fas fa-shield-alt"></i>
                        <span>Secure Checkout</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Back to Top Button -->
    <button class="back-to-top">
        <i class="fas fa-chevron-up"></i>
    </button>
</footer>

<style>
/* Premium Footer Styles */
.main-footer {
    background: linear-gradient(135deg, #0c0c14 0%, #1a1a2e 100%);
    backdrop-filter: blur(20px);
    border-top: 1px solid rgba(255, 255, 255, 0.05);
    margin-top: auto;
    position: relative;
    overflow: hidden;
}

.main-footer::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    height: 1px;
    background: linear-gradient(90deg, transparent, rgba(255,255,255,0.1), transparent);
}

.container {
    max-width: 1400px;
    margin: 0 auto;
    padding: 0 2rem;
    position: relative;
    z-index: 1;
}

/* Newsletter Section */
.newsletter-section {
    background: linear-gradient(135deg, rgba(102, 126, 234, 0.1) 0%, rgba(118, 75, 162, 0.1) 100%);
    padding: 4rem 0;
    border-bottom: 1px solid rgba(255, 255, 255, 0.05);
    position: relative;
}

.newsletter-section::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1000 100" fill="%23667eea" opacity="0.03"><polygon points="0,0 1000,50 1000,100 0,100"/></svg>') no-repeat bottom;
    background-size: cover;
}

.newsletter-content {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 3rem;
    position: relative;
}

.newsletter-text {
    flex: 1;
}

.section-label {
    display: inline-block;
    background: rgba(102, 126, 234, 0.2);
    color: #667eea;
    padding: 0.5rem 1rem;
    border-radius: 20px;
    font-size: 0.8rem;
    font-weight: 600;
    letter-spacing: 1px;
    margin-bottom: 1rem;
    border: 1px solid rgba(102, 126, 234, 0.3);
}

.newsletter-text h3 {
    color: white;
    font-size: 2rem;
    margin-bottom: 1rem;
    font-weight: 300;
    letter-spacing: -0.5px;
}

.newsletter-text p {
    color: rgba(255, 255, 255, 0.7);
    margin: 0;
    font-size: 1.1rem;
    line-height: 1.6;
    max-width: 400px;
}

.newsletter-form {
    flex: 0 1 450px;
}

.input-group {
    display: flex;
    background: rgba(255, 255, 255, 0.05);
    border-radius: 16px;
    overflow: hidden;
    border: 1px solid rgba(255, 255, 255, 0.1);
    margin-bottom: 1rem;
    transition: all 0.3s ease;
    position: relative;
}

.input-group:focus-within {
    border-color: rgba(102, 126, 234, 0.5);
    box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
    transform: translateY(-2px);
}

.input-group input {
    flex: 1;
    padding: 1.25rem 1.5rem;
    background: transparent;
    border: none;
    color: white;
    font-size: 1rem;
    font-weight: 400;
}

.input-group input::placeholder {
    color: rgba(255, 255, 255, 0.4);
}

.input-group input:focus {
    outline: none;
}

.premium-btn {
    padding: 1.25rem 2rem;
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    border: none;
    color: white;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.3s ease;
    display: flex;
    align-items: center;
    gap: 0.75rem;
    position: relative;
    overflow: hidden;
}

.premium-btn::before {
    content: '';
    position: absolute;
    top: 0;
    left: -100%;
    width: 100%;
    height: 100%;
    background: linear-gradient(90deg, transparent, rgba(255,255,255,0.2), transparent);
    transition: left 0.5s;
}

.premium-btn:hover::before {
    left: 100%;
}

.premium-btn:hover {
    transform: translateX(2px);
    box-shadow: 0 5px 15px rgba(102, 126, 234, 0.4);
}

.btn-icon {
    transition: transform 0.3s ease;
}

.premium-btn:hover .btn-icon {
    transform: translateX(3px);
}

.form-note {
    display: flex;
    align-items: center;
    gap: 0.5rem;
    color: rgba(255, 255, 255, 0.5);
    font-size: 0.85rem;
}

.form-note i {
    color: #4CAF50;
}

/* Footer Content */
.footer-content {
    padding: 5rem 0 3rem;
}

.footer-grid {
    display: grid;
    grid-template-columns: 2fr 1fr 1fr 1fr 1.5fr;
    gap: 4rem;
}

.footer-column h4 {
    color: white;
    margin-bottom: 2rem;
    font-size: 1.1rem;
    font-weight: 600;
    letter-spacing: 1px;
    position: relative;
    padding-bottom: 0.75rem;
}

.footer-column h4::after {
    content: '';
    position: absolute;
    bottom: 0;
    left: 0;
    width: 30px;
    height: 2px;
    background: linear-gradient(90deg, #667eea, transparent);
}

/* Logo Section */
.footer-logo {
    display: flex;
    align-items: center;
    gap: 1rem;
    color: white;
    font-size: 1.75rem;
    font-weight: 700;
    margin-bottom: 1.5rem;
    letter-spacing: -0.5px;
}

.logo-icon {
    width: 50px;
    height: 50px;
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    position: relative;
    overflow: hidden;
}

.logo-icon::before {
    content: '';
    position: absolute;
    top: -50%;
    left: -50%;
    width: 200%;
    height: 200%;
    background: linear-gradient(45deg, transparent, rgba(255,255,255,0.1), transparent);
    transform: rotate(45deg);
    animation: shine 3s infinite;
}

@keyframes shine {
    0% { transform: translateX(-100%) translateY(-100%) rotate(45deg); }
    100% { transform: translateX(100%) translateY(100%) rotate(45deg); }
}

.footer-description {
    color: rgba(255, 255, 255, 0.7);
    line-height: 1.7;
    margin-bottom: 2.5rem;
    font-size: 1.05rem;
}

/* Social Links */
.social-links {
    display: flex;
    gap: 0.75rem;
}

.social-link {
    text-decoration: none;
    transition: all 0.3s ease;
}

.social-icon {
    width: 44px;
    height: 44px;
    background: rgba(255, 255, 255, 0.05);
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    color: rgba(255, 255, 255, 0.6);
    transition: all 0.3s ease;
    border: 1px solid rgba(255, 255, 255, 0.1);
    position: relative;
    overflow: hidden;
}

.social-icon::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    opacity: 0;
    transition: opacity 0.3s ease;
}

.social-icon i {
    position: relative;
    z-index: 1;
}

.social-link:hover .social-icon {
    transform: translateY(-3px);
    border-color: rgba(102, 126, 234, 0.5);
    box-shadow: 0 5px 15px rgba(102, 126, 234, 0.3);
}

.social-link:hover .social-icon::before {
    opacity: 1;
}

.social-link:hover .social-icon i {
    color: white;
}

/* Footer Links */
.footer-links {
    list-style: none;
    padding: 0;
    margin: 0;
}

.footer-links li {
    margin-bottom: 0.85rem;
}

.footer-links a {
    color: rgba(255, 255, 255, 0.7);
    text-decoration: none;
    transition: all 0.3s ease;
    display: block;
    position: relative;
    overflow: hidden;
}

.footer-links a span {
    display: inline-block;
    transition: transform 0.3s ease;
}

.footer-links a::before {
    content: '';
    position: absolute;
    bottom: 0;
    left: 0;
    width: 0;
    height: 1px;
    background: #667eea;
    transition: width 0.3s ease;
}

.footer-links a:hover {
    color: white;
}

.footer-links a:hover span {
    transform: translateX(8px);
}

.footer-links a:hover::before {
    width: 20px;
}

/* Contact Info */
.contact-info {
    display: flex;
    flex-direction: column;
    gap: 1.5rem;
}

.contact-item {
    display: flex;
    align-items: flex-start;
    gap: 1rem;
}

.contact-icon {
    width: 40px;
    height: 40px;
    background: rgba(102, 126, 234, 0.1);
    border-radius: 10px;
    display: flex;
    align-items: center;
    justify-content: center;
    color: #667eea;
    flex-shrink: 0;
    border: 1px solid rgba(102, 126, 234, 0.2);
}

.contact-text {
    display: flex;
    flex-direction: column;
}

.contact-label {
    color: rgba(255, 255, 255, 0.5);
    font-size: 0.85rem;
    margin-bottom: 0.25rem;
}

.contact-detail {
    color: rgba(255, 255, 255, 0.8);
    font-weight: 500;
}

/* Footer Bottom */
.footer-bottom {
    border-top: 1px solid rgba(255, 255, 255, 0.05);
    padding: 2rem 0;
    background: rgba(0, 0, 0, 0.2);
}

.footer-bottom-content {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 2rem;
}

.copyright p {
    color: rgba(255, 255, 255, 0.5);
    margin: 0;
    font-size: 0.9rem;
}

.footer-bottom-links {
    display: flex;
    align-items: center;
    gap: 1rem;
}

.footer-bottom-links a {
    color: rgba(255, 255, 255, 0.5);
    text-decoration: none;
    transition: color 0.3s ease;
    font-size: 0.9rem;
}

.footer-bottom-links a:hover {
    color: white;
}

.divider {
    color: rgba(255, 255, 255, 0.2);
}

/* Trust Badges */
.trust-badges {
    display: flex;
    gap: 1.5rem;
}

.badge {
    display: flex;
    align-items: center;
    gap: 0.5rem;
    color: rgba(255, 255, 255, 0.6);
    font-size: 0.85rem;
}

.badge i {
    color: #667eea;
}

/* Back to Top Button */
.back-to-top {
    position: fixed;
    bottom: 2rem;
    right: 2rem;
    width: 56px;
    height: 56px;
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    border: none;
    border-radius: 16px;
    cursor: pointer;
    opacity: 0;
    visibility: hidden;
    transition: all 0.4s ease;
    z-index: 1000;
    display: flex;
    align-items: center;
    justify-content: center;
    box-shadow: 0 4px 20px rgba(102, 126, 234, 0.3);
}

.back-to-top.visible {
    opacity: 1;
    visibility: visible;
}

.back-to-top:hover {
    transform: translateY(-5px);
    box-shadow: 0 8px 25px rgba(102, 126, 234, 0.5);
}

/* Responsive Design */
@media (max-width: 1200px) {
    .footer-grid {
        grid-template-columns: 1.5fr 1fr 1fr 1fr;
        gap: 3rem;
    }
    
    .footer-column:last-child {
        grid-column: 1 / -1;
        margin-top: 2rem;
    }
}

@media (max-width: 1024px) {
    .footer-grid {
        grid-template-columns: 1fr 1fr 1fr;
        gap: 2.5rem;
    }
    
    .footer-column:first-child {
        grid-column: 1 / -1;
    }
    
    .newsletter-content {
        flex-direction: column;
        text-align: center;
        gap: 2rem;
    }
    
    .newsletter-form {
        flex: none;
        width: 100%;
        max-width: 500px;
    }
}

@media (max-width: 768px) {
    .container {
        padding: 0 1.5rem;
    }
    
    .footer-grid {
        grid-template-columns: 1fr 1fr;
        gap: 2rem;
    }
    
    .footer-bottom-content {
        flex-direction: column;
        text-align: center;
        gap: 1.5rem;
    }
    
    .trust-badges {
        justify-content: center;
        flex-wrap: wrap;
    }
    
    .back-to-top {
        bottom: 1rem;
        right: 1rem;
        width: 50px;
        height: 50px;
    }
}

@media (max-width: 480px) {
    .footer-grid {
        grid-template-columns: 1fr;
    }
    
    .social-links {
        justify-content: center;
    }
    
    .newsletter-text h3 {
        font-size: 1.75rem;
    }
    
    .input-group {
        flex-direction: column;
    }
    
    .premium-btn {
        justify-content: center;
    }
}
</style>

<script>
// Premium Footer Interactions
document.addEventListener('DOMContentLoaded', function() {
    // Back to Top Button
    const backToTop = document.querySelector('.back-to-top');
    
    window.addEventListener('scroll', function() {
        if (window.pageYOffset > 300) {
            backToTop.classList.add('visible');
        } else {
            backToTop.classList.remove('visible');
        }
    });
    
    backToTop.addEventListener('click', function() {
        window.scrollTo({
            top: 0,
            behavior: 'smooth'
        });
    });
    
    // Newsletter Form Submission
    const newsletterForm = document.querySelector('.newsletter-form');
    newsletterForm.addEventListener('submit', function(e) {
        e.preventDefault();
        const email = this.querySelector('input[type="email"]').value;
        
        // Simple validation
        if (email && email.includes('@')) {
            // Show success message
            const button = this.querySelector('.premium-btn');
            const originalHTML = button.innerHTML;
            
            button.innerHTML = `
                <div class="btn-icon">
                    <i class="fas fa-check"></i>
                </div>
                <span class="btn-text">Subscribed!</span>
            `;
            button.style.background = 'linear-gradient(135deg, #4CAF50 0%, #45a049 100%)';
            
            setTimeout(() => {
                button.innerHTML = originalHTML;
                button.style.background = '';
                this.reset();
            }, 3000);
        }
    });
    
    // Enhanced hover animations
    const footerLinks = document.querySelectorAll('.footer-links a');
    footerLinks.forEach(link => {
        link.addEventListener('mouseenter', function() {
            this.style.transform = 'translateX(5px)';
        });
        
        link.addEventListener('mouseleave', function() {
            this.style.transform = 'translateX(0)';
        });
    });
    
    // Add subtle parallax effect to newsletter section
    window.addEventListener('scroll', function() {
        const scrolled = window.pageYOffset;
        const newsletter = document.querySelector('.newsletter-section');
        if (newsletter) {
            newsletter.style.transform = `translateY(${scrolled * 0.02}px)`;
        }
    });
});
</script>
<?php
require_once 'config.php';
?>
<!DOCTYPE html>
<html lang="en" data-theme="<?php echo getTheme(); ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Canteen-X</title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <div class="modal-overlay active">
        <div class="modal-content contact-modal">
            <div class="modal-header">
                <h2><i class="fas fa-address-book"></i> Contact Canteen-X</h2>
                <a href="index.php" class="close-modal">
                    <i class="fas fa-times"></i>
                </a>
            </div>
            
            <div class="modal-body">
                <div class="contact-grid">
                    <!-- Phone Section -->
                    <div class="contact-section">
                        <div class="contact-icon phone">
                            <i class="fas fa-phone-alt"></i>
                        </div>
                        <div class="contact-info">
                            <h3>Phone</h3>
                            <div class="contact-details">
                                <a href="tel:+919876543210">
                                    <i class="fas fa-phone"></i>
                                    <span>+91 98765 43210</span>
                                </a>
                                <a href="tel:+919876543211">
                                    <i class="fas fa-phone"></i>
                                    <span>+91 98765 43211</span>
                                </a>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Email Section -->
                    <div class="contact-section">
                        <div class="contact-icon email">
                            <i class="fas fa-envelope"></i>
                        </div>
                        <div class="contact-info">
                            <h3>Email</h3>
                            <div class="contact-details">
                                <a href="mailto:canteenx@college.edu">
                                    <i class="fas fa-envelope"></i>
                                    <span>canteenx@college.edu</span>
                                </a>
                                <a href="mailto:support@canteenx.edu">
                                    <i class="fas fa-headset"></i>
                                    <span>support@canteenx.edu</span>
                                </a>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Location Section -->
                    <div class="contact-section">
                        <div class="contact-icon location">
                            <i class="fas fa-map-marker-alt"></i>
                        </div>
                        <div class="contact-info">
                            <h3>Location</h3>
                            <div class="contact-details">
                                <div class="location-detail">
                                    <i class="fas fa-building"></i>
                                    <div>
                                        <p class="location-title">College Canteen, Ground Floor</p>
                                        <p class="location-subtitle">Main Campus Building</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Hours Section -->
                    <div class="contact-section">
                        <div class="contact-icon hours">
                            <i class="fas fa-clock"></i>
                        </div>
                        <div class="contact-info">
                            <h3>Working Hours</h3>
                            <div class="contact-details">
                                <div class="hours-detail">
                                    <i class="fas fa-calendar-day"></i>
                                    <div>
                                        <p class="hours-title">Monday - Friday</p>
                                        <p class="hours-time">8:00 AM - 6:00 PM</p>
                                    </div>
                                </div>
                                <div class="hours-detail">
                                    <i class="fas fa-calendar-day"></i>
                                    <div>
                                        <p class="hours-title">Saturday</p>
                                        <p class="hours-time">9:00 AM - 3:00 PM</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Map Section -->
                <div class="map-section">
                    <h3><i class="fas fa-map"></i> Find Us</h3>
                    <div class="map-placeholder">
                        <i class="fas fa-map-marked-alt"></i>
                        <p>Canteen-X Location Map</p>
                        <p class="map-note">College Canteen, Ground Floor, Main Campus Building</p>
                    </div>
                </div>
                
                <!-- Emergency Notice -->
                <div class="emergency-notice">
                    <i class="fas fa-exclamation-triangle"></i>
                    <div>
                        <h4>Important Notice</h4>
                        <p>For order-related queries, please contact us during working hours. For urgent issues, call our emergency support line.</p>
                        <p class="emergency-contact">
                            <i class="fas fa-phone-volume"></i>
                            Emergency: +91 98765 43211
                        </p>
                    </div>
                </div>
                
                <!-- Back Button -->
                <div class="contact-footer">
                    <a href="index.php" class="btn btn-secondary">
                        <i class="fas fa-arrow-left"></i> Back to Home
                    </a>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
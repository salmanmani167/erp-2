<!DOCTYPE html>
{{-- @include('layout.wrapper') --}}
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>GO-Globe | Schedule a Meeting</title>
    <link rel="stylesheet" href="{{ asset('css/meet.css') }}">
     <meta name="csrf-token" content="{{ csrf_token() }}">
</head>
<body>
    <div class="container">
        <!-- Header -->
        <div class="header">
            <img src="https://erp2.go-globe.com/modules/meet/assets/images/logo.svg" alt="" class="w-full h-auto max-w-xs md:max-w-md">
             <h1 class="page-title">Welcome to Schedule A Meeting</h1>
        </div>
        
       
        
        <!-- Progress Steps -->
        <div class="steps-container">
            <div class="progress-line"></div>
            <div class="progress-line-filled" id="progressLine"></div>
            
            <div class="step-indicator" data-step="1">
                <div class="step-number active" id="step1">1</div>
                <div class="step-label active">Duration</div>
            </div>
            
            <div class="step-indicator" data-step="2">
                <div class="step-number" id="step2">2</div>
                <div class="step-label">Personnel</div>
            </div>
            
            <div class="step-indicator" data-step="3">
                <div class="step-number" id="step3">3</div>
                <div class="step-label">Time & Date</div>
            </div>
            
            <div class="step-indicator" data-step="4">
                <div class="step-number" id="step4">4</div>
                <div class="step-label">Details</div>
            </div>
            
            <div class="step-indicator" data-step="5">
                <div class="step-number" id="step5">5</div>
                <div class="step-label">Confirmation</div>
            </div>
        </div>
        
        <!-- Step 1: Meeting Duration -->
        <div class="step-content active" id="step1-content">
            <div class="step-content-inner">
                <h2 style="font-size: 22px; margin-bottom: 10px; color: #2d3748;">Please select the duration of the meeting</h2>
                <p style="font-size: 16px; color: #666; margin-bottom: 30px;"></p>
                
                <div class="duration-options">
                    <div class="duration-option selected" id="option15">
                        <div class="duration-time">15 Minutes</div>
                      
                    </div>
                    
                    <div class="duration-option" id="option45">
                        <div class="duration-time">45 Minutes</div>
                        
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Step 2: Personnel -->
        <div class="step-content" id="step2-content">
            <div class="step-content-inner">
                <h2 style="font-size: 22px; margin-bottom: 10px; color: #2d3748;">Please select a person</h2>
               
                
                <div class="personnel-grid">
                    <div class="person-card selected" id="person1">
                        <div class="person-name">Karel Zeman</div>
                        <div class="person-title">Owner</div>
                        <div class="person-email">
                            <span class="email-icon"></span> karel@go-globe.com
                        </div>
                    </div>
                    
                    <div class="person-card" id="person2">
                        <div class="person-name">Sofia Rahman</div>
                        <div class="person-title">Strategy Lead</div>
                        <div class="person-email">
                            <span class="email-icon"></span> sofia@go-globe.com
                        </div>
                    </div>
                    
                    <div class="person-card" id="person3">
                        <div class="person-name">Liam Chow</div>
                        <div class="person-title">Solutions Architect</div>
                        <div class="person-email">
                            <span class="email-icon"></span> liam@go-globe.com
                        </div>
                    </div>
                    
                    <div class="person-card" id="person4">
                        <div class="person-name">Marina Lebedev</div>
                        <div class="person-title">Delivery Director</div>
                        <div class="person-email">
                            <span class="email-icon"></span> marina@go-globe.com
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Step 3: Time & Date -->
        <div class="step-content" id="step3-content">
            <div class="step-content-inner">
                <h2 style="font-size: 22px; margin-bottom: 10px; color: #2d3748;">Step 3: Select Date and Time</h2>
                <p style="font-size: 16px; color: #666; margin-bottom: 30px;">Choose a date and available time slot for your meeting</p>
                
                <div class="selection-container">
                    <div class="date-section">
                        <div class="calendar-header">
                            <div class="calendar-title">December 2025</div>
                            <div class="month-nav">
                                <button class="nav-btn" id="prevMonth">←</button>
                                <button class="nav-btn" id="nextMonth">→</button>
                            </div>
                        </div>
                        
                        <div class="calendar">
                            <div class="weekdays">
                                <div class="weekday">Mon</div>
                                <div class="weekday">Tue</div>
                                <div class="weekday">Wed</div>
                                <div class="weekday">Thu</div>
                                <div class="weekday">Fri</div>
                                <div class="weekday">Sat</div>
                                <div class="weekday">Sun</div>
                            </div>
                            
                            <div class="days-grid" id="calendarDays">
                                <!-- Generated by JavaScript -->
                            </div>
                        </div>
                        
                       <div class="timezone-info">
							<div class="timezone-label">Timezone</div>
							<div class="timezone-selector">
								<select id="timezoneSelect" class="timezone-select">
									<option value="Asia/Dubai">Asia / Dubai</option>
									<option value="Europe/Berlin">Europe / Berlin</option>
									<option value="America/New_York">America / New York</option>
								</select>
							</div>
					  </div>
                    </div>
                    
                    <div class="time-section">
                        <h3 class="time-slots-title">Available Time Slots</h3>
                        <div class="time-slots-grid" id="timeSlots">
                            <!-- Generated by JavaScript -->
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Step 4: Meeting Details -->
        <div class="step-content" id="step4-content">
            <div class="step-content-inner">
                <div class="content-container">
                    <!-- Left Column: Appointment Summary -->
                    <div class="appointment-summary">
                        <h2 class="section-title">Appointment Summary</h2>
                        
                        <div class="summary-item">
                            <span class="summary-label">Service</span>
                            <span class="summary-value highlight" id="summaryDuration">15 Minutes</span>
                        </div>
                        
                        <div class="summary-item">
                            <span class="summary-label">Provider</span>
                            <span class="summary-value" id="summaryProvider">Karel Zeman</span>
                        </div>
                        
                        <div class="summary-item">
                            <span class="summary-label">Time & Date</span>
                            <span class="summary-value" id="summaryDateTime">December 12, 2025, 09:00 - 09:45</span>
                            <span class="summary-label" style="margin-top: 5px;">Timezone</span>
                            <span class="summary-value">Europe/Berlin</span>
                        </div>
                        
                        <div class="divider"></div>
                        
                        <div class="agenda-section">
                            <h3 class="agenda-title">Agenda Of Meeting</h3>
                            <p class="agenda-description">Description</p>
                            <p class="summary-value" id="summaryAgenda">Describe what you would like to cover.</p>
                        </div>
                    </div>
                    
                    <!-- Right Column: Meeting Details Form -->
                    <div class="meeting-details">
                        <h2 class="section-title">Your Details</h2>
                        
                        <form id="meetingDetailsForm">
                            <div class="form-row">
                                <div class="form-group">
                                    <label for="firstName" class="form-label">First Name *</label>
                                    <input type="text" id="firstName" class="form-input" placeholder="Enter your first name" required>
                                </div>
                                
                                <div class="form-group">
                                    <label for="lastName" class="form-label">Last Name *</label>
                                    <input type="text" id="lastName" class="form-input" placeholder="Enter your last name" required>
                                </div>
                            </div>
                            
                            <div class="form-group">
                                <label for="email" class="form-label">Your Email *</label>
                                <input type="email" id="email" class="form-input" placeholder="Enter your email address" required>
                            </div>
                            
                            <div class="form-group">
                                <label class="form-label">Phone *</label>
                                <div class="phone-input-container">
                                    <div class="country-code">
                                        <select id="countryCode" class="country-code-select">
                                            <option value="+971">UAE (+971)</option>
                                            <option value="+1">USA (+1)</option>
                                            <option value="+44">UK (+44)</option>
                                            <option value="+91">India (+91)</option>
                                            <option value="+49">Germany (+49)</option>
                                        </select>
                                        <span class="select-arrow">▼</span>
                                    </div>
                                    <input type="tel" id="phoneNumber" class="form-input" placeholder="Enter your phone number" required>
                                </div>
                            </div>
                            
                            <div class="form-group">
                                <label for="jobPosition" class="form-label">Job Position *</label>
                                <input type="text" id="jobPosition" class="form-input" placeholder="Enter your job position" required>
                                <p class="form-note">Example: Marketing Director, Project Manager, CEO, etc.</p>
                            </div>
                            
                            <div class="form-group">
                                <label for="meetingAgenda" class="form-label">Meeting Agenda / Topics *</label>
                                <textarea id="meetingAgenda" class="form-input" placeholder="Please describe what you would like to discuss during the meeting..."></textarea>
                                <p class="form-note">This will help us prepare for our discussion.</p>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Step 5: Confirmation -->
        <div class="step-content" id="step5-content">
            <div class="step-content-inner">
                <div class="confirmation-content">
                    <div class="success-icon">✓</div>
                    <h2 class="confirmation-title">Thank you! Your appointment has been successfully scheduled.</h2>
                    <p class="confirmation-message">
                        Your appointment is awaiting staff approval. You'll be notified once it's confirmed.
                    </p>
                    
                    <div class="appointment-details">
                        <h3 class="details-title">Appointment Summary</h3>
                        
                        <div class="details-grid">
                            <div class="detail-item">
                                <span class="detail-label">Reference</span>
                                <div class="reference-number">498300E4</div>
                            </div>
                            
                            <div class="detail-item">
                                <span class="detail-label">Meeting Purpose</span>
                                <span class="detail-value" id="confirmationAgenda">adddad</span>
                            </div>
                            
                            <div class="detail-item">
                                <span class="detail-label">Service</span>
                                <span class="detail-value highlight" id="confirmationDuration">15 Minutes</span>
                            </div>
                            
                            <div class="detail-item">
                                <span class="detail-label">Provider</span>
                                <span class="detail-value" id="confirmationProvider">Sofia Rahman</span>
                            </div>
                            
                            <div class="divider"></div>
                            
                            <div class="detail-item">
                                <span class="detail-label">Time & Date</span>
                                <span class="detail-value" id="confirmationDateTime">December 18, 2025, 14:00 - 14:45</span>
                                <span class="detail-label" style="margin-top: 8px;">Timezone</span>
                                <span class="detail-value">Europe/Berlin</span>
                            </div>
                            
                            <div class="detail-item">
                                <span class="detail-label">Phone</span>
                                <span class="detail-value" id="confirmationPhone">+971 64688686</span>
                            </div>
                        </div>
                        
                        <div class="notification-note">
                            ⓘ Your appointment is pending approval. You will receive a confirmation email within 24 hours.
                        </div>
                    </div>
                </div>
                
                <div class="action-buttons">
                    <button class="action-button reschedule-button" id="rescheduleBtn">Re-schedule</button>
                    <button class="action-button schedule-another-button" id="scheduleAnotherBtn">Schedule Another</button>
                </div>
            </div>
        </div>
        
        <!-- Navigation Buttons -->
        <div class="navigation-buttons">
            <button class="back-button hidden" id="backBtn">Back</button>
            <button class="next-button" id="nextBtn">Next Step</button>
        </div>
        
        <!-- Footer -->
        <div class="footer-note">
           
            <div class="mission">
                GO-Globe empowers businesses through custom development, smart automation, AI-ready digital solutions, and results-driven marketing.
            </div>
        </div>
    </div>

<script src="{{ asset('js/meet/custom.js') }}"></script>
</body>
</html>
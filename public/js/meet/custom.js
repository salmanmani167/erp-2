// Application State
const appState = {
    currentStep: 1,
    totalSteps: 5,
    meetingData: {
        duration: '15 Minutes',
        personnel: 'Karel Zeman',
        date: 'December 12, 2025',
        time: '09:00 - 09:15',
        timezone: 'Asia/Dubai',
        timezoneDisplay: 'Asia / Dubai',
        firstName: '',
        lastName: '',
        email: '',
        phone: '+971 ',
        jobPosition: '',
        agenda: 'adddad'
    }
};

// DOM Elements
const stepContents = document.querySelectorAll('.step-content');
const stepIndicators = document.querySelectorAll('.step-indicator');
const stepNumbers = document.querySelectorAll('.step-number');
const stepLabels = document.querySelectorAll('.step-label');
const progressLine = document.getElementById('progressLine');
const backBtn = document.getElementById('backBtn');
const nextBtn = document.getElementById('nextBtn');

// Step 1 Elements
const option15 = document.getElementById('option15');
const option45 = document.getElementById('option45');

// Step 2 Elements
const personCards = document.querySelectorAll('.person-card');

// Step 3 Elements
const calendarDays = document.getElementById('calendarDays');
const timeSlots = document.getElementById('timeSlots');
const timezoneSelect = document.getElementById('timezoneSelect');
const prevMonthBtn = document.getElementById('prevMonth');
const nextMonthBtn = document.getElementById('nextMonth');

// Step 4 Elements
const meetingForm = document.getElementById('meetingDetailsForm');
const summaryDuration = document.getElementById('summaryDuration');
const summaryProvider = document.getElementById('summaryProvider');
const summaryDateTime = document.getElementById('summaryDateTime');
const summaryAgenda = document.getElementById('summaryAgenda');

// Step 5 Elements
const confirmationDuration = document.getElementById('confirmationDuration');
const confirmationProvider = document.getElementById('confirmationProvider');
const confirmationDateTime = document.getElementById('confirmationDateTime');
const confirmationAgenda = document.getElementById('confirmationAgenda');
const confirmationPhone = document.getElementById('confirmationPhone');
const rescheduleBtn = document.getElementById('rescheduleBtn');
const scheduleAnotherBtn = document.getElementById('scheduleAnotherBtn');

// Current month state for calendar
let currentMonth = {
    year: 2025,
    month: 11, // December (0-indexed)
    daysInMonth: 31,
    firstDay: 0 // Monday
};

// Initialize Application
document.addEventListener('DOMContentLoaded', function() {
    initializeStep1();
    initializeStep2();
    initializeStep3();
    initializeStep4();
    initializeStep5();
    updateNavigation();
    updateProgressBar();
});

// Step 1: Duration Selection
function initializeStep1() {
    option15.addEventListener('click', function() {
        option15.classList.add('selected');
        option45.classList.remove('selected');
        appState.meetingData.duration = '15 Minutes';
        
        // Regenerate time slots when duration changes if we're on step 3 or later
        if (appState.currentStep >= 3) {
            generateTimeSlots();
            // Update default time for 15 minutes
            appState.meetingData.time = '09:00 - 09:15';
            updateDateTimeSummary();
        }
    });
    
    option45.addEventListener('click', function() {
        option45.classList.add('selected');
        option15.classList.remove('selected');
        appState.meetingData.duration = '45 Minutes';
        
        // Regenerate time slots when duration changes if we're on step 3 or later
        if (appState.currentStep >= 3) {
            generateTimeSlots();
            // Update default time for 45 minutes
            appState.meetingData.time = '09:00 - 09:45';
            updateDateTimeSummary();
        }
    });
    
    // Set default
    option15.click();
}

// Step 2: Personnel Selection
function initializeStep2() {
    personCards.forEach(card => {
        card.addEventListener('click', function() {
            personCards.forEach(c => c.classList.remove('selected'));
            this.classList.add('selected');
            appState.meetingData.personnel = this.querySelector('.person-name').textContent;
        });
    });
    
    // Set default
    personCards[0].click();
}

// Function to generate time slots based on selected duration and timezone
function generateTimeSlots() {
    const is15Minutes = appState.meetingData.duration === '15 Minutes';
    const selectedTimezone = appState.meetingData.timezone;
    let timeSlotsData = [];
    
    // Business hours in Dubai time (9 AM to 6 PM)
    const dubaiBusinessHours = {
        start: 9,  // 9 AM Dubai time
        end: 18    // 6 PM Dubai time
    };
    
    // Convert Dubai business hours to selected timezone
    let localBusinessHours;
    
    switch(selectedTimezone) {
        case 'Asia/Dubai':
            // Same as Dubai time
            localBusinessHours = { start: 9, end: 18 };
            break;
        case 'Europe/Berlin':
            // Dubai is 3 hours ahead of Berlin (UTC+4 vs UTC+1)
            // So 9 AM Dubai = 6 AM Berlin, 6 PM Dubai = 3 PM Berlin
            localBusinessHours = { start: 6, end: 15 };
            break;
        case 'America/New_York':
            // Dubai is 9 hours ahead of New York (UTC+4 vs UTC-5)
            // So 9 AM Dubai = 12 AM (midnight) NY, 6 PM Dubai = 9 AM NY
            localBusinessHours = { start: 0, end: 9 };
            break;
        default:
            localBusinessHours = { start: 9, end: 18 };
    }
    
    // Adjust for 24-hour format and ensure times are within 0-23 range
    const adjustHour = (hour) => {
        if (hour < 0) return hour + 24;
        if (hour >= 24) return hour - 24;
        return hour;
    };
    
    localBusinessHours.start = adjustHour(localBusinessHours.start);
    localBusinessHours.end = adjustHour(localBusinessHours.end);
    
    // Format hour for display (convert to 12-hour format)
    const formatHour = (hour) => {
        const displayHour = hour === 0 ? 12 : (hour > 12 ? hour - 12 : hour);
        const ampm = hour < 12 ? 'AM' : 'PM';
        return { hour: displayHour, ampm };
    };
    
    if (is15Minutes) {
        // Generate 15-minute slots
        for (let hour = localBusinessHours.start; hour < localBusinessHours.end; hour++) {
            for (let quarter = 0; quarter < 4; quarter++) {
                const adjustedHour = adjustHour(hour);
                const startHour = adjustedHour.toString().padStart(2, '0');
                const startMinute = (quarter * 15).toString().padStart(2, '0');
                const endMinute = ((quarter * 15 + 15) % 60).toString().padStart(2, '0');
                const endHour = quarter === 3 ? adjustHour(hour + 1).toString().padStart(2, '0') : startHour;
                
                // Skip slots that would go past business hours
                if (quarter === 3 && adjustHour(hour + 1) > adjustHour(localBusinessHours.end)) continue;
                
                // Convert to 12-hour format for display
                const startDisplay = formatHour(adjustedHour);
                const endDisplay = formatHour(quarter === 3 ? adjustHour(hour + 1) : adjustedHour);
                
                const timeSlot = {
                    time: `${startDisplay.hour}:${startMinute} ${startDisplay.ampm} - ${endDisplay.hour}:${endMinute} ${endDisplay.ampm}`,
                    value: `${startHour}:${startMinute} - ${endHour}:${endMinute}`
                };
                timeSlotsData.push(timeSlot);
            }
        }
    } else {
        // Generate 45-minute slots (e.g., 09:00-09:45, 09:45-10:30, etc.)
        // We need to generate slots every 45 minutes
        let currentHour = localBusinessHours.start;
        let currentMinute = 0;
        
        while (true) {
            const startAdjustedHour = adjustHour(currentHour);
            const startHourStr = startAdjustedHour.toString().padStart(2, '0');
            const startMinuteStr = currentMinute.toString().padStart(2, '0');
            
            // Calculate end time (45 minutes later)
            let endHour = currentHour;
            let endMinute = currentMinute + 45;
            
            if (endMinute >= 60) {
                endHour++;
                endMinute -= 60;
            }
            
            const endAdjustedHour = adjustHour(endHour);
            const endHourStr = endAdjustedHour.toString().padStart(2, '0');
            const endMinuteStr = endMinute.toString().padStart(2, '0');
            
            // Check if end time is within business hours
            const endTimeInMinutes = (endAdjustedHour * 60 + endMinute);
            const businessEndInMinutes = (adjustHour(localBusinessHours.end) * 60);
            
            if (endTimeInMinutes > businessEndInMinutes) {
                break; // Stop if slot goes beyond business hours
            }
            
            // Convert to 12-hour format for display
            const startDisplay = formatHour(startAdjustedHour);
            const endDisplay = formatHour(endAdjustedHour);
            
            const timeSlot = {
                time: `${startDisplay.hour}:${startMinuteStr} ${startDisplay.ampm} - ${endDisplay.hour}:${endMinuteStr} ${endDisplay.ampm}`,
                value: `${startHourStr}:${startMinuteStr} - ${endHourStr}:${endMinuteStr}`
            };
            timeSlotsData.push(timeSlot);
            
            // Move to next slot (next 45-minute interval)
            // For 45-minute slots starting on the hour, next slot starts at :45
            if (currentMinute === 0) {
                currentMinute = 45;
            } else {
                // If we're at :45, move to next hour at :00
                currentHour++;
                currentMinute = 0;
            }
            
            // Check if we've reached the end of business hours
            const nextStartInMinutes = (adjustHour(currentHour) * 60 + currentMinute);
            if (nextStartInMinutes >= businessEndInMinutes) {
                break;
            }
        }
    }
    
    // Sort time slots if they cross midnight
    timeSlotsData.sort((a, b) => {
        // Extract the start time from value (first 5 characters)
        const aStart = a.value.substring(0, 5);
        const bStart = b.value.substring(0, 5);
        return aStart.localeCompare(bStart);
    });
    
    // Clear existing time slots
    timeSlots.innerHTML = '';
    
    // Create time slots grid
    timeSlotsData.forEach(slot => {
        const timeSlotDiv = document.createElement('div');
        timeSlotDiv.className = 'time-slot';
        timeSlotDiv.setAttribute('data-time', slot.value);
        timeSlotDiv.textContent = slot.time;
        
        // Set default selection (first available slot)
        const isDefault = timeSlotsData.length > 0 && slot.value === timeSlotsData[0].value;
        if (isDefault) {
            timeSlotDiv.classList.add('selected');
            // Update app state with the default time
            appState.meetingData.time = slot.time;
        }
        
        timeSlotDiv.addEventListener('click', function() {
            document.querySelectorAll('.time-slot').forEach(s => s.classList.remove('selected'));
            this.classList.add('selected');
            appState.meetingData.time = this.getAttribute('data-time');
            updateDateTimeSummary();
        });
        
        timeSlots.appendChild(timeSlotDiv);
    });
    
    // Update the time display
    updateDateTimeSummary();
}

// Function to generate calendar for a specific month
function generateCalendar(year, month) {
    // Get first day of the month (0 = Sunday, 1 = Monday, etc.)
    const firstDay = new Date(year, month, 1).getDay();
    // Get number of days in the month
    const daysInMonth = new Date(year, month + 1, 0).getDate();
    
    // Get the month name
    const monthNames = ["January", "February", "March", "April", "May", "June",
        "July", "August", "September", "October", "November", "December"];
    const monthName = monthNames[month];
    
    // Update calendar title
    document.querySelector('.calendar-title').textContent = `${monthName} ${year}`;
    
    // Generate calendar days
    const daysGrid = [];
    
    // Add empty days for the start of the month
    // Convert Sunday (0) to Monday-first week (6 if Sunday, 0 if Monday, etc.)
    const adjustedFirstDay = firstDay === 0 ? 6 : firstDay - 1;
    for (let i = 0; i < adjustedFirstDay; i++) {
        daysGrid.push('<div class="day empty"></div>');
    }
    
    // Add days of the month
    for (let day = 1; day <= daysInMonth; day++) {
        const isSelected = (day === 12 && month === 11 && year === 2025); // Default selected Dec 12, 2025
        const dayClass = isSelected ? 'day selected' : 'day';
        daysGrid.push(`<div class="${dayClass}" data-day="${day}" data-month="${month}" data-year="${year}">${day}</div>`);
    }
    
    calendarDays.innerHTML = daysGrid.join('');
    
    // Add click event listeners to days
    const dayElements = document.querySelectorAll('.day:not(.empty)');
    dayElements.forEach(day => {
        day.addEventListener('click', function() {
            dayElements.forEach(d => d.classList.remove('selected'));
            this.classList.add('selected');
            const dayNum = this.getAttribute('data-day');
            const monthNum = parseInt(this.getAttribute('data-month')) + 1; // +1 because month is 0-indexed
            const yearNum = this.getAttribute('data-year');
            
            // Get month name
            const monthNames = ["January", "February", "March", "April", "May", "June",
                "July", "August", "September", "October", "November", "December"];
            const monthName = monthNames[parseInt(this.getAttribute('data-month'))];
            
            appState.meetingData.date = `${monthName} ${dayNum}, ${yearNum}`;
            updateDateTimeSummary();
        });
    });
}

// Step 3: Date & Time Selection
function initializeStep3() {
    // Generate initial calendar for December 2025
    generateCalendar(2025, 11); // December is month 11 (0-indexed)
    
    // Set default timezone selection
    timezoneSelect.value = appState.meetingData.timezone;
    
    // Generate initial time slots
    generateTimeSlots();
    
    // Timezone selection
    timezoneSelect.addEventListener('change', function() {
        const selectedValue = this.value;
        const selectedText = this.options[this.selectedIndex].text;
        
        appState.meetingData.timezone = selectedValue;
        appState.meetingData.timezoneDisplay = selectedText;
        
        // Regenerate time slots for the new timezone
        generateTimeSlots();
        
        // Update summary display
        updateDateTimeSummary();
    });
    
    // Month navigation
    prevMonthBtn.addEventListener('click', function() {
        // Go to previous month
        currentMonth.month--;
        if (currentMonth.month < 0) {
            currentMonth.month = 11;
            currentMonth.year--;
        }
        generateCalendar(currentMonth.year, currentMonth.month);
    });
    
    nextMonthBtn.addEventListener('click', function() {
        // Go to next month
        currentMonth.month++;
        if (currentMonth.month > 11) {
            currentMonth.month = 0;
            currentMonth.year++;
        }
        generateCalendar(currentMonth.year, currentMonth.month);
    });
}

// Step 4: Meeting Details
function initializeStep4() {
    // Update summary when form changes
    const formInputs = meetingForm.querySelectorAll('input, textarea, select');
    formInputs.forEach(input => {
        input.addEventListener('input', updateFormSummary);
    });
    
    // Set UAE as default country code
    document.getElementById('countryCode').value = '+971';
    
    // Initialize form summary
    updateFormSummary();
}

// Step 5: Confirmation
function initializeStep5() {
    // Update confirmation data when step is shown
    rescheduleBtn.addEventListener('click', function() {
        goToStep(1);
    });
    
    scheduleAnotherBtn.addEventListener('click', function() {
        resetForm();
        goToStep(1);
    });
}

// Navigation Functions
function goToStep(step) {
    if (step < 1 || step > appState.totalSteps) return;
    
    // Hide all step contents
    stepContents.forEach(content => content.classList.remove('active'));
    
    // Show target step content
    document.getElementById(`step${step}-content`).classList.add('active');
    
    // Update step indicators
    stepNumbers.forEach((num, index) => {
        const stepNum = index + 1;
        num.classList.remove('active', 'completed');
        
        if (stepNum < step) {
            num.classList.add('completed');
            num.textContent = '✓';
        } else if (stepNum === step) {
            num.classList.add('active');
            num.textContent = stepNum;
        } else {
            num.textContent = stepNum;
        }
    });
    
    stepLabels.forEach((label, index) => {
        const stepNum = index + 1;
        label.classList.remove('active', 'completed');
        
        if (stepNum < step) {
            label.classList.add('completed');
        } else if (stepNum === step) {
            label.classList.add('active');
        }
    });
    
    // Update current step
    appState.currentStep = step;
    
    // Regenerate time slots if going to step 3
    if (step === 3) {
        generateTimeSlots();
    }
    
    // Update navigation buttons
    updateNavigation();
    
    // Update progress bar
    updateProgressBar();
    
    // Update summaries if going to steps 4 or 5
    if (step === 4) {
        updateStep4Summary();
    } else if (step === 5) {
        updateStep5Summary();
    }
}

function updateNavigation() {
    // Back button
    if (appState.currentStep === 1) {
        backBtn.classList.add('hidden');
    } else {
        backBtn.classList.remove('hidden');
    }
    
    // Next button
    if (appState.currentStep === appState.totalSteps) {
        nextBtn.style.display = 'none';
    } else if (appState.currentStep === 4) {
        nextBtn.style.display = 'none';
        // Create schedule button if it doesn't exist
        if (!document.querySelector('.schedule-button')) {
            const scheduleBtn = document.createElement('button');
            scheduleBtn.className = 'schedule-button';
            scheduleBtn.textContent = 'Schedule Meeting';
            scheduleBtn.addEventListener('click', submitForm);
            document.querySelector('.navigation-buttons').appendChild(scheduleBtn);
        } else {
            document.querySelector('.schedule-button').style.display = 'inline-block';
        }
    } else {
        nextBtn.style.display = 'inline-block';
        if (document.querySelector('.schedule-button')) {
            document.querySelector('.schedule-button').style.display = 'none';
        }
        nextBtn.textContent = 'Next Step';
    }
}

function updateProgressBar() {
    const progressPercentage = ((appState.currentStep - 1) / (appState.totalSteps - 1)) * 100;
    progressLine.style.width = `${progressPercentage}%`;
}

// Update Functions
function updateDateTimeSummary() {
    // The time is already in display format from generateTimeSlots
    const dateTimeStr = `${appState.meetingData.date}, ${appState.meetingData.time}`;
    
    // Update Step 4 summary
    if (summaryDateTime) {
        summaryDateTime.textContent = dateTimeStr;
    }
    
    // Update Step 5 confirmation
    if (confirmationDateTime) {
        confirmationDateTime.textContent = dateTimeStr;
    }
    
    // Update timezone display in Step 4
    const summaryLabels = document.querySelectorAll('.summary-label');
    summaryLabels.forEach(label => {
        if (label.textContent.includes('Timezone')) {
            const timezoneElement = label.nextElementSibling;
            if (timezoneElement && timezoneElement.classList.contains('summary-value')) {
                timezoneElement.textContent = appState.meetingData.timezoneDisplay;
            }
        }
    });
    
    // Update timezone display in Step 5
    const detailLabels = document.querySelectorAll('.detail-label');
    detailLabels.forEach(label => {
        if (label.textContent.includes('Timezone')) {
            const timezoneElement = label.nextElementSibling;
            if (timezoneElement && timezoneElement.classList.contains('detail-value')) {
                timezoneElement.textContent = appState.meetingData.timezoneDisplay;
            }
        }
    });
}

function updateFormSummary() {
    // Get form values
    const agenda = document.getElementById('meetingAgenda').value || 'Describe what you would like to cover.';
    const phone = document.getElementById('countryCode').value + ' ' + (document.getElementById('phoneNumber').value || '');
    
    // Update app state
    appState.meetingData.agenda = agenda || 'adddad';
    appState.meetingData.phone = phone;
    
    // Update Step 4 summary
    if (summaryAgenda) {
        summaryAgenda.textContent = agenda || 'Describe what you would like to cover.';
    }
}

function updateStep4Summary() {
    // Update duration
    if (summaryDuration) {
        summaryDuration.textContent = appState.meetingData.duration;
    }
    
    // Update provider
    if (summaryProvider) {
        summaryProvider.textContent = appState.meetingData.personnel;
    }
    
    // Update date/time
    updateDateTimeSummary();
    
    // Update agenda
    if (summaryAgenda) {
        summaryAgenda.textContent = appState.meetingData.agenda || 'Describe what you would like to cover.';
    }
}

function updateStep5Summary() {
    // Get form data
    const firstName = document.getElementById('firstName').value || '';
    const lastName = document.getElementById('lastName').value || '';
    const email = document.getElementById('email').value || '';
    const phone = document.getElementById('countryCode').value + ' ' + (document.getElementById('phoneNumber').value || '64688686');
    const jobPosition = document.getElementById('jobPosition').value || '';
    const agenda = document.getElementById('meetingAgenda').value || 'adddad';
    
    // Update confirmation data
    if (confirmationDuration) {
        confirmationDuration.textContent = appState.meetingData.duration;
    }
    
    if (confirmationProvider) {
        confirmationProvider.textContent = appState.meetingData.personnel;
    }
    
    if (confirmationAgenda) {
        confirmationAgenda.textContent = agenda;
    }
    
    if (confirmationPhone) {
        confirmationPhone.textContent = phone;
    }
    
    updateDateTimeSummary();
}

// Form Submission function - ADDED THIS
function submitForm() {
    return saveMeetingToDB();
}

// Reset Form
function resetForm() {
    // Reset duration
    option15.click();
    
    // Reset personnel
    personCards[0].click();
    
    // Reset timezone to default
    if (timezoneSelect) {
        timezoneSelect.value = 'Asia/Dubai';
        appState.meetingData.timezone = 'Asia/Dubai';
        appState.meetingData.timezoneDisplay = 'Asia / Dubai';
    }
    
    // Reset form
    meetingForm.reset();
    document.getElementById('countryCode').value = '+971';
    document.getElementById('meetingAgenda').value = '';
    
    // Reset calendar to December 2025
    currentMonth = {
        year: 2025,
        month: 11,
        daysInMonth: 31,
        firstDay: 0
    };
    
    // Reset app state
    appState.meetingData = {
        duration: '15 Minutes',
        personnel: 'Karel Zeman',
        date: 'December 12, 2025',
        time: '09:00 - 09:15',
        timezone: 'Asia/Dubai',
        timezoneDisplay: 'Asia / Dubai',
        firstName: '',
        lastName: '',
        email: '',
        phone: '+971 ',
        jobPosition: '',
        agenda: 'adddad'
    };
    
    // Regenerate calendar
    if (appState.currentStep === 3 || document.getElementById('step3-content').classList.contains('active')) {
        generateCalendar(2025, 11);
    }
}

// Event Listeners for Navigation
backBtn.addEventListener('click', function() {
    goToStep(appState.currentStep - 1);
});

nextBtn.addEventListener('click', function() {
    if (appState.currentStep < appState.totalSteps) {
        // Validate current step if needed
        if (appState.currentStep === 4) {
            if (!submitForm()) return;
        }
        goToStep(appState.currentStep + 1);
    }
});

// Step indicator click to navigate
stepIndicators.forEach(indicator => {
    indicator.addEventListener('click', function() {
        const step = parseInt(this.getAttribute('data-step'));
        if (step < appState.currentStep) {
            goToStep(step);
        }
    });
});

// =================== DATABASE SUBMISSION ===================

// Function to save meeting to database
async function saveMeetingToDB() {
    // Get all form data
    const meetingData = {
        duration: appState.meetingData.duration,
        personnel: appState.meetingData.personnel,
        meeting_date: formatDateForDB(appState.meetingData.date),
        start_time: appState.meetingData.time.split(' - ')[0],
        end_time: appState.meetingData.time.split(' - ')[1],
        timezone: appState.meetingData.timezone,
        timezone_display: appState.meetingData.timezoneDisplay,
        first_name: document.getElementById('firstName').value.trim(),
        last_name: document.getElementById('lastName').value.trim(),
        email: document.getElementById('email').value.trim(),
        country_code: document.getElementById('countryCode').value,
        phone_number: document.getElementById('phoneNumber').value.trim(),
        job_position: document.getElementById('jobPosition').value.trim(),
        agenda: document.getElementById('meetingAgenda').value.trim() || 'No agenda provided'
    };

    // Validate required fields
    if (!meetingData.first_name || !meetingData.last_name || !meetingData.email || 
        !meetingData.phone_number || !meetingData.job_position) {
        alert('Please fill in all required fields marked with *');
        return false;
    }

    // Email validation
    const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    if (!emailRegex.test(meetingData.email)) {
        alert('Please enter a valid email address');
        return false;
    }

    try {
        // Show loading state
        const scheduleBtn = document.querySelector('.schedule-button') || nextBtn;
        const originalText = scheduleBtn.textContent;
        scheduleBtn.disabled = true;
        scheduleBtn.textContent = 'Saving...';

        // Send data to server
        const response = await fetch('/book-meeting', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            },
            body: JSON.stringify(meetingData)
        });

        const result = await response.json();

        if (result.success) {
            // Update confirmation page with reference number
            if (document.querySelector('.reference-number')) {
                document.querySelector('.reference-number').textContent = result.ref;
            }
            
            // Update confirmation details
            if (confirmationAgenda) {
                confirmationAgenda.textContent = meetingData.agenda;
            }
            
            if (confirmationPhone) {
                confirmationPhone.textContent = meetingData.country_code + ' ' + meetingData.phone_number;
            }
            
            // Store reference in app state
            appState.meetingData.referenceNumber = result.ref;
            
            // Go to confirmation step
            goToStep(5);
            
            return true;
        } else {
            alert('Error: ' + (result.message || 'Failed to save meeting'));
            return false;
        }
    } catch (error) {
        console.error('Error saving meeting:', error);
        alert('Network error. Please check your connection and try again.');
        return false;
    } finally {
        // Reset button state
        const scheduleBtn = document.querySelector('.schedule-button') || nextBtn;
        scheduleBtn.disabled = false;
        scheduleBtn.textContent = 'Schedule Meeting';
    }
}

// Helper function to format date for database
function formatDateForDB(dateString) {
    // Convert "December 12, 2025" to "2025-12-12"
    const months = {
        'January': '01', 'February': '02', 'March': '03', 'April': '04',
        'May': '05', 'June': '06', 'July': '07', 'August': '08',
        'September': '09', 'October': '10', 'November': '11', 'December': '12'
    };
    
    const parts = dateString.split(' ');
    if (parts.length === 3) {
        const month = months[parts[0]];
        const day = parts[1].replace(',', '').padStart(2, '0');
        const year = parts[2];
        return `${year}-${month}-${day}`;
    }
    
    // Fallback: try to parse as Date object
    const date = new Date(dateString);
    if (!isNaN(date.getTime())) {
        return date.toISOString().split('T')[0];
    }
    
    return dateString; // Return as-is if parsing fails
}
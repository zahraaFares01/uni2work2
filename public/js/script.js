document.addEventListener('DOMContentLoaded', function() {
  // Mobile Navigation Toggle
  const hamburger = document.querySelector('.hamburger');
  const navLinks = document.querySelector('.nav-links');
  
  if (hamburger && navLinks) {
    hamburger.addEventListener('click', function() {
      this.classList.toggle('active');
      navLinks.classList.toggle('active');
    });
  }

  // Dashboard Sidebar Toggle
  const dashboardHamburger = document.createElement('div');
  dashboardHamburger.className = 'hamburger dashboard-toggle';
  dashboardHamburger.innerHTML = `
    <span></span>
    <span></span>
    <span></span>
  `;
  
  const dashboardContainer = document.querySelector('.dashboard-container');
  const dashboardSidebar = document.querySelector('.dashboard-sidebar');
  
  if (dashboardContainer && dashboardSidebar) {
    dashboardContainer.insertBefore(dashboardHamburger, dashboardSidebar);
    
    dashboardHamburger.addEventListener('click', function() {
      this.classList.toggle('active');
      dashboardSidebar.classList.toggle('active');
    });
  }

  // Profile Sidebar Toggle
  const profileHamburger = document.createElement('div');
  profileHamburger.className = 'hamburger profile-toggle';
  profileHamburger.innerHTML = `
    <span></span>
    <span></span>
    <span></span>
  `;
  
  const profileContainer = document.querySelector('.profile-builder-container');
  const profileSidebar = document.querySelector('.profile-sidebar');
  
  if (profileContainer && profileSidebar) {
    profileContainer.insertBefore(profileHamburger, profileSidebar);
    
    profileHamburger.addEventListener('click', function() {
      this.classList.toggle('active');
      profileSidebar.classList.toggle('active');
    });
  }

  // Jobs Sidebar Toggle
  const jobsHamburger = document.createElement('div');
  jobsHamburger.className = 'hamburger jobs-toggle';
  jobsHamburger.innerHTML = `
    <span></span>
    <span></span>
    <span></span>
  `;
  
  const jobsContainer = document.querySelector('.jobs-container');
  const jobsSidebar = document.querySelector('.jobs-sidebar');
  
  if (jobsContainer && jobsSidebar) {
    jobsContainer.insertBefore(jobsHamburger, jobsSidebar);
    
    jobsHamburger.addEventListener('click', function() {
      this.classList.toggle('active');
      jobsSidebar.classList.toggle('active');
    });
  }

  // Employer Sidebar Toggle
  const employerHamburger = document.createElement('div');
  employerHamburger.className = 'hamburger employer-toggle';
  employerHamburger.innerHTML = `
    <span></span>
    <span></span>
    <span></span>
  `;
  
  const employerContainer = document.querySelector('.employer-dashboard-container');
  const employerSidebar = document.querySelector('.employer-sidebar');
  
  if (employerContainer && employerSidebar) {
    employerContainer.insertBefore(employerHamburger, employerSidebar);
    
    employerHamburger.addEventListener('click', function() {
      this.classList.toggle('active');
      employerSidebar.classList.toggle('active');
    });
  }

  // Admin Sidebar Toggle
  const adminHamburger = document.createElement('div');
  adminHamburger.className = 'hamburger admin-toggle';
  adminHamburger.innerHTML = `
    <span></span>
    <span></span>
    <span></span>
  `;
  
  const adminContainer = document.querySelector('.admin-dashboard-container');
  const adminSidebar = document.querySelector('.admin-sidebar');
  
  if (adminContainer && adminSidebar) {
    adminContainer.insertBefore(adminHamburger, adminSidebar);
    
    adminHamburger.addEventListener('click', function() {
      this.classList.toggle('active');
      adminSidebar.classList.toggle('active');
    });
  }

  // Testimonial Slider
  const testimonials = document.querySelectorAll('.testimonial');
  const dots = document.querySelectorAll('.dot');
  const prevBtn = document.querySelector('.slider-controls button:first-child');
  const nextBtn = document.querySelector('.slider-controls button:last-child');
  let currentTestimonial = 0;

  function showTestimonial(index) {
    testimonials.forEach(testimonial => testimonial.classList.remove('active'));
    dots.forEach(dot => dot.classList.remove('active'));
    
    testimonials[index].classList.add('active');
    dots[index].classList.add('active');
    currentTestimonial = index;
  }

  if (testimonials.length > 0 && dots.length > 0 && prevBtn && nextBtn) {
    dots.forEach((dot, index) => {
      dot.addEventListener('click', () => showTestimonial(index));
    });

    prevBtn.addEventListener('click', () => {
      currentTestimonial = (currentTestimonial - 1 + testimonials.length) % testimonials.length;
      showTestimonial(currentTestimonial);
    });

    nextBtn.addEventListener('click', () => {
      currentTestimonial = (currentTestimonial + 1) % testimonials.length;
      showTestimonial(currentTestimonial);
    });

    // Auto-rotate testimonials
    setInterval(() => {
      currentTestimonial = (currentTestimonial + 1) % testimonials.length;
      showTestimonial(currentTestimonial);
    }, 5000);
  }

  // Password Strength Checker
  const passwordInput = document.getElementById('password');
  const strengthBar = document.querySelector('.strength-bar .progress');
  const strengthText = document.querySelector('.strength-text');
  const requirements = document.querySelectorAll('.password-requirements li');

  if (passwordInput && strengthBar && strengthText && requirements.length > 0) {
    passwordInput.addEventListener('input', function() {
      const password = this.value;
      let strength = 0;
      
      // Check length
      if (password.length >= 8) {
        strength += 25;
        requirements[0].classList.add('met');
      } else {
        requirements[0].classList.remove('met');
      }
      
      // Check uppercase
      if (/[A-Z]/.test(password)) {
        strength += 25;
        requirements[1].classList.add('met');
      } else {
        requirements[1].classList.remove('met');
      }
      
      // Check numbers
      if (/[0-9]/.test(password)) {
        strength += 25;
        requirements[2].classList.add('met');
      } else {
        requirements[2].classList.remove('met');
      }
      
      // Check special characters
      if (/[^A-Za-z0-9]/.test(password)) {
        strength += 25;
        requirements[3].classList.add('met');
      } else {
        requirements[3].classList.remove('met');
      }
      
      // Update strength bar
      strengthBar.style.width = strength + '%';
      
      // Update strength text
      if (strength < 50) {
        strengthBar.style.backgroundColor = '#dc3545';
        strengthText.textContent = 'Weak';
      } else if (strength < 75) {
        strengthBar.style.backgroundColor = '#ffc107';
        strengthText.textContent = 'Moderate';
      } else {
        strengthBar.style.backgroundColor = '#28a745';
        strengthText.textContent = 'Strong';
      }
    });
  }

  // Toggle Password Visibility
  const togglePassword = document.querySelector('.toggle-password');
  if (togglePassword && passwordInput) {
    togglePassword.addEventListener('click', function() {
      const type = passwordInput.getAttribute('type') === 'password' ? 'text' : 'password';
      passwordInput.setAttribute('type', type);
      this.classList.toggle('fa-eye');
      this.classList.toggle('fa-eye-slash');
    });
  }

  // Profile Section Navigation
  const profileNavLinks = document.querySelectorAll('.profile-navigation a');
  const profileSections = document.querySelectorAll('.profile-section');

  if (profileNavLinks.length > 0 && profileSections.length > 0) {
    profileNavLinks.forEach(link => {
      link.addEventListener('click', function(e) {
        e.preventDefault();
        
        // Remove active class from all links and sections
        profileNavLinks.forEach(navLink => navLink.classList.remove('active'));
        profileSections.forEach(section => section.classList.remove('active'));
        
        // Add active class to clicked link
        this.classList.add('active');
        
        // Show corresponding section
        const target = this.getAttribute('href').substring(1);
        document.getElementById(target).classList.add('active');
      });
    });
  }

  // File Upload Preview
  const fileUploads = document.querySelectorAll('.file-upload input[type="file"]');
  
  fileUploads.forEach(upload => {
    upload.addEventListener('change', function() {
      const fileName = this.files[0] ? this.files[0].name : 'No file selected';
      const fileNameSpan = this.parentElement.querySelector('.file-name');
      if (fileNameSpan) {
        fileNameSpan.textContent = fileName;
      }
    });
  });

  // Job Application Modal
  const applyNowBtn = document.getElementById('applyNowBtn');
  const applicationModal = document.getElementById('applicationModal');
  const modalClose = document.querySelector('.modal-close');
  const prevStepBtn = document.getElementById('prevStepBtn');
  const nextStepBtn = document.getElementById('nextStepBtn');
  const submitApplicationBtn = document.getElementById('submitApplicationBtn');
  const applicationSteps = document.querySelectorAll('.application-step');
  const progressSteps = document.querySelectorAll('.progress-step');
  let currentStep = 0;

  function showStep(stepIndex) {
    applicationSteps.forEach(step => step.classList.remove('active'));
    progressSteps.forEach(step => step.classList.remove('active'));
    
    applicationSteps[stepIndex].classList.add('active');
    progressSteps[stepIndex].classList.add('active');
    currentStep = stepIndex;
    
    // Update button visibility
    prevStepBtn.disabled = stepIndex === 0;
    nextStepBtn.style.display = stepIndex === applicationSteps.length - 1 ? 'none' : 'block';
    submitApplicationBtn.style.display = stepIndex === applicationSteps.length - 1 ? 'block' : 'none';
  }

  if (applyNowBtn && applicationModal) {
    applyNowBtn.addEventListener('click', function() {
      applicationModal.classList.add('active');
      showStep(0);
    });
  }

  if (modalClose) {
    modalClose.addEventListener('click', function() {
      applicationModal.classList.remove('active');
    });
  }

  if (prevStepBtn) {
    prevStepBtn.addEventListener('click', function() {
      if (currentStep > 0) {
        showStep(currentStep - 1);
      }
    });
  }

  if (nextStepBtn) {
    nextStepBtn.addEventListener('click', function() {
      if (currentStep < applicationSteps.length - 1) {
        showStep(currentStep + 1);
      }
    });
  }

  // Close modal when clicking outside
  if (applicationModal) {
    applicationModal.addEventListener('click', function(e) {
      if (e.target === this) {
        this.classList.remove('active');
      }
    });
  }

  // Circular Progress Indicators
  const circularProgresses = document.querySelectorAll('.circular-progress');
  
  circularProgresses.forEach(progress => {
    const progressValue = progress.getAttribute('data-progress');
    const progressDeg = (progressValue / 100) * 360;
    progress.style.background = `conic-gradient(var(--primary-color) ${progressDeg}deg, var(--light-gray) ${progressDeg}deg)`;
  });

  // Save Job Button
  const saveJobBtn = document.querySelector('.save-job');
  if (saveJobBtn) {
    saveJobBtn.addEventListener('click', function() {
      this.classList.toggle('active');
    });
  }

  // Skill Tag Input
  const skillInput = document.querySelector('.skills-filter input');
  const selectedSkillsContainer = document.querySelector('.selected-skills');
  const skillSuggestionsContainer = document.querySelector('.skill-suggestions');

  if (skillInput && selectedSkillsContainer && skillSuggestionsContainer) {
    const allSkills = ['HTML', 'CSS', 'JavaScript', 'React', 'Node.js', 'Python', 'Java', 'PHP', 'SQL', 'Git'];
    
    // Populate skill suggestions
    allSkills.forEach(skill => {
      const suggestion = document.createElement('span');
      suggestion.className = 'suggestion';
      suggestion.textContent = skill;
      suggestion.addEventListener('click', function() {
        addSkillTag(skill);
        this.remove();
      });
      skillSuggestionsContainer.appendChild(suggestion);
    });
    
    skillInput.addEventListener('keydown', function(e) {
      if (e.key === 'Enter' && this.value.trim() !== '') {
        e.preventDefault();
        addSkillTag(this.value.trim());
        this.value = '';
      }
    });
    
    function addSkillTag(skill) {
      const tag = document.createElement('span');
      tag.className = 'skill-tag';
      tag.innerHTML = `${skill} <i class="fas fa-times"></i>`;
      
      const removeBtn = tag.querySelector('i');
      removeBtn.addEventListener('click', function() {
        tag.remove();
        
        // Add back to suggestions if it's a predefined skill
        if (allSkills.includes(skill)) {
          const suggestion = document.createElement('span');
          suggestion.className = 'suggestion';
          suggestion.textContent = skill;
          suggestion.addEventListener('click', function() {
            addSkillTag(skill);
            this.remove();
          });
          skillSuggestionsContainer.appendChild(suggestion);
        }
      });
      
      selectedSkillsContainer.appendChild(tag);
      
      // Remove from suggestions if it's a predefined skill
      if (allSkills.includes(skill)) {
        const suggestions = skillSuggestionsContainer.querySelectorAll('.suggestion');
        suggestions.forEach(suggestion => {
          if (suggestion.textContent === skill) {
            suggestion.remove();
          }
        });
      }
    }
  }

  // Range Slider
  const rangeSlider = document.querySelector('input[type="range"]');
  const rangeValue = document.querySelector('.range-values');

  if (rangeSlider && rangeValue) {
    rangeSlider.addEventListener('input', function() {
      rangeValue.textContent = `$${this.value} - $${this.max}`;
    });
  }

  // Job Filters
  const statusFilter = document.getElementById('statusFilter');
  const sortApplications = document.getElementById('sortApplications');
  const timeframeFilter = document.getElementById('timeframeFilter');
  const resetFiltersBtn = document.getElementById('resetFiltersBtn');
  const applicationCards = document.querySelectorAll('.application-card');

  if (statusFilter && sortApplications && timeframeFilter && resetFiltersBtn && applicationCards.length > 0) {
    function filterApplications() {
      const statusValue = statusFilter.value;
      const sortValue = sortApplications.value;
      const timeframeValue = timeframeFilter.value;
      
      applicationCards.forEach(card => {
        const cardStatus = card.classList.contains(statusValue) || statusValue === 'all';
        card.style.display = cardStatus ? 'block' : 'none';
      });
      
      // Here you would implement sorting logic based on sortValue
      // This is a simplified example
      console.log(`Filtered by status: ${statusValue}, sorted by: ${sortValue}, timeframe: ${timeframeValue}`);
    }
    
    statusFilter.addEventListener('change', filterApplications);
    sortApplications.addEventListener('change', filterApplications);
    timeframeFilter.addEventListener('change', filterApplications);
    
    resetFiltersBtn.addEventListener('click', function() {
      statusFilter.value = 'all';
      sortApplications.value = 'newest';
      timeframeFilter.value = 'all';
      filterApplications();
    });
  }

  // Course Progress Indicators (small)
  const smallCircularProgresses = document.querySelectorAll('.circular-progress-sm');
  
  smallCircularProgresses.forEach(progress => {
    const progressValue = progress.getAttribute('data-progress');
    const progressDeg = (progressValue / 100) * 360;
    progress.style.background = `conic-gradient(var(--primary-color) ${progressDeg}deg, var(--light-gray) ${progressDeg}deg)`;
  });

  // Course Filtering
  const courseFilter = document.getElementById('courseFilter');
  const courseSort = document.getElementById('courseSort');
  const skillAreaFilter = document.getElementById('skillAreaFilter');
  const courseCards = document.querySelectorAll('.course-card');

  if (courseFilter && courseSort && skillAreaFilter && courseCards.length > 0) {
    function filterCourses() {
      const filterValue = courseFilter.value;
      const sortValue = courseSort.value;
      const skillValue = skillAreaFilter.value;
      
      courseCards.forEach(card => {
        const matchesFilter = filterValue === 'all' || 
                             (filterValue === 'recommended' && card.querySelector('.course-badge:not(.completed)')) ||
                             (filterValue === 'in-progress' && card.querySelector('.course-progress-indicator')) ||
                             (filterValue === 'completed' && card.querySelector('.course-badge.completed'));
        
        // This is a simplified example - in a real app you would check the skill area
        const matchesSkill = skillValue === 'all';
        
        card.style.display = matchesFilter && matchesSkill ? 'block' : 'none';
      });
      
      // Here you would implement sorting logic based on sortValue
      console.log(`Filtered by: ${filterValue}, sorted by: ${sortValue}, skill area: ${skillValue}`);
    }
    
    courseFilter.addEventListener('change', filterCourses);
    courseSort.addEventListener('change', filterCourses);
    skillAreaFilter.addEventListener('change', filterCourses);
  }

  // Initialize tooltips (only once)
  const tooltipElements = document.querySelectorAll('[data-tooltip]');
  tooltipElements.forEach(element => {
    element.addEventListener('mouseenter', function() {
      const tooltip = document.createElement('div');
      tooltip.className = 'tooltip';
      tooltip.textContent = this.getAttribute('data-tooltip');
      document.body.appendChild(tooltip);
      
      const rect = this.getBoundingClientRect();
      tooltip.style.left = `${rect.left + rect.width / 2 - tooltip.offsetWidth / 2}px`;
      tooltip.style.top = `${rect.top - tooltip.offsetHeight - 5}px`;
      
      this.addEventListener('mouseleave', function() {
        tooltip.remove();
      });
    });
  });

  // Initialize popovers (only once)
  const popoverElements = document.querySelectorAll('[data-popover]');
  popoverElements.forEach(element => {
    element.addEventListener('click', function(e) {
      e.preventDefault();
      
      // Close any existing popovers
      document.querySelectorAll('.popover').forEach(popover => {
        popover.remove();
      });
      
      const popover = document.createElement('div');
      popover.className = 'popover';
      popover.innerHTML = this.getAttribute('data-popover');
      document.body.appendChild(popover);
      
      const rect = this.getBoundingClientRect();
      popover.style.left = `${rect.left + rect.width / 2 - popover.offsetWidth / 2}px`;
      popover.style.top = `${rect.bottom + 5}px`;
      
      // Close popover when clicking outside
      setTimeout(() => {
        document.addEventListener('click', function closePopover() {
          popover.remove();
          document.removeEventListener('click', closePopover);
        });
      }, 100);
    });
  });

  // Initialize dropdown menus (only once)
  const dropdownMenus = document.querySelectorAll('.dropdown-menu');
  dropdownMenus.forEach(menu => {
    const toggle = menu.previousElementSibling;
    
    if (toggle) {
      toggle.addEventListener('click', function(e) {
        e.stopPropagation();
        menu.classList.toggle('show');
      });
    }
  });

  // Close dropdowns when clicking outside
  document.addEventListener('click', function() {
    dropdownMenus.forEach(menu => {
      menu.classList.remove('show');
    });
  });

  // Prevent dropdown from closing when clicking inside
  dropdownMenus.forEach(menu => {
    menu.addEventListener('click', function(e) {
      e.stopPropagation();
    });
  });

  // Initialize modals (only once)
  const modalElements = document.querySelectorAll('.modal');
  modalElements.forEach(modal => {
    const triggers = document.querySelectorAll(`[data-modal="${modal.id}"]`);
    
    triggers.forEach(trigger => {
      trigger.addEventListener('click', function() {
        modal.classList.add('active');
      });
    });
    
    const closeButtons = modal.querySelectorAll('.modal-close');
    closeButtons.forEach(button => {
      button.addEventListener('click', function() {
        modal.classList.remove('active');
      });
    });
    
    modal.addEventListener('click', function(e) {
      if (e.target === this) {
        this.classList.remove('active');
      }
    });
  });

  // Initialize alerts (only once)
  const alertElements = document.querySelectorAll('.alert');
  alertElements.forEach(alert => {
    const closeButton = alert.querySelector('.alert-close');
    
    if (closeButton) {
      closeButton.addEventListener('click', function() {
        alert.remove();
      });
    }
  });

  // Initialize toasts (only once)
  const toastElements = document.querySelectorAll('.toast');
  toastElements.forEach(toast => {
    const closeButton = toast.querySelector('.toast-close');
    
    if (closeButton) {
      closeButton.addEventListener('click', function() {
        toast.remove();
      });
    }
    
    // Auto-dismiss after 5 seconds
    setTimeout(() => {
      toast.remove();
    }, 5000);
  });

  // Initialize all tabs
  const tabGroups = document.querySelectorAll('.tabs');
  tabGroups.forEach(group => {
    const tabs = group.querySelectorAll('.tab');
    const tabContents = group.querySelectorAll('.tab-content');
    
    function showTab(index) {
      tabs.forEach(tab => tab.classList.remove('active'));
      tabContents.forEach(content => content.classList.remove('active'));
      
      tabs[index].classList.add('active');
      tabContents[index].classList.add('active');
    }
    
    tabs.forEach((tab, index) => {
      tab.addEventListener('click', () => showTab(index));
    });
    
    showTab(0);
  });

  // Initialize all accordions
  const accordions = document.querySelectorAll('.accordion');
  accordions.forEach(accordion => {
    const items = accordion.querySelectorAll('.accordion-item');
    
    items.forEach(item => {
      const header = item.querySelector('.accordion-header');
      const content = item.querySelector('.accordion-content');
      
      header.addEventListener('click', () => {
        const isActive = item.classList.contains('active');
        
        // Close all items
        items.forEach(i => {
          i.classList.remove('active');
          i.querySelector('.accordion-content').style.maxHeight = null;
        });
        
        // Open current item if it wasn't active
        if (!isActive) {
          item.classList.add('active');
          content.style.maxHeight = content.scrollHeight + 'px';
        }
      });
    });
  });

  // Initialize all carousels
  const carousels = document.querySelectorAll('.carousel');
  carousels.forEach(carousel => {
    const items = carousel.querySelectorAll('.carousel-item');
    let currentIndex = 0;
    
    function showItem(index) {
      items.forEach((item, i) => {
        item.classList.toggle('active', i === index);
      });
    }
    
    const prevButton = carousel.querySelector('.carousel-prev');
    const nextButton = carousel.querySelector('.carousel-next');
    
    if (prevButton) {
      prevButton.addEventListener('click', () => {
        currentIndex = (currentIndex - 1 + items.length) % items.length;
        showItem(currentIndex);
      });
    }
    
    if (nextButton) {
      nextButton.addEventListener('click', () => {
        currentIndex = (currentIndex + 1) % items.length;
        showItem(currentIndex);
      });
    }
    
    // Auto-rotate carousel
    setInterval(() => {
      currentIndex = (currentIndex + 1) % items.length;
      showItem(currentIndex);
    }, 5000);
    
    showItem(currentIndex);
  });

  // Smooth scrolling for anchor links
  document.querySelectorAll('a[href^="#"]').forEach(anchor => {
    anchor.addEventListener('click', function(e) {
      e.preventDefault();
      
      const targetId = this.getAttribute('href');
      const targetElement = document.querySelector(targetId);
      
      if (targetElement) {
        window.scrollTo({
          top: targetElement.offsetTop - 70, // Adjust for fixed header
          behavior: 'smooth'
        });
      }
    });
  });

  // Back to top button
  const backToTopButton = document.createElement('button');
  backToTopButton.className = 'back-to-top';
  backToTopButton.innerHTML = '<i class="fas fa-arrow-up"></i>';
  document.body.appendChild(backToTopButton);
  
  backToTopButton.addEventListener('click', function() {
    window.scrollTo({
      top: 0,
      behavior: 'smooth'
    });
  });
  
  window.addEventListener('scroll', function() {
    if (window.pageYOffset > 300) {
      backToTopButton.classList.add('show');
    } else {
      backToTopButton.classList.remove('show');
    }
  });

  // Initialize all date pickers
  const dateInputs = document.querySelectorAll('input[type="date"]');
  dateInputs.forEach(input => {
    if (!input.value) {
      const today = new Date().toISOString().split('T')[0];
      input.value = today;
    }
  });

  // Initialize all select dropdowns
  const selectElements = document.querySelectorAll('select');
  selectElements.forEach(select => {
    select.addEventListener('change', function() {
      this.style.color = '#333'; // Change color when a value is selected
    });
    
    // Set initial color based on selected value
    if (select.value === '') {
      select.style.color = '#999';
    } else {
      select.style.color = '#333';
    }
  });

  // Initialize all range sliders
  const rangeSliders = document.querySelectorAll('input[type="range"]');
  rangeSliders.forEach(slider => {
    const output = document.createElement('output');
    output.className = 'range-value';
    output.textContent = slider.value;
    slider.parentNode.insertBefore(output, slider.nextSibling);
    
    slider.addEventListener('input', function() {
      output.textContent = this.value;
    });
  });

  // Initialize all checkboxes and radios
  const customCheckboxes = document.querySelectorAll('.checkbox-label input[type="checkbox"], .checkbox-label input[type="radio"]');
  customCheckboxes.forEach(checkbox => {
    const label = checkbox.closest('.checkbox-label');
    
    if (checkbox.checked) {
      label.classList.add('checked');
    }
    
    checkbox.addEventListener('change', function() {
      if (this.type === 'radio') {
        document.querySelectorAll(`.checkbox-label input[type="radio"][name="${this.name}"]`).forEach(radio => {
          radio.closest('.checkbox-label').classList.remove('checked');
        });
      }
      
      if (this.checked) {
        label.classList.add('checked');
      } else {
        label.classList.remove('checked');
      }
    });
  });

  // Initialize all file inputs
  const fileInputs = document.querySelectorAll('input[type="file"]');
  fileInputs.forEach(input => {
    const label = input.nextElementSibling;
    const fileName = input.parentNode.querySelector('.file-name');
    
    input.addEventListener('change', function() {
      if (this.files.length > 0) {
        if (fileName) {
          fileName.textContent = this.files[0].name;
        }
        
        if (label) {
          label.classList.add('file-selected');
        }
      } else {
        if (fileName) {
          fileName.textContent = 'No file selected';
        }
        
        if (label) {
          label.classList.remove('file-selected');
        }
      }
    });
  });

  // Initialize all rich text editors
  const textareas = document.querySelectorAll('textarea');
  textareas.forEach(textarea => {
    // This is a placeholder for rich text editor initialization
    // In a real app, you would use a library like TinyMCE or CKEditor
    textarea.style.minHeight = '100px';
  });

  // Initialize all progress bars
  const progressBars = document.querySelectorAll('.progress-bar .progress');
  progressBars.forEach(bar => {
    const width = bar.style.width || '0%';
    bar.style.width = '0%';
    
    setTimeout(() => {
      bar.style.width = width;
    }, 100);
  });

  // Initialize all counters
  const counters = document.querySelectorAll('.counter');
  counters.forEach(counter => {
    const target = parseInt(counter.getAttribute('data-target'));
    const duration = parseInt(counter.getAttribute('data-duration')) || 2000;
    const start = 0;
    const increment = target / (duration / 16);
    
    let current = start;
    const updateCounter = () => {
      current += increment;
      counter.textContent = Math.floor(current);
      
      if (current < target) {
        requestAnimationFrame(updateCounter);
      } else {
        counter.textContent = target;
      }
    };
    
    updateCounter();
  });
});
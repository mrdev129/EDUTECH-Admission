/**
 * EDUTECH Hero Slider Script
 * Handles Background Image Transitions, Dynamic Titles, 
 * and Conditional Button Visibility.
 */
document.addEventListener('DOMContentLoaded', function() {
    // 1. Configuration: Titles for each slide
    const titles = [
        "PROVEN ADMISSION CONSULTANCY",
        "PREMIER MEDICAL ADMISSIONS",
        "TOP ENGINEERING COLLEGES",
        "EXPERT MANAGEMENT GUIDANCE"
    ];

    // 2. Select DOM Elements
    const slides = document.querySelectorAll('.slide');
    const titleElement = document.getElementById('slidingTitle');
    const exploreBtn = document.getElementById('exploreBtn');
    
    let currentIndex = 0;

    // 3. Validation
    if (slides.length > 0 && titleElement) {
        
        // Ensure the title has a smooth transition property
        titleElement.style.transition = "opacity 0.5s ease-in-out";

        // Initial setup for Explore Button visibility (hidden on Slide 1)
        if (exploreBtn) {
            exploreBtn.style.display = "none";
            exploreBtn.style.transition = "opacity 0.5s ease-in-out";
        }

        // 4. Main Slider Interval
        setInterval(() => {
            // --- Step A: Update Background Slides ---
            slides[currentIndex].classList.remove('active');
            
            // Move to next index (loops back to 0)
            currentIndex = (currentIndex + 1) % slides.length;
            
            slides[currentIndex].classList.add('active');

            // --- Step B: Update H1 Text with Fade Effect ---
            titleElement.style.opacity = 0;
            
            setTimeout(() => {
                titleElement.innerText = titles[currentIndex];
                titleElement.style.opacity = 1;
            }, 500); // Wait for fade-out before changing text

            // --- Step C: Update Explore Button Visibility ---
            if (exploreBtn) {
                // Show button for Slides 2, 3, and 4 (Indices 1, 2, 3)
                if (currentIndex > 0) {
                    exploreBtn.style.display = "inline-flex";
                    // Brief timeout to allow opacity transition if desired
                    setTimeout(() => { exploreBtn.style.opacity = 1; }, 50);
                } else {
                    exploreBtn.style.opacity = 0;
                    // Wait for fade-out before setting display to none
                    setTimeout(() => { 
                        if(currentIndex === 0) exploreBtn.style.display = "none"; 
                    }, 500);
                }
            }

        }, 2000); // 2 Seconds Interval

        console.log("EDUTECH Hero Slider: Initialized Successfully.");
    } else {
        console.error("EDUTECH Hero Slider: Missing elements. Check for .slide class and #slidingTitle ID.");
    }
});
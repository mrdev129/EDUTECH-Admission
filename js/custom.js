// aos animation
 AOS.init();

// top scrool img small
    $(document).ready(function(){

    $(window).scroll(function(){

        if($(this).scrollTop() > 50){
            $('#img').addClass('scrolled');
        } else {
            $('#img').removeClass('scrolled');
        }

    });

});

// top scrool img small
 $(document).ready(function(){

    $(window).scroll(function(){

        if($(this).scrollTop() > 50){
            $('.imgg').addClass('scrolledd');
        } else {
            $('.imgg').removeClass('scrolledd');
        }

    });

});

// Mobile menu toggle
    const toggle = document.getElementById('navToggle');
    const mobileMenu = document.getElementById('mobileMenu');
    toggle.addEventListener('click', () => {
      const open = mobileMenu.style.display === 'block';
      mobileMenu.style.display = open ? 'none' : 'block';
      toggle.textContent = open ? '☰' : '✕';
    });

// pdf download all screen
    
    document.getElementById("downloadBtn").addEventListener("click", function () {
      const link = document.createElement("a");
      link.href = "srmist-scholarship-categories-2023.pdf";        // PDF file path
      link.download = "my-file.pdf"; // Downloaded file name
      document.body.appendChild(link);
      link.click();
      document.body.removeChild(link);
    });
   
    document.getElementById("downloadBtnn").addEventListener("click", function () {
      const link = document.createElement("a");
      link.href = "srm-hostels-booking-schedule-boys-1st-year-btech-m_260219_165044.pdf";        // PDF file path
      link.download = "my-file.pdf"; // Downloaded file name
      document.body.appendChild(link);
      link.click();
      document.body.removeChild(link);
    });

    // document.getElementById("downloadBtnnn").addEventListener("click", function () {
    //   const link = document.createElement("a");
    //   link.href = "srm-hostels-booking-schedule-boys-1st-year-btech-m_260219_165044.pdf";        // PDF file path
    //   link.download = "my-file.pdf"; // Downloaded file name
    //   document.body.appendChild(link);
    //   link.click();
    //   document.body.removeChild(link);
    // });

    // document.getElementById("downloadBtnnnn").addEventListener("click", function () {
    //   const link = document.createElement("a");
    //   link.href = "srm-hostels-booking-schedule-boys-1st-year-btech-m_260219_165044.pdf";        // PDF file path
    //   link.download = "my-file.pdf"; // Downloaded file name
    //   document.body.appendChild(link);
    //   link.click();
    //   document.body.removeChild(link);
    // });



// enquiryForm
   
    document.getElementById('enquiryForm').addEventListener('submit', function (e) {
      e.preventDefault();

      const formData = {
        name: document.querySelector('[name="name"]').value,
        phone: document.querySelector('[name="mobile"]').value,
        branch: document.querySelector('[name="branch"]').value,
        city: document.querySelector('[name="city"]').value
      };

      fetch("https://script.google.com/macros/s/AKfycbwrWDqJTayppDzZHmmUnUuG-JqQnt9Ko_dkGh19PIxU91DHuAjkgEGPnWRSj5JJLK_i/exec", {
        method: "POST",
        body: JSON.stringify(formData)
      })
        .then(() => {
          window.location.href = "thank-you.html";
        })
        .catch(() => {
          alert("Submission failed. Try again.");
        });
    });

    document.getElementById('enquiryFormm').addEventListener('submit', function (e) {
      e.preventDefault();

      const formData = {
        name: document.querySelector('[name="name"]').value,
        phone: document.querySelector('[name="mobile"]').value,
        branch: document.querySelector('[name="branch"]').value,
        city: document.querySelector('[name="city"]').value
      };

      fetch("https://script.google.com/macros/s/AKfycbwrWDqJTayppDzZHmmUnUuG-JqQnt9Ko_dkGh19PIxU91DHuAjkgEGPnWRSj5JJLK_i/exec", {
        method: "POST",
        body: JSON.stringify(formData)
      })
        .then(() => {
          window.location.href = "thank-you.html";
        })
        .catch(() => {
          alert("Submission failed. Try again.");
        });
    });


    

// review
     
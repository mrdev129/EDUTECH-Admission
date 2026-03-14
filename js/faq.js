const faqs = document.querySelectorAll(".uxfaq-item");

faqs.forEach((faq) => {
  faq.querySelector(".uxfaq-question").addEventListener("click", () => {

    faqs.forEach((item) => {
      if (item !== faq) item.classList.remove("active");
    });

    faq.classList.toggle("active");

  });
});
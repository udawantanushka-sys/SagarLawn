document.addEventListener("DOMContentLoaded", () => {
    const ratingFilter = document.getElementById("ratingFilter");
    const totalFeedbacksEl = document.getElementById("total-feedbacks");
    const avgRatingEl = document.getElementById("avg-rating");
    const ratingsCountEl = document.getElementById("ratings-count");
    const latestFeedbackEl = document.getElementById("latest-feedback");
  
    let allFeedbacks = [];
  
    // Fetch data from server
    fetch("fetch_testimonial.php")
      .then(res => {
        if (!res.ok) throw new Error("Network response was not ok");
        return res.json();
      })
      .then(data => {
        console.log("Fetched feedbacks:", data); // For debugging
        allFeedbacks = data;
        updateFeedbackStats("All");
      })
      .catch(err => {
        console.error("Error fetching testimonials:", err);
      });
  
    // Listen to filter changes
    ratingFilter.addEventListener("change", () => {
      const selectedRating = ratingFilter.value;
      updateFeedbackStats(selectedRating);
    });
  
    function updateFeedbackStats(filter) {
      let filteredFeedbacks = [...allFeedbacks];
  
      if (filter !== "All") {
        const ratingValue = parseInt(filter);
        filteredFeedbacks = allFeedbacks.filter(fb => parseInt(fb.rating) === ratingValue);
      }
  
      const total = filteredFeedbacks.length;
      const ratingSum = filteredFeedbacks.reduce((sum, fb) => sum + parseFloat(fb.rating), 0);
      const avgRating = total > 0 ? (ratingSum / total).toFixed(2) : "N/A";
      const latest = filteredFeedbacks.length > 0 ? filteredFeedbacks[0].date : "N/A";
  
      totalFeedbacksEl.textContent = allFeedbacks.length;
      avgRatingEl.textContent = avgRating;
      ratingsCountEl.textContent = total;
      latestFeedbackEl.textContent = latest;
    }
  });

  
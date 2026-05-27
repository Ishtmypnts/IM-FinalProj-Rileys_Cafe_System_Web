document.addEventListener('DOMContentLoaded', () => {
  const writeReviewBtn = document.getElementById('writeReviewBtn');
  const modal = document.getElementById('review-modal');
  const closeModalBtn = document.getElementById('close-review-modal');
  const cancelBtn = document.getElementById('cancel-review-btn');
  const uploadBtn = document.getElementById('upload-review-btn');

  const reviewDateInput = document.getElementById('review-date');
  const starSpans = document.querySelectorAll('#star-rating span');
  const ratingValueInput = document.getElementById('rating-value');
  const reviewMessage = document.getElementById('review-message');
  const reviewsContainer = document.getElementById('reviews-container');
  const totalReviewsEl = document.getElementById('total-reviews');
  const avgRatingEl = document.getElementById('average-rating');
  const avgStarsEl = document.getElementById('average-stars');
  const paginationContainer = document.getElementById('pagination-container');

  let currentPage = 1;
  const reviewsPerPage = 20;

  // Load Reviews & Stats on Init
  fetchReviews(currentPage);

  function fetchReviews(page) {
    fetch(`php/get_reviews.php?page=${page}&limit=${reviewsPerPage}`)
      .then(res => res.json())
      .then(data => {
        if (data.success) {
          renderStats(data.stats);
          renderReviews(data.reviews);
          renderPagination(data.pagination);
        } else {
          console.error('Failed to load reviews:', data.message);
        }
      })
      .catch(err => console.error('Error fetching reviews:', err));
  }

  function renderStats(stats) {
    totalReviewsEl.textContent = stats.total;
    avgRatingEl.textContent = stats.average;

    // Generate stars for average
    // Simple star generation based on rounding
    const fullStars = Math.round(stats.average);
    let starsHtml = '';
    for (let i = 0; i < 5; i++) {
      starsHtml += (i < fullStars) ? '★' : '☆';
    }
    avgStarsEl.innerHTML = starsHtml;
    avgStarsEl.style.color = '#d4a373';
  }

  function renderReviews(reviews) {
    reviewsContainer.innerHTML = '';

    if (reviews.length === 0) {
      reviewsContainer.innerHTML = '<p style="grid-column: 1/-1; text-align: center;">No reviews yet. Be the first to write one!</p>';
      return;
    }

    reviews.forEach(review => {
      // Generate star string
      let stars = '';
      for (let i = 1; i <= 5; i++) {
        stars += (i <= review.rating) ? '★' : '☆';
      }

      const card = document.createElement('div');
      card.className = 'review-card';
      card.innerHTML = `
                <div class="review-header">
                    <div class="reviewer-info">
                        <h4>${review.name}</h4>
                        <div class="review-rating">${stars}</div>
                    </div>
                    <span class="review-date">${review.date}</span>
                </div>
                <p class="review-text">"${review.message}"</p>
            `;
      reviewsContainer.appendChild(card);
    });
  }

  function renderPagination(pagination) {
    paginationContainer.innerHTML = '';

    const totalPages = pagination.total_pages;
    currentPage = pagination.current_page;

    if (totalPages <= 1) return;

    // Previous Button
    if (currentPage > 1) {
      const prevBtn = document.createElement('button');
      prevBtn.className = 'btn btn-outline'; // Reuse existing class
      prevBtn.textContent = 'Prev';
      prevBtn.style.padding = '8px 16px';
      prevBtn.onclick = () => fetchReviews(currentPage - 1);
      paginationContainer.appendChild(prevBtn);
    }

    // Page Info
    const info = document.createElement('span');
    info.textContent = `Page ${currentPage} of ${totalPages}`;
    info.style.alignSelf = 'center';
    paginationContainer.appendChild(info);

    // Next Button
    if (currentPage < totalPages) {
      const nextBtn = document.createElement('button');
      nextBtn.className = 'btn btn-outline';
      nextBtn.textContent = 'Next';
      nextBtn.style.padding = '8px 16px';
      nextBtn.onclick = () => fetchReviews(currentPage + 1);
      paginationContainer.appendChild(nextBtn);
    }
  }

  // Open Modal Logic
  writeReviewBtn.addEventListener('click', () => {
    // Check Login using global var passed from PHP
    if (typeof EXPECT_LOGIN !== 'undefined' && !EXPECT_LOGIN) {
      alert('Please log in/register to write a review.');
      // Optionally redirect
      window.location.href = 'login.php';
      return;
    }

    // Set User Name
    if (typeof USER_FULLNAME !== 'undefined' && USER_FULLNAME) {
      document.getElementById('review-name').value = USER_FULLNAME;
    }

    // Set Date & Time
    const now = new Date();
    const dateString = now.toLocaleDateString() + ' ' + now.toLocaleTimeString([], { hour: '2-digit', minute: '2-digit' });
    reviewDateInput.value = dateString;

    modal.classList.add('active');
    document.body.style.overflow = 'hidden';
  });

  // Close Modal (Helper)
  function closeModal() {
    modal.classList.remove('active');
    document.body.style.overflow = 'auto';
  }

  closeModalBtn.addEventListener('click', closeModal);
  cancelBtn.addEventListener('click', closeModal);

  // Star Rating Logic
  starSpans.forEach((star, index) => {
    star.addEventListener('click', () => {
      const value = star.getAttribute('data-value');
      ratingValueInput.value = value;
      updateStars(value);
    });
  });

  function updateStars(value) {
    starSpans.forEach(star => {
      if (parseInt(star.getAttribute('data-value')) <= value) {
        star.classList.add('active');
        star.style.color = '#d4a373';
      } else {
        star.classList.remove('active');
        star.style.color = '#ddd';
      }
    });
  }

  // Initialize with 5 stars
  updateStars(5);

  // Upload/Submit Logic
  uploadBtn.addEventListener('click', (e) => {
    e.preventDefault();

    if (!reviewMessage.value.trim()) {
      alert("Please write a message before uploading.");
      return;
    }

    const reviewData = {
      rating: ratingValueInput.value,
      message: reviewMessage.value
    };

    fetch('php/submit_review.php', {
      method: 'POST',
      headers: {
        'Content-Type': 'application/json'
      },
      body: JSON.stringify(reviewData)
    })
      .then(res => res.json())
      .then(data => {
        if (data.success) {
          alert(data.message);
          // Reset form
          reviewMessage.value = '';
          updateStars(5);
          ratingValueInput.value = 5;
          closeModal();
          // We don't refresh the list immediately because the review is pending moderation
        } else {
          alert(data.message); // e.g., "You already reviewed"
          if (data.message.includes('logged in')) {
            closeModal(); // Close modal if authentication failed
          }
        }
      })
      .catch(err => {
        console.error('Error submitting review:', err);
        alert('An error occurred. Please try again.');
      });
  });

  // Close on outside click
  modal.addEventListener('click', (e) => {
    if (e.target === modal) {
      closeModal();
    }
  });

});

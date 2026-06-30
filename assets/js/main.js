// Main JS
window.addEventListener('load', function(){
    const pre = document.getElementById('preloader');
    if(pre) pre.style.display = 'none';
});

function toggleTheme(){
    const html = document.documentElement;
    const current = localStorage.getItem('theme') || 'theme-classic';
    const next = current === 'theme-classic' ? 'theme-modern' : 'theme-classic';
    localStorage.setItem('theme', next);
    html.classList.remove(current);
    html.classList.add(next);
}

// Newsletter submit
const newsletterForm = document.getElementById('newsletterForm');
if(newsletterForm){
    newsletterForm.addEventListener('submit', function(e){
        e.preventDefault();
        alert('Thank you for subscribing!');
    });
}

// Contact submit simple ajax
const contactForm = document.getElementById('contactForm');
if(contactForm){
    contactForm.addEventListener('submit', function(e){
        e.preventDefault();
        const data = new FormData(contactForm);
        fetch('contact_submit.php', {method: 'POST', body: data}).then(r=>r.json()).then(j=>{
            alert(j.message || 'Message sent');
            contactForm.reset();
        }).catch(()=>alert('Failed to send message'));
    });
}

// Review like and reply handling
window.addEventListener('load', function(){
    document.querySelectorAll('.review-like-btn').forEach(button => {
        button.addEventListener('click', function(){
            const reviewId = this.dataset.reviewId;
            fetch('review_like.php', {
                method: 'POST',
                headers: {'Content-Type': 'application/x-www-form-urlencoded'},
                body: 'review_id=' + encodeURIComponent(reviewId)
            }).then(r => r.json()).then(data => {
                if (data.status === 'ok') {
                    this.querySelector('.like-count').textContent = data.likes_count;
                    this.classList.toggle('liked', data.liked);
                } else {
                    alert(data.message || 'Unable to like review.');
                }
            }).catch(() => alert('Unable to send like.'));
        });
    });

    document.querySelectorAll('.review-reply-toggle').forEach(button => {
        button.addEventListener('click', function(){
            const reviewId = this.dataset.reviewId;
            const form = document.getElementById('reply-form-' + reviewId);
            if (form) {
                form.style.display = form.style.display === 'none' ? 'block' : 'none';
            }
        });
    });
});

// Testimonial submit ajax
const testimonialForm = document.getElementById('testimonialForm');
if(testimonialForm){
    testimonialForm.addEventListener('submit', function(e){
        e.preventDefault();
        const data = new FormData(testimonialForm);
        fetch('testimonial_submit.php', {method: 'POST', body: data}).then(r=>r.json()).then(j=>{
            alert(j.message || 'Thank you for your review');
            if (j.status === 'ok') testimonialForm.reset();
            // reload to show new testimonial
            window.location.reload();
        }).catch(()=>alert('Failed to submit review'));
    });
}

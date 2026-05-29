// هاد الكود كيخلي الـ Navbar يولي كحل غامق ملي تبداي تهبطي (Scroll)
window.addEventListener('scroll', function() {
    const header = document.querySelector('header');
    if (window.scrollY > 50) {
        header.style.background = 'rgba(0, 0, 0, 0.95)';
        header.style.boxShadow = '0 2px 10px rgba(0,0,0,0.5)';
    } else {
        header.style.background = 'rgba(0, 0, 0, 0.8)';
        header.style.boxShadow = 'none';
    }
});

// هاد الكود غير باش يتأكد بلي كلشي خدام مزيان في المتصفح
console.log("PAPI CAR Website is ready!");